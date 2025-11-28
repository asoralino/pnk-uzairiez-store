<?php

namespace App\Services;

use KHQR\BakongKHQR;
use KHQR\Models\MerchantInfo;  // ✅ FIXED: Added "Models" namespace
use KHQR\Helpers\KHQRData;  // ✅ FIXED: Added "Helpers" namespace
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;
use Exception;

class KHQRService
{
    protected $bakongKhqr;
    protected $config;

    public function __construct()
    {
        $this->config = config('khqr');
        $token = $this->config['api_token'];
        $this->bakongKhqr = $token ? new BakongKHQR($token) : null;
    }

    /**
     * Generate KHQR for merchant payment
     */
    public function generateMerchantQR($amount, $orderId, $currency = 'USD', $billNumber = null, $storeLabel = null)
    {
        try {
            // Validate minimum amount
            if ($currency === 'USD' && $amount < 0.10) {
                return [
                    'success' => false,
                    'error' => 'Minimum amount for USD is $0.10'
                ];
            }

            if ($currency === 'KHR' && $amount < 100) {
                return [
                    'success' => false,
                    'error' => 'Minimum amount for KHR is 100'
                ];
            }

            // Round amount to 2 decimal places for USD, 0 for KHR
            $formattedAmount = $currency === 'USD'
                ? round((float) $amount, 2)
                : round((float) $amount, 0);

            Log::info('Generating KHQR', [
                'order_id' => $orderId,
                'original_amount' => $amount,
                'formatted_amount' => $formattedAmount,
                'currency' => $currency
            ]);

            $merchantInfo = new MerchantInfo(
                bakongAccountID: $this->config['bakong_account_id'],
                merchantName: $this->config['merchant_name'],
                merchantCity: $this->config['merchant_city'],
                merchantID: $this->config['merchant_id'],
                acquiringBank: $this->config['acquiring_bank'],
                mobileNumber: $this->config['mobile_number'],
                currency: $currency === 'USD' ? KHQRData::CURRENCY_USD : KHQRData::CURRENCY_KHR,
                amount: $formattedAmount,
                billNumber: $billNumber ?? 'ORD-' . $orderId,
                storeLabel: $storeLabel ?? config('app.name'),
                terminalLabel: 'Online Store'
            );

            $response = BakongKHQR::generateMerchant($merchantInfo);

            Log::info('KHQR Generation Response', [
                'order_id' => $orderId,
                'status_code' => $response->status['code'],
                'amount' => $formattedAmount,
                'currency' => $currency
            ]);

            if ($response->status['code'] === 0) {
                return [
                    'success' => true,
                    'qr' => $response->data['qr'],
                    'md5' => $response->data['md5'],
                    'expires_at' => now()->addMinutes($this->config['qr_expiry_minutes']),
                ];
            }

            return [
                'success' => false,
                'error' => $response->status['message'] ?? 'Failed to generate KHQR'
            ];

        } catch (Exception $e) {
            Log::error('KHQR Generation Error: ' . $e->getMessage(), [
                'order_id' => $orderId,
                'amount' => $amount,
                'trace' => $e->getTraceAsString()
            ]);

            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Check transaction status by MD5
     * ✅ Uses custom client for production (SSL verification controlled by env)
     */
    public function checkTransactionByMD5($md5Hash)
    {
        try {
            if (!$this->bakongKhqr) {
                return ['success' => false, 'error' => 'KHQR API token not configured'];
            }

            // ✅ Always use custom HTTP client (works in both dev and production)
            return $this->checkTransactionWithCustomClient($md5Hash);

        } catch (Exception $e) {
            Log::error('KHQR Transaction Check Error: ' . $e->getMessage(), [
                'md5' => $md5Hash
            ]);

            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Custom transaction check with SSL options
     * ✅ Respects KHQR_VERIFY_SSL from .env
     */
    protected function checkTransactionWithCustomClient($md5Hash)
    {
        try {
            $apiUrl = $this->config['api_url'];
            $token = $this->config['api_token'];
            $verifySSL = $this->config['verify_ssl'] ?? true;

            $httpClient = Http::timeout(30)
                ->withHeaders([
                    'Authorization' => 'Bearer ' . $token,
                    'Accept' => 'application/json',
                    'Content-Type' => 'application/json'
                ]);

            // ✅ Check KHQR_VERIFY_SSL from config
            if (!$verifySSL) {
                $httpClient = $httpClient->withoutVerifying();
                Log::info('KHQR: SSL verification disabled');
            }

            $response = $httpClient->post("{$apiUrl}/v1/check_transaction_by_md5", [
                'md5' => $md5Hash
            ]);

            Log::info('KHQR API Call', [
                'url' => "{$apiUrl}/v1/check_transaction_by_md5",
                'md5' => $md5Hash,
                'status' => $response->status(),
                'verify_ssl' => $verifySSL
            ]);

            if ($response->successful()) {
                $data = $response->json();
                $dataObject = json_decode(json_encode($data));

                $isPaid = isset($dataObject->responseCode) && $dataObject->responseCode === 0;

                return [
                    'success' => true,
                    'paid' => $isPaid,
                    'data' => $dataObject
                ];
            }

            return [
                'success' => false,
                'error' => 'Transaction check failed: ' . $response->body()
            ];

        } catch (Exception $e) {
            Log::error('Custom Transaction Check Error: ' . $e->getMessage());

            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Verify KHQR code validity
     */
    public function verifyKHQR($qrCode)
    {
        try {
            $result = BakongKHQR::verify($qrCode);

            return [
                'success' => true,
                'valid' => $result->isValid
            ];
        } catch (Exception $e) {
            Log::error('KHQR Verification Error: ' . $e->getMessage());

            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Decode KHQR to get payment details
     */
    public function decodeKHQR($qrCode)
    {
        try {
            $result = BakongKHQR::decode($qrCode);

            if ($result->status['code'] === 0) {
                return [
                    'success' => true,
                    'data' => $result->data
                ];
            }

            return [
                'success' => false,
                'error' => $result->status['message'] ?? 'Failed to decode KHQR'
            ];

        } catch (Exception $e) {
            Log::error('KHQR Decode Error: ' . $e->getMessage());

            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Check if KHQR has expired
     */
    public function isExpired($expiresAt)
    {
        return now()->isAfter($expiresAt);
    }
}

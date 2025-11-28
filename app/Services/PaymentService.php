<?php

namespace App\Services;

use Stripe\Stripe;
use Stripe\Charge;
use Stripe\PaymentIntent;
use App\Services\KHQRService;
use App\Models\Order;
use Illuminate\Support\Str;
use Exception;

class PaymentService
{
    protected $khqrService;

    public function __construct(KHQRService $khqrService)
    {
        $this->khqrService = $khqrService;
    }

    /**
     * Process Stripe Payment
     */
    public function processStripePayment($amount, $token, $description = 'Order Payment')
    {
        try {
            Stripe::setApiKey(config('payment.stripe.secret'));

            $charge = Charge::create([
                'amount' => $amount * 100, // Convert to cents
                'currency' => 'usd',
                'source' => $token,
                'description' => $description,
            ]);

            return [
                'success' => true,
                'transaction_id' => $charge->id,
                'status' => $charge->status,
                'card_last4' => $charge->source->last4 ?? null,
                'card_brand' => $charge->source->brand ?? null,
            ];
        } catch (Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Create Stripe Payment Intent (for Stripe Checkout)
     */
    public function createStripePaymentIntent($amount, $currency = 'usd')
    {
        try {
            Stripe::setApiKey(config('payment.stripe.secret'));

            $intent = PaymentIntent::create([
                'amount' => $amount * 100,
                'currency' => $currency,
                'payment_method_types' => ['card'],
            ]);

            return [
                'success' => true,
                'client_secret' => $intent->client_secret,
                'intent_id' => $intent->id,
            ];
        } catch (Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Generate KHQR QR Code for Bakong Payment
     */
    public function generateKHQR(Order $order, $currency = 'USD')
    {
        try {
            $result = $this->khqrService->generateMerchantQR(
                amount: $order->total_amount,
                orderId: $order->id,
                currency: $currency,
                billNumber: $order->order_number,
                storeLabel: config('app.name')
            );

            if ($result['success']) {
                // Generate unique transaction ID
                $transactionId = 'KHQR-' . strtoupper(Str::random(12));

                // Update order with KHQR data
                $order->update([
                    'khqr_transaction_id' => $transactionId,
                    'khqr_qr_code' => $result['qr'],
                    'khqr_md5' => $result['md5'],
                    'khqr_expires_at' => $result['expires_at'],
                    'payment_method' => 'khqr',
                    'payment_status' => 'pending',
                ]);

                return [
                    'success' => true,
                    'transaction_id' => $transactionId,
                    'qr_code' => $result['qr'],
                    'md5' => $result['md5'],
                    'expires_at' => $result['expires_at'],
                ];
            }

            return $result;

        } catch (Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Check KHQR Transaction Status
     */
    public function checkKHQRTransaction($md5Hash)
    {
        try {
            return $this->khqrService->checkTransactionByMD5($md5Hash);
        } catch (Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Update order payment status from KHQR check
     */
    public function updateOrderFromKHQR(Order $order)
    {
        try {
            if (!$order->khqr_md5) {
                return [
                    'success' => false,
                    'error' => 'Order does not have KHQR MD5'
                ];
            }

            // Check if expired
            if ($order->khqr_expires_at && $this->khqrService->isExpired($order->khqr_expires_at)) {
                $order->update(['payment_status' => 'expired']);

                return [
                    'success' => false,
                    'expired' => true,
                    'error' => 'KHQR has expired'
                ];
            }

            // Check transaction status
            $result = $this->khqrService->checkTransactionByMD5($order->khqr_md5);

            if ($result['success'] && $result['paid']) {
                $order->update([
                    'payment_status' => 'paid',
                    'status' => 'processing',
                    'transaction_id' => $result['data']->transactionId ?? $order->khqr_transaction_id,
                ]);

                return [
                    'success' => true,
                    'paid' => true,
                    'data' => $result['data']
                ];
            }

            return [
                'success' => true,
                'paid' => false,
            ];

        } catch (Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Simple PayPal Payment Processing (Manual Implementation)
     */
    public function processPayPalPayment($orderId, $amount)
    {
        // This is a placeholder - you need to implement PayPal SDK
        return [
            'success' => false,
            'error' => 'PayPal integration needs to be implemented',
            'redirect_url' => null,
        ];
    }
}

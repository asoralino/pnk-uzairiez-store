<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;

class TelegramService
{
    protected $botToken;
    protected $chatId;

    public function __construct()
    {
        $this->botToken = config('telegram.bot_token', env('TELEGRAM_BOT_TOKEN'));
        $this->chatId = config('telegram.chat_id', env('TELEGRAM_CHAT_ID'));
    }

    public function sendOrderNotification($order)
    {
        try {
            if (!$this->botToken || !$this->chatId) {
                Log::warning('Telegram not configured', [
                    'bot_token' => $this->botToken ? 'SET' : 'MISSING',
                    'chat_id' => $this->chatId ? 'SET' : 'MISSING'
                ]);
                return false;
            }

            $message = $this->formatOrderMessage($order);

            $url = "https://api.telegram.org/bot{$this->botToken}/sendMessage";

            // DISABLE SSL VERIFICATION FOR LOCAL DEVELOPMENT
            $response = Http::withOptions([
                'verify' => false, // Disable SSL verification
            ])->post($url, [
                'chat_id' => $this->chatId,
                'text' => $message,
                'parse_mode' => 'HTML'
            ]);

            if ($response->successful()) {
                Log::info('Telegram notification sent successfully', [
                    'order_id' => $order->id,
                    'chat_id' => $this->chatId
                ]);
                return true;
            } else {
                Log::error('Telegram API error', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                    'chat_id' => $this->chatId
                ]);
                return false;
            }

        } catch (\Exception $e) {
            Log::error('Telegram notification failed', [
                'error' => $e->getMessage(),
                'order_id' => $order->id ?? 'unknown'
            ]);
            return false;
        }
    }

    private function formatOrderMessage($order)
    {
        $items = $order->orderItems->map(function($item) {
            return "• {$item->product->name} (x{$item->quantity}) - \${$item->price}";
        })->implode("\n");

        return "🛍 <b>New Order Received!</b>\n\n"
            . "📦 Order: <b>{$order->order_number}</b>\n"
            . "👤 Customer: {$order->customer_name}\n"
            . "📧 Email: {$order->customer_email}\n"
            . "📱 Phone: {$order->customer_phone}\n"
            . "💳 Payment: " . strtoupper($order->payment_method) . "\n"
            . "💰 Total: <b>\${$order->total_amount}</b>\n\n"
            . "<b>Items:</b>\n{$items}\n\n"
            . "📍 Location: {$order->city}\n"
            . "🕐 Time: " . $order->created_at->format('M d, Y h:i A');
    }

    /**
     * Test method to verify Telegram connection
     */
    public function testConnection()
    {
        try {
            $url = "https://api.telegram.org/bot{$this->botToken}/getMe";

            $response = Http::withOptions([
                'verify' => false,
            ])->get($url);

            if ($response->successful()) {
                $data = $response->json();
                Log::info('Telegram bot info', $data);
                return [
                    'success' => true,
                    'bot' => $data['result']
                ];
            }

            return [
                'success' => false,
                'error' => $response->body()
            ];

        } catch (\Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }
}

<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TelegramService
{
    public function sendMessage($message)
    {
        $token = trim(config('services.telegram.bot_token', ''));
        $chatId = trim(config('services.telegram.chat_id', ''));

        // Validasi konfigurasi
        if (empty($token) || empty($chatId)) {
            Log::error('Telegram configuration is incomplete', [
                'token_exists' => !empty($token),
                'chat_id_exists' => !empty($chatId),
            ]);

            return [
                'ok' => false,
                'description' => 'Telegram token or chat ID is missing',
            ];
        }

        try {
            $response = Http::timeout(15)->post(
                "https://api.telegram.org/bot{$token}/sendMessage",
                [
                    'chat_id' => $chatId,
                    'text' => $message,
                    'parse_mode' => 'HTML',
                ]
            );

            $result = $response->json();

            if (!$response->successful() || !($result['ok'] ?? false)) {
                Log::error('Telegram API Error', [
                    'status' => $response->status(),
                    'response' => $result,
                ]);
            }

            return $result;

        } catch (\Throwable $e) {

            Log::error('Telegram Connection Error', [
                'message' => $e->getMessage(),
            ]);

            return [
                'ok' => false,
                'description' => 'Telegram connection failed',
            ];
        }
    }
}
<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TelegramService
{
    protected ?string $token;
    protected ?string $chatId;

    public function __construct()
    {
        $this->token = config('services.telegram.bot_token') ?? env('TELEGRAM_BOT_TOKEN');
        $this->chatId = config('services.telegram.chat_id') ?? env('TELEGRAM_CHAT_ID');
    }

    public function sendMessage(string $message): void
    {
        if (empty($this->token) || empty($this->chatId)) {
            Log::warning('Telegram Notification skipped: Missing configuration (TELEGRAM_BOT_TOKEN or TELEGRAM_CHAT_ID)');
            return;
        }

        try {
            $url = "https://api.telegram.org/bot{$this->token}/sendMessage";

            $response = Http::post($url, [
                'chat_id' => $this->chatId,
                'text'    => $message,
                'parse_mode' => 'Markdown', // Optional: supports bold/italic
            ]);

            if ($response->failed()) {
                Log::error('Telegram Notification Failed', [
                    'status' => $response->status(),
                    'body'   => $response->body()
                ]);
            }
        } catch (\Throwable $e) {
            Log::error('Telegram Notification Exception', ['message' => $e->getMessage()]);
        }
    }
}

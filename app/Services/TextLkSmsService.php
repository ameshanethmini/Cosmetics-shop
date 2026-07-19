<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TextLkSmsService
{
    protected ?string $apiKey;
    protected string $url;
    protected string $senderId;

    public function __construct()
    {
        $this->apiKey = config('services.textlk.api_key');
        $this->url = config('services.textlk.url', 'https://app.text.lk/api/v3/sms/send');
        $this->senderId = config('services.textlk.sender_id', 'CosmeticShop');
    }

    public function isEnabled(): bool
    {
        return config('services.textlk.driver') === 'textlk' && !empty($this->apiKey);
    }

    public function send(string $recipient, string $message): bool
    {
        if (!$this->isEnabled()) {
            Log::warning('Text.lk SMS disabled or API key not set. SMS not sent.');
            return false;
        }

        $recipient = preg_replace('/[^0-9]/', '', $recipient);
        if (strlen($recipient) === 9 && str_starts_with($recipient, '7')) {
            $recipient = '94' . $recipient;
        } elseif (strlen($recipient) === 10 && str_starts_with($recipient, '0')) {
            $recipient = '94' . substr($recipient, 1);
        } elseif (!str_starts_with($recipient, '94')) {
            $recipient = '94' . $recipient;
        }

        $payload = [
            'recipient' => $recipient,
            'sender_id' => $this->senderId,
            'type' => 'plain',
            'message' => $message,
        ];

        try {
            $response = Http::withToken($this->apiKey)
                ->acceptJson()
                ->post($this->url, $payload);

            if ($response->successful()) {
                Log::info('Text.lk SMS sent', ['to' => $recipient]);
                return true;
            }
            Log::warning('Text.lk SMS failed', [
                'status' => $response->status(),
                'body' => $response->body(),
                'to' => $recipient,
            ]);
            return false;
        } catch (\Throwable $e) {
            Log::error('Text.lk SMS exception: ' . $e->getMessage(), ['to' => $recipient]);
            return false;
        }
    }
}

<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class Telegram
{
    public function send(int $chatId, string $text): bool
    {
        return $this->call('sendMessage', ['chat_id' => $chatId, 'text' => $text]) !== null;
    }

    public function updates(int $offset): ?array
    {
        return $this->call('getUpdates', ['offset' => $offset, 'timeout' => 20]);
    }

    private function call(string $method, array $data): ?array
    {
        $url = 'https://api.telegram.org/bot'.config('services.telegram.token').'/'.$method;

        $timeout = ($data['timeout'] ?? 0) + 10;

        try {
            $response = Http::timeout($timeout)->post($url, $data);
        } catch (ConnectionException) {
            Log::warning('Telegram could not be reached.');

            return null;
        }

        if ($response->json('ok') !== true) {
            Log::warning('Telegram said no: '.$response->json('description'));

            return null;
        }

        return $response->json('result');
    }
}

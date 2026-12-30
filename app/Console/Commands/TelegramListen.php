<?php

namespace App\Console\Commands;

use App\Models\BuyerRequest;
use App\Services\Telegram;
use App\Services\TelegramAlerts;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

#[Signature('telegram:listen {--once : Check one time, then stop}')]
#[Description('Connect buyers who press Start in Telegram')]
class TelegramListen extends Command
{
    public function handle(Telegram $telegram, TelegramAlerts $alerts): int
    {
        $offset = 0;

        do {
            $updates = $telegram->updates($offset);

            if ($updates === null) {
                $this->error('No answer from Telegram. See storage/logs/laravel.log.');
                sleep($this->option('once') ? 0 : 5);
            }

            foreach ($updates ?? [] as $update) {
                $offset = $update['update_id'] + 1;
                $this->connect($update['message'] ?? [], $telegram, $alerts);
            }
        } while (! $this->option('once'));

        return self::SUCCESS;
    }

    private function connect(array $message, Telegram $telegram, TelegramAlerts $alerts): void
    {
        $text = $message['text'] ?? '';

        if (($message['chat']['type'] ?? '') !== 'private' || ! str_starts_with($text, '/start')) {
            return;
        }

        $chatId = $message['chat']['id'];
        $token = trim(Str::after($text, '/start'));

        $buyerRequest = BuyerRequest::where('telegram_token', $token)
            ->where('status', 'active')
            ->first();

        if (! $buyerRequest || ($buyerRequest->telegram_chat_id && $buyerRequest->telegram_chat_id !== $chatId)) {
            $telegram->send($chatId, 'This link does not work. Please ask the DASTMAYA office for a new one.');

            return;
        }

        $buyerRequest->telegram_chat_id = $chatId;
        $buyerRequest->save();

        $telegram->send($chatId, __('You are connected. DASTMAYA will message you here when a property fits your request.', [], $buyerRequest->language));
        $alerts->sendForRequest($buyerRequest);
        $this->info("Connected buyer request {$buyerRequest->id}.");
    }
}

<?php

namespace App\Services;

use App\Models\BuyerRequest;
use App\Models\Property;
use Illuminate\Support\Traits\Localizable;

class TelegramAlerts
{
    use Localizable;

    public function __construct(private Telegram $telegram) {}

    public function sendForProperty(Property $property): void
    {
        $buyerRequests = $property->buyerRequests()
            ->where('status', 'active')
            ->whereNotNull('telegram_chat_id')
            ->wherePivotNull('notified_at')
            ->get();

        foreach ($buyerRequests as $buyerRequest) {
            $this->send($buyerRequest, $property);
        }
    }

    public function sendForRequest(BuyerRequest $buyerRequest): void
    {
        if ($buyerRequest->status !== 'active' || ! $buyerRequest->telegram_chat_id) {
            return;
        }

        $properties = $buyerRequest->properties()
            ->where('status', 'available')
            ->wherePivotNull('notified_at')
            ->get();

        foreach ($properties as $property) {
            $this->send($buyerRequest, $property);
        }
    }

    private function send(BuyerRequest $buyerRequest, Property $property): void
    {
        // Write the message in the buyer's language, not in the language of the office.
        $text = $this->withLocale($buyerRequest->language, fn () => implode("\n", [
            __('Hello :name, a new property fits your request.', ['name' => $buyerRequest->name]),
            $property->title(),
            $property->sizeText().', '.$property->priceText(),
            __('Contact DASTMAYA and say property number :id.', ['id' => $property->id]),
        ]));

        if ($this->telegram->send($buyerRequest->telegram_chat_id, $text)) {
            $buyerRequest->properties()->updateExistingPivot($property->id, ['notified_at' => now()]);
        }
    }
}

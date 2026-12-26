<?php

namespace App\Services;

use App\Models\BuyerRequest;
use App\Models\Property;

class BuyerMatcher
{
    public function matchProperty(Property $property): void
    {
        $property->buyerRequests()->wherePivotNull('notified_at')->detach();

        if ($property->status !== 'available') {
            return;
        }

        $ids = BuyerRequest::matching($property)->pluck('id');
        $property->buyerRequests()->syncWithoutDetaching($ids);
    }

    public function matchRequest(BuyerRequest $buyerRequest): void
    {
        $ids = Property::matching($buyerRequest)->pluck('id');
        $buyerRequest->properties()->syncWithoutDetaching($ids);
    }
}

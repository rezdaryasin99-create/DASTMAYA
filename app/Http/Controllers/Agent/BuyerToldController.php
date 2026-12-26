<?php

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use App\Models\BuyerRequest;
use App\Models\Property;
use Illuminate\Http\RedirectResponse;

class BuyerToldController extends Controller
{
    /** The office phoned this buyer about this property. */
    public function __invoke(BuyerRequest $buyerRequest, Property $property): RedirectResponse
    {
        $buyerRequest->properties()->updateExistingPivot($property->id, ['notified_at' => now()]);

        return back()->with('success', __(':name knows about property :id.', ['name' => $buyerRequest->name, 'id' => $property->id]));
    }
}

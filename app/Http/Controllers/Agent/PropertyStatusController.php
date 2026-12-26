<?php

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdatePropertyStatusRequest;
use App\Models\Property;
use App\Services\BuyerMatcher;
use App\Services\TelegramAlerts;
use Illuminate\Http\RedirectResponse;

class PropertyStatusController extends Controller
{
    /** The quick buttons on the property board. */
    public function __invoke(UpdatePropertyStatusRequest $request, Property $property, BuyerMatcher $matcher, TelegramAlerts $alerts): RedirectResponse
    {
        $property->update($request->validated());
        $matcher->matchProperty($property);
        $alerts->sendForProperty($property);

        return back()->with('success', __('Property :id is saved.', ['id' => $property->id]));
    }
}

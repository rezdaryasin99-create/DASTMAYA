<?php

namespace App\Http\Controllers;

use App\Enums\Role;
use App\Models\BuyerRequest;
use App\Models\Property;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();

        if (! $user->hasRole(Role::Agent, Role::Admin)) {
            return view('dashboard', ['isStaff' => false]);
        }

        // Matches where the property is on the site but the buyer was not told yet.
        $notTold = fn ($query) => $query
            ->where('properties.status', 'available')
            ->whereNull('buyer_request_property.notified_at');

        // An agent counts only their own properties. The admin counts all of them.
        $properties = Property::when($user->hasRole(Role::Agent), fn ($query) => $query->where('agent_id', $user->id));

        return view('dashboard', [
            'isStaff' => true,
            'numbers' => [
                __('status.available') => (clone $properties)->where('status', 'available')->count(),
                __('status.sold') => (clone $properties)->where('status', 'sold')->count(),
                __('Buyers') => BuyerRequest::where('status', 'active')->count(),
            ],
            'buyersToCall' => BuyerRequest::where('status', 'active')
                ->whereHas('properties', $notTold)
                ->with(['area', 'properties' => $notTold, 'properties.area'])
                ->get(),
            'propertiesToCheck' => Property::whereIn('status', ['offered', 'available'])
                ->where('checked_at', '<', now()->subDays(30))
                ->when($user->hasRole(Role::Agent), fn ($query) => $query->where('agent_id', $user->id))
                ->with('owner', 'area')
                ->oldest('checked_at')
                ->get(),
        ]);
    }
}

<?php

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use App\Models\Property;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class PropertyMatchController extends Controller
{
    public function __invoke(Property $property): View
    {
        Gate::authorize('update', $property);

        return view('agent.properties.matches', [
            'property' => $property,
            'buyerRequests' => $property->buyerRequests()->where('status', 'active')->get(),
        ]);
    }
}

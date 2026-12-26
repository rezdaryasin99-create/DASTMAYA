<?php

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use App\Models\Property;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;

class PropertyCheckController extends Controller
{
    /** The owner said that the property is still for sale. */
    public function __invoke(Property $property): RedirectResponse
    {
        Gate::authorize('update', $property);

        $property->checked_at = now();
        $property->save();

        return back()->with('success', __('Property :id is still for sale.', ['id' => $property->id]));
    }
}

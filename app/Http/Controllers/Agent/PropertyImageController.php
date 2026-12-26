<?php

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use App\Models\PropertyImage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class PropertyImageController extends Controller
{
    public function destroy(PropertyImage $propertyImage): RedirectResponse
    {
        Gate::authorize('update', $propertyImage->property);

        Storage::disk('public')->delete($propertyImage->path);
        $propertyImage->delete();

        return back()->with('success', __('Photo deleted.'));
    }
}

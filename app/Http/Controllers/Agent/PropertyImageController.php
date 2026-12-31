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

        $propertyImage->delete();

        // The sample photos are used by more than one property. Delete the file only when nobody uses it.
        if (PropertyImage::where('path', $propertyImage->path)->doesntExist()) {
            Storage::disk('public')->delete($propertyImage->path);
        }

        return back()->with('success', __('Photo deleted.'));
    }
}

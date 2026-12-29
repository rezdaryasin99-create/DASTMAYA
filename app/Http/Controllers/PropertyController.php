<?php

namespace App\Http\Controllers;

use App\Http\Requests\SearchPropertyRequest;
use App\Models\Area;
use App\Models\Property;
use Illuminate\View\View;

class PropertyController extends Controller
{
    public function index(SearchPropertyRequest $request): View
    {
        $properties = Property::query()
            ->with('area', 'images')
            ->where('status', 'available')
            ->filter($request->validated())
            ->latest('id')
            ->paginate(9)
            ->withQueryString();

        return view('properties.index', [
            'properties' => $properties,
            'areas' => Area::orderBy('name')->get(),
        ]);
    }

    public function show(Property $property): View
    {
        abort_unless($property->status === 'available', 404);

        $property->load('area', 'features', 'images');

        // Up to 3 other properties in the same area. The same type (land or house) comes first.
        $similar = Property::with('area', 'images')
            ->where('status', 'available')
            ->where('area_id', $property->area_id)
            ->whereKeyNot($property->id)
            ->orderByRaw('type = ? desc', [$property->type])
            ->latest('id')
            ->take(3)
            ->get();

        return view('properties.show', ['property' => $property, 'similar' => $similar]);
    }
}

<?php

namespace App\Http\Controllers\Agent;

use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Http\Requests\StorePropertyRequest;
use App\Http\Requests\UpdatePropertyRequest;
use App\Models\Area;
use App\Models\Feature;
use App\Models\Owner;
use App\Models\Property;
use App\Services\BuyerMatcher;
use App\Services\PhotoCleaner;
use App\Services\TelegramAlerts;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class PropertyController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $properties = Property::query()
            ->when($user->hasRole(Role::Agent), fn ($query) => $query->where('agent_id', $user->id))
            ->with('area', 'owner')
            ->withCount(['buyerRequests' => fn ($query) => $query->where('buyer_requests.status', 'active')])
            ->latest('id')
            ->get()
            ->groupBy('status');

        return view('agent.properties.index', ['properties' => $properties]);
    }

    public function create(Request $request): View
    {
        Gate::authorize('create', Property::class);

        return view('agent.properties.create', [
            'property' => new Property(['owner_id' => $request->integer('owner') ?: null, 'status' => 'offered']),
            ...$this->lists(),
        ]);
    }

    public function store(StorePropertyRequest $request, BuyerMatcher $matcher, TelegramAlerts $alerts, PhotoCleaner $cleaner): RedirectResponse
    {
        $data = $request->validated();
        $photos = $this->cleanPhotos($request, $cleaner);
        $property = $request->user()->properties()->create(Arr::except($data, ['features', 'photos']));
        $property->features()->sync($data['features'] ?? []);
        $property->images()->createMany($photos);
        $matcher->matchProperty($property);
        $alerts->sendForProperty($property);

        return redirect()->route('agent.properties.index')->with('success', __('Property saved.'));
    }

    public function edit(Property $property): View
    {
        Gate::authorize('update', $property);

        return view('agent.properties.edit', ['property' => $property, ...$this->lists()]);
    }

    public function update(UpdatePropertyRequest $request, Property $property, BuyerMatcher $matcher, TelegramAlerts $alerts, PhotoCleaner $cleaner): RedirectResponse
    {
        $data = $request->validated();
        $photos = $this->cleanPhotos($request, $cleaner);
        $property->update(Arr::except($data, ['features', 'photos']));
        $property->features()->sync($data['features'] ?? []);
        $property->images()->createMany($photos);
        $matcher->matchProperty($property);
        $alerts->sendForProperty($property);

        return redirect()->route('agent.properties.index')->with('success', __('Property saved.'));
    }

    /** Nothing is really deleted. An archived property keeps its history. */
    public function destroy(Property $property, BuyerMatcher $matcher): RedirectResponse
    {
        Gate::authorize('delete', $property);

        $property->update(['status' => 'archived']);
        $matcher->matchProperty($property);

        return redirect()->route('agent.properties.index')->with('success', __('Property archived.'));
    }

    /** The choices for the form, the same for a new and an old property. */
    private function lists(): array
    {
        return [
            'areas' => Area::orderBy('name')->get(),
            'owners' => Owner::orderBy('name')->get(),
            'features' => Feature::orderBy('name')->get(),
        ];
    }

    /** Save every photo without its GPS place. This runs first, so a broken photo stops the form before the property is saved. */
    private function cleanPhotos(StorePropertyRequest $request, PhotoCleaner $cleaner): array
    {
        return array_map(fn ($photo) => ['path' => $cleaner->save($photo)], $request->file('photos', []));
    }
}

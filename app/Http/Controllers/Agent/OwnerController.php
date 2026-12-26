<?php

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use App\Http\Requests\OwnerRequest;
use App\Models\Owner;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class OwnerController extends Controller
{
    public function index(): View
    {
        return view('agent.owners.index', [
            'owners' => Owner::withCount('properties')->orderBy('name')->paginate(15),
        ]);
    }

    public function create(): View
    {
        return view('agent.owners.create');
    }

    public function store(OwnerRequest $request): RedirectResponse
    {
        $owner = Owner::create($request->validated());

        // The next step is always the owner's property, so go straight to that form.
        return redirect()->route('agent.properties.create', ['owner' => $owner->id])
            ->with('success', __('Owner saved. Now add the property.'));
    }

    public function show(Owner $owner): View
    {
        return view('agent.owners.show', ['owner' => $owner->load('properties.area')]);
    }

    public function edit(Owner $owner): View
    {
        return view('agent.owners.edit', ['owner' => $owner]);
    }

    public function update(OwnerRequest $request, Owner $owner): RedirectResponse
    {
        $owner->update($request->validated());

        return redirect()->route('agent.owners.show', $owner)->with('success', __('Owner saved.'));
    }
}

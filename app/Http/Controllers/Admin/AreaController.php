<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAreaRequest;
use App\Models\Area;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AreaController extends Controller
{
    public function index(): View
    {
        return view('admin.areas.index', [
            'areas' => Area::withCount('properties')->orderBy('name')->get(),
        ]);
    }

    public function store(StoreAreaRequest $request): RedirectResponse
    {
        Area::create($request->validated());

        return redirect()->route('admin.areas.index')->with('success', __('Area added.'));
    }

    public function destroy(Area $area): RedirectResponse
    {
        if ($area->properties()->exists() || $area->buyerRequests()->exists()) {
            return back()->withErrors(['area' => __(':area is in use, so it cannot be deleted.', ['area' => $area->label()])]);
        }

        $area->delete();

        return redirect()->route('admin.areas.index')->with('success', __('Area deleted.'));
    }
}

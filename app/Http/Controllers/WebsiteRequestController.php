<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreWebsiteRequestRequest;
use App\Models\Area;
use App\Models\BuyerRequest;
use App\Services\BuyerMatcher;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WebsiteRequestController extends Controller
{
    public function create(): View
    {
        return view('website-requests.create', ['areas' => Area::orderBy('name')->get()]);
    }

    public function store(StoreWebsiteRequestRequest $request, BuyerMatcher $matcher): RedirectResponse
    {
        $buyerRequest = BuyerRequest::create($request->validated());
        $matcher->matchRequest($buyerRequest);

        // Remember the request in this browser only, so nobody else can open its private link.
        $request->session()->put('buyer_request_id', $buyerRequest->id);

        return redirect()->route('website-requests.saved');
    }

    public function saved(Request $request): View|RedirectResponse
    {
        $buyerRequest = BuyerRequest::find($request->session()->get('buyer_request_id'));

        if (! $buyerRequest) {
            return redirect()->route('website-requests.create');
        }

        return view('website-requests.saved', [
            'buyerRequest' => $buyerRequest,
            'properties' => $buyerRequest->properties()->where('status', 'available')->with('area', 'images')->get(),
        ]);
    }
}

<?php

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBuyerRequestRequest;
use App\Models\Area;
use App\Models\BuyerRequest;
use App\Services\BuyerMatcher;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class BuyerRequestController extends Controller
{
    public function index(): View
    {
        return view('agent.buyer-requests.index', [
            'buyerRequests' => BuyerRequest::with('area')->latest()->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('agent.buyer-requests.create', [
            'areas' => Area::orderBy('name')->get(),
        ]);
    }

    public function store(StoreBuyerRequestRequest $request, BuyerMatcher $matcher): RedirectResponse
    {
        $buyerRequest = BuyerRequest::create($request->validated());
        $matcher->matchRequest($buyerRequest);

        return redirect()->route('agent.buyer-requests.show', $buyerRequest)
            ->with('success', __('Buyer request saved.'));
    }

    public function show(BuyerRequest $buyerRequest): View
    {
        $buyerRequest->load('area', 'properties');

        return view('agent.buyer-requests.show', ['buyerRequest' => $buyerRequest]);
    }

    public function destroy(BuyerRequest $buyerRequest): RedirectResponse
    {
        $buyerRequest->status = 'cancelled';
        $buyerRequest->save();

        return redirect()->route('agent.buyer-requests.index')
            ->with('success', __('Buyer request cancelled.'));
    }
}

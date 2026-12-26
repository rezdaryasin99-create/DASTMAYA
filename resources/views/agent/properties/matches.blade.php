<x-layout :title="__('Buyers for this property')">
    <a href="{{ route('agent.properties.index') }}" class="link">{{ __('Property board') }}</a>
    <h1 class="page-title mt-3">{{ __('Buyers for property :id', ['id' => $property->id]) }}</h1>
    <p class="mt-2 text-soft">{{ $property->title() }}, {{ $property->sizeText() }}, {{ $property->priceText() }}</p>

    <ul class="mt-6 space-y-3">
        @forelse ($buyerRequests as $buyerRequest)
            <li @class(['flex flex-wrap items-center gap-x-6 gap-y-2 rounded-md p-4', 'bg-wash' => $buyerRequest->pivot->notified_at, 'bg-sticker' => ! $buyerRequest->pivot->notified_at])>
                <a href="{{ route('agent.buyer-requests.show', $buyerRequest) }}" class="font-semibold underline underline-offset-4">{{ $buyerRequest->name }}</a>
                <a href="tel:{{ $buyerRequest->phone }}" class="me-auto"><bdi dir="ltr">{{ $buyerRequest->phone }}</bdi></a>
                <x-told-status :buyer-request="$buyerRequest" :property="$property" :told-at="$buyerRequest->pivot->notified_at" />
            </li>
        @empty
            <li class="text-soft">{{ __('No buyer is waiting for a property like this.') }}</li>
        @endforelse
    </ul>
</x-layout>

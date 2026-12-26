<x-layout :title="$buyerRequest->name">
    <a href="{{ route('agent.buyer-requests.index') }}" class="link">{{ __('All buyers') }}</a>
    <h1 class="page-title mt-3">{{ $buyerRequest->name }}</h1>
    <p class="mt-2 text-lg">{{ $buyerRequest->wish() }}</p>
    <p class="mt-1">{{ __('Phone:') }} <a href="tel:{{ $buyerRequest->phone }}" class="link"><bdi dir="ltr">{{ $buyerRequest->phone }}</bdi></a> ({{ __("request.{$buyerRequest->status}") }})</p>

    <h2 class="mt-8 mb-3 text-xl font-semibold">{{ __('Properties that fit') }}</h2>
    <ul class="space-y-3">
        @forelse ($buyerRequest->properties as $property)
            <li @class(['flex flex-wrap items-center gap-x-6 gap-y-2 rounded-md p-4', 'bg-sticker' => $property->status === 'available' && ! $property->pivot->notified_at, 'bg-wash' => $property->status !== 'available' || $property->pivot->notified_at])>
                <span class="me-auto"><strong class="font-semibold">{{ $property->id }}. {{ $property->title() }}</strong>, {{ $property->sizeText() }}, {{ $property->priceText() }}</span>
                <x-told-status :buyer-request="$buyerRequest" :property="$property" :told-at="$property->pivot->notified_at" />
            </li>
        @empty
            <li class="text-soft">{{ __('Nothing fits yet. The site checks every new property for this buyer.') }}</li>
        @endforelse
    </ul>

    @if ($buyerRequest->status === 'active')
        <form method="POST" action="{{ route('agent.buyer-requests.destroy', $buyerRequest) }}" class="mt-10 border-t border-line pt-6">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn-quiet">{{ __('Cancel this request') }}</button>
        </form>
    @endif
</x-layout>

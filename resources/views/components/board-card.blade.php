@props(['property'])

{{-- One digital sticker. Yellow: only the office sees it. Blue: it is on the website. --}}
<li @class([
    'rounded-md p-4',
    'bg-sticker' => $property->status === 'offered',
    'bg-wash' => $property->status === 'available',
    'border border-line text-soft' => in_array($property->status, ['sold', 'archived']),
])>
    <p class="flex justify-between gap-3 font-semibold text-ink">
        <span>{{ $property->id }}. {{ $property->title() }}</span>
        <span>{{ $property->priceText() }}</span>
    </p>
    <p>{{ $property->sizeText() }}, <bdi>{{ $property->address }}</bdi></p>
    <p>{{ __('Owner:') }} <a href="{{ route('agent.owners.show', $property->owner) }}" class="underline underline-offset-4"><bdi>{{ $property->owner->name }}</bdi></a>, <bdi dir="ltr" class="whitespace-nowrap">{{ $property->owner->phone }}</bdi></p>

    <div class="mt-3 flex flex-wrap items-center gap-2">
        @if ($property->status === 'offered')
            <x-status-button :property="$property" status="available">{{ __('Put on website') }}</x-status-button>
        @elseif ($property->status === 'available')
            <x-status-button :property="$property" status="sold">{{ __('Mark as sold') }}</x-status-button>
            <a href="{{ route('agent.properties.matches', $property) }}" class="btn-quiet">{{ __('Buyers: :count', ['count' => $property->buyer_requests_count]) }}</a>
        @elseif ($property->status === 'archived')
            <x-status-button :property="$property" status="offered">{{ __('Bring back') }}</x-status-button>
        @endif

        <a href="{{ route('agent.properties.edit', $property) }}" class="px-2 underline underline-offset-4">{{ __('Edit') }}</a>
    </div>
</li>

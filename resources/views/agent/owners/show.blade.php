<x-layout :title="$owner->name">
    <div class="mb-6 flex flex-wrap items-center gap-3">
        <h1 class="page-title me-auto">{{ $owner->name }}</h1>
        <a href="{{ route('agent.owners.edit', $owner) }}" class="btn-quiet">{{ __('Edit owner') }}</a>
        <a href="{{ route('agent.properties.create', ['owner' => $owner->id]) }}" class="btn">{{ __('Add property') }}</a>
    </div>

    <p class="text-lg">{{ __('Phone:') }} <a href="tel:{{ $owner->phone }}" class="link"><bdi dir="ltr">{{ $owner->phone }}</bdi></a></p>

    <h2 class="mt-8 mb-3 text-xl font-semibold">{{ __('Properties') }}</h2>
    <ul class="divide-y divide-line border-y border-line">
        @forelse ($owner->properties as $property)
            <li class="grid gap-x-6 py-3 sm:grid-cols-3">
                <span class="font-medium">{{ $property->id }}. {{ $property->title() }}</span>
                <span>{{ $property->sizeText() }}, {{ $property->priceText() }}</span>
                <span class="text-soft">{{ __("status.{$property->status}") }}</span>
            </li>
        @empty
            <li class="py-3">{{ __('This owner has no property yet.') }}</li>
        @endforelse
    </ul>
</x-layout>

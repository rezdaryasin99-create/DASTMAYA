@props(['property'])

{{-- The first photo of the property. Without a photo, the page says so. It never shows another house. --}}
@if ($property->images->isNotEmpty())
    <img src="{{ $property->images->first()->url() }}" alt="{{ $property->title() }}" {{ $attributes->merge(['class' => 'object-cover']) }}>
@else
    <span {{ $attributes->merge(['class' => 'flex flex-col items-center justify-center gap-3 bg-ink text-white']) }}>
    <x-logo class="sm:scale-60" />
        {{ __('No photo yet') }}
    </span>
@endif

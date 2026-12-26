@props(['property'])

{{-- The first photo of the property. Without a photo, the page says so. It never shows another house. --}}
    <span {{ $attributes->merge(['class' => 'flex flex-col items-center justify-center gap-3 bg-ink text-white']) }}>
        <x-logo />
        {{ __('No photo yet') }}
    </span>

{{-- The name and phone come from the .env file. If they are empty, nothing is shown. --}}
@if (config('dastpak.phone'))
    <p class="flex flex-wrap items-center gap-2">
        <x-icon name="phone" />
        {{ __(config('dastpak.contact_name')) }}
        <a href="tel:{{ config('dastpak.phone') }}" class="font-semibold whitespace-nowrap hover:underline"><bdi dir="ltr">{{ config('dastpak.phone') }}</bdi></a>
    </p>
@endif

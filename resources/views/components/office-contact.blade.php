{{-- The name and phone come from the .env file. If they are empty, nothing is shown. --}}
@if (config('dastmaya.phone'))
    <p class="flex flex-wrap items-center gap-2">
        <x-icon name="phone" />
        {{ __(config('dastmaya.contact_name')) }}
        <a href="tel:{{ config('dastmaya.phone') }}" class="font-semibold whitespace-nowrap hover:underline"><bdi dir="ltr">{{ config('dastmaya.phone') }}</bdi></a>
    </p>
@endif

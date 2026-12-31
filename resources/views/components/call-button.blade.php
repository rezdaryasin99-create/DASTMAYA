{{-- One press on a phone calls the office. Without a phone number in .env, nothing is shown. --}}
@if (config('dastmaya.phone'))
    <a href="tel:{{ config('dastmaya.phone') }}" {{ $attributes->merge(['class' => 'btn inline-flex items-center justify-center gap-2 px-3 text-lg whitespace-nowrap']) }}>
        <x-icon name="phone" />
        <span>{{ __('Call us') }}</span>
        <bdi dir="ltr" class="font-semibold">{{ config('dastmaya.phone') }}</bdi>
    </a>
@endif

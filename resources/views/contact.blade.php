<x-layout :title="__('Contact us')">
    <x-slot:hero>
        <section class="relative bg-ink text-white">
            <img src="{{ asset('images/citadel.jpg') }}" alt="" class="absolute inset-0 size-full object-cover">
            <div class="hero-shade absolute inset-0"></div>
            <div class="relative mx-auto max-w-6xl px-4 py-16 sm:py-24">
                <h1 class="text-4xl font-bold sm:text-6xl">{{ __('Contact us') }}</h1>
                <p class="mt-4 text-xl sm:text-2xl">{{ __('Call us or come to our office.') }}</p>
            </div>
        </section>
    </x-slot:hero>

    <div class="grid gap-x-16 gap-y-12 py-8 lg:grid-cols-2">
        <section>
            <h2 class="text-4xl font-bold">{{ __('Our office') }}</h2>
            <ul class="mt-6 border-t border-line text-2xl">
                <li class="flex items-center gap-4 border-b border-line py-5"><x-icon name="place" class="size-8 text-accent" />
                    <span>{{ __(config('dastmaya.address')) }}<span class="block text-xl text-soft">{{ __('Opposite Italian Village 1') }}</span>
                        <a href="{{ config('dastmaya.map_url') }}" target="_blank" rel="noopener" class="link text-xl">{{ __('Show on the map') }}</a>
                    </span>
                </li>
                {{-- The name comes from the .env file, like the phone number in the call button. --}}
                @if (config('dastmaya.contact_name'))
                    <li class="flex items-center gap-4 border-b border-line py-5"><x-icon name="person" class="size-8 text-accent" />{{ __(config('dastmaya.contact_name')) }}</li>
                @endif
            </ul>
            <x-call-button class="mt-8 w-full py-4 text-xl" />
        </section>

        <section class="rounded-lg bg-ink px-6 py-10 text-white sm:px-10">
            <h2 class="text-4xl font-bold">{{ __('Are you looking for land or a house?') }}</h2>
            <p class="mt-4 text-2xl leading-relaxed">{{ __('Write what you want. We tell you on Telegram when we have it.') }}</p>
            <a href="{{ route('website-requests.create') }}" class="btn mt-8 block py-4 text-xl">{{ __('Write what you want') }}</a>
        </section>
    </div>
</x-layout>

<x-layout :title="__('DASTMAYA, land and houses in Erbil')">
    <x-slot:hero>
        <section class="relative overflow-hidden bg-ink text-white">
            <img src="{{ asset('images/erbil.jpg') }}" alt="" class="absolute inset-0 size-full object-cover">
            <div class="hero-shade absolute inset-0"></div>

            <div class="relative mx-auto grid max-w-6xl items-end gap-x-12 px-4 pt-10 lg:grid-cols-2 lg:pt-16">
                <div class="text-center lg:self-center lg:pb-16 lg:text-start">
                    <h1 class="text-4xl leading-tight font-bold sm:text-6xl sm:leading-tight">{{ __('What do you want to buy?') }}</h1>
                    <p class="mt-3 text-xl sm:text-2xl">{{ __('We sell land and houses in Erbil.') }}</p>
                    <div class="mt-8 hidden lg:block"><x-call-button class="py-4 text-xl" /></div>
                </div>
                <div class="mx-auto mt-8 grid w-full max-w-xl grid-cols-2 gap-4 sm:gap-6">
                    <x-door type="land" :text="__('Land')" />
                    <x-door type="house" :text="__('House')" />
                </div>
            </div>
        </section>
    </x-slot:hero>

    <section class="py-8">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <h2 class="text-4xl font-bold">{{ __('New for sale') }}</h2>
            <a href="{{ route('properties.index') }}" class="link text-lg">{{ __('See all land and houses') }}</a>
        </div>
        <div class="mt-6 grid gap-x-6 gap-y-10 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($properties as $property)
                <x-property-card :property="$property" :big="$loop->first" @class(['sm:col-span-2 lg:row-span-2' => $loop->first]) />
            @endforeach
        </div>
    </section>

    <x-slot:after>
        <section class="grid bg-ink text-white lg:grid-cols-2">
            <img src="{{ asset('images/room.jpg') }}" alt="" loading="lazy" class="aspect-[3/2] size-full object-cover">
            <div class="max-w-xl px-4 py-12 sm:px-12 lg:self-center">
                <h2 class="text-4xl font-bold">{{ __('You did not find it?') }}</h2>
                <ol class="mt-8 space-y-5 text-2xl">
                    @foreach (['write' => 'Write what you want', 'search' => 'We look for it', 'message' => 'We tell you on Telegram'] as $icon => $text)
                        <li class="flex items-center gap-5">
                            <span class="arch flex h-16 w-14 shrink-0 items-center justify-center bg-accent pt-3"><x-icon :name="$icon" class="size-7" /></span>
                            {{ __($text) }}
                        </li>
                    @endforeach
                </ol>
                <a href="{{ route('website-requests.create') }}" class="btn mt-10 block py-4 text-xl">{{ __('Write what you want') }}</a>
            </div>
        </section>

        <section class="mx-auto grid w-full max-w-6xl items-center gap-x-12 gap-y-6 px-4 py-14 lg:grid-cols-2">
            <div>
                <h2 class="text-4xl font-bold">{{ __('Do you want to sell?') }}</h2>
                <p class="mt-3 text-2xl leading-relaxed">{{ __('Call us or come to our office: :address', ['address' => __(config('dastmaya.address'))]) }}</p>
                <x-call-button class="mt-6 py-4 text-xl" />
            </div>
            <img src="{{ asset('images/citadel.jpg') }}" alt="{{ __('The citadel of Erbil') }}" loading="lazy" class="w-full rounded-lg">
        </section>
    </x-slot:after>
</x-layout>

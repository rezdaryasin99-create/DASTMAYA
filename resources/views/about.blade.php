<x-layout :title="__('About us')">
    <x-slot:hero>
        <section class="bg-ink text-white">
            <div class="mx-auto grid max-w-6xl items-center gap-x-12 gap-y-8 px-4 py-12 lg:grid-cols-2 lg:py-16">
                <div>
                    <h1 class="text-4xl font-bold sm:text-6xl">{{ __('About us') }}</h1>
                    <p class="mt-6 text-2xl leading-relaxed">{{ __('We were the second real estate office in 32 Park, and most people here know us. We buy and sell land and houses.') }}</p>
                </div>
                <img src="{{ asset('images/house.jpg') }}" alt="" class="aspect-[4/3] w-full rounded-lg object-cover">
            </div>
        </section>
    </x-slot:hero>

    <div class="grid gap-x-16 gap-y-12 py-8 lg:grid-cols-2">
        <section>
            <h2 class="text-4xl font-bold">{{ __('Our promise') }}</h2>
            <ul class="mt-6 border-t border-line text-2xl leading-relaxed">
                @foreach (['We do not work only for our own benefit.', 'We are fair to the buyer and to the seller.', 'We do what is best for people.'] as $text)
                    <li class="flex items-center gap-4 border-b border-line py-5"><x-icon name="done" class="size-8 text-accent" />{{ __($text) }}</li>
                @endforeach
            </ul>
        </section>

        <section>
            <h2 class="text-4xl font-bold">{{ __('Where we work') }}</h2>
            <ul class="mt-6 border-t border-line text-2xl leading-relaxed">
                @foreach ($areas as $area)
                    <li class="flex items-center gap-4 border-b border-line py-5"><x-icon name="place" class="size-8 text-accent" />{{ $area->label() }}</li>
                @endforeach
            </ul>
        </section>
    </div>

    <section class="mb-8 rounded-lg bg-wash px-6 py-10 sm:px-10">
        <h2 class="text-4xl font-bold">{{ __('How we help you') }}</h2>
        <ol class="mt-8 grid gap-8 text-2xl leading-relaxed lg:grid-cols-3">
            @foreach (['write' => 'Tell us the area, the size, and land or house.', 'search' => 'If we do not have it today, we keep looking.', 'message' => 'When we have it, we tell you on Telegram.'] as $icon => $text)
                <li class="flex items-center gap-4 lg:flex-col lg:items-start"><x-icon :name="$icon" class="size-10 text-accent" />{{ __($text) }}</li>
            @endforeach
        </ol>
        <a href="{{ route('website-requests.create') }}" class="btn mt-10 block py-4 text-xl">{{ __('Write what you want') }}</a>
    </section>

    <x-call-button class="mb-8 w-full py-4 text-xl" />
</x-layout>

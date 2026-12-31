<x-layout :title="$property->title()">
    <div class="grid gap-3 sm:grid-cols-3">
        <x-property-photo :property="$property" @class(['aspect-[3/2] w-full rounded-lg', 'sm:col-span-2 sm:row-span-2' => $property->images->count() > 1, 'sm:col-span-3 sm:aspect-[2/1]' => $property->images->count() < 2]) />
        @foreach ($property->images->skip(1) as $image)
            <img src="{{ $image->url() }}" alt="{{ __('Photo :number', ['number' => $loop->iteration + 1]) }}" class="aspect-[3/2] size-full rounded-lg object-cover">
        @endforeach
    </div>

    <div class="mt-8 grid grid-cols-1 items-start gap-10 lg:grid-cols-[1.6fr_1fr]">
        <div>
            <h1 class="text-4xl font-bold sm:text-5xl">{{ $property->title() }}</h1>
            <p class="mt-3 text-4xl font-bold text-accent sm:text-5xl">{{ $property->priceText() }}</p>

            <ul class="mt-8 grid gap-x-8 border-t border-line text-xl sm:grid-cols-2">
                <li class="flex items-center gap-4 border-b border-line py-4"><x-icon name="size" class="size-8 text-accent" />{{ $property->sizeText() }}</li>
                <li class="flex items-center gap-4 border-b border-line py-4"><x-icon name="place" class="size-8 text-accent" />{{ $property->area->label() }}</li>
                @if ($property->street_width_m)
                    <li class="flex items-center gap-4 border-b border-line py-4"><x-icon name="street" class="size-8 text-accent" />{{ __('Street: :width m', ['width' => $property->street_width_m]) }}</li>
                @endif
                @if ($property->type === 'house')
                    <li class="flex items-center gap-4 border-b border-line py-4"><x-icon name="bed" class="size-8 text-accent" />{{ __(':count rooms', ['count' => $property->bedrooms]) }}</li>
                    <li class="flex items-center gap-4 border-b border-line py-4"><x-icon name="bath" class="size-8 text-accent" />{{ __(':count bathrooms', ['count' => $property->bathrooms]) }}</li>
                @endif
                @foreach ($property->features as $feature)
                    <li class="flex items-center gap-4 border-b border-line py-4"><x-icon name="done" class="size-8 text-accent" />{{ __($feature->name) }}</li>
                @endforeach
            </ul>

            <p dir="auto" class="mt-6 text-xl leading-relaxed whitespace-pre-line">{{ $property->description }}</p>
        </div>

        <section class="rounded-lg bg-ink px-4 py-8 text-center text-white lg:sticky lg:top-6">
            <h2 class="text-3xl font-bold">{{ __('Do you want this one?') }}</h2>
            <p class="mt-2 text-xl">{{ __('Call us and say this number:') }}</p>
            <p class="arch mx-auto my-5 flex h-36 w-28 items-center justify-center bg-white pt-6 text-5xl font-bold text-accent">{{ $property->id }}</p>
            <x-call-button class="w-full py-4" />
            <p class="mt-5 text-lg">{{ __('Our office: :address', ['address' => __(config('dastmaya.address'))]) }}</p>
        </section>
    </div>

    @if ($similar->isNotEmpty())
        <section class="mt-14 border-t border-line pt-8">
            <h2 class="text-3xl font-bold">{{ __('More in :area', ['area' => $property->area->label()]) }}</h2>
            <div class="mt-5 grid gap-x-6 gap-y-10 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($similar as $other)
                    <x-property-card :property="$other" />
                @endforeach
            </div>
        </section>
    @endif
</x-layout>

<x-layout :title="__('Land and houses for sale')">
    <x-slot:hero>
        <section class="bg-ink text-white">
            <div class="mx-auto max-w-6xl px-4 pt-10 pb-28">
                <h1 class="text-4xl font-bold sm:text-5xl">{{ __('Land and houses for sale') }}</h1>
            </div>
        </section>
    </x-slot:hero>

    <form method="GET" action="{{ route('properties.index') }}" class="relative -mt-24 rounded-lg border border-line bg-white p-5">
        <div class="grid items-end gap-5 lg:grid-cols-[2fr_1.5fr_1fr]">
            <x-type-choice any :selected="request('type')" />
            <x-area-select :areas="$areas" :empty="__('All areas')" :selected="request('area_id')" />
            <button type="submit" class="btn flex w-full items-center justify-center gap-3 py-3 text-lg"><x-icon name="search" />{{ __('Search') }}</button>
        </div>

        <details class="mt-4" @if (request()->hasAny('min_size_m2', 'max_price') || $errors->any()) open @endif>
            <summary class="cursor-pointer font-medium">{{ __('Size and price (only if you want)') }}</summary>
            <div class="mt-4 grid max-w-2xl items-start gap-4 sm:grid-cols-2">
                <x-field name="min_size_m2" :label="__('How many m² or more?')" type="number" min="1" :value="request('min_size_m2')" />
                <x-field name="max_price" :label="__('How many dollars can you pay?')" type="number" min="1" :value="request('max_price')" />
            </div>
        </details>
    </form>

    <p class="mt-10 text-2xl font-semibold">{{ __('We found :count', ['count' => $properties->total()]) }}</p>

    <div class="mt-5 grid gap-x-6 gap-y-10 sm:grid-cols-2 lg:grid-cols-3">
        @forelse ($properties as $property)
            <x-property-card :property="$property" />
        @empty
            <div class="col-span-full max-w-lg text-xl">
                <p>{{ __('We do not have this today.') }}</p>
                <a href="{{ route('website-requests.create') }}" class="btn mt-4 block">{{ __('Write what you want') }}</a>
                <a href="{{ route('properties.index') }}" class="btn-quiet mt-3 block">{{ __('See all land and houses') }}</a>
            </div>
        @endforelse
    </div>

    <div class="mt-10">{{ $properties->links() }}</div>
</x-layout>

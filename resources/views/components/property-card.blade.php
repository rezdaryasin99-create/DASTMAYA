@props(['property', 'big' => false])

<a href="{{ route('properties.show', $property) }}" {{ $attributes->merge(['class' => 'group flex flex-col']) }}>
    <span class="relative block grow overflow-hidden rounded-lg rounded-es-none">
        <x-property-photo :property="$property" :class="$big ? 'aspect-[3/2] size-full transition duration-500 group-hover:scale-105' : 'aspect-[3/2] w-full transition duration-500 group-hover:scale-105'" />
        <span @class(['absolute start-0 bottom-0 rounded-se-lg bg-white px-4 pt-2 font-bold text-accent', 'text-4xl' => $big, 'text-2xl' => ! $big])>{{ $property->priceText() }}</span>
    </span>

    <span @class(['mt-3 block font-semibold group-hover:text-accent', 'text-3xl' => $big, 'text-xl' => ! $big])>{{ $property->title() }}</span>
    <span class="mt-1 flex flex-wrap gap-x-5 text-lg text-soft">
        <span class="flex items-center gap-2"><x-icon name="size" />{{ $property->sizeText() }}</span>
        @if ($property->type === 'house')
            <span class="flex items-center gap-2"><x-icon name="bed" />{{ __(':count rooms', ['count' => $property->bedrooms]) }}</span>
        @endif
    </span>
</a>

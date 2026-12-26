@props(['type', 'text'])

{{-- A big door with a real photo inside. It opens the list with only land or only houses. --}}
<a href="{{ route('properties.index', ['type' => $type]) }}" class="arch group block bg-white p-1.5 pb-0 sm:p-2.5 sm:pb-0">
    <span class="arch block overflow-hidden">
        <img src="{{ asset("images/$type.jpg") }}" alt="" class="aspect-[4/5] w-full object-cover transition duration-500 group-hover:scale-105">
    </span>
    <span class="-mx-1.5 block bg-accent py-3.5 text-center text-3xl font-bold text-white group-hover:bg-accent-dark sm:-mx-2.5 sm:text-4xl">{{ $text }}</span>
</a>

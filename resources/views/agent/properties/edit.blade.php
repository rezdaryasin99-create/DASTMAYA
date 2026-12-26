<x-layout :title="__('Edit property')">
    <h1 class="page-title mb-6">{{ __('Edit property :id', ['id' => $property->id]) }}</h1>

    <form method="POST" action="{{ route('agent.properties.update', $property) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('agent.properties._form')
    </form>

    @if ($property->images->isNotEmpty())
        <h2 class="mt-10 mb-3 text-xl font-semibold">{{ __('Photos') }}</h2>
        <ul class="grid grid-cols-2 gap-4 sm:grid-cols-4">
            @foreach ($property->images as $image)
                <li>
                    <img src="{{ $image->url() }}" alt="{{ __('Photo :number', ['number' => $loop->iteration]) }}" class="aspect-[8/5] w-full rounded-lg object-cover">
                    <form method="POST" action="{{ route('agent.property-images.destroy', $image) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="link cursor-pointer">{{ __('Delete photo :number', ['number' => $loop->iteration]) }}</button>
                    </form>
                </li>
            @endforeach
        </ul>
    @endif

    @if ($property->status !== 'archived')
        <form method="POST" action="{{ route('agent.properties.destroy', $property) }}" class="mt-10 border-t border-line pt-6">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn-quiet">{{ __('Archive this property') }}</button>
            <p class="mt-2 text-soft">{{ __('Use this when the owner does not want to sell any more. You can bring it back later.') }}</p>
        </form>
    @endif
</x-layout>

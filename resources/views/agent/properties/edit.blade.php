<x-layout :title="__('Edit property')">
    <h1 class="page-title mb-6">{{ __('Edit property :id', ['id' => $property->id]) }}</h1>

    <form method="POST" action="{{ route('agent.properties.update', $property) }}">
        @csrf
        @method('PUT')
        @include('agent.properties._form')
    </form>

    @if ($property->status !== 'archived')
        <form method="POST" action="{{ route('agent.properties.destroy', $property) }}" class="mt-10 border-t border-line pt-6">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn-quiet">{{ __('Archive this property') }}</button>
            <p class="mt-2 text-soft">{{ __('Use this when the owner does not want to sell any more. You can bring it back later.') }}</p>
        </form>
    @endif
</x-layout>

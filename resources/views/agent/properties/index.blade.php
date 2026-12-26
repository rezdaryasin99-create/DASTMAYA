<x-layout :title="__('Property board')">
    <div class="mb-6 flex flex-wrap items-center gap-3">
        <h1 class="page-title me-auto">{{ __('Property board') }}</h1>
        <a href="{{ route('agent.owners.create') }}" class="btn-quiet">{{ __('New owner') }}</a>
        <a href="{{ route('agent.properties.create') }}" class="btn">{{ __('New property') }}</a>
    </div>

    <div class="grid items-start gap-8 lg:grid-cols-3">
        @foreach (['offered', 'available', 'sold'] as $status)
            <section>
                <h2 class="mb-3 text-lg font-semibold">{{ __("status.$status") }} ({{ $properties->get($status)?->count() ?? 0 }})</h2>
                <ul class="space-y-3">
                    @forelse ($properties->get($status) ?? [] as $property)
                        <x-board-card :property="$property" />
                    @empty
                        <li class="text-soft">{{ __('Nothing here.') }}</li>
                    @endforelse
                </ul>
            </section>
        @endforeach
    </div>

    @if ($properties->has('archived'))
        <details class="mt-10">
            <summary class="cursor-pointer text-lg font-semibold">{{ __('status.archived') }} ({{ $properties->get('archived')->count() }})</summary>
            <ul class="mt-3 grid gap-3 lg:grid-cols-3">
                @foreach ($properties->get('archived') as $property)
                    <x-board-card :property="$property" />
                @endforeach
            </ul>
        </details>
    @endif
</x-layout>

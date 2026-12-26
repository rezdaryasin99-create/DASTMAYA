<x-layout :title="__('Owners')">
    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
        <h1 class="page-title">{{ __('Owners') }}</h1>
        <a href="{{ route('agent.owners.create') }}" class="btn">{{ __('New owner') }}</a>
    </div>

    <ul class="divide-y divide-line border-y border-line">
        @forelse ($owners as $owner)
            <li class="grid gap-x-6 py-3 sm:grid-cols-3">
                <a href="{{ route('agent.owners.show', $owner) }}" class="link font-medium">{{ $owner->name }}</a>
                <span><bdi dir="ltr">{{ $owner->phone }}</bdi></span>
                <span class="text-soft">{{ __('Properties: :count', ['count' => $owner->properties_count]) }}</span>
            </li>
        @empty
            <li class="py-3">{{ __('No owners yet. Add the first person who wants to sell.') }}</li>
        @endforelse
    </ul>

    <div class="mt-6">{{ $owners->links() }}</div>
</x-layout>

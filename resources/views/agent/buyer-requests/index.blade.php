<x-layout :title="__('Buyers')">
    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
        <h1 class="page-title">{{ __('Buyers and what they want') }}</h1>
        <a href="{{ route('agent.buyer-requests.create') }}" class="btn">{{ __('New buyer') }}</a>
    </div>

    <ul class="divide-y divide-line border-y border-line">
        @forelse ($buyerRequests as $buyerRequest)
            <li class="grid gap-x-6 py-3 sm:grid-cols-[2fr_3fr_1fr]">
                <a href="{{ route('agent.buyer-requests.show', $buyerRequest) }}" class="link font-medium">{{ $buyerRequest->name }}</a>
                <span>{{ $buyerRequest->wish() }}</span>
                <span class="text-soft">{{ __("request.{$buyerRequest->status}") }}</span>
            </li>
        @empty
            <li class="py-3">{{ __('No buyers yet. Save the first person who asks for something you don’t have.') }}</li>
        @endforelse
    </ul>

    <div class="mt-6">{{ $buyerRequests->links() }}</div>
</x-layout>

<x-layout :title="__('New buyer')">
    <h1 class="page-title mb-6">{{ __('What does the buyer want?') }}</h1>

    <form method="POST" action="{{ route('agent.buyer-requests.store') }}" class="max-w-md space-y-5">
        @csrf
        <x-buyer-fields :areas="$areas" />
        <button type="submit" class="btn">{{ __('Save buyer') }}</button>
    </form>
</x-layout>

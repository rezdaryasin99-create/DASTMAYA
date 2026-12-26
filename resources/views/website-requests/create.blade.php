<x-layout :title="__('Write what you want')">
    <div class="mx-auto max-w-xl">
        <h1 class="page-title">{{ __('Write what you want') }}</h1>
        <p class="mt-2 text-xl text-soft">{{ __('When we have it, we tell you.') }}</p>

        <form method="POST" action="{{ route('website-requests.store') }}" class="mt-8 space-y-6">
            @csrf
            <x-buyer-fields :areas="$areas" />
            <button type="submit" class="btn w-full py-4 text-xl">{{ __('Send') }}</button>
            <p class="text-soft">{{ __('Only our office sees your name and phone.') }}</p>
        </form>
    </div>
</x-layout>

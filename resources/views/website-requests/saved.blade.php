<x-layout :title="__('Thank you, :name', ['name' => $buyerRequest->name])">
    <div class="mx-auto max-w-xl text-center">
        <span class="mx-auto flex size-20 items-center justify-center rounded-full bg-accent text-white"><x-icon name="done" class="size-12" /></span>
        <h1 class="page-title mt-4">{{ __('Thank you, :name', ['name' => $buyerRequest->name]) }}</h1>
        <p class="mt-2 text-xl">{{ $buyerRequest->wish() }}</p>

        @if (config('services.telegram.username') && ! $buyerRequest->telegram_chat_id)
            <section class="mt-8 rounded-2xl bg-wash p-6">
                <h2 class="text-2xl font-bold">{{ __('Do you have Telegram?') }}</h2>
                <p class="mt-2 text-xl">{{ __('Press here, then press START. We send you a message when we have it.') }}</p>
                <a href="{{ $buyerRequest->telegramLink() }}" class="btn mt-5 block py-4 text-xl">{{ __('Open Telegram') }}</a>
                <p class="mt-4 text-lg">{{ __('No Telegram? We call you.') }}</p>
            </section>
        @else
            <p class="mt-8 text-xl">{{ __('When we have it, we tell you.') }}</p>
        @endif
    </div>

    @if ($properties->isNotEmpty())
        <h2 class="mt-12 mb-5 text-3xl font-bold">{{ __('We have these for you today') }}</h2>
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($properties as $property)
                <x-property-card :property="$property" />
            @endforeach
        </div>
    @endif
</x-layout>

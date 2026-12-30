<x-layout :title="__('Today')">
    <h1 class="page-title">{{ __('Welcome, :name', ['name' => auth()->user()->name]) }}</h1>

    @if (! $isStaff)
        <p class="mt-2">{{ __('This account has no office pages. Ask the admin if you work at DASTMAYA.') }}</p>
                <form method="POST" action="{{ route('logout') }}" class="mt-8">
            @csrf
            <button type="submit" class="btn-quiet">{{ __('Log out') }}</button>
        </form>
    @else
        <dl class="mt-6 grid max-w-2xl grid-cols-3 gap-3">
            @foreach ($numbers as $label => $number)
                <div class="flex flex-col-reverse justify-end rounded-lg bg-wash p-4">
                    <dt>{{ $label }}</dt>
                    <dd class="text-4xl font-bold text-accent">{{ $number }}</dd>
                </div>
            @endforeach
        </dl>

        <div class="mt-8 grid items-start gap-10 lg:grid-cols-2">
            <section>
                <h2 class="mb-3 text-xl font-semibold">{{ __('Call these buyers') }}</h2>
                <ul class="space-y-3">
                    @forelse ($buyersToCall as $buyerRequest)
                        @foreach ($buyerRequest->properties as $property)
                            <li class="flex flex-wrap items-center gap-x-6 gap-y-2 rounded-md bg-sticker p-4">
                                <p class="me-auto">
                                    <a href="{{ route('agent.buyer-requests.show', $buyerRequest) }}" class="font-semibold underline underline-offset-4">{{ $buyerRequest->name }}</a>, <bdi dir="ltr" class="whitespace-nowrap">{{ $buyerRequest->phone }}</bdi><br>
                                    {{ $property->id }}. {{ $property->title() }}, {{ $property->sizeText() }}
                                </p>
                                <x-told-status :buyer-request="$buyerRequest" :property="$property" :told-at="null" />
                            </li>
                        @endforeach
                    @empty
                        <li class="text-soft">{{ __('Every buyer knows about the properties that fit them.') }}</li>
                    @endforelse
                </ul>
            </section>

            <section>
                <h2 class="mb-3 text-xl font-semibold">{{ __('Ask these owners: is it still for sale?') }}</h2>
                <ul class="space-y-3">
                    @forelse ($propertiesToCheck as $property)
                        <li class="rounded-md bg-sticker p-4">
                            <p>
                                <span class="font-semibold"><bdi>{{ $property->owner->name }}</bdi></span>, <bdi dir="ltr" class="whitespace-nowrap">{{ $property->owner->phone }}</bdi><br>
                                {{ $property->id }}. {{ $property->title() }}, {{ $property->priceText() }}<br>
                                {{ __('Last asked: :time', ['time' => $property->checked_at->diffForHumans()]) }}
                            </p>
                            <div class="mt-3 flex flex-wrap gap-2">
                                <form method="POST" action="{{ route('agent.properties.check', $property) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn-quiet">{{ __('Yes, still for sale') }}</button>
                                </form>
                                <x-status-button :property="$property" status="archived">{{ __('No, remove it') }}</x-status-button>
                            </div>
                        </li>
                    @empty
                        <li class="text-soft">{{ __('You asked every owner in the last 30 days.') }}</li>
                    @endforelse
                </ul>
            </section>
        </div>
    @endif
</x-layout>

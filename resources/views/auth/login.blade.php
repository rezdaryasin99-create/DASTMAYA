<x-layout :title="__('Office login')">
    <x-slot:hero>
        <main class="relative flex-1 overflow-hidden bg-wash px-4 pt-36 pb-36 md:pt-14">
            <img src="{{ asset('images/white-house.jpg') }}" alt="" class="absolute inset-x-0 top-0 h-72 w-full object-cover object-left md:h-full">
            <div class="sunlight absolute inset-0"></div>

            {{-- The curved blue band at the bottom. It has the same color as the footer. --}}
            <div class="absolute inset-x-0 bottom-0 h-20 rounded-t-[3rem] border-t-8 border-cream bg-ink"></div>
            <x-map-pin class="absolute bottom-6 left-8 h-28 md:left-24 md:h-40" />

            <div class="relative mx-auto max-w-6xl">
                {{-- On a computer the glass box is always on the right, so the house stays visible. --}}
                <div class="glass mx-auto max-w-md rounded-2xl p-5 shadow-2xl sm:p-8 md:mr-0">
                    <div class="mb-5 hidden rounded-md bg-ink py-4 text-center text-white md:block"><x-logo /></div>
                    <h1 class="page-title mb-5">{{ __('Office login') }}</h1>

                    <form method="POST" action="{{ route('login.store') }}" class="space-y-5">
                        @csrf

                        <x-field name="email" :label="__('Email')" type="email" required autocomplete="email" />
                        <x-field name="password" :label="__('Password')" type="password" required autocomplete="current-password" />

                        <button type="submit" class="btn w-full py-3 text-lg">{{ __('Log in') }}</button>
                    </form>
                </div>
            </div>
        </main>
    </x-slot:hero>
</x-layout>

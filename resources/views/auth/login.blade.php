<x-layout :title="__('Office login')">
    <x-slot:hero>
        {{-- On a computer the form is always on the left and the photos on the right. A phone shows only the form. --}}
        <main class="relative flex flex-1 items-center overflow-hidden bg-linear-to-r from-sky-200 to-sky-400 px-4 py-14 md:min-h-[44rem]">
            <x-diamond-photos class="absolute inset-y-0 right-0 hidden h-full w-[54%] lg:block" />

            <div class="relative mx-auto w-full max-w-6xl">
                <div class="mx-auto max-w-md rounded-2xl bg-white p-6 shadow-2xl sm:p-10 lg:ml-0">
                    <h1 class="page-title mb-6">{{ __('Office login') }}</h1>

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

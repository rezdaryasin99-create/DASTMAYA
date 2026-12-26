<x-layout :title="__('Office login')">
    <h1 class="page-title mb-6">{{ __('Office login') }}</h1>

    <form method="POST" action="{{ route('login.store') }}" class="max-w-sm space-y-5">
        @csrf

        <x-field name="email" :label="__('Email')" type="email" required autocomplete="email" />
        <x-field name="password" :label="__('Password')" type="password" required autocomplete="current-password" />

        <button type="submit" class="btn">{{ __('Log in') }}</button>
    </form>
</x-layout>

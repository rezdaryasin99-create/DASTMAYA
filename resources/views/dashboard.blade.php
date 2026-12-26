<x-layout :title="__('Today')">
    <h1 class="page-title">{{ __('Welcome, :name', ['name' => auth()->user()->name]) }}</h1>
    <p class="mt-2">{{ __('Your role:') }} {{ __('role.'.auth()->user()->role->value) }}</p>
</x-layout>

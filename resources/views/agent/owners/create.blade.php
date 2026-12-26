<x-layout :title="__('New owner')">
    <h1 class="page-title mb-6">{{ __('New owner') }}</h1>

    <form method="POST" action="{{ route('agent.owners.store') }}" class="max-w-md space-y-5">
        @csrf
        <x-field name="name" :label="__('Owner’s name')" required />
        <x-field name="phone" :label="__('Phone')" type="tel" required />
        <button type="submit" class="btn">{{ __('Save owner') }}</button>
    </form>
</x-layout>

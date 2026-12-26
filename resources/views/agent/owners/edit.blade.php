<x-layout :title="__('Edit owner')">
    <h1 class="page-title mb-6">{{ __('Edit owner') }}</h1>

    <form method="POST" action="{{ route('agent.owners.update', $owner) }}" class="max-w-md space-y-5">
        @csrf
        @method('PUT')
        <x-field name="name" :label="__('Owner’s name')" :value="$owner->name" required />
        <x-field name="phone" :label="__('Phone')" type="tel" :value="$owner->phone" required />
        <button type="submit" class="btn">{{ __('Save owner') }}</button>
    </form>
</x-layout>

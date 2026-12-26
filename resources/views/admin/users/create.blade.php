<x-layout :title="__('Add user')">
    <h1 class="page-title mb-6">{{ __('Add user') }}</h1>

    <form method="POST" action="{{ route('admin.users.store') }}" class="max-w-md space-y-5">
        @csrf

        <x-field name="name" :label="__('Name')" required />
        <x-field name="email" :label="__('Email')" type="email" required />
        <x-field name="phone" :label="__('Phone (optional)')" />

        <div>
            <label for="role" class="mb-1 block font-medium">{{ __('Role') }}</label>
            <select id="role" name="role" required class="input">
                @foreach ($roles as $role)
                    <option value="{{ $role->value }}" @selected(old('role', 'agent') === $role->value)>
                        {{ __("role.{$role->value}") }}
                    </option>
                @endforeach
            </select>
            <x-field-error name="role" />
        </div>

        <x-field name="password" :label="__('Password (at least 8 characters)')" type="password" required />
        <x-field name="password_confirmation" :label="__('Repeat password')" type="password" required />

        <button type="submit" class="btn">{{ __('Create account') }}</button>
    </form>
</x-layout>

<x-layout title="Add user">
    <h1 class="mb-4 text-2xl font-bold">Add user</h1>

    <form method="POST" action="{{ route('admin.users.store') }}" class="max-w-sm space-y-4">
        @csrf

        <div>
            <label for="name">Name</label>
            <input id="name" name="name" type="text" value="{{ old('name') }}" required
                   class="w-full rounded border p-2">
            @error('name')
                <p class="text-sm text-red-700">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="email">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required
                   class="w-full rounded border p-2">
            @error('email')
                <p class="text-sm text-red-700">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="phone">Phone (optional)</label>
            <input id="phone" name="phone" type="text" value="{{ old('phone') }}"
                   class="w-full rounded border p-2">
            @error('phone')
                <p class="text-sm text-red-700">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="role">Role</label>
            <select id="role" name="role" required class="w-full rounded border p-2">
                @foreach ($roles as $role)
                    <option value="{{ $role->value }}" @selected(old('role', 'agent') === $role->value)>
                        {{ ucfirst($role->value) }}
                    </option>
                @endforeach
            </select>
            @error('role')
                <p class="text-sm text-red-700">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password">Password (at least 8 characters)</label>
            <input id="password" name="password" type="password" required
                   class="w-full rounded border p-2">
            @error('password')
                <p class="text-sm text-red-700">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password_confirmation">Repeat password</label>
            <input id="password_confirmation" name="password_confirmation" type="password" required
                   class="w-full rounded border p-2">
        </div>

        <button type="submit" class="rounded bg-gray-900 px-4 py-2 text-white">Create account</button>
    </form>
</x-layout>

<x-layout title="Log in">
    <h1 class="mb-4 text-2xl font-bold">Log in</h1>

    <form method="POST" action="{{ route('login.store') }}" class="max-w-sm space-y-4">
        @csrf

        <div>
            <label for="email">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}"
                   required class="w-full rounded border p-2">
            @error('email')
                <p class="text-sm text-red-700">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password">Password</label>
            <input id="password" name="password" type="password"
                   required class="w-full rounded border p-2">
            @error('password')
                <p class="text-sm text-red-700">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="rounded bg-gray-900 px-4 py-2 text-white">Log in</button>
    </form>
</x-layout>

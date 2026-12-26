<x-layout title="Users">
    <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
        <h1 class="text-2xl font-bold">Users</h1>
        <a href="{{ route('admin.users.create') }}" class="rounded bg-gray-900 px-4 py-2 text-white">Add user</a>
    </div>

    @if (session('status'))
        <p class="mb-4 rounded bg-green-100 p-3 text-green-900">{{ session('status') }}</p>
    @endif

    <ul class="space-y-2">
        @foreach ($users as $user)
            <li class="rounded border bg-white p-3">
                <strong>{{ $user->name }}</strong> ({{ $user->role->value }})<br>
                {{ $user->email }}
                @if ($user->phone)
                    <br>{{ $user->phone }}
                @endif
            </li>
        @endforeach
    </ul>

    <div class="mt-4">{{ $users->links() }}</div>
</x-layout>

<x-layout :title="__('Users')">
    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
        <h1 class="page-title">{{ __('Users') }}</h1>
        <a href="{{ route('admin.users.create') }}" class="btn">{{ __('Add user') }}</a>
    </div>

    <ul class="divide-y divide-line border-y border-line">
        @foreach ($users as $user)
            <li class="grid gap-x-6 py-3 sm:grid-cols-3">
                <span class="font-medium">{{ $user->name }} ({{ __("role.{$user->role->value}") }})</span>
                <span class="break-all">{{ $user->email }}</span>
                <span class="text-soft"><bdi dir="ltr">{{ $user->phone }}</bdi></span>
            </li>
        @endforeach
    </ul>

    <div class="mt-6">{{ $users->links() }}</div>
</x-layout>

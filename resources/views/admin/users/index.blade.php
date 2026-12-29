<x-layout :title="__('Users')">
    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
        <h1 class="page-title">{{ __('Users') }}</h1>
        <a href="{{ route('admin.users.create') }}" class="btn">{{ __('Add user') }}</a>
    </div>

    <ul class="divide-y divide-line border-y border-line">
        @foreach ($users as $user)
            <li class="grid gap-x-6 py-3 sm:grid-cols-4 sm:items-center">
                <span class="font-medium">{{ $user->name }} ({{ __("role.{$user->role->value}") }})</span>
                <span class="break-all">{{ $user->email }}</span>
                <span class="text-soft"><bdi dir="ltr">{{ $user->phone }}</bdi></span>
                @unless ($user->is(auth()->user()))
                    <form method="POST" action="{{ route('admin.users.destroy', $user) }}" class="mt-2 sm:mt-0 sm:text-end"
                          onsubmit="return confirm({{ Js::from(__('Delete the account of :name?', ['name' => $user->name])) }})">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-quiet">{{ __('Delete') }}</button>
                    </form>
                @endunless
            </li>
        @endforeach
    </ul>

    <div class="mt-6">{{ $users->links() }}</div>
</x-layout>

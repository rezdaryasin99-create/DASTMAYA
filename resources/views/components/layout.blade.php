@props(['title' => 'DASTPAK'])

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-50 text-gray-900">
    <header class="border-b bg-white">
        <nav class="mx-auto flex max-w-4xl flex-wrap items-center gap-4 p-4">
            <span class="font-bold">DASTPAK</span>

            @auth
                <a href="{{ route('dashboard') }}">Dashboard</a>

                @if (auth()->user()->hasRole(App\Enums\Role::Admin))
                    <a href="{{ route('admin.users.index') }}">Users</a>
                @endif

                <form method="POST" action="{{ route('logout') }}" class="ml-auto">
                    @csrf
                    <button type="submit">Log out</button>
                </form>
            @endauth
        </nav>
    </header>

    <main class="mx-auto max-w-4xl p-4">
        {{ $slot }}
    </main>
</body>
</html>

@props(['title' => 'DASTPAK'])

@php($isStaff = auth()->user()?->hasRole(App\Enums\Role::Agent, App\Enums\Role::Admin))

<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ config('dastpak.languages')[app()->getLocale()]['dir'] }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col bg-white text-ink">
    <header>
        <nav class="mx-auto flex max-w-6xl flex-wrap items-center gap-x-6 gap-y-3 px-4 py-3">
            <a href="{{ route('home') }}" class="me-auto text-accent"><x-logo /></a>

            <a href="{{ route('properties.index') }}" class="hidden hover:text-accent sm:block">{{ __('Land and houses') }}</a>
            <a href="{{ route('website-requests.create') }}" class="hidden hover:text-accent sm:block">{{ __('Write what you want') }}</a>

            <x-language-links />
        </nav>

        @if ($isStaff)
            <nav aria-label="{{ __('Office') }}" class="overflow-x-auto bg-ink text-white">
                <div class="mx-auto flex max-w-6xl gap-6 px-4 py-3 whitespace-nowrap">
                    <x-office-link route="dashboard">{{ __('Today') }}</x-office-link>
                    <x-office-link route="agent.properties.index">{{ __('Property board') }}</x-office-link>
                    <x-office-link route="agent.buyer-requests.index">{{ __('Buyers') }}</x-office-link>
                    <x-office-link route="agent.owners.index">{{ __('Owners') }}</x-office-link>

                    @if (auth()->user()->hasRole(App\Enums\Role::Admin))
                        <x-office-link route="admin.areas.index">{{ __('Areas') }}</x-office-link>
                        <x-office-link route="admin.users.index">{{ __('Users') }}</x-office-link>
                    @endif
                    <form method="POST" action="{{ route('logout') }}" class="ms-auto">
                        @csrf
                        <button type="submit" class="cursor-pointer underline-offset-8 hover:underline">{{ __('Log out') }}</button>
                    </form>
                </div>
            </nav>
        @endif
    </header>

    @if (session('success') ?? session('status'))
        <p role="status" class="bg-wash px-4 py-3 text-center font-medium text-accent-dark">
            {{ session('success') ?? session('status') }}
        </p>
    @endif

    {{-- "hero" and "after" are for parts that are as wide as the screen. --}}
    {{ $hero ?? '' }}

    <main class="mx-auto w-full max-w-6xl flex-1 px-4 py-8">
        {{ $slot }}
    </main>

    {{ $after ?? '' }}

    <footer class="bg-ink text-white">
        <div class="mx-auto grid max-w-6xl gap-8 px-4 py-12 text-lg sm:grid-cols-3">
            <x-logo />
            <div class="space-y-2">
                <p class="flex items-center gap-2"><x-icon name="place" />{{ __(config('dastpak.address')) }}</p>
                <x-office-contact />
            </div>
            <p class="flex flex-col gap-2 sm:items-end">
                @guest
                    <a href="{{ route('login') }}" class="hover:underline">{{ __('Office login') }}</a>
                @endguest
                <a href="{{ route('photo-credits') }}" class="hover:underline">{{ __('Photo credits') }}</a>
            </p>
        </div>
    </footer>

    {{-- On a phone, customers always see the call button. --}}
    @if (! $isStaff && config('dastpak.phone'))
        <div class="sticky bottom-0 border-t border-line bg-white p-3 sm:hidden">
            <x-call-button class="flex w-full" />
        </div>
    @endif
</body>
</html>

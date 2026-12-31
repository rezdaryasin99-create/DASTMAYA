@props(['title' => 'DASTMAYA'])

@php($isStaff = auth()->user()?->hasRole(App\Enums\Role::Agent, App\Enums\Role::Admin))

<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ config('dastmaya.languages')[app()->getLocale()]['dir'] }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col bg-white text-ink">
    <header>
        <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-x-2 px-4 lg:gap-x-10">
            <a href="{{ route('home') }}" class="py-3 text-accent"><x-logo /></a>

            {{-- On a phone, the menu goes under the logo, with every word visible. --}}
            <nav aria-label="{{ __('Menu') }}" class="order-last flex w-full justify-between lg:order-none lg:me-auto lg:w-auto lg:gap-8 lg:self-stretch lg:*:content-center">
                <x-menu-link route="home">{{ __('Home') }}</x-menu-link>
                <x-menu-link route="properties.index">{{ __('Properties') }}</x-menu-link>
                <x-menu-link route="about">{{ __('About us') }}</x-menu-link>
                <x-menu-link route="contact">{{ __('Contact us') }}</x-menu-link>
            </nav>

            <x-language-links />
        </div>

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

    @if ($slot->isNotEmpty())
        <main class="mx-auto w-full max-w-6xl flex-1 px-4 py-8">
            {{ $slot }}
        </main>
    @endif

    {{ $after ?? '' }}

    <footer class="bg-ink text-white">
        <div class="mx-auto grid max-w-6xl gap-8 px-4 py-12 text-lg lg:grid-cols-3">
            <x-logo class="justify-self-start" />
            <div class="space-y-2">
                <a href="{{ config('dastmaya.map_url') }}" target="_blank" rel="noopener" class="flex items-center gap-2 hover:underline"><x-icon name="place" />{{ __(config('dastmaya.address')) }}</a>
                <x-office-contact />
            </div>
            <p class="flex flex-col gap-2 lg:items-end">
                @guest
                    <a href="{{ route('login') }}" class="hover:underline">{{ __('Office login') }}</a>
                @endguest
                <a href="{{ route('photo-credits') }}" class="hover:underline">{{ __('Photo credits') }}</a>
            </p>
        </div>
    </footer>

    {{-- On a phone, customers always see the call button. --}}
    @if (! $isStaff && config('dastmaya.phone'))
        <div class="sticky bottom-0 border-t border-line bg-white p-3 sm:hidden">
            <x-call-button class="flex w-full" />
        </div>
    @endif
</body>
</html>

@props(['route'])

{{-- One word in the top menu. The page you are on gets a blue line and blue letters. --}}
@php($isCurrent = request()->routeIs($route, Str::before($route, '.').'.*'))

<a href="{{ route($route) }}" @if ($isCurrent) aria-current="page" @endif
   @class(['border-b-4 py-2 text-[0.9rem] font-semibold whitespace-nowrap sm:text-lg lg:border-t-4 lg:border-b-0', 'border-accent text-accent' => $isCurrent, 'border-transparent hover:border-line hover:text-accent' => ! $isCurrent])>{{ $slot }}</a>

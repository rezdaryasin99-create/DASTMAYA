@props(['route'])

@php($isCurrent = request()->routeIs(Str::beforeLast($route, '.index').'*'))

<a href="{{ route($route) }}" @if ($isCurrent) aria-current="page" @endif
   @class(['underline-offset-8 hover:underline', 'font-semibold underline decoration-2' => $isCurrent])>{{ $slot }}</a>

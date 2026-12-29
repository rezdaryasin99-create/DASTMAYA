@props(['name'])

{{-- Small line drawings. They help people who do not read every word. --}}
@php
    $paths = [
        'phone' => 'M6 3h3l2 5-2.5 1.5a11 11 0 0 0 6 6L16 13l5 2v3a3 3 0 0 1-3 3A15 15 0 0 1 3 6a3 3 0 0 1 3-3Z',
        'size' => 'M4 10V4h6M20 14v6h-6M4 4l6 6M20 20l-6-6',
        'street' => 'M8 3 4 21M16 3l4 18M12 4v3M12 11v3M12 18v3',
        'bed' => 'M3 19V6M3 16h18M21 19v-5a3 3 0 0 0-3-3H3M7 11V9h4v2',
        'bath' => 'M3 12h18v2a5 5 0 0 1-5 5H8a5 5 0 0 1-5-5ZM6 12V6a2 2 0 0 1 4 0M7 19l-1 2M17 19l1 2',
        'place' => 'M12 21s7-6 7-11a7 7 0 0 0-14 0c0 5 7 11 7 11ZM12 12.5a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5Z',
        'person' => 'M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8ZM4 21a8 8 0 0 1 16 0',
        'write' => 'M4 20h4L19 9l-4-4L4 16ZM13 7l4 4',
        'search' => 'M11 18a7 7 0 1 0 0-14 7 7 0 0 0 0 14ZM16 16l5 5',
        'message' => 'M4 5h16v11H10l-5 4v-4H4ZM8 9h8M8 12h5',
        'done' => 'M4 13l5 5L20 6',
    ];
@endphp

<svg viewBox="0 0 24 24" aria-hidden="true" {{ $attributes->merge(['class' => 'size-6 shrink-0 fill-none stroke-current stroke-2']) }}
     stroke-linecap="round" stroke-linejoin="round"><path d="{{ $paths[$name] }}" /></svg>

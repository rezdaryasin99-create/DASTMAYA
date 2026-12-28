{{-- A shiny blue map pin. The gradient goes from light blue to dark blue, so the pin looks round. --}}
<svg viewBox="0 0 60 84" aria-hidden="true" {{ $attributes }}>
    <defs>
        <linearGradient id="pin" x1="0" y1="0" x2="1" y2="1">
            <stop offset="0" stop-color="#5cc3ff" />
            <stop offset="0.5" stop-color="#1557ff" />
            <stop offset="1" stop-color="#0a2f9e" />
        </linearGradient>
    </defs>
    <ellipse cx="30" cy="79" rx="20" ry="4" fill="#000" opacity="0.35" />
    <path fill="url(#pin)" fill-rule="evenodd" d="M30 2C14 2 3 13 3 28c0 19 27 50 27 50s27-31 27-50C57 13 46 2 30 2Zm0 14a12 12 0 1 1 0 24 12 12 0 0 1 0-24Z" />
    <path fill="none" stroke="#fff" stroke-width="3" stroke-linecap="round" opacity="0.6" d="M9 27C10 16 17 9 27 8" />
</svg>

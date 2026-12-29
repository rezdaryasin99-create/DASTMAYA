{{-- Three photos in diamond frames, with blue stripes and thin white lines. It is only decoration, so screen readers skip it. --}}
@php
    // The middle of each diamond, its size from the middle to a corner, and its photo.
    $diamonds = [
        ['x' => 340, 'y' => 422, 'size' => 325, 'photo' => 'login-house.jpg'],
        ['x' => 692, 'y' => 212, 'size' => 190, 'photo' => 'login-sofa.jpg'],
        ['x' => 552, 'y' => 775, 'size' => 190, 'photo' => 'login-kitchen.jpg'],
    ];
@endphp

<svg viewBox="0 0 980 1010" preserveAspectRatio="xMaxYMid meet" aria-hidden="true" {{ $attributes->merge(['class' => 'overflow-visible']) }}>
    <g class="fill-accent">
        <path d="M-120-400h165L562 118l-81 80Z" />
        <path d="M310-400h952L786 76Z" />
        <path d="m646 483-81 82 1000 1000 81-82Z" />
    </g>
    <g class="fill-none stroke-white" stroke-width="2" opacity="0.8">
        <path d="M-310-400 260 170M-143-400 424 167" />
        <path d="M1741 1387 741 387l-83 82 1000 1000" />
    </g>

    @foreach ($diamonds as ['x' => $x, 'y' => $y, 'size' => $size, 'photo' => $photo])
        @php($shape = "M$x ".($y - $size).'l'."$size $size-$size $size-$size-{$size}Z")
        <clipPath id="diamond-{{ $loop->index }}"><path d="{{ $shape }}" /></clipPath>
        <image href="{{ asset("images/$photo") }}" x="{{ $x - $size }}" y="{{ $y - $size }}" width="{{ $size * 2 }}" height="{{ $size * 2 }}"
               preserveAspectRatio="xMidYMid slice" clip-path="url(#diamond-{{ $loop->index }})" />
        <path d="{{ $shape }}" class="fill-none stroke-white" stroke-width="12" />
    @endforeach
</svg>

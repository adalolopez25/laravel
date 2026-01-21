@props([
    'color' => 'blue',
    'size' => 'md',
    'href' => null  {{-- El href va aquí --}}
])

@php
    $colors = [
        'blue'  => 'bg-blue-500 text-white',
        'red'   => 'bg-red-500 text-white',
        'green' => 'bg-green-500 text-white',
    ];

    $sizes = [
        'sm' => 'px-3 py-1 text-sm',
        'md' => 'px-5 py-2.5 text-base',
        'lg' => 'px-8 py-4 text-xl',
    ];

    $claseColor = $colors[$color] ?? $colors['blue'];
    $claseSize = $sizes[$size] ?? $sizes['md'];

    // Unimos las clases en una sola variable
    $classes = "$claseColor $claseSize cursor-pointer rounded-lg font-bold transition-all hover:opacity-90";
@endphp

@if($href) {{-- Usamos $ para variables --}}
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </a>
@else
    <button {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </button>
@endif

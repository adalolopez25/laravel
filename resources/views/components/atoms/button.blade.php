@props([
    'color' => 'blue',
    'size' => 'md',
<<<<<<< HEAD
])

@php
    // diccionario de tamaños
    $sizes = [
        'sm' => 'px-2 py-1 text-xs',
        'md' => 'px-4 py-2 text-sm',
        'lg' => 'px-6 py-3 text-lg',
    ];

    $colors = [
        'blue' => 'bg-blue-400 hover:bg-blue-600 cursor-pointer transition-all duration-300',
        'red' => 'bg-red-400 hover:bg-red-600 cursor-pointer transition-all duration-300'
    ];

    $sizeClass = $sizes[$size] ?? $sizes['md'];
    $colorClass = $colors[$color] ?? $colors['blue']
@endphp

<button
    {{ $attributes->merge([
        'type' => 'submit',
        'class' => " $sizeClass $colorClass font-semibold transition-all  px-4 py-2 rounded text-white bg-$color-500 hover:bg-$color-600",
    ]) }}>
    {{ $slot }}
</button>
=======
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
>>>>>>> bc49528e9d5915282c7da24b1313f9c67990e63f

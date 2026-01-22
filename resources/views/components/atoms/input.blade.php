<<<<<<< HEAD
@props(['type' => 'text', 'placeholder' => ''])

<input
    type="{{ $type }}"
    placeholder="{{ $placeholder }}"
    {{ $attributes->merge([
        'class' => 'w-full border-2 border-gray-300 p-2 rounded focus:border-blue-500 outline-none transition'
    ]) }}
>
=======
@props([
    'label' => '',
    'name' => '',
    'type' => 'text',
    'placeholder' => '',
    'value' => ''
])

<div class="w-full flex flex-col gap-2">
    @if($label)
        <label for="{{ $name }}" class="text-sm font-medium text-slate-400 uppercase tracking-wider">
            {{ $label }}
        </label>
    @endif

    <input
        type="{{ $type }}"
        name="{{ $name }}"
        id="{{ $name }}"
        value="{{ $value }}"
        placeholder="{{ $placeholder }}"
        class="w-full bg-slate-950 border border-slate-700 rounded-lg p-3 text-white
               placeholder:text-slate-600 outline-none transition-all
               focus:border-blue-500 focus:ring-1 focus:ring-blue-500/50 shadow-sm"
    >
</div>
>>>>>>> bc49528e9d5915282c7da24b1313f9c67990e63f

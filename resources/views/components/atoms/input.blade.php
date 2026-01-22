@props(['type' => 'text', 'placeholder' => ''])

<input
    type="{{ $type }}"
    placeholder="{{ $placeholder }}"
    {{ $attributes->merge([
        'class' => 'w-full border-2 border-gray-300 p-2 rounded focus:border-blue-500 outline-none transition'
    ]) }}
>

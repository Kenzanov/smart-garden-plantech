@props([
    'variant' => 'default',
    'class' => '',
])

@php
    $variants = [
        'default' => 'card',
        'hero' => 'card-hero',
        'sky' => 'card-sky',
        'peach' => 'card-peach',
        'sage' => 'card-sage',
        'bone' => 'card-bone',
    ];
    $classes = $variants[$variant] ?? $variants['default'];
    $classes .= ' ' . $class;
@endphp

<div class="{{ $classes }}" {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</div>
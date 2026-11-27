@props([
    'variant' => 'primary',
    'type' => 'button',
    'disabled' => false,
    'href' => null,
    'class' => '',
    'size' => 'md',
])

@php
    $variants = [
        'primary' => 'btn-primary',
        'secondary' => 'btn-secondary',
        'nav' => 'btn-nav',
        'danger' => 'btn-danger',
        'blue' => 'btn-blue',
        'outline-white' => 'btn-outline-white',
    ];
    $variantClass = $variants[$variant] ?? $variants['primary'];

    $sizeClasses = [
        'sm' => 'btn-sm',
        'md' => '',
        'lg' => 'btn-lg',
    ];
    $sizeClass = $sizeClasses[$size] ?? $sizeClasses['md'];

    $classes = trim('btn ' . $variantClass . ' ' . $sizeClass . ' ' . $class);
@endphp

@if ($href)
    <a href="{{ $href }}" class="{{ $classes }}" {{ $attributes->except('class') }}>
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" class="{{ $classes }}" {{ $attributes->merge(['disabled' => $disabled]) }}>
        {{ $slot }}
    </button>
@endif

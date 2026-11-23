@props([
    'variant' => 'primary',
    'type' => 'button',
    'disabled' => false,
    'href' => null,
    'class' => '',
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
    $classes = $variants[$variant] ?? $variants['primary'];
    $classes .= ' ' . $class;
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
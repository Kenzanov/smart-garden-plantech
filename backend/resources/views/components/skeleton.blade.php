@props([
    'type' => 'text',
    'class' => '',
    'count' => 1,
])

@php
    $widths = [
        'text' => ['100%', '80%', '60%'],
        'avatar' => '8px',
        'button' => '200px',
        'circle' => '40px',
    ];
@endphp

<div class="space-y-3 {{ $class }}" {{ $attributes->merge(['class' => $class]) }}>
    @for ($i = 0; $i < $count; $i++)
        @if ($type === 'text')
            <div class="h-4 animate-pulse rounded-full bg-ash-gray" style="width: {{ $widths['text'][$i % 3] }};"></div>
        @elseif ($type === 'card-header')
            <div class="h-6 mb-4 animate-pulse rounded-full bg-ash-gray" style="width: 60%;"></div>
            <div class="h-4 mb-2 animate-pulse rounded-full bg-ash-gray" style="width: 35%;"></div>
        @elseif ($type === 'gauge')
            <div class="w-48 h-48 bg-ash-gray rounded-full animate-pulse flex items-center justify-center">
                <div class="w-24 h-24 bg-pure-white/50 rounded-full animate-pulse"></div>
            </div>
        @elseif ($type === 'circle')
            <div class="w-10 h-10 animate-pulse rounded-full bg-ash-gray"></div>
        @elseif ($type === 'button')
            <div class="h-10 animate-pulse rounded-[var(--radius-pill)] bg-ash-gray" style="width: {{ $widths['button'] }};"></div>
        @endif
    @endfor
</div>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#07503f">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Plantech — Smart Garden' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="overflow-x-clip font-sans bg-bone text-charcoal">
    {{-- Fixed wrapper: marquee strip + header always on top --}}
    <div class="fixed inset-x-0 top-0 z-50">
        {{-- Marquee Strip --}}
        <div class="marquee-strip" aria-hidden="true">
            <div class="marquee-content container-main">
                @foreach(range(1, 6) as $i)
                    <span class="marquee-item">
                        <svg class="marquee-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polyline points="20 6 9 17 4 12"></polyline>
                        </svg>
                        Plantech Smart Garden — Penyiraman otomatis, tanaman sehat, air hemat
                    </span>
                @endforeach
            </div>
        </div>

        {{-- Header --}}
        @include('components.header')
    </div>

    {{-- Main Content --}}
    <main id="main-content" @if(!request()->is('/')) class="pt-[7rem]" @endif>
        @yield('content')
    </main>

    {{-- Footer --}}
    @include('components.footer')

    {{-- Alpine.js for interactivity --}}
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    {{-- Chatbot AI --}}
    @include('components.chatbot')
</body>
</html>
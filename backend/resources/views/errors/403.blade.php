@extends('layouts.app')

@section('title', '403 — Akses Dilarang · Plantech')
@section('content')
<div class="section-bone min-h-[calc(100vh-7rem)] flex flex-col items-center justify-center py-20 reveal">
    <div class="container-main text-center max-w-md">
        <div class="inline-flex items-center justify-center w-16 h-16 bg-forest-ink text-pure-white rounded-full mb-6">
            <svg class="w-8 h-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <circle cx="12" cy="8" r="7"></circle>
                <path d="M8.21 13.82A7 7 0 0 1 20 13c0 3.73-2.47 6.77-5.79 7.25"></path>
            </svg>
        </div>
        <h1 class="font-serif text-display tracking-[-0.012em] mb-4 text-forest-ink">403</h1>
        <h2 class="font-serif text-heading-lg tracking-[-0.012em] mb-3 text-charcoal">Akses Dilarang</h2>
        <p class="text-body text-charcoal/80 max-w-[60ch] mx-auto mb-8">
            Anda tidak memiliki izin untuk mengakses halaman ini. Jika Anda berpikir ini adalah kesalahan, silakan hubungi administrator.
        </p>
        <a href="{{ route('dashboard') }}" class="btn-primary">
            Kembali ke Dashboard
        </a>
    </div>
</div>
@endsection

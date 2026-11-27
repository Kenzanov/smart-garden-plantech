@extends('layouts.app')

@section('title', '500 — Kesalahan Server · Plantech')
@section('content')
<div class="section-bone min-h-[calc(100vh-7rem)] flex flex-col items-center justify-center py-20 reveal">
    <div class="container-main text-center max-w-md">
        <div class="inline-flex items-center justify-center w-16 h-16 bg-forest-ink text-pure-white rounded-full mb-6">
            <svg class="w-8 h-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
            </svg>
        </div>
        <h1 class="font-serif text-display tracking-[-0.012em] mb-4 text-forest-ink">500</h1>
        <h2 class="font-serif text-heading-lg tracking-[-0.012em] mb-3 text-charcoal">Kesalahan Server</h2>
        <p class="text-body text-charcoal/80 max-w-[60ch] mx-auto mb-8">
            Terjadi kesalahan pada server. Tim kami telah menerima pemberitahuan mengenai masalah ini.
        </p>
        <a href="{{ route('dashboard') }}" class="btn-primary">
            Kembali ke Dashboard
        </a>
    </div>
</div>
@endsection

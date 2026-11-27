@extends('layouts.app')

@section('title', '419 — Sesi Kedaluwarsa · Plantech')
@section('content')
<div class="section-bone min-h-[calc(100vh-7rem)] flex flex-col items-center justify-center py-20 reveal">
    <div class="container-main text-center max-w-md">
        <div class="inline-flex items-center justify-center w-16 h-16 bg-forest-ink text-pure-white rounded-full mb-6">
            <svg class="w-8 h-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
        </div>
        <h1 class="font-serif text-display tracking-[-0.012em] mb-4 text-forest-ink">419</h1>
        <h2 class="font-serif text-heading-lg tracking-[-0.012em] mb-3 text-charcoal">Sesi Kedaluwarsa</h2>
        <p class="text-body text-charcoal/80 max-w-[60ch] mx-auto mb-8">
            Sesi Anda telah kedaluwarsa. Silakan masuk kembali untuk melanjutkan.
        </p>
        <a href="{{ route('login') }}" class="btn-primary">
            Masuk Kembali
        </a>
    </div>
</div>
@endsection

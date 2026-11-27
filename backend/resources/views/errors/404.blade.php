@extends('layouts.app')

@section('title', '404 — Halaman Tidak Ditemukan · Plantech')
@section('content')
<div class="section-bone min-h-[calc(100vh-7rem)] flex flex-col items-center justify-center py-20 reveal">
    <div class="container-main text-center max-w-md">
        <div class="inline-flex items-center justify-center w-16 h-16 bg-forest-ink text-pure-white rounded-full mb-6">
            <svg class="w-8 h-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
            </svg>
        </div>
        <h1 class="font-serif text-display tracking-[-0.012em] mb-4 text-forest-ink">404</h1>
        <h2 class="font-serif text-heading-lg tracking-[-0.012em] mb-3 text-charcoal">Halaman Tidak Ditemukan</h2>
        <p class="text-body text-charcoal/80 max-w-[60ch] mx-auto mb-8">
            Halaman yang Anda cari tidak tersedia. Mungkin alamat telah berubah atau halaman telah dihapus.
        </p>
        <a href="{{ route('dashboard') }}" class="btn-primary">
            Kembali ke Dashboard
        </a>
    </div>
</div>
@endsection

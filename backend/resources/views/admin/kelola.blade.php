@extends('layouts.app')

@section('title', 'Kelola — Plantech Admin')

@section('content')
    <section class="section-bone pt-12">
        <div class="container-main">
            <header class="mb-8 flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                <div>
                    <h1 class="font-serif text-heading leading-[1.15] tracking-[-0.012em] mb-2">Kelola</h1>
                    <p class="text-body text-pewter">Panel administrasi sistem</p>
                </div>
                <span class="inline-flex items-center gap-1 self-start px-3 py-1 bg-forest-ink/10 text-forest-ink text-body-sm rounded-[var(--radius-pill)] font-medium sm:mt-3">
                    <span class="w-2 h-2 rounded-full bg-forest-ink"></span>
                    Admin
                </span>
            </header>

            <div class="grid grid-cols-1 items-stretch gap-6 md:grid-cols-3">
                <x-card variant="sky" class="card flex h-full flex-col">
                    <h3 class="font-serif text-2xl tracking-[-0.012em]">Pengguna</h3>
                    <p class="mt-2 mb-5 text-sm leading-relaxed text-charcoal/80">Kelola akun pengguna sistem</p>
                    <a href="{{ route('admin.users') }}" class="btn-primary group mt-auto inline-flex items-center gap-2 self-start rounded-full px-5 py-2.5 text-sm font-medium text-pure-white transition-colors hover:bg-[#0b6750] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-forest-ink focus-visible:ring-offset-2">Buka Manajemen
                        <svg class="h-4 w-4 transition-transform duration-200 group-hover:translate-x-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true" focusable="false"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 6l6 6-6 6"/></svg>
                    </a>
                </x-card>

                <x-card variant="peach" class="card flex h-full flex-col">
                    <h3 class="font-serif text-2xl tracking-[-0.012em]">Perangkat</h3>
                    <p class="mt-2 mb-5 text-sm leading-relaxed text-charcoal/80">Kelola perangkat IoT terdaftar</p>
                    <a href="{{ route('admin.devices') }}" class="btn-primary group mt-auto inline-flex items-center gap-2 self-start rounded-full px-5 py-2.5 text-sm font-medium text-pure-white transition-colors hover:bg-[#0b6750] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-forest-ink focus-visible:ring-offset-2">Buka Manajemen
                        <svg class="h-4 w-4 transition-transform duration-200 group-hover:translate-x-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true" focusable="false"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 6l6 6-6 6"/></svg>
                    </a>
                </x-card>

                <x-card variant="sage" class="card flex h-full flex-col">
                    <h3 class="font-serif text-2xl tracking-[-0.012em]">Log Aktivitas</h3>
                    <p class="mt-2 mb-5 text-sm leading-relaxed text-charcoal/80">Lihat riwayat aktivitas sistem</p>
                    <a href="{{ route('admin.activity-logs') }}" class="btn-primary group mt-auto inline-flex items-center gap-2 self-start rounded-full px-5 py-2.5 text-sm font-medium text-pure-white transition-colors hover:bg-[#0b6750] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-forest-ink focus-visible:ring-offset-2">Buka Log
                        <svg class="h-4 w-4 transition-transform duration-200 group-hover:translate-x-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true" focusable="false"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 6l6 6-6 6"/></svg>
                    </a>
                </x-card>
            </div>

            <div class="mt-8">
                <x-card variant="default">
                    <h3 class="font-serif text-subheading tracking-[-0.012em] mb-5">Ringkasan Sistem</h3>
                    <div class="grid grid-cols-2 gap-4 text-center lg:grid-cols-4">
                        <div class="p-4 bg-ash-gray rounded-[var(--radius-card)]">
                            <p class="font-serif text-4xl lining-nums tabular-nums text-forest-ink">{{ $stats['users'] ?? 0 }}</p>
                            <p class="mt-1 text-sm text-pewter">Total Pengguna</p>
                        </div>
                        <div class="p-4 bg-ash-gray rounded-[var(--radius-card)]">
                            <p class="font-serif text-4xl lining-nums tabular-nums text-forest-ink">{{ $stats['devices'] ?? 0 }}</p>
                            <p class="mt-1 text-sm text-pewter">Total Perangkat</p>
                        </div>
                        <div class="p-4 bg-ash-gray rounded-[var(--radius-card)]">
                            <p class="font-serif text-4xl lining-nums tabular-nums text-forest-ink">{{ $stats['online_devices'] ?? 0 }}</p>
                            <p class="mt-1 text-sm text-pewter">Perangkat Online</p>
                        </div>
                        <div class="p-4 bg-ash-gray rounded-[var(--radius-card)]">
                            <p class="font-serif text-4xl lining-nums tabular-nums text-forest-ink">{{ $stats['readings_today'] ?? 0 }}</p>
                            <p class="mt-1 text-sm text-pewter">Pembacaan Hari Ini</p>
                        </div>
                    </div>
                </x-card>
            </div>
        </div>
    </section>
@endsection
@extends('layouts.app')

@section('title', 'Kelola — Plantech Admin')

@section('content')
    <section class="section-bone">
        <div class="container-main">
            <header class="mb-12 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h1 class="font-serif text-heading tracking-[-0.012em] mb-2">Kelola</h1>
                    <p class="text-body text-pewter">Panel administrasi sistem</p>
                </div>
                <span class="inline-flex items-center gap-1 px-3 py-1 bg-forest-ink/10 text-forest-ink text-body-sm rounded-[var(--radius-pill)] font-medium">
                    <span class="w-2 h-2 rounded-full bg-forest-ink"></span>
                    Admin
                </span>
            </header>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <x-card variant="sky">
                    <h3 class="font-serif text-subheading tracking-[-0.012em] mb-4">Pengguna</h3>
                    <p class="text-body text-charcoal/80 mb-4">Kelola akun pengguna sistem</p>
                    <a href="{{ route('admin.users') }}" class="btn-primary inline-block">Buka Manajemen</a>
                </x-card>

                <x-card variant="peach">
                    <h3 class="font-serif text-subheading tracking-[-0.012em] mb-4">Perangkat</h3>
                    <p class="text-body text-charcoal/80 mb-4">Kelola perangkat IoT terdaftar</p>
                    <a href="{{ route('admin.devices') }}" class="btn-primary inline-block">Buka Manajemen</a>
                </x-card>

                <x-card variant="sage">
                    <h3 class="font-serif text-subheading tracking-[-0.012em] mb-4">Log Aktivitas</h3>
                    <p class="text-body text-charcoal/80 mb-4">Lihat riwayat aktivitas sistem</p>
                    <a href="{{ route('admin.activity-logs') }}" class="btn-primary inline-block">Buka Log</a>
                </x-card>
            </div>

            <div class="mt-8">
                <x-card variant="default">
                    <h3 class="font-serif text-subheading tracking-[-0.012em] mb-4">Ringkasan Sistem</h3>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-center">
                        <div class="p-4 bg-ash-gray rounded-[var(--radius-card)]">
                            <p class="font-serif text-heading-lg text-forest-ink">{{ $stats['users'] ?? 0 }}</p>
                            <p class="text-body-sm text-pewter">Total Pengguna</p>
                        </div>
                        <div class="p-4 bg-ash-gray rounded-[var(--radius-card)]">
                            <p class="font-serif text-heading-lg text-forest-ink">{{ $stats['devices'] ?? 0 }}</p>
                            <p class="text-body-sm text-pewter">Total Perangkat</p>
                        </div>
                        <div class="p-4 bg-ash-gray rounded-[var(--radius-card)]">
                            <p class="font-serif text-heading-lg text-forest-ink">{{ $stats['online_devices'] ?? 0 }}</p>
                            <p class="text-body-sm text-pewter">Perangkat Online</p>
                        </div>
                        <div class="p-4 bg-ash-gray rounded-[var(--radius-card)]">
                            <p class="font-serif text-heading-lg text-forest-ink">{{ $stats['readings_today'] ?? 0 }}</p>
                            <p class="text-body-sm text-pewter">Pembacaan Hari Ini</p>
                        </div>
                    </div>
                </x-card>
            </div>
        </div>
    </section>
@endsection
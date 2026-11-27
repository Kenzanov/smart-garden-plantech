@extends('layouts.app')

@section('title', 'Dashboard — Plantech')

@section('content')
<div class="section-bone">
    <div class="container-main">
        {{-- Page Title / Breadcrumb --}}
        <header class="mb-8">
            <nav class="flex items-center gap-2 text-body-sm text-pewter mb-4" aria-label="Breadcrumb">
                <a href="/" class="hover:text-forest-ink transition-colors">Beranda</a>
                <span>/</span>
                <span class="text-charcoal font-medium">Dashboard</span>
            </nav>
            <h1 class="font-serif text-heading tracking-[-0.012em] mb-2">Dashboard</h1>
            <p class="text-body text-charcoal/80 max-w-[60ch]">Pantau kondisi tanaman dan kendalikan penyiraman dari sini.</p>
        </header>

        {{-- Sidebar Navigation --}}
        <div class="flex flex-col lg:flex-row gap-6 pt-[7rem]">
            {{-- Sidebar --}}
            <aside class="lg:w-64 flex-shrink-0 sticky top-[7rem]">
                <nav class="bg-pure-white rounded-[var(--radius-card)] border border-moss p-4" aria-label="Navigasi dashboard">
                    <ul class="space-y-2">
                        <li>
                            <a href="{{ route('dashboard') }}" class="nav-pill-item active block" aria-current="page">
                                <svg class="w-5 h-5 inline mr-2" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <rect x="3" y="3" width="7" height="7" rx="1"></rect>
                                    <rect x="14" y="3" width="7" height="7" rx="1"></rect>
                                    <rect x="3" y="14" width="7" height="7" rx="1"></rect>
                                    <rect x="14" y="14" width="7" height="7" rx="1"></rect>
                                </svg>
                                Dashboard
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('riwayat') }}" class="nav-pill-item block">
                                <svg class="w-5 h-5 inline mr-2" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path d="M3 3v18h18"></path>
                                    <path d="m19 9-5 5-4-4-3 3"></path>
                                </svg>
                                Riwayat
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('pengaturan') }}" class="nav-pill-item block">
                                <svg class="w-5 h-5 inline mr-2" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <circle cx="12" cy="12" r="3"></circle>
                                    <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"></path>
                                </svg>
                                Pengaturan
                            </a>
                        </li>
                        @if (Auth::user()->isAdmin())
                            <li>
                                <a href="{{ route('admin.kelola') }}" class="nav-pill-item block">
                                    <svg class="w-5 h-5 inline mr-2" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                                    </svg>
                                    Kelola
                                </a>
                            </li>
                        @endif
                    </ul>
                </nav>

                {{-- Device Selector (if multiple devices) --}}
                @if ($devices->count() > 1)
                    <div class="mt-4 bg-pure-white rounded-[var(--radius-card)] border border-moss p-4">
                        <h3 class="font-serif text-subheading tracking-[-0.012em] mb-3">Pilih Perangkat</h3>
                        <select id="device-selector" class="input" wire:model.live="selectedDeviceId">
                            <option value="">-- Pilih Perangkat --</option>
                            @foreach ($devices as $device)
                                <option value="{{ $device->id_device }}" {{ request()->routeIs('dashboard') ? '' : '' }}>
                                    {{ $device->nama_perangkat }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                @endif
            </aside>

            {{-- Main Content --}}
            <main class="flex-1 min-w-0">
                @if (session('success'))
                    <div class="mb-6 p-4 bg-sage-card border border-moss rounded-[var(--radius-card)] text-forest-ink" role="alert">
                        {{ session('success') }}
                    </div>
                @endif

                @if ($devices->isEmpty())
                    <x-card variant="default" class="text-center py-16">
                        <svg class="w-16 h-16 mx-auto text-pewter mb-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                        </svg>
                        <h2 class="font-serif text-heading tracking-[-0.012em] mb-2">Belum Ada Perangkat</h2>
                        <p class="text-body text-pewter mb-6">Anda belum memiliki perangkat yang terdaftar.</p>
                        <a href="{{ route('admin.kelola') }}" class="btn-primary">Kelola Perangkat</a>
                    </x-card>
                @else
                    @foreach ($devices as $device)
<div x-data="deviceDashboard({{ $device->id_device }})" x-init="init()" class="device-dashboard" :key="device.id_device" x-cloak>
    {{-- Confirmation Dialog --}}
    <x-confirm-dialog id="confirm-pump-off"
                      title="Matikan Pompa"
                      message="Pompa akan segera dimatikan. Pastikan ini adalah keputusan yang tepat untuk tanaman Anda."
                      confirm-label="Ya, Matikan Pompa"
                      cancel-label="Batal"
                      confirm-variant="danger"
                      x-bind:open="showConfirm"
                      @close="showConfirm = false"
                      @confirm="showConfirm = false; sendCommand('pump_off')">
    </x-confirm-dialog>
    {{-- Skeleton Loading --}}
    <div x-show="loading" class="space-y-6 pt-6">
        <x-skeleton type="card-header" count="2" />
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <x-skeleton type="gauge" />
            <x-skeleton type="card-header" count="1" />
            <x-skeleton type="card-header" count="1" />
        </div>
        <x-skeleton type="card-header" count="1" />
        <div class="grid grid-cols-2 gap-4">
            <x-skeleton type="button" />
            <x-skeleton type="button" />
        </div>
    </div>

    {{-- Content --}}
    <div x-show="!loading" class="space-y-8">
        {{-- Device Header --}}
                            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
                                <div>
                                    <h1 class="font-serif text-heading tracking-[-0.012em]">{{ $device->nama_perangkat }}</h1>
                                    <p class="text-body text-pewter">{{ $device->lokasi ?? 'Lokasi tidak disetel' }}</p>
                                </div>
                                <div class="flex items-center gap-3">
                                    <span class="inline-flex items-center gap-2 px-4 py-2 rounded-[var(--radius-pill)] text-body-sm font-medium"
                                        :class="device.is_online ? 'bg-vivid-lime text-charcoal' : 'bg-ash-gray text-pewter'">
                                        <span class="w-2.5 h-2.5 rounded-full" :class="device.is_online ? 'bg-forest-ink' : 'bg-pewter'"></span>
                                        <span x-text="device.is_online ? 'Online' : 'Offline'"></span>
                                    </span>
                                    <span class="text-body-sm text-pewter hidden sm:inline" x-text="'Terakhir diperbarui ' + relativeTime(device.last_seen)"></span>
                                </div>
                            </div>

                            {{-- Sensor Cards --}}
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                                {{-- Moisture Card --}}
                                <x-card variant="sky">
                                    <div class="flex flex-col items-center">
                                        <h3 class="font-serif text-subheading tracking-[-0.012em] mb-2">Kelembaban Tanah</h3>
                                        
                                        {{-- Gauge/Progress --}}
                                        <div class="relative w-48 h-48 mb-4">
                                            <svg class="w-full h-full transform -rotate-90" viewBox="0 0 100 100">
                                                {{-- Background circle --}}
                                                <circle cx="50" cy="50" r="45" fill="none" stroke="#efefef" stroke-width="10"></circle>
                                                {{-- Progress circle --}}
                                                <circle cx="50" cy="50" r="45" fill="none" stroke="#07503f" stroke-width="10" stroke-linecap="round"
                                                    :style="'stroke-dasharray: ' + (2 * Math.PI * 45) + '; stroke-dashoffset: ' + (2 * Math.PI * 45 * (1 - Math.min(Math.max(device.kelembaban, 0), 100) / 100))"
                                                    style="stroke-dasharray: 282.74; stroke-dashoffset: 282.74;">
                                                </circle>
                                            </svg>
                                            <div class="absolute inset-0 flex items-center justify-center">
                                                <div class="text-center">
                                                    <p class="font-serif text-display text-forest-ink font-medium" x-text="device.kelembaban !== null ? device.kelembaban + '%' : '--%'"></p>
                                                    <p class="text-body-sm text-pewter" x-text="device.kelembaban !== null ? '' : 'Nyalakan perangkat atau simulator untuk mulai menerima data.'"></p>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        {{-- Threshold indicators --}}
                                        <div class="w-full flex justify-between text-caption text-pewter mt-2 px-4">
                                            <span x-text="'Bawah: ' + (device.settings?.ambang_bawah ?? 40) + '%'"></span>
                                            <span x-text="'Atas: ' + (device.settings?.ambang_atas ?? 60) + '%'"></span>
                                        </div>
                                        
                                        {{-- Sensor error indicator --}}
                                        <div x-show="device.sensor_error" class="w-full mt-3 p-3 bg-red-50 border border-red-200 rounded-[var(--radius-pill)] text-red-700 text-body-sm text-center" role="alert">
                                            <svg class="w-4 h-4 inline mr-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                                <circle cx="12" cy="12" r="10"></circle>
                                                <line x1="12" y1="8" x2="12" y2="12"></line>
                                                <line x1="12" y1="16" x2="12.01" y2="16"></line>
                                            </svg>
                                            Peringatan: Sensor Error (nilai di luar jangkauan 0-100%)
                                        </div>
                                        
                                        <p class="text-caption text-pewter mt-2" x-text="'Diperbarui: ' + device.waktu_baca"></p>
                                    </div>
                                </x-card>

                                {{-- Pump Status Card --}}
                                <x-card variant="peach">
                                    <div class="flex flex-col items-center text-center">
                                        <h3 class="font-serif text-subheading tracking-[-0.012em] mb-4">Status Pompa</h3>
                                        <div class="w-24 h-24 mb-4 relative">
                                            <svg class="w-full h-full" viewBox="0 0 48 48">
                                                <circle cx="24" cy="24" r="20" fill="none" stroke="#efefef" stroke-width="4"></circle>
                                                <circle cx="24" cy="24" r="20" fill="none" :stroke="device.status_pompa ? '#dc2626' : '#6d6d6d'" stroke-width="4" stroke-linecap="round"
                                                    :style="'stroke-dasharray: ' + (2 * Math.PI * 20) + '; stroke-dashoffset: ' + (device.status_pompa ? 0 : (2 * Math.PI * 20))"></circle>
                                            </svg>
                                            <div class="absolute inset-0 flex items-center justify-center">
                                                <svg class="w-10 h-10" :class="device.status_pompa ? 'text-red-600' : 'text-pewter'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                                    <path d="M12 22v-5l-4 4-4-4v5M12 2v5M12 17v5"></path>
                                                </svg>
                                            </div>
                                        </div>
                                        <span class="inline-flex items-center gap-2 px-4 py-2 rounded-[var(--radius-pill)] text-body-sm font-medium"
                                            :class="device.status_pompa ? 'bg-red-100 text-red-700' : 'bg-ash-gray text-pewter'">
                                            <span class="w-2.5 h-2.5 rounded-full" :class="device.status_pompa ? 'bg-red-600' : 'bg-pewter'"></span>
                                            <span x-text="device.status_pompa ? 'Menyala' : 'Mati'"></span>
                                        </span>
                                    </div>
                                </x-card>

                                {{-- Servo Status Card --}}
                                <x-card variant="sage">
                                    <div class="flex flex-col items-center text-center">
                                        <h3 class="font-serif text-subheading tracking-[-0.012em] mb-4">Status Servo</h3>
                                        <div class="w-24 h-24 mb-4 relative">
                                            <svg class="w-full h-full" viewBox="0 0 48 48">
                                                <circle cx="24" cy="24" r="20" fill="none" stroke="#efefef" stroke-width="4"></circle>
                                                <circle cx="24" cy="24" r="20" fill="none" :stroke="device.status_servo ? '#07503f' : '#6d6d6d'" stroke-width="4" stroke-linecap="round"
                                                    :style="'stroke-dasharray: ' + (2 * Math.PI * 20) + '; stroke-dashoffset: ' + (device.status_servo ? 0 : (2 * Math.PI * 20))"></circle>
                                            </svg>
                                            <div class="absolute inset-0 flex items-center justify-center">
                                                <svg class="w-10 h-10" :class="device.status_servo ? 'text-forest-ink' : 'text-pewter'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                                    <rect x="5" y="8" width="14" height="8" rx="1"></rect>
                                                    <rect x="7" y="16" width="10" height="4" rx="1"></rect>
                                                </svg>
                                            </div>
                                        </div>
                                        <span class="inline-flex items-center gap-2 px-4 py-2 rounded-[var(--radius-pill)] text-body-sm font-medium"
                                            :class="device.status_servo ? 'bg-vivid-lime text-charcoal' : 'bg-ash-gray text-pewter'">
                                            <span class="w-2.5 h-2.5 rounded-full" :class="device.status_servo ? 'bg-forest-ink' : 'bg-pewter'"></span>
                                            <span x-text="device.status_servo ? 'Terbuka' : 'Tertutup'"></span>
                                        </span>
                                    </div>
                                </x-card>
                            </div>

                            {{-- Quick Actions --}}
                            <x-card variant="default">
                                <h3 class="font-serif text-subheading tracking-[-0.012em] mb-4">Aksi Cepat</h3>
                                
                                {{-- Command Status Display --}}
                                <template x-if="pendingCommand">
                                    <div class="mb-4 p-4 bg-sky-card border border-moss rounded-[var(--radius-card)]" role="status" aria-live="polite">
                                        <div class="flex items-center gap-3">
                                            <div class="w-8 h-8 border-4 border-forest-ink border-t-transparent rounded-full animate-spin"></div>
                                            <div>
                                                <p class="font-medium text-forest-ink" x-text="pendingCommand.aksi === 'water_now' ? 'Menyiram...' : 'Mematikkan pompa...'"></p>
                                                <p class="text-body-sm text-pewter" x-text="'Dikirim: ' + pendingCommand.dibuat_pada"></p>
                                            </div>
                                        </div>
                                    </div>
                                </template>

                                {{-- Action Buttons --}}
                                <div class="flex flex-col sm:flex-row gap-3" x-show="!pendingCommand && device.is_online">
                                    <button 
                                        @click="sendCommand('pump_on')"
                                        :disabled="sendingCommand"
                                        class="btn-blue flex-1"
                                        aria-label="Siram sekarang">
                                        <span x-show="!sendingCommand">Siram Sekarang</span>
                                        <span x-show="sendingCommand" class="flex items-center justify-center gap-2">
                                            <svg class="w-5 h-5 animate-spin" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                                <circle cx="12" cy="12" r="10" stroke-opacity="0.25"></circle>
                                                <path d="M12 2a10 10 0 0 1 10 10" stroke-opacity="1"></path>
                                            </svg>
                                            Mengirim...
                                        </span>
                                    </button>
                                    <button 
                                        @click="showConfirm = true"
                                        :disabled="sendingCommand"
                                        class="btn-danger flex-1"
                                        aria-label="Matikan pompa">
                                        <span x-show="!sendingCommand">Matikan Pompa</span>
                                        <span x-show="sendingCommand" class="flex items-center justify-center gap-2">
                                            <svg class="w-5 h-5 animate-spin" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                                <circle cx="12" cy="12" r="10" stroke-opacity="0.25"></circle>
                                                <path d="M12 2a10 10 0 0 1 10 10" stroke-opacity="1"></circle>
                                            </svg>
                                            Mengirim...
                                        </span>
                                    </button>
                                </div>

                                <div x-show="!device.is_online" class="text-center py-4 text-pewter">
                                    <p class="text-body-sm">Perangkat offline. Aksi tidak tersedia.</p>
                                    <p class="text-caption mt-1" x-text="'Data terakhir: ' + relativeTime(device.last_seen)"></p>
                                </div>

                                <template x-if="pendingCommand && pendingCommand.status === 'executed'">
                                    <div class="mt-3 p-3 bg-green-50 border border-green-200 rounded-[var(--radius-pill)] text-green-700 text-body-sm text-center" role="status">
                                        Perintah berhasil dieksekusi.
                                    </div>
                                </template>
                                <template x-if="pendingCommand && pendingCommand.status === 'rejected'">
                                    <div class="mt-3 p-3 bg-red-50 border border-red-200 rounded-[var(--radius-pill)] text-red-700 text-body-sm text-center" role="alert">
                                        Perintah ditolak perangkat.
                                    </div>
                                </template>
                                <template x-if="pendingCommand && pendingCommand.status === 'expired'">
                                    <div class="mt-3 p-3 bg-yellow-50 border border-yellow-200 rounded-[var(--radius-pill)] text-yellow-700 text-body-sm text-center" role="alert">
                                        Perintah kedaluwarsa (perangkat offline > 60 detik).
                                    </div>
                                </template>
                            </x-card>

                            {{-- Navigation Links --}}
                            <div class="mt-6 grid grid-cols-2 gap-4">
                                <a href="{{ route('riwayat') }}?device_id={{ $device->id_device }}" class="btn-secondary text-center">
                                    <svg class="w-5 h-5 inline mr-2" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path d="M3 3v18h18"></path>
                                        <path d="m19 9-5 5-4-4-3 3"></path>
                                    </svg>
                                    Lihat Riwayat
                                </a>
                                <a href="{{ route('pengaturan') }}?device_id={{ $device->id_device }}" class="btn-primary text-center">
                                    <svg class="w-5 h-5 inline mr-2" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <circle cx="12" cy="12" r="3"></circle>
                                        <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09A1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"></path>
                                    </svg>
                                    Pengaturan
                                </a>
                            </div>
                        </div>
                    </div>
                    @endforeach
                @endif
            </main>
        </div>
    </div>
</div>

<script>
function deviceDashboard(deviceId) {
    return {
        device: {
            id_device: deviceId,
            is_online: false,
            last_seen: '-',
            status_pompa: false,
            status_servo: false,
            kelembaban: null,
            waktu_baca: '-',
            sensor_error: false,
            settings: {
                ambang_bawah: 40,
                ambang_atas: 60,
            },
        },
        pendingCommand: null,
        sendingCommand: false,
        pollInterval: null,
        loading: true,
        confirmAction: null,
        showConfirm: false,

        async init() {
            await this.fetchData();
            this.loading = false;
            this.startPolling();
        },

        relativeTime(waktuString) {
            if (!waktuString || waktuString === '-') return '-';
            const waktu = new Date(waktuString);
            const now = new Date();
            const diffMs = now - waktu;
            const diffDetik = Math.floor(diffMs / 1000);
            if (diffDetik < 10) return 'Baru saja';
            if (diffDetik < 60) return diffDetik + ' detik lalu';
            const diffMenit = Math.floor(diffDetik / 60);
            if (diffMenit < 60) return diffMenit + ' menit lalu';
            const diffJam = Math.floor(diffMenit / 60);
            if (diffJam < 24) return diffJam + ' jam lalu';
            return waktu.toLocaleDateString('id-ID');
        },

        async fetchData() {
            try {
                const response = await fetch(`/api/device/${this.device.id_device}/data`, {
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                });
                if (response.ok) {
                    const data = await response.json();
                    this.device = { ...this.device, ...data.device };
                    if (!this.device.settings) {
                        this.device.settings = { ambang_bawah: 40, ambang_atas: 60 };
                    }
                    this.pendingCommand = data.pending_command;
                }
            } catch (error) {
                console.error('Gagal mengambil data perangkat:', error);
                this.$dispatch('show-toast', { type: 'error', message: 'Gagal mengambil data perangkat.' });
            }
        },

        startPolling() {
            this.pollInterval = setInterval(() => {
                this.fetchData();
            }, 8000); // 8 detik
        },

        async sendCommand(aksi) {
            if (aksi === 'pump_off' && !confirm('Matikan pompa sekarang? Tindakan akan segera mematikan pompa air.')) {
                return;
            }
            this.sendingCommand = true;
            try {
                const response = await fetch(`/api/device/${this.device.id_device}/command`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
                    },
                    body: JSON.stringify({ aksi }),
                });
                const data = await response.json();
                if (data.success) {
                    this.pendingCommand = data.command;
                    this.$dispatch('show-toast', { type: 'success', message: 'Perintah berhasil dikirim ke perangkat.' });
                    setTimeout(() => this.fetchData(), 1000);
                } else {
                    this.$dispatch('show-toast', { type: 'error', message: data.message || 'Gagal mengirim perintah' });
                }
            } catch (error) {
                console.error('Gagal mengirim perintah:', error);
                this.$dispatch('show-toast', { type: 'error', message: 'Terjadi kesalahan saat mengirim perintah' });
            } finally {
                this.sendingCommand = false;
            }
        },

        // Cleanup on destroy
        __destroy() {
            if (this.pollInterval) {
                clearInterval(this.pollInterval);
            }
        }
    }
}
</script>
@endsection
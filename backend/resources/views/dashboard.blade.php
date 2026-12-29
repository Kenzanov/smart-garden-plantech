@extends('layouts.app')

@section('title', 'Dashboard — Plantech')

@section('content')
<style>
.rp-dash{background:#141511;background-image:radial-gradient(#2b2d26 1.5px,transparent 1.5px);background-size:22px 22px;color:#f5f1e3;font-family:'Space Mono',monospace}
.rp-dash aside nav,.rp-dash aside>div{background:#1d1f1a!important;border:3px solid #000!important;border-radius:16px!important;box-shadow:6px 6px 0 #000;color:#f5f1e3}
.rp-dash aside h3{color:#f5f1e3;font-family:'Press Start 2P',monospace;font-size:13px}
.rp-dash .nav-pill-item{color:#f5f1e3;border:2px solid transparent;border-radius:10px;min-height:48px;display:flex;align-items:center}
.rp-dash .nav-pill-item.active{background:#000;color:#35d99a;border-color:#000}
.rp-dash .nav-pill-item:hover{border-color:#f5f1e3}
.rp-console{background:#e9c25c;border:3px solid #000;border-radius:28px;box-shadow:10px 10px 0 #000;padding:22px;max-width:760px;margin:0 auto}
.rp-console-top{display:flex;justify-content:space-between;align-items:center;color:#141310;font-family:'Press Start 2P',monospace;font-size:11px;letter-spacing:2px;margin-bottom:14px}
.rp-tabs{display:grid;grid-template-columns:1fr 1fr 1fr;gap:10px;margin-bottom:16px}
.rp-tab{min-height:48px;display:flex;align-items:center;justify-content:center;border:3px solid #000;border-radius:12px;box-shadow:4px 4px 0 #000;background:#fff3c4;color:#141310;font-family:'Press Start 2P',monospace;font-size:11px;text-decoration:none}
.rp-tab.active{background:#11161b;color:#35d99a}
.rp-oled{background:#11161b;border:4px solid #000;border-radius:20px;padding:20px;color:#f5f7fa;background-image:radial-gradient(rgba(255,255,255,.06) 1px,transparent 1px);background-size:6px 6px}
.rp-oled-head{display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap}
.rp-device-name{color:#35d99a;font-family:'Press Start 2P',monospace;font-size:13px}
.rp-online{display:inline-flex;align-items:center;gap:8px;background:#000;border:2px solid #35d99a;color:#35d99a;border-radius:999px;padding:6px 14px;font-family:'Press Start 2P',monospace;font-size:10px}
.rp-online.off{border-color:#8a8f98;color:#8a8f98}
.rp-dot{width:10px;height:10px;border-radius:50%;background:#35d99a;box-shadow:0 0 10px #35d99a}
.rp-online.off .rp-dot{background:#8a8f98;box-shadow:none}
.rp-face{text-align:center;font-family:'Press Start 2P',monospace;font-size:64px;line-height:1.25;padding:26px 0 8px;color:#fff;text-shadow:0 0 18px rgba(53,217,154,.45);animation:rp-blink 4.6s infinite}
@keyframes rp-blink{0%,92%,100%{opacity:1}95%{opacity:.25}}
@media (prefers-reduced-motion:reduce){.rp-face{animation:none}}
.rp-status-line{text-align:center;color:#29c7e8;font-family:'Press Start 2P',monospace;font-size:12px;margin-bottom:14px}
.rp-moisture-row{display:flex;justify-content:space-between;align-items:flex-end;gap:12px;flex-wrap:wrap}
.rp-moisture{font-family:'Press Start 2P',monospace;font-size:52px;color:#35d99a;line-height:1}
.rp-moisture-label{font-size:11px;letter-spacing:3px;color:#9aa3ad;text-transform:uppercase}
.rp-led{display:flex;gap:4px;margin:16px 0 8px}
.rp-led span{flex:1;height:16px;border-radius:4px;background:#262c33}
.rp-led span.on{background:#35d99a;box-shadow:0 0 8px rgba(53,217,154,.7)}
.rp-led span.on.dry{background:#ffc21c;box-shadow:0 0 8px rgba(255,194,28,.7)}
.rp-led span.on.wet{background:#29c7e8;box-shadow:0 0 8px rgba(41,199,232,.7)}
.rp-thresholds{display:flex;justify-content:space-between;font-size:12px;color:#9aa3ad;flex-wrap:wrap;gap:8px}
.rp-cards{display:grid;grid-template-columns:1fr 1fr;gap:14px;margin-top:16px}
@media (max-width:560px){.rp-cards{grid-template-columns:1fr}.rp-face{font-size:44px}.rp-moisture{font-size:40px}}
.rp-card{background:#11161b;border:3px solid #000;border-radius:16px;box-shadow:5px 5px 0 #000;padding:18px;color:#f5f7fa}
.rp-card h3{font-family:'Press Start 2P',monospace;font-size:12px;margin-bottom:10px}
.rp-card .rp-state{font-size:14px;color:#9aa3ad;margin-bottom:14px}
.rp-btn{width:100%;min-height:52px;border:3px solid #000;border-radius:12px;box-shadow:4px 4px 0 #000;font-family:'Press Start 2P',monospace;font-size:12px;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:8px;text-decoration:none}
.rp-btn:active{transform:translate(2px,2px);box-shadow:2px 2px 0 #000}
.rp-btn:disabled{opacity:.5;cursor:not-allowed}
.rp-btn-pump{background:#ff4d6d;color:#fff}
.rp-btn-stop{background:#262c33;color:#f5f7fa}
.rp-btn-link{background:#fff3c4;color:#141310}
.rp-alert{margin-top:14px;padding:14px;border:3px solid #000;border-radius:12px;box-shadow:4px 4px 0 #000;background:#fff3c4;color:#141310;font-size:14px;text-align:center}
.rp-navlinks{display:grid;grid-template-columns:1fr 1fr;gap:14px;margin-top:16px}
@media (max-width:560px){.rp-navlinks{grid-template-columns:1fr}}
.rp-footer{display:flex;justify-content:space-between;color:#141310;font-family:'Press Start 2P',monospace;font-size:10px;margin-top:16px}
</style>

<div class="rp-dash">
    <div class="container-main">
        {{-- Sidebar Navigation --}}
        <div class="flex flex-col lg:flex-row gap-6 pt-8 lg:pt-10">
            {{-- Sidebar --}}
            <aside class="lg:w-64 flex-shrink-0 sticky top-[8rem]">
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
                                    <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06-.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09A1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"></path>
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
                        <label for="device-selector" class="sr-only">Pilih Perangkat</label>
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
                        <p class="text-body text-pewter mb-6">Belum ada perangkat yang terhubung ke akunmu. Hubungi admin untuk menambahkan perangkat.</p>
                        <a href="{{ route('admin.kelola') }}" class="btn-primary">Kelola Perangkat</a>
                    </x-card>
                @else
                    @foreach ($devices as $device)
<div x-data="deviceDashboard({{ $device->id_device }})" x-init="init()" @confirm.window="sendCommand($event.detail.aksi)" class="device-dashboard" :key="device.id_device" x-cloak>
    <x-confirm-dialog id="confirm-siram-{{ $device->id_device }}"
                      title="Siram Sekarang"
                      message="Pompa akan menyiram tanaman segera. Pastikan tanaman butuh air sebelum menyiram."
                      confirm-label="Ya, Siram Sekarang"
                      cancel-label="Batal"
                      confirm-variant="primary">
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

    {{-- Content: konsol Retro Pixel OLED, data & aksi asli dipertahankan --}}
    <div x-show="!loading" class="rp-console">
        <div class="rp-console-top"><span>PLANTECH PET</span><span>v1.0 • OLED EDITION</span></div>

        <nav class="rp-tabs" aria-label="Tab dashboard">
            <a href="{{ route('dashboard') }}" class="rp-tab active" aria-current="page">[MONITOR]</a>
            <a href="{{ route('riwayat') }}?device_id={{ $device->id_device }}" class="rp-tab">[RIWAYAT]</a>
            <a href="{{ route('pengaturan') }}?device_id={{ $device->id_device }}" class="rp-tab">[SETELAN]</a>
        </nav>

        <section class="rp-oled" aria-label="Layar status perangkat">
            <div class="rp-oled-head">
                <div>
                    <p class="rp-device-name">{{ $device->nama_perangkat }}</p>
                    <p style="color:#9aa3ad;font-size:13px">{{ $device->lokasi ?? 'Lokasi tidak disetel' }}</p>
                </div>
                <span class="rp-online" :class="device.is_online ? '' : 'off'">
                    <span class="rp-dot"></span>
                    <span x-text="device.is_online ? 'ONLINE' : 'OFFLINE'"></span>
                </span>
            </div>

            <p class="rp-face" aria-hidden="true" x-text="!device.is_online ? '-_-' : (device.status_pompa ? '^▽^' : (device.kelembaban === null ? '•_•' : (device.kelembaban < (device.settings?.ambang_bawah ?? 40) ? 'T_T' : (device.kelembaban > (device.settings?.ambang_atas ?? 60) ? '@_@' : '>_<'))))"></p>
            <p class="rp-status-line" x-text="!device.is_online ? '> PERANGKAT OFFLINE' : (device.status_pompa ? '> SEDANG MENYIRAM!' : (device.kelembaban === null ? '> MENUNGGU DATA...' : (device.kelembaban < (device.settings?.ambang_bawah ?? 40) ? '> HAUS! BUTUH AIR!' : (device.kelembaban > (device.settings?.ambang_atas ?? 60) ? '> KEBANJIRAN!' : '> TANAMAN SEHAT!'))))"></p>

            <div class="rp-moisture-row">
                <div>
                    <p class="rp-moisture-label">Kelembaban Tanah</p>
                    <p class="rp-moisture" x-text="formatMoisture(device.kelembaban)"></p>
                </div>
                <p style="color:#9aa3ad;font-size:13px;text-align:right">
                    <span x-text="'Diperbarui: ' + formatDateTime(device.waktu_baca)"></span><br>
                    <span x-text="'Terakhir terlihat: ' + formatDateTime(device.last_seen)"></span>
                </p>
            </div>

            <div class="rp-led" aria-hidden="true">
                <template x-for="i in 20" :key="i">
                    <span :class="{ 'on': device.kelembaban !== null && i <= Math.round(Math.min(Math.max(device.kelembaban, 0), 100) / 5), 'dry': device.kelembaban !== null && device.kelembaban < (device.settings?.ambang_bawah ?? 40), 'wet': device.kelembaban !== null && device.kelembaban > (device.settings?.ambang_atas ?? 60) }"></span>
                </template>
            </div>
            <div class="rp-thresholds">
                <span x-text="'MIN: ' + (device.settings?.ambang_bawah ?? 40) + '%'"></span>
                <span x-text="device.is_online ? 'AUTO: ON' : 'AUTO: -'"></span>
                <span x-text="'MAX: ' + (device.settings?.ambang_atas ?? 60) + '%'"></span>
            </div>

            <div x-show="device.sensor_error" class="rp-alert" role="alert">
                Peringatan: Sensor Error (nilai di luar jangkauan 0-100%)
            </div>
            <p x-show="device.kelembaban === null" style="color:#9aa3ad;font-size:13px;text-align:center;margin-top:12px">Nyalakan perangkat atau simulator untuk mulai menerima data.</p>
        </section>

        <div class="rp-cards">
            <section class="rp-card" aria-label="Status pompa">
                <h3>POMPA AIR</h3>
                <p class="rp-state">STATUS: <span x-text="device.status_pompa ? 'MENYIRAM' : 'MATI'"></span></p>
                <div x-show="!pendingCommand && device.is_online">
                    <button type="button"
                        @click="$dispatch('buka-konfirmasi', { id: 'confirm-siram-' + {{ $device->id_device }}, aksi: 'pump_on' })"
                        :disabled="sendingCommand"
                        class="rp-btn rp-btn-pump"
                        aria-label="Siram sekarang">
                        <span x-show="!sendingCommand">SIRAM SEKARANG</span>
                        <span x-show="sendingCommand">MENGIRIM...</span>
                    </button>
                </div>
            </section>

            <section class="rp-card" aria-label="Status servo">
                <h3>SERVO KATUP</h3>
                <p class="rp-state">STATUS: <span x-text="device.status_servo ? 'TERBUKA' : 'TERTUTUP'"></span></p>
                <div x-show="!pendingCommand && device.is_online">
                    <button type="button"
                        @click="$dispatch('buka-konfirmasi', { id: 'confirm-siram-' + {{ $device->id_device }}, aksi: 'pump_off' })"
                        :disabled="sendingCommand"
                        class="rp-btn rp-btn-stop"
                        aria-label="Matikan pompa">
                        <span x-show="!sendingCommand">MATIKAN POMPA</span>
                        <span x-show="sendingCommand">MENGIRIM...</span>
                    </button>
                </div>
            </section>
        </div>

        <template x-if="pendingCommand">
            <div class="rp-alert" role="status" aria-live="polite">
                <p x-text="pendingCommand.aksi === 'pump_on' ? 'Menyiram...' : 'Mematikan pompa...'"></p>
                <p x-text="pendingCommand.aksi === 'pump_on' ? 'Perintah siram dikirim, menunggu perangkat' : 'Perintah matikan dikirim, menunggu perangkat'"></p>
            </div>
        </template>

        <div x-show="!device.is_online && !pendingCommand" class="rp-alert" role="status">
            <p>Perangkat offline. Aksi tidak tersedia.</p>
            <p x-text="'Data terakhir: ' + formatDateTime(device.last_seen)"></p>
        </div>

        <template x-if="pendingCommand && pendingCommand.status === 'executed'">
            <div class="rp-alert" role="status">Perintah berhasil dieksekusi.</div>
        </template>
        <template x-if="pendingCommand && pendingCommand.status === 'rejected'">
            <div class="rp-alert" role="alert">Perintah ditolak perangkat.</div>
        </template>
        <template x-if="pendingCommand && pendingCommand.status === 'expired'">
            <div class="rp-alert" role="alert">Perintah kedaluwarsa (perangkat offline &gt; 60 detik).</div>
        </template>

        <div class="rp-navlinks">
            <a href="{{ route('riwayat') }}?device_id={{ $device->id_device }}" class="rp-btn rp-btn-link">LIHAT RIWAYAT</a>
            <a href="{{ route('pengaturan') }}?device_id={{ $device->id_device }}" class="rp-btn rp-btn-link">PENGATURAN</a>
        </div>

        <div class="rp-footer"><span>© PLANTECH 2026</span><span>SELECT • START</span></div>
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

        async init() {
            await this.fetchData();
            this.loading = false;
            this.startPolling();
        },

        // Safe date formatting: returns "Belum ada data" for empty/invalid, else "dd/mm/yyyy HH:MM:SS"
        formatDateTime(dateStr) {
            if (!dateStr || dateStr === '-' || dateStr === 'Invalid Date') {
                return 'Belum ada data';
            }
            // Server sends "dd/mm/yyyy HH:MM:SS" - parse manually to avoid JS date issues
            const parts = dateStr.match(/^(\d{2})\/(\d{2})\/(\d{4})\s+(\d{2}):(\d{2}):(\d{2})$/);
            if (!parts) {
                // Fallback: try native parse
                const d = new Date(dateStr);
                if (isNaN(d.getTime())) return 'Belum ada data';
                return d.toLocaleString('id-ID', { day: '2-digit', month: '2-digit', year: 'numeric', hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: false }).replace(',', '');
            }
            const [, day, month, year, hour, minute, second] = parts;
            return `${day}/${month}/${year} ${hour}:${minute}:${second}`;
        },

        // Format moisture: 35.00 -> 35, 35.5 -> 35.5
        formatMoisture(val) {
            if (val === null || val === undefined) return '--%';
            const num = Number(val);
            if (isNaN(num)) return '--%';
            // Show 1 decimal only if actually has decimal part
            const formatted = num % 1 === 0 ? num.toFixed(0) : num.toFixed(1);
            return `${formatted}%`;
        },

        async fetchData() {
            try {
                const response = await fetch(`/api/device/${this.device.id_device}/data`, {
                    credentials: 'same-origin',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                });
                if (response.ok) {
                    const data = await response.json();
                    requestAnimationFrame(() => {
                        this.device = { ...this.device, ...data.device };
                        if (!this.device.settings) {
                            this.device.settings = { ambang_bawah: 40, ambang_atas: 60 };
                        }
                        this.pendingCommand = data.pending_command;
                    });
                } else {
                    const msg = `Gagal mengambil data perangkat (${response.status}).`;
                    this.$dispatch('show-toast', { type: 'error', message: msg });
                    if (window.isDev) {
                        console.warn('[Plantech] GET /api/device/' + this.device.id_device + '/data -> ' + response.status);
                    }
                }
            } catch (error) {
                this.$dispatch('show-toast', { type: 'error', message: 'Gagal mengambil data perangkat.' });
                if (window.isDev) {
                    console.warn('[Plantech] GET /api/device/' + this.device.id_device + '/data -> ' + error.message);
                }
            }
        },

        startPolling() {
            this.pollInterval = setInterval(() => {
                requestAnimationFrame(() => {
                    this.fetchData();
                });
            }, 8000); // 8 detik
        },

        async sendCommand(aksi) {
            this.sendingCommand = true;
            try {
                const response = await fetch(`/api/device/${this.device.id_device}/command`, {
                    credentials: 'same-origin',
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
                    if (window.isDev) {
                        console.warn('[Plantech] POST /api/device/' + this.device.id_device + '/command -> ' + response.status);
                    }
                }
            } catch (error) {
                this.$dispatch('show-toast', { type: 'error', message: 'Terjadi kesalahan saat mengirim perintah' });
                if (window.isDev) {
                    console.warn('[Plantech] POST /api/device/' + this.device.id_device + '/command -> ' + error.message);
                }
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
@extends('layouts.app')

@section('title', 'Riwayat — Plantech')

@section('content')
<style>
#riwayat-app{color:#f7ead0;font-family:'Space Mono',monospace}
#riwayat-app .section-bone,#riwayat-app.section-bone{background:transparent}
#riwayat-app h1,#riwayat-app h2,#riwayat-app h3{font-family:'Press Start 2P',monospace;color:#f7ead0;line-height:1.5}
#riwayat-app h1{font-size:clamp(20px,4vw,30px)}
#riwayat-app h2{font-size:16px}
#riwayat-app h3{font-size:12px}
#riwayat-app .bg-pure-white{background:#1d1f18!important;color:#f7ead0;border:3px solid #000!important;border-radius:14px;box-shadow:6px 6px 0 #000}
#riwayat-app .text-charcoal,#riwayat-app .text-pewter{color:#cfc7ae!important}
#riwayat-app .text-forest-ink{color:#35e0a1!important}
#riwayat-app .border-moss{border-color:#3a3d31!important}
#riwayat-app .nav-pill-item{color:#f7ead0;border-radius:10px;padding:10px 12px;font-weight:700}
#riwayat-app .nav-pill-item:hover{background:#26291f}
#riwayat-app .nav-pill-item.active{background:#0b0d12;color:#35e0a1;border:2px solid #000}
#riwayat-app .input{background:#0b0d12;color:#f7ead0;border:2px solid #000;border-radius:10px;min-height:48px;width:100%}
#riwayat-app .btn-primary{background:#f2b63c;color:#141511;border:3px solid #000;border-radius:12px;box-shadow:4px 4px 0 #000;font-weight:700;font-family:'Press Start 2P',monospace;font-size:11px}
#riwayat-app .btn-secondary{background:#f7ead0;color:#141511;border:3px solid #000;border-radius:12px;box-shadow:4px 4px 0 #000;font-weight:700;font-family:'Press Start 2P',monospace;font-size:11px}
#riwayat-app table{color:#f7ead0}
#riwayat-app thead tr{color:#f2b63c!important;border-color:#3a3d31!important}
#riwayat-app tbody tr:hover{background:#26291f!important}
#riwayat-app .divide-moss\/50>:not([hidden])~:not([hidden]){border-color:#3a3d31}
#riwayat-app .bg-sage-card{background:#123528!important;color:#35e0a1!important}
#riwayat-app .bg-sky-card{background:#12303d!important;color:#38d6e8!important}
#riwayat-app .bg-ash-gray{background:#26291f!important;color:#cfc7ae!important}
#riwayat-app a{color:#38d6e8}
#riwayat-app .nav-pill-item a,#riwayat-app a.nav-pill-item{color:#f7ead0}
#riwayat-app{padding-top:11rem!important;margin-top:2rem!important}
#riwayat-app .rp-xcard{background:#1d1f18!important;color:#f7ead0;border:3px solid #000!important;border-radius:14px;box-shadow:6px 6px 0 #000}
#riwayat-app .text-4xl{font-family:'Press Start 2P',monospace;font-size:20px;line-height:1.4}
#riwayat-app header{position:static!important;background:transparent!important;box-shadow:none!important;border:none!important}
</style>
<div class="section-bone" id="riwayat-app" data-route="{{ route('riwayat') }}"
     x-data="{ showLoading: true }"
     x-init="
        setTimeout(() => { showLoading = false; }, 800);
        @if (session('success'))
            $dispatch('show-toast', { type: 'success', message: '{{ addslashes(session('success')) }}' });
        @endif
        @if ($errors->any())
            $dispatch('show-toast', { type: 'error', message: '{{ addslashes($errors->first()) }}' });
        @endif
     "
     x-cloak>
    <div class="container-main">
        {{-- Page Title / Breadcrumb --}}
        <header class="mb-6">
            <nav class="flex items-center gap-2 text-body-sm text-pewter mb-3" aria-label="Breadcrumb">
                <a href="{{ route('dashboard') }}" class="hover:text-forest-ink transition-colors">Dashboard</a>
                <span>/</span>
                <span class="text-charcoal font-medium">Riwayat</span>
            </nav>
            <h1 class="font-serif text-heading tracking-[-0.012em] mb-1">Riwayat</h1>
            <p class="text-body text-charcoal/80 max-w-[60ch]">Lihat grafik kelembaban dan riwayat penyiraman perangkat.</p>
        </header>

        {{-- Sidebar Navigation --}}
        <div class="flex flex-col lg:flex-row gap-6 pt-8 lg:pt-10">
            {{-- Sidebar --}}
            <aside class="lg:w-64 flex-shrink-0 sticky top-[8rem]">
                <nav class="bg-pure-white rounded-[var(--radius-card)] border border-moss p-4" aria-label="Navigasi dashboard">
                    <ul class="space-y-2">
                        <li>
                            <a href="{{ route('dashboard') }}" class="nav-pill-item block">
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
                            <a href="{{ route('riwayat') }}" class="nav-pill-item active block" aria-current="page">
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
                                    <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06-.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09A1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l-.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"></path>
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

                {{-- Filter Form --}}
                @if ($devices->count() > 0)
                    <form id="filter-form" class="mt-4 bg-pure-white rounded-[var(--radius-card)] border border-moss p-4 space-y-4" action="{{ route('riwayat') }}" method="GET">
                        <div>
                            <label for="device-filter" class="block text-body-sm font-medium text-charcoal mb-2">Pilih Perangkat</label>
                            <div class="relative">
                                <select id="device-filter" name="device_id" class="input pr-10 appearance-none">
                                    <option value="">-- Pilih Perangkat --</option>
                                    @foreach ($devices as $device)
                                        <option value="{{ $device->id_device }}" {{ $selectedDeviceId == $device->id_device ? 'selected' : '' }}>
                                            {{ $device->nama_perangkat }}
                                        </option>
                                    @endforeach
                                </select>
                                <svg class="absolute right-3 top-1/2 -translate-y-1/2 w-5 h-5 text-pewter pointer-events-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <polyline points="6 9 12 15 18 9"></polyline>
                                </svg>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label for="start-date" class="block text-body-sm font-medium text-charcoal mb-2">Dari</label>
                                <input type="date" id="start-date" name="start_date" class="input h-11" value="{{ $startDate }}">
                            </div>
                            <div>
                                <label for="end-date" class="block text-body-sm font-medium text-charcoal mb-2">Sampai</label>
                                <input type="date" id="end-date" name="end_date" class="input h-11" value="{{ $endDate }}">
                            </div>
                        </div>

                        <div class="flex gap-2">
                            <button type="submit" class="btn-primary flex-1 h-11">Terapkan</button>
                            <a href="{{ route('riwayat') }}" class="btn-secondary flex-1 h-11 flex items-center justify-center">Reset</a>
                        </div>
                    </form>
                @endif
            </aside>

            {{-- Main Content --}}
            <main class="flex-1 min-w-0">
                {{-- Skeleton Loading --}}
                <div x-show="showLoading" class="space-y-6 pt-6">
                    <x-skeleton type="card-header" count="2" />
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <x-skeleton type="gauge" />
                        <x-skeleton type="card-header" count="1" />
                        <x-skeleton type="card-header" count="1" />
                    </div>
                    <x-skeleton type="card-header" count="1" />
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <x-skeleton type="button" />
                        <x-skeleton type="button" />
                    </div>
                </div>

                {{-- Content --}}
                <div x-show="!showLoading">
                @if (session('success'))
                    <div class="mb-6 p-4 bg-sage-card border border-moss rounded-[var(--radius-card)] text-forest-ink" role="alert">
                        {{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-[var(--radius-card)] text-red-700" role="alert">
                        {{ $errors->first() }}
                    </div>
                @endif

                @if ($devices->isEmpty())
                    <x-card variant="default" class="rp-xcard text-center py-16">
                        <svg class="w-16 h-16 mx-auto text-pewter mb-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                        </svg>
                        <h2 class="font-serif text-heading tracking-[-0.012em] mb-2">Belum Ada Perangkat</h2>
                        <p class="text-body text-pewter mb-6">Belum ada perangkat yang terhubung ke akunmu. Hubungi admin untuk menambahkan perangkat.</p>
                        @if (Auth::user()->isAdmin())
                            <a href="{{ route('admin.kelola') }}" class="btn-primary">Kelola Perangkat</a>
                        @endif
                    </x-card>
                @else
                    {{-- Filter Form (Mobile) --}}
                    <div class="lg:hidden mb-6 bg-pure-white rounded-[var(--radius-card)] border border-moss p-4">
                        <form id="filter-form-mobile" action="{{ route('riwayat') }}" method="GET" class="space-y-3">
                            <h3 class="font-serif text-subheading tracking-[-0.012em] mb-3">Filter Data</h3>
                            <div>
                                <label for="device-filter-mobile" class="block text-body-sm font-medium text-charcoal mb-2">Pilih Perangkat</label>
                                <div class="relative">
                                    <select id="device-filter-mobile" name="device_id" class="input pr-10 appearance-none">
                                        <option value="">-- Pilih Perangkat --</option>
                                        @foreach ($devices as $device)
                                            <option value="{{ $device->id_device }}" {{ $selectedDeviceId == $device->id_device ? 'selected' : '' }}>
                                                {{ $device->nama_perangkat }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <svg class="absolute right-3 top-1/2 -translate-y-1/2 w-5 h-5 text-pewter pointer-events-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <polyline points="6 9 12 15 18 9"></polyline>
                                    </svg>
                                </div>
                            </div>
                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label for="start-date-mobile" class="block text-body-sm font-medium text-charcoal mb-2">Dari</label>
                                    <input type="date" id="start-date-mobile" name="start_date" class="input h-11" value="{{ $startDate }}">
                                </div>
                                <div>
                                    <label for="end-date-mobile" class="block text-body-sm font-medium text-charcoal mb-2">Sampai</label>
                                    <input type="date" id="end-date-mobile" name="end_date" class="input h-11" value="{{ $endDate }}">
                                </div>
                            </div>
                            <div class="flex gap-2">
                                <button type="submit" class="btn-primary flex-1 h-11">Terapkan</button>
                                <a href="{{ route('riwayat') }}" class="btn-secondary flex-1 h-11 flex items-center justify-center">Reset</a>
                            </div>
                        </form>
                    </div>

                    @if ($selectedDeviceId && $device)
                        {{-- Chart Section --}}
                        <x-card variant="default" class="rp-xcard mb-6">
                            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
                                <h3 class="font-serif text-subheading tracking-[-0.012em]">Grafik Kelembaban - {{ $device->nama_perangkat }}</h3>
                                <div class="flex flex-wrap items-center gap-4 text-body-sm text-pewter">
                                    <span class="flex items-center gap-1">
                                        <span class="w-3 h-3 rounded-full bg-forest-ink"></span>
                                        Ambang Bawah: {{ $settings?->ambang_bawah ?? 40 }}%
                                    </span>
                                    <span class="flex items-center gap-1">
                                        <span class="w-3 h-3 rounded-full bg-red-500"></span>
                                        Ambang Atas: {{ $settings?->ambang_atas ?? 60 }}%
                                    </span>
                                </div>
                            </div>

                            @if ($readings->isEmpty())
                                <div class="text-center py-16">
                                    <svg class="w-16 h-16 mx-auto text-pewter mb-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                        <path d="M3 3v18h18"></path>
                                        <path d="m19 9-5 5-4-4-3 3"></path>
                                    </svg>
                                    <p class="text-body text-pewter">Tidak ada data untuk rentang waktu yang dipilih.</p>
                                </div>
                            @else
                                <div class="h-64 sm:h-80 lg:h-96 w-full">
                                    <canvas id="moistureChart"
                                        data-ambang-bawah="{{ $settings?->ambang_bawah ?? 40 }}"
                                        data-ambang-atas="{{ $settings?->ambang_atas ?? 60 }}"
                                        aria-label="Grafik kelembaban tanah dalam persen seiring waktu"></canvas>
                                    <script>
                                        @php
                                            $chartLabels = json_encode($readings->map(fn($r) => $r->waktu->format('d/m H:i'))->values());
                                            $chartValues = json_encode($readings->map(fn($r) => (float) $r->kelembaban_persen)->values());
                                        @endphp
                                        window.moistureChartData = {
                                            labels: {!! $chartLabels !!},
                                            values: {!! $chartValues !!},
                                        };
                                    </script>
                                </div>
                            @endif
                        </x-card>

                        {{-- Summary Cards --}}
                        @if ($wateringLogs->isNotEmpty())
                            @php
                                $averageDuration = $wateringLogs->whereNotNull('durasi_detik')->avg('durasi_detik');
                            @endphp
                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
                                <x-card variant="default" class="rp-xcard p-5 text-center">
                                    <p class="font-serif text-4xl text-forest-ink">{{ $wateringLogs->count() }}</p>
                                    <p class="text-caption text-pewter mt-1">Total Penyiraman</p>
                                </x-card>
                                <x-card variant="default" class="rp-xcard p-5 text-center">
                                    <p class="font-serif text-4xl text-forest-ink">{{ $averageDuration === null ? '-' : number_format($averageDuration, 0).' detik' }}</p>
                                    <p class="text-caption text-pewter mt-1">Rata-rata Durasi</p>
                                </x-card>
                                <x-card variant="default" class="rp-xcard p-5 text-center">
                                    <p class="font-serif text-4xl text-forest-ink">{{ $wateringLogs->where('pemicu', 'auto')->count() }}</p>
                                    <p class="text-caption text-pewter mt-1">Otomatis</p>
                                </x-card>
                                <x-card variant="default" class="rp-xcard p-5 text-center">
                                    <p class="font-serif text-4xl text-forest-ink">{{ $wateringLogs->where('pemicu', 'manual')->count() }}</p>
                                    <p class="text-caption text-pewter mt-1">Manual</p>
                                </x-card>
                            </div>
                        @endif

                        {{-- Watering Logs Table --}}
                        <x-card variant="default" class="rp-xcard">
                            <h3 class="font-serif text-subheading tracking-[-0.012em] mb-4">Riwayat Penyiraman</h3>
                            
                            @if ($wateringLogs->isEmpty())
                                <div class="text-center py-12">
                                    <svg class="w-12 h-12 mx-auto text-pewter mb-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                        <path d="M12 22v-5l-4 4-4-4v5M12 2v5M12 17v5"></path>
                                    </svg>
                                    <p class="text-body text-pewter">Tidak ada riwayat penyiraman untuk rentang waktu yang dipilih.</p>
                                </div>
                            @else
                                <div class="overflow-x-auto">
                                    <table class="w-full" role="table">
                                        <thead>
                                            <tr class="text-left text-caption uppercase tracking-wider text-pewter border-b border-moss">
                                                <th class="pb-3 font-medium">Waktu Mulai</th>
                                                <th class="pb-3 font-medium">Waktu Selesai</th>
                                                <th class="pb-3 font-medium">Durasi</th>
                                                <th class="pb-3 font-medium">Pemicu</th>
                                                <th class="pb-3 font-medium">Kelembaban</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-moss/50">
                                            @foreach ($wateringLogs as $log)
                                                <tr class="hover:bg-bone/50 transition-colors">
                                                    <td class="py-4 px-4 text-body-sm whitespace-nowrap">{{ $log->mulai->format('d/m/Y H:i:s') }}</td>
                                                    <td class="py-4 px-4 text-body-sm whitespace-nowrap">{{ $log->selesai?->format('d/m/Y H:i:s') ?? 'Berlangsung' }}</td>
                                                    <td class="py-4 px-4 text-body-sm whitespace-nowrap">{{ $log->durasi_detik === null ? '-' : $log->durasi_detik.' detik' }}</td>
                                                    <td class="py-4 px-4 text-body-sm">
                                                        <span class="inline-flex items-center gap-1 px-3 py-1.5 rounded-[var(--radius-pill)] text-caption font-medium"
                                                            @if($log->pemicu === 'manual')
                                                                class="bg-sky-card text-forest-ink"
                                                            @elseif($log->pemicu === 'auto')
                                                                class="bg-sage-card text-forest-ink"
                                                            @elseif($log->pemicu === 'sensor_error')
                                                                class="bg-red-100 text-red-700"
                                                            @else
                                                                class="bg-ash-gray text-pewter"
                                                            @endif
                                                        >
                                                            {{ ucfirst($log->pemicu) }}
                                                        </span>
                                                    </td>
                                                    <td class="py-4 px-4 text-body-sm">
                                                        <div class="flex items-center gap-2 text-right">
                                                            <span class="text-forest-ink font-medium">{{ $log->kelembaban_awal ?? '-' }}%</span>
                                                            <svg class="w-4 h-4 text-forest-ink/50" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                                                <path d="M5 12h14M12 5l7 7-7 7"></path>
                                                            </svg>
                                                            <span class="text-forest-ink font-medium">{{ $log->kelembaban_akhir ?? '-' }}%</span>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endif
                        </x-card>
                    @elseif ($selectedDeviceId && !$device)
                        <x-card variant="default" class="rp-xcard text-center py-16">
                            <svg class="w-16 h-16 mx-auto text-pewter mb-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                <circle cx="12" cy="12" r="10"></circle>
                                <line x1="12" y1="8" x2="12" y2="12"></line>
                                <line x1="12" y1="16" x2="12.01" y2="16"></line>
                            </svg>
                            <h2 class="font-serif text-heading tracking-[-0.012em] mb-2">Perangkat Tidak Ditemukan</h2>
                            <p class="text-body text-pewter">Perangkat yang dipilih tidak tersedia atau bukan milik Anda.</p>
                        </x-card>
                    @else
                        <x-card variant="default" class="rp-xcard text-center py-16">
                            <svg class="w-16 h-16 mx-auto text-pewter mb-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                <path d="M3 3v18h18"></path>
                                <path d="m19 9-5 5-4-4-3 3"></path>
                            </svg>
                            <h2 class="font-serif text-heading tracking-[-0.012em] mb-2">Pilih Perangkat</h2>
                            <p class="text-body text-pewter mb-4">Silakan pilih perangkat dari sidebar untuk melihat riwayat kelembaban dan penyiraman.</p>
                        </x-card>
                    @endif
                @endif
                </div>
            </main>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var app = document.getElementById('riwayat-app');
    var routeRiwayat = app ? app.dataset.route : '';

    var deviceSelectDesktop = document.getElementById('device-filter');
    var deviceSelectMobile = document.getElementById('device-filter-mobile');
    var startDateInput = document.getElementById('start-date');
    var endDateInput = document.getElementById('end-date');
    var startDateInputMobile = document.getElementById('start-date-mobile');
    var endDateInputMobile = document.getElementById('end-date-mobile');

    function currentDeviceId() {
        if (deviceSelectDesktop && deviceSelectDesktop.value) {
            return deviceSelectDesktop.value;
        }
        if (deviceSelectMobile && deviceSelectMobile.value) {
            return deviceSelectMobile.value;
        }
        return '';
    }
    function currentStartDate() {
        if (startDateInput && startDateInput.value) {
            return startDateInput.value;
        }
        if (startDateInputMobile && startDateInputMobile.value) {
            return startDateInputMobile.value;
        }
        return '';
    }
    function currentEndDate() {
        if (endDateInput && endDateInput.value) {
            return endDateInput.value;
        }
        if (endDateInputMobile && endDateInputMobile.value) {
            return endDateInputMobile.value;
        }
        return '';
    }

    function navigate(deviceId, startDate, endDate) {
        var params = new URLSearchParams();
        if (deviceId) {
            params.set('device_id', deviceId);
        }
        if (startDate) {
            params.set('start_date', startDate);
        }
        if (endDate) {
            params.set('end_date', endDate);
        }
        window.location.href = routeRiwayat + '?' + params.toString();
    }

    function syncFilters() {
        if (deviceSelectDesktop && deviceSelectMobile) {
            deviceSelectMobile.value = deviceSelectDesktop.value;
        }
        if (startDateInput && startDateInputMobile) {
            startDateInputMobile.value = startDateInput.value;
        }
        if (endDateInput && endDateInputMobile) {
            endDateInputMobile.value = endDateInput.value;
        }
    }

    [deviceSelectDesktop, deviceSelectMobile, startDateInput, endDateInput, startDateInputMobile, endDateInputMobile].forEach(function (el) {
        if (el) {
            el.addEventListener('change', syncFilters);
        }
    });

    // Auto-select first device on first load (no device_id in URL) -> memuat data rentang 7 hari terakhir
    var urlParams = new URLSearchParams(window.location.search);
    if (!urlParams.has('device_id')) {
        var firstSelect = deviceSelectDesktop || deviceSelectMobile;
        var firstOption = firstSelect ? firstSelect.querySelector('option[value]:not([value=""])') : null;
        if (firstOption && firstSelect) {
            firstSelect.value = firstOption.value;
            syncFilters();
            navigate(firstOption.value, '', '');
        }
    }

    // Grafik garis kelembaban dengan garis ambang bawah/atas; hanya dibuat jika ada data
    var canvas = document.getElementById('moistureChart');
    if (canvas) {
        var chartData = window.moistureChartData || { labels: [], values: [] };
        var labels = chartData.labels;
        var values = chartData.values;
        var ambangBawah = parseInt(canvas.dataset.ambangBawah || '40', 10);
        var ambangAtas = parseInt(canvas.dataset.ambangAtas || '60', 10);

        var prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        function createGradient(ctx, chartArea) {
            if (!chartArea) return null;
            var gradient = ctx.createLinearGradient(0, chartArea.top, 0, chartArea.bottom);
            gradient.addColorStop(0, 'rgba(53, 224, 161, 0.25)');
            gradient.addColorStop(1, 'rgba(7, 80, 63, 0)');
            return gradient;
        }

        function initChart() {
            if (typeof Chart === 'undefined') {
                setTimeout(initChart, 50);
                return;
            }
            if (labels.length === 0) {
                return;
            }
            var chart = new Chart(canvas, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [
                        {
                            label: 'Kelembaban (%)',
                            data: values,
                            borderColor: '#35e0a1',
                            backgroundColor: function(context) {
                                var chart = context.chart;
                                var ctx = chart.ctx;
                                var chartArea = chart.chartArea;
                                return createGradient(ctx, chartArea);
                            },
                            fill: true,
                            tension: 0.35,
                            borderWidth: 2.5,
                            pointRadius: 0,
                            pointHoverRadius: 5,
                            pointBackgroundColor: '#141511',
                            pointBorderColor: '#35e0a1',
                            pointBorderWidth: 2,
                            spanGaps: true,
                        },
                        {
                            label: 'Zona Optimal',
                            data: values.map(function(v, i) {
                                return ambangAtas;
                            }),
                            borderColor: 'transparent',
                            backgroundColor: 'rgba(53, 224, 161, 0.08)',
                            fill: '-1',
                            pointRadius: 0,
                            pointHoverRadius: 0,
                            borderWidth: 0,
                        },
                        {
                            label: 'Ambang Bawah',
                            data: new Array(labels.length).fill(ambangBawah),
                            borderColor: '#B45309',
                            borderDash: [6, 6],
                            borderWidth: 1.5,
                            fill: false,
                            pointRadius: 0,
                            pointHoverRadius: 0,
                        },
                        {
                            label: 'Ambang Atas',
                            data: new Array(labels.length).fill(ambangAtas),
                            borderColor: '#1D4ED8',
                            borderDash: [6, 6],
                            borderWidth: 1.5,
                            fill: false,
                            pointRadius: 0,
                            pointHoverRadius: 0,
                        },
                    ],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: {
                        mode: 'index',
                        intersect: false,
                    },
                    animation: prefersReducedMotion ? false : { duration: 600, easing: 'easeOutQuart' },
                    plugins: {
                        legend: {
                            display: true,
                            position: 'top',
                            align: 'start',
                            labels: {
                                usePointStyle: true,
                                color: '#cfc7ae',
                                padding: 16,
                                boxWidth: 8,
                                font: {
                                    family: 'Space Mono',
                                    size: 12,
                                },
                            },
                        },
                        tooltip: {
                            backgroundColor: '#141511',
                            titleColor: '#ffffff',
                            bodyColor: '#ffffff',
                            padding: 10,
                            cornerRadius: 10,
                            displayColors: false,
                            titleFont: {
                                family: 'Space Mono',
                                size: 13,
                            },
                            bodyFont: {
                                family: 'Space Mono',
                                size: 12,
                            },
                            callbacks: {
                                label: function (context) {
                                    if (context.datasetIndex === 0) {
                                        var val = context.parsed.y;
                                        return 'Kelembaban: ' + (Number.isInteger(val) ? val : val.toFixed(1)) + '%';
                                    }
                                    return null;
                                },
                            },
                        },
                    },
                    scales: {
                        x: {
                            grid: {
                                display: false,
                            },
                            border: { display: false },
                            ticks: {
                                maxTicksLimit: 7,
                                maxRotation: 0,
                                font: {
                                    family: 'Space Mono',
                                    size: 12,
                                },
                                color: '#cfc7ae',
                            },
                        },
                        y: {
                            min: 0,
                            max: 100,
                            grid: {
                                color: 'rgba(247,234,208,0.12)',
                                drawBorder: false,
                            },
                            border: { display: false },
                            ticks: {
                                stepSize: 20,
                                font: {
                                    family: 'Space Mono',
                                    size: 12,
                                },
                                color: '#cfc7ae',
                                callback: function (value) {
                                    return value + '%';
                                },
                            },
                            title: { display: false },
                        },
                    },
                },
            });
        }
        initChart();
    }
});
</script>
@endsection
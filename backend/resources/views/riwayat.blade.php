@extends('layouts.app')

@section('title', 'Riwayat — Plantech')

@section('content')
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
        <header class="mb-8">
            <nav class="flex items-center gap-2 text-body-sm text-pewter mb-4" aria-label="Breadcrumb">
                <a href="{{ route('dashboard') }}" class="hover:text-forest-ink transition-colors">Dashboard</a>
                <span>/</span>
                <span class="text-charcoal font-medium">Riwayat</span>
            </nav>
            <h1 class="font-serif text-heading tracking-[-0.012em] mb-2">Riwayat</h1>
            <p class="text-body text-charcoal/80 max-w-[60ch]">Lihat grafik kelembaban dan riwayat penyiraman perangkat.</p>
        </header>

        {{-- Sidebar Navigation --}}
        <div class="flex flex-col lg:flex-row gap-6 pt-[7rem]">
            {{-- Sidebar --}}
            <aside class="lg:w-64 flex-shrink-0 sticky top-[7rem]">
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

                {{-- Device Selector --}}
                @if ($devices->count() > 0)
                    <div class="mt-4 bg-pure-white rounded-[var(--radius-card)] border border-moss p-4">
                        <h3 class="font-serif text-subheading tracking-[-0.012em] mb-3">Pilih Perangkat</h3>
                        <select id="device-filter" class="input mb-3">
                            <option value="">-- Pilih Perangkat --</option>
                            @foreach ($devices as $device)
                                <option value="{{ $device->id_device }}" {{ $selectedDeviceId == $device->id_device ? 'selected' : '' }}>
                                    {{ $device->nama_perangkat }}
                                </option>
                            @endforeach
                        </select>
                        
                        <div class="space-y-3 mb-3">
                            <div>
                                <label class="text-body-sm text-charcoal block mb-1">Dari</label>
                                <input type="date" id="start-date" class="input" value="{{ $startDate }}">
                            </div>
                            <div>
                                <label class="text-body-sm text-charcoal block mb-1">Sampai</label>
                                <input type="date" id="end-date" class="input" value="{{ $endDate }}">
                            </div>
                        </div>
                        
                        <button class="btn-primary w-full" id="apply-btn">Terapkan</button>
                        <button class="btn-secondary w-full mt-2" id="reset-btn">Reset</button>
                    </div>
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
                    <div class="grid grid-cols-2 gap-4">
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
                    <x-card variant="default" class="text-center py-16">
                        <svg class="w-16 h-16 mx-auto text-pewter mb-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                        </svg>
                        <h2 class="font-serif text-heading tracking-[-0.012em] mb-2">Belum Ada Perangkat</h2>
                        <p class="text-body text-pewter mb-6">Anda belum memiliki perangkat yang terdaftar.</p>
                        @if (Auth::user()->isAdmin())
                            <a href="{{ route('admin.kelola') }}" class="btn-primary">Kelola Perangkat</a>
                        @endif
                    </x-card>
                @else
                    {{-- Filter Form (Mobile) --}}
                    <div class="lg:hidden mb-6 bg-pure-white rounded-[var(--radius-card)] border border-moss p-4">
                        <h3 class="font-serif text-subheading tracking-[-0.012em] mb-3">Filter Data</h3>
                        <div class="space-y-3">
                            <select id="device-filter-mobile" class="input">
                                <option value="">-- Pilih Perangkat --</option>
                                @foreach ($devices as $device)
                                    <option value="{{ $device->id_device }}" {{ $selectedDeviceId == $device->id_device ? 'selected' : '' }}>
                                        {{ $device->nama_perangkat }}
                                    </option>
                                @endforeach
                            </select>
                            <div class="space-y-3">
                                <div>
                                    <label class="text-body-sm text-charcoal block mb-1">Dari</label>
                                    <input type="date" id="start-date-mobile" class="input" value="{{ $startDate }}">
                                </div>
                                <div>
                                    <label class="text-body-sm text-charcoal block mb-1">Sampai</label>
                                    <input type="date" id="end-date-mobile" class="input" value="{{ $endDate }}">
                                </div>
                            </div>
                            <div class="flex gap-2">
                                <button class="btn-primary flex-1" id="apply-btn-mobile">Terapkan</button>
                                <button class="btn-secondary flex-1" id="reset-btn-mobile">Reset</button>
                            </div>
                        </div>
                    </div>

                    @if ($selectedDeviceId && $device)
                        {{-- Chart Section --}}
                        <x-card variant="default" class="mb-6">
                            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
                                <h3 class="font-serif text-subheading tracking-[-0.012em]">Grafik Kelembaban - {{ $device->nama_perangkat }}</h3>
                                <div class="flex items-center gap-4 text-body-sm text-pewter" x-show="settings">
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
                                <div class="relative h-80" style="max-height: 400px;">
                                    <canvas id="moistureChart"
                                        data-labels="{{ json_encode($readings->map(fn($r) => $r->waktu->format('d/m H:i'))->values()) }}"
                                        data-values="{{ json_encode($readings->map(fn($r) => (float) $r->kelembaban_persen)->values()) }}"
                                        data-ambang-bawah="{{ $settings?->ambang_bawah ?? 40 }}"
                                        data-ambang-atas="{{ $settings?->ambang_atas ?? 60 }}"
                                        aria-label="Grafik kelembaban tanah dalam persen seiring waktu"></canvas>
                                </div>
                            @endif
                        </x-card>

                        {{-- Watering Logs Table --}}
                        <x-card variant="default">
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
                                            <tr class="text-left text-body-sm text-pewter border-b border-moss">
                                                <th class="pb-3 font-medium">Waktu Mulai</th>
                                                <th class="pb-3 font-medium">Waktu Selesai</th>
                                                <th class="pb-3 font-medium">Durasi</th>
                                                <th class="pb-3 font-medium">Pemicu</th>
                                                <th class="pb-3 font-medium">Kelembaban Awal</th>
                                                <th class="pb-3 font-medium">Kelembaban Akhir</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-moss">
                                            @foreach ($wateringLogs as $log)
                                                <tr class="hover:bg-bone/50 transition-colors">
                                                    <td class="py-3 text-body">{{ $log->mulai->format('d/m/Y H:i:s') }}</td>
                                                    <td class="py-3 text-body">{{ $log->selesai->format('d/m/Y H:i:s') }}</td>
                                                    <td class="py-3 text-body">{{ $log->durasi_detik }} detik</td>
                                                    <td class="py-3 text-body">
                                                        <span class="inline-flex items-center gap-1 px-2 py-1 rounded-[var(--radius-pill)] text-caption font-medium"
                                                            @if($log->pemicu === 'manual')
                                                                class="bg-sky-card text-forest-ink"
                                                            @elseif($log->pemicu === 'auto')
                                                                class="bg-vivid-lime text-charcoal"
                                                            @elseif($log->pemicu === 'sensor_error')
                                                                class="bg-red-100 text-red-700"
                                                            @else
                                                                class="bg-ash-gray text-pewter"
                                                            @endif
                                                        >
                                                            {{ ucfirst($log->pemicu) }}
                                                        </span>
                                                    </td>
                                                    <td class="py-3 text-body">{{ $log->kelembaban_awal ?? '-' }}%</td>
                                                    <td class="py-3 text-body">{{ $log->kelembaban_akhir ?? '-' }}%</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endif
                        </x-card>
                    @elseif ($selectedDeviceId && !$device)
                        <x-card variant="default" class="text-center py-16">
                            <svg class="w-16 h-16 mx-auto text-pewter mb-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                <circle cx="12" cy="12" r="10"></circle>
                                <line x1="12" y1="8" x2="12" y2="12"></line>
                                <line x1="12" y1="16" x2="12.01" y2="16"></line>
                            </svg>
                            <h2 class="font-serif text-heading tracking-[-0.012em] mb-2">Perangkat Tidak Ditemukan</h2>
                            <p class="text-body text-pewter">Perangkat yang dipilih tidak tersedia atau bukan milik Anda.</p>
                        </x-card>
                    @else
                        <x-card variant="default" class="text-center py-16">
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
    var applyBtn = document.getElementById('apply-btn');
    var applyBtnMobile = document.getElementById('apply-btn-mobile');
    var resetBtn = document.getElementById('reset-btn');
    var resetBtnMobile = document.getElementById('reset-btn-mobile');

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

    if (applyBtn) {
        applyBtn.addEventListener('click', function () {
            navigate(currentDeviceId(), currentStartDate(), currentEndDate());
        });
    }
    if (applyBtnMobile) {
        applyBtnMobile.addEventListener('click', function () {
            navigate(currentDeviceId(), currentStartDate(), currentEndDate());
        });
    }
    if (resetBtn) {
        resetBtn.addEventListener('click', function () {
            window.location.href = routeRiwayat;
        });
    }
    if (resetBtnMobile) {
        resetBtnMobile.addEventListener('click', function () {
            window.location.href = routeRiwayat;
        });
    }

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
        var labels = JSON.parse(canvas.dataset.labels || '[]');
        var values = JSON.parse(canvas.dataset.values || '[]');
        var ambangBawah = parseInt(canvas.dataset.ambangBawah || '40', 10);
        var ambangAtas = parseInt(canvas.dataset.ambangAtas || '60', 10);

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
                            borderColor: '#07503f',
                            backgroundColor: 'rgba(7, 80, 63, 0.1)',
                            fill: true,
                            tension: 0.3,
                            pointRadius: 3,
                            pointHoverRadius: 5,
                            pointBackgroundColor: '#07503f',
                            pointBorderColor: '#ffffff',
                            pointBorderWidth: 2,
                        },
                        {
                            label: 'Ambang Bawah',
                            data: new Array(labels.length).fill(ambangBawah),
                            borderColor: '#07503f',
                            borderDash: [5, 5],
                            borderWidth: 2,
                            fill: false,
                            pointRadius: 0,
                            pointHoverRadius: 0,
                        },
                        {
                            label: 'Ambang Atas',
                            data: new Array(labels.length).fill(ambangAtas),
                            borderColor: '#dc2626',
                            borderDash: [5, 5],
                            borderWidth: 2,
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
                    plugins: {
                        legend: {
                            display: true,
                            position: 'top',
                            labels: {
                                usePointStyle: true,
                                padding: 20,
                                font: {
                                    family: 'Inter',
                                    size: 12,
                                },
                            },
                        },
                        tooltip: {
                            backgroundColor: '#212529',
                            titleFont: {
                                family: 'Cormorant Garamond',
                                size: 16,
                            },
                            bodyFont: {
                                family: 'Inter',
                                size: 13,
                            },
                            padding: 12,
                            cornerRadius: 8,
                            callbacks: {
                                label: function (context) {
                                    if (context.datasetIndex === 0) {
                                        return 'Kelembaban: ' + context.parsed.y + '%';
                                    }
                                    return context.dataset.label + ': ' + context.parsed.y + '%';
                                },
                            },
                        },
                    },
                    scales: {
                        x: {
                            grid: {
                                display: false,
                            },
                            ticks: {
                                maxTicksLimit: 10,
                                font: {
                                    family: 'Inter',
                                    size: 11,
                                },
                                color: '#6d6d6d',
                            },
                        },
                        y: {
                            min: 0,
                            max: 100,
                            grid: {
                                color: '#efefef',
                            },
                            ticks: {
                                stepSize: 10,
                                font: {
                                    family: 'Inter',
                                    size: 11,
                                },
                                color: '#6d6d6d',
                                callback: function (value) {
                                    return value + '%';
                                },
                            },
                            title: {
                                display: true,
                                text: 'Kelembaban (%)',
                                font: {
                                    family: 'Inter',
                                    size: 12,
                                    weight: 500,
                                },
                                color: '#353535',
                            },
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
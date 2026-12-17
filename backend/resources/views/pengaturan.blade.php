@extends('layouts.app')

@section('title', 'Pengaturan — Plantech')

@section('content')
<div class="section-bone">
    <div class="container-main">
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
                            <a href="{{ route('riwayat') }}" class="nav-pill-item block">
                                <svg class="w-5 h-5 inline mr-2" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path d="M3 3v18h18"></path>
                                    <path d="m19 9-5 5-4-4-3 3"></path>
                                </svg>
                                Riwayat
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('pengaturan') }}" class="nav-pill-item active block" aria-current="page">
                                <svg class="w-5 h-5 inline mr-2" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <circle cx="12" cy="12" r="3"></circle>
                                    <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06-.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"></path>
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
                        <div class="relative">
                            <select id="device-filter" class="input pr-10 appearance-none" onchange="changeDevice()">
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
                        @if (Auth::user()->isAdmin())
                            <a href="{{ route('admin.kelola') }}" class="btn-primary">Kelola Perangkat</a>
                        @endif
                    </x-card>
                @elseif ($selectedDeviceId && $device)
                    <form method="POST" action="{{ route('pengaturan.update', $device->id_device) }}" class="space-y-6" novalidate>
                        @csrf
                        @method('POST')

                        {{-- Device Info --}}
                        <x-card variant="default" class="p-6 md:p-7">
                            <div class="flex items-center gap-4 mb-4">
                                <div class="w-14 h-14 rounded-[var(--radius-card)] bg-sky-card flex items-center justify-center flex-shrink-0">
                                    <svg class="w-8 h-8 text-forest-ink" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="font-serif text-heading-sm tracking-[-0.012em]">{{ $device->nama_perangkat }}</h3>
                                    <p class="text-body-sm text-pewter">{{ $device->lokasi ?? 'Lokasi tidak disetel' }}</p>
                                </div>
                            </div>
                        </x-card>

                        {{-- Threshold Settings --}}
                        <x-card variant="default" class="p-6 md:p-7">
                            <h3 class="font-serif text-subheading tracking-[-0.012em] mb-6">Ambang Kelembaban</h3>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                                {{-- Ambang Bawah --}}
                                <div>
                                    <label for="ambang_bawah" class="block text-body-sm font-medium text-charcoal mb-2">
                                        Ambang Bawah <span class="text-pewter font-normal">(%)</span>
                                    </label>
                                    <input 
                                        type="number" 
                                        id="ambang_bawah" 
                                        name="ambang_bawah" 
                                        value="{{ old('ambang_bawah', $settings->ambang_bawah ?? 40) }}" 
                                        min="0" 
                                        max="99" 
                                        class="input h-11"
                                        required
                                        aria-describedby="ambang_bawah_help"
                                    >
                                    <p id="ambang_bawah_help" class="text-caption text-pewter mt-1.5">Pompa akan menyala bila kelembaban turun di bawah nilai ini.</p>
                                    @error('ambang_bawah')
                                        <p class="text-caption text-red-600 mt-1.5" role="alert">{{ $message }}</p>
                                    @enderror
                                </div>

                                {{-- Ambang Atas --}}
                                <div>
                                    <label for="ambang_atas" class="block text-body-sm font-medium text-charcoal mb-2">
                                        Ambang Atas <span class="text-pewter font-normal">(%)</span>
                                    </label>
                                    <input 
                                        type="number" 
                                        id="ambang_atas" 
                                        name="ambang_atas" 
                                        value="{{ old('ambang_atas', $settings->ambang_atas ?? 60) }}" 
                                        min="1" 
                                        max="100" 
                                        class="input h-11"
                                        required
                                        aria-describedby="ambang_atas_help"
                                    >
                                    <p id="ambang_atas_help" class="text-caption text-pewter mt-1.5">Pompa akan mati bila kelembaban naik di atas nilai ini.</p>
                                    @error('ambang_atas')
                                        <p class="text-caption text-red-600 mt-1.5" role="alert">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            {{-- Visual threshold indicator --}}
                            <div class="mb-6 p-4 bg-bone rounded-[var(--radius-card)] border border-moss">
                                <div class="flex items-center justify-between text-caption text-pewter mb-2">
                                    <span>0%</span>
                                    <span>100%</span>
                                </div>
                                <div class="relative h-6 bg-ash-gray rounded-[var(--radius-pill)] overflow-hidden">
                                    {{-- Dry zone --}}
                                    <div class="absolute top-0 bottom-0 bg-red-100" style="width: {{ old('ambang_bawah', $settings->ambang_bawah ?? 40) }}%; left: 0;"></div>
                                    {{-- Optimal zone --}}
                                    <div class="absolute top-0 bottom-0 bg-vivid-lime/30" 
                                        style="left: {{ old('ambang_bawah', $settings->ambang_bawah ?? 40) }}%; width: {{ (old('ambang_atas', $settings->ambang_atas ?? 60) - old('ambang_bawah', $settings->ambang_bawah ?? 40)) }}%;"></div>
                                    {{-- Wet zone --}}
                                    <div class="absolute top-0 bottom-0 bg-blue-100" 
                                        style="left: {{ old('ambang_atas', $settings->ambang_atas ?? 60) }}%; right: 0;"></div>
                                    {{-- Threshold markers --}}
                                    <div class="absolute top-0 bottom-0 w-px bg-forest-ink" 
                                        style="left: {{ old('ambang_bawah', $settings->ambang_bawah ?? 40) }}%;" 
                                        id="marker-bawah"></div>
                                    <div class="absolute top-0 bottom-0 w-px bg-red-600" 
                                        style="left: {{ old('ambang_atas', $settings->ambang_atas ?? 60) }}%;" 
                                        id="marker-atas"></div>
                                </div>
                                <div class="flex justify-between text-caption mt-2">
                                    <span class="text-red-600 font-medium" id="label-bawah">Kering (< {{ old('ambang_bawah', $settings->ambang_bawah ?? 40) }}%)</span>
                                    <span class="text-forest-ink font-medium" id="label-optimal">Optimal</span>
                                    <span class="text-blue-600 font-medium" id="label-atas">Basah (> {{ old('ambang_atas', $settings->ambang_atas ?? 60) }}%)</span>
                                </div>
                            </div>
                        </x-card>

                        {{-- Pump Settings --}}
                        <x-card variant="default" class="p-6 md:p-7">
                            <h3 class="font-serif text-subheading tracking-[-0.012em] mb-6">Pengaturan Pompa</h3>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                                {{-- Durasi Maks Pompa --}}
                                <div>
                                    <label for="durasi_maks_pompa" class="block text-body-sm font-medium text-charcoal mb-2">
                                        Durasi Maksimal Pompa <span class="text-pewter font-normal">(detik)</span>
                                    </label>
                                    <input 
                                        type="number" 
                                        id="durasi_maks_pompa" 
                                        name="durasi_maks_pompa" 
                                        value="{{ old('durasi_maks_pompa', $settings->durasi_maks_pompa ?? 30) }}" 
                                        min="1" 
                                        max="3600" 
                                        class="input h-11"
                                        required
                                        aria-describedby="durasi_help"
                                    >
                                    <p id="durasi_help" class="text-caption text-pewter mt-1.5">Waktu maksimum pompa berjalan terus menerus dalam satu siklus penyiraman.</p>
                                    @error('durasi_maks_pompa')
                                        <p class="text-caption text-red-600 mt-1.5" role="alert">{{ $message }}</p>
                                    @enderror
                                </div>

                                {{-- Jeda Resap --}}
                                <div>
                                    <label for="jeda_resap" class="block text-body-sm font-medium text-charcoal mb-2">
                                        Jeda Resap <span class="text-pewter font-normal">(detik)</span>
                                    </label>
                                    <input 
                                        type="number" 
                                        id="jeda_resap" 
                                        name="jeda_resap" 
                                        value="{{ old('jeda_resap', $settings->jeda_resap ?? 60) }}" 
                                        min="1" 
                                        max="3600" 
                                        class="input h-11"
                                        required
                                        aria-describedby="jeda_help"
                                    >
                                    <p id="jeda_help" class="text-caption text-pewter mt-1.5">Waktu tunggu setelah pompa mati agar air meresap sebelum membaca sensor ulang.</p>
                                    @error('jeda_resap')
                                        <p class="text-caption text-red-600 mt-1.5" role="alert">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </x-card>

                        {{-- Mode Setting --}}
                        <x-card variant="default" class="p-6 md:p-7">
                            <h3 class="font-serif text-subheading tracking-[-0.012em] mb-6">Mode Operasi</h3>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                {{-- Auto Mode --}}
                                <label class="relative cursor-pointer">
                                    <input 
                                        type="radio" 
                                        name="mode" 
                                        value="auto" 
                                        {{ (old('mode', $settings->mode ?? 'auto') === 'auto') ? 'checked' : '' }} 
                                        class="sr-only peer focus-visible:not-sr-only focus-visible:absolute focus-visible:z-10 focus-visible:ring-2 focus-visible:ring-forest-ink focus-visible:ring-offset-2 focus-visible:rounded-[var(--radius-card)]"
                                        required
                                    >
                                    <div class="p-6 border-2 rounded-[var(--radius-card)] text-center transition-all h-full flex flex-col items-center justify-center
                                        peer-checked:border-forest-ink peer-checked:bg-sage-card
                                        border-moss hover:border-forest-ink/50">
                                        <svg class="w-10 h-10 mx-auto text-forest-ink mb-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                            <rect x="2" y="4" width="20" height="16" rx="2"></rect>
                                            <path d="M6 8h12M6 12h10M6 16h8"></path>
                                        </svg>
                                        <h4 class="font-serif text-subheading tracking-[-0.012em] mb-2">Otomatis</h4>
                                        <p class="text-body-sm text-pewter">Perangkat mengatur penyiraman otomatis berdasarkan ambang kelembaban.</p>
                                    </div>
                                </label>

                                {{-- Manual Mode --}}
                                <label class="relative cursor-pointer">
                                    <input 
                                        type="radio" 
                                        name="mode" 
                                        value="manual" 
                                        {{ (old('mode', $settings->mode ?? 'auto') === 'manual') ? 'checked' : '' }} 
                                        class="sr-only peer focus-visible:not-sr-only focus-visible:absolute focus-visible:z-10 focus-visible:ring-2 focus-visible:ring-forest-ink focus-visible:ring-offset-2 focus-visible:rounded-[var(--radius-card)]"
                                    >
                                    <div class="p-6 border-2 rounded-[var(--radius-card)] text-center transition-all h-full flex flex-col items-center justify-center
                                        peer-checked:border-forest-ink peer-checked:bg-sage-card
                                        border-moss hover:border-forest-ink/50">
                                        <svg class="w-10 h-10 mx-auto text-forest-ink mb-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                                            <path d="M18 11V6a2 2 0 0 0-2-2v0a2 2 0 0 0-2 2v0"></path>
                                            <path d="M14 10V4a2 2 0 0 0-2-2v0a2 2 0 0 0-2 2v2"></path>
                                            <path d="M10 10.5V6a2 2 0 0 0-2-2v0a2 2 0 0 0-2 2v8"></path>
                                            <path d="M18 8a2 2 0 1 1 4 0v6a8 8 0 0 1-8 8h-2c-2.8 0-4.5-.86-5.99-2.34l-3.02 3.02a2 2 0 0 1-2.83 0L2 15a2 2 0 0 1 0-2.83l3.35-3.35A6.98 6.98 0 0 1 6.52 8H18z"></path>
                                        </svg>
                                        <h4 class="font-serif text-subheading tracking-[-0.012em] mb-2">Manual</h4>
                                        <p class="text-body-sm text-pewter">Penyiraman hanya dilakukan melalui tombol 'Siram Sekarang' di dashboard.</p>
                                    </div>
                                </label>
                            </div>
                            @error('mode')
                                <p class="text-caption text-red-600 mt-2" role="alert">{{ $message }}</p>
                            @enderror
                        </x-card>

                        {{-- Help Panel --}}
                        <x-card variant="sage" class="p-5 md:p-6 border-2 border-forest-ink/30">
                            <div class="flex items-start gap-4">
                                <svg class="w-6 h-6 text-forest-ink mt-0.5 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <path d="M12 16v-4M12 8h.01"></path>
                                </svg>
                                <div class="flex-1 min-w-0">
                                    <h4 class="font-serif text-subheading tracking-[-0.012em] mb-4 text-forest-ink">Panduan Pengaturan</h4>
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-3">
                                        <div>
                                            <span class="font-medium text-forest-ink">Ambang Bawah</span>
                                            <p class="text-body-sm text-forest-ink/80 leading-relaxed">Titik kelembaban di mana pompa mulai menyiram. Sesuaikan dengan jenis tanaman (tanaman tropis: 30-40%, sukulen: 15-25%).</p>
                                        </div>
                                        <div>
                                            <span class="font-medium text-forest-ink">Ambang Atas</span>
                                            <p class="text-body-sm text-forest-ink/80 leading-relaxed">Titik kelembaban di mana pompa berhenti. Harus lebih tinggi dari ambang bawah. Jarak 20-30% dari ambang bawah ideal untuk mencegah pompa nyala-mati cepat.</p>
                                        </div>
                                        <div>
                                            <span class="font-medium text-forest-ink">Durasi Maks Pompa</span>
                                            <p class="text-body-sm text-forest-ink/80 leading-relaxed">Proteksi agar pompa tidak terbakar. Disarankan 30-60 detik per siklus.</p>
                                        </div>
                                        <div>
                                            <span class="font-medium text-forest-ink">Jeda Resap</span>
                                            <p class="text-body-sm text-forest-ink/80 leading-relaxed">Waktu untuk air meresap ke sensor. Disarankan 60-120 detik.</p>
                                        </div>
                                        <div class="md:col-span-2">
                                            <span class="font-medium text-forest-ink">Mode Otomatis</span>
                                            <p class="text-body-sm text-forest-ink/80 leading-relaxed">Perangkat mengecek sensor dan menyiram otomatis. Mode Manual: hanya siram via dashboard.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </x-card>

                        {{-- Submit Buttons --}}
                        <div class="mb-16 flex flex-col sm:flex-row gap-3">
                            <button type="submit" class="btn-primary flex-1 h-11 flex items-center justify-center gap-2">
                                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path>
                                    <polyline points="17 21 17 13 7 13 7 21"></polyline>
                                    <polyline points="7 3 7 8 15 8"></polyline>
                                </svg>
                                Simpan Pengaturan
                            </button>
                            <a href="{{ route('dashboard') }}" class="btn-secondary flex-1 h-11 flex items-center justify-center">Kembali ke Dashboard</a>
                        </div>
                    </form>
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
                            <circle cx="12" cy="12" r="3"></circle>
                            <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06-.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"></path>
                        </svg>
                        <h2 class="font-serif text-heading tracking-[-0.012em] mb-2">Pilih Perangkat</h2>
                        <p class="text-body text-pewter mb-4">Silakan pilih perangkat dari sidebar untuk mengubah pengaturannya.</p>
                    </x-card>
                @endif
            </main>
        </div>
    </div>
</div>

<script>
// Change device handler
function changeDevice() {
    const deviceId = document.getElementById('device-filter').value;
    const params = new URLSearchParams();
    if (deviceId) params.set('device_id', deviceId);
    window.location.href = '{{ route('pengaturan') }}?' + params.toString();
}

// Update visual threshold indicator on input change
document.addEventListener('DOMContentLoaded', function() {
    const ambangBawah = document.getElementById('ambang_bawah');
    const ambangAtas = document.getElementById('ambang_atas');
    
    function updateVisuals() {
        const bawah = parseInt(ambangBawah.value) || 40;
        const atas = parseInt(ambangAtas.value) || 60;
        
        if (bawah >= atas) {
            ambangAtas.setCustomValidity('Ambang atas harus lebih besar dari ambang bawah');
            ambangAtas.reportValidity();
        } else {
            ambangAtas.setCustomValidity('');
        }
        
        // Update visual elements
        const dryZone = document.querySelector('[style*="left: 0%"]');
        const optimalZone = document.querySelector('[style*="width:"]:not([style*="left: 0%"])');
        const wetZone = document.querySelector('[style*="right: 0%"]');
        const markerBawah = document.getElementById('marker-bawah');
        const markerAtas = document.getElementById('marker-atas');
        const labelBawah = document.getElementById('label-bawah');
        const labelAtas = document.getElementById('label-atas');
        
        if (dryZone) dryZone.style.width = bawah + '%';
        if (optimalZone) optimalZone.style.left = bawah + '%';
        if (optimalZone) optimalZone.style.width = (atas - bawah) + '%';
        if (wetZone) wetZone.style.left = atas + '%';
        if (markerBawah) markerBawah.style.left = bawah + '%';
        if (markerAtas) markerAtas.style.left = atas + '%';
        if (labelBawah) labelBawah.textContent = 'Kering (< ' + bawah + '%)';
        if (labelAtas) labelAtas.textContent = 'Basah (> ' + atas + '%)';
    }
    
    ambangBawah?.addEventListener('input', updateVisuals);
    ambangAtas?.addEventListener('input', updateVisuals);
});
</script>
@endsection
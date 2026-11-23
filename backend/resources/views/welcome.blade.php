@extends('layouts.app')

@section('title', 'Plantech — Smart Garden')

@section('content')
    {{-- Hero Section --}}
    <section class="relative min-h-[90vh] flex items-center justify-center bg-cover bg-center" style="background-image: url('{{ asset('images/hero-garden.jpg') }}');">
        {{-- Fallback background for development --}}
        <div class="absolute inset-0 bg-gradient-to-b from-forest-ink/60 to-forest-ink/80" aria-hidden="true"></div>

        <div class="container-main relative z-10 text-center text-pure-white py-20">
            <h1 class="font-serif text-display md:text-heading-lg lg:text-display tracking-[-0.012em] mb-6 leading-tight">
                Tanaman sehat, tanpa lupa menyiram.
            </h1>
            <p class="text-body md:text-heading-sm max-w-2xl mx-auto mb-10 text-pure-white/90">
                Sistem penyiraman otomatis berbasis kelembaban tanah. Sensor membaca, ESP32 memutuskan, pompa menyiram — Anda cukup pantau dari HP.
            </p>
            <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                <x-button variant="primary" size="lg" href="#login">
                    Mulai Pantau
                </x-button>
                <x-button variant="outline-white" size="lg" href="#cara-kerja">
                    Lihat Cara Kerja
                </x-button>
            </div>
            <p class="mt-8 text-body-sm text-pure-white/60 flex items-center justify-center gap-2">
                <svg class="w-5 h-5 animate-bounce" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M12 5v14M19 12l-7 7-7-7"/>
                </svg>
                Scroll to Explore
            </p>
        </div>
    </section>

    {{-- Mengapa Plantech --}}
    <section id="fitur" class="section-forest">
        <div class="container-main">
            <header class="text-center mb-16">
                <h2 class="font-serif text-heading-lg tracking-[-0.012em] mb-4">Mengapa Plantech</h2>
                <p class="text-body text-pure-white/70 max-w-2xl mx-auto">Empat alasan mengapa pecinta tanaman memilih sistem kami</p>
            </header>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach([
                    ['icon' => 'droplets', 'title' => 'Penyiraman Sesuai Kebutuhan', 'desc' => 'Sensor kelembaban capacitive membaca tanah tiap 5 detik, pompa hanya menyala saat benar-benar diperlukan.'],
                    ['icon' => 'leaf', 'title' => 'Hemat Air & Waktu', 'desc' => 'Ambang bawah/atas (default 40%/60%) mencegah penyiraman berlebihan. Anda hemat air hingga 50%.'],
                    ['icon' => 'smartphone', 'title' => 'Pantau dari HP Kapan Saja', 'desc' => 'Dashboard real-time dengan grafik kelembaban, status pompa, dan kontrol manual dari mana saja.'],
                    ['icon' => 'rotate-cw', 'title' => 'Sebaran Air Merata', 'desc' => 'Kepala penyiram servo 360° berputar saat pompa menyala, menjamin seluruh area pot tersiram rata.'],
                ] as $index => $benefit)
                    <x-card variant="{{ ['sky','peach','sage','bone'][$index] }}" class="text-center">
                        <div class="w-16 h-16 mx-auto mb-4 bg-pure-white/80 rounded-full flex items-center justify-center">
                            {{-- Icon placeholder --}}
                            <svg class="w-8 h-8 text-forest-ink" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                @switch($benefit['icon'])
                                    @case('droplets')
                                        <path d="M12 2.69l5.66 5.66a8 8 0 1 1-11.31 0z"/>
                                        <path d="M8 15a3 3 0 0 0 0-6 3 3 0 0 0 0 6z"/>
                                    @break
                                    @case('leaf')
                                        <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 6.1 17 14.5 14.5 18.8 12.5 22.5 5.5 22.5 5.5 16.5 5.5 11 10 6.1 11 20z"/>
                                        <path d="M2 21c0-3 1.85-5.36 5.08-6 3.44.82 6.56-.5 9.36-3.34"/>
                                    @break
                                    @case('smartphone')
                                        <rect x="5" y="2" width="14" height="20" rx="2" ry="2"/>
                                        <path d="M12 18h.01"/>
                                    @break
                                    @case('rotate-cw')
                                        <path d="M23 4v6h-6"/>
                                        <path d="M1 20a9.5 9.5 0 0 0 14.5-8.5L5 6"/>
                                    @break
                                @endswitch
                            </svg>
                        </div>
                        <h3 class="font-serif text-subheading tracking-[-0.012em] mb-2">{{ $benefit['title'] }}</h3>
                        <p class="text-body-sm text-charcoal/80">{{ $benefit['desc'] }}</p>
                    </x-card>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Masalah yang Kami Selesaikan --}}
    <section class="section-bone">
        <div class="container-main">
            <header class="text-center mb-16">
                <h2 class="font-serif text-heading-lg tracking-[-0.012em] mb-4">Masalah yang Kami Selesaikan</h2>
                <p class="text-body text-pewter max-w-2xl mx-auto">Tantangan nyata yang dihadapi pemilik tanaman</p>
            </header>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach([
                    ['color' => 'sky', 'title' => 'Penyiraman Terlewat Saat Bepergian', 'desc' => 'Tanaman layu karena tidak ada yang menyiram saat Anda liburan atau sibuk di luar kota.'],
                    ['color' => 'peach', 'title' => 'Air Berlebihan Membuat Akar Busuk', 'desc' => 'Menyiram terlalu sering tanpa mengukur kelembaban tanah menyebabkan akar busuk dan tanaman mati.'],
                    ['color' => 'sage', 'title' => 'Tidak Bisa Memantau dari Jauh', 'desc' => 'Tidak ada visibilitas kondisi tanah secara real-time, hanya bisa menebak-nebak kapan harus menyiram.'],
                ] as $index => $problem)
                    <x-card variant="{{ $problem['color'] }}">
                        <h3 class="font-serif text-subheading tracking-[-0.012em] mb-2">{{ $problem['title'] }}</h3>
                        <p class="text-body text-charcoal/80">{{ $problem['desc'] }}</p>
                    </x-card>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Cara Kerja --}}
    <section id="cara-kerja" class="section-bone">
        <div class="container-main">
            <header class="text-center mb-16">
                <h2 class="font-serif text-heading-lg tracking-[-0.012em] mb-4">Cara Kerja</h2>
                <p class="text-body text-pewter max-w-2xl mx-auto">Alur kerja sistem Plantech dalam 4 langkah</p>
            </header>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach([
                    ['step' => '01', 'title' => 'Sensor Membaca Tanah', 'desc' => 'Sensor kelembaban capacitive mengukur kadar air di tanah setiap 5 detik. Data ADC dikonversi ke persentase (0–100%).'],
                    ['step' => '02', 'title' => 'ESP32 Memutuskan', 'desc' => 'Logika lokal di ESP32: jika kelembaban < ambang bawah (40%) → pompa ON. Jika ≥ ambang atas (60%) atau durasi > 30 detik → pompa OFF.'],
                    ['step' => '03', 'title' => 'Pompa + Servo Menyiram', 'desc' => 'Pompa air menyala via relay, servo 360° memutar kepala penyiram agar air tersebar merata ke seluruh area pot.'],
                    ['step' => '04', 'title' => 'Data Tampil di Dashboard', 'desc' => 'ESP32 mengirim telemetri ke server setiap 10 detik. Dashboard menampilkan grafik kelembaban, status perangkat, dan riwayat penyiraman.'],
                ] as $index => $step)
                    <div class="relative">
                        <div class="absolute left-1/2 -translate-x-1/2 top-0 w-12 h-12 bg-forest-ink text-pure-white rounded-full flex items-center justify-center font-serif text-heading-sm font-medium z-10">
                            {{ $step['step'] }}
                        </div>
                        <x-card variant="default" class="pt-16">
                            <h3 class="font-serif text-subheading tracking-[-0.012em] mb-2">{{ $step['title'] }}</h3>
                            <p class="text-body text-charcoal/80">{{ $step['desc'] }}</p>
                        </x-card>
                        @if ($index < 3)
                            <div class="hidden lg:block absolute left-full top-8 w-full h-0.5 bg-moss" style="width: calc(50% - 6rem);"></div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Statistik Spesifikasi --}}
    <section class="bg-forest-ink text-pure-white py-12">
        <div class="container-main">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
                <div>
                    <p class="font-serif text-heading-lg tracking-[-0.012em]">5 dtk</p>
                    <p class="text-body-sm text-pure-white/70">Baca sensor</p>
                </div>
                <div>
                    <p class="font-serif text-heading-lg tracking-[-0.012em]">10 dtk</p>
                    <p class="text-body-sm text-pure-white/70">Data masuk server</p>
                </div>
                <div>
                    <p class="font-serif text-heading-lg tracking-[-0.012em]">40% / 60%</p>
                    <p class="text-body-sm text-pure-white/70">Ambang default</p>
                </div>
                <div>
                    <p class="font-serif text-heading-lg tracking-[-0.012em]">30 dtk</p>
                    <p class="text-body-sm text-pure-white/70">Proteksi maks pompa</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Kata Pengguna --}}
    <section class="section-bone">
        <div class="container-main">
            <header class="text-center mb-16">
                <h2 class="font-serif text-heading-lg tracking-[-0.012em] mb-4">Kata Pengguna</h2>
                <p class="text-body text-pewter max-w-2xl mx-auto">Feedback dari komunitas Plantech</p>
            </header>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach(['sky','peach','sage'] as $index => $color)
                    <x-card variant="{{ $color }}">
                        <p class="text-body text-charcoal/80 mb-4 italic">"Menunggu hasil wawancara pengguna."</p>
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-pure-white/50 rounded-full"></div>
                            <div>
                                <p class="font-medium text-body-sm">Pengguna Plantech</p>
                                <p class="text-caption text-pewter">Beta tester</p>
                            </div>
                        </div>
                    </x-card>
                @endforeach
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="section-forest text-center">
        <div class="container-main">
            <h2 class="font-serif text-heading-lg tracking-[-0.012em] mb-4">Mulai merawat tanaman dengan cerdas</h2>
            <p class="text-body text-pure-white/70 max-w-xl mx-auto mb-8">Gabungkan ribuan pemilik tanaman yang sudah beralih ke penyiraman otomatis Plantech.</p>
            <x-button variant="primary" size="lg" href="#login">
                Masuk ke Dashboard
            </x-button>
        </div>
    </section>
@endsection
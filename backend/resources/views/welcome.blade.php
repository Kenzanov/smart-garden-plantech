@extends('layouts.app')

@section('title', 'Plantech — Smart Garden')
@section('metaDescription', 'Sistem penyiraman tanaman otomatis berbasis kelembaban tanah dengan ESP32, sensor kapasitif, dan dashboard web. Tanaman sehat, tanpa lupa menyiram.')
@section('ogTitle', 'Plantech — Smart Garden')
@section('ogDescription', 'Penyiraman otomatis, tanaman sehat, air hemat. Sistem berbasis ESP32 dengan dashboard web real-time.')
@section('ogImage', asset('images/hero.jpg'))

@section('content')
    {{-- Hero Section --}}
    <section class="sticky top-0 z-0 h-screen overflow-hidden reveal" aria-label="Hero Plantech">
        {{-- Poster image (shown on narrow screens, fallback) --}}
        <img src="{{ asset('images/hero-garden.jpg') }}" alt="Lanskap tanaman hijau di taman" loading="lazy" class="absolute inset-0 h-full w-full object-cover md:hidden" aria-hidden="true">
        {{-- Video background (shown on 768px and up) --}}
        <video class="absolute inset-0 h-full w-full object-cover hidden md:block" autoplay muted loop playsinline poster="{{ asset('images/hero.jpg') }}" aria-hidden="true">
            <source src="{{ asset('videos/hero.mp4') }}" type="video/mp4">
        </video>

        <div class="relative z-10 flex h-full flex-col items-center justify-center px-6 text-center text-white text-shadow">
            <h1 class="font-serif text-display md:text-heading-lg lg:text-display tracking-[-0.012em] mb-6 leading-tight">
                Tanaman sehat, tanpa lupa menyiram.
            </h1>
            <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                @guest
                    <x-button variant="primary" size="lg" href="{{ route('login') }}">
                        Mulai Pantau
                    </x-button>
                @else
                    @if (Auth::user()->isAdmin())
                        <x-button variant="primary" size="lg" href="{{ route('admin.kelola') }}">
                            Ke Dashboard
                        </x-button>
                    @else
                        <x-button variant="primary" size="lg" href="{{ route('dashboard') }}">
                            Ke Dashboard
                        </x-button>
                    @endif
                @endguest
                <x-button variant="outline-white" size="lg" href="#cara-kerja">
                    Lihat Cara Kerja
                </x-button>
            </div>
            <p class="mt-8 text-body-sm text-white/80 flex items-center justify-center gap-2">
                <svg class="w-5 h-5 animate-bounce text-pure-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M12 5v14M19 12l-7 7-7-7"/>
                </svg>
                Scroll to Explore
            </p>
        </div>
    </section>

    {{-- Mengapa Plantech --}}
    <section id="fitur" class="section-forest relative z-10 py-20 reveal">
        <div class="container-main">
            <header class="text-center mb-16">
                <h2 class="font-serif text-heading tracking-[-0.012em] mb-4">Mengapa Plantech</h2>
                <p class="text-body text-pure-white/70 max-w-[60ch] mx-auto">Empat alasan mengapa pecinta tanaman memilih sistem kami</p>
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
                        <h3 class="font-serif text-subheading tracking-[-0.012em] mb-2 text-charcoal">{{ $benefit['title'] }}</h3>
                        <p class="text-body-sm text-charcoal">{{ $benefit['desc'] }}</p>
                    </x-card>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Masalah yang Kami Selesaikan --}}
    <section class="section-bone relative z-10 py-20 reveal">
        <div class="container-main">
            <header class="text-center mb-16">
                <h2 class="font-serif text-heading tracking-[-0.012em] mb-4">Masalah yang Kami Selesaikan</h2>
                <p class="text-body text-charcoal/80 max-w-[60ch] mx-auto">Tiga tantangan umum dalam perawatan tanaman yang Plantech atasi</p>
            </header>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach([
                    ['color' => 'sky', 'title' => 'Penyiraman Terlewat Saat Bepergian', 'desc' => 'Tanaman layu karena tidak ada yang menyiram saat Anda liburan atau sibuk di luar kota.'],
                    ['color' => 'peach', 'title' => 'Air Berlebihan Membuat Akar Busuk', 'desc' => 'Menyiram terlalu sering tanpa mengukur kelembaban tanah menyebabkan akar busuk dan tanaman mati.'],
                    ['color' => 'sage', 'title' => 'Tidak Bisa Memantau dari Jauh', 'desc' => 'Tidak ada visibilitas kondisi tanah secara real-time, hanya bisa menebak-nebak kapan harus menyiram.'],
                ] as $problem)
                    <x-card variant="{{ $problem['color'] }}">
                        <h3 class="font-serif text-subheading tracking-[-0.012em] mb-2 text-charcoal">{{ $problem['title'] }}</h3>
                        <p class="text-body text-charcoal">{{ $problem['desc'] }}</p>
                    </x-card>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Komponen Perangkat --}}
    <section id="komponen" class="section-forest relative z-10 py-20 reveal">
        <div class="container-main">
            <header class="text-center mb-16">
                <h2 class="font-serif text-heading tracking-[-0.012em] mb-4">Komponen Perangkat</h2>
                <p class="text-body text-pure-white/70 max-w-[60ch] mx-auto">Empat komponen inti dalam setiap unit Plantech</p>
            </header>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach([
                    ['icon' => 'cpu', 'title' => 'ESP32', 'desc' => 'Mikrokontroler yang membaca sensor, menjalankan logika penyiraman, dan mengirim data ke server setiap 10 detik.'],
                    ['icon' => 'droplet', 'title' => 'Sensor Kelembaban Tanah', 'desc' => 'Sensor kapasitif mengukur kadar air di tanah setiap 5 detik dan mengonversinya ke persentase (0–100%).'],
                    ['icon' => 'plug', 'title' => 'Relay dan Pompa', 'desc' => 'Relai menghidupkan pompa air saat kelembaban turun di bawah ambang bawah (40%) dan mematikannya saat >= ambang atas (60%) atau durasi maksimum tercapai.'],
                    ['icon' => 'rotate-cw', 'title' => 'Servo 360°', 'desc' => 'Memutar kepala penyiram selama pompa menyala agar air tersebar merata ke seluruh area pot tanaman.'],
                ] as $komponen)
                    <x-card variant="default" class="text-center border border-moss">
                        <div class="w-14 h-14 mx-auto mb-4 bg-pure-white rounded-full flex items-center justify-center border border-moss">
                            <svg class="w-7 h-7 text-forest-ink" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                @switch($komponen['icon'])
                                    @case('cpu')
                                        <rect x="2" y="2" width="20" height="20" rx="2"/>
                                        <path d="M16 11h3a1 1 0 0 1 1 1v3a1 1 0 0 1-1 1h-3z"/>
                                        <line x1="7.5" y1="7.5" x2="7.51" y2="7.5"/>
                                    @break
                                    @case('droplet')
                                        <path d="M12 2.69l5.66 5.66a8 8 0 1 1-11.31 0z"/>
                                        <path d="M12 12a3 3 0 0 0 0-6 3 3 0 0 0 0 6z"/>
                                    @break
                                    @case('plug')
                                        <path d="M5 3h14v18H5z"/>
                                        <path d="M12 17v-6M8 21h8"/>
                                    @break
                                    @case('rotate-cw')
                                        <path d="M23 4v6h-6"/>
                                        <path d="M20.5 4.5A2.5 2.5 0 0 1 23 7v2a4 4 0 0 1-8 0V4.5z"/>
                                    @break
                                @endswitch
                            </svg>
                        </div>
                        <h3 class="font-serif text-subheading tracking-[-0.012em] mb-2 text-pure-white">{{ $komponen['title'] }}</h3>
                        <p class="text-body-sm text-pure-white/80 max-w-[60ch] mx-auto">{{ $komponen['desc'] }}</p>
                    </x-card>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Cara Kerja --}}
    <section id="cara-kerja" class="section-bone relative z-10 py-20 reveal">
        <div class="container-main">
            <header class="text-center mb-16">
                <h2 class="font-serif text-heading tracking-[-0.012em] mb-4">Cara Kerja</h2>
                <p class="text-body text-charcoal/80 max-w-[60ch] mx-auto">Alur kerja sistem Plantech dalam 4 langkah</p>
            </header>

            {{-- Screenshot dashboard --}}
            <div class="mb-12">
                @if (file_exists(public_path('images/dashboard.jpg')))
                    <img src="{{ asset('images/dashboard.jpg') }}" alt="Tampilan dashboard Plantech: grafik kelembaban dan status perangkat" loading="lazy" class="w-full h-auto rounded-[var(--radius-card)] border border-moss">
                @else
                    <div class="aspect-video bg-ash-gray rounded-[var(--radius-card)] border border-moss flex items-center justify-center">
                        <svg class="w-24 h-24 text-pewter" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                            <rect x="3" y="3" width="18" height="18" rx="2" ry="2"/>
                            <line x1="9" y1="9" x2="15" y2="15"/>
                            <line x1="15" y1="9" x2="9" y2="15"/>
                        </svg>
                    </div>
                @endif
            </div>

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
                            <h3 class="font-serif text-subheading tracking-[-0.012em] mb-2 text-charcoal">{{ $step['title'] }}</h3>
                            <p class="text-body text-charcoal">{{ $step['desc'] }}</p>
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
    <section class="bg-forest-ink text-pure-white py-12 relative z-10 py-20 reveal">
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

    {{-- FAQ --}}
    <section id="faq" class="section-bone relative z-10 py-20 reveal">
        <div class="container-main">
            <header class="text-center mb-16">
                <h2 class="font-serif text-heading tracking-[-0.012em] mb-4">Pertanyaan Umum</h2>
                <p class="text-body text-charcoal/80 max-w-[60ch] mx-auto">Jawaban berdasarkan spesifikasi sistem Plantech</p>
            </header>

            <div class="max-w-2xl mx-auto space-y-4">
                <div x-data="{ open: false }" class="reveal">
                    <button @click="open = !open"
                            class="w-full flex items-center justify-between py-4 px-6 text-left text-charcoal font-medium border border-moss rounded-[var(--radius-card)] hover:bg-bone/50 transition-colors focus:outline-none focus:ring-2 focus:ring-forest-ink">
                        <span>Bagaimana cara kerja ambang 40% dan 60%?</span>
                        <svg class="w-5 h-5 text-pewter transition-transform duration-300" :class="{'rotate-180': open}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polyline points="6 9 12 15 18 9"/>
                        </svg>
                    </button>
                    <div x-show="open" x-transition class="pt-4 px-6 pb-2 border-t border-moss text-body-sm text-charcoal/80 max-w-[60ch]">
                        Pompa menyala saat kelembaban tanah turun di bawah ambang bawah (40%) dan mati saat kelembaban mencapai ambang atas (60%) atau durasi maksimum pompa tercapai (30 detik).
                    </div>
                </div>

                <div x-data="{ open: false }" class="reveal">
                    <button @click="open = !open"
                            class="w-full flex items-center justify-between py-4 px-6 text-left text-charcoal font-medium border border-moss rounded-[var(--radius-card)] hover:bg-bone/50 transition-colors focus:outline-none focus:ring-2 focus:ring-forest-ink">
                        <span>Apa yang terjadi saat Wi-Fi putus?</span>
                        <svg class="w-5 h-5 text-pewter transition-transform duration-300" :class="{'rotate-180': open}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polyline points="6 9 12 15 18 9"/>
                        </svg>
                    </button>
                    <div x-show="open" x-transition class="pt-4 px-6 pb-2 border-t border-moss text-body-sm text-charcoal/80 max-w-[60ch]">
                        Logika penyiraman berjalan lokal di ESP32, jadi sistem tetap menyiram sesuai ambang saat Wi-Fi putus. Data baru tampil di dashboard saat koneksi pulih.
                    </div>
                </div>

                <div x-data="{ open: false }" class="reveal">
                    <button @click="open = !open"
                            class="w-full flex items-center justify-between py-4 px-6 text-left text-charcoal font-medium border border-moss rounded-[var(--radius-card)] hover:bg-bone/50 transition-colors focus:outline-none focus:ring-2 focus:ring-forest-ink">
                        <span>Berapa lama data masuk ke server?</span>
                        <svg class="w-5 h-5 text-pewter transition-transform duration-300" :class="{'rotate-180': open}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polyline points="6 9 12 15 18 9"/>
                        </svg>
                    </button>
                    <div x-show="open" x-transition class="pt-4 px-6 pb-2 border-t border-moss text-body-sm text-charcoal/80 max-w-[60ch]">
                        ESP32 mengirim telemetri ke server setiap 10 detik.
                    </div>
                </div>

                <div x-data="{ open: false }" class="reveal">
                    <button @click="open = !open"
                            class="w-full flex items-center justify-between py-4 px-6 text-left text-charcoal font-medium border border-moss rounded-[var(--radius-card)] hover:bg-bone/50 transition-colors focus:outline-none focus:ring-2 focus:ring-forest-ink">
                        <span>Apakah satu perangkat untuk satu tanaman?</span>
                        <svg class="w-5 h-5 text-pewter transition-transform duration-300" :class="{'rotate-180': open}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polyline points="6 9 12 15 18 9"/>
                        </svg>
                    </button>
                    <div x-show="open" x-transition class="pt-4 px-6 pb-2 border-t border-moss text-body-sm text-charcoal/80 max-w-[60ch]">
                        Ya, satu perangkat mengendalikan satu pot tanaman.
                    </div>
                </div>

                <div x-data="{ open: false }" class="reveal">
                    <button @click="open = !open"
                            class="w-full flex items-center justify-between py-4 px-6 text-left text-charcoal font-medium border border-moss rounded-[var(--radius-card)] hover:bg-bone/50 transition-colors focus:outline-none focus:ring-2 focus:ring-forest-ink">
                        <span>Berapa perkiraan biaya prototipe?</span>
                        <svg class="w-5 h-5 text-pewter transition-transform duration-300" :class="{'rotate-180': open}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polyline points="6 9 12 15 18 9"/>
                        </svg>
                    </button>
                    <div x-show="open" x-transition class="pt-4 px-6 pb-2 border-t border-moss text-body-sm text-charcoal/80 max-w-[60ch]">
                        Estimasi biaya prototipe ±Rp 450–500 ribu (perkiraan).
                    </div>
                </div>

                <div x-data="{ open: false }" class="reveal">
                    <button @click="open = !open"
                            class="w-full flex items-center justify-between py-4 px-6 text-left text-charcoal font-medium border border-moss rounded-[var(--radius-card)] hover:bg-bone/50 transition-colors focus:outline-none focus:ring-2 focus:ring-forest-ink">
                        <span>Apakah bisa menyiram secara manual?</span>
                        <svg class="w-5 h-5 text-pewter transition-transform duration-300" :class="{'rotate-180': open}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polyline points="6 9 12 15 18 9"/>
                        </svg>
                    </button>
                    <div x-show="open" x-transition class="pt-4 px-6 pb-2 border-t border-moss text-body-sm text-charcoal/80 max-w-[60ch]">
                        Ya, penyiraman manual dapat dilakukan melalui tombol "Siram Sekarang" di dashboard.
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Kata Pengguna --}}
    <section class="section-bone relative z-10 py-20 reveal">
        <div class="container-main">
            <header class="text-center mb-16">
                <h2 class="font-serif text-heading tracking-[-0.012em] mb-4">Kata Pengguna</h2>
                <p class="text-body text-charcoal/80 max-w-[60ch] mx-auto">Feedback dari komunitas Plantech</p>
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

    {{-- Tentang --}}
    <section id="tentang" class="section-bone relative z-10 py-20 reveal">
        <div class="container-main">
            <header class="text-center mb-16">
                <h2 class="font-serif text-heading tracking-[-0.012em] mb-4">Tentang Plantech</h2>
                <p class="text-body text-charcoal/80 max-w-[60ch] mx-auto">Misi kami: membuat perawatan tanaman jadi mudah, efisien, dan menyenangkan</p>
            </header>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
                <div>
                    <h3 class="font-serif text-heading tracking-[-0.012em] mb-4">Smart Garden untuk Semua Orang</h3>
                    <p class="text-body text-charcoal/80 mb-4">
                        Plantech lahir dari kebutuhan nyata: tanaman yang layu karena lupa disiram, atau justru busuk karena kelebihan air.
                        Kami menggabungkan sensor kelembaban tanah, mikrokontroler ESP32, dan dashboard web modern jadi satu sistem terintegrasi.
                    </p>
                    <p class="text-body text-charcoal/80 mb-4">
                        Logika penyiraman berjalan sepenuhnya di perangkat (edge computing), sehingga tetap berfungsi saat Wi-Fi putus.
                        Data telemetri dikirim ke server setiap 10 detik untuk visualisasi dan pengendalian jarak jauh.
                    </p>
                    <p class="text-body text-charcoal/80">
                        Estimasi biaya prototipe: ±Rp 450–500 ribu. Cocok untuk hobi, riset, maupun skala kecil komersial.
                    </p>
                </div>
                <div class="relative aspect-[16/10]">
                    {{-- Foto harus diganti dengan foto asli. Jika public/images/tentang.jpg tidak ada, tampilkan placeholder di bawah. --}}
                    @if (file_exists(public_path('images/tentang.jpg')))
                        <img src="{{ asset('images/tentang.jpg') }}" alt="Prototipe Plantech: sensor kelembaban, pompa, dan servo pada pot tanaman" loading="lazy" class="w-full h-full object-cover rounded-[var(--radius-card)]">
                    @else
                        <div class="w-full h-full bg-ash-gray rounded-[var(--radius-card)] border border-moss flex items-center justify-center">
                            <svg class="w-24 h-24 text-pewter" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                <rect x="3" y="3" width="18" height="18" rx="2" ry="2"/>
                                <circle cx="12" cy="12" r="4"/>
                                <path d="M12 8v8M8 12h8"/>
                            </svg>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="section-forest text-center relative z-10 py-20 reveal">
        <div class="container-main">
            <h2 class="font-serif text-heading-lg tracking-[-0.012em] mb-4">Mulai merawat tanaman dengan cerdas</h2>
            <p class="text-body text-pure-white/70 max-w-xl mx-auto mb-8">Gabungkan ribuan pemilik tanaman yang sudah beralih ke penyiraman otomatis Plantech.</p>
            @guest
                <x-button variant="primary" size="lg" href="{{ route('login') }}">
                    Masuk ke Dashboard
                </x-button>
            @else
                @if (Auth::user()->isAdmin())
                    <x-button variant="primary" size="lg" href="{{ route('admin.kelola') }}">
                        Ke Dashboard
                    </x-button>
                @else
                    <x-button variant="primary" size="lg" href="{{ route('dashboard') }}">
                        Ke Dashboard
                    </x-button>
                @endif
            @endguest
        </div>
    </section>

    <script>
    document.addEventListener('DOMContentLoaded', function () {
        var observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                }
            });
        }, { threshold: 0.1 });

        document.querySelectorAll('.reveal').forEach(function (el) {
            observer.observe(el);
        });
    });
    </script>
@endsection
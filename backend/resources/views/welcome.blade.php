@extends('layouts.app')

@section('title', 'Plantech — Smart Garden')
@section('metaDescription', 'Sistem penyiraman tanaman otomatis berbasis kelembaban tanah dengan ESP32, sensor kapasitif, dan dashboard web. Tanaman sehat, tanpa lupa menyiram.')
@section('ogTitle', 'Plantech — Smart Garden')
@section('ogDescription', 'Penyiraman otomatis, tanaman sehat, air hemat. Sistem berbasis ESP32 dengan dashboard web real-time.')
@section('ogImage', asset('images/hero.jpg'))

@section('content')

    {{-- Hero --}}
    <main id="atas">
    <section class="hero">
    <div class="wrap hero-grid">
      <div>
        <span class="badge"><i></i>Retro Pixel Edition</span>
        <h1 class="hero-title">Tanaman <span class="hl">sehat</span>,<br>tanpa lupa<br><span class="hl2">menyiram.</span></h1>
        <p class="hero-sub">Plantech membaca kelembaban tanah setiap 5 detik dan menyiram otomatis hanya saat tanaman benar-benar butuh air. Kamu tinggal pantau dari dashboard — di rumah, di kantor, atau saat bepergian.</p>
        <div class="hero-cta">
          @guest
            <a class="btn primary" href="{{ route('login') }}">▶ Ke Dashboard</a>
          @else
            <a class="btn primary" href="{{ Auth::user()->isAdmin() ? route('admin.kelola') : route('dashboard') }}">▶ Ke Dashboard</a>
          @endguest
          <a class="btn mint" href="#cara-kerja">Lihat Cara Kerja</a>
        </div>
        <div class="hero-points" style="margin-top:26px">
          <span>Sensor <b>5 dtk</b></span>
          <span>Ambang <b>40% / 60%</b></span>
          <span>Servo <b>360°</b></span>
          <span>Hemat air <b>hingga 50%</b></span>
        </div>
        <a class="scroll-hint" href="#fitur"><span class="arr">↓</span> Scroll to Explore</a>
      </div>

      <div class="console hero-console" aria-label="Konsol Plantech dengan animasi kebun pixel minimalis">
        <div class="vents left" aria-hidden="true"><i></i><i></i><i></i><i></i></div>
        <div class="vents right" aria-hidden="true"><i></i><i></i><i></i><i></i></div>
        <p class="microtext">Plantech Smart Garden</p>
        <div class="bezel">
          <div class="bezel-bar">
            <span class="pwr"><i></i>PWR</span>
            <span>Kebun Pixel · Live</span>
            <span class="clock" id="clock">--:--:--</span>
          </div>
          <div class="garden" id="heroScreen" role="button" tabindex="0" aria-label="Animasi kebun pixel minimalis Plantech.">
            <canvas id="gardenCanvas" width="960" height="600" aria-hidden="true"></canvas>
            <span class="garden-chip left"><i></i>Live</span>
          </div>
          <div class="readout">
            <div class="moist-row">
              <div>
                <div class="moist-label">Kelembaban Tanah</div>
                <div class="moist-num"><span id="moistNum">38</span><small>%</small></div>
              </div>
              <div class="status-pill" id="statusPill">Menyiram…<br><small>menuju 60%</small></div>
            </div>
            <div class="led-bar" id="ledBar" aria-hidden="true"></div>
            <div class="led-scale"><span>0%</span><span class="th">▼ 40% POMPA ON</span><span class="th">60% OFF ▼</span><span>100%</span></div>
          </div>
        </div>
        <div class="console-controls">
          <button class="chip-btn" type="button" data-preset="dry">KERING<br>25%</button>
          <button class="chip-btn" type="button" data-preset="ideal">IDEAL<br>55%</button>
          <button class="chip-btn" type="button" data-preset="wet">BASAH<br>85%</button>
        </div>
        <div class="console-foot">
          <span class="pump-dot" id="pumpDot"><i></i><span id="pumpText">Pompa menyala</span></span>
          <span>Ketuk kebun = sapa tanaman</span>
        </div>
      </div>
    </div>
  </section>
  </main>
    {{-- Placeholder: Game (kosong, potongan berikutnya) --}}
    <section id="game" class="section-bone relative z-10 py-20 reveal">
        <div class="container-main">
            <div class="text-center py-16">
                <h2 class="font-serif text-heading tracking-[-0.012em] mb-4">Game</h2>
                <p class="text-body text-charcoal/80">Konten masih dalam pengembangan.</p>
            </div>
        </div>
    </section>

    {{-- Fitur: Mengapa Plantech + Masalah yang Kami Selesaikan --}}
    <section id="fitur" class="section-bone relative z-10 py-20 reveal">
        <div class="container-main">
            {{-- Mengapa Plantech --}}
            <header class="text-center mb-16">
                <h2 class="font-serif text-heading tracking-[-0.012em] mb-4">Mengapa Plantech</h2>
                <p class="text-body text-center text-charcoal/80 max-w-2xl mx-auto">Empat alasan mengapa pecinta tanaman memilih sistem kami</p>
            </header>

            <div class="grid grid-cols-1 items-stretch gap-6 md:grid-cols-2 lg:grid-cols-4 lg:gap-8">
                @foreach([
                    ['gambar' => 'plantech-ikon-01-penyiraman.png', 'alt' => 'Ilustrasi tetesan air dan tanaman', 'title' => 'Penyiraman Sesuai Kebutuhan', 'desc' => 'Sensor kelembaban kapasitif membaca tanah tiap 5 detik, pompa hanya menyala saat benar-benar diperlukan.'],
                    ['gambar' => 'plantech-ikon-02-pemantauan.png', 'alt' => 'Ilustrasi pemantauan kelembapan melalui smartphone', 'title' => 'Hemat Air & Waktu', 'desc' => 'Ambang bawah/atas (default 40%/60%) mencegah penyiraman berlebihan. Anda hemat air hingga 50%.'],
                    ['gambar' => 'plantech-ikon-03-pompa-otomatis.png', 'alt' => 'Ilustrasi sistem pompa otomatis', 'title' => 'Pantau dari HP Kapan Saja', 'desc' => 'Dashboard real-time dengan grafik kelembaban, status pompa, dan kontrol manual dari mana saja.'],
                    ['gambar' => 'plantech-ikon-04-kondisi-tanaman.png', 'alt' => 'Ilustrasi tanaman dan indikator kondisi', 'title' => 'Sebaran Air Merata', 'desc' => 'Kepala penyiram servo 360° berputar saat pompa menyala, menjamin seluruh area pot tersiram rata.'],
                ] as $index => $benefit)
                    <x-card variant="{{ ['sky','peach','sage','bone'][$index] }}" class="card flex h-full flex-col items-center px-6 py-8 text-center sm:px-8">
                        <div class="mb-5 flex h-[120px] items-center justify-center">
                            <img src="{{ asset('images/icons/' . $benefit['gambar']) }}" alt="{{ $benefit['alt'] }}" width="120" height="120" loading="lazy" class="mx-auto h-auto max-h-full w-auto max-w-[120px] object-contain">
                        </div>
                        <h3 class="font-serif text-subheading leading-[1.15] tracking-[-0.012em] mb-3 flex min-h-[3.5rem] w-full items-start justify-center text-charcoal">{{ $benefit['title'] }}</h3>
                        <p class="text-body-sm leading-relaxed text-center text-charcoal">{{ $benefit['desc'] }}</p>
                    </x-card>
                @endforeach
            </div>

            {{-- Masalah yang Kami Selesaikan --}}
            <header class="text-center mb-16 mt-20">
                <h2 class="font-serif text-heading tracking-[-0.012em] mb-4">Masalah yang Kami Selesaikan</h2>
                <p class="text-body text-center text-charcoal/80 max-w-2xl mx-auto">Tiga tantangan umum dalam perawatan tanaman yang Plantech atasi</p>
            </header>

            <div class="grid grid-cols-1 items-stretch gap-6 md:grid-cols-3 lg:gap-8">
                @foreach([
                    ['color' => 'sky', 'title' => 'Penyiraman Terlewat Saat Bepergian', 'desc' => 'Tanaman layu karena tidak ada yang menyiram saat Anda liburan atau sibuk di luar kota.'],
                    ['color' => 'peach', 'title' => 'Air Berlebihan Membuat Akar Busuk', 'desc' => 'Menyiram terlalu sering tanpa mengukur kelembaban tanah menyebabkan akar busuk dan tanaman mati.'],
                    ['color' => 'sage', 'title' => 'Tidak Bisa Memantau dari Jauh', 'desc' => 'Tidak ada visibilitas kondisi tanah secara real-time, hanya bisa menebak-nebak kapan harus menyiram.'],
                ] as $problem)
                    <x-card variant="{{ $problem['color'] }}" class="card h-full">
                        <h3 class="font-serif text-subheading tracking-[-0.012em] mb-3 text-left text-charcoal">{{ $problem['title'] }}</h3>
                        <p class="text-body leading-relaxed text-left text-charcoal">{{ $problem['desc'] }}</p>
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
                <p class="text-body text-center text-pure-white/70 max-w-2xl mx-auto">Empat komponen inti dalam setiap unit Plantech</p>
            </header>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach([
                    ['gambar' => 'esp32.svg', 'alt' => 'Papan mikrokontroler ESP32', 'title' => 'ESP32', 'desc' => 'Membaca sensor, menjalankan logika penyiraman, dan mengirim data ke dashboard lewat Wi-Fi.'],
                    ['gambar' => 'sensor.svg', 'alt' => 'Sensor kelembaban kapasitif', 'title' => 'Sensor Kelembaban Kapasitif', 'desc' => 'Mengukur kelembaban tanah setiap 5 detik.'],
                    ['gambar' => 'pompa.svg', 'alt' => 'Pompa air', 'title' => 'Pompa Air', 'desc' => 'Menyala saat kelembaban di bawah 40% dan berhenti saat mencapai 60% atau setelah 30 detik (pengaturan bawaan).'],
                    ['gambar' => 'servo.svg', 'alt' => 'Motor servo 360 derajat', 'title' => 'Servo 360°', 'desc' => 'Berputar saat pompa menyala.'],
                ] as $komponen)
                    <x-card variant="default" class="text-center border border-moss">
                        <img src="{{ asset('images/komponen/' . $komponen['gambar']) }}" alt="{{ $komponen['alt'] }}" width="145" height="200" loading="lazy" class="w-full max-w-[145px] mx-auto h-auto mb-4">
                        <h3 class="font-serif text-subheading tracking-[-0.012em] mb-2 text-center text-forest-ink">{{ $komponen['title'] }}</h3>
                        <p class="text-body-sm text-center text-charcoal max-w-[60ch] mx-auto">{{ $komponen['desc'] }}</p>
                    </x-card>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Cara Kerja (retro pixel, animasi 3D + kartu langkah diklik dipertahankan) --}}
    <section id="cara-kerja" class="section-bone relative z-10 py-20 reveal">
        <div class="container-main">
            <header class="text-center mb-12">
                <h2 class="font-serif text-heading tracking-[-0.012em] mb-4">Cara Kerja</h2>
                <p class="text-body text-center text-charcoal/80 max-w-2xl mx-auto">Alur kerja sistem Plantech dalam 4 langkah</p>
            </header>

            {{-- Ilustrasi 3D interaktif alur kerja (three.js dimuat malas dari cara-kerja-3d.js) --}}
            <div id="cara-kerja-3d" class="bg-pure-white mb-12 overflow-hidden rounded-[20px] border border-moss">
                <div data-cara-kerja-canvas-wrap class="relative h-[340px] w-full md:h-[500px]">
                    <canvas data-cara-kerja-canvas class="hidden h-full w-full touch-none" role="img"
                        aria-label="Ilustrasi 3D alur kerja Plantech: sensor membaca kelembaban tanah, ESP32 memutuskan untuk menyiram, pompa dan kepala penyiram berservo menyiram tanaman, lalu data tampil di dashboard. Seret untuk memutar tampilan, dan gunakan empat kartu langkah di bawah untuk memilih langkah."></canvas>

                    {{-- Blok statis: tampil sebelum WebGL siap dan bila WebGL tidak tersedia --}}
                    <div data-cara-kerja-fallback class="flex h-full flex-col items-center justify-center gap-6 px-6 py-8">
                        <svg class="h-16 w-16 text-forest-ink" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true" focusable="false">
                            <path d="M12 21v-8" />
                            <path d="M12 13c0-3 2.5-5 6-5 0 3.5-2 6-6 5Z" />
                            <path d="M12 11c0-2.8-2.2-4.6-5.5-4.7C6.6 9.4 8.6 11.6 12 11Z" />
                            <path d="M4 21h16" />
                        </svg>
                        <ol class="grid max-w-3xl grid-cols-1 gap-x-8 gap-y-2 text-left sm:grid-cols-2">
                            <li class="text-body-sm text-charcoal"><strong>Langkah 1 — Sensor membaca tanah.</strong> Sensor kapasitif membaca kadar air tanah.</li>
                            <li class="text-body-sm text-charcoal"><strong>Langkah 2 — ESP32 memutuskan.</strong> ESP32 membandingkan nilai dengan ambang bawah dan atas.</li>
                            <li class="text-body-sm text-charcoal"><strong>Langkah 3 — Pompa + servo menyiram.</strong> Pompa menyala dan kepala berservo berputar.</li>
                            <li class="text-body-sm text-charcoal"><strong>Langkah 4 — Data tampil di dashboard.</strong> Telemetri tampil sebagai grafik kelembaban.</li>
                        </ol>
                    </div>
                </div>

                <div class="flex flex-col gap-4 border-t border-moss px-6 py-5 sm:flex-row sm:items-center sm:justify-between">
                    <p data-cara-kerja-caption aria-live="polite" class="text-body-sm text-charcoal">Langkah 1 — Sensor Membaca Tanah. Sensor kelembaban kapasitif membaca kadar air tanah, lalu nilainya diteruskan ke ESP32.</p>
                    <x-button variant="primary" size="sm" class="hidden shrink-0" data-cara-kerja-toggle aria-pressed="false" hidden>Jeda animasi</x-button>
                </div>
                <p class="px-6 pb-5 text-caption text-pewter">Ilustrasi alur kerja, bukan skala sebenarnya</p>
            </div>

            <div class="grid grid-cols-1 items-stretch gap-6 md:grid-cols-2 lg:grid-cols-4">
                @foreach([
                    ['step' => '01', 'title' => 'Sensor Membaca Tanah', 'desc' => 'Sensor kelembaban capacitive mengukur kadar air di tanah setiap 5 detik. Data ADC dikonversi ke persentase (0–100%).'],
                    ['step' => '02', 'title' => 'ESP32 Memutuskan', 'desc' => 'Logika lokal di ESP32: jika kelembaban < ambang bawah (40%) → pompa ON. Jika ≥ ambang atas (60%) atau durasi > 30 detik → pompa OFF.'],
                    ['step' => '03', 'title' => 'Pompa + Servo Menyiram', 'desc' => 'Pompa air menyala via relay, servo 360° memutar kepala penyiram agar air tersebar merata ke seluruh area pot.'],
                    ['step' => '04', 'title' => 'Data Tampil di Dashboard', 'desc' => 'ESP32 mengirim telemetri ke server setiap 10 detik. Dashboard menampilkan grafik kelembaban, status perangkat, dan riwayat penyiraman.'],
                ] as $index => $step)
                    <button type="button" data-cara-kerja-step="{{ $index }}" @if ($index === 0) aria-current="step" @endif
                        class="card h-full w-full cursor-pointer border text-left min-h-[48px] {{ $index === 0 ? 'border-forest-ink' : 'border-moss' }}">
                        <span class="mb-4 flex h-12 w-12 items-center justify-center rounded-full bg-forest-ink font-serif text-heading-sm font-medium text-pure-white">{{ $step['step'] }}</span>
                        <h3 class="font-serif text-subheading tracking-[-0.012em] mb-4 text-charcoal">{{ $step['title'] }}</h3>
                        <p class="text-body-sm text-charcoal">{{ $step['desc'] }}</p>
                    </button>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Strip Statistik --}}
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
                <p class="text-body text-center text-charcoal/80 mx-auto max-w-2xl">Jawaban berdasarkan spesifikasi sistem Plantech</p>
            </header>

            <div class="max-w-2xl mx-auto space-y-4">
                <div x-data="{ open: false }" class="reveal">
                    <button @click="open = !open"
                            class="w-full flex items-center justify-between py-4 px-6 text-left text-charcoal font-medium border border-moss rounded-[var(--radius-card)] hover:bg-bone/50 transition-colors focus:outline-none focus:ring-2 focus:ring-forest-ink min-h-[48px]">
                        <span>Bagaimana cara kerja ambang 40% dan 60%?</span>
                        <svg class="w-5 h-5 text-pewter transition-transform duration-300" :class="{'rotate-180': open}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true" focusable="false">
                            <polyline points="6 9 12 15 18 9"/>
                        </svg>
                    </button>
                    <div x-show="open" x-transition class="pt-4 px-6 pb-5 border-t border-moss text-body-sm leading-relaxed text-charcoal/80 max-w-[60ch]">
                        Pompa menyala saat kelembaban tanah turun di bawah ambang bawah (40%) dan mati saat kelembaban mencapai ambang atas (60%) atau durasi maksimum pompa tercapai (30 detik).
                    </div>
                </div>

                <div x-data="{ open: false }" class="reveal">
                    <button @click="open = !open"
                            class="w-full flex items-center justify-between py-4 px-6 text-left text-charcoal font-medium border border-moss rounded-[var(--radius-card)] hover:bg-bone/50 transition-colors focus:outline-none focus:ring-2 focus:ring-forest-ink min-h-[48px]">
                        <span>Apa yang terjadi saat Wi-Fi putus?</span>
                        <svg class="w-5 h-5 text-pewter transition-transform duration-300" :class="{'rotate-180': open}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true" focusable="false">
                            <polyline points="6 9 12 15 18 9"/>
                        </svg>
                    </button>
                    <div x-show="open" x-transition class="pt-4 px-6 pb-5 border-t border-moss text-body-sm leading-relaxed text-charcoal/80 max-w-[60ch]">
                        Logika penyiraman berjalan lokal di ESP32, jadi sistem tetap menyiram sesuai ambang saat Wi-Fi putus. Data baru tampil di dashboard saat koneksi pulih.
                    </div>
                </div>

                <div x-data="{ open: false }" class="reveal">
                    <button @click="open = !open"
                            class="w-full flex items-center justify-between py-4 px-6 text-left text-charcoal font-medium border border-moss rounded-[var(--radius-card)] hover:bg-bone/50 transition-colors focus:outline-none focus:ring-2 focus:ring-forest-ink min-h-[48px]">
                        <span>Berapa lama data masuk ke server?</span>
                        <svg class="w-5 h-5 text-pewter transition-transform duration-300" :class="{'rotate-180': open}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true" focusable="false">
                            <polyline points="6 9 12 15 18 9"/>
                        </svg>
                    </button>
                    <div x-show="open" x-transition class="pt-4 px-6 pb-5 border-t border-moss text-body-sm leading-relaxed text-charcoal/80 max-w-[60ch]">
                        ESP32 mengirim telemetri ke server setiap 10 detik.
                    </div>
                </div>

                <div x-data="{ open: false }" class="reveal">
                    <button @click="open = !open"
                            class="w-full flex items-center justify-between py-4 px-6 text-left text-charcoal font-medium border border-moss rounded-[var(--radius-card)] hover:bg-bone/50 transition-colors focus:outline-none focus:ring-2 focus:ring-forest-ink min-h-[48px]">
                        <span>Apakah satu perangkat untuk satu tanaman?</span>
                        <svg class="w-5 h-5 text-pewter transition-transform duration-300" :class="{'rotate-180': open}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true" focusable="false">
                            <polyline points="6 9 12 15 18 9"/>
                        </svg>
                    </button>
                    <div x-show="open" x-transition class="pt-4 px-6 pb-5 border-t border-moss text-body-sm leading-relaxed text-charcoal/80 max-w-[60ch]">
                        Ya, satu perangkat mengendalikan satu pot tanaman.
                    </div>
                </div>

                <div x-data="{ open: false }" class="reveal">
                    <button @click="open = !open"
                            class="w-full flex items-center justify-between py-4 px-6 text-left text-charcoal font-medium border border-moss rounded-[var(--radius-card)] hover:bg-bone/50 transition-colors focus:outline-none focus:ring-2 focus:ring-forest-ink min-h-[48px]">
                        <span>Apakah bisa menyiram secara manual?</span>
                        <svg class="w-5 h-5 text-pewter transition-transform duration-300" :class="{'rotate-180': open}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true" focusable="false">
                            <polyline points="6 9 12 15 18 9"/>
                        </svg>
                    </button>
                    <div x-show="open" x-transition class="pt-4 px-6 pb-5 border-t border-moss text-body-sm leading-relaxed text-charcoal/80 max-w-[60ch]">
                        Ya, penyiraman manual dapat dilakukan melalui tombol "Siram Sekarang" di dashboard.
                    </div>
                </div>

                <div x-data="{ open: false }" class="reveal">
                    <button @click="open = !open"
                            class="w-full flex items-center justify-between py-4 px-6 text-left text-charcoal font-medium border border-moss rounded-[var(--radius-card)] hover:bg-bone/50 transition-colors focus:outline-none focus:ring-2 focus:ring-forest-ink min-h-[48px]">
                        <span>Berapa perkiraan biaya prototipe?</span>
                        <svg class="w-5 h-5 text-pewter transition-transform duration-300" :class="{'rotate-180': open}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true" focusable="false">
                            <polyline points="6 9 12 15 18 9"/>
                        </svg>
                    </button>
                    <div x-show="open" x-transition class="pt-4 px-6 pb-5 border-t border-moss text-body-sm leading-relaxed text-charcoal/80 max-w-[60ch]">
                        Estimasi biaya prototipe ±Rp 450–500 ribu (perkiraan).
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
                <p class="text-body text-center text-charcoal/80 max-w-2xl mx-auto">Misi kami: membuat perawatan tanaman jadi mudah, efisien, dan menyenangkan</p>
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
                    @if (file_exists(public_path('images/tentang.jpg')))
                        <img src="{{ asset('images/tentang.jpg') }}" alt="Prototipe Plantech: sensor kelembaban, pompa, dan servo pada pot tanaman" width="6720" height="4480" loading="lazy" class="w-full h-full object-cover rounded-[var(--radius-card)]">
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
                <a href="{{ route('login') }}" class="btn btn-primary btn-lg">Masuk ke Dashboard</a>
            @else
                @if (Auth::user()->isAdmin())
                    <a href="{{ route('admin.kelola') }}" class="btn btn-primary btn-lg">Ke Dashboard</a>
                @else
                    <a href="{{ route('dashboard') }}" class="btn btn-primary btn-lg">Ke Dashboard</a>
                @endif
            @endguest
        </div>
    </section>

    @vite(['resources/css/landing-retro.css', 'resources/js/landing-retro.js'])
    @vite('resources/js/cara-kerja-3d.js')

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

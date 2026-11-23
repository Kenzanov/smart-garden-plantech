# PLANTECH — SPESIFIKASI PROYEK (untuk Kilo CLI)

## ROLE
Kamu adalah senior full-stack developer. Bangun aplikasi web "Plantech", yaitu platform Smart Garden berupa sistem penyiraman tanaman otomatis berbasis kelembaban tanah (IoT, ESP32) dengan dashboard web. Kerjakan dalam FASE berurutan di bawah. Selesaikan dan pastikan jalan satu fase sebelum lanjut ke fase berikutnya. Semua teks antarmuka berbahasa Indonesia.

## TECH STACK
- Backend: Laravel 11 (PHP 8.2+), pola MVC, session cookie auth, RBAC dua peran (admin, user)
- Database: MySQL (migration + seeder lengkap)
- Frontend: Blade + Tailwind CSS v4 + Alpine.js, grafik pakai Chart.js
- Tanpa framework frontend berat. Semua halaman responsif (minimal lebar 360px), kompatibel Chrome dan Firefox terbaru.

## KONSEP PRODUK
Sensor kelembaban tanah capacitive terbaca oleh ESP32. Pompa menyala via relay saat kelembaban < ambang bawah (default 40%) dan mati saat >= ambang atas (default 60%) atau durasi maksimum tercapai (default 30 detik). Servo 360° memutar kepala penyiram selama pompa menyala agar air merata. ESP32 mengirim data ke server via HTTP POST setiap 10 detik dan menerima pengaturan serta perintah manual pada respons yang sama (pola polling). Logika penyiraman berjalan lokal di ESP32, jadi tetap bekerja saat Wi-Fi putus.
Aktor: Pemilik Tanaman (user), Admin Sistem, Perangkat IoT (ESP32).
Satu perangkat mengendalikan satu pot/tanaman. Estimasi biaya prototipe ±Rp 450–500 ribu (perkiraan).

## DESAIN VISUAL (referensi: arva.com + style "Arva design system" dari Refero)
Gaya: "pastoral editorial magazine spread on a cream field". Terasa seperti majalah cetak, bukan SaaS dashboard biasa. Terapkan token berikut persis.

Warna (CSS variables / Tailwind @theme):
- --color-forest-ink: #07503f (header, section banner, footer, tombol utama)
- --color-vivid-lime: #e8fe85 (HANYA marquee strip atas + aksen promosi kecil)
- --color-bone: #f1efdf (kanvas halaman, JANGAN pakai #fff sebagai background halaman)
- --color-pure-white: #ffffff (surface kartu, input, teks tombol)
- --color-ash-gray: #efefef
- --color-charcoal: #212529 (teks utama)
- --color-graphite: #353535 (border tombol/teks sekunder)
- --color-pewter: #6d6d6d (teks bantu)
- --color-sky-card: #b2cee7, --color-peach-card: #fceace, --color-sage-card: #e6ecd5, --color-moss: #c3cda7 (border input, divider)

Tipografi:
- Headline serif: Reckless berbayar, jadi pakai pengganti Google Fonts "Cormorant Garamond" (weight 300/500/600), letter-spacing -0.012em, hanya untuk judul dan pull-quote (>= 24px), tidak untuk body.
- Body/UI: "Inter" (weight 300–600). Teks kecil (12–15px) tracking +0.025em, display besar tracking -0.037em.
- Skala: caption 12, body-sm 14, body 16, subheading 24, heading-sm 37, heading 45, heading-lg 57, display 80 (hero).
- Paragraf rata kiri, maks 60ch. Hanya judul dan hero yang boleh rata tengah.

Bentuk dan layout:
- Semua tombol berbentuk pill (radius 100px), padding 10px 24px. Primary: bg forest-ink + teks putih. Secondary: transparan + border 1px graphite. Nav pill: radius 110px.
- Kartu radius 20px (hero-card 30px), padding 30px. Input radius 33px, fill putih, border 1px moss, focus ring forest-ink.
- TANPA box-shadow. Kedalaman hanya dari perbedaan warna surface.
- Max-width konten 1200px, jarak antar section ±50px, section full-bleed bergantian: bone → forest → bone → kartu pastel.
- Kartu pastel dirotasi berurutan (sky → peach → sage → bone), satu warna per kartu.
- Ikon minimalis line-style. Jangan tambah warna jenuh baru selain forest dan lime. Status di dashboard memakai forest, pastel, dan satu warna merah/biru fungsional hanya untuk tombol "Matikan Pompa"/"Siram Sekarang" (sesuai rasional usability SDD) dan pesan error.

## FASE 1 — SETUP & DATABASE
1. Inisialisasi Laravel (atau gunakan backend Laravel yang sudah ada jika diinstruksikan), konfigurasi Tailwind v4 dengan token desain di atas, font Inter + Cormorant Garamond, layout dasar Blade (komponen: header, footer, marquee, button, card, input).
2. Migration + model + relasi 7 tabel berikut (3NF):
- users: id_user (PK), nama VARCHAR(100), email VARCHAR(255) unique, password_hash VARCHAR(255) (bcrypt), role ENUM('admin','user') default 'user', created_at
- devices: id_device, id_user (FK), nama_perangkat VARCHAR(100), lokasi VARCHAR(150) null, api_key_hash VARCHAR(255), status_online BOOLEAN default false, last_seen DATETIME null
- device_settings: id_setting, id_device (FK, unique, 1:1), ambang_bawah TINYINT default 40, ambang_atas TINYINT default 60 (harus > ambang_bawah, 0–100), durasi_maks_pompa SMALLINT default 30, jeda_resap SMALLINT default 60, mode ENUM('auto','manual') default 'auto'
- sensor_readings: id_reading, id_device (FK), kelembaban_persen DECIMAL(5,2) 0–100, nilai_adc SMALLINT (0–4095), status_pompa BOOLEAN, status_servo BOOLEAN, waktu DATETIME; index (id_device, waktu)
- watering_logs: id_log, id_device (FK), mulai, selesai null, durasi_detik null, pemicu ENUM('auto','manual'), kelembaban_awal, kelembaban_akhir null
- device_commands: id_command, id_device (FK), id_user (FK), aksi ENUM('pump_on','pump_off'), status ENUM('pending','sent','executed','rejected','expired') default 'pending', dibuat_pada
- activity_logs: id_log, id_user (FK null), aksi VARCHAR(50) (LOGIN, LOGIN_GAGAL, UBAH_AMBANG, PERINTAH_MANUAL, KELOLA_DATA), detail TEXT null (nilai lama → baru), ip_address VARCHAR(45), waktu
3. Seeder: 1 admin, 2 user, 2 perangkat (API key plaintext ditampilkan di console saat seeding), pengaturan default, dan ±200 data sensor_readings + beberapa watering_logs dummy supaya grafik langsung terisi.

## FASE 2 — HALAMAN PUBLIK (LANDING PAGE "PLANTECH")
Struktur mengikuti pola arva.com, kontennya disesuaikan untuk Smart Garden:
1. Marquee strip lime (#e8fe85) paling atas, teks berulang berjalan: "Plantech Smart Garden — Penyiraman otomatis, tanaman sehat, air hemat" dipisah ikon centang outline.
2. Header forest-ink: logo lockup "plantech" (wordmark putih huruf kecil + ikon daun SVG), nav kiri (Fitur, Cara Kerja, Dashboard, Tentang), kanan pill putih "Masuk".
3. Hero full-viewport dengan foto lanskap tanaman/kebun hijau (tanpa overlay), headline serif putih 57–80px weight 300 di tengah: "Tanaman sehat, tanpa lupa menyiram." Dua tombol pill: "Mulai Pantau" (filled forest) dan "Lihat Cara Kerja" (outline putih), plus cue "Scroll to Explore ↓". Pakai foto placeholder lokal di /public/images (beri komentar bahwa harus diganti foto asli; jangan hotlink).
4. Section "Mengapa Plantech" (banner forest, headline serif putih): grid 2×2 benefit dengan ikon di wadah lingkaran: (a) penyiraman sesuai kebutuhan tanah, (b) hemat air dan waktu, (c) pantau dari HP kapan saja, (d) sebaran air merata berkat kepala penyiram berputar.
5. Section "Masalah yang kami selesaikan" (bone): tiga kartu pastel (sky, peach, sage) berisi: penyiraman terlewat saat bepergian, air berlebihan membuat akar busuk, tidak bisa memantau dari jauh. Tulis teks sesuai SRS, JANGAN mengarang statistik.
6. Section "Cara Kerja" (bone): 4 langkah bernomor ala editorial (Sensor membaca tanah → ESP32 memutuskan → Pompa + servo menyiram → Data tampil di dashboard).
7. Strip statistik spesifikasi (bukan klaim fiktif): "Baca sensor tiap 5 dtk", "Data masuk tiap 10 dtk", "Ambang default 40% / 60%", "Proteksi maks 30 dtk".
8. Section "Kata Pengguna": 3 kartu pastel dengan teks placeholder jelas ("Menunggu hasil wawancara pengguna"). JANGAN buat testimoni palsu.
9. CTA besar "Mulai merawat tanaman dengan cerdas" + tombol pill "Masuk ke Dashboard".
10. Footer forest-ink multi-kolom (tautan, kontak placeholder, logo, copyright Plantech 2026).

## FASE 3 — AUTENTIKASI (UC-01, FR-001, FR-012)
- UI-01 Login: hanya 2 isian (email, kata sandi) dan 1 tombol "Masuk". Pesan error dekat tombol: "Email atau kata sandi salah". Isian kosong menampilkan peringatan.
- Bcrypt, session cookie, CSRF, regenerate session saat login, redirect sesuai peran.
- Setiap login berhasil/gagal dicatat ke activity_logs. Logout tersedia.

## FASE 4 — DASHBOARD PEMILIK TANAMAN
Layout dashboard tetap memakai token Arva (kanvas bone, kartu putih/pastel radius 20px, tanpa shadow), dengan sidebar/top-nav forest-ink: Dashboard, Riwayat, Pengaturan, dan Kelola (khusus admin).
- UI-02 Dashboard (FR-006, FR-009, FR-010): kartu kelembaban (angka besar serif + gauge/progress), status pompa, status servo, badge online/offline (offline bila tidak ada data > 5 menit, tampilkan "Perangkat offline" + waktu data terakhir), waktu pembaruan terakhir, indikator proteksi/"sensor error". Polling otomatis tiap 5–10 detik tanpa reload. Tombol "Siram Sekarang" (biru) dan "Matikan Pompa" (merah), berbeda warna agar tidak salah tekan. Setelah ditekan, tampilkan status perintah (pending → executed/rejected/expired) secara live. Perintah kedaluwarsa (expired) setelah 60 detik bila perangkat offline.
- UI-03 Riwayat & Grafik (FR-007): urutan filter (pilih perangkat + rentang tanggal + tombol "Terapkan") → grafik garis kelembaban Chart.js dengan garis ambang bawah/atas → tabel watering_logs. Tampilkan "Tidak ada data" bila kosong dan pesan error bila rentang tidak valid.
- UI-04 Pengaturan (FR-008): form ambang bawah, ambang atas, durasi maksimum pompa, jeda resap, mode (auto/manual). Label dengan satuan, nilai bawaan terlihat, panel petunjuk di samping, validasi sisi klien + server (0 ≤ bawah < atas ≤ 100). Simpan ke device_settings dan catat ke activity_logs (nilai lama → baru).
- Pengguna baru harus bisa melihat status dan mengubah ambang dalam ≤ 3 klik.
- User hanya boleh mengakses perangkat miliknya sendiri (403 jika bukan miliknya).

## FASE 5 — PANEL ADMIN (UC-07, FR-011, FR-012)
UI-05 "Kelola" dengan 3 tab: Pengguna, Perangkat, Log Aktivitas.
- CRUD pengguna (nama, email unik, password, role) dan CRUD perangkat (nama, lokasi, pemilik). Saat perangkat dibuat, generate API key acak, tampilkan SEKALI saja, simpan hanya hash-nya.
- Tombol hapus berwarna merah dengan konfirmasi. Aksi ubah/hapus ada di tiap baris.
- Log Aktivitas read-only, difilter by tanggal, tidak bisa diubah/dihapus dari UI.
- Non-admin yang mengakses menu ini menerima 403.

## FASE 6 — REST API
Semua JSON. Endpoint dashboard memakai session; endpoint perangkat memakai header X-Device-Key.
- POST /api/auth/login → 200 / 401 / 422; POST /api/auth/logout → 204
- POST /api/device/telemetry (X-Device-Key) body {kelembaban_persen, nilai_adc, status_pompa, status_servo, status_sensor} → 201 + {ambang_bawah, ambang_atas, durasi_maks_pompa, jeda_resap, perintah}; 401 key salah; 422 payload tidak valid; 429 rate limit. Server menyimpan pembacaan, memperbarui last_seen/status_online, membuat/menutup watering_logs saat status pompa berubah, menandai perintah PENDING menjadi SENT, dan mengembalikannya di respons.
- GET /api/devices/{id}/latest → 200 {kelembaban, status_pompa, status_servo, status_online, waktu}; 403; 404
- GET /api/devices/{id}/readings?from=&to= dan GET /api/devices/{id}/watering-logs?from=&to= → 200; 403; 422
- PUT /api/devices/{id}/settings → 200; 403; 422
- POST /api/devices/{id}/commands {aksi: pump_on|pump_off} → 202 {id_command, status:"pending"}; GET /api/devices/{id}/commands/{id_command} → 200 {status}
- GET/POST/PUT/DELETE /api/admin/users, /api/admin/devices; GET /api/admin/activity-logs?from=&to= (403 bila bukan admin)
- Laporan status perintah dari perangkat (executed/rejected + alasan) boleh dikirim lewat field di telemetri berikutnya.

## FASE 7 — KEAMANAN & NON-FUNGSIONAL
- Validasi dan sanitasi semua input di server; pakai Eloquent/query berparameter (anti SQL injection); escape output (anti XSS); token CSRF pada semua form; rate limit pada endpoint telemetri (429).
- Bcrypt untuk password; API key perangkat disimpan sebagai hash; HTTPS dipaksa di production; Policy/Gate agar user hanya mengakses perangkat miliknya.
- Telemetri dengan sensor tidak valid tidak boleh memicu logika "pompa ON" dari sisi server, dan status "sensor error" ditampilkan di dashboard.
- Respons halaman < 2 detik; data baru tampil di dashboard ≤ 10 detik; sediakan index DB yang sesuai.
- Audit trail: aksi LOGIN, LOGIN_GAGAL, UBAH_AMBANG, PERINTAH_MANUAL, KELOLA_DATA tercatat (siapa, kapan, aksi, detail, IP).

## FASE 8 — SIMULATOR PERANGKAT & PENGUJIAN
1. Buat artisan command `php artisan device:simulate {api_key}` yang meniru ESP32: kelembaban turun bertahap, pompa menyala saat < 40% hingga >= 60% atau 30 detik, servo mengikuti pompa, kirim POST telemetri tiap 10 detik, dan menjalankan perintah manual dari respons. Tujuannya agar seluruh dashboard bisa didemokan tanpa hardware.
2. (Opsional, folder /firmware) Sketch Arduino C++ untuk ESP32 (WiFi, HTTPClient, ArduinoJson, ESP32Servo): baca ADC tiap 5 detik → persen, state machine Idle/Watering/Soaking/Fault, proteksi durasi maksimum dan sensor tidak valid, kirim telemetri tiap 10 detik dengan header X-Device-Key, logika tetap jalan saat offline dan auto-reconnect ≤ 60 detik.
3. Tulis Feature Test (PHPUnit/Pest) minimal untuk: login benar/salah, akses 403 non-admin, validasi ambang (valid/invalid), telemetri 201/401/422, pembuatan perintah manual dan kedaluwarsa, user tidak bisa mengakses perangkat user lain.
4. Tulis README.md: cara instalasi, .env, migrate + seed, menjalankan server dan simulator, akun demo, daftar endpoint, serta tabel pemetaan FR-001..FR-012 ke file/controller yang mengimplementasikannya.

## ATURAN KUALITAS
- Kode bersih, terstruktur (Controller, FormRequest, Policy, Service), komentar singkat dalam bahasa Indonesia.
- Jangan membuat data/statistik/testimoni fiktif di halaman publik; gunakan placeholder yang jelas.
- Ikuti desain Arva secara konsisten: bone canvas, forest ink, pill buttons, serif headline + Inter body, kartu pastel berotasi, tanpa shadow, lime hanya di marquee.
- Setelah tiap fase selesai, ringkas apa yang dibuat dan cara mengujinya sebelum lanjut.

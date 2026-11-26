# Plantech — Smart Garden

Platform Smart Garden untuk penyiraman tanaman otomatis berbasis kelembaban tanah (IoT, ESP32) dengan dashboard web.

## Tech Stack
- **Backend**: Laravel 11, PHP 8.2+, MySQL/SQLite
- **Frontend**: Blade, Tailwind CSS v4, Alpine.js, Chart.js
- **Auth**: Session cookie, RBAC (admin, user)
- **API**: REST JSON, Sanctum token (dashboard), X-Device-Key (perangkat)

---

## Instalasi

### 1. Clone & Dependensi
```bash
cd project-uts-s5/backend
composer install
npm install
```

### 2. Environment
```bash
cp .env.example .env
php artisan key:generate
```

Edit `.env`:
```env
APP_NAME=Plantech
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=sqlite
# Atau MySQL:
# DB_CONNECTION=mysql
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=plantech
# DB_USERNAME=root
# DB_PASSWORD=

SESSION_DRIVER=database
QUEUE_CONNECTION=database
CACHE_STORE=database
```

### 3. Database & Seed
```bash
# SQLite (default)
touch database/database.sqlite
php artisan migrate --seed

# Atau MySQL: buat database dulu, lalu
php artisan migrate --seed
```

Seeder membuat:
- 1 Admin: `admin@plantech.test` / `password`
- 2 User: `budi@plantech.test` / `password`, `siti@plantech.test` / `password`
- 2 Perangkat (API key ditampilkan di console saat seed)
- Pengaturan default (ambang 40/60, durasi 30s, jeda 60s, mode auto)
- ~200 sensor readings per device + watering logs dummy

### 4. Menjalankan Server
```bash
# Terminal 1: Laravel server
php artisan serve

# Terminal 2: Vite dev server (hot reload)
npm run dev
```

Akses: http://localhost:8000

### 5. Simulator Perangkat (ESP32)
```bash
# Gunakan API key dari output seeder
php artisan device:simulate dev_xxxxxxxxxxxxxxxx --duration=300 --interval=10
```
- Simulasi state machine ESP32: kelembaban turun/naik, pompa ON/OFF otomatis, servo mengikuti pompa
- Kirim telemetri tiap 10 detik ke `/api/device/telemetry`
- Eksekusi perintah manual dari dashboard (`pump_on`/`pump_off`)

### 6. Build Production
```bash
npm run build
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

---

## Akun Demo

| Role | Email | Password |
|------|-------|----------|
| Admin | admin@plantech.test | password |
| User 1 | budi@plantech.test | password |
| User 2 | siti@plantech.test | password |

---

## Daftar Endpoint

### Web Routes (Session Auth)
| Method | URI | Name | Controller |
|--------|-----|------|------------|
| GET | `/` | `home` | `welcome` view |
| GET | `/login` | `login` | `LoginController@show` |
| POST | `/login` | | `LoginController@login` |
| POST | `/logout` | `logout` | `LoginController@logout` |
| GET | `/dashboard` | `dashboard` | `DashboardController@index` |
| GET | `/riwayat` | `riwayat` | `DashboardController@riwayat` |
| GET | `/pengaturan` | `pengaturan` | `DashboardController@pengaturan` |
| POST | `/pengaturan/{idDevice}` | `pengaturan.update` | `DashboardController@updatePengaturan` |
| GET | `/kelola` | `admin.kelola` | `KelolaController@index` |
| GET | `/kelola/users` | `admin.users` | `KelolaController@users` |
| POST | `/kelola/users` | `admin.users.store` | `KelolaController@storeUser` |
| PUT | `/kelola/users/{idUser}` | `admin.users.update` | `KelolaController@updateUser` |
| DELETE | `/kelola/users/{idUser}` | `admin.users.destroy` | `KelolaController@destroyUser` |
| GET | `/kelola/devices` | `admin.devices` | `KelolaController@devices` |
| POST | `/kelola/devices` | `admin.devices.store` | `KelolaController@storeDevice` |
| PUT | `/kelola/devices/{idDevice}` | `admin.devices.update` | `KelolaController@updateDevice` |
| DELETE | `/kelola/devices/{idDevice}` | `admin.devices.destroy` | `KelolaController@destroyDevice` |
| GET | `/kelola/activity-logs` | `admin.activity-logs` | `KelolaController@activityLogs` |

### API Routes

#### Auth (Sanctum Token)
| Method | Endpoint | Response |
|--------|----------|----------|
| POST | `/api/auth/login` | 200 `{token, user}`, 401, 422 |
| POST | `/api/auth/logout` | 204 |

#### Perangkat (X-Device-Key Header)
| Method | Endpoint | Response |
|--------|----------|----------|
| POST | `/api/device/telemetry` | 201 `{ambang_bawah, ambang_atas, durasi_maks_pompa, jeda_resap, mode, sensor_error, perintah}`, 401, 422, 429 |
| GET | `/api/devices/{id}/latest` | 200 `{kelembaban, status_pompa, status_servo, status_online, waktu}`, 403, 404 |
| GET | `/api/devices/{id}/readings?from=&to=` | 200 `[]`, 403, 422 |
| GET | `/api/devices/{id}/watering-logs?from=&to=` | 200 `[]`, 403, 422 |
| PUT | `/api/devices/{id}/settings` | 200 `{setting}`, 403, 422 |
| POST | `/api/devices/{id}/commands` | 202 `{id_command, status:pending}`, 403, 409, 422 |
| GET | `/api/devices/{id}/commands/{commandId}` | 200 `{id_command, aksi, status, dibuat_pada}`, 403, 404 |

#### Admin (Sanctum + Admin Middleware)
| Method | Endpoint | Response |
|--------|----------|----------|
| GET | `/api/admin/users` | 200 paginated |
| POST | `/api/admin/users` | 201 |
| GET | `/api/admin/users/{user}` | 200 |
| PUT | `/api/admin/users/{user}` | 200 |
| DELETE | `/api/admin/users/{user}` | 204 |
| GET | `/api/admin/devices` | 200 paginated |
| POST | `/api/admin/devices` | 201 `{device, api_key}` |
| GET | `/api/admin/devices/{device}` | 200 |
| PUT | `/api/admin/devices/{device}` | 200 |
| DELETE | `/api/admin/devices/{device}` | 204 |
| GET | `/api/admin/activity-logs?from=&to=&aksi=` | 200 paginated |

---

## Tabel Pemetaan FR (Functional Requirements)

| FR | Deskripsi | File/Controller | Status |
|----|-----------|-----------------|--------|
| FR-001 | Autentikasi Login (UC-01) | `LoginController.php`, `login.blade.php`, `web.php` | ✅ |
| FR-002 | Landing Page (Fase 2) | `welcome.blade.php`, `header.blade.php`, `footer.blade.php`, `button.blade.php`, `card.blade.php`, `app.blade.php` | ✅ |
| FR-003 | Dashboard Pemilik (UI-02) | `dashboard.blade.php`, `DashboardController.php`, `Device.php` | ✅ |
| FR-004 | Riwayat & Grafik (UI-03) | `riwayat.blade.php`, `DashboardController.php` | ✅ |
| FR-005 | Pengaturan (UI-04) | `pengaturan.blade.php`, `DashboardController.php` | ✅ |
| FR-006 | Panel Admin (UI-05) | `admin/*.blade.php`, `KelolaController.php`, `StoreUserRequest.php`, dll | ✅ |
| FR-007 | REST API (Fase 6) | `api.php`, `AuthController.php`, `DeviceTelemetryController.php`, `DeviceApiController.php`, `AdminApiController.php` | ✅ |
| FR-008 | Keamanan & Non-Fungsional (Fase 7) | `AuthenticateDevice.php`, `AppServiceProvider.php`, `DevicePolicy.php`, `api.php` (throttle), `DeviceTelemetryController.php` | ✅ |
| FR-009 | Simulator Perangkat (Fase 8) | `SimulateDevice.php` | ✅ |
| FR-010 | Feature Tests (Fase 8) | `LoginTest.php`, `ApiTest.php`, `AdminDeviceTest.php` | ✅ |
| FR-011 | README & Dokumentasi | `README.md` | ✅ |
| FR-012 | Redirect & Guest Handling | `LoginController.php`, `web.php`, `EnsureUserIsAdmin.php` | ✅ |

---

## Fitur Utama

### Landing Page
- Marquee strip lime (#e8fe85) di atas
- Header forest-ink dengan logo "plantech" + nav (Fitur, Cara Kerja, Dashboard, Tentang)
- Hero video background (MP4, autoplay muted loop, poster fallback)
- Section: Mengapa Plantech (grid 2×2), Masalah (3 kartu pastel), Cara Kerja (4 langkah), Statistik spesifikasi, Kata Pengguna (placeholder), CTA
- Footer forest-ink multi-kolom
- Smooth scroll + scroll-margin-top untuk anchor links

### Dashboard User
- Sidebar/top-nav forest-ink: Dashboard, Riwayat, Pengaturan, Kelola (hanya admin)
- Kartu kelembaban (gauge serif + progress ring), status pompa, status servo, badge online/offline (5 menit timeout)
- Polling otomatis 8 detik
- Tombol "Siram Sekarang" (biru) & "Matikan Pompa" (merah) dengan status live (pending→executed/rejected/expired)
- Device selector jika >1 perangkat

### Riwayat & Grafik
- Filter: perangkat + rentang tanggal
- Grafik Chart.js garis kelembaban + garis ambang bawah/atas
- Tabel watering_logs (waktu, durasi, pemicu, kelembaban awal/akhir)

### Pengaturan
- Form: ambang bawah/atas (validasi 0 ≤ bawah < atas ≤ 100), durasi maks pompa, jeda resap, mode (auto/manual)
- Indikator visual zona kering/optimal/basah
- Panel panduan kontekstual

### Panel Admin (Kelola)
- 3 Tab: Pengguna, Perangkat, Log Aktivitas
- CRUD pengguna (nama, email, password, role) & perangkat (nama, lokasi, pemilik)
- Generate API key saat create device (ditampilkan sekali, simpan hash)
- Log aktivitas read-only dengan filter tanggal + aksi

---

## Keamanan (Fase 7)
- **Rate limit telemetri**: 60 req/menit (`throttle:60,1`), return 429
- **API key hash**: `bcrypt` saat create, `Hash::check` di middleware `AuthenticateDevice`
- **HTTPS enforcement**: `URL::forceScheme('https')` di `AppServiceProvider` jika `APP_ENV=production`
- **Sensor error handling**: Telemetri dengan `status_sensor=false` atau kelembaban di luar 0–100 tidak membuat watering log, tidak memicu logika pompa ON dari server
- **Policy**: `DevicePolicy` + Gate, user hanya akses device milik sendiri (403 jika bukan)
- **CSRF**: Semua form pakai `@csrf`
- **Audit trail**: `activity_logs` mencatat LOGIN, LOGIN_GAGAL, UBAH_AMBANG, PERINTAH_MANUAL, KELOLA_DATA

---

## Testing
```bash
php artisan test
```
- 32 tests, 91 assertions
- Coverage: login benar/salah/rate-limit, akses 403 non-admin, telemetri 201/401/422/429, watering log create/close, perintah manual pending/sent/expired, user tidak akses device user lain, guest redirect login, logged-in redirect dari /login ke dashboard/kelola

---

## Struktur Database (7 Tabel)
1. **users** — id_user, nama, email, password_hash, role, created_at
2. **devices** — id_device, id_user, nama_perangkat, lokasi, api_key_hash, status_online, last_seen
3. **device_settings** — id_setting, id_device (1:1), ambang_bawah, ambang_atas, durasi_maks_pompa, jeda_resap, mode
4. **sensor_readings** — id_reading, id_device, kelembaban_persen, nilai_adc, status_pompa, status_servo, waktu (index id_device,waktu)
5. **watering_logs** — id_log, id_device, mulai, selesai, durasi_detik, pemicu (auto/manual), kelembaban_awal, kelembaban_akhir
6. **device_commands** — id_command, id_device, id_user, aksi (pump_on/pump_off), status (pending/sent/executed/rejected/expired), dibuat_pada
7. **activity_logs** — id_log, id_user (nullable), aksi, detail, ip_address, waktu

---

## Konvensi Kode
- Controller: MVC, FormRequest untuk validasi, Policy untuk authorization
- Blade: Komponen reusable (button, card, input, header, footer)
- CSS: Tailwind v4 dengan CSS variables (forest-ink, bone, vivid-lime, dll)
- JS: Alpine.js untuk interaktivitas, Chart.js untuk grafik
- Semua teks UI: Bahasa Indonesia
- Tanpa data/statistik/testimoni fiktif di halaman publik

---

## Lisensi
Proyek UTS S5 — Plantech Smart Garden
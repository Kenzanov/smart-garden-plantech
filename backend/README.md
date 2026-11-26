# Plantech — Smart Garden

Platform Smart Garden untuk penyiraman tanaman otomatis berbasis kelembaban tanah (IoT, ESP32) dengan dashboard web.

## Tech Stack
- **Backend**: Laravel 11, PHP 8.3+, MySQL
- **Frontend**: Blade, Tailwind CSS v4, Alpine.js, Chart.js
- **Auth**: Session cookie (web), Sanctum token (API), bcrypt
- **IoT**: ESP32 polling HTTP POST `/api/device/telemetry` tiap 10 detik

## Instalasi

### Prasyarat
- PHP 8.3+
- Composer
- Node.js 20+ & npm
- MySQL 8+

### Langkah-langkah

```bash
# 1. Clone & masuk direktori
cd project-uts-s5/backend

# 2. Install dependensi PHP
composer install

# 3. Install dependensi JS & build asset
npm install
npm run build

# 4. Konfigurasi environment
cp .env.example .env
php artisan key:generate

# 5. Edit .env untuk database MySQL
# DB_CONNECTION=mysql
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=plantech
# DB_USERNAME=root
# DB_PASSWORD=

# 6. Migrasi & seeding
php artisan migrate --seed

# 7. Jalankan server
php artisan serve
```

Server berjalan di `http://localhost:8000`

## Akun Demo (setelah seeding)

| Role | Email | Password |
|------|-------|----------|
| Admin | admin@plantech.test | password |
| User 1 | budi@plantech.test | password |
| User 2 | siti@plantech.test | password |

> **Catatan**: API Key perangkat ditampilkan **sekali saja** di console saat seeding. Simpan untuk simulasi/ESP32.

## Chatbot AI — Asisten Plantech

### Konfigurasi

Tambahkan ke `.env` (jangan commit key asli):

```env
# Chatbot AI (OpenAI-compatible via Kilo Gateway / NaraRouter)
LLM_BASE_URL=https://api.openai.com/v1
LLM_API_KEY=sk-...
LLM_MODEL=gpt-4o-mini
LLM_MAX_TOKENS=600
```

- **Kilo Gateway**: set `LLM_BASE_URL` ke endpoint gateway Kilo dan `LLM_API_KEY` ke key Kilo Gateway Anda.
- **NaraRouter**: set `LLM_BASE_URL` ke endpoint NaraRouter dan `LLM_API_KEY` ke key NaraRouter.
- Penyedia dan model bisa diganti kapan saja melalui `.env` tanpa mengubah kode.

Dapatkan API key dari penyedia LLM yang Anda pilih. Biaya menurut tarif masing-masing penyedia.

### Endpoint

| Method | Endpoint | Auth | Deskripsi |
|--------|----------|------|-----------|
| POST | `/chatbot` | Session + CSRF | Web (guest + login), throttle 20/min |
| POST | `/api/chatbot` | Session + CSRF | API, throttle 20/min |

Body: `{ "message": "string (max 500)", "history": [{ "role": "user\|assistant", "content": "string" }] }` (maks 10 item)

Guest memakai mode umum; user login mendapat konteks perangkatnya sendiri (via `DevicePolicy`, data user lain tidak masuk).

### Batasan

- Tidak menyimpan percakapan di database (state di sisi klien via Alpine.js)
- Tidak bisa menjalankan aksi perangkat (hanya arahkan ke tombol dashboard)
- Topik di luar Plantech/perawatan tanaman ditolak dengan sopan
- Error API dibalas pesan ramah bahasa Indonesia (key tidak bocor)


## Menjalankan Simulator Perangkat

Simulasi ESP32 tanpa hardware:

```bash
# Gunakan API key dari seeding (contoh: dev_06xc3w774aRfrRBp)
php artisan device:simulate dev_06xc3w774aRfrRBp --duration=300 --interval=10
```

Opsi:
- `--duration` : Durasi simulasi detik (default 300 = 5 menit)
- `--interval` : Interval kirim telemetri detik (default 10)

Simulator akan:
- Turunkan kelembaban bertahap saat pompa mati
- Nyalakan pompa otomatis saat kelembaban < ambang_bawah (mode auto)
- Matikan pompa saat kelembaban >= ambang_atas ATAU durasi maksimum tercapai
- Kirim telemetri tiap 10 detik ke server
- Terima & eksekusi perintah manual dari dashboard (Siram Sekarang / Matikan Pompa)

## Endpoint API

### Autentikasi
| Method | Endpoint | Auth | Deskripsi |
|--------|----------|------|-----------|
| POST | `/api/auth/login` | - | Login, return `{token, user}` |
| POST | `/api/auth/logout` | Sanctum | Revoke token |

### Perangkat (IoT - X-Device-Key)
| Method | Endpoint | Auth | Deskripsi |
|--------|----------|------|-----------|
| POST | `/api/device/telemetry` | X-Device-Key + throttle 60/min | Kirim pembacaan sensor, terima settings + perintah |

### Dashboard User (Sanctum Bearer Token)
| Method | Endpoint | Deskripsi |
|--------|----------|-----------|
| GET | `/api/devices/{id}/latest` | Pembacaan terbaru + status online |
| GET | `/api/devices/{id}/readings?from=&to=` | Riwayat kelembaban (filter tanggal) |
| GET | `/api/devices/{id}/watering-logs?from=&to=` | Riwayat penyiraman (filter tanggal) |
| PUT | `/api/devices/{id}/settings` | Update ambang, durasi, jeda, mode |
| POST | `/api/devices/{id}/commands` | Kirim perintah manual `pump_on` / `pump_off` |
| GET | `/api/devices/{id}/commands/{commandId}` | Cek status perintah |

### Admin (Sanctum + Admin Role)
| Method | Endpoint | Deskripsi |
|--------|----------|-----------|
| GET/POST/PUT/DELETE | `/api/admin/users` | CRUD pengguna |
| GET/POST/PUT/DELETE | `/api/admin/devices` | CRUD perangkat (return API key sekali pada create) |
| GET | `/api/admin/activity-logs?from=&to=&aksi=` | Log aktivitas dengan filter |

## Tabel Pemetaan FR → File/Controller

| FR | Fitur | File/Controller |
|----|-------|-----------------|
| FR-001 | Login | `LoginController@login`, `resources/views/auth/login.blade.php` |
| FR-002 | Logout | `LoginController@logout` |
| FR-003 | Rate limit login | `LoginController` (throttle 5/min/IP) |
| FR-004 | Activity log login | `LoginController`, `ActivityLog` model |
| FR-005 | Dashboard owner | `DashboardController@index`, `resources/views/dashboard.blade.php` |
| FR-006 | Real-time sensor | `DashboardController@getDeviceData` (polling 8s), `DeviceTelemetryController` |
| FR-007 | Riwayat & grafik | `DashboardController@riwayat`, `resources/views/riwayat.blade.php` |
| FR-008 | Pengaturan | `DashboardController@pengaturan/updatePengaturan`, `resources/views/pengaturan.blade.php` |
| FR-009 | Manual watering | `DashboardController@sendCommand`, `DeviceCommand` model |
| FR-010 | Command status | `DashboardController@getDeviceData` (pending→executed/rejected/expired) |
| FR-011 | Admin panel | `KelolaController`, `resources/views/admin/*.blade.php` |
| FR-012 | RBAC & 403 | `EnsureUserIsAdmin` middleware, `DevicePolicy` |

## Struktur Database (7 Tabel Utama)

| Tabel | PK | Deskripsi |
|-------|-----|-----------|
| `users` | `id_user` | Pengguna (admin/user) |
| `devices` | `id_device` | Perangkat IoT (FK ke users) |
| `device_settings` | `id_setting` | Pengaturan per perangkat (1:1) |
| `sensor_readings` | `id_reading` | Data sensor (kelembaban, ADC, status pompa/servo) |
| `watering_logs` | `id_log` | Log penyiraman (mulai, selesai, durasi, pemicu) |
| `device_commands` | `id_command` | Perintah manual (pending/sent/executed/rejected/expired) |
| `activity_logs` | `id_log` | Audit trail (LOGIN, LOGIN_GAGAL, UBAH_AMBANG, COMMAND_WATER, COMMAND_STOP, KELOLA_DATA) |

## Keamanan

- ✅ Validasi server-side via FormRequest
- ✅ Eloquent parameterized queries (anti SQL injection)
- ✅ Blade `{{ }}` escaping (anti XSS)
- ✅ CSRF token pada semua form web
- ✅ Rate limit: login 5/min/IP, telemetry 60/min/device
- ✅ Bcrypt password & API key hash
- ✅ Policy/Gate: user hanya akses perangkat sendiri (403)
- ✅ Sensor error tidak memicu logika pompa di server
- ✅ Audit trail lengkap dengan IP address

## Performa

- Index DB pada `(id_device, waktu)` di `sensor_readings`
- Polling dashboard 8 detik (≤ 10 detik requirement)
- Response time < 2 detik untuk halaman utama

## Testing

```bash
# Jalankan semua test
php artisan test

# Test spesifik
php artisan test --filter=LoginTest
php artisan test --filter=ApiTest
php artisan test --filter=AdminDeviceTest

# Code style
./vendor/bin/pint --test
```

## Folder Structure (Penting)

```
backend/
├── app/
│   ├── Console/Commands/SimulateDevice.php    # Simulator ESP32
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Api/                          # REST API controllers
│   │   │   │   ├── AuthController.php
│   │   │   │   ├── DeviceTelemetryController.php
│   │   │   │   ├── DeviceApiController.php
│   │   │   │   └── AdminApiController.php
│   │   │   ├── Admin/KelolaController.php    # Admin panel web
│   │   │   ├── Auth/LoginController.php
│   │   │   └── DashboardController.php       # User dashboard
│   │   ├── Middleware/
│   │   │   ├── AuthenticateDevice.php        # X-Device-Key auth
│   │   │   └── EnsureUserIsAdmin.php
│   │   └── Requests/Admin/                   # FormRequest validasi
│   ├── Models/                               # 7 Eloquent models
│   ├── Policies/DevicePolicy.php             # Authorization
│   └── Providers/AppServiceProvider.php
├── database/
│   ├── migrations/                           # 7 tabel + cache/jobs/sanctum
│   ├── factories/                            # Model factories
│   └── seeders/DatabaseSeeder.php            # Demo data
├── resources/
│   ├── views/
│   │   ├── admin/                            # Admin panel (users, devices, logs)
│   │   ├── auth/login.blade.php
│   │   ├── dashboard.blade.php               # UI-02 Dashboard
│   │   ├── riwayat.blade.php                 # UI-03 Riwayat & Grafik
│   │   ├── pengaturan.blade.php              # UI-04 Pengaturan
│   │   ├── welcome.blade.php                 # Landing page
│   │   ├── layouts/app.blade.php
│   │   └── components/                       # Button, Card, Input, Header, Footer
│   ├── css/app.css                           # Tailwind v4 + Arva tokens
│   └── js/app.js                             # Chart.js import
├── routes/
│   ├── web.php                               # Web routes
│   └── api.php                               # API routes
└── tests/Feature/
    ├── Auth/LoginTest.php
    ├── ApiTest.php
    └── AdminDeviceTest.php
```

## Lisensi
MIT
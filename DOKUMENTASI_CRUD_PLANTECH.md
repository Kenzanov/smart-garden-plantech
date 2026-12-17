# PLANTECH — Smart Garden: Dokumentasi Proyek & CRUD

## Ringkasan Proyek

Plantech adalah platform Smart Garden untuk penyiraman tanaman otomatis berbasis kelembaban tanah (IoT, ESP32) dengan dashboard web.

| Item | Detail |
|------|--------|
| Nama Project | Plantech — Smart Garden |
| Backend Framework | Laravel 11 |
| PHP | 8.3+ |
| Database | MySQL 8+ |
| Frontend | Blade, Tailwind CSS v4, Alpine.js, Chart.js |
| Auth | Session cookie (web), Sanctum token (API), bcrypt |
| IoT | ESP32 polling HTTP POST `/api/device/telemetry` tiap 10 detik |
| Bahasa UI | Indonesia |
| Desain | Arva Design System (bone #f1efdf, forest-ink #07503f, lime #e8fe85) |

---

## Struktur Folder (penting)

```
backend/
├── app/
│   ├── Console/Commands/SimulateDevice.php          # Simulator ESP32
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Api/
│   │   │   │   ├── AuthController.php               # API Auth
│   │   │   │   ├── DeviceApiController.php          # API Devices CRUD
│   │   │   │   ├── DeviceTelemetryController.php    # IoT Telemetry
│   │   │   │   └── AdminApiController.php           # API Admin
│   │   │   ├── Admin/KelolaController.php           # Admin Web CRUD
│   │   │   ├── Auth/LoginController.php             # Web Auth
│   │   │   ├── ChatbotController.php                # Chatbot AI
│   │   │   ├── DashboardController.php              # User Dashboard
│   │   │   └── ZoneController.php                   # Zone management
│   │   ├── Middleware/
│   │   │   ├── AuthenticateDevice.php               # X-Device-Key auth
│   │   │   └── EnsureUserIsAdmin.php                # Admin gate
│   │   └── Requests/Admin/
│   │       ├── StoreUserRequest.php                 # Validasi create user
│   │       ├── StoreDeviceRequest.php               # Validasi create device
│   │       ├── UpdateUserRequest.php                # Validasi update user
│   │       └── UpdateDeviceRequest.php              # Validasi update device
│   ├── Models/
│   │   ├── User.php                                 # Pengguna (admin/user)
│   │   ├── Device.php                               # Perangkat IoT
│   │   ├── DeviceSetting.php                        # Pengaturan per perangkat
│   │   ├── SensorReading.php                        # Data sensor
│   │   ├── WateringLog.php                          # Log penyiraman
│   │   ├── DeviceCommand.php                        # Perintah manual
│   │   └── ActivityLog.php                          # Audit trail
│   ├── Policies/DevicePolicy.php                    # Authorization
│   └── Providers/AppServiceProvider.php
├── database/
│   ├── migrations/                                  # 7 tabel utama + cache/jobs/sanctum
│   ├── factories/                                   # Model factories
│   └── seeders/DatabaseSeeder.php                   # Data demo
├── resources/
│   ├── views/
│   │   ├── admin/                                   # Admin panel (users, devices, logs)
│   │   ├── auth/login.blade.php                     # Halaman login
│   │   ├── auth/register.blade.php                  # Halaman daftar
│   │   ├── dashboard.blade.php                      # UI-02 Dashboard
│   │   ├── riwayat.blade.php                        # UI-03 Riwayat & Grafik
│   │   ├── pengaturan.blade.php                     # UI-04 Pengaturan
│   │   ├── welcome.blade.php                        # Landing page
│   │   ├── layouts/app.blade.php                    # Layout utama
│   │   └── components/                              # Button, Card, Input, Header, Footer
│   ├── css/app.css                                  # Tailwind v4 + Arva tokens
│   └── js/app.js                                    # Chart.js import
├── routes/
│   ├── web.php                                      # Web routes
│   └── api.php                                      # API routes
├── tests/Feature/                                   # PHPUnit tests
└── vite.config.js
```

---

## Tabel Database (7 Tabel Utama)

| Tabel | PK | Deskripsi |
|-------|-----|-----------|
| `users` | `id_user` | Pengguna (admin/user) |
| `devices` | `id_device` | Perangkat IoT (FK ke users) |
| `device_settings` | `id_setting` | Pengaturan per perangkat (1:1) |
| `sensor_readings` | `id_reading` | Data sensor (kelembaban, ADC, status pompa/servo) |
| `watering_logs` | `id_log` | Log penyiraman (mulai, selesai, durasi, pemicu) |
| `device_commands` | `id_command` | Perintah manual (pending/sent/executed/rejected/expired) |
| `activity_logs` | `id_log` | Audit trail (LOGIN, LOGIN_GAGAL, UBAH_AMBANG, COMMAND_WATER, COMMAND_STOP, KELOLA_DATA) |

---

## CRUD Lengkap — Semua Entitas

### A. CRUD Pengguna (User) — Admin Only

**Controller:** `app/Http/Controllers/Admin/KelolaController.php`

| Operasi | Metode | Route | File | Deskripsi |
|---------|--------|-------|------|-----------|
| Create | GET | `/admin/users` | `users()` | Tampilkan form daftar pengguna |
| Create | POST | `/admin/users` | `storeUser(StoreUserRequest)` | Simpan pengguna baru |
| Read | GET | `/admin/users` | `users()` | Daftar pengguna (paginate 15) |
| Update | GET | `/admin/users/{id}/edit` | — | Form edit pengguna |
| Update | POST/PUT | `/admin/users/{id}` | `updateUser(UpdateUserRequest)` | Perbarui data pengguna |
| Delete | POST/DELETE | `/admin/users/{id}` | `destroyUser()` | Hapus pengguna |

**Validasi (`StoreUserRequest` / `UpdateUserRequest`):**
- `nama`: wajib, string, maks 100
- `email`: wajib, valid email, maks 255, unik
- `password`: wajib (create), minimal 8 (create)
- `role`: wajib, in: `user`,`admin`

**Log Aktivitas:** Setiap operasi CATAT di `activity_logs` dengan aksi `KELOLA_DATA`, detail JSON, dan IP address.

**Batasan:** Tidak dapat menurunkan peran akun sendiri; tidak dapat menghapus akun sendiri.

---

### B. CRUD Perangkat (Device) — Admin Only

**Controller:** `app/Http/Controllers/Admin/KelolaController.php`

| Operasi | Metode | Route | File | Deskripsi |
|---------|--------|-------|------|-----------|
| Create | GET | `/admin/devices` | `devices()` | Tampilkan form tambah perangkat |
| Create | POST | `/admin/devices` | `storeDevice(StoreDeviceRequest)` | Simpan perangkat + generate API key |
| Read | GET | `/admin/devices` | `devices()` | Daftar perangkat (paginate 15, dengan user) |
| Update | POST/PUT | `/admin/devices/{id}` | `updateDevice(UpdateDeviceRequest)` | Perbarui nama & lokasi perangkat |
| Delete | POST/DELETE | `/admin/devices/{id}` | `destroyDevice()` | Hapus perangkat |
| Regenerate API Key | POST | `/admin/devices/{id}/regenerate-key` | `regenerateApiKey()` | Buat ulang API key |

**Validasi (`StoreDeviceRequest` / `UpdateDeviceRequest`):**
- `id_user`: wajib, exists users
- `nama_perangkat`: wajib, string
- `lokasi`: wajib, string
- `api_key`: opsional (jika kosong, auto-generate `dev_` + random 36 char)

**Catatan:** API key ditampilkan **sekali saja** setelah create/regenerate (session flash `api_key`).

---

### C. CRUD Pengaturan Perangkat (DeviceSetting) — Owner

**Controller:** `app/Http/Controllers/DashboardController.php`

| Operasi | Metode | Route | File | Deskripsi |
|---------|--------|-------|------|-----------|
| Read | GET | `/pengaturan` | `pengaturan()` | Tampilkan pengaturan perangkat |
| Update | POST/PUT | `/pengaturan/{id}` | `updatePengaturan()` | Simpan ambang bawah, atas, durasi, jeda, mode |

**Validasi:**
- `ambang_bawah`: wajib, integer 0-99
- `ambang_atas`: wajib, integer 1-100, harus > ambang_bawah
- `durasi_maks_pompa`: wajib, integer 1-3600
- `jeda_resap`: wajib, integer 1-3600
- `mode`: wajib, in: `auto`,`manual`

**Log Aktivitas:** aksi `UBAH_AMBANG`, detail JSON dengan old/new dan field yang berubah.

---

### D. CRUD Perintah Manual (DeviceCommand) — Owner

**Controller:** `app/Http/Controllers/DashboardController.php`

| Operasi | Metode | Route | File | Deskripsi |
|---------|--------|-------|------|-----------|
| Create | POST | `/api/device/{id}/command` | `sendCommand()` | Kirim perintah `pump_on` / `pump_off` |
| Read | GET | `/api/device/{id}/data` | `getDeviceData()` | Ambil status perintah pending |

**Status Perintah:** `pending` → `executed` / `rejected` / `expired` (>60 detik offline)

**Log Aktivitas:** aksi `PERINTAH_MANUAL`, detail JSON dengan device, command_id, aksi.

---

### E. CRUD Sensor Reading — Read-Only (IoT)

**Controller:** `app/Http/Controllers/Api/DeviceTelemetryController.php`

| Operasi | Metode | Route | File | Deskripsi |
|---------|--------|-------|------|-----------|
| Create | POST | `/api/device/telemetry` | — | ESP32 kirim pembacaan sensor (X-Device-Key auth) |
| Read | GET | `/api/devices/{id}/latest` | — | Pembacaan terbaru + status online |
| Read | GET | `/api/devices/{id}/readings?from=&to=` | — | Riwayat kelembaban filter tanggal |

Tidak ada Update/Delete (data sensor immutable).

---

### F. CRUD Watering Log — Read-Only (Owner)

**Controller:** `app/Http/Controllers/DashboardController.php`

| Operasi | Metode | Route | File | Deskripsi |
|---------|--------|-------|------|-----------|
| Read | GET | `/api/devices/{id}/watering-logs?from=&to=` | — | Riwayat penyiraman filter tanggal |

Tidak ada Create/Update/Delete via web (dibuat otomatis saat perintah dieksekusi).

---

### G. CRUD Activity Log — Read-Only (Admin)

**Controller:** `app/Http/Controllers/Admin/KelolaController.php`

| Operasi | Metode | Route | File | Deskripsi |
|---------|--------|-------|------|-----------|
| Read | GET | `/admin/activity-logs` | `activityLogs()` | Daftar log aktivitas dengan filter tanggal & aksi |

Tidak ada Create/Update/Delete via web (dibuat otomatis sistem).

---

## API Endpoint (REST)

### Autentikasi (Sanctum)
| Method | Endpoint | Auth | Deskripsi |
|--------|----------|------|-----------|
| POST | `/api/auth/login` | - | Login, return `{token, user}` |
| POST | `/api/auth/logout` | Sanctum | Revoke token |

### Perangkat (IoT — X-Device-Key)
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

---

## Web Routes (Halaman)

| Route | Method | Controller | Middleware | Deskripsi |
|-------|--------|------------|------------|-----------|
| `/` | GET | — | - | Landing page |
| `/login` | GET | `LoginController@show` | guest | Halaman login |
| `/login` | POST | `LoginController@login` | guest, throttle 5 | Proses login |
| `/logout` | POST | `LoginController@logout` | auth | Logout |
| `/daftar` | GET | `RegisterController@show` | guest | Halaman daftar |
| `/daftar` | POST | `RegisterController@register` | guest, throttle 5 | Proses daftar |
| `/dashboard` | GET | `DashboardController@index` | auth | Dashboard user |
| `/riwayat` | GET | `DashboardController@riwayat` | auth | Riwayat & grafik |
| `/pengaturan` | GET | `DashboardController@pengaturan` | auth | Pengaturan perangkat |
| `/pengaturan/{id}` | POST | `DashboardController@updatePengaturan` | auth | Simpan pengaturan |
| `/admin/kelola` | GET | `KelolaController@index` | auth, admin | Admin dashboard |
| `/admin/users` | GET | `KelolaController@users` | auth, admin | Daftar pengguna |
| `/admin/users` | POST | `KelolaController@storeUser` | auth, admin | Tambah pengguna |
| `/admin/users/{id}` | POST | `KelolaController@updateUser` | auth, admin | Update pengguna |
| `/admin/users/{id}` | DELETE | `KelolaController@destroyUser` | auth, admin | Hapus pengguna |
| `/admin/devices` | GET | `KelolaController@devices` | auth, admin | Daftar perangkat |
| `/admin/devices` | POST | `KelolaController@storeDevice` | auth, admin | Tambah perangkat |
| `/admin/devices/{id}` | POST | `KelolaController@updateDevice` | auth, admin | Update perangkat |
| `/admin/devices/{id}` | DELETE | `KelolaController@destroyDevice` | auth, admin | Hapus perangkat |
| `/admin/devices/{id}/regenerate-key` | POST | `KelolaController@regenerateApiKey` | auth, admin | Buat ulang API key |
| `/admin/activity-logs` | GET | `KelolaController@activityLogs` | auth, admin | Log aktivitas |

---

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
- ✅ Role-based access control (admin vs user)

---

## Testing

```bash
# Jalankan semua test
php artisan test

# Test spesifik
php artisan test --filter=LoginTest
php artisan test --filter=RegisterTest
php artisan test --filter=ApiTest
php artisan test --filter=AdminDeviceTest

# Code style
./vendor/bin/pint --test
```

Hasil terbaru: **100/101 tests lolos** (1 pre-existing failure unrelated to changes).

---

## Instalasi & Setup

```bash
# 1. Masuk direktori backend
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

### Akun Demo (setelah seeding)

| Role | Email | Password |
|------|-------|----------|
| Admin | admin@plantech.test | password |
| User 1 | budi@plantech.test | password |
| User 2 | siti@plantech.test | password |

> **Catatan:** API Key perangkat ditampilkan **sekali saja** di console saat seeding. Simpan untuk simulasi/ESP32.

---

## Chatbot AI — Asisten Plantech

### Konfigurasi (.env)
```env
LLM_BASE_URL=https://api.openai.com/v1
LLM_API_KEY=sk-...
LLM_MODEL=gpt-4o-mini
LLM_MAX_TOKENS=600
```

### Endpoint
| Method | Endpoint | Auth | Deskripsi |
|--------|----------|------|-----------|
| POST | `/chatbot` | Session + CSRF | Web, throttle 20/min |
| POST | `/api/chatbot` | Session + CSRF | API, throttle 20/min |

---

## Simulator Perangkat (ESP32)

```bash
php artisan device:simulate dev_06xc3w774aRfrRBp --duration=300 --interval=10
```

---

## File yang Disertakan dalam Paket

Semua file Laravel (kode sumber) tanpa folder `vendor` dan `node_modules`:

- `app/` — Kontroler, Model, Middleware, Request, Policy, Provider
- `bootstrap/` — Bootstrap Laravel
- `config/` — Konfigurasi Laravel
- `database/` — Migrasi, Factory, Seeder
- `public/` — Aset publik (build, ikon, gambar)
- `resources/` — View, CSS, JS
- `routes/` — Web dan API routes
- `storage/` — Storage Laravel (log, framework, app)
- `tests/` — PHPUnit tests
- `artisan` — CLI Laravel
- `composer.json`, `composer.lock` — Dependensi PHP
- `package.json`, `package-lock.json` — Dependensi JS
- `vite.config.js` — Konfigurasi Vite
- `phpunit.xml` — Konfigurasi PHPUnit
- `AGENTS.md`, `README.md`, `CLAUDE.md` — Dokumentasi

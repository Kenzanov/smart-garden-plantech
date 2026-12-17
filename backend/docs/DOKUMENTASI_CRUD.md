# Dokumentasi CRUD — Plantech

## 1. Ringkasan Proyek

Plantech adalah aplikasi Laravel 11 untuk monitoring dan kontrol penyiraman otomatis perangkat IoT. Stack: Laravel 11, MySQL, Blade, Tailwind v4, Alpine.js, Chart.js. UI berbahasa Indonesia. [![alt text](image.png)]

## 2. Struktur Database dan Relasi (7 tabel)

| Tabel | PK | Kolom utama | Relasi |
|---|---|---|---|
| users | id_user | nama, email (unique), password_hash, role (admin/user), created_at | 1:N devices |
| devices | id_device | id_user (FK users), nama_perangkat, lokasi, api_key_hash, status_online, last_seen, timestamps | N:1 users; 1:1 device_settings; 1:N sensor_readings, watering_logs, device_commands |
| device_settings | id_setting | id_device (FK devices, unique), ambang_bawah, ambang_atas, durasi_maks_pompa, jeda_resap, mode (auto/manual), timestamps | N:1 devices |
| sensor_readings | id_reading | id_device (FK devices), kelembaban_persen, nilai_adc, status_pompa, status_servo, waktu | N:1 devices |
| watering_logs | id_log | id_device (FK devices), mulai, selesai, durasi_detik, pemicu (auto/manual), kelembaban_awal, kelembaban_akhir, timestamps | N:1 devices |
| device_commands | id_command | id_device (FK devices), id_user (FK users, nullable), aksi (pump_on/pump_off), status (pending/sent/executed/rejected/expired), dibuat_pada | N:1 devices, users |
| activity_logs | id_log | id_user (FK users, nullable), aksi, detail, ip_address, waktu | N:1 users |

Catatan: tabel `zones` juga ada (migration `create_zones_table`) namun bukan bagian dari 7 tabel inti di atas. [SCREENSHOT: diagram ERD]

## 3. Matriks CRUD per Entitas

| Entitas | Create | Read | Update | Delete | Catatan |
|---|---|---|---|---|---|
| User | Ya (admin) | Ya (admin) | Ya (admin) | Ya (admin) | Tidak boleh hapus akun sendiri |
| Device | Ya (admin) | Ya (admin/pemilik) | Ya (admin) | Ya (admin) | Buat otomatis device_settings |
| DeviceSetting | Otomatis saat create device | Ya | Ya (pemilik/admin) | Tidak ada | Tidak ada endpoint delete |
| SensorReading | Via telemetry (device) | Ya (pemilik/admin) | Tidak ada | Tidak ada | Data sensor tidak boleh diubah/dihapus |
| WateringLog | Otomatis sistem | Ya | Tidak ada | Tidak ada | Riwayat, tidak boleh diubah/dihapus |
| DeviceCommand | Ya (pemilik/admin) | Ya | Tidak ada | Tidak ada | Status berubah via sistem |
| ActivityLog | Otomatis sistem | Ya (admin) | Tidak ada | Tidak ada | Log aktivitas tidak boleh diubah/dihapus |
| Zone | Ya | Ya | Ya | Ya | Resource controller (web) |

## 4. Per Modul

### 4.1 Pengguna (User)

- Web (admin):
  - `GET /kelola/users` — route `admin.users` — KelolaController::users
  - `POST /kelola/users` — route `admin.users.store` — KelolaController::storeUser — FormRequest StoreUserRequest (nama required string max100; email required email unique; password required min8 confirmed; role in admin/user) — admin
  - `PUT /kelola/users/{idUser}` — route `admin.users.update` — KelolaController::updateUser — UpdateUserRequest — admin
  - `DELETE /kelola/users/{idUser}` — route `admin.users.destroy` — KelolaController::destroyUser — admin
- API (admin, sanctum):
  - `GET /api/admin/users`, `POST`, `GET /{id}`, `PUT /{id}`, `DELETE /{id}` — AdminApiController
- Tes: `tests/Feature/AdminUserTest.php`, `tests/Feature/ApiTest.php`

### 4.2 Perangkat dan API Key

- Web (admin):
  - `GET /kelola/devices` — KelolaController::devices
  - `POST /kelola/devices` — storeDevice — StoreDeviceRequest (nama_perangkat required max100; lokasi nullable max150; id_user required exists; api_key nullable min16 max64) — admin
  - `PUT /kelola/devices/{idDevice}` — updateDevice — UpdateDeviceRequest — admin
  - `POST /kelola/devices/{idDevice}/regenerate-api-key` — regenerateApiKey — admin
  - `DELETE /kelola/devices/{idDevice}` — destroyDevice — admin
- API: `GET/POST/PUT/DELETE /api/admin/devices` + activity-logs — AdminApiController
- Pemilik (sanctum): `GET /api/devices/{id}/latest`, `/readings`, `/watering-logs`, `PUT /devices/{id}/settings`, `POST /devices/{id}/commands`, `GET /devices/{id}/commands/{commandId}` — DeviceApiController
- Telemetry (device): `POST /api/device/telemetry` — DeviceTelemetryController::store (middleware device.auth, throttle 60/min)
- Tes: `tests/Feature/AdminDeviceTest.php`, `tests/Feature/ApiTest.php`, `tests/Feature/SatrioTelemetryTest.php`, `tests/Feature/DeviceSettingsTest.php`

### 4.3 Pengaturan

- Web: `GET /pengaturan` — DashboardController::pengaturan; `POST /pengaturan/{idDevice}` — updatePengaturan — pemilik/admin (DevicePolicy)
- API: `PUT /api/devices/{id}/settings` — DeviceApiController::updateSettings
- Tes: `tests/Feature/DashboardPengaturanTest.php`, `tests/Feature/DeviceSettingsTest.php`

### 4.4 Perintah Manual

- Web: `POST /api/device/{idDevice}/command` — DashboardController::sendCommand
- API: `POST /api/devices/{id}/commands`, `GET /api/devices/{id}/commands/{commandId}` — DeviceApiController
- Tes: `tests/Feature/ApiTest.php`

### 4.5 Riwayat

- Web: `GET /riwayat` — DashboardController::riwayat; `GET /api/riwayat/chart/{idDevice}` — getChartData
- API: `GET /api/devices/{id}/readings`, `/watering-logs`
- Tes: `tests/Feature/RiwayatTest.php`

### 4.6 Log Aktivitas

- Web (admin): `GET /kelola/activity-logs` — KelolaController::activityLogs (filter from_date, to_date, aksi)
- API (admin): `GET /api/admin/activity-logs` — AdminApiController::activityLogs
- Tes: `tests/Feature/ApiTest.php`

## 5. Keamanan

| Mekanisme | Lokasi |
|---|---|
| CSRF | Middleware Laravel default (web routes) |
| bcrypt (password & API key) | `Hash::make` di KelolaController, AdminApiController; middleware `app/Http/Middleware/AuthenticateDevice.php` |
| Hash API key | Kolom `api_key_hash` di tabel devices; verifikasi di AuthenticateDevice |
| Policy | `app/Policies/DevicePolicy.php` (view/update/delete/sendCommand/updateSettings) |
| Rate limit | `throttle:20,1` chatbot; `throttle:60,1` telemetry; `throttle:5,1` register — di `routes/web.php`, `routes/api.php` |
| Admin middleware | `app/Http/Middleware/EnsureUserIsAdmin.php` |

## 6. Ringkasan Tes

Jumlah tes: 105 (104 lulus, 1 gagal). Assertions: 384. Durasi: ~5.2s.

| File tes | Jumlah |
|---|---|
| tests/Feature/AdminDeviceTest.php | 6 |
| tests/Feature/AdminUserTest.php | 15 |
| tests/Feature/ApiTest.php | 15 |
| tests/Feature/Auth/LoginTest.php | 27 |
| tests/Feature/Auth/RegisterTest.php | 12 |
| tests/Feature/DashboardPengaturanTest.php | 8 |
| tests/Feature/DeviceSettingsTest.php | 6 |
| tests/Feature/ExampleTest.php | 3 |
| tests/Feature/RiwayatTest.php | 8 |
| tests/Feature/SatrioTelemetryTest.php | 4 |
| tests/Unit/ExampleTest.php | 1 |

Kegagalan: `Tests\Feature\RiwayatTest::test_riwayat_data_attributes_contain_raw_json_not_js_expression` — "window.moistureChartData harus tersedia". [SCREENSHOT: hasil php artisan test]

File yang dibaca: routes/web.php, routes/api.php, app/Http/Controllers/Admin/KelolaController.php, app/Http/Controllers/Api/AdminApiController.php, app/Http/Controllers/DashboardController.php, app/Http/Controllers/ZoneController.php, app/Http/Requests/Admin/*.php, app/Policies/DevicePolicy.php, migration 7 tabel, tests/*.

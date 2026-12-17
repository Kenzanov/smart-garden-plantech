# Firmware Smart Garden Plantech (ESP32)

Sketch Arduino untuk ESP32 yang membaca sensor kelembaban tanah, mengontrol pompa
+ servo 360°, dan mengirim telemetri ke website Plantech. Logika penyiraman berjalan
lokal di ESP32, jadi tetap bekerja meski WiFi terputus.

## 1. Pustaka yang wajib dipasang

Buka Arduino IDE → Pengelola Pustaka (Library Manager), pasang:

- **ArduinoJson** (versi 7, oleh Benoit Blanchon)
- **ESP32Servo** (oleh Patrick Madden / varon)

Pustaka bawaan ESP32 yang digunakan: `WiFi.h`, `HTTPClient.h`.

## 2. Pengaturan board (Arduino IDE)

- Papan: **ESP32 Dev Module**
- Upload Speed: 115200
- Flash Frequency: 80 MHz
- Flash Mode: QIO
- Partition Scheme: Default 4MB with spiffs (1.2MB APP/1.5MB SPIFFS)
- Core Debug Level: None
- Port: pilih port COM tempat ESP32 terdeteksi

Jika belum ada paket ESP32: Berkas → Preferensi → Tambahkan URL Manajer Papan Tambahan:
`https://raw.githubusercontent.com/espressif/arduino-esp32/gh-pages/package_esp32_index.json`
Lalu instal **esp32** via Pengelola Papan.

## 3. Konfigurasi (config.h)

Salin `config.example.h` menjadi `config.h`, lalu isi semua nilai:

| Isian | Keterangan |
|-------|------------|
| `WIFI_SSID` | Nama jaringan WiFi (SSID) |
| `WIFI_PASSWORD` | Kata sandi WiFi (kosongkan `""` kalau bebas password) |
| `SERVER_URL` | URL telemetri Plantech, contoh: `http://192.168.1.10:8000/api/device/telemetry`. Ganti `IP_SERVER` dengan IP komputer yang menjalankan `php artisan serve --host=0.0.0.0 --port=8000` |
| `DEVICE_KEY` | API key perangkat dari Plantech (`.env` → `SATRIO_DEVICE_KEY`, atau output `php artisan db:seed --class=SatrioSeeder`) |
| `RELAY_AKTIF_HIGH` | `1` kalau relay nyala pompa pada HIGH, `0` kalau pada LOW |
| `NILAI_KERING` | Nilai ADC saat sensor di udara (kering), hasil kalibrasi |
| `NILAI_BASAH` | Nilai ADC saat sensor dicelup air/basah, hasil kalibrasi |

**Penting:** `config.h` tidak di-commit ke repo (sudah tercantum di `.gitignore`) agar
password WiFi dan API key tidak tertinggal di riwayat git.

## 4. Kalibrasi sensor

1. Unggah sketch dengan nilai bawaan (`NILAI_KERING`=3000, `NILAI_BASAH`=1200).
2. Buka Serial Monitor (115200 baud), lihat nilai `Raw` pada saat:
   - sensor di udara → catat sebagai `NILAI_KERING`
   - sensor dicelup ke tanah basah / air → catat sebagai `NILAI_BASAH`
3. Masukkan kedua nilai ke `config.h`, lalu unggah ulang.

Persen kelembaban dihitung: kering (`NILAI_KERING`) = 0%, basah (`NILAI_BASAH`) = 100%.

## 5. Cara upload

1. Hubungkan ESP32 ke komputer via USB.
2. Pilih board dan port yang benar di Arduino IDE.
3. Klik tombol **Upload**.
4. Buka Serial Monitor untuk memantau log (pembacaan sensor, status pompa, respons server).

## 6. Arti kode balasan server

ESP32 menampilkan kode HTTP dan menindaklanjuti:

| Kode | Arti | Tindakan ESP32 |
|------|------|----------------|
| **201** | Berhasil — data terima, pengaturan dan perintah diterima | Perbarui ambang bawah/atas, durasi maksimum, jeda resap; jalankan perintah `pump_on` / `pump_off` kalau ada |
| **401** | API Key salah | Tampilkan pesan error, cek `DEVICE_KEY` di `config.h` |
| **422** | Payload tidak valid | Cek nama field dan tipe data body telemetri |
| **-1** | Gagal terhubung ke server | WiFi menyala tapi server tidak terjangkau; cek `SERVER_URL`, IP server, dan `php artisan serve --host=0.0.0.0 --port=8000` |

## 7. Alur kerja singkat

1. Baca sensor tiap **5 detik** (rata-rata 20 kali).
2. Logika lokal: pompa NYALA saat kelembaban < ambang bawah; pompa MATI saat kelembaban >= ambang atas atau melewati durasi maksimum; kemudian **jeda resap** sebelum siklus berikutnya.
3. Nilai ADC di luar rentang 200–4000 dianggap **sensor error**, pompa dipaksa mati.
4. Kirim telemetri ke Plantech tiap **10 detik** dan terima balasan pengaturan + perintah manual.
5. WiFi otomatis menyambung ulang jika terputus; penyiraman tetap jalan secara lokal.

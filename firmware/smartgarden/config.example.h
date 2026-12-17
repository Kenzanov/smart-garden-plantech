#ifndef CONFIG_H
#define CONFIG_H

// ============================================================
// KONFIGURASI SMART GARDEN — TEMPLATE (CONTOH)
// Salin file ini menjadi config.h, lalu isi nilai asli Anda.
// config.h sengaja tidak di-commit ke repo (lihat .gitignore).
// ============================================================

// --- WiFi ---
#define WIFI_SSID "NAMA_WIFI_ANDA"
#define WIFI_PASSWORD "PASSWORD_WIFI_ANDA"

// --- Server Plantech ---
// Ganti IP_SERVER dengan IP komputer server (gunakan 0.0.0.0 saat serve agarESP32
// dalam jaringan yang sama bisa mengakses).
#define SERVER_URL "http://IP_SERVER:8000/api/device/telemetry"

// Kunci perangkat dari Plantech (SATRIO_DEVICE_KEY di .env).
#define DEVICE_KEY "API_KEY_PERANGKAT_ANDA"

// --- Relay ---
#define RELAY_AKTIF_HIGH 1

// --- Kalibrasi sensor kelembaban tanah ---
#define NILAI_KERING 3000
#define NILAI_BASAH 1200

#endif

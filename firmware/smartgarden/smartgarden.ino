/*
 * ============================================================
 * SMART GARDEN — Penyiram Tanaman Otomatis + Kirim ke Plantech
 * ============================================================
 * Board   : ESP32 Dev Module
 * Sensor  : Capacitive Soil Moisture (AOUT -> GPIO34)
 * Relay   : 1 channel (IN -> GPIO26)
 * Servo   : 360° continuous (Signal -> GPIO27)
 *
 * Pustaka yang wajib dipasang (Library Manager Arduino IDE):
 *   - ArduinoJson   (versi 7, oleh Benoit Blanchon)
 *   - ESP32Servo    (oleh Patrick Madden / varon)
 *
 * Alur kerja:
 *   1. Baca sensor tiap 5 detik dan jalankan logika penyiraman LOKAL.
 *   2. Kirim telemetri ke Plantech tiap 10 detik (jika WiFi menyala).
 *   3. Terima ambang batas + perintah dari balasan server (polling).
 *   4. WiFi otomatis menyambung ulang jika terputus.
 * ============================================================
 */

#include <WiFi.h>
#include <HTTPClient.h>
#include <ArduinoJson.h>
#include <ESP32Servo.h>

#include "config.h"

// ==================== PIN (sama dengan kode teman) ====================
static const int PIN_SENSOR = 34;   // AOUT sensor kelembaban tanah
static const int PIN_RELAY  = 26;   // IN relay pompa air
static const int PIN_SERVO  = 27;   // Signal servo 360°

// ==================== LEVEL RELAY ====================
#if RELAY_AKTIF_HIGH
  static const uint8_t RELAY_ON  = HIGH;  // relay nyala pompa pada HIGH
  static const uint8_t RELAY_OFF = LOW;   // relay mati pompa pada LOW
#else
  static const uint8_t RELAY_ON  = LOW;   // relay nyala pompa pada LOW (aktif low)
  static const uint8_t RELAY_OFF = HIGH;  // relay mati pompa pada HIGH
#endif

// ==================== OBJEK ====================
Servo servoPenyiram;

// ==================== STATUS LOKAL ====================
enum MesinStatus {
  STATUS_IDLE,      // diam, pompa mati
  STATUS_MENYIRAM,  // pompa nyala + servo putar
  STATUS_MENYAP,    // pompa mati, menunggu jeda resap
  STATUS_ERROR      // sensor error, pompa paksa mati
};

MesinStatus statusSekarang = STATUS_IDLE;

// Nilai terupdate dari sensor (dibaca tiap 5 detik)
int    nilaiAdcTerakhir   = 0;
float  kelembabanTerakhir = 0;
bool   sensorOkTerakhir   = true;
bool   pompaNyala         = false;
bool   servoNyala         = false;

// Pengaturan dari server (nilai bawaan, akan ditimpa balasan server)
int  ambangBawah    = 40;   // %
int  ambangAtas     = 60;   // %
int  durasiMaksPompa = 30;  // detik
int  jedaResap      = 60;   // detik

// Timer (millis)
unsigned long waktuBacaSensor  = 0;
unsigned long waktuKirim       = 0;
unsigned long waktuMulaiStatus = 0;
unsigned long waktuReconnect   = 0;

bool wifiSiap = false;

// ==================== FUNGSI KONTROL HARDWARE ====================
void nyalakanPompa()  { digitalWrite(PIN_RELAY, RELAY_ON); }
void matikanPompa()   { digitalWrite(PIN_RELAY, RELAY_OFF); }
void putarServo()     { servoPenyiram.write(60); }    // 360° berputar pelan
void berhentiServo()  { servoPenyiram.write(90); }    // netral / berhenti

void paksaPompaNyala() {
  statusSekarang = STATUS_MENYIRAM;
  waktuMulaiStatus = millis();
  nyalakanPompa();
  putarServo();
  pompaNyala = true;
  servoNyala = true;
  Serial.println("[PERINTAH] pump_on diterapkan (pompa nyala).");
}

void paksaPompaMati() {
  statusSekarang = STATUS_MENYAP;
  waktuMulaiStatus = millis();
  matikanPompa();
  berhentiServo();
  pompaNyala = false;
  servoNyala = false;
  Serial.println("[PERINTAH] pump_off diterapkan (pompa mati).");
}

// ==================== BACA SENSOR ====================
// Rata-rata 20 kali pembacaan agar stabil.
void bacaSensor(int &nilaiAdc, float &kelembaban, bool &sensorOk) {
  long total = 0;
  for (int i = 0; i < 20; i++) {
    total += analogRead(PIN_SENSOR);
    delay(5);
  }
  nilaiAdc = (int)(total / 20);

  // Nilai di luar rentang valid (200 - 4000) dianggap error.
  sensorOk = (nilaiAdc >= 200 && nilaiAdc <= 4000);

  if (!sensorOk) {
    kelembaban = 0;
    return;
  }

  // Ubah ADC ke persen: kering(NILAI_KERING) = 0%, basah(NILAI_BASAH) = 100%.
  kelembaban = (float)map(nilaiAdc, NILAI_KERING, NILAI_BASAH, 0, 100);
  if (kelembaban < 0) kelembaban = 0;
  if (kelembaban > 100) kelembaban = 100;
}

// ==================== WIFI ====================
void sambungkanWiFi() {
  if (WiFi.status() == WL_CONNECTED) {
    if (!wifiSiap) {
      Serial.println("WiFi tersambung!");
      Serial.print("IP ESP32: ");
      Serial.println(WiFi.localIP());
      wifiSiap = true;
    }
    return;
  }

  // Coba menyambung ulang tiap 5 detik.
  unsigned long sekarang = millis();
  if (sekarang - waktuReconnect > 5000) {
    Serial.println("Menyambungkan ulang WiFi...");
    WiFi.reconnect();
    waktuReconnect = sekarang;
  }
  wifiSiap = false;
}

// ==================== KIRIM TELEMETRI ====================
void kirimTelemetri() {
  if (WiFi.status() != WL_CONNECTED) {
    Serial.println("WiFi belum siap, telemetri dilewati.");
    return;
  }

  HTTPClient http;
  http.setTimeout(5000);
  http.begin(SERVER_URL);
  http.addHeader("Content-Type", "application/json");
  http.addHeader("Accept", "application/json");
  http.addHeader("X-Device-Key", DEVICE_KEY);

  StaticJsonDocument<256> body;
  body["kelembaban_persen"] = kelembabanTerakhir;
  body["nilai_adc"] = nilaiAdcTerakhir;
  body["status_pompa"] = pompaNyala;
  body["status_servo"] = servoNyala;
  body["status_sensor"] = sensorOkTerakhir;

  String json;
  serializeJson(body, json);

  int kode = http.POST(json);
  Serial.print("HTTP Response: ");
  Serial.println(kode);

  if (kode == 201) {
    String balasan = http.getString();
    prosesBalasanServer(balasan);
  } else if (kode == 401) {
    Serial.println("ERROR 401: API Key (DEVICE_KEY) salah.");
  } else if (kode == 422) {
    Serial.println("ERROR 422: Payload telemetri tidak valid.");
  } else if (kode == -1) {
    Serial.println("ERROR -1: Gagal terhubung ke server (cek IP/server).");
  } else {
    Serial.print("Kode respons tak terduga: ");
    Serial.println(kode);
  }

  http.end();
}

// ==================== PROSES BALASAN SERVER ====================
void prosesBalasanServer(String &payload) {
  StaticJsonDocument<512> doc;
  DeserializationError error = deserializeJson(doc, payload);
  if (error) {
    Serial.println("Gagal parsing balasan JSON dari server.");
    return;
  }

  // Ambang batas dan pengaturan (diterima dari server / device_settings).
  if (doc.containsKey("ambang_bawah"))    ambangBawah    = doc["ambang_bawah"];
  if (doc.containsKey("ambang_atas"))     ambangAtas     = doc["ambang_atas"];
  if (doc.containsKey("durasi_maks_pompa")) durasiMaksPompa = doc["durasi_maks_pompa"];
  if (doc.containsKey("jeda_resap"))      jedaResap      = doc["jeda_resap"];

  Serial.println("Pengaturan dari server diterima:");
  Serial.print("  ambang_bawah=");    Serial.print(ambangBawah);
  Serial.print("% | ambang_atas=");    Serial.print(ambangAtas);
  Serial.print("% | durasi_maks=");    Serial.print(durasiMaksPompa);
  Serial.print("s | jeda_resap=");     Serial.print(jedaResap);
  Serial.println("s");

  // Perintah manual dari server (pump_on / pump_off).
  if (doc.containsKey("perintah")) {
    JsonObject perintah = doc["perintah"];
    const char *aksi = perintah["aksi"] | "";
    unsigned long idPerintah = perintah["id_command"] | 0;
    Serial.print("Perintah server: ");
    Serial.print(aksi);
    Serial.print(" (ID: ");
    Serial.print(idPerintah);
    Serial.println(")");

    if (strcmp(aksi, "pump_on") == 0) {
      paksaPompaNyala();
    } else if (strcmp(aksi, "pump_off") == 0) {
      paksaPompaMati();
    }
  }
}

// ==================== LOGIKA PENYIRAMAN LOKAL ====================
// Berjalan tiap 5 detik, tidak tergantung WiFi.
void jalankanLogikaPenyiraman(float kelembaban, bool sensorOk) {
  unsigned long sekarang = millis();
  unsigned long durasiStatus = (sekarang - waktuMulaiStatus) / 1000;

  switch (statusSekarang) {
    case STATUS_IDLE:
      matikanPompa();
      berhentiServo();
      pompaNyala = false;
      servoNyala = false;

      if (!sensorOk) {
        statusSekarang = STATUS_ERROR;
        waktuMulaiStatus = sekarang;
        break;
      }

      if (kelembaban < ambangBawah) {
        paksaPompaNyala();
      }
      break;

    case STATUS_MENYIRAM:
      nyalakanPompa();
      putarServo();
      pompaNyala = true;
      servoNyala = true;

      if (!sensorOk) {
        statusSekarang = STATUS_ERROR;
        waktuMulaiStatus = sekarang;
        matikanPompa();
        berhentiServo();
        pompaNyala = false;
        servoNyala = false;
        break;
      }

      // Pompa mati saat kelembaban >= ambang atas atau melewati durasi maksimum.
      if (kelembaban >= ambangAtas || durasiStatus >= durasiMaksPompa) {
        paksaPompaMati();
      }
      break;

    case STATUS_MENYAP:
      matikanPompa();
      berhentiServo();
      pompaNyala = false;
      servoNyala = false;

      if (!sensorOk) {
        statusSekarang = STATUS_ERROR;
        waktuMulaiStatus = sekarang;
        break;
      }

      if (durasiStatus >= jedaResap) {
        statusSekarang = STATUS_IDLE;
        waktuMulaiStatus = sekarang;
      }
      break;

    case STATUS_ERROR:
      matikanPompa();
      berhentiServo();
      pompaNyala = false;
      servoNyala = false;

      if (sensorOk) {
        statusSekarang = STATUS_IDLE;
        waktuMulaiStatus = sekarang;
        Serial.println("[STATUS] Sensor kembali normal, kembali ke IDLE.");
      }
      break;
  }
}

// ==================== SETUP ====================
void setup() {
  Serial.begin(115200);
  delay(1000);

  analogReadResolution(12);   // ADC 12-bit (0-4095)

  pinMode(PIN_RELAY, OUTPUT);
  matikanPompa();

  servoPenyiram.attach(PIN_SERVO);
  berhentiServo();

  Serial.println("=== Smart Garden Plantech — dimulai ===");

  WiFi.begin(WIFI_SSID, WIFI_PASSWORD);
  Serial.print("Menyambung ke WiFi: ");
  Serial.println(WIFI_SSID);

  waktuMulaiStatus = millis();
  waktuBacaSensor  = millis();
  waktuKirim       = millis();
}

// ==================== LOOP ====================
void loop() {
  unsigned long sekarang = millis();

  sambungkanWiFi();

  // --- 1. Baca sensor tiap 5 detik ---
  if (sekarang - waktuBacaSensor >= 5000) {
    waktuBacaSensor = sekarang;

    bacaSensor(nilaiAdcTerakhir, kelembabanTerakhir, sensorOkTerakhir);

    jalankanLogikaPenyiraman(kelembabanTerakhir, sensorOkTerakhir);

    Serial.print("Raw: ");
    Serial.print(nilaiAdcTerakhir);
    Serial.print(" | Kelembaban: ");
    Serial.print(kelembabanTerakhir);
    Serial.print("% | Pompa: ");
    Serial.print(pompaNyala ? "ON" : "OFF");
    Serial.print(" | Servo: ");
    Serial.print(servoNyala ? "PUTAR" : "BERHENTI");
    Serial.print(" | Sensor: ");
    Serial.println(sensorOkTerakhir ? "OK" : "ERROR");
  }

  // --- 2. Kirim telemetri tiap 10 detik ---
  if (sekarang - waktuKirim >= 10000) {
    waktuKirim = sekarang;
    kirimTelemetri();
  }
}

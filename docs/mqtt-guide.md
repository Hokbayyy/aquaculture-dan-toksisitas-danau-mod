# Panduan Arsitektur & Komunikasi MQTT — AquaSmart Monitor

Dokumen ini menjelaskan arsitektur komunikasi telemetri sensor berbasis **MQTT** (Message Queuing Telemetry Transport) yang menggantikan HTTP REST API untuk efisiensi daya, latensi rendah, dan throughput tinggi pada mikrokontroler IoT (ESP32 / Heltec WiFi LoRa 32 V3).

---

## 1. Topik MQTT (MQTT Topics)

Sistem AquaSmart Monitor mendengarkan dua skema topik:

| Topik | Deskripsi | Arah | Format Payload |
|---|---|---|---|
| `toksisitas/sensor-data` | Topik umum terpadu | ESP32 ➔ Server | JSON (wajib `device_code`) |
| `toksisitas/devices/{device_code}/telemetry` | Topik individual per-perangkat (Heltec LoRa Gateway) | ESP32 ➔ Server | JSON |
| `toksisitas/devices/{device_code}/status` | Topik status koneksi LWT gateway (`online` / `offline`) | ESP32 ➔ Server | String (`online`/`offline`) |
| `toksisitas/devices/{device_code}/command` | Topik perintah/kontrol ke mikrokontroler (opsional) | Server ➔ ESP32 | JSON |

---

## 2. Format Payload Telemetri (JSON)

Setiap 15 detik (atau interval yang ditentukan), mikrokontroler mem-publish data 7 parameter sensor ke broker:

```json
{
  "device_code": "DEV-9TQZXJVL",
  "env_temperature": 0.00,
  "water_temperature": 26.50,
  "ph": 7.20,
  "dissolved_oxygen": 6.80,
  "turbidity_ntu": 12.40,
  "ec_s_m": 320,
  "tds_ppm": 160,
  "tds_ec_mod": 158,
  "orp_mv": 280.00,
  "risk_level": 0.00
}
```

### Parameter Sensor:
- **`device_code`**: Kode unik perangkat (sesuai yang terdaftar di Web Dashboard).
- **`water_temperature`**: Suhu air (°C) dari sensor DS18B20.
- **`ph`**: Derajat keasaman air (pH) dari sensor analog ADS1115.
- **`dissolved_oxygen`**: Oksigen terlarut (mg/L).
- **`turbidity_ntu`**: Kekeruhan air (NTU).
- **`ec_s_m`**: Konduktivitas listrik (µS/cm).
- **`tds_ppm`**: Total Dissolved Solids dari modul standalone (ppm).
- **`tds_ec_mod`**: TDS hasil konversi modul EC (ppm).
- **`orp_mv`**: Potensial Redoks (mV).

---

## 3. Konfigurasi Broker MQTT di Laravel

Pengaturan ada di file `.env` dan `config/mqtt.php`:

```dotenv
MQTT_HOST=broker.example.com
MQTT_PORT=1883
MQTT_USE_TLS=false
MQTT_TLS_VERIFY_PEER=true
MQTT_CLIENT_ID=aquasmart-server
MQTT_USERNAME=
MQTT_PASSWORD=
MQTT_TOPIC_TELEMETRY=toksisitas/sensor-data
MQTT_TOPIC_DEVICE_WILDCARD=toksisitas/devices/+/telemetry
MQTT_TOPIC_STATUS_WILDCARD=toksisitas/devices/+/status
```

> **Catatan Firmware (`firmware/lora_gateway/LORA_GATEWAY_MQTT.ino` & `firmware/heltec_master/HELTEC_MASTER.ino`):** Pastikan `MQTT_HOST`, `MQTT_PORT`, `MQTT_USE_TLS`, `MQTT_USER`, dan `MQTT_PASS` pada kode ESP32 sesuai dengan broker produksi yang sama dengan `.env`, serta `DEVICE_CODE` (`DEV-9TQZXJVL`) sudah didaftarkan di menu **Perangkat** pada Web Dashboard.

---

## 4. Menjalankan MQTT Subscriber Daemon

Jalankan perintah Artisan berikut di terminal server (atau melalui [deploy/supervisor-aquasmart.conf](../deploy/supervisor-aquasmart.conf) di produksi) untuk mendengarkan data dari perangkat:

```bash
php artisan mqtt:subscribe
```

Perintah ini akan:
1. Terhubung ke broker MQTT (mendukung TLS dan auto-reconnect otomatis jika broker terputus).
2. Melakukan subscribe ke topik `toksisitas/sensor-data`, `toksisitas/devices/+/telemetry`, dan status gateway `toksisitas/devices/+/status`.
3. Menormalisasi nilai error sensor (`-999` / `null`), menerapkan kalibrasi aktif perangkat, dan menghitung skor `risk_level` / WQI otomatis.
4. Menyimpan data ke tabel `sensor_readings` dan `water_quality_readings`.
5. Menyiarkan pembaruan real-time ke browser via Laravel Reverb WebSockets.

---

## 5. Simulasi Pengujian Tanpa Hardware (Testing Tool)

Anda dapat menguji apakah server menerima data MQTT dengan menjalankan perintah pengujian:

```bash
# Kirim 1 pesan simulasi untuk perangkat pertama
php artisan mqtt:publish-test

# Kirim 5 pesan dengan jeda 2 detik untuk perangkat tertentu
php artisan mqtt:publish-test DEV-9TQZXJVL --count=5 --delay=2
```

---

## 6. Real-Time WebSockets Menggunakan Laravel Reverb

Sistem mengintegrasikan **Laravel Reverb** sebagai broker WebSocket real-time bawaan Laravel, sehingga browser pengguna langsung terbarui tanpa perlu refresh halaman saat data MQTT masuk.

### Alur Data End-to-End:
```text
[ESP32 / Heltec] ──(MQTT :1883)──> [Mosquitto Broker]
                                           │
                                  (php artisan mqtt:subscribe)
                                           ▼
                            [TelemetryIngestionService]
                                           │
                       (Event: TelemetryReceived via ShouldBroadcastNow)
                                           ▼
                                 [Laravel Reverb :8080]
                                           │
                                  (WebSocket wss://)
                                           ▼
                            [Browser Client (Laravel Echo)]
                     ├── Live Metric Cards (Suhu, pH, DO, dll)
                     ├── Live Chart.js (Penambahan titik data otomatis)
                     ├── Live Status Badge (Online / Standby)
                     └── AquaSmart Audio Siren & Emergency Alerts
```

### Cara Menjalankan Layanan Real-Time:
Buka 3 terminal terpisah saat menjalankan pengujian atau produksi lokal:

1. **Terminal 1: Laravel Web Server**
   ```bash
   php artisan serve
   ```
2. **Terminal 2: Laravel Reverb WebSocket Server**
   ```bash
   php artisan reverb:start
   ```
3. **Terminal 3: MQTT Subscriber Daemon**
   ```bash
   php artisan mqtt:subscribe
   ```

### Kanal WebSocket yang Digunakan:
- **`telemetry.device.{deviceId}`**: Kanal publik untuk halaman detail perangkat (`devices/show`), memperbarui 8 kartu metrik, 8 grafik tren Chart.js, dan tabel riwayat log sensor secara langsung.
- **`telemetry.user.{userId}`**: Kanal publik untuk dashboard utama (`user/dashboard`) dan daftar perangkat (`devices/index`), memperbarui kartu perangkat, status online/standby, dan memicu alarm suara darurat jika kualitas air kritis.


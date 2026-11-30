# Panduan Arsitektur & Komunikasi MQTT — AquaSmart Monitor

Dokumen ini menjelaskan arsitektur komunikasi telemetri sensor berbasis **MQTT** (Message Queuing Telemetry Transport) yang menggantikan HTTP REST API untuk efisiensi daya, latensi rendah, dan throughput tinggi pada mikrokontroler IoT (ESP32 / Heltec WiFi LoRa 32 V3).

---

## 1. Topik MQTT (MQTT Topics)

Sistem AquaSmart Monitor mendengarkan dua skema topik:

| Topik | Deskripsi | Arah | Format Payload |
|---|---|---|---|
| `toksisitas/sensor-data` | Topik umum terpadu | ESP32 ➔ Server | JSON (wajib `device_code`) |
| `toksisitas/devices/{device_code}/telemetry` | Topik individual per-perangkat | ESP32 ➔ Server | JSON |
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
MQTT_HOST=127.0.0.1
MQTT_PORT=1883
MQTT_CLIENT_ID=aquasmart-server
MQTT_USERNAME=
MQTT_PASSWORD=
MQTT_TOPIC_TELEMETRY=toksisitas/sensor-data
MQTT_TOPIC_DEVICE_WILDCARD=toksisitas/devices/+/telemetry
```

> **Catatan Broker Publik:** Untuk pengujian cepat tanpa menginstal Mosquitto lokal, Anda dapat mengatur `MQTT_HOST=broker.emqx.io` di file `.env` baik di Laravel maupun di firmware ESP32.

---

## 4. Menjalankan MQTT Subscriber Daemon

Jalankan perintah Artisan berikut di terminal server untuk mendengarkan data dari perangkat:

```bash
php artisan mqtt:subscribe
```

Perintah ini akan:
1. Terhubung ke broker MQTT.
2. Melakukan subscribe ke topik `toksisitas/sensor-data` dan `toksisitas/devices/+/telemetry`.
3. Menerapkan kalibrasi sensor otomatis sesuai profil kalibrasi aktif perangkat.
4. Menyimpan data ke tabel `sensor_readings` dan `water_quality_readings`.
5. Menghitung Water Quality Index (WQI) dan mencetak status ke terminal secara real-time.

---

## 5. Simulasi Pengujian Tanpa Hardware (Testing Tool)

Anda dapat menguji apakah server menerima data MQTT dengan menjalankan perintah pengujian:

```bash
# Kirim 1 pesan simulasi untuk perangkat pertama
php artisan mqtt:publish-test

# Kirim 5 pesan dengan jeda 2 detik untuk perangkat tertentu
php artisan mqtt:publish-test DEV-9TQZXJVL --count=5 --delay=2
```

/*
 * ============================================================================
 * LAKE ECOMONITOR - LORA GATEWAY (MQTT)
 * ============================================================================
 * Board   : Heltec WiFi LoRa 32 V3
 * Library : RadioLib 8.0.0, PubSubClient (Nick O'Leary)
 *
 * RECEIVER:
 * LoRa -> LittleFS Queue -> MQTT broker
 *
 * Pastikan MQTT_HOST, MQTT_PORT, MQTT_USE_TLS, MQTT_USER, MQTT_PASS sesuai
 * dengan konfigurasi broker MQTT di file .env server Laravel produksi.
 * ============================================================================
 */

#include <Arduino.h>
#include <WiFi.h>
#include <WiFiClientSecure.h>
#include <PubSubClient.h>
#include <SPI.h>
#include <time.h>
#include <RadioLib.h>
#include <LittleFS.h>
#include <math.h>

// ===================== WIFI =====================

const char* WIFI_SSID = "yehe";
const char* WIFI_PASSWORD = "kiel1234";

// ===================== MQTT =====================

const char*    MQTT_HOST     = "broker.example.com";   // GANTI dengan host broker produksi (samakan dengan MQTT_HOST di .env)
const uint16_t MQTT_PORT     = 1883;                   // 8883 jika TLS
const bool     MQTT_USE_TLS  = false;
const char*    MQTT_USER     = "";                     // kosongkan jika tanpa auth
const char*    MQTT_PASS     = "";

const char* DEVICE_CODE = "DEV-9TQZXJVL";

// Cocok dengan MQTT_TOPIC_DEVICE_WILDCARD di server: toksisitas/devices/+/telemetry
const char* MQTT_TOPIC_DATA   = "toksisitas/devices/DEV-9TQZXJVL/telemetry";
const char* MQTT_TOPIC_STATUS = "toksisitas/devices/DEV-9TQZXJVL/status";
const char* MQTT_CLIENT_ID    = "lake-gateway-DEV-9TQZXJVL";

const unsigned long MQTT_RETRY_INTERVAL = 5000;
unsigned long lastMqttTry = 0;

WiFiClient plainClient;
WiFiClientSecure secureClient;
PubSubClient mqtt;

// ===================== LORA =====================

#define LORA_NSS   8
#define LORA_SCK   9
#define LORA_MOSI  10
#define LORA_MISO  11
#define LORA_RST   12
#define LORA_BUSY  13
#define LORA_DIO1  14

SX1262 radio = new Module(
    LORA_NSS,
    LORA_DIO1,
    LORA_RST,
    LORA_BUSY
);

bool loraReady = false;
volatile bool packetReceived = false;

// ===================== QUEUE =====================

#define QUEUE_FILE "/queue.csv"
#define TEMP_FILE  "/queue.tmp"
#define STATE_FILE "/sequence.txt"

#define MAX_QUEUE_BYTES (512 * 1024)

uint32_t queueCount = 0;

uint32_t totalPackets = 0;
uint32_t duplicatePackets = 0;
uint32_t invalidPackets = 0;
uint32_t droppedPackets = 0;

uint32_t lastNodeId = 0;
uint32_t lastSeq = 0;
bool hasSequence = false;

// ===================== SENSOR DATA =====================

struct SensorData {
    uint32_t nodeId;
    uint32_t seq;

    float suhuC;
    float ph;
    float dissolvedOxygen;

    float turbidityNTU;
    float turbidityVoltage;

    float ec;
    float tdsStandalone;
    float tdsEC;

    float orp;

    long previousRTT;

    int16_t rssi;
    float snr;

    char timestamp[32];
};

// ===================== TIMER =====================

unsigned long lastWiFiTry = 0;
unsigned long lastSendTry = 0;

const unsigned long WIFI_RETRY_INTERVAL = 20000;
const unsigned long WIFI_CONNECT_TIMEOUT = 15000;
bool wifiWasConnected = false;
const unsigned long SEND_RETRY_INTERVAL = 300;
const unsigned long FAIL_RETRY_START = 3000;

unsigned long retryDelay = SEND_RETRY_INTERVAL;
const unsigned long MAX_RETRY_DELAY = 60000;

// ===================== CALLBACK =====================

void IRAM_ATTR onPacketReceived() {
    packetReceived = true;
}

// ===================== TIMESTAMP =====================

void getTimestamp(char* buffer, size_t length) {
    struct tm ti;

    if (getLocalTime(&ti, 50)) {
        strftime(buffer, length, "%Y-%m-%dT%H:%M:%S+07:00", &ti);
    } else {
        snprintf(buffer, length, "uptime-%lu", millis());
    }
}

// ===================== PARSE PAYLOAD =====================

bool parsePayload(const String& payload, SensorData& d) {
    unsigned long node = 0;
    unsigned long seq = 0;
    long rtt = 0;

    int count = sscanf(
        payload.c_str(),
        "%lu,%lu,%f,%f,%f,%f,%f,%f,%f,%f,%f,%ld",
        &node, &seq,
        &d.suhuC, &d.ph, &d.dissolvedOxygen,
        &d.turbidityNTU, &d.turbidityVoltage,
        &d.ec, &d.tdsStandalone, &d.tdsEC,
        &d.orp, &rtt
    );

    if (count != 12 || seq == 0) {
        return false;
    }

    float values[] = {
        d.suhuC, d.ph, d.dissolvedOxygen,
        d.turbidityNTU, d.turbidityVoltage,
        d.ec, d.tdsStandalone, d.tdsEC, d.orp
    };

    for (int i = 0; i < 9; i++) {
        if (!isfinite(values[i])) {
            return false;
        }
    }

    d.nodeId = (uint32_t)node;
    d.seq = (uint32_t)seq;
    d.previousRTT = rtt;

    return true;
}

// ===================== LOAD SEQUENCE =====================

void loadSequenceState() {
    if (!LittleFS.exists(STATE_FILE)) return;

    File file = LittleFS.open(STATE_FILE, "r");
    if (!file) return;

    uint32_t node = 0;
    uint32_t seq = 0;

    if (sscanf(file.readString().c_str(), "%lu,%lu", (unsigned long*)&node, (unsigned long*)&seq) == 2) {
        lastNodeId = node;
        lastSeq = seq;
        hasSequence = true;
    }

    file.close();
}

// ===================== SAVE SEQUENCE =====================

bool saveSequenceState(uint32_t node, uint32_t seq) {
    File file = LittleFS.open(STATE_FILE, "w");
    if (!file) return false;

    file.printf("%lu,%lu\n", (unsigned long)node, (unsigned long)seq);
    file.flush();
    file.close();

    return true;
}

// ===================== QUEUE COUNT =====================

void refreshQueueCount() {
    queueCount = 0;
    if (!LittleFS.exists(QUEUE_FILE)) return;

    File file = LittleFS.open(QUEUE_FILE, "r");
    if (!file) return;

    while (file.available()) {
        String line = file.readStringUntil('\n');
        if (line.length() > 5) {
            queueCount++;
        }
    }

    file.close();
}

// ===================== QUEUE DUPLICATE =====================

bool isDuplicate(const SensorData& d) {
    return hasSequence && d.nodeId == lastNodeId && d.seq == lastSeq;
}

// ===================== QUEUE SPACE CHECK =====================

bool queueHasSpace() {
    size_t used = LittleFS.usedBytes();
    size_t total = LittleFS.totalBytes();
    return used < MAX_QUEUE_BYTES && (total - used) > 4096;
}

// ===================== SAVE QUEUE =====================

bool enqueueData(const SensorData& d) {
    if (!queueHasSpace()) {
        Serial.println("[QUEUE] Penyimpanan hampir penuh!");
        droppedPackets++;
        return false;
    }

    File file = LittleFS.open(QUEUE_FILE, "a");
    if (!file) {
        Serial.println("[QUEUE] Gagal membuka file antrean!");
        return false;
    }

    file.printf(
        "%lu,%lu,%.2f,%.2f,%.2f,%.2f,%.3f,%.2f,%.2f,%.2f,%.2f,%ld\n",
        (unsigned long)d.nodeId, (unsigned long)d.seq,
        d.suhuC, d.ph, d.dissolvedOxygen,
        d.turbidityNTU, d.turbidityVoltage,
        d.ec, d.tdsStandalone, d.tdsEC,
        d.orp, d.previousRTT
    );

    file.flush();
    bool saved = file.getWriteError() == false;
    file.close();

    if (!saved) {
        Serial.println("[QUEUE] Gagal menulis data!");
        return false;
    }

    if (!saveSequenceState(d.nodeId, d.seq)) {
        Serial.println("[QUEUE] Gagal menyimpan sequence!");
        return false;
    }

    lastNodeId = d.nodeId;
    lastSeq = d.seq;
    hasSequence = true;

    refreshQueueCount();
    Serial.printf("[QUEUE] Data tersimpan permanen. Total: %lu\n", (unsigned long)queueCount);
    return true;
}

// ===================== READ QUEUE FRONT =====================

bool readQueueFront(SensorData& d) {
    if (!LittleFS.exists(QUEUE_FILE)) return false;

    File file = LittleFS.open(QUEUE_FILE, "r");
    if (!file) return false;

    String line = file.readStringUntil('\n');
    file.close();

    if (line.length() < 5) return false;
    return parsePayload(line, d);
}

// ===================== REMOVE QUEUE FRONT =====================

bool dequeueData() {
    if (!LittleFS.exists(QUEUE_FILE)) return false;

    File source = LittleFS.open(QUEUE_FILE, "r");
    if (!source) return false;

    File target = LittleFS.open(TEMP_FILE, "w");
    if (!target) {
        source.close();
        return false;
    }

    source.readStringUntil('\n');

    while (source.available()) {
        String line = source.readStringUntil('\n');
        if (line.length() > 0) {
            target.println(line);
        }
    }

    target.flush();
    bool writeOK = target.getWriteError() == false;
    source.close();
    target.close();

    if (!writeOK) {
        LittleFS.remove(TEMP_FILE);
        return false;
    }

    LittleFS.remove(QUEUE_FILE);

    if (!LittleFS.rename(TEMP_FILE, QUEUE_FILE)) {
        Serial.println("[QUEUE] Gagal mengganti file antrean!");
        return false;
    }

    refreshQueueCount();
    return true;
}

// ===================== WIFI =====================

const char* wifiStatusStr(wl_status_t s) {
    switch (s) {
        case WL_IDLE_STATUS:     return "IDLE";
        case WL_NO_SSID_AVAIL:   return "SSID TIDAK DITEMUKAN";
        case WL_CONNECTED:       return "TERHUBUNG";
        case WL_CONNECT_FAILED:  return "GAGAL (password salah?)";
        case WL_CONNECTION_LOST: return "KONEKSI HILANG";
        case WL_DISCONNECTED:    return "TERPUTUS";
        default:                 return "UNKNOWN";
    }
}

void printWiFiConnected() {
    Serial.printf("[WIFI] TERHUBUNG! IP: %s  RSSI: %d dBm\n", WiFi.localIP().toString().c_str(), WiFi.RSSI());
}

bool connectWiFiBlocking() {
    Serial.printf("[WIFI] Nyambung ke \"%s\"", WIFI_SSID);

    WiFi.disconnect(true);
    delay(100);
    WiFi.begin(WIFI_SSID, WIFI_PASSWORD);

    unsigned long start = millis();
    while (WiFi.status() != WL_CONNECTED && millis() - start < WIFI_CONNECT_TIMEOUT) {
        Serial.print(".");
        delay(250);
    }
    Serial.println();

    if (WiFi.status() == WL_CONNECTED) {
        printWiFiConnected();
        wifiWasConnected = true;
        return true;
    }

    Serial.printf("[WIFI] GAGAL. Status: %s\n", wifiStatusStr(WiFi.status()));
    return false;
}

void maintainWiFi() {
    if (WiFi.status() == WL_CONNECTED) {
        if (!wifiWasConnected) {
            wifiWasConnected = true;
            printWiFiConnected();
        }
        return;
    }

    if (wifiWasConnected) {
        wifiWasConnected = false;
        Serial.println("[WIFI] Koneksi terputus.");
        lastWiFiTry = millis();
    }

    unsigned long now = millis();
    if (now - lastWiFiTry < WIFI_RETRY_INTERVAL) return;
    lastWiFiTry = now;

    Serial.printf("[WIFI] Belum terhubung (%s), reconnect...\n", wifiStatusStr(WiFi.status()));
    WiFi.disconnect();
    delay(100);
    WiFi.begin(WIFI_SSID, WIFI_PASSWORD);
}

// ===================== MQTT CONNECTION =====================

bool mqttConnectNow() {
    if (WiFi.status() != WL_CONNECTED) return false;

    Serial.printf("[MQTT] Menyambung ke %s:%u ... ", MQTT_HOST, (unsigned)MQTT_PORT);

    bool ok;
    if (strlen(MQTT_USER) > 0) {
        ok = mqtt.connect(MQTT_CLIENT_ID, MQTT_USER, MQTT_PASS, MQTT_TOPIC_STATUS, 1, true, "offline");
    } else {
        ok = mqtt.connect(MQTT_CLIENT_ID, MQTT_TOPIC_STATUS, 1, true, "offline");
    }

    if (ok) {
        Serial.println("OK");
        mqtt.publish(MQTT_TOPIC_STATUS, "online", true);
    } else {
        Serial.printf("GAGAL (rc=%d)\n", mqtt.state());
    }

    return ok;
}

void maintainMQTT() {
    if (WiFi.status() != WL_CONNECTED) return;

    if (mqtt.connected()) {
        mqtt.loop();
        return;
    }

    unsigned long now = millis();
    if (now - lastMqttTry < MQTT_RETRY_INTERVAL) return;
    lastMqttTry = now;

    mqttConnectNow();
}

// ===================== CREATE JSON =====================

static void fmtJson(char* out, size_t n, float v) {
    if (!isfinite(v) || fabsf(v + 999.0f) < 0.005f) {
        snprintf(out, n, "null");
    } else {
        snprintf(out, n, "%.2f", v);
    }
}

void createJSON(const SensorData& d, char* json, size_t jsonSize) {
    char t[16], ph[16], dox[16], ntu[16];
    char ec[16], tds[16], tdsEc[16], orp[16];

    fmtJson(t,     sizeof(t),     d.suhuC);
    fmtJson(ph,    sizeof(ph),    d.ph);
    fmtJson(dox,   sizeof(dox),   d.dissolvedOxygen);
    fmtJson(ntu,   sizeof(ntu),   d.turbidityNTU);
    fmtJson(ec,    sizeof(ec),    d.ec);
    fmtJson(tds,   sizeof(tds),   d.tdsStandalone);
    fmtJson(tdsEc, sizeof(tdsEc), d.tdsEC);
    fmtJson(orp,   sizeof(orp),   d.orp);

    snprintf(
        json,
        jsonSize,
        "{"
        "\"device_code\":\"%s\","
        "\"env_temperature\":0.00,"
        "\"water_temperature\":%s,"
        "\"ph\":%s,"
        "\"dissolved_oxygen\":%s,"
        "\"turbidity_ntu\":%s,"
        "\"ec_s_m\":%s,"
        "\"tds_ppm\":%s,"
        "\"tds_ec_mod\":%s,"
        "\"orp_mv\":%s,"
        "\"risk_level\":0.00"
        "}",
        DEVICE_CODE, t, ph, dox, ntu, ec, tds, tdsEc, orp
    );
}

// ===================== SEND VIA MQTT =====================

bool sendToMqtt(const SensorData& d) {
    if (WiFi.status() != WL_CONNECTED) {
        Serial.println("[MQTT] WiFi belum terhubung.");
        return false;
    }

    if (!mqtt.connected()) {
        lastMqttTry = millis();
        if (!mqttConnectNow()) return false;
    }

    char payload[512];
    createJSON(d, payload, sizeof(payload));

    Serial.println("[MQTT] Mengirim data...");
    Serial.println(payload);

    unsigned long t0 = millis();
    bool success = mqtt.publish(MQTT_TOPIC_DATA, (const uint8_t*)payload, strlen(payload), false);

    if (success) {
        mqtt.loop();
        Serial.printf("[MQTT] BERHASIL publish (%lu ms)\n", millis() - t0);
    } else {
        Serial.printf("[MQTT] GAGAL publish (state=%d)\n", mqtt.state());
        mqtt.disconnect();
    }

    return success;
}

// ===================== QUEUE PROCESS =====================

void processQueue() {
    if (queueCount == 0 || WiFi.status() != WL_CONNECTED) return;

    unsigned long now = millis();
    if (now - lastSendTry < retryDelay) return;
    lastSendTry = now;

    SensorData data;
    if (!readQueueFront(data)) {
        Serial.println("[QUEUE] Data antrean tidak bisa dibaca.");
        return;
    }

    if (sendToMqtt(data)) {
        if (dequeueData()) {
            Serial.printf("[QUEUE] SEQ %lu selesai dikirim dan dihapus.\n", (unsigned long)data.seq);
            retryDelay = SEND_RETRY_INTERVAL;
            Serial.printf("[QUEUE] Sisa data: %lu\n", (unsigned long)queueCount);
        } else {
            Serial.println("[QUEUE] Data terkirim tetapi penghapusan antrean gagal.");
        }
    } else {
        Serial.println("[QUEUE] Data dipertahankan. Akan dikirim ulang.");
        retryDelay = (retryDelay < FAIL_RETRY_START) ? FAIL_RETRY_START : retryDelay * 2;
        if (retryDelay > MAX_RETRY_DELAY) retryDelay = MAX_RETRY_DELAY;
        Serial.printf("[QUEUE] Retry berikutnya dalam %lu detik.\n", retryDelay / 1000);
    }
}

// ===================== ACK =====================

void sendACK(uint32_t seq) {
    char ack[32];
    snprintf(ack, sizeof(ack), "ACK,%lu", (unsigned long)seq);

    int state = radio.transmit(ack);
    if (state == RADIOLIB_ERR_NONE) {
        Serial.printf("[ACK] Terkirim: %s\n", ack);
    } else {
        Serial.printf("[ACK] Gagal: %d\n", state);
    }

    packetReceived = false;
    radio.startReceive();
}

// ===================== PRINT DATA =====================

void printData(const SensorData& d) {
    Serial.println("\n========== LORA GATEWAY ==========");
    Serial.printf("Device: %s\n", DEVICE_CODE);
    Serial.printf("Node ID: %lu\n", (unsigned long)d.nodeId);
    Serial.printf("SEQ: %lu\n", (unsigned long)d.seq);
    Serial.printf("Suhu: %.2f C\n", d.suhuC);
    Serial.printf("pH: %.2f\n", d.ph);
    Serial.printf("DO: %.2f mg/L\n", d.dissolvedOxygen);
    Serial.printf("Turbidity: %.2f NTU\n", d.turbidityNTU);
    Serial.printf("Turbidity V: %.3f V\n", d.turbidityVoltage);
    Serial.printf("EC: %.2f uS/cm\n", d.ec);
    Serial.printf("TDS Standalone: %.2f ppm\n", d.tdsStandalone);
    Serial.printf("TDS EC: %.2f ppm\n", d.tdsEC);
    Serial.printf("ORP: %.2f mV\n", d.orp);
    Serial.printf("RSSI: %d dBm\n", d.rssi);
    Serial.printf("SNR: %.1f dB\n", d.snr);
    Serial.printf("RTT: %ld ms\n", d.previousRTT);
    Serial.printf("Queue: %lu\n", (unsigned long)queueCount);
    Serial.println("==================================");
}

// ===================== PROCESS LORA PACKET =====================

void processPacket(String payload) {
    SensorData incoming = {};

    if (!parsePayload(payload, incoming)) {
        invalidPackets++;
        Serial.println("[LORA] Paket tidak valid.");
        radio.startReceive();
        return;
    }

    incoming.rssi = radio.getRSSI();
    incoming.snr = radio.getSNR();
    getTimestamp(incoming.timestamp, sizeof(incoming.timestamp));

    if (isDuplicate(incoming)) {
        duplicatePackets++;
        Serial.println("[LORA] Paket duplikat. ACK tetap dikirim.");
        sendACK(incoming.seq);
        return;
    }

    if (WiFi.status() == WL_CONNECTED) {
        printData(incoming);
        bool spaceOK = queueHasSpace();

        if (spaceOK) sendACK(incoming.seq);

        if (sendToMqtt(incoming)) {
            if (!spaceOK) sendACK(incoming.seq);
            saveSequenceState(incoming.nodeId, incoming.seq);
            lastNodeId = incoming.nodeId;
            lastSeq = incoming.seq;
            hasSequence = true;
            totalPackets++;
            lastSendTry = millis();
            Serial.println("[LIVE] Terkirim langsung via MQTT.");
            return;
        }

        if (!spaceOK) {
            Serial.println("[LIVE] Publish gagal & storage penuh. ACK tidak dikirim.");
            radio.startReceive();
            return;
        }

        Serial.println("[LIVE] Gagal kirim, simpan ke antrean.");
        if (enqueueData(incoming)) totalPackets++;
        return;
    }

    if (!enqueueData(incoming)) {
        Serial.println("[LORA] Penyimpanan gagal. ACK tidak dikirim.");
        radio.startReceive();
        return;
    }

    totalPackets++;
    printData(incoming);
    sendACK(incoming.seq);
}

// ===================== INIT LORA =====================

void initLoRa() {
    SPI.begin(LORA_SCK, LORA_MISO, LORA_MOSI, LORA_NSS);
    radio.tcxoVoltage = RadioLibTCXOVoltage_t::Voltage1V8;

    ConfigLoRa_t config;
    config.frequency = RADIOLIB_UNIT_MEGA(921);
    config.bandwidth = RADIOLIB_UNIT_KILO(125);
    config.spreadingFactor = 9;
    config.codingRate = 7;
    config.syncWord = RADIOLIB_LORA_SYNC_WORD_PRIVATE;
    config.power = 14;
    config.preambleLength = 8;

    int state = radio.begin(config);

    if (state == RADIOLIB_ERR_NONE) {
        radio.setDio2AsRfSwitch(true);
        radio.setDio1Action(onPacketReceived);
        radio.startReceive();
        loraReady = true;
        Serial.println("[LORA] Gateway siap.");
    } else {
        Serial.printf("[LORA] Init gagal: %d\n", state);
        loraReady = false;
    }
}

// ===================== SETUP =====================

void setup() {
    Serial.begin(115200);
    delay(1000);

    Serial.println("\n==================================");
    Serial.println(" LAKE MONITORING GATEWAY");
    Serial.println(" LORA + LITTLEFS + MQTT");
    Serial.println("==================================");

    if (!LittleFS.begin(false)) {
        Serial.println("[FS] Gagal mount LittleFS.");
        Serial.println("[FS] Partisi rusak/belum diformat, memformat...");
        if (!LittleFS.format() || !LittleFS.begin(false)) {
            Serial.println("[FS] Format gagal. Cek partisi flash.");
            while (true) delay(1000);
        }
    }

    Serial.println("[FS] LittleFS berhasil di-mount.");
    refreshQueueCount();
    loadSequenceState();
    Serial.printf("[QUEUE] Data tersimpan: %lu\n", (unsigned long)queueCount);

    WiFi.mode(WIFI_STA);
    WiFi.setAutoReconnect(true);
    connectWiFiBlocking();
    lastWiFiTry = millis();

    if (MQTT_USE_TLS) {
        secureClient.setInsecure();
        mqtt.setClient(secureClient);
    } else {
        mqtt.setClient(plainClient);
    }

    mqtt.setServer(MQTT_HOST, MQTT_PORT);
    mqtt.setBufferSize(768);
    mqtt.setKeepAlive(30);
    mqtt.setSocketTimeout(5);

    configTime(7 * 3600, 0, "pool.ntp.org", "time.google.com");
    initLoRa();
}

// ===================== LOOP =====================

void loop() {
    maintainWiFi();
    maintainMQTT();

    if (loraReady && packetReceived) {
        packetReceived = false;
        String payload;
        int state = radio.readData(payload);

        if (state == RADIOLIB_ERR_NONE) {
            Serial.printf("\n[LORA RX] %s\n", payload.c_str());
            processPacket(payload);
        } else {
            Serial.printf("[LORA] Read gagal: %d\n", state);
            radio.startReceive();
        }
    }

    processQueue();
    delay(2);
}

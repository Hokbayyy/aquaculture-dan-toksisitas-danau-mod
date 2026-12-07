<?php

return [
    /*
    |--------------------------------------------------------------------------
    | MQTT Broker Configuration
    |--------------------------------------------------------------------------
    |
    | Konfigurasi broker MQTT untuk komunikasi real-time perangkat IoT (ESP32/Heltec).
    |
    */

    'host' => env('MQTT_HOST', '127.0.0.1'),
    'port' => (int) env('MQTT_PORT', 1883),
    'client_id' => env('MQTT_CLIENT_ID', 'aquasmart-server-' . substr(md5(php_uname() . getmypid()), 0, 8)),

    'username' => filled(env('MQTT_USERNAME')) ? env('MQTT_USERNAME') : null,
    'password' => filled(env('MQTT_PASSWORD')) ? env('MQTT_PASSWORD') : null,

    'clean_session' => (bool) env('MQTT_CLEAN_SESSION', true),
    'keep_alive' => (int) env('MQTT_KEEP_ALIVE', 60),
    'timeout' => (int) env('MQTT_TIMEOUT', 10),
    'use_tls' => filter_var(env('MQTT_USE_TLS', env('MQTT_TLS', false)), FILTER_VALIDATE_BOOLEAN),

    /*
    |--------------------------------------------------------------------------
    | MQTT Topics
    |--------------------------------------------------------------------------
    |
    | Topik untuk menerima telemetri dan mengirim kontrol ke perangkat.
    |
    */
    'topics' => [
        // Topik utama terpadu untuk semua sensor
        'telemetry' => env('MQTT_TOPIC_TELEMETRY', 'toksisitas/sensor-data'),
        
        // Topik berbasis kode perangkat (wildcard)
        'device_wildcard' => env('MQTT_TOPIC_DEVICE_WILDCARD', 'toksisitas/devices/+/telemetry'),
        
        // Alias tambahan untuk kompatibilitas
        'legacy_telemetry' => 'aquasmart/sensor-data',
        
        // Prefix perintah/kontrol ke device (jika diperlukan)
        'command_prefix' => 'toksisitas/devices',
    ],
];

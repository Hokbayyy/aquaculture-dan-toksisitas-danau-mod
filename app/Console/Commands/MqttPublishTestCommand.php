<?php

namespace App\Console\Commands;

use App\Models\Device;
use Illuminate\Console\Command;
use PhpMqtt\Client\ConnectionSettings;
use PhpMqtt\Client\MqttClient;

class MqttPublishTestCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'mqtt:publish-test 
                            {device_code? : Kode perangkat (opsional, default: perangkat pertama)}
                            {--count=1 : Jumlah pesan yang dikirim}
                            {--delay=1 : Jeda detik antar pengiriman}
                            {--host= : Host broker MQTT}
                            {--port= : Port broker MQTT}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Kirimkan data simulasi sensor telemetri via MQTT untuk pengujian sistem';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $deviceCode = $this->argument('device_code');
        if (!$deviceCode) {
            $device = Device::first();
            if (!$device) {
                $this->error('Tidak ada perangkat terdaftar di database. Silakan buat perangkat terlebih dahulu.');
                return Command::FAILURE;
            }
            $deviceCode = $device->device_code;
        } else {
            $device = Device::where('device_code', $deviceCode)->first();
            if (!$device) {
                $this->error("Perangkat dengan kode [{$deviceCode}] tidak ditemukan di database.");
                return Command::FAILURE;
            }
        }

        $host = $this->option('host') ?: config('mqtt.host', '127.0.0.1');
        $port = (int) ($this->option('port') ?: config('mqtt.port', 1883));
        $clientId = 'aquasmart-test-pub-' . uniqid();
        $count = (int) $this->option('count');
        $delay = (int) $this->option('delay');
        $topic = config('mqtt.topics.telemetry', 'toksisitas/sensor-data');

        $this->info("Menghubungkan ke MQTT Broker tcp://{$host}:{$port}...");

        try {
            $mqtt = new MqttClient($host, $port, $clientId);
            $settings = (new ConnectionSettings)
                ->setConnectTimeout(config('mqtt.timeout', 10));

            $username = config('mqtt.username');
            $password = config('mqtt.password');
            if (!empty($username) && trim($username) !== '') {
                $settings->setUsername(trim($username));
            }
            if (!empty($password) && trim($password) !== '') {
                $settings->setPassword(trim($password));
            }
            if (config('mqtt.use_tls', false)) {
                $settings->setUseTls(true);
                $settings->setTlsVerifyPeer((bool) config('mqtt.tls_verify_peer', true));
                $settings->setTlsVerifyPeerName((bool) config('mqtt.tls_verify_peer_name', true));
                $caFile = config('mqtt.tls_ca_file');
                if (!empty($caFile)) {
                    $settings->setTlsCertificateAuthorityFile($caFile);
                }
            }

            $mqtt->connect($settings, true);
            $this->info("[✓] Terhubung! Memulai simulasi pengiriman data untuk: {$device->name} ({$deviceCode})");

            for ($i = 1; $i <= $count; $i++) {
                $payload = [
                    'device_code'       => $deviceCode,
                    'env_temperature'   => round(28.0 + (rand(-10, 10) / 10), 2),
                    'water_temperature' => round(26.5 + (rand(-15, 15) / 10), 2),
                    'ph'                => round(7.2 + (rand(-6, 6) / 10), 2),
                    'dissolved_oxygen'  => round(6.5 + (rand(-10, 10) / 10), 2),
                    'turbidity_ntu'     => round(rand(5, 25) + (rand(0, 9) / 10), 2),
                    'ec_s_m'            => rand(280, 360),
                    'tds_ppm'           => rand(140, 180),
                    'tds_ec_mod'        => rand(138, 178),
                    'orp_mv'            => round(rand(240, 310) + (rand(0, 9) / 10), 2),
                    'risk_level'        => 0.05,
                ];

                $json = json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);

                $mqtt->publish($topic, json_encode($payload), 0);
                // Juga publish ke topik spesifik perangkat
                $deviceTopic = "toksisitas/devices/{$deviceCode}/telemetry";
                $mqtt->publish($deviceTopic, json_encode($payload), 0);

                $this->line("<fg=green>[{$i}/{$count}] Published ke {$topic} & {$deviceTopic}:</>");
                $this->line("  Suhu: {$payload['water_temperature']}°C | pH: {$payload['ph']} | DO: {$payload['dissolved_oxygen']} mg/L | Turb: {$payload['turbidity_ntu']} NTU");

                if ($i < $count && $delay > 0) {
                    sleep($delay);
                }
            }

            $mqtt->disconnect();
            $this->info("[✓] Selesai mengirim {$count} pesan telemetri.");

        } catch (\Throwable $e) {
            $this->error("Gagal mengirim MQTT: " . $e->getMessage());
            return Command::FAILURE;
        }

        return Command::SUCCESS;
    }
}

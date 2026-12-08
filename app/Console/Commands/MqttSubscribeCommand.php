<?php

namespace App\Console\Commands;

use App\Services\TelemetryIngestionService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use InvalidArgumentException;
use PhpMqtt\Client\ConnectionSettings;
use PhpMqtt\Client\Exceptions\MqttClientException;
use PhpMqtt\Client\MqttClient;

class MqttSubscribeCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'mqtt:subscribe 
                            {--host= : Host broker MQTT (default: config/mqtt.php)}
                            {--port= : Port broker MQTT (default: 1883)}
                            {--topic=* : Topik tambahan untuk di-subscribe}
                            {--once : Berhenti jika koneksi gagal tanpa retry loop}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Mendengarkan data telemetri sensor real-time dari mikrokontroler via MQTT broker';

    public function __construct(
        protected TelemetryIngestionService $telemetryService
    ) {
        parent::__construct();
    }

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $host = $this->option('host') ?: config('mqtt.host', '127.0.0.1');
        $port = (int) ($this->option('port') ?: config('mqtt.port', 1883));
        $baseClientId = config('mqtt.client_id', 'aquasmart-server');
        $clientId = $baseClientId . '-sub-' . substr(md5((gethostname() ?: 'node') . ':' . getmypid()), 0, 6);
        $username = config('mqtt.username');
        $password = config('mqtt.password');
        $keepAlive = (int) config('mqtt.keep_alive', 60);
        $useTls = (bool) config('mqtt.use_tls', false);
        $runOnce = (bool) $this->option('once');
        $shouldStop = false;

        // Kumpulkan topik yang akan di-subscribe
        $customTopics = $this->option('topic');
        $topics = !empty($customTopics) ? $customTopics : [
            config('mqtt.topics.telemetry', 'toksisitas/sensor-data'),
            config('mqtt.topics.device_wildcard', 'toksisitas/devices/+/telemetry'),
            config('mqtt.topics.device_status_wildcard', 'toksisitas/devices/+/status'),
            config('mqtt.topics.legacy_telemetry', 'aquasmart/sensor-data'),
        ];
        $topics = array_unique(array_filter($topics));

        $this->displayBanner($host, $port, $clientId, $topics);

        $settings = (new ConnectionSettings)
            ->setKeepAliveInterval($keepAlive)
            ->setConnectTimeout(config('mqtt.timeout', 10))
            ->setReconnectAutomatically(true)
            ->setMaxReconnectAttempts(50)
            ->setDelayBetweenReconnectAttempts(3000);

        if (!empty($username) && trim($username) !== '') {
            $settings->setUsername(trim($username));
        }
        if (!empty($password) && trim($password) !== '') {
            $settings->setPassword(trim($password));
        }

        if ($useTls) {
            $settings->setUseTls(true);
            $settings->setTlsVerifyPeer((bool) config('mqtt.tls_verify_peer', true));
            $settings->setTlsVerifyPeerName((bool) config('mqtt.tls_verify_peer_name', true));
            $caFile = config('mqtt.tls_ca_file');
            if (!empty($caFile)) {
                $settings->setTlsCertificateAuthorityFile($caFile);
            }
        }

        $scheme = $useTls ? 'tls' : 'tcp';

        while (!$shouldStop) {
            $mqtt = null;

            try {
                $mqtt = new MqttClient($host, $port, $clientId);

                if (function_exists('pcntl_async_signals') && function_exists('pcntl_signal')) {
                    pcntl_async_signals(true);
                    pcntl_signal(SIGINT, function () use (&$shouldStop, $mqtt) {
                        $shouldStop = true;
                        $mqtt?->interrupt();
                    });
                    pcntl_signal(SIGTERM, function () use (&$shouldStop, $mqtt) {
                        $shouldStop = true;
                        $mqtt?->interrupt();
                    });
                }

                $this->info("[*] Menghubungkan ke MQTT Broker {$scheme}://{$host}:{$port}...");
                $mqtt->connect($settings, false);
                $this->info("[✓] Berhasil terhubung ke MQTT Broker!");

                foreach ($topics as $topic) {
                    $this->line("    └─ Subscribed: <fg=cyan>{$topic}</>");
                    $mqtt->subscribe($topic, function (string $topic, string $message) {
                        $this->handleIncomingMessage($topic, $message);
                    }, 0);
                }

                $this->newLine();
                $this->line("<fg=green;options=bold>[READY]</> Menunggu data telemetri dari perangkat sensor...");
                $this->comment("Tekan Ctrl+C untuk menghentikan daemon subscriber.");
                $this->newLine();

                $mqtt->loop(true);

                if ($shouldStop || $runOnce) {
                    break;
                }
            } catch (MqttClientException $e) {
                $this->newLine();
                $this->error("[!] Error MQTT Client: " . $e->getMessage());
                Log::warning("[MQTT:subscribe] Koneksi terputus ({$host}:{$port}): " . $e->getMessage());

                if ($runOnce || $shouldStop) {
                    $this->warn("Pastikan MQTT broker (misalnya Mosquitto / EMQX) aktif dan dapat dijangkau di {$host}:{$port}.");
                    return Command::FAILURE;
                }

                $this->warn("[*] Mencoba menyambung ulang dalam 5 detik...");
                sleep(5);
            } catch (\Throwable $e) {
                $this->newLine();
                $this->error("[!] Fatal error: " . $e->getMessage());
                Log::error("[MQTT:subscribe] Fatal error: " . $e->getMessage());
                return Command::FAILURE;
            } finally {
                try {
                    if ($mqtt && $mqtt->isConnected()) {
                        $mqtt->disconnect();
                    }
                } catch (\Throwable $ignored) {
                }
            }
        }

        return Command::SUCCESS;
    }

    /**
     * Parse and process incoming telemetry or gateway status message.
     */
    protected function handleIncomingMessage(string $topic, string $message): void
    {
        $timestamp = now()->format('Y-m-d H:i:s');

        // Tangani topik status online/offline (LWT) dari gateway LoRa / ESP32
        if (preg_match('#/devices/([^/]+)/status$#', $topic, $statusMatches)) {
            $deviceCode = $statusMatches[1];
            $status = trim($message);
            $color = strtolower($status) === 'online' ? 'green' : 'yellow';
            $this->line("<fg=gray>[{$timestamp}]</> <fg={$color}>STATUS GATEWAY</> {$deviceCode}: <fg={$color};options=bold>{$status}</>");
            Log::info("[MQTT:status] Perangkat {$deviceCode} status: {$status}");
            return;
        }

        $this->line("<fg=gray>[{$timestamp}]</> <fg=yellow>DITERIMA</> dari topik <fg=cyan>{$topic}</>");

        $payload = json_decode($message, true);
        if (!is_array($payload)) {
            $this->warn("    [!] Payload bukan format JSON valid: " . substr($message, 0, 80));
            return;
        }

        // Jika topik bertipe toksisitas/devices/{code}/telemetry dan device_code kosong di payload
        if (empty($payload['device_code']) && preg_match('#/devices/([^/]+)/telemetry#', $topic, $matches)) {
            $payload['device_code'] = $matches[1];
        }

        try {
            $result = $this->telemetryService->ingest($payload, 'mqtt');
            $device = $result['device'];
            $reading = $result['reading'];
            $wqi = $result['wqi'];

            $wqiScore = $wqi['wqi'] ?? '-';
            $wqiLabel = $wqi['category_label'] ?? '-';
            $wqiTone  = $wqi['tone'] ?? 'good';
            $wqiColor = match($wqiTone) {
                'good' => 'green',
                'watch' => 'yellow',
                'risk' => 'red',
                default => 'white'
            };

            $this->line("    <fg=green>[✓] Disimpan:</> Perangkat <fg=white;options=bold>{$device->name}</> (<fg=yellow>{$device->device_code}</>)");
            $this->line("        Suhu: <fg=white>{$reading->water_temperature}°C</> | pH: <fg=white>{$reading->ph}</> | DO: <fg=white>{$reading->dissolved_oxygen} mg/L</> | Turb: <fg=white>{$reading->turbidity_ntu} NTU</>");
            $this->line("        EC: <fg=white>{$reading->ec_s_m} µS/cm</> | TDS: <fg=white>{$reading->tds_ppm} ppm</> | ORP: <fg=white>{$reading->orp_mv} mV</>");
            $this->line("        Status Kualitas Air (WQI): <fg={$wqiColor};options=bold>{$wqiScore}/100 ({$wqiLabel})</>");
            $this->newLine();

        } catch (InvalidArgumentException $e) {
            $this->error("    [✗] Ditolak: " . $e->getMessage());
        } catch (\Throwable $e) {
            $this->error("    [✗] Error penyimpanan: " . $e->getMessage());
        }
    }

    /**
     * Display styled header banner.
     */
    protected function displayBanner(string $host, int $port, string $clientId, array $topics): void
    {
        $this->newLine();
        $this->line("<fg=green;options=bold>====================================================================</>");
        $this->line("<fg=green;options=bold>       AQUASMART IOT - MQTT TELEMETRY SUBSCRIBER DAEMON             </>");
        $this->line("<fg=green;options=bold>====================================================================</>");
        $this->line("  Broker URL  : <fg=white;options=bold>tcp://{$host}:{$port}</>");
        $this->line("  Client ID   : <fg=gray>{$clientId}</>");
        $this->line("  Topics      : <fg=cyan>" . implode(', ', $topics) . "</>");
        $this->line("<fg=green;options=bold>--------------------------------------------------------------------</>");
    }
}

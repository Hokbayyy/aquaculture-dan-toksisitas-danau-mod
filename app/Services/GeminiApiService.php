<?php

namespace App\Services;

use App\Models\Device;
use App\Models\FishFeeding;
use App\Models\SensorReading;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GeminiApiService
{
    /**
     * Get the active effective API key (from session or config).
     */
    public static function getEffectiveApiKey(): string
    {
        return (string) (session('gemini_api_key') ?: config('services.gemini.api_key', ''));
    }

    /**
     * Get the active effective Model (from session or config).
     */
    public static function getEffectiveModel(): string
    {
        return (string) (session('gemini_model') ?: config('services.gemini.model', 'gemini-2.0-flash'));
    }

    /**
     * Live test connection to Google Gemini API.
     */
    public static function testConnection(?string $apiKey = null, ?string $model = null): array
    {
        $keyToTest = $apiKey ?: self::getEffectiveApiKey();
        $modelToTest = $model ?: self::getEffectiveModel();

        if (empty($keyToTest)) {
            return [
                'status'  => 'error',
                'message' => 'API Key tidak boleh kosong. Silakan masukkan Google Gemini API Key Anda.',
            ];
        }

        $apiUrl = config('services.gemini.api_url', 'https://generativelanguage.googleapis.com/v1beta/models');
        $endpoint = "{$apiUrl}/{$modelToTest}:generateContent?key={$keyToTest}";

        $startTime = microtime(true);

        try {
            $response = Http::timeout(15)->post($endpoint, [
                'contents' => [
                    [
                        'role'  => 'user',
                        'parts' => [['text' => 'Ping: Verifikasi koneksi AquaSmart AI. Jawab singkat: "OK: Terhubung".']],
                    ],
                ],
                'generationConfig' => [
                    'maxOutputTokens' => 30,
                    'temperature'     => 0.1,
                ],
            ]);

            $latency = round((microtime(true) - $startTime) * 1000);

            if ($response->successful()) {
                $data = $response->json();
                $replyText = $data['candidates'][0]['content']['parts'][0]['text'] ?? 'OK';
                return [
                    'status'     => 'success',
                    'latency_ms' => $latency,
                    'model'      => $modelToTest,
                    'message'    => "Koneksi Berhasil! Google Gemini ({$modelToTest}) aktif dan merespons dalam {$latency} ms.",
                    'sample'     => trim($replyText),
                ];
            }

            $errorData = $response->json();
            $errorMessage = $errorData['error']['message'] ?? $response->body();

            return [
                'status'      => 'error',
                'status_code' => $response->status(),
                'message'     => "Gagal Terhubung ({$response->status()}): " . $errorMessage,
            ];
        } catch (\Throwable $e) {
            return [
                'status'  => 'error',
                'message' => 'Gagal terhubung ke Google Gemini: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Send a conversational query to Gemini with real-time IoT Telemetry Grounding.
     *
     * @param string $message User prompt
     * @param array $history Previous conversation history
     * @param Device|null $device Specific device context if any
     * @param mixed $user Authenticated user
     * @return array
     */
    public static function chat(string $message, array $history = [], ?Device $device = null, $user = null): array
    {
        $apiKey = self::getEffectiveApiKey();
        $model = self::getEffectiveModel();
        $apiUrl = config('services.gemini.api_url', 'https://generativelanguage.googleapis.com/v1beta/models');

        // Compile real-time IoT Telemetry Context
        $telemetryContext = self::buildTelemetryGroundingContext($device, $user);

        // System Instruction defining the Expert Limnology & Aquaculture Persona
        $systemInstruction = self::getSystemInstruction($telemetryContext);

        // If no API key configured, use our intelligent Limnology fallback engine
        if (empty($apiKey)) {
            return self::fallbackChatResponse($message, $telemetryContext, 'API Key belum diset di .env (GEMINI_API_KEY). Menjalankan AquaSmart Intelligent Rule Engine.');
        }

        try {
            // Build contents array for multi-turn chat
            $contents = [];

            // Add previous conversational history
            foreach ($history as $msg) {
                $role = ($msg['role'] ?? 'user') === 'assistant' ? 'model' : 'user';
                $text = $msg['content'] ?? '';
                if (!empty($text)) {
                    $contents[] = [
                        'role'  => $role,
                        'parts' => [['text' => $text]],
                    ];
                }
            }

            // Append current user message
            $contents[] = [
                'role'  => 'user',
                'parts' => [['text' => $message]],
            ];

            $endpoint = "{$apiUrl}/{$model}:generateContent?key={$apiKey}";

            $response = Http::timeout(30)->post($endpoint, [
                'systemInstruction' => [
                    'parts' => [
                        ['text' => $systemInstruction],
                    ],
                ],
                'contents' => $contents,
                'generationConfig' => [
                    'temperature'     => 0.7,
                    'topP'            => 0.95,
                    'topK'            => 40,
                    'maxOutputTokens' => 2048,
                ],
            ]);

            if ($response->successful()) {
                $data = $response->json();
                $replyText = $data['candidates'][0]['content']['parts'][0]['text'] ?? null;

                if (!empty($replyText)) {
                    return [
                        'status'      => 'success',
                        'reply'       => $replyText,
                        'source'      => 'gemini_api',
                        'model'       => $model,
                        'context'     => $telemetryContext,
                    ];
                }
            }

            Log::warning('Gemini API returned error: ' . $response->body());
            return self::fallbackChatResponse($message, $telemetryContext, 'Terjadi kendala koneksi ke Gemini API. Menggunakan analisis cadangan berbasis telemetri real-time.');
        } catch (\Throwable $e) {
            Log::error('Gemini API Exception: ' . $e->getMessage());
            return self::fallbackChatResponse($message, $telemetryContext, 'Gagal terhubung ke server Gemini. Menampilkan analisis heuristik data perairan.');
        }
    }

    /**
     * Generate an in-depth AI Diagnostic Audit Report for a station.
     */
    public static function generateDiagnosticReport(?Device $device = null, $user = null): array
    {
        $prompt = "Buatkan laporan audit kesehatan danau dan ekosistem budidaya ikan yang sangat komprehensif berdasarkan data telemetri stasiun berikut. Sajikan dalam format Markdown yang rapi dengan heading, poin-poin terstruktur, rekomendasi dosis presisi, dan mitigasi risiko.";
        return self::chat($prompt, [], $device, $user);
    }

    /**
     * Root Cause Analysis for specific sensor spike/drop anomaly.
     */
    public static function analyzeAnomaly($reading, ?Device $device = null, $user = null): array
    {
        $wqi = WaterQualityCalculator::evaluate($reading);
        $prompt = "Lakukan Root Cause Analysis (RCA) mendalam mengenai kondisi sensor ini: DO = {$reading->dissolved_oxygen} mg/L, pH = {$reading->ph}, Suhu = {$reading->water_temperature}°C, Turbidity = {$reading->turbidity_ntu} NTU, ORP = {$reading->orp_mv} mV, TDS = {$reading->tds_ppm} ppm. Skor WQI = {$wqi['wqi']}/100. Jelaskan faktor biokimia penyebab, efek fisiologis pada ikan, dan solusi teknis.";
        return self::chat($prompt, [], $device, $user);
    }

    /**
     * Build grounding context from live IoT station readings and aquaculture data.
     */
    public static function buildTelemetryGroundingContext(?Device $device = null, $user = null): array
    {
        $targetUser = $user ?: auth()->user();
        if (!$targetUser) {
            return ['stations' => [], 'summary' => 'No active user context'];
        }

        $devices = $device ? collect([$device]) : $targetUser->devices()->with(['sensorReadings' => function ($q) {
            $q->latest('reading_time')->limit(5);
        }])->get();

        $stationData = [];
        foreach ($devices as $d) {
            $latestReading = $d->sensorReadings()->latest('reading_time')->first();
            $wqiEval = $latestReading ? WaterQualityCalculator::evaluate($latestReading) : null;
            $insights = $latestReading ? ActionableInsightsEngine::generate($latestReading) : [];

            $stationData[] = [
                'id'             => $d->id,
                'name'           => $d->name,
                'device_code'    => $d->device_code,
                'location'       => $d->location ?? 'Danau/Kolam',
                'latest_reading' => $latestReading ? [
                    'time'        => $latestReading->reading_time ?? $latestReading->created_at,
                    'temperature' => $latestReading->water_temperature,
                    'ph'          => $latestReading->ph,
                    'do'          => $latestReading->dissolved_oxygen,
                    'turbidity'   => $latestReading->turbidity_ntu,
                    'orp'         => $latestReading->orp_mv,
                    'tds'         => $latestReading->tds_ppm,
                    'ec'          => $latestReading->ec_s_m,
                    'wqi_score'   => $wqiEval ? $wqiEval['wqi'] : null,
                    'toxicity'    => $wqiEval ? $wqiEval['toxicity_score'] : null,
                    'status'      => $wqiEval ? $wqiEval['category_label'] : null,
                ] : null,
                'insights'       => $insights,
            ];
        }

        // Recent fish feeding records if available
        $fishFeedings = FishFeeding::where('user_id', $targetUser->id)->latest('feeding_time')->limit(3)->get()->map(function ($f) {
            return [
                'species'      => $f->fish_name ?? 'Ikan Air Tawar',
                'feed_type'    => $f->feed_type ?? 'Pellet',
                'amount_kg'    => $f->feed_weight ?? 0,
                'feeding_time' => $f->feeding_time,
            ];
        })->toArray();

        return [
            'timestamp'     => now()->toDateTimeString(),
            'stations'      => $stationData,
            'fish_feedings' => $fishFeedings,
        ];
    }

    /**
     * Build the Limnologist & Aquaculture Intelligence System prompt.
     */
    private static function getSystemInstruction(array $context): string
    {
        $contextJson = json_encode($context, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

        return <<<EOT
Anda adalah **AquaSmart AI**, asisten kecerdasan buatan pakar limnologi perairan dan budidaya perikanan modern (Senior Limnologist & Aquaculture Data Scientist) yang terintegrasi langsung dengan platform IoT **AquaSmart Monitor**.

Tugas utama Anda:
1. Memberikan analisis ilmiah yang akurat, taktis, dan mudah dipahami oleh pembudidaya ikan, pengelola danau, maupun dinas perikanan.
2. Menggunakan data telemetri sensor real-time yang diberikan di bawah ini sebagai dasar utama (*grounding context*) dalam setiap jawaban Anda.
3. Selalu memberikan rekomendasi tindakan konkret (dosis kapur dolomit per m³, waktu aerasi, penyesuaian porsi pakan, sirkulasi air, pemberian probiotik).
4. Gunakan format Markdown yang menarik (tabel, bold, emoji kontekstual, alert box, bullet points).
5. Bahasa utama: Bahasa Indonesia yang profesional, ramah, dan solutif.

### DATA TELEMETRI REAL-TIME TERKINI:
```json
{$contextJson}
```
EOT;
    }

    /**
     * High-fidelity Limnological heuristic fallback when Gemini API key is not yet set or unavailable.
     */
    private static function fallbackChatResponse(string $message, array $context, string $notice): array
    {
        $stations = $context['stations'] ?? [];
        $primaryStation = !empty($stations) ? $stations[0] : null;
        $reading = $primaryStation['latest_reading'] ?? null;

        $msgLower = strtolower($message);

        // Heuristic response construction based on intent & sensor telemetry
        $reply = "### Analisis AquaSmart AI Limnologi\n\n";
        $reply .= "> [!NOTE]\n> {$notice}\n\n";

        if ($reading) {
            $reply .= "#### Data Telemetri Stasiun Terkini (**{$primaryStation['name']}**):\n";
            $reply .= "- **Dissolved Oxygen (DO):** `{$reading['do']} mg/L` " . ($reading['do'] < 3.0 ? "*(Kritis / Berbahaya)*" : ($reading['do'] < 5.0 ? "*(Waspada)*" : "*(Optimal)*")) . "\n";
            $reply .= "- **Kadar pH:** `{$reading['ph']}` " . ($reading['ph'] < 6.5 ? "*(Asam)*" : ($reading['ph'] > 8.5 ? "*(Basa)*" : "*(Ideal)*")) . "\n";
            $reply .= "- **Suhu Air:** `{$reading['temperature']} °C`\n";
            $reply .= "- **Kekeruhan (Turbidity):** `{$reading['turbidity']} NTU`\n";
            $reply .= "- **Potensial Redoks (ORP):** `{$reading['orp']} mV`\n";
            $reply .= "- **Indeks Kualitas Air (WQI):** **{$reading['wqi_score']}/100** (`{$reading['status']}`)\n";
            $reply .= "- **Skor Toksisitas Danau:** **{$reading['toxicity']}/100**\n\n";
        }

        if (str_contains($msgLower, 'pakan') || str_contains($msgLower, 'makan') || str_contains($msgLower, 'feeding')) {
            $reply .= "#### Rekomendasi Manajemen Pakan:\n";
            if ($reading && $reading['do'] < 4.0) {
                $reply .= "- **Kurangi / Tunda Pemberian Pakan!** Kadar oksigen terlarut saat ini berada di level {$reading['do']} mg/L. Ikan yang makan dalam kondisi hipoksia akan mengalami stres pencernaan dan sisa pakan akan cepat membusuk menjadi amonia (\$NH_3\$).\n";
                $reply .= "- **Tindakan:** Nyalakan aerator minimal 1-2 jam sebelum jadwal pakan berikutnya hingga DO kembali di atas 5.0 mg/L.\n";
            } else {
                $reply .= "- **Kondisi Oksigen Mendukung.** Berikan pakan sesuai jadwal standar (metode *ad-satiation* atau 2-3% bobot biomassa harian).\n";
            }
        } elseif (str_contains($msgLower, 'kapur') || str_contains($msgLower, 'ph') || str_contains($msgLower, 'asam')) {
            $reply .= "#### Rekomendasi Pengaturan pH & Pengapuran:\n";
            if ($reading && $reading['ph'] < 6.8) {
                $reply .= "- **Kondisi Air Cenderung Asam (pH {$reading['ph']}).**\n";
                $reply .= "- **Dosis Kapur:** Aplikasikan kapur pertanian (Dolomit / CaCO3) dengan takaran **20 – 30 gram per meter kubik air** yang dilarutkan terlebih dahulu lalu ditebar merata pada pagi hari.\n";
            } else {
                $reply .= "- **Nilai pH Air Terjaga Stabil.** Belum diperlukan penambahan dolomit dalam jumlah besar. Cukup pantau fluktuasi pH pagi vs sore.\n";
            }
        } elseif (str_contains($msgLower, 'oksigen') || str_contains($msgLower, 'aerasi') || str_contains($msgLower, 'do')) {
            $reply .= "#### Analisis Kelarutan Oksigen & Aerasi:\n";
            $reply .= "- Kadar DO saat ini adalah `{$reading['do']} mg/L`.\n";
            $reply .= "- Pastikan posisi kincir air menciptakan sirkulasi arus memutar menuju central drain pembuangan lumpur untuk mengoptimalkan transfer gas oksigen ke lapisan bawah.\n";
        } else {
            $reply .= "#### Evaluasi Komprehensif Ekosistem Perairan:\n";
            $reply .= "1. **Stabilitas Biokimia:** Parameter perairan saat ini memiliki skor kesehatan agregat WQI sebesar **{$reading['wqi_score']}/100**.\n";
            $reply .= "2. **Mitigasi Pencegahan:** Jaga kecerahan air dan sirkulasi aerasi secara kontinyu terutama menjelang subuh saat fotosintesis alga terhenti.\n";
            $reply .= "3. **Tindakan Lanjutan:** Untuk menghubungkan dengan model Google Gemini live multimodal, masukkan `GEMINI_API_KEY` pada file `.env` Anda.\n";
        }

        return [
            'status'  => 'fallback',
            'reply'   => $reply,
            'source'  => 'intelligent_fallback_engine',
            'context' => $context,
        ];
    }
}

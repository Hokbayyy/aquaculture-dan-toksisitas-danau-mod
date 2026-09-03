<?php

namespace App\Http\Controllers;

use App\Models\Device;
use App\Models\SensorReading;
use App\Services\GeminiApiService;
use App\Services\WaterQualityCalculator;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class GeminiAiController extends Controller
{
    /**
     * Display the AI Consultant & Intelligence Hub page.
     */
    public function index(Request $request)
    {
        $user = auth()->user();
        $devices = $user->devices()->orderBy('name')->get();
        $selectedDeviceId = $request->query('device_id');
        $selectedDevice = $selectedDeviceId ? $devices->firstWhere('id', $selectedDeviceId) : $devices->first();

        $latestReading = $selectedDevice ? $selectedDevice->sensorReadings()->latest('reading_time')->first() : null;
        $wqiEval = $latestReading ? WaterQualityCalculator::evaluate($latestReading) : null;

        $currentApiKey = GeminiApiService::getEffectiveApiKey();
        $currentModel = GeminiApiService::getEffectiveModel();
        $hasApiKey = !empty($currentApiKey);

        return view('user.ai.index', compact(
            'devices',
            'selectedDevice',
            'latestReading',
            'wqiEval',
            'hasApiKey',
            'currentApiKey',
            'currentModel'
        ));
    }

    /**
     * Test connection to Google Gemini API.
     */
    public function testConnection(Request $request): JsonResponse
    {
        $request->validate([
            'api_key' => 'nullable|string',
            'model'   => 'nullable|string',
        ]);

        $apiKey = $request->input('api_key');
        $model = $request->input('model', 'gemini-2.0-flash');

        $result = GeminiApiService::testConnection($apiKey, $model);

        return response()->json($result);
    }

    /**
     * Save/Update Gemini API Settings.
     */
    public function saveSettings(Request $request): JsonResponse
    {
        $request->validate([
            'api_key' => 'nullable|string|max:255',
            'model'   => 'required|string|max:50',
        ]);

        $apiKey = trim((string) $request->input('api_key'));
        $model = trim((string) $request->input('model'));

        // 1. Store in session
        session([
            'gemini_api_key' => $apiKey,
            'gemini_model'   => $model,
        ]);

        // 2. Set runtime config
        config([
            'services.gemini.api_key' => $apiKey,
            'services.gemini.model'   => $model,
        ]);

        // 3. Persist to .env if file is writable
        $envPath = base_path('.env');
        if (file_exists($envPath) && is_writable($envPath)) {
            $envContent = file_get_contents($envPath);

            // Update or append GEMINI_API_KEY
            if (preg_match('/^GEMINI_API_KEY=.*/m', $envContent)) {
                $envContent = preg_replace('/^GEMINI_API_KEY=.*/m', 'GEMINI_API_KEY=' . $apiKey, $envContent);
            } else {
                $envContent .= "\nGEMINI_API_KEY=" . $apiKey;
            }

            // Update or append GEMINI_MODEL
            if (preg_match('/^GEMINI_MODEL=.*/m', $envContent)) {
                $envContent = preg_replace('/^GEMINI_MODEL=.*/m', 'GEMINI_MODEL=' . $model, $envContent);
            } else {
                $envContent .= "\nGEMINI_MODEL=" . $model;
            }

            file_put_contents($envPath, $envContent);
        }

        return response()->json([
            'status'  => 'success',
            'message' => 'Konfigurasi Google Gemini API berhasil disimpan dan diaktifkan!',
            'model'   => $model,
        ]);
    }

    /**
     * Handle AJAX conversational chat with Gemini AI.
     */
    public function chat(Request $request): JsonResponse
    {
        $request->validate([
            'message'   => 'required|string|max:2000',
            'history'   => 'nullable|array',
            'device_id' => 'nullable|integer',
        ]);

        $user = auth()->user();
        $deviceId = $request->input('device_id');
        $device = $deviceId ? $user->devices()->find($deviceId) : null;

        $message = $request->input('message');
        $history = $request->input('history', []);

        $result = GeminiApiService::chat($message, $history, $device, $user);

        return response()->json($result);
    }

    /**
     * Generate an automated comprehensive diagnostic report for a station.
     */
    public function diagnose(Request $request): JsonResponse
    {
        $user = auth()->user();
        $deviceId = $request->input('device_id');
        $device = $deviceId ? $user->devices()->find($deviceId) : null;

        $result = GeminiApiService::generateDiagnosticReport($device, $user);

        return response()->json($result);
    }

    /**
     * Perform Root Cause Analysis for a specific sensor reading anomaly.
     */
    public function analyzeAnomaly(Request $request): JsonResponse
    {
        $request->validate([
            'reading_id' => 'required|integer',
        ]);

        $user = auth()->user();
        $deviceIds = $user->devices()->pluck('id')->toArray();

        $reading = SensorReading::whereIn('device_id', $deviceIds)->findOrFail($request->input('reading_id'));
        $device = $reading->device;

        $result = GeminiApiService::analyzeAnomaly($reading, $device, $user);

        return response()->json($result);
    }
}

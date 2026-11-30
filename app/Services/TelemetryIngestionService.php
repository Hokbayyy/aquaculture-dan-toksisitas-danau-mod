<?php

namespace App\Services;

use App\Models\Device;
use App\Models\SensorReading;
use App\Models\WaterQualityReading;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use InvalidArgumentException;

class TelemetryIngestionService
{
    /**
     * Ingest telemetry data from MQTT broker or HTTP endpoint.
     *
     * @param  array  $payload  Raw payload containing device_code and sensor values.
     * @param  string $source   'mqtt' or 'http'
     * @return array
     *
     * @throws InvalidArgumentException
     */
    public function ingest(array $payload, string $source = 'mqtt'): array
    {
        // 1. Validasi Input Data
        $validator = Validator::make($payload, [
            'device_code'       => 'required|string',
            'env_temperature'   => 'nullable|numeric',
            'water_temperature' => 'nullable|numeric',
            'ph'                => 'nullable|numeric|between:0,14',
            'dissolved_oxygen'  => 'nullable|numeric',
            'risk_level'        => 'nullable|numeric|between:0,100',
            'turbidity_ntu'     => 'nullable|numeric',
            'ec_s_m'            => 'nullable|numeric',
            'tds_ppm'           => 'nullable|numeric',
            'tds_ec_mod'        => 'nullable|numeric',
            'orp_mv'            => 'nullable|numeric',
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors()->all();
            Log::warning("[TELEMETRY:{$source}] Validasi gagal: " . implode(', ', $errors), [
                'payload' => $payload
            ]);
            throw new InvalidArgumentException("Data telemetri tidak valid: " . implode('; ', $errors));
        }

        // 2. Cari Device berdasarkan device_code
        $deviceCode = trim((string) $payload['device_code']);
        $device = Device::where('device_code', $deviceCode)
            ->with('activeCalibration')
            ->first();

        if (!$device) {
            Log::error("[TELEMETRY:{$source}] Device tidak ditemukan untuk kode: {$deviceCode}");
            throw new InvalidArgumentException("Perangkat dengan kode [{$deviceCode}] belum terdaftar di sistem.");
        }

        // 3. Terapkan Kalibrasi Sensor Jika Ada
        $sensorFields = SensorCalibrationService::FIELDS;
        $sensorValues = [];
        foreach ($sensorFields as $field) {
            if (array_key_exists($field, $payload) && $payload[$field] !== null) {
                $sensorValues[$field] = $payload[$field];
            }
        }

        [$calibratedValues, $rawValues] = SensorCalibrationService::apply($sensorValues, $device->activeCalibration);

        // 4. Simpan ke Database Menggunakan Transaksi
        return DB::transaction(function () use ($device, $payload, $calibratedValues, $rawValues, $source) {
            $readingTime = now();

            // Simpan ke sensor_readings (tabel utama telemetri)
            $insertData = [
                'device_id'             => $device->id,
                'device_calibration_id' => $device->activeCalibration?->id,
                'water_temperature'     => $calibratedValues['water_temperature'] ?? 0.0,
                'ph'                    => $calibratedValues['ph'] ?? 7.0,
                'dissolved_oxygen'      => $calibratedValues['dissolved_oxygen'] ?? 0.0,
                'risk_level'            => $payload['risk_level'] ?? 0.0,
                'turbidity_ntu'         => $calibratedValues['turbidity_ntu'] ?? null,
                'ec_s_m'                => $calibratedValues['ec_s_m'] ?? null,
                'tds_ppm'               => $calibratedValues['tds_ppm'] ?? null,
                'tds_ec_mod'            => $payload['tds_ec_mod'] ?? null,
                'orp_mv'                => $calibratedValues['orp_mv'] ?? null,
                'raw_values'            => $rawValues,
                'reading_time'          => $readingTime,
            ];

            $reading = SensorReading::create($insertData);

            // Simpan ke water_quality_readings untuk kompatibilitas data analytics
            WaterQualityReading::create([
                'device_id'      => $device->id,
                'turbidity_ntu'  => $calibratedValues['turbidity_ntu'] ?? null,
                'ec_s_m'         => $calibratedValues['ec_s_m'] ?? null,
                'tds_ppm'        => $calibratedValues['tds_ppm'] ?? null,
                'tds_ec_mod'     => $payload['tds_ec_mod'] ?? null,
                'orp_mv'         => $calibratedValues['orp_mv'] ?? null,
                'reading_time'   => $readingTime,
            ]);

            // Hitung evaluasi kualitas air & WQI
            $wqiEval = WaterQualityCalculator::evaluate($reading);

            // Siarkan event real-time melalui Laravel Reverb WebSockets
            try {
                broadcast(new \App\Events\TelemetryReceived($device, $reading, $wqiEval, $source));
            } catch (\Throwable $e) {
                Log::warning("[TELEMETRY:{$source}] Gagal broadcast event WebSocket Reverb: " . $e->getMessage());
            }

            Log::info("[TELEMETRY:{$source}] Berhasil menyimpan data telemetri device {$device->name} ({$device->device_code})", [
                'reading_id' => $reading->id,
                'wqi_grade'  => $wqiEval['grade'] ?? 'N/A',
                'temp'       => $reading->water_temperature,
                'ph'         => $reading->ph,
                'do'         => $reading->dissolved_oxygen,
            ]);

            return [
                'status'  => 'success',
                'source'  => $source,
                'device'  => $device,
                'reading' => $reading,
                'wqi'     => $wqiEval,
            ];
        });
    }
}

<?php

namespace App\Services;

use App\Models\DeviceCalibration;

class SensorCalibrationService
{
    public const FIELDS = [
        'water_temperature',
        'ph',
        'dissolved_oxygen',
        'turbidity_ntu',
        'ec_s_m',
        'tds_ppm',
        'orp_mv',
    ];

    public static function normalizeSettings(array $settings): array
    {
        $normalized = [];

        foreach (self::FIELDS as $field) {
            $input = $settings[$field] ?? [];
            $slope = isset($input['slope']) && $input['slope'] !== '' ? (float) $input['slope'] : 1.0;
            $offset = isset($input['offset']) && $input['offset'] !== '' ? (float) $input['offset'] : 0.0;

            if ($slope <= 0 || $slope > 10 || $offset < -10000 || $offset > 10000) {
                abort(422, "Koefisien kalibrasi {$field} tidak valid.");
            }

            $normalized[$field] = [
                'slope' => $slope,
                'offset' => $offset,
            ];
        }

        return $normalized;
    }

    public static function apply(array $values, ?DeviceCalibration $calibration): array
    {
        $rawValues = [];

        foreach (self::FIELDS as $field) {
            if (!array_key_exists($field, $values) || $values[$field] === null) {
                continue;
            }

            $rawValues[$field] = $values[$field];
            $setting = $calibration?->settings[$field] ?? ['slope' => 1, 'offset' => 0];
            $values[$field] = ((float) $values[$field] * (float) ($setting['slope'] ?? 1)) + (float) ($setting['offset'] ?? 0);
        }

        return [$values, $rawValues];
    }
}

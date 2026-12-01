<?php

namespace App\Services;

class WaterQualityCalculator
{
    /**
     * Parameter weights for Weighted Arithmetic WQI calculation.
     * Total sum of weights = 1.0 (100%)
     */
    protected const WEIGHTS = [
        'dissolved_oxygen'  => 0.25, // 25% - Vital for aquatic life respiration
        'ph'                => 0.20, // 20% - Chemical stability & toxicity driver
        'water_temperature' => 0.15, // 15% - Metabolic rate & oxygen solubility
        'turbidity_ntu'     => 0.15, // 15% - Water clarity & light penetration
        'orp_mv'            => 0.10, // 10% - Oxidation/Reduction potential & anaerobic status
        'tds_ppm'           => 0.10, // 10% - Total dissolved solids
        'ec_s_m'            => 0.05, // 5%  - Electrical conductivity
    ];

    /**
     * Calculate WQI, Toxicity Score, and Classification from reading values.
     *
     * @param array|object|null $reading Array or Eloquent model containing sensor measurements
     * @return array
     */
    public static function evaluate($reading = null): array
    {
        if (!$reading) {
            return [
                'wqi'             => 0,
                'toxicity_score'  => 0,
                'category_key'    => 'no_data',
                'category_label'  => __('ui.no_data_yet'),
                'tone'            => 'muted',
                'badge_class'     => 'bg-slate-100 text-slate-600 border border-slate-200',
                'action_hint'     => __('ui.no_data_yet'),
                'sub_indices'     => [],
                'has_data'        => false,
            ];
        }

        // Extract values
        $do   = self::getValue($reading, 'dissolved_oxygen');
        $ph   = self::getValue($reading, 'ph');
        $temp = self::getValue($reading, 'water_temperature');
        $turb = self::getValue($reading, 'turbidity_ntu');
        $orp  = self::getValue($reading, 'orp_mv');
        $tds  = self::getValue($reading, 'tds_ppm');
        $ec   = self::getValue($reading, 'ec_s_m');

        $subIndices = [];
        $totalWeight = 0;
        $weightedSum = 0;

        // 1. Dissolved Oxygen (DO) Sub-Index
        if ($do !== null) {
            $q = self::calculateDoSubIndex((float) $do);
            $w = self::WEIGHTS['dissolved_oxygen'];
            $subIndices['dissolved_oxygen'] = [
                'name' => 'Oksigen Terlarut (DO)',
                'val'  => $do,
                'unit' => 'mg/L',
                'score' => round($q, 1),
                'status' => $q >= 80 ? 'good' : ($q >= 50 ? 'watch' : 'risk')
            ];
            $weightedSum += ($q * $w);
            $totalWeight += $w;
        }

        // 2. pH Sub-Index
        if ($ph !== null) {
            $q = self::calculatePhSubIndex((float) $ph);
            $w = self::WEIGHTS['ph'];
            $subIndices['ph'] = [
                'name' => 'Kadar pH',
                'val'  => $ph,
                'unit' => '',
                'score' => round($q, 1),
                'status' => $q >= 80 ? 'good' : ($q >= 50 ? 'watch' : 'risk')
            ];
            $weightedSum += ($q * $w);
            $totalWeight += $w;
        }

        // 3. Water Temperature Sub-Index
        if ($temp !== null) {
            $q = self::calculateTempSubIndex((float) $temp);
            $w = self::WEIGHTS['water_temperature'];
            $subIndices['water_temperature'] = [
                'name' => 'Suhu Air',
                'val'  => $temp,
                'unit' => '°C',
                'score' => round($q, 1),
                'status' => $q >= 80 ? 'good' : ($q >= 50 ? 'watch' : 'risk')
            ];
            $weightedSum += ($q * $w);
            $totalWeight += $w;
        }

        // 4. Turbidity Sub-Index
        if ($turb !== null) {
            $q = self::calculateTurbiditySubIndex((float) $turb);
            $w = self::WEIGHTS['turbidity_ntu'];
            $subIndices['turbidity_ntu'] = [
                'name' => 'Kekeruhan',
                'val'  => $turb,
                'unit' => 'NTU',
                'score' => round($q, 1),
                'status' => $q >= 80 ? 'good' : ($q >= 50 ? 'watch' : 'risk')
            ];
            $weightedSum += ($q * $w);
            $totalWeight += $w;
        }

        // 5. ORP Sub-Index
        if ($orp !== null) {
            $q = self::calculateOrpSubIndex((float) $orp);
            $w = self::WEIGHTS['orp_mv'];
            $subIndices['orp_mv'] = [
                'name' => 'ORP (Redoks)',
                'val'  => $orp,
                'unit' => 'mV',
                'score' => round($q, 1),
                'status' => $q >= 80 ? 'good' : ($q >= 50 ? 'watch' : 'risk')
            ];
            $weightedSum += ($q * $w);
            $totalWeight += $w;
        }

        // 6. TDS Sub-Index
        if ($tds !== null) {
            $q = self::calculateTdsSubIndex((float) $tds);
            $w = self::WEIGHTS['tds_ppm'];
            $subIndices['tds_ppm'] = [
                'name' => 'Padatan Terlarut (TDS)',
                'val'  => $tds,
                'unit' => 'ppm',
                'score' => round($q, 1),
                'status' => $q >= 80 ? 'good' : ($q >= 50 ? 'watch' : 'risk')
            ];
            $weightedSum += ($q * $w);
            $totalWeight += $w;
        }

        // 7. EC Sub-Index
        if ($ec !== null) {
            $q = self::calculateEcSubIndex((float) $ec);
            $w = self::WEIGHTS['ec_s_m'];
            $subIndices['ec_s_m'] = [
                'name' => 'Konduktivitas (EC)',
                'val'  => $ec,
                'unit' => 'S/m',
                'score' => round($q, 1),
                'status' => $q >= 80 ? 'good' : ($q >= 50 ? 'watch' : 'risk')
            ];
            $weightedSum += ($q * $w);
            $totalWeight += $w;
        }

        if ($totalWeight === 0) {
            return [
                'wqi'             => 0,
                'toxicity_score'  => 0,
                'category_key'    => 'no_data',
                'category_label'  => __('ui.no_data_yet'),
                'tone'            => 'muted',
                'badge_class'     => 'bg-slate-100 text-slate-600 border border-slate-200',
                'action_hint'     => __('ui.no_data_yet'),
                'sub_indices'     => [],
                'has_data'        => false,
            ];
        }

        $wqi = round($weightedSum / $totalWeight, 1);
        $wqi = max(0, min(100, $wqi));
        $toxicityScore = round(100 - $wqi, 1);

        // Classification
        if ($wqi >= 80) {
            $categoryKey   = 'pristine';
            $categoryLabel = __('ui.wqi_pristine'); // Sangat Sehat
            $tone          = 'good';
            $badgeClass    = 'bg-emerald-50 text-emerald-700 border border-emerald-300';
            $actionHint    = __('ui.wqi_hint_pristine');
        } elseif ($wqi >= 50) {
            $categoryKey   = 'moderate';
            $categoryLabel = __('ui.wqi_moderate'); // Tercemar Ringan
            $tone          = 'watch';
            $badgeClass    = 'bg-amber-50 text-amber-700 border border-amber-300';
            $actionHint    = __('ui.wqi_hint_moderate');
        } else {
            $categoryKey   = 'toxic';
            $categoryLabel = __('ui.wqi_toxic'); // Tercemar Berat / Beracun
            $tone          = 'risk';
            $badgeClass    = 'bg-rose-50 text-rose-700 border border-rose-300';
            $actionHint    = __('ui.wqi_hint_toxic');
        }

        $insights = ActionableInsightsEngine::generate($reading);

        return [
            'wqi'             => $wqi,
            'toxicity_score'  => $toxicityScore,
            'category_key'    => $categoryKey,
            'category_label'  => $categoryLabel,
            'tone'            => $tone,
            'badge_class'     => $badgeClass,
            'action_hint'     => $actionHint,
            'sub_indices'     => $subIndices,
            'insights'        => $insights,
            'has_data'        => true,
        ];
    }

    private static function calculateDoSubIndex(float $do): float
    {
        if ($do >= 6.5) return 100.0;
        if ($do >= 5.0) return 75.0 + (($do - 5.0) / 1.5) * 25.0;
        if ($do >= 3.0) return 40.0 + (($do - 3.0) / 2.0) * 35.0;
        return max(0.0, ($do / 3.0) * 40.0);
    }

    private static function calculatePhSubIndex(float $ph): float
    {
        if ($ph >= 7.0 && $ph <= 8.0) return 100.0;
        if ($ph >= 6.5 && $ph < 7.0)  return 80.0 + (($ph - 6.5) / 0.5) * 20.0;
        if ($ph > 8.0 && $ph <= 8.5)  return 80.0 + ((8.5 - $ph) / 0.5) * 20.0;
        if ($ph < 6.5) return max(0.0, 80.0 - (6.5 - $ph) * 35.0);
        return max(0.0, 80.0 - ($ph - 8.5) * 35.0);
    }

    private static function calculateTempSubIndex(float $temp): float
    {
        if ($temp >= 25.0 && $temp <= 29.5) return 100.0;
        if ($temp >= 20.0 && $temp < 25.0)  return 70.0 + (($temp - 20.0) / 5.0) * 30.0;
        if ($temp > 29.5 && $temp <= 32.0)  return 70.0 + ((32.0 - $temp) / 2.5) * 30.0;
        if ($temp < 20.0) return max(0.0, 70.0 - (20.0 - $temp) * 8.0);
        return max(0.0, 70.0 - ($temp - 32.0) * 12.0);
    }

    private static function calculateTurbiditySubIndex(float $turb): float
    {
        if ($turb <= 5.0) return 100.0;
        if ($turb <= 25.0) return 75.0 - (($turb - 5.0) / 20.0) * 25.0;
        if ($turb <= 50.0) return 50.0 - (($turb - 25.0) / 25.0) * 30.0;
        return max(0.0, 20.0 - ($turb - 50.0) * 0.4);
    }

    private static function calculateOrpSubIndex(float $orp): float
    {
        if ($orp >= 280.0 && $orp <= 450.0) return 100.0;
        if ($orp >= 180.0 && $orp < 280.0)  return 70.0 + (($orp - 180.0) / 100.0) * 30.0;
        if ($orp >= 100.0 && $orp < 180.0)  return 40.0 + (($orp - 100.0) / 80.0) * 30.0;
        if ($orp < 100.0) return max(0.0, ($orp / 100.0) * 40.0);
        return max(0.0, 100.0 - ($orp - 450.0) * 0.2);
    }

    private static function calculateTdsSubIndex(float $tds): float
    {
        if ($tds <= 300.0) return 100.0;
        if ($tds <= 600.0) return 80.0 - (($tds - 300.0) / 300.0) * 30.0;
        if ($tds <= 1000.0) return 50.0 - (($tds - 600.0) / 400.0) * 30.0;
        return max(0.0, 20.0 - ($tds - 1000.0) * 0.02);
    }

    private static function calculateEcSubIndex(float $ec): float
    {
        if ($ec <= 0.0025) return 100.0;
        if ($ec <= 0.005) return 80.0 - (($ec - 0.0025) / 0.0025) * 35.0;
        return max(0.0, 45.0 - (($ec - 0.005) / 0.005) * 45.0);
    }

    private static function getValue($item, string $key)
    {
        if (is_array($item)) {
            return $item[$key] ?? null;
        }
        if (is_object($item)) {
            return $item->{$key} ?? null;
        }
        return null;
    }
}

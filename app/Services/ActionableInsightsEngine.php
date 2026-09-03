<?php

namespace App\Services;

class ActionableInsightsEngine
{
    /**
     * Analyze sensor reading and generate list of actionable insights/mitigations.
     *
     * @param array|object|null $reading
     * @return array
     */
    public static function generate($reading = null): array
    {
        if (!$reading) {
            return [];
        }

        $do   = self::getValue($reading, 'dissolved_oxygen');
        $ph   = self::getValue($reading, 'ph');
        $temp = self::getValue($reading, 'water_temperature');
        $turb = self::getValue($reading, 'turbidity_ntu');
        $orp  = self::getValue($reading, 'orp_mv');
        $tds  = self::getValue($reading, 'tds_ppm');
        $ec   = self::getValue($reading, 'ec_s_m');

        $insights = [];

        // ─────────────────────────────────────────────────────────────
        // 1. COMPOUND / SYNERGISTIC CONDITIONS (HIGH RISK)
        // ─────────────────────────────────────────────────────────────

        // High pH + High Temp -> Free Ammonia (NH3) Toxicity Spike
        if ($ph !== null && $ph >= 8.3 && $temp !== null && $temp >= 29.0) {
            $insights[] = [
                'type'        => 'compound_ammonia',
                'severity'    => 'danger', // danger | warning | info | success
                'urgency'     => __('ui.urgency_emergency'),
                'parameter'   => 'pH & Suhu Air',
                'icon'        => 'fa-solid fa-skull-crossbones',
                'icon_bg'     => 'bg-rose-100 text-rose-700',
                'badge_class' => 'bg-rose-50 text-rose-700 border-rose-200',
                'title'       => __('ui.insight_ammonia_title'),
                'action'      => __('ui.insight_ammonia_action'),
                'priority'    => 1,
            ];
        }

        // Low DO + Low ORP -> Anaerobic Bottom Sump & H2S Poisoning
        if ($do !== null && $do < 3.5 && $orp !== null && $orp < 150) {
            $insights[] = [
                'type'        => 'compound_anoxic',
                'severity'    => 'danger',
                'urgency'     => __('ui.urgency_emergency'),
                'parameter'   => 'DO & ORP (Redoks)',
                'icon'        => 'fa-solid fa-biohazard',
                'icon_bg'     => 'bg-rose-100 text-rose-700',
                'badge_class' => 'bg-rose-50 text-rose-700 border-rose-200',
                'title'       => __('ui.insight_anoxic_title'),
                'action'      => __('ui.insight_anoxic_action'),
                'priority'    => 2,
            ];
        }

        // ─────────────────────────────────────────────────────────────
        // 2. DISSOLVED OXYGEN (DO)
        // ─────────────────────────────────────────────────────────────
        if ($do !== null) {
            $doVal = (float) $do;
            if ($doVal < 3.0) {
                $insights[] = [
                    'type'        => 'do_critical',
                    'severity'    => 'danger',
                    'urgency'     => __('ui.urgency_emergency'),
                    'parameter'   => 'Dissolved Oxygen (DO)',
                    'icon'        => 'fa-solid fa-fan',
                    'icon_bg'     => 'bg-rose-100 text-rose-700',
                    'badge_class' => 'bg-rose-50 text-rose-700 border-rose-200',
                    'title'       => __('ui.insight_do_critical_title'),
                    'action'      => __('ui.insight_do_critical_action', ['val' => $doVal]),
                    'priority'    => 3,
                ];
            } elseif ($doVal < 5.0) {
                $insights[] = [
                    'type'        => 'do_warning',
                    'severity'    => 'warning',
                    'urgency'     => __('ui.urgency_warning'),
                    'parameter'   => 'Dissolved Oxygen (DO)',
                    'icon'        => 'fa-solid fa-wind',
                    'icon_bg'     => 'bg-amber-100 text-amber-700',
                    'badge_class' => 'bg-amber-50 text-amber-700 border-amber-200',
                    'title'       => __('ui.insight_do_warning_title'),
                    'action'      => __('ui.insight_do_warning_action', ['val' => $doVal]),
                    'priority'    => 5,
                ];
            }
        }

        // ─────────────────────────────────────────────────────────────
        // 3. pH LEVEL
        // ─────────────────────────────────────────────────────────────
        if ($ph !== null) {
            $phVal = (float) $ph;
            if ($phVal < 6.5) {
                $isCrit = $phVal < 6.0;
                $insights[] = [
                    'type'        => 'ph_low',
                    'severity'    => $isCrit ? 'danger' : 'warning',
                    'urgency'     => $isCrit ? __('ui.urgency_emergency') : __('ui.urgency_warning'),
                    'parameter'   => 'pH Level',
                    'icon'        => 'fa-solid fa-vial',
                    'icon_bg'     => $isCrit ? 'bg-rose-100 text-rose-700' : 'bg-amber-100 text-amber-700',
                    'badge_class' => $isCrit ? 'bg-rose-50 text-rose-700 border-rose-200' : 'bg-amber-50 text-amber-700 border-amber-200',
                    'title'       => __('ui.insight_ph_low_title'),
                    'action'      => __('ui.insight_ph_low_action', ['val' => $phVal]),
                    'priority'    => 4,
                ];
            } elseif ($phVal > 8.5) {
                $isCrit = $phVal > 9.0;
                $insights[] = [
                    'type'        => 'ph_high',
                    'severity'    => $isCrit ? 'danger' : 'warning',
                    'urgency'     => $isCrit ? __('ui.urgency_emergency') : __('ui.urgency_warning'),
                    'parameter'   => 'pH Level',
                    'icon'        => 'fa-solid fa-flask',
                    'icon_bg'     => $isCrit ? 'bg-rose-100 text-rose-700' : 'bg-amber-100 text-amber-700',
                    'badge_class' => $isCrit ? 'bg-rose-50 text-rose-700 border-rose-200' : 'bg-amber-50 text-amber-700 border-amber-200',
                    'title'       => __('ui.insight_ph_high_title'),
                    'action'      => __('ui.insight_ph_high_action', ['val' => $phVal]),
                    'priority'    => 4,
                ];
            }
        }

        // ─────────────────────────────────────────────────────────────
        // 4. TURBIDITY (NTU)
        // ─────────────────────────────────────────────────────────────
        if ($turb !== null) {
            $turbVal = (float) $turb;
            if ($turbVal > 30.0) {
                $isCrit = $turbVal > 50.0;
                $insights[] = [
                    'type'        => 'turbidity_high',
                    'severity'    => $isCrit ? 'danger' : 'warning',
                    'urgency'     => $isCrit ? __('ui.urgency_emergency') : __('ui.urgency_warning'),
                    'parameter'   => 'Kekeruhan (Turbidity)',
                    'icon'        => 'fa-solid fa-water',
                    'icon_bg'     => $isCrit ? 'bg-rose-100 text-rose-700' : 'bg-amber-100 text-amber-700',
                    'badge_class' => $isCrit ? 'bg-rose-50 text-rose-700 border-rose-200' : 'bg-amber-50 text-amber-700 border-amber-200',
                    'title'       => __('ui.insight_turbidity_high_title'),
                    'action'      => __('ui.insight_turbidity_high_action', ['val' => $turbVal]),
                    'priority'    => 6,
                ];
            }
        }

        // ─────────────────────────────────────────────────────────────
        // 5. ORP (mV)
        // ─────────────────────────────────────────────────────────────
        if ($orp !== null) {
            $orpVal = (float) $orp;
            if ($orpVal < 150.0) {
                $isCrit = $orpVal < 100.0;
                $insights[] = [
                    'type'        => 'orp_low',
                    'severity'    => $isCrit ? 'danger' : 'warning',
                    'urgency'     => $isCrit ? __('ui.urgency_emergency') : __('ui.urgency_warning'),
                    'parameter'   => 'ORP (Potensial Redoks)',
                    'icon'        => 'fa-solid fa-bolt',
                    'icon_bg'     => $isCrit ? 'bg-rose-100 text-rose-700' : 'bg-amber-100 text-amber-700',
                    'badge_class' => $isCrit ? 'bg-rose-50 text-rose-700 border-rose-200' : 'bg-amber-50 text-amber-700 border-amber-200',
                    'title'       => __('ui.insight_orp_low_title'),
                    'action'      => __('ui.insight_orp_low_action', ['val' => $orpVal]),
                    'priority'    => 7,
                ];
            }
        }

        // ─────────────────────────────────────────────────────────────
        // 6. WATER TEMPERATURE
        // ─────────────────────────────────────────────────────────────
        if ($temp !== null) {
            $tempVal = (float) $temp;
            if ($tempVal > 31.0) {
                $insights[] = [
                    'type'        => 'temp_high',
                    'severity'    => 'warning',
                    'urgency'     => __('ui.urgency_warning'),
                    'parameter'   => 'Suhu Air',
                    'icon'        => 'fa-solid fa-temperature-arrow-up',
                    'icon_bg'     => 'bg-amber-100 text-amber-700',
                    'badge_class' => 'bg-amber-50 text-amber-700 border-amber-200',
                    'title'       => __('ui.insight_temp_high_title'),
                    'action'      => __('ui.insight_temp_high_action', ['val' => $tempVal]),
                    'priority'    => 8,
                ];
            } elseif ($tempVal < 22.0) {
                $insights[] = [
                    'type'        => 'temp_low',
                    'severity'    => 'warning',
                    'urgency'     => __('ui.urgency_warning'),
                    'parameter'   => 'Suhu Air',
                    'icon'        => 'fa-solid fa-temperature-arrow-down',
                    'icon_bg'     => 'bg-blue-100 text-blue-700',
                    'badge_class' => 'bg-blue-50 text-blue-700 border-blue-200',
                    'title'       => __('ui.insight_temp_low_title'),
                    'action'      => __('ui.insight_temp_low_action', ['val' => $tempVal]),
                    'priority'    => 8,
                ];
            }
        }

        // ─────────────────────────────────────────────────────────────
        // 7. TDS & EC
        // ─────────────────────────────────────────────────────────────
        if ($tds !== null && (float) $tds > 800) {
            $tdsVal = (float) $tds;
            $insights[] = [
                'type'        => 'tds_high',
                'severity'    => 'warning',
                'urgency'     => __('ui.urgency_warning'),
                'parameter'   => 'TDS / Salinitas',
                'icon'        => 'fa-solid fa-filter',
                'icon_bg'     => 'bg-amber-100 text-amber-700',
                'badge_class' => 'bg-amber-50 text-amber-700 border-amber-200',
                'title'       => __('ui.insight_tds_high_title'),
                'action'      => __('ui.insight_tds_high_action', ['val' => $tdsVal]),
                'priority'    => 9,
            ];
        }

        // Sort insights by priority (Emergency first)
        usort($insights, fn ($a, $b) => $a['priority'] <=> $b['priority']);

        // If no issues detected, return optimal all-clear badge
        if (empty($insights)) {
            $insights[] = [
                'type'        => 'all_optimal',
                'severity'    => 'success',
                'urgency'     => __('ui.urgency_optimal'),
                'parameter'   => 'Semua Sensor',
                'icon'        => 'fa-solid fa-circle-check',
                'icon_bg'     => 'bg-emerald-100 text-emerald-700',
                'badge_class' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                'title'       => __('ui.insight_all_optimal_title'),
                'action'      => __('ui.insight_all_optimal_action'),
                'priority'    => 99,
            ];
        }

        return $insights;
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

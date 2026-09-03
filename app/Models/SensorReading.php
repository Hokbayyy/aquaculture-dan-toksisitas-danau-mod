<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $device_id
 * @property float|null $env_temperature
 * @property float|null $water_temperature
 * @property float|null $ph
 * @property float|null $dissolved_oxygen
 * @property float|null $risk_level
 * @property float|null $turbidity_ntu
 * @property float|null $ec_s_m
 * @property float|null $tds_ppm
 * @property float|null $orp_mv
 * @property string $reading_time
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * 
 * @property-read Device $device
 * 
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SensorReading newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SensorReading newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SensorReading query()
 */
class SensorReading extends Model
{
    use HasFactory;

    protected $fillable = [
        'device_id',
        'device_calibration_id',
        'env_temperature',
        'water_temperature',
        'ph',
        'dissolved_oxygen',
        'risk_level',
        'raw_values',
        'turbidity_ntu',
        'ec_s_m',
        'tds_ppm',
        'tds_ec_mod',
        'orp_mv',
        'reading_time'
    ];

    protected $casts = [
        'reading_time' => 'datetime',
        'raw_values' => 'array',
    ];

    public function device(): BelongsTo
    {
        return $this->belongsTo(Device::class);
    }

    public function calibration(): BelongsTo
    {
        return $this->belongsTo(DeviceCalibration::class, 'device_calibration_id');
    }

    /**
     * Get aggregate Water Quality Index (WQI) and Lake Toxicity assessment.
     */
    public function getWaterQualityAttribute(): array
    {
        return \App\Services\WaterQualityCalculator::evaluate($this);
    }

    public function getWqiScoreAttribute(): float
    {
        return $this->water_quality['wqi'] ?? 0.0;
    }

    public function getToxicityScoreAttribute(): float
    {
        return $this->water_quality['toxicity_score'] ?? 0.0;
    }
}
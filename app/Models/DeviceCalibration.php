<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DeviceCalibration extends Model
{
    use HasFactory;

    protected $fillable = [
        'device_id',
        'user_id',
        'settings',
        'notes',
        'calibrated_at',
        'deactivated_at',
    ];

    protected $casts = [
        'settings' => 'array',
        'calibrated_at' => 'datetime',
        'deactivated_at' => 'datetime',
    ];

    public function device(): BelongsTo
    {
        return $this->belongsTo(Device::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}

<?php

namespace App\Events;

use App\Models\Device;
use App\Models\SensorReading;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class TelemetryReceived implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public Device $device;
    public SensorReading $reading;
    public ?array $wqi;
    public string $source;

    /**
     * Create a new event instance.
     */
    public function __construct(Device $device, SensorReading $reading, ?array $wqi = null, string $source = 'mqtt')
    {
        $this->device = $device;
        $this->reading = $reading;
        $this->wqi = $wqi;
        $this->source = $source;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array
    {
        return [
            new Channel('telemetry.device.' . $this->device->id),
            new Channel('telemetry.user.' . $this->device->user_id),
        ];
    }

    /**
     * The event's broadcast name.
     */
    public function broadcastAs(): string
    {
        return 'TelemetryReceived';
    }

    /**
     * Get the data to broadcast.
     *
     * @return array<string, mixed>
     */
    public function broadcastWith(): array
    {
        return [
            'device' => [
                'id'          => $this->device->id,
                'name'        => $this->device->name,
                'device_code' => $this->device->device_code,
                'user_id'     => $this->device->user_id,
                'is_online'   => true,
            ],
            'reading' => [
                'id'                     => $this->reading->id,
                'water_temperature'      => (float) $this->reading->water_temperature,
                'ph'                     => (float) $this->reading->ph,
                'dissolved_oxygen'       => (float) $this->reading->dissolved_oxygen,
                'turbidity_ntu'          => $this->reading->turbidity_ntu !== null ? (float) $this->reading->turbidity_ntu : null,
                'ec_s_m'                 => $this->reading->ec_s_m !== null ? (float) $this->reading->ec_s_m : null,
                'tds_ppm'                => $this->reading->tds_ppm !== null ? (float) $this->reading->tds_ppm : null,
                'tds_ec_mod'             => $this->reading->tds_ec_mod !== null ? (float) $this->reading->tds_ec_mod : null,
                'orp_mv'                 => $this->reading->orp_mv !== null ? (float) $this->reading->orp_mv : null,
                'risk_level'             => (float) $this->reading->risk_level,
                'reading_time'           => $this->reading->reading_time?->toISOString() ?? now()->toISOString(),
                'reading_time_formatted' => $this->reading->reading_time ? $this->reading->reading_time->format('d M Y, H:i:s') : now()->format('d M Y, H:i:s'),
                'raw_values'             => $this->reading->raw_values,
            ],
            'wqi'    => $this->wqi,
            'source' => $this->source,
        ];
    }
}

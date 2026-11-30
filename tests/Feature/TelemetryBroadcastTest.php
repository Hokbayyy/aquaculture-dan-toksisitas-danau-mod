<?php

namespace Tests\Feature;

use App\Events\TelemetryReceived;
use App\Models\Device;
use App\Models\User;
use App\Services\TelemetryIngestionService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;

class TelemetryBroadcastTest extends TestCase
{
    use RefreshDatabase;

    public function test_telemetry_ingestion_dispatches_broadcast_event()
    {
        Event::fake([TelemetryReceived::class]);

        $user = User::factory()->create();
        $device = Device::factory()->create([
            'user_id'     => $user->id,
            'device_code' => 'TEST-REVERB-01',
        ]);

        $service = new TelemetryIngestionService();
        $service->ingest([
            'device_code'       => 'TEST-REVERB-01',
            'water_temperature' => 28.5,
            'ph'                => 7.4,
            'dissolved_oxygen'  => 6.8,
            'turbidity_ntu'     => 12.3,
            'tds_ppm'           => 145.0,
            'risk_level'        => 10.0,
        ], 'mqtt');

        Event::assertDispatched(TelemetryReceived::class, function ($event) use ($device, $user) {
            $channels = $event->broadcastOn();
            $channelNames = array_map(fn($c) => $c->name, $channels);

            $this->assertContains('telemetry.device.' . $device->id, $channelNames);
            $this->assertContains('telemetry.user.' . $user->id, $channelNames);
            $this->assertEquals('TelemetryReceived', $event->broadcastAs());

            $payload = $event->broadcastWith();
            $this->assertEquals($device->id, $payload['device']['id']);
            $this->assertEquals(28.5, $payload['reading']['water_temperature']);
            $this->assertEquals(7.4, $payload['reading']['ph']);
            $this->assertEquals(6.8, $payload['reading']['dissolved_oxygen']);
            $this->assertEquals('mqtt', $payload['source']);

            return true;
        });
    }
}

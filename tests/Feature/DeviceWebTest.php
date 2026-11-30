<?php

namespace Tests\Feature;

use App\Models\Device;
use App\Models\User;
use App\Services\TelemetryIngestionService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DeviceWebTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_view_device_list()
    {
        $user = User::factory()->create(['role' => 'user']);
        Device::factory()->count(3)->create(['user_id' => $user->id]);

        $response = $this->actingAs($user)->get(route('devices.index'));

        $response->assertOk();
        $response->assertSee('Daftar Perangkat');
        $response->assertSee('Komunikasi Sensor via MQTT');
    }

    public function test_user_can_view_device_detail()
    {
        $user = User::factory()->create(['role' => 'user']);
        $device = Device::factory()->create(['user_id' => $user->id, 'name' => 'Kolam Utama']);

        $response = $this->actingAs($user)->get(route('devices.show', $device->id));

        $response->assertOk();
        $response->assertSee('Kolam Utama');
        $response->assertSee($device->device_code);
        $response->assertSee('Edit Perangkat');
        $response->assertSee('Hapus');
    }

    public function test_user_can_view_device_edit_page()
    {
        $user = User::factory()->create(['role' => 'user']);
        $device = Device::factory()->create(['user_id' => $user->id, 'name' => 'Kolam Edit Test']);

        $response = $this->actingAs($user)->get(route('devices.edit', $device));

        $response->assertOk();
        $response->assertSee('Kolam Edit Test');
        $response->assertSee('Simpan Perubahan');
        $response->assertSee('Zona Bahaya');
    }

    public function test_user_can_update_device()
    {
        $user = User::factory()->create(['role' => 'user']);
        $device = Device::factory()->create(['user_id' => $user->id, 'name' => 'Nama Lama']);

        $response = $this->actingAs($user)->put(route('devices.update', $device), [
            'name' => 'Nama Baru Disimpan',
            'location' => 'Zona 5 Waduk',
            'description' => 'Deskripsi baru',
            'redirect_to' => 'index',
        ]);

        $response->assertRedirect(route('devices.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('devices', [
            'id' => $device->id,
            'name' => 'Nama Baru Disimpan',
            'location' => 'Zona 5 Waduk',
        ]);
    }

    public function test_user_cannot_update_other_users_device()
    {
        $user1 = User::factory()->create(['role' => 'user']);
        $user2 = User::factory()->create(['role' => 'user']);
        $device = Device::factory()->create(['user_id' => $user1->id, 'name' => 'Milik User 1']);

        $response = $this->actingAs($user2)->put(route('devices.update', $device), [
            'name' => 'Nama Diubah Pembajak',
        ]);

        $response->assertForbidden();
    }

    public function test_user_can_delete_device()
    {
        $user = User::factory()->create(['role' => 'user']);
        $device = Device::factory()->create(['user_id' => $user->id, 'name' => 'Akan Dihapus']);

        $response = $this->actingAs($user)->delete(route('devices.destroy', $device));

        $response->assertRedirect(route('devices.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseMissing('devices', [
            'id' => $device->id,
        ]);
    }

    public function test_user_cannot_delete_other_users_device()
    {
        $user1 = User::factory()->create(['role' => 'user']);
        $user2 = User::factory()->create(['role' => 'user']);
        $device = Device::factory()->create(['user_id' => $user1->id, 'name' => 'Milik User 1']);

        $response = $this->actingAs($user2)->delete(route('devices.destroy', $device));

        $response->assertForbidden();
        $this->assertDatabaseHas('devices', ['id' => $device->id]);
    }

    public function test_telemetry_service_ingests_data_correctly()
    {
        $user = User::factory()->create(['role' => 'user']);
        $device = Device::factory()->create(['user_id' => $user->id]);

        $service = app(TelemetryIngestionService::class);
        $result = $service->ingest([
            'device_code' => $device->device_code,
            'water_temperature' => 27.5,
            'ph' => 7.2,
            'dissolved_oxygen' => 6.5,
            'turbidity_ntu' => 10.0,
            'ec_s_m' => 300,
            'tds_ppm' => 150,
            'orp_mv' => 250,
        ], 'mqtt');

        $this->assertEquals('success', $result['status']);
        $this->assertEquals('mqtt', $result['source']);
        $this->assertNotNull($result['reading']->id);
        $this->assertDatabaseHas('sensor_readings', [
            'device_id' => $device->id,
            'ph' => 7.2,
        ]);
        $this->assertDatabaseHas('water_quality_readings', [
            'device_id' => $device->id,
            'turbidity_ntu' => 10.0,
        ]);
    }

    public function test_http_sensor_data_endpoint_works()
    {
        $user = User::factory()->create(['role' => 'user']);
        $device = Device::factory()->create(['user_id' => $user->id]);

        $response = $this->postJson('/api/sensor-data', [
            'device_code' => $device->device_code,
            'water_temperature' => 26.8,
            'ph' => 7.5,
            'dissolved_oxygen' => 7.0,
            'turbidity_ntu' => 8.5,
            'ec_s_m' => 290,
            'tds_ppm' => 145,
            'orp_mv' => 260,
        ]);

        $response->assertStatus(201);
        $response->assertJson([
            'status' => 'success',
        ]);

        $this->assertDatabaseHas('sensor_readings', [
            'device_id' => $device->id,
            'ph' => 7.5,
        ]);
    }
}

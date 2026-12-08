<?php

namespace Tests\Feature;

use App\Models\Device;
use App\Models\SensorReading;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminWorkspaceTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_glassy_admin_dashboard_and_user_pages(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $member = User::factory()->create(['role' => 'user', 'name' => 'Operator Kolam']);

        $device = Device::create([
            'user_id' => $member->id,
            'name' => 'Sensor Kolam A',
            'device_code' => 'AQUA-TEST-01',
            'location' => 'Zona Utara',
        ]);

        SensorReading::create([
            'device_id' => $device->id,
            'water_temperature' => 27.5,
            'ph' => 7.2,
            'dissolved_oxygen' => 6.4,
            'risk_level' => 0.15,
            'reading_time' => now(),
        ]);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('gd-app')
            ->assertSee('AQUASMART')
            ->assertSee('Pusat Kendali');

        $this->actingAs($admin)
            ->get(route('users.index'))
            ->assertOk()
            ->assertSee('gd-app')
            ->assertSee('Operator Kolam');

        $this->actingAs($admin)
            ->get(route('users.create'))
            ->assertOk()
            ->assertSee('Tambah Pengguna Baru')
            ->assertSee('gd-app');

        $this->actingAs($admin)
            ->get(route('users.edit', $member))
            ->assertOk()
            ->assertSee('Edit Pengguna')
            ->assertSee('Operator Kolam');
    }

    public function test_regular_user_cannot_access_admin_workspace(): void
    {
        $member = User::factory()->create(['role' => 'user']);

        $this->actingAs($member)
            ->get(route('admin.dashboard'))
            ->assertForbidden();

        $this->actingAs($member)
            ->get(route('users.index'))
            ->assertForbidden();
    }

    public function test_database_seeder_seeds_only_default_admin_user(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertSame(1, User::count());
        $this->assertSame(0, Device::count());
        $this->assertSame(0, SensorReading::count());

        $admin = User::where('email', 'admin@stasrg.com')->first();
        $this->assertNotNull($admin);
        $this->assertSame('admin', $admin->role);
        $this->assertNotNull($admin->email_verified_at);
        $this->assertTrue(Hash::check('P@ssword123', $admin->password));
    }
}

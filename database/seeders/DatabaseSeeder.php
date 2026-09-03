<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Device;
use App\Models\SensorReading;
use App\Models\WaterQualityReading;
use App\Models\FishFeeding;
use App\Models\Product;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Create or Update Users
        $admin = User::firstOrCreate(
            ['email' => 'admin@aquasmart.com'],
            [
                'name' => 'Admin AquaSmart',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '081234567890',
            ]
        );

        $testUser = User::firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'password' => Hash::make('password'),
                'role' => 'user',
                'phone' => '081315143774',
            ]
        );

        $demoUser = User::firstOrCreate(
            ['email' => 'user@aquasmart.com'],
            [
                'name' => 'Aquaculture Specialist',
                'password' => Hash::make('password'),
                'role' => 'user',
                'phone' => '082198765432',
            ]
        );

        // 2. Create Devices for Test User
        $devicesData = [
            [
                'device_code' => 'AQUA-POND-01',
                'name' => 'Kolam Nila Utama #1',
                'user_id' => $testUser->id,
                'location' => 'Waduk Cirata Blok A-4',
                'description' => 'Monitoring kolam pembesaran ikan nila intensif dengan buoy telemetri multi-sensor real-time.',
            ],
            [
                'device_code' => 'AQUA-POND-02',
                'name' => 'Tambak Udang Vaname #3',
                'user_id' => $testUser->id,
                'location' => 'Pesisir Karawang Sektor 4',
                'description' => 'Sensor telemetri kualitas air tambak air payau intensif untuk budidaya udang vaname.',
            ],
            [
                'device_code' => 'AQUA-POND-03',
                'name' => 'Kolam Bioflok Lele #2',
                'user_id' => $testUser->id,
                'location' => 'Subang Cluster Bioflok B',
                'description' => 'Sistem bioflok lele dengan pengawasan pH, Suhu, dan Dissolved Oxygen konstan.',
            ],
            [
                'device_code' => 'AQUA-LAKE-01',
                'name' => 'Danau Situ Cisanti Buoy #1',
                'user_id' => $testUser->id,
                'location' => 'Hulu Citarum, Bandung',
                'description' => 'Stasiun pengawasan kualitas air danau konservasi mata air dan ekosistem perairan.',
            ],
        ];

        $devices = [];
        foreach ($devicesData as $dev) {
            $devices[] = Device::firstOrCreate(
                ['device_code' => $dev['device_code']],
                $dev
            );
        }

        // 3. Seed Realistic Sensor Readings (Time-series data for the last 5 days)
        $now = Carbon::now();

        foreach ($devices as $index => $device) {
            // Cek apakah sudah ada readings untuk device ini
            $existingCount = SensorReading::where('device_id', $device->id)->count();
            if ($existingCount >= 30) {
                continue; // Sudah ada data yang cukup
            }

            // Generate 36 titik data per device (setiap 30 menit ke belakang)
            for ($i = 0; $i < 36; $i++) {
                $time = $now->copy()->subMinutes($i * 25 + rand(0, 5));

                // Fluktuasi suhu realistis (suhu naik siang hari, turun malam hari)
                $hour = $time->hour;
                $baseTemp = ($hour >= 11 && $hour <= 15) ? 29.5 : (($hour >= 0 && $hour <= 6) ? 26.8 : 28.2);
                $temp = round($baseTemp + (rand(-10, 10) / 10), 1);

                $ph = round(7.2 + (rand(-5, 6) / 10), 2);
                $do = round(6.2 + (rand(-10, 12) / 10), 1);
                $turbidity = round(3.5 + (rand(-8, 15) / 10), 2);
                $ec = round(0.0018 + (rand(-3, 4) / 10000), 4);
                $tds = rand(210, 265);
                $orp = rand(240, 340);
                $risk = round(rand(2, 12) / 100, 2);

                SensorReading::create([
                    'device_id' => $device->id,
                    'water_temperature' => $temp,
                    'ph' => $ph,
                    'dissolved_oxygen' => $do,
                    'turbidity_ntu' => $turbidity,
                    'ec_s_m' => $ec,
                    'tds_ppm' => $tds,
                    'tds_ec_mod' => round(0.58 + (rand(-2, 3) / 100), 2),
                    'orp_mv' => $orp,
                    'risk_level' => $risk,
                    'reading_time' => $time,
                    'created_at' => $time,
                    'updated_at' => $time,
                ]);

                WaterQualityReading::create([
                    'device_id' => $device->id,
                    'turbidity_ntu' => $turbidity,
                    'ec_s_m' => $ec,
                    'tds_ppm' => $tds,
                    'orp_mv' => $orp,
                    'risk_level' => $risk,
                    'reading_time' => $time,
                    'created_at' => $time,
                    'updated_at' => $time,
                ]);
            }
        }

        // 4. Seed Fish Feedings (Pemberian Pakan Ikan)
        $feedingCount = FishFeeding::where('user_id', $testUser->id)->count();
        if ($feedingCount < 5) {
            $feedings = [
                [
                    'user_id' => $testUser->id,
                    'fish_name' => 'Ikan Nila Merah',
                    'feed_type' => 'Pelet Terapung Prima Feed LP-2',
                    'feeding_time' => $now->copy()->setTime(7, 30),
                    'feed_weight' => 25.0,
                    'fish_weight' => 125.5,
                    'fish_count' => 2500,
                    'notes' => 'Pemberian pakan pagi hari. Nafsu makan ikan sangat aktif, kondisi air jernih.',
                ],
                [
                    'user_id' => $testUser->id,
                    'fish_name' => 'Ikan Nila Merah',
                    'feed_type' => 'Pelet Terapung Prima Feed LP-2',
                    'feeding_time' => $now->copy()->setTime(16, 0),
                    'feed_weight' => 25.0,
                    'fish_weight' => 126.0,
                    'fish_count' => 2500,
                    'notes' => 'Pemberian pakan sore hari. Aerator diaktifkan menjelang malam.',
                ],
                [
                    'user_id' => $testUser->id,
                    'fish_name' => 'Udang Vaname',
                    'feed_type' => 'Crumble Protein Tinggi 38%',
                    'feeding_time' => $now->copy()->subDay()->setTime(6, 0),
                    'feed_weight' => 15.0,
                    'fish_weight' => 88.0,
                    'fish_count' => 15000,
                    'notes' => 'Anco pakan dicek 2 jam setelah pemberian, pakan habis 95%.',
                ],
                [
                    'user_id' => $testUser->id,
                    'fish_name' => 'Udang Vaname',
                    'feed_type' => 'Crumble Protein Tinggi 38%',
                    'feeding_time' => $now->copy()->subDay()->setTime(18, 30),
                    'feed_weight' => 18.0,
                    'fish_weight' => 88.5,
                    'fish_count' => 15000,
                    'notes' => 'Pemberian pakan malam. Suhu air stabil di 28.5°C.',
                ],
                [
                    'user_id' => $testUser->id,
                    'fish_name' => 'Ikan Lele Sangkuriang',
                    'feed_type' => 'Pelet Apung Hi-Pro-Vite 781',
                    'feeding_time' => $now->copy()->subDays(2)->setTime(8, 0),
                    'feed_weight' => 30.0,
                    'fish_weight' => 215.0,
                    'fish_count' => 5000,
                    'notes' => 'Sampling bobot ikan mingguan: pertumbuhan rata-rata naik 15% dari pekan lalu.',
                ],
            ];

            foreach ($feedings as $f) {
                FishFeeding::create($f);
            }
        }

        // 5. Seed Products (Katalog Alat IoT & Sensor)
        $productCount = Product::count();
        if ($productCount < 4) {
            $products = [
                [
                    'nama' => 'AquaSmart Buoy Station v2.0',
                    'category' => 'IoT Hardware',
                    'harga' => 12500000,
                    'jumlah' => 10,
                    'photo' => null,
                ],
                [
                    'nama' => 'Sensor Probe pH Multi-Range Industri',
                    'category' => 'Sensor Probe',
                    'harga' => 850000,
                    'jumlah' => 25,
                    'photo' => null,
                ],
                [
                    'nama' => 'Optical Dissolved Oxygen (DO) Sensor',
                    'category' => 'Sensor Probe',
                    'harga' => 2750000,
                    'jumlah' => 15,
                    'photo' => null,
                ],
                [
                    'nama' => 'Smart Auto Feeder Kolam 50kg Kapasitas',
                    'category' => 'Automation',
                    'harga' => 3400000,
                    'jumlah' => 8,
                    'photo' => null,
                ],
                [
                    'nama' => 'Kit Kalibrasi Sensor Buffer pH 4.01 & 7.00',
                    'category' => 'Accessories',
                    'harga' => 185000,
                    'jumlah' => 50,
                    'photo' => null,
                ],
            ];

            foreach ($products as $p) {
                Product::create($p);
            }
        }
    }
}

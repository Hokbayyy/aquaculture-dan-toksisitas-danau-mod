<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Device;
use App\Models\SensorReading;
use App\Models\WaterQualityReading;
use App\Models\DeviceCalibration;
use App\Models\FishFeeding;
use App\Models\Product;
use App\Models\Cart;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $now = Carbon::now();

        // ==========================================
        // 1. CREATE OR UPDATE STANDARD USERS
        // ==========================================
        $defaultUsers = [
            [
                'email' => 'admin@aquasmart.com',
                'name' => 'Admin AquaSmart',
                'role' => 'admin',
                'phone' => '081234567890',
            ],
            [
                'email' => 'test@example.com',
                'name' => 'Test User',
                'role' => 'user',
                'phone' => '081315143774',
            ],
            [
                'email' => 'fatin.tsani@gmail.com',
                'name' => 'Fatin Muflihuts Tsani',
                'role' => 'user',
                'phone' => '081315143774',
            ],
            [
                'email' => 'fatin.tsani231@gmail.com',
                'name' => 'Fatin Muflihuts Tsani',
                'role' => 'user',
                'phone' => '081315143774',
            ],
            [
                'email' => 'user@aquasmart.com',
                'name' => 'Aquaculture Specialist',
                'role' => 'user',
                'phone' => '082198765432',
            ],
            [
                'email' => 'budi.santoso@aquasmart.com',
                'name' => 'Budi Santoso',
                'role' => 'user',
                'phone' => '085712345678',
            ],
            [
                'email' => 'dr.dewi.lestari@limnologi.ac.id',
                'name' => 'Dr. Dewi Lestari',
                'role' => 'user',
                'phone' => '081198761234',
            ],
            [
                'email' => 'hendra.wijaya@ciratafish.id',
                'name' => 'Hendra Wijaya',
                'role' => 'user',
                'phone' => '087812983456',
            ],
            [
                'email' => 'siti.aminah@bioflokjaya.com',
                'name' => 'Siti Aminah',
                'role' => 'user',
                'phone' => '089678123490',
            ],
            [
                'email' => 'agus.hermawan@iot-teknisi.id',
                'name' => 'Agus Hermawan',
                'role' => 'admin',
                'phone' => '081345678901',
            ],
        ];

        foreach ($defaultUsers as $u) {
            User::updateOrCreate(
                ['email' => $u['email']],
                [
                    'name' => $u['name'],
                    'password' => Hash::make('password'),
                    'role' => $u['role'],
                    'phone' => $u['phone'],
                ]
            );
        }

        // Ambil SEMUA pengguna yang ada di database
        $allUsers = User::all();
        $adminUser = User::where('role', 'admin')->first() ?? $allUsers->first();

        // ==========================================
        // 2. CREATE / ENSURE DEVICES FOR EVERY USER
        // ==========================================
        $deviceTemplates = [
            [
                'suffix' => 'POND-01',
                'name' => 'Kolam Nila Utama #1',
                'location' => 'Waduk Cirata Blok A-4',
                'description' => 'Monitoring kolam pembesaran ikan nila intensif dengan buoy telemetri multi-sensor real-time.',
            ],
            [
                'suffix' => 'TAMBAK-02',
                'name' => 'Tambak Udang Vaname #3',
                'location' => 'Pesisir Karawang Sektor 4',
                'description' => 'Sensor telemetri kualitas air tambak air payau intensif untuk budidaya udang vaname.',
            ],
            [
                'suffix' => 'BIOFLOK-03',
                'name' => 'Kolam Bioflok Lele #2',
                'location' => 'Subang Cluster Bioflok B',
                'description' => 'Sistem bioflok lele dengan pengawasan pH, Suhu, dan Dissolved Oxygen konstan.',
            ],
            [
                'suffix' => 'LAKE-04',
                'name' => 'Danau Situ Cisanti Buoy #1',
                'location' => 'Hulu Citarum, Bandung',
                'description' => 'Stasiun pengawasan kualitas air danau konservasi mata air dan ekosistem perairan.',
            ],
        ];

        foreach ($allUsers as $user) {
            // Pastikan setiap user memiliki minimal 4 device
            foreach ($deviceTemplates as $idx => $tmpl) {
                $code = 'AQUA-' . $tmpl['suffix'] . '-U' . $user->id;
                // Jika user id 1, buat juga kode pendek standar jika belum ada
                if ($user->id === 1) {
                    $code = 'AQUA-' . $tmpl['suffix'];
                }

                Device::firstOrCreate(
                    [
                        'user_id' => $user->id,
                        'name' => $tmpl['name'],
                    ],
                    [
                        'device_code' => $code,
                        'location' => $tmpl['location'],
                        'description' => $tmpl['description'],
                    ]
                );
            }
        }

        // Ambil SEMUA devices yang ada di database
        $allDevices = Device::all();

        // ==========================================
        // 3. SEED DEVICE CALIBRATIONS
        // ==========================================
        $calibrations = [];
        foreach ($allDevices as $device) {
            $calibration = DeviceCalibration::updateOrCreate(
                [
                    'device_id' => $device->id,
                ],
                [
                    'user_id' => $adminUser->id,
                    'calibrated_at' => $now->copy()->subDays(rand(2, 10)),
                    'settings' => [
                        'water_temperature' => [
                            'slope' => 1.0,
                            'offset' => round((rand(-3, 3)) / 10, 2),
                        ],
                        'ph' => [
                            'slope' => round(0.97 + (rand(0, 6) / 100), 4),
                            'offset' => round(-0.10 + (rand(0, 20) / 100), 3),
                        ],
                        'dissolved_oxygen' => [
                            'slope' => round(0.98 + (rand(0, 5) / 100), 4),
                            'offset' => round(-0.05 + (rand(0, 10) / 100), 3),
                        ],
                        'turbidity_ntu' => [
                            'slope' => round(1.00 + (rand(0, 6) / 100), 4),
                            'offset' => round(rand(0, 15) / 100, 3),
                        ],
                        'ec_s_m' => [
                            'slope' => 1.0,
                            'offset' => 0.0,
                        ],
                        'tds_ppm' => [
                            'slope' => round(0.99 + (rand(0, 3) / 100), 4),
                            'offset' => round(rand(0, 15) / 10, 1),
                        ],
                        'orp_mv' => [
                            'slope' => 1.0,
                            'offset' => rand(-5, 5),
                        ],
                    ],
                    'notes' => "Kalibrasi berkala multi-sensor berhasil diselaraskan dengan standar NIST Buffer pH 4.01 & 7.00 serta larutan konduktivitas 1413 µS/cm. Akurasi sensor terverifikasi baik.",
                    'deactivated_at' => null,
                ]
            );
            $calibrations[$device->id] = $calibration;
        }

        // ==========================================
        // 4. SEED SENSOR READINGS & WATER QUALITY FOR ALL DEVICES
        // ==========================================
        // Pastikan setiap device memiliki titik data time-series terkini (mulai menit ini mundur 5 hari)
        foreach ($allDevices as $device) {
            $code = $device->device_code ?? '';
            $name = $device->name ?? '';

            $isShrimp = str_contains($code, 'TAMBAK') || str_contains($name, 'Udang') || str_contains($code, 'POND-02');
            $isLake = str_contains($code, 'LAKE') || str_contains($name, 'Danau') || str_contains($code, 'TOBA') || str_contains($code, 'JATILUHUR');
            $isBioflok = str_contains($code, 'BIOFLOK') || str_contains($name, 'Bioflok') || str_contains($code, 'POND-03');

            $calId = $calibrations[$device->id]->id ?? null;

            // Generate 48 data points (setiap 2 jam ke belakang selama ~4 hari terakhir)
            for ($i = 0; $i < 48; $i++) {
                $time = $now->copy()->subHours($i * 2)->subMinutes(rand(0, 20));

                $hour = $time->hour;
                // Temperature circadian cycle
                if ($hour >= 11 && $hour <= 15) {
                    $baseTemp = $isShrimp ? 30.2 : 29.4;
                } elseif ($hour >= 0 && $hour <= 6) {
                    $baseTemp = $isShrimp ? 27.5 : 26.3;
                } else {
                    $baseTemp = $isShrimp ? 28.8 : 28.0;
                }
                $waterTemp = round($baseTemp + (rand(-5, 5) / 10), 1);

                // DO
                if ($hour >= 12 && $hour <= 16) {
                    $baseDO = $isShrimp ? 7.2 : ($isBioflok ? 6.5 : 7.8);
                } elseif ($hour >= 2 && $hour <= 6) {
                    $baseDO = $isShrimp ? 4.6 : ($isBioflok ? 4.2 : 5.1);
                } else {
                    $baseDO = $isShrimp ? 5.8 : ($isBioflok ? 5.2 : 6.4);
                }
                $do = round(max(3.2, $baseDO + (rand(-7, 7) / 10)), 2);

                // pH
                $basePH = $isShrimp ? 7.9 : ($isBioflok ? 7.1 : 7.4);
                if ($hour >= 12 && $hour <= 16) {
                    $basePH += 0.3;
                }
                $ph = round($basePH + (rand(-3, 3) / 10) + (rand(-4, 4) / 100), 2);

                // Turbidity
                if ($isBioflok) {
                    $turbidity = round(18.0 + (rand(-25, 35) / 10), 1);
                } elseif ($isShrimp) {
                    $turbidity = round(6.5 + (rand(-12, 20) / 10), 1);
                } elseif ($isLake) {
                    $turbidity = round(2.8 + (rand(-7, 10) / 10), 2);
                } else {
                    $turbidity = round(4.2 + (rand(-8, 12) / 10), 2);
                }
                $turbidity = max(0.5, $turbidity);

                // EC & TDS
                if ($isShrimp) {
                    $tds = rand(1650, 2350);
                    $ec = round($tds / 640000, 4);
                    $tdsEcMod = round(0.64 + (rand(-2, 2) / 100), 2);
                } elseif ($isBioflok) {
                    $tds = rand(390, 510);
                    $ec = round(0.0035 + (rand(-3, 4) / 10000), 4);
                    $tdsEcMod = round(0.60 + (rand(-2, 2) / 100), 2);
                } else {
                    $tds = rand(190, 255);
                    $ec = round(0.0018 + (rand(-2, 3) / 10000), 4);
                    $tdsEcMod = round(0.58 + (rand(-2, 2) / 100), 2);
                }

                // ORP
                if ($isShrimp) {
                    $orp = rand(270, 350);
                } elseif ($isBioflok) {
                    $orp = rand(220, 300);
                } else {
                    $orp = rand(250, 340);
                }

                // Risk calculation
                $risk = 0.03;
                if ($do < 4.5) $risk += 0.25;
                if ($do < 3.8) $risk += 0.35;
                if ($ph < 6.5 || $ph > 8.5) $risk += 0.20;
                if ($turbidity > 25 && !$isBioflok) $risk += 0.15;
                $risk = round(min(0.95, max(0.02, $risk + (rand(-2, 4) / 100))), 2);

                $rawValues = [
                    'ph_raw_mv' => round((7.0 - $ph) * 59.16 + 2000, 1),
                    'do_raw_mv' => round($do * 5.2 + 3.8, 1),
                    'turbidity_voltage' => round(4.5 - ($turbidity * 0.08), 2),
                    'temp_raw_adc' => round($waterTemp * 18.2 + 100, 1),
                    'tds_analog_mv' => round($tds * 1.85, 1),
                ];

                SensorReading::updateOrCreate(
                    [
                        'device_id' => $device->id,
                        'reading_time' => $time->toDateTimeString(),
                    ],
                    [
                        'device_calibration_id' => $calId,
                        'water_temperature' => $waterTemp,
                        'ph' => $ph,
                        'dissolved_oxygen' => $do,
                        'turbidity_ntu' => $turbidity,
                        'ec_s_m' => $ec,
                        'tds_ppm' => $tds,
                        'tds_ec_mod' => $tdsEcMod,
                        'orp_mv' => $orp,
                        'risk_level' => $risk,
                        'raw_values' => $rawValues,
                        'created_at' => $time,
                        'updated_at' => $time,
                    ]
                );

                WaterQualityReading::updateOrCreate(
                    [
                        'device_id' => $device->id,
                        'reading_time' => $time->toDateTimeString(),
                    ],
                    [
                        'turbidity_ntu' => $turbidity,
                        'ec_s_m' => $ec,
                        'tds_ppm' => $tds,
                        'tds_ec_mod' => $tdsEcMod,
                        'orp_mv' => $orp,
                        'risk_level' => $risk,
                        'created_at' => $time,
                        'updated_at' => $time,
                    ]
                );
            }
        }

        // ==========================================
        // 5. SEED FISH FEEDING LOGS FOR EVERY USER
        // ==========================================
        $feedingsTemplates = [
            [
                'fish_name' => 'Ikan Nila Merah (Oreochromis niloticus)',
                'feed_type' => 'Pelet Terapung Prima Feed LP-2',
                'time_hour' => 7,
                'time_min' => 30,
                'days_ago' => 0,
                'feed_weight' => 25.0,
                'fish_weight' => 135.5,
                'fish_count' => 2500,
                'notes' => 'Pemberian pakan pagi hari. Nafsu makan ikan sangat aktif, kondisi air jernih dan DO stabil.',
            ],
            [
                'fish_name' => 'Ikan Nila Merah (Oreochromis niloticus)',
                'feed_type' => 'Pelet Terapung Prima Feed LP-2',
                'time_hour' => 16,
                'time_min' => 0,
                'days_ago' => 0,
                'feed_weight' => 25.0,
                'fish_weight' => 136.0,
                'fish_count' => 2500,
                'notes' => 'Pemberian pakan sore hari. Aerator venturi diaktifkan menjelang malam.',
            ],
            [
                'fish_name' => 'Udang Vaname (Litopenaeus vannamei)',
                'feed_type' => 'Crumble Vaname Protein 38% Megami',
                'time_hour' => 6,
                'time_min' => 0,
                'days_ago' => 1,
                'feed_weight' => 15.0,
                'fish_weight' => 92.0,
                'fish_count' => 15000,
                'notes' => 'Anco pakan dicek 2 jam setelah pemberian, pakan habis 96%. Kondisi usus udang terisi penuh.',
            ],
            [
                'fish_name' => 'Udang Vaname (Litopenaeus vannamei)',
                'feed_type' => 'Crumble Vaname Protein 38% Megami',
                'time_hour' => 18,
                'time_min' => 30,
                'days_ago' => 1,
                'feed_weight' => 18.0,
                'fish_weight' => 92.5,
                'fish_count' => 15000,
                'notes' => 'Pemberian pakan malam. Suhu air stabil di 28.6°C dan kincir air running normal.',
            ],
            [
                'fish_name' => 'Ikan Lele Sangkuriang (Clarias gariepinus)',
                'feed_type' => 'Pelet Apung Hi-Pro-Vite 781-2',
                'time_hour' => 8,
                'time_min' => 0,
                'days_ago' => 2,
                'feed_weight' => 32.0,
                'fish_weight' => 228.0,
                'fish_count' => 5000,
                'notes' => 'Sampling bobot ikan mingguan: pertumbuhan rata-rata naik 14.8% dari pekan lalu.',
            ],
            [
                'fish_name' => 'Ikan Gurame Soang (Osphronemus goramy)',
                'feed_type' => 'Pelet Apung Matahari Sakti Optima 32%',
                'time_hour' => 9,
                'time_min' => 15,
                'days_ago' => 3,
                'feed_weight' => 12.5,
                'fish_weight' => 310.0,
                'fish_count' => 1200,
                'notes' => 'Pemberian selingan daun talas dan kangkung air setelah pelet pagi habis.',
            ],
            [
                'fish_name' => 'Ikan Patin Siam (Pangasius hypophthalmus)',
                'feed_type' => 'Pelet Apung Shinta 28%',
                'time_hour' => 8,
                'time_min' => 30,
                'days_ago' => 4,
                'feed_weight' => 40.0,
                'fish_weight' => 280.0,
                'fish_count' => 3000,
                'notes' => 'Kondisi air kolam hijau stabil. Penambahan probiotik nitrifikasi rutin mingguan.',
            ],
            [
                'fish_name' => 'Ikan Bawal Air Tawar (Colossoma macropomum)',
                'feed_type' => 'Pelet Apung Bintang 888',
                'time_hour' => 10,
                'time_min' => 0,
                'days_ago' => 5,
                'feed_weight' => 20.0,
                'fish_weight' => 195.0,
                'fish_count' => 2000,
                'notes' => 'Ikan sangat responsif saat feeder menyemburkan pakan. Tingkat kelangsungan hidup (SR) 98%.',
            ],
        ];

        foreach ($allUsers as $user) {
            foreach ($feedingsTemplates as $f) {
                $feedingTime = $now->copy()->subDays($f['days_ago'])->setTime($f['time_hour'], $f['time_min']);
                FishFeeding::updateOrCreate(
                    [
                        'user_id' => $user->id,
                        'fish_name' => $f['fish_name'],
                        'feeding_time' => $feedingTime,
                    ],
                    [
                        'feed_type' => $f['feed_type'],
                        'feed_weight' => $f['feed_weight'],
                        'fish_weight' => $f['fish_weight'],
                        'fish_count' => $f['fish_count'],
                        'notes' => $f['notes'],
                    ]
                );
            }
        }

        // ==========================================
        // 6. SEED PRODUCTS (IoT & Aquaculture Catalog)
        // ==========================================
        $productsData = [
            [
                'nama' => 'AquaSmart Buoy Station Pro v3.0 (Multi-Sensor IoT)',
                'category' => 'IoT Hardware',
                'harga' => 14500000,
                'jumlah' => 8,
                'photo' => null,
            ],
            [
                'nama' => 'AquaSmart Solar Lake Monitor Station (LoRaWAN & 4G)',
                'category' => 'IoT Hardware',
                'harga' => 18900000,
                'jumlah' => 5,
                'photo' => null,
            ],
            [
                'nama' => 'Sensor Probe pH Multi-Range Industri Submersible',
                'category' => 'Sensor Probe',
                'harga' => 850000,
                'jumlah' => 28,
                'photo' => null,
            ],
            [
                'nama' => 'Optical Dissolved Oxygen (DO) Luminescence Sensor',
                'category' => 'Sensor Probe',
                'harga' => 2950000,
                'jumlah' => 16,
                'photo' => null,
            ],
            [
                'nama' => 'High-Precision Industrial Turbidity Sensor Probe (0-1000 NTU)',
                'category' => 'Sensor Probe',
                'harga' => 1450000,
                'jumlah' => 20,
                'photo' => null,
            ],
            [
                'nama' => 'Waterproof EC / TDS / Salinity Platinum Electrode Probe',
                'category' => 'Sensor Probe',
                'harga' => 980000,
                'jumlah' => 22,
                'photo' => null,
            ],
            [
                'nama' => 'Smart Auto Feeder Kolam 50kg Kapasitas WiFi/LoRa Control',
                'category' => 'Automation',
                'harga' => 3650000,
                'jumlah' => 12,
                'photo' => null,
            ],
            [
                'nama' => 'Solar Micro-Bubble Aerator Controller 1.5HP Smart Relay',
                'category' => 'Automation',
                'harga' => 5200000,
                'jumlah' => 6,
                'photo' => null,
            ],
            [
                'nama' => 'Kit Kalibrasi Sensor Buffer pH Standard NIST 4.01, 7.00 & 10.01',
                'category' => 'Accessories',
                'harga' => 220000,
                'jumlah' => 60,
                'photo' => null,
            ],
            [
                'nama' => 'DO Sensor Maintenance Kit (Spare Membrane Cap & Electrolyte)',
                'category' => 'Accessories',
                'harga' => 380000,
                'jumlah' => 35,
                'photo' => null,
            ],
            [
                'nama' => 'Probiotik Mikroba Pengurai Lumpur & Nitrit AquaBac 1 Liter',
                'category' => 'Water Treatment',
                'harga' => 175000,
                'jumlah' => 45,
                'photo' => null,
            ],
            [
                'nama' => 'Water Hardness, Alkalinity & Ammonia Titration Test Kit',
                'category' => 'Water Test Kit',
                'harga' => 310000,
                'jumlah' => 30,
                'photo' => null,
            ],
        ];

        $products = [];
        foreach ($productsData as $p) {
            $products[] = Product::updateOrCreate(
                ['nama' => $p['nama']],
                $p
            );
        }

        // ==========================================
        // 7. SEED CARTS (Keranjang Belanja) UNTUK SEMUA USER
        // ==========================================
        if (!empty($products)) {
            foreach ($allUsers as $user) {
                $p1 = $products[2]->id ?? 1;
                $p2 = $products[8]->id ?? 2;
                $p3 = $products[10]->id ?? 3;

                Cart::updateOrCreate(
                    ['user_id' => $user->id, 'product_id' => $p1],
                    ['quantity' => rand(1, 3)]
                );
                Cart::updateOrCreate(
                    ['user_id' => $user->id, 'product_id' => $p2],
                    ['quantity' => rand(1, 2)]
                );
                Cart::updateOrCreate(
                    ['user_id' => $user->id, 'product_id' => $p3],
                    ['quantity' => rand(2, 5)]
                );
            }
        }
    }
}

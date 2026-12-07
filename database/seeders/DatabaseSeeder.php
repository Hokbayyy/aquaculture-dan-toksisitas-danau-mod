<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Device;
use App\Models\SensorReading;
use App\Models\WaterQualityReading;
use App\Models\DeviceCalibration;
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
    }
}

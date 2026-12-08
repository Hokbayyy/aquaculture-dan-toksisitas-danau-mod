<?php

namespace App\Providers;

use App\Models\Device;
use App\Policies\DevicePolicy;
use Carbon\Carbon;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
class AppServiceProvider extends ServiceProvider
{

    protected $policies = [
        Device::class => DevicePolicy::class,
    ];
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
        
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if ($this->app->environment('production') && str_starts_with((string) config('app.url'), 'https://')) {
            URL::forceScheme('https');
        }

        Route::middleware('api')
        ->prefix('api')
        ->group(base_path('routes/api.php'));

    Route::middleware('web')
        ->group(base_path('routes/web.php'));
        View::composer('layouts.app', function ($view) {
            $user = Auth::user();
            $notifications = [];

            try {
                $devices = $user ? $user->devices : \App\Models\Device::all();

                $thresholds = [
                    'ph' => ['min' => 6.5, 'max' => 8.5],
                    'water_temperature' => ['min' => 20, 'max' => 30],
                    'dissolved_oxygen' => ['min' => 4, 'max' => 10],
                ];

                foreach ($devices as $device) {
                    $latestReading = $device->readings()->orderBy('reading_time', 'desc')->first();
                    if ($latestReading) {
                        $timeStr = $latestReading->reading_time ? \Carbon\Carbon::parse($latestReading->reading_time)->diffForHumans() : 'baru saja';
                        if ($latestReading->ph !== null && ($latestReading->ph < $thresholds['ph']['min'] || $latestReading->ph > $thresholds['ph']['max'])) {
                            $notifications[] = [
                                'title' => 'pH Kolam Tidak Ideal',
                                'message' => "{$device->name}: pH {$latestReading->ph} (normal: 6.5 - 8.5)",
                                'time' => $timeStr,
                                'type' => 'warning',
                            ];
                        }
                        if ($latestReading->water_temperature !== null && ($latestReading->water_temperature < $thresholds['water_temperature']['min'] || $latestReading->water_temperature > $thresholds['water_temperature']['max'])) {
                            $notifications[] = [
                                'title' => 'Suhu Air Tidak Ideal',
                                'message' => "{$device->name}: Suhu {$latestReading->water_temperature}°C (normal: 20 - 30°C)",
                                'time' => $timeStr,
                                'type' => 'warning',
                            ];
                        }
                        if ($latestReading->dissolved_oxygen !== null && $latestReading->dissolved_oxygen < $thresholds['dissolved_oxygen']['min']) {
                            $notifications[] = [
                                'title' => 'Oksigen Terlarut Rendah',
                                'message' => "{$device->name}: DO {$latestReading->dissolved_oxygen} mg/L (min: 4 mg/L)",
                                'time' => $timeStr,
                                'type' => 'danger',
                            ];
                        }
                    }
                }
            } catch (\Throwable $e) {
                // Ignore query error if tables not ready
            }

            $view->with('latestNotifications', array_slice($notifications, 0, 5));
        });
        Paginator::useTailwind();
    }
    
}

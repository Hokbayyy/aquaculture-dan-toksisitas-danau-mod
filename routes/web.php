<?php

use App\Http\Controllers\DeviceController;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $latestReading = \App\Models\SensorReading::with('device:id,name,device_code,location')
        ->orderBy('reading_time', 'desc')
        ->first();

    return view('welcome', compact('latestReading'));
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', fn () => redirect()->route('user.dashboard'))->name('dashboard');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', fn () => redirect()->route('users.index'))->name('admin.dashboard');
    Route::resource('users', UserController::class)->except(['show']);
});

Route::middleware(['auth', 'role:user,admin'])->group(function () {
    Route::get('/user/dashboard', function () {
        $user = Auth::user();

        $devices = $user->devices()
            ->with(['readings' => function ($q) {
                $q->latest('reading_time')->limit(3);
            }])
            ->limit(20)
            ->get();

        $deviceIds = $devices->pluck('id');

        $latestReadings = \App\Models\SensorReading::whereIn('device_id', $deviceIds)
            ->with('device:id,name,device_code')
            ->latest('reading_time')
            ->paginate(10);

        $trendReadings = \App\Models\SensorReading::whereIn('device_id', $deviceIds)
            ->with('device:id,name,device_code')
            ->latest('reading_time')
            ->limit(12)
            ->get()
            ->sortBy('reading_time')
            ->values();

        return view('user.dashboard', compact('devices', 'latestReadings', 'trendReadings'));
    })->name('user.dashboard');

    Route::get('/user/devices', [DeviceController::class, 'index'])->name('devices.index');
    Route::get('/user/devices/create', [DeviceController::class, 'create'])->name('devices.create');
    Route::post('/user/devices', [DeviceController::class, 'store'])->name('devices.store');
    Route::get('/user/devices/{deviceId}', [DeviceController::class, 'show'])->name('devices.show');
    Route::post('/user/devices/{device}/calibration', [DeviceController::class, 'storeCalibration'])->name('devices.calibration.store');
    Route::get('/user/devices/{device}/edit', [DeviceController::class, 'edit'])->name('devices.edit');
    Route::put('/user/devices/{device}', [DeviceController::class, 'update'])->name('devices.update');
    Route::delete('/user/devices/{device}', [DeviceController::class, 'destroy'])->name('devices.destroy');

    Route::get('/user/telemetry/live-status', [DeviceController::class, 'liveTelemetryStatus'])->name('user.telemetry.live-status');

    // Laporan & Ekspor Data
    Route::get('/user/reports', [ReportController::class, 'index'])->name('user.reports');
    Route::get('/user/reports/export/csv', [ReportController::class, 'exportCsv'])->name('user.reports.export.csv');
    Route::get('/user/reports/export/excel', [ReportController::class, 'exportExcel'])->name('user.reports.export.excel');
    Route::get('/user/reports/print-pdf', [ReportController::class, 'printPdf'])->name('user.reports.print-pdf');

    // Panduan Penggunaan
    Route::get('/user/panduan', fn () => view('user.guide'))->name('user.guide');
    Route::get('/user/guide', fn () => redirect()->route('user.guide'));

    // Fallback redirect untuk /devices -> /user/devices
    Route::get('/devices', fn () => redirect()->route('devices.index'));
});

// Pengalih bahasa halaman utama
Route::get('/language/{locale}', [LanguageController::class, 'switch'])->name('language.switch');

require __DIR__.'/auth.php';

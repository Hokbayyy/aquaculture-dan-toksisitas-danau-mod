<?php

namespace App\Http\Controllers\Api;

use Illuminate\Support\Facades\Route;

Route::post('/register', [ApiRegisterController::class, 'register']);
Route::post('/login', [ApiLoginController::class, 'login']);

Route::post('/sensor-data', [SensorDataController::class, 'store']);
Route::get('/sensor-data', [SensorDataController::class, 'index']);
Route::get('/sensor-data/latest', [SensorDataController::class, 'latest']);
Route::get('/sensor-data/device/{deviceCode}', [SensorDataController::class, 'getByDeviceCode']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/devices', [ApiDeviceController::class, 'index']);
    Route::post('/devices', [ApiDeviceController::class, 'store']);
    Route::get('/devices/{device}', [ApiDeviceController::class, 'show']);
    Route::put('/devices/{device}', [ApiDeviceController::class, 'update']);
    Route::delete('/devices/{device}', [ApiDeviceController::class, 'destroy']);
});

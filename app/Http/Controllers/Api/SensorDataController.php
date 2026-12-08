<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Device;
use App\Models\SensorReading;
use App\Services\TelemetryIngestionService;
use Illuminate\Http\Request;
use InvalidArgumentException;

class SensorDataController extends Controller
{
    public function __construct(
        protected TelemetryIngestionService $telemetryService
    ) {}

    public function store(Request $request)
    {
        try {
            $result = $this->telemetryService->ingest($request->all(), 'http');

            return response()->json([
                'status' => 'success',
                'data'   => $result['reading'],
                'wqi'    => $result['wqi'],
            ], 201);
        } catch (InvalidArgumentException $e) {
            return response()->json([
                'status'  => 'error',
                'message' => $e->getMessage(),
            ], 422);
        } catch (\Throwable $e) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Gagal memproses data telemetri: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function index(Request $request)
    {
        if (!$request->device_code) {
            return response()->json([
                'status' => 'error',
                'message' => 'device_code is required',
            ], 422);
        }

        return $this->getByDeviceCode($request->device_code);
    }

    /**
     * Latest reading across all devices - powers the public landing page live card.
     */
    public function latest()
    {
        $reading = SensorReading::with('device:id,name,device_code,location')
            ->orderBy('reading_time', 'desc')
            ->first();

        return response()->json([
            'status' => 'success',
            'data'   => $reading,
        ]);
    }

    public function getByDeviceCode($deviceCode)
    {
        $device = Device::where('device_code', $deviceCode)->first();

        if (!$device) {
            return response()->json([
                'status' => 'error',
                'message' => 'Device not found',
            ], 404);
        }

        $readings = SensorReading::where('device_id', $device->id)
            ->select('id', 'reading_time', 'env_temperature', 'water_temperature', 'ph', 'dissolved_oxygen', 'turbidity_ntu', 'ec_s_m', 'tds_ppm', 'tds_ec_mod', 'orp_mv', 'risk_level')
            ->orderBy('reading_time', 'desc')
            ->limit(100)
            ->get();

        return response()->json([
            'status' => 'success',
            'data'   => $readings,
        ]);
    }
}

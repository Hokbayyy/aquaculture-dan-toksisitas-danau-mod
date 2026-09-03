<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sensor_readings', function (Blueprint $table) {
            $table->foreignId('device_calibration_id')->nullable()->after('device_id')->constrained('device_calibrations')->nullOnDelete();
            $table->json('raw_values')->nullable()->after('risk_level');
            $table->index(['device_id', 'reading_time']);
        });
    }

    public function down(): void
    {
        Schema::table('sensor_readings', function (Blueprint $table) {
            $table->dropForeign(['device_calibration_id']);
            $table->dropIndex(['device_id', 'reading_time']);
            $table->dropColumn(['device_calibration_id', 'raw_values']);
        });
    }
};

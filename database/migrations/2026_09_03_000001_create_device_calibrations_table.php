<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('device_calibrations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('device_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->json('settings');
            $table->text('notes')->nullable();
            $table->timestamp('calibrated_at');
            $table->timestamp('deactivated_at')->nullable();
            $table->timestamps();

            $table->index(['device_id', 'deactivated_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('device_calibrations');
    }
};

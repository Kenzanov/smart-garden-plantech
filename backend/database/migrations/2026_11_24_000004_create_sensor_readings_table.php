<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sensor_readings', function (Blueprint $table) {
            $table->id('id_reading');
            $table->foreignId('id_device')->constrained('devices', 'id_device')->cascadeOnDelete();
            $table->decimal('kelembaban_persen', 5, 2);
            $table->smallInteger('nilai_adc');
            $table->boolean('status_pompa');
            $table->boolean('status_servo');
            $table->timestamp('waktu')->useCurrent();
            $table->index(['id_device', 'waktu']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sensor_readings');
    }
};

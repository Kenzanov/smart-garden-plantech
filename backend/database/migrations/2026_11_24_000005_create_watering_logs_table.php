<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('watering_logs', function (Blueprint $table) {
            $table->id('id_log');
            $table->foreignId('id_device')->constrained('devices', 'id_device')->cascadeOnDelete();
            $table->timestamp('mulai');
            $table->timestamp('selesai')->nullable();
            $table->smallInteger('durasi_detik')->nullable();
            $table->enum('pemicu', ['auto', 'manual']);
            $table->decimal('kelembaban_awal', 5, 2);
            $table->decimal('kelembaban_akhir', 5, 2)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('watering_logs');
    }
};

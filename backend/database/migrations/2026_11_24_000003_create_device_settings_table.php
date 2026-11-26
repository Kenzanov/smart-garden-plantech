<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('device_settings', function (Blueprint $table) {
            $table->id('id_setting');
            $table->foreignId('id_device')->unique()->constrained('devices', 'id_device')->cascadeOnDelete();
            $table->tinyInteger('ambang_bawah')->default(40);
            $table->tinyInteger('ambang_atas')->default(60);
            $table->smallInteger('durasi_maks_pompa')->default(30);
            $table->smallInteger('jeda_resap')->default(60);
            $table->enum('mode', ['auto', 'manual'])->default('auto');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('device_settings');
    }
};

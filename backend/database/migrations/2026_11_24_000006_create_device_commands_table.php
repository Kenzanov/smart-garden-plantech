<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('device_commands', function (Blueprint $table) {
            $table->id('id_command');
            $table->foreignId('id_device')->constrained('devices', 'id_device')->cascadeOnDelete();
            $table->foreignId('id_user')->nullable()->constrained('users', 'id_user')->nullOnDelete();
            $table->enum('aksi', ['pump_on', 'pump_off']);
            $table->enum('status', ['pending', 'sent', 'executed', 'rejected', 'expired'])->default('pending');
            $table->timestamp('dibuat_pada')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('device_commands');
    }
};

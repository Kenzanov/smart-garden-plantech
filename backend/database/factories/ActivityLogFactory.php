<?php

namespace Database\Factories;

use App\Models\ActivityLog;
use Illuminate\Database\Eloquent\Factories\Factory;

class ActivityLogFactory extends Factory
{
    protected $model = ActivityLog::class;

    public function definition(): array
    {
        return [
            'id_user' => null,
            'aksi' => fake()->randomElement(['LOGIN', 'LOGIN_GAGAL', 'UBAH_AMBANG', 'PERINTAH_MANUAL', 'KELOLA_DATA']),
            'detail' => fake()->optional()->sentence(),
            'ip_address' => fake()->ipv4(),
        ];
    }
}

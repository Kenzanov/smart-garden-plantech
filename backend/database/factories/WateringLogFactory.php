<?php

namespace Database\Factories;

use App\Models\WateringLog;
use Illuminate\Database\Eloquent\Factories\Factory;

class WateringLogFactory extends Factory
{
    protected $model = WateringLog::class;

    public function definition(): array
    {
        $mulai = fake()->dateTimeBetween('-30 days', 'now');
        $durasi = fake()->numberBetween(10, 30);
        $selesai = (clone $mulai)->modify("+{$durasi} seconds");

        return [
            'id_device' => null,
            'mulai' => $mulai,
            'selesai' => $selesai,
            'durasi_detik' => $durasi,
            'pemicu' => fake()->randomElement(['auto', 'manual']),
            'kelembaban_awal' => fake()->numberBetween(20, 4000) / 100,
            'kelembaban_akhir' => fake()->numberBetween(40, 8000) / 100,
        ];
    }
}

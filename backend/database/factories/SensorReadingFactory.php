<?php

namespace Database\Factories;

use App\Models\SensorReading;
use Illuminate\Database\Eloquent\Factories\Factory;

class SensorReadingFactory extends Factory
{
    protected $model = SensorReading::class;

    public function definition(): array
    {
        $kelembaban = fake()->numberBetween(3000, 7000) / 100;
        $statusPompa = $kelembaban < 40;

        return [
            'id_device' => null,
            'kelembaban_persen' => $kelembaban,
            'nilai_adc' => fake()->numberBetween(0, 4095),
            'status_pompa' => $statusPompa,
            'status_servo' => $statusPompa,
            'waktu' => fake()->dateTimeBetween('-30 days', 'now'),
        ];
    }
}

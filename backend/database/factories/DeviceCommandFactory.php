<?php

namespace Database\Factories;

use App\Models\DeviceCommand;
use Illuminate\Database\Eloquent\Factories\Factory;

class DeviceCommandFactory extends Factory
{
    protected $model = DeviceCommand::class;

    public function definition(): array
    {
        return [
            'id_device' => null,
            'id_user' => null,
            'aksi' => fake()->randomElement(['pump_on', 'pump_off']),
            'status' => fake()->randomElement(['pending', 'sent', 'executed', 'rejected', 'expired']),
        ];
    }
}

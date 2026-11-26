<?php

namespace Database\Factories;

use App\Models\Device;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class DeviceFactory extends Factory
{
    protected $model = Device::class;

    public function definition(): array
    {
        $plainKey = 'dev_'.Str::random(16);

        return [
            'id_user' => User::factory(),
            'nama_perangkat' => fake()->words(3, true),
            'lokasi' => fake()->optional()->streetAddress(),
            'api_key_hash' => bcrypt($plainKey),
            'status_online' => false,
            'last_seen' => null,
        ];
    }

    public function withPlainKey(string $plainKey): static
    {
        return $this->state(fn (array $attributes) => [
            'api_key_hash' => bcrypt($plainKey),
        ]);
    }
}

<?php

namespace Database\Factories;

use App\Models\DeviceSetting;
use Illuminate\Database\Eloquent\Factories\Factory;

class DeviceSettingFactory extends Factory
{
    protected $model = DeviceSetting::class;

    public function definition(): array
    {
        return [
            'id_device' => null,
            'ambang_bawah' => 40,
            'ambang_atas' => 60,
            'durasi_maks_pompa' => 30,
            'jeda_resap' => 60,
            'mode' => 'auto',
        ];
    }
}

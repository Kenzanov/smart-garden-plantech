<?php

namespace Tests\Feature;

use App\Models\Device;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Tests\TestCase;

class SatrioTelemetryTest extends TestCase
{
    use RefreshDatabase;

    private const API_KEY_UJI = 'dev_satrio_uji_kunci_1234567890';

    private function seedSatrio(): void
    {
        putenv('SATRIO_DEVICE_KEY='.self::API_KEY_UJI);
        $_ENV['SATRIO_DEVICE_KEY'] = self::API_KEY_UJI;
        $_SERVER['SATRIO_DEVICE_KEY'] = self::API_KEY_UJI;

        Artisan::call('db:seed --class=SatrioSeeder');

        $this->assertNotNull(
            Device::where('nama_perangkat', 'Smart Garden Satrio')->first(),
            'Perangkat Smart Garden Satrio harus dibuat oleh SatrioSeeder.'
        );
    }

    public function test_telemetry_berhasil_mengembalikan_201(): void
    {
        $this->seedSatrio();

        $response = $this->withHeaders(['X-Device-Key' => self::API_KEY_UJI])
            ->postJson('/api/device/telemetry', [
                'kelembaban_persen' => 45,
                'nilai_adc' => 2048,
                'status_pompa' => false,
                'status_servo' => false,
                'status_sensor' => true,
            ]);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'ambang_bawah',
                'ambang_atas',
                'durasi_maks_pompa',
                'jeda_resap',
                'mode',
                'sensor_error',
                'perintah',
            ]);

        $this->assertDatabaseHas('sensor_readings', [
            'kelembaban_persen' => 45,
            'nilai_adc' => 2048,
        ]);
    }

    public function test_telemetry_kunci_salah_mengembalikan_401(): void
    {
        $this->seedSatrio();

        $response = $this->withHeaders(['X-Device-Key' => 'kunci_salah'])
            ->postJson('/api/device/telemetry', [
                'kelembaban_persen' => 45,
                'nilai_adc' => 2048,
                'status_pompa' => false,
                'status_servo' => false,
                'status_sensor' => true,
            ]);

        $response->assertStatus(401);
    }

    public function test_telemetry_field_salah_mengembalikan_422(): void
    {
        $this->seedSatrio();

        $response = $this->withHeaders(['X-Device-Key' => self::API_KEY_UJI])
            ->postJson('/api/device/telemetry', [
                'kelembaban_persen' => 150,
                'nilai_adc' => 2048,
                'status_pompa' => false,
                'status_servo' => false,
                'status_sensor' => true,
            ]);

        $response->assertStatus(422);
    }

    public function test_seeder_idempotent_tidak_membuat_duplikat(): void
    {
        $this->seedSatrio();
        Artisan::call('db:seed --class=SatrioSeeder');

        $this->assertCount(1, Device::where('nama_perangkat', 'Smart Garden Satrio')->get());
        $this->assertCount(1, User::where('email', 'satrio@plantech.test')->get());
    }
}

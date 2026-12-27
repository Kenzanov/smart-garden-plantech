<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\Device;
use App\Models\DeviceSetting;
use App\Models\SensorReading;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TimestampAuditTest extends TestCase
{
    use RefreshDatabase;

    public function test_telemetry_reading_and_last_seen_are_now(): void
    {
        $plainKey = 'dev_testkey123456789';
        $device = Device::factory()->withPlainKey($plainKey)->create();
        DeviceSetting::factory()->create(['id_device' => $device->id_device]);

        $response = $this->withHeaders(['X-Device-Key' => $plainKey])->postJson('/api/device/telemetry', [
            'kelembaban_persen' => 50,
            'nilai_adc' => 2048,
            'status_pompa' => false,
            'status_servo' => false,
            'status_sensor' => true,
        ]);

        $response->assertStatus(201);

        $reading = SensorReading::where('id_device', $device->id_device)->latest('waktu')->first();
        $this->assertNotNull($reading);
        $this->assertNotNull($reading->waktu);
        $this->assertLessThanOrEqual(5, abs($reading->waktu->diffInSeconds(now())));

        $device->refresh();
        $this->assertNotNull($device->last_seen);
        $this->assertLessThanOrEqual(5, abs($device->last_seen->diffInSeconds(now())));
    }

    public function test_sensor_reading_created_without_timestamp_uses_app_now(): void
    {
        $user = User::factory()->create();
        $device = Device::factory()->create(['id_user' => $user->id_user]);

        $reading = SensorReading::create([
            'id_device' => $device->id_device,
            'kelembaban_persen' => 50,
            'nilai_adc' => 2048,
            'status_pompa' => false,
            'status_servo' => false,
        ]);
        $reading->refresh();

        $this->assertNotNull($reading->waktu);
        $this->assertLessThanOrEqual(5, abs($reading->waktu->diffInSeconds(now())));
    }

    public function test_sensor_reading_explicit_timestamp_is_preserved(): void
    {
        $user = User::factory()->create();
        $device = Device::factory()->create(['id_user' => $user->id_user]);
        $explicit = now()->subDays(3)->setTime(8, 15, 30);

        $reading = SensorReading::create([
            'id_device' => $device->id_device,
            'kelembaban_persen' => 50,
            'nilai_adc' => 2048,
            'status_pompa' => false,
            'status_servo' => false,
            'waktu' => $explicit,
        ]);
        $reading->refresh();

        $this->assertEquals($explicit->toDateTimeString(), $reading->waktu->toDateTimeString());
    }

    public function test_activity_log_created_without_timestamp_uses_app_now(): void
    {
        $user = User::factory()->create();

        $log = ActivityLog::create([
            'id_user' => $user->id_user,
            'aksi' => 'LOGIN',
            'detail' => 'audit test',
            'ip_address' => '127.0.0.1',
        ]);
        $log->refresh();

        $this->assertNotNull($log->waktu);
        $this->assertLessThanOrEqual(5, abs($log->waktu->diffInSeconds(now())));
    }

    public function test_activity_log_explicit_timestamp_is_preserved(): void
    {
        $user = User::factory()->create();
        $explicit = now()->subDays(2)->setTime(7, 45, 10);

        $log = new ActivityLog([
            'id_user' => $user->id_user,
            'aksi' => 'LOGIN',
            'detail' => 'audit test',
            'ip_address' => '127.0.0.1',
        ]);
        $log->waktu = $explicit;
        $log->save();

        $this->assertEquals($explicit->toDateTimeString(), $log->waktu->toDateTimeString());
    }
}

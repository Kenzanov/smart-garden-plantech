<?php

namespace Tests\Feature;

use App\Models\Device;
use App\Models\DeviceCommand;
use App\Models\DeviceSetting;
use App\Models\SensorReading;
use App\Models\User;
use App\Models\WateringLog;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_api_login_success(): void
    {
        $user = User::factory()->create([
            'email' => 'test@plantech.test',
            'password_hash' => 'password123',
        ]);

        $response = $this->postJson('/api/auth/login', [
            'email' => 'test@plantech.test',
            'password' => 'password123',
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'message',
                'user' => ['id_user', 'nama', 'email', 'role'],
            ]);
    }

    public function test_api_login_invalid_credentials(): void
    {
        User::factory()->create([
            'email' => 'test@plantech.test',
            'password_hash' => 'password123',
        ]);

        $response = $this->postJson('/api/auth/login', [
            'email' => 'test@plantech.test',
            'password' => 'wrongpassword',
        ]);

        $response->assertStatus(401)
            ->assertJson(['message' => 'Email atau kata sandi salah.']);
    }

    public function test_api_telemetry_unauthorized_without_key(): void
    {
        $response = $this->postJson('/api/device/telemetry', [
            'kelembaban_persen' => 50,
            'nilai_adc' => 2048,
            'status_pompa' => false,
            'status_servo' => false,
            'status_sensor' => true,
        ]);

        $response->assertStatus(401);
    }

    public function test_api_telemetry_unauthorized_invalid_key(): void
    {
        $response = $this->withHeaders(['X-Device-Key' => 'invalid_key'])->postJson('/api/device/telemetry', [
            'kelembaban_persen' => 50,
            'nilai_adc' => 2048,
            'status_pompa' => false,
            'status_servo' => false,
            'status_sensor' => true,
        ]);

        $response->assertStatus(401);
    }

    public function test_api_telemetry_success(): void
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

        $response->assertStatus(201)
            ->assertJsonStructure([
                'ambang_bawah',
                'ambang_atas',
                'durasi_maks_pompa',
                'jeda_resap',
                'mode',
                'perintah',
            ]);

        $this->assertDatabaseHas('sensor_readings', [
            'id_device' => $device->id_device,
            'kelembaban_persen' => 50,
        ]);

        $device->refresh();
        $this->assertTrue($device->status_online);
        $this->assertNotNull($device->last_seen);
    }

    public function test_api_telemetry_creates_watering_log_on_pump_start(): void
    {
        $plainKey = 'dev_testkey123456789';
        $device = Device::factory()->withPlainKey($plainKey)->create();
        DeviceSetting::factory()->create(['id_device' => $device->id_device, 'mode' => 'auto']);

        $this->withHeaders(['X-Device-Key' => $plainKey])->postJson('/api/device/telemetry', [
            'kelembaban_persen' => 30,
            'nilai_adc' => 3000,
            'status_pompa' => true,
            'status_servo' => true,
            'status_sensor' => true,
        ]);

        $this->assertDatabaseHas('watering_logs', [
            'id_device' => $device->id_device,
            'pemicu' => 'auto',
            'selesai' => null,
        ]);
    }

    public function test_api_telemetry_closes_watering_log_on_pump_stop(): void
    {
        $plainKey = 'dev_testkey123456789';
        $device = Device::factory()->withPlainKey($plainKey)->create();
        DeviceSetting::factory()->create(['id_device' => $device->id_device, 'mode' => 'auto']);

        $log = WateringLog::create([
            'id_device' => $device->id_device,
            'mulai' => now()->subMinutes(5),
            'pemicu' => 'auto',
            'kelembaban_awal' => 30,
        ]);

        $this->withHeaders(['X-Device-Key' => $plainKey])->postJson('/api/device/telemetry', [
            'kelembaban_persen' => 70,
            'nilai_adc' => 1500,
            'status_pompa' => false,
            'status_servo' => false,
            'status_sensor' => true,
        ]);

        $log->refresh();
        $this->assertNotNull($log->selesai);
        $this->assertIsInt($log->durasi_detik);
        $this->assertLessThan(3600, $log->durasi_detik);
        $this->assertEquals(70, $log->kelembaban_akhir);
    }

    public function test_api_telemetry_closes_stale_watering_log_without_range_error(): void
    {
        $plainKey = 'dev_testkey123456789';
        $device = Device::factory()->withPlainKey($plainKey)->create();
        DeviceSetting::factory()->create(['id_device' => $device->id_device, 'mode' => 'auto']);

        WateringLog::create([
            'id_device' => $device->id_device,
            'mulai' => now()->subDays(6),
            'pemicu' => 'auto',
            'kelembaban_awal' => 30,
        ]);

        $response = $this->withHeaders(['X-Device-Key' => $plainKey])->postJson('/api/device/telemetry', [
            'kelembaban_persen' => 70,
            'nilai_adc' => 1500,
            'status_pompa' => false,
            'status_servo' => false,
            'status_sensor' => true,
        ]);

        $response->assertStatus(201);

        $log = WateringLog::where('id_device', $device->id_device)->latest('mulai')->first();
        $this->assertNotNull($log->selesai);
        $this->assertNull($log->durasi_detik);
        $this->assertEquals(70, $log->kelembaban_akhir);

        $this->assertDatabaseHas('sensor_readings', [
            'id_device' => $device->id_device,
            'kelembaban_persen' => 70,
        ]);

        $device->refresh();
        $this->assertTrue($device->status_online);
    }

    public function test_api_telemetry_returns_pending_command(): void
    {
        $plainKey = 'dev_testkey123456789';
        $device = Device::factory()->withPlainKey($plainKey)->create();
        $user = $device->user;

        $command = DeviceCommand::create([
            'id_device' => $device->id_device,
            'id_user' => $user->id_user,
            'aksi' => 'pump_on',
            'status' => 'pending',
        ]);

        $response = $this->withHeaders(['X-Device-Key' => $plainKey])->postJson('/api/device/telemetry', [
            'kelembaban_persen' => 50,
            'nilai_adc' => 2048,
            'status_pompa' => false,
            'status_servo' => false,
            'status_sensor' => true,
        ]);

        $response->assertStatus(201);
        $data = $response->json();
        $this->assertNotNull($data['perintah']);
        $this->assertEquals($command->id_command, $data['perintah']['id_command']);
        $this->assertEquals('pump_on', $data['perintah']['aksi']);

        $command->refresh();
        $this->assertEquals('sent', $command->status);
    }

    public function test_api_telemetry_marks_expired_command(): void
    {
        $plainKey = 'dev_testkey123456789';
        $device = Device::factory()->withPlainKey($plainKey)->create();
        $user = $device->user;

        $command = DeviceCommand::create([
            'id_device' => $device->id_device,
            'id_user' => $user->id_user,
            'aksi' => 'pump_on',
            'status' => 'pending',
            'dibuat_pada' => now()->subMinutes(10),
        ]);

        $this->withHeaders(['X-Device-Key' => $plainKey])->postJson('/api/device/telemetry', [
            'kelembaban_persen' => 50,
            'nilai_adc' => 2048,
            'status_pompa' => false,
            'status_servo' => false,
            'status_sensor' => true,
        ]);

        $command->refresh();
        $this->assertEquals('expired', $command->status);
    }

    public function test_api_device_latest_unauthorized(): void
    {
        $user = User::factory()->create();
        $device = Device::factory()->create(['id_user' => $user->id_user]);

        $response = $this->actingAs($user)->getJson('/api/devices/999/latest');
        $response->assertStatus(404);
    }

    public function test_api_device_latest_forbidden_other_user(): void
    {
        $user1 = User::factory()->create();
        $user2 = User::factory()->create();
        $device = Device::factory()->create(['id_user' => $user2->id_user]);

        $response = $this->actingAs($user1)->getJson("/api/devices/{$device->id_device}/latest");
        $response->assertStatus(403);
    }

    public function test_api_device_latest_success(): void
    {
        $user = User::factory()->create();
        $device = Device::factory()->create(['id_user' => $user->id_user]);
        SensorReading::factory()->create([
            'id_device' => $device->id_device,
            'kelembaban_persen' => 55.5,
            'status_pompa' => true,
            'status_servo' => true,
            'waktu' => now(),
        ]);

        $response = $this->actingAs($user)->getJson("/api/devices/{$device->id_device}/latest");

        $response->assertStatus(200)
            ->assertJsonStructure([
                'kelembaban',
                'status_pompa',
                'status_servo',
                'status_online',
                'waktu',
            ]);
    }

    public function test_api_device_readings_with_date_filter(): void
    {
        $user = User::factory()->create();
        $device = Device::factory()->create(['id_user' => $user->id_user]);

        SensorReading::factory()->count(3)->create([
            'id_device' => $device->id_device,
            'waktu' => now()->subDays(2),
        ]);
        SensorReading::factory()->count(2)->create([
            'id_device' => $device->id_device,
            'waktu' => now(),
        ]);

        $response = $this->actingAs($user)->getJson("/api/devices/{$device->id_device}/readings?from=".now()->format('Y-m-d'));

        $response->assertStatus(200);
        $data = $response->json();
        $this->assertCount(2, $data);
    }

    public function test_api_device_send_command(): void
    {
        $user = User::factory()->create();
        $device = Device::factory()->create(['id_user' => $user->id_user]);

        $response = $this->actingAs($user)->postJson("/api/devices/{$device->id_device}/commands", [
            'aksi' => 'pump_on',
        ]);

        $response->assertStatus(202)
            ->assertJsonStructure(['id_command', 'status']);
        $this->assertEquals('pending', $response->json('status'));

        $this->assertDatabaseHas('device_commands', [
            'id_device' => $device->id_device,
            'aksi' => 'pump_on',
            'status' => 'pending',
        ]);
    }

    public function test_api_device_send_command_conflict(): void
    {
        $user = User::factory()->create();
        $device = Device::factory()->create(['id_user' => $user->id_user]);

        DeviceCommand::create([
            'id_device' => $device->id_device,
            'id_user' => $user->id_user,
            'aksi' => 'pump_on',
            'status' => 'pending',
        ]);

        $response = $this->actingAs($user)->postJson("/api/devices/{$device->id_device}/commands", [
            'aksi' => 'pump_on',
        ]);

        $response->assertStatus(409);
    }
}

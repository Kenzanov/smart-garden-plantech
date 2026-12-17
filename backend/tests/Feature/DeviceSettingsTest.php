<?php

namespace Tests\Feature;

use App\Models\Device;
use App\Models\DeviceSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DeviceSettingsTest extends TestCase
{
    use RefreshDatabase;

    public function test_device_created_via_admin_web_has_default_settings(): void
    {
        $admin = User::factory()->admin()->create();
        $user = User::factory()->create();

        $this->actingAs($admin)->post(route('admin.devices.store'), [
            'nama_perangkat' => 'Test Device',
            'lokasi' => 'Test Location',
            'id_user' => $user->id_user,
        ]);

        $device = Device::where('nama_perangkat', 'Test Device')->first();
        $this->assertNotNull($device);

        $setting = DeviceSetting::where('id_device', $device->id_device)->first();
        $this->assertNotNull($setting);
        $this->assertEquals(40, $setting->ambang_bawah);
        $this->assertEquals(60, $setting->ambang_atas);
        $this->assertEquals(30, $setting->durasi_maks_pompa);
        $this->assertEquals(60, $setting->jeda_resap);
        $this->assertEquals('auto', $setting->mode);
    }

    public function test_device_created_via_admin_api_has_default_settings(): void
    {
        $admin = User::factory()->admin()->create();
        $user = User::factory()->create();

        $response = $this->actingAs($admin)->postJson('/api/admin/devices', [
            'nama_perangkat' => 'API Device',
            'lokasi' => 'API Location',
            'id_user' => $user->id_user,
        ]);

        $response->assertStatus(201);
        $deviceId = $response->json('device.id_device');

        $setting = DeviceSetting::where('id_device', $deviceId)->first();
        $this->assertNotNull($setting);
        $this->assertEquals(40, $setting->ambang_bawah);
        $this->assertEquals(60, $setting->ambang_atas);
        $this->assertEquals(30, $setting->durasi_maks_pompa);
        $this->assertEquals(60, $setting->jeda_resap);
        $this->assertEquals('auto', $setting->mode);
    }

    public function test_dashboard_for_device_without_data_and_without_settings_returns_200(): void
    {
        $user = User::factory()->create();
        $device = Device::factory()->create(['id_user' => $user->id_user]);
        // No DeviceSetting, no SensorReading

        $response = $this->actingAs($user)->get(route('dashboard'));

        $response->assertStatus(200);
    }

    public function test_api_telemetry_for_device_without_settings_returns_201_with_defaults(): void
    {
        $user = User::factory()->create();
        $device = Device::factory()->withPlainKey('dev_testkey123456789')->create(['id_user' => $user->id_user]);
        // No DeviceSetting created

        $response = $this->withHeaders(['X-Device-Key' => 'dev_testkey123456789'])->postJson('/api/device/telemetry', [
            'kelembaban_persen' => 50,
            'nilai_adc' => 2048,
            'status_pompa' => false,
            'status_servo' => false,
            'status_sensor' => true,
        ]);

        $response->assertStatus(201);
        $this->assertEquals(40, $response->json('ambang_bawah'));
        $this->assertEquals(60, $response->json('ambang_atas'));
        $this->assertEquals(30, $response->json('durasi_maks_pompa'));
        $this->assertEquals(60, $response->json('jeda_resap'));
        $this->assertEquals('auto', $response->json('mode'));

        // Verify DeviceSetting was created with defaults
        $setting = DeviceSetting::where('id_device', $device->id_device)->first();
        $this->assertNotNull($setting);
        $this->assertEquals(40, $setting->ambang_bawah);
        $this->assertEquals(60, $setting->ambang_atas);
    }

    public function test_backfill_command_creates_settings_for_devices_without(): void
    {
        $user = User::factory()->create();
        $device1 = Device::factory()->create(['id_user' => $user->id_user]);
        $device2 = Device::factory()->create(['id_user' => $user->id_user]);
        // device1 has no setting, device2 has setting
        DeviceSetting::factory()->create(['id_device' => $device2->id_device, 'ambang_bawah' => 50]);

        $this->artisan('app:backfill-device-settings');

        $this->assertDatabaseHas('device_settings', [
            'id_device' => $device1->id_device,
            'ambang_bawah' => 40,
            'ambang_atas' => 60,
        ]);

        // device2 should not be affected
        $this->assertDatabaseHas('device_settings', [
            'id_device' => $device2->id_device,
            'ambang_bawah' => 50,
        ]);
    }

    public function test_device_data_endpoint_returns_default_settings_when_missing(): void
    {
        $user = User::factory()->create();
        $device = Device::factory()->create(['id_user' => $user->id_user]);
        // No DeviceSetting

        $response = $this->actingAs($user)->getJson(route('api.device.data', $device->id_device));

        $response->assertStatus(200);
        $this->assertEquals(40, $response->json('device.settings.ambang_bawah'));
        $this->assertEquals(60, $response->json('device.settings.ambang_atas'));
    }
}

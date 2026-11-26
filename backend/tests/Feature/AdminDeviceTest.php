<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\Device;
use App\Models\DeviceSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminDeviceTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_delete_device(): void
    {
        $admin = User::factory()->admin()->create();
        $user = User::factory()->create();
        $device = Device::factory()->create(['id_user' => $user->id_user]);
        DeviceSetting::factory()->create(['id_device' => $device->id_device]);

        $response = $this->actingAs($admin)->delete(route('admin.devices.destroy', $device->id_device));

        $response->assertRedirect(route('admin.devices'));
        $response->assertSessionHas('success', 'Perangkat berhasil dihapus.');
        $this->assertDatabaseMissing('devices', ['id_device' => $device->id_device]);
    }

    public function test_non_admin_cannot_access_devices(): void
    {
        $user = User::factory()->create();
        $device = Device::factory()->create(['id_user' => $user->id_user]);

        $response = $this->actingAs($user)->get(route('admin.devices'));

        $response->assertStatus(403);
    }

    public function test_user_cannot_delete_other_user_device(): void
    {
        $user1 = User::factory()->create();
        $user2 = User::factory()->create();
        $device = Device::factory()->create(['id_user' => $user2->id_user]);

        $response = $this->actingAs($user1)->delete(route('admin.devices.destroy', $device->id_device));

        $response->assertStatus(403);
    }

    public function test_device_creation_generates_api_key_and_shows_once(): void
    {
        $admin = User::factory()->admin()->create();
        $user = User::factory()->create();

        $response = $this->actingAs($admin)->post(route('admin.devices.store'), [
            'nama_perangkat' => 'Test Device',
            'lokasi' => 'Test Location',
            'id_user' => $user->id_user,
        ]);

        $response->assertRedirect(route('admin.devices'));
        $response->assertSessionHas('success', 'Perangkat berhasil ditambahkan.');
        $response->assertSessionHas('api_key');

        $apiKey = $response->baseResponse->headers->get('X-Session-Api-Key') ?? session('api_key');
        // Get the api_key from the session that was flashed
        $apiKey = $this->getFlushedSessionValue($response, 'api_key');
        $this->assertNotNull($apiKey);
        $this->assertEquals(40, strlen($apiKey));
        $this->assertStringStartsWith('dev_', $apiKey);

        // Verify hash is stored in database
        $device = Device::where('nama_perangkat', 'Test Device')->first();
        $this->assertNotNull($device);
        $this->assertTrue(Hash::check($apiKey, $device->api_key_hash));

        // Verify activity log
        $this->assertDatabaseHas('activity_logs', [
            'aksi' => 'KELOLA_DATA',
        ]);

        $log = ActivityLog::where('aksi', 'KELOLA_DATA')->whereJsonContains('detail->action', 'create_device')->first();
        $this->assertNotNull($log);
        $detail = json_decode($log->detail, true);
        $this->assertEquals('create_device', $detail['action']);
        $this->assertEquals($device->id_device, $detail['device_id']);
        $this->assertArrayNotHasKey('api_key', $detail); // Key not logged

        // Follow redirect - key SHOULD appear once on this page load
        $followResponse = $this->actingAs($admin)->get(route('admin.devices'));
        $followResponse->assertSee($apiKey);

        // Second page load - key should be gone
        $secondResponse = $this->actingAs($admin)->get(route('admin.devices'));
        $secondResponse->assertDontSee($apiKey);
    }

    private function getFlushedSessionValue($response, $key)
    {
        // Laravel stores flashed session data in the response's session
        $session = $response->baseResponse->getSession();
        if ($session && $session->has($key)) {
            return $session->get($key);
        }
        // Fallback: check the session directly
        return session($key);
    }

    public function test_regenerate_api_key_shows_new_key_once_and_invalidates_old(): void
    {
        $admin = User::factory()->admin()->create();
        $user = User::factory()->create();
        $device = Device::factory()->create(['id_user' => $user->id_user]);
        DeviceSetting::factory()->create(['id_device' => $device->id_device]);

        // Get initial key by creating device via API
        $initialKey = 'dev_' . str_repeat('a', 36); // 40 chars
        $device->update(['api_key_hash' => Hash::make($initialKey)]);

        // Verify old key works for telemetry
        $oldKeyWorks = $this->call('POST', '/api/device/telemetry', [
            'kelembaban_persen' => 50,
            'nilai_adc' => 2000,
            'status_pompa' => false,
            'status_servo' => false,
            'status_sensor' => true,
        ], [], [], ['HTTP_X_DEVICE_KEY' => $initialKey]);
        $this->assertEquals(201, $oldKeyWorks->status());

        // Regenerate API key
        $response = $this->actingAs($admin)->post(route('admin.devices.regenerate-api-key', $device->id_device));

        $response->assertRedirect(route('admin.devices'));
        $response->assertSessionHas('success', 'API Key berhasil dibuat ulang.');
        $response->assertSessionHas('api_key');

        $newApiKey = $this->getFlushedSessionValue($response, 'api_key');
        $this->assertNotNull($newApiKey);
        $this->assertEquals(40, strlen($newApiKey));
        $this->assertStringStartsWith('dev_', $newApiKey);
        $this->assertNotEquals($initialKey, $newApiKey);

        // Verify new hash is stored
        $device->refresh();
        $this->assertTrue(Hash::check($newApiKey, $device->api_key_hash));
        $this->assertFalse(Hash::check($initialKey, $device->api_key_hash));

        // Verify activity log
        $log = ActivityLog::where('aksi', 'KELOLA_DATA')->whereJsonContains('detail->action', 'regenerate_api_key')->first();
        $this->assertNotNull($log);
        $detail = json_decode($log->detail, true);
        $this->assertEquals('regenerate_api_key', $detail['action']);
        $this->assertEquals($device->id_device, $detail['device_id']);
        $this->assertArrayNotHasKey('api_key', $detail); // Key not logged

        // Old key should no longer work for telemetry
        $oldKeyFails = $this->call('POST', '/api/device/telemetry', [
            'kelembaban_persen' => 50,
            'nilai_adc' => 2000,
            'status_pompa' => false,
            'status_servo' => false,
            'status_sensor' => true,
        ], [], [], ['HTTP_X_DEVICE_KEY' => $initialKey]);
        $this->assertEquals(401, $oldKeyFails->status());

        // New key should work for telemetry
        $newKeyWorks = $this->call('POST', '/api/device/telemetry', [
            'kelembaban_persen' => 50,
            'nilai_adc' => 2000,
            'status_pompa' => false,
            'status_servo' => false,
            'status_sensor' => true,
        ], [], [], ['HTTP_X_DEVICE_KEY' => $newApiKey]);
        $this->assertEquals(201, $newKeyWorks->status());

        // Follow redirect - key SHOULD appear once on this page load
        $followResponse = $this->actingAs($admin)->get(route('admin.devices'));
        $followResponse->assertSee($newApiKey);

        // Second page load - key should be gone
        $secondResponse = $this->actingAs($admin)->get(route('admin.devices'));
        $secondResponse->assertDontSee($newApiKey);
    }

    public function test_api_key_is_40_characters(): void
    {
        $admin = User::factory()->admin()->create();
        $user = User::factory()->create();

        $response = $this->actingAs($admin)->post(route('admin.devices.store'), [
            'nama_perangkat' => 'Test Device',
            'lokasi' => 'Test Location',
            'id_user' => $user->id_user,
        ]);

        $apiKey = $this->getFlushedSessionValue($response, 'api_key');
        $this->assertEquals(40, strlen($apiKey));

        // Also test regenerate
        $device = Device::where('nama_perangkat', 'Test Device')->first();
        $response = $this->actingAs($admin)->post(route('admin.devices.regenerate-api-key', $device->id_device));
        $newApiKey = $this->getFlushedSessionValue($response, 'api_key');
        $this->assertEquals(40, strlen($newApiKey));
    }
}

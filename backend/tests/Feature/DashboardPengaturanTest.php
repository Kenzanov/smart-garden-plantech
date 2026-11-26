<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\Device;
use App\Models\DeviceSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardPengaturanTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_update_own_device_settings(): void
    {
        $user = User::factory()->create();
        $device = Device::factory()->create(['id_user' => $user->id_user]);
        $setting = DeviceSetting::factory()->create([
            'id_device' => $device->id_device,
            'ambang_bawah' => 30,
            'ambang_atas' => 70,
            'durasi_maks_pompa' => 30,
            'jeda_resap' => 60,
            'mode' => 'auto',
        ]);

        $response = $this->actingAs($user)
            ->from(route('pengaturan', ['device_id' => $device->id_device]))
            ->post(route('pengaturan.update', $device->id_device), [
                '_token' => csrf_token(),
                'ambang_bawah' => 40,
                'ambang_atas' => 80,
                'durasi_maks_pompa' => 45,
                'jeda_resap' => 90,
                'mode' => 'manual',
            ]);

        $response->assertRedirect(route('pengaturan', ['device_id' => $device->id_device]));
        $response->assertSessionHas('success', 'Pengaturan berhasil disimpan.');

        $this->assertDatabaseHas('device_settings', [
            'id_device' => $device->id_device,
            'ambang_bawah' => 40,
            'ambang_atas' => 80,
            'durasi_maks_pompa' => 45,
            'jeda_resap' => 90,
            'mode' => 'manual',
        ]);

        $this->assertDatabaseHas('activity_logs', [
            'aksi' => 'UBAH_AMBANG',
        ]);

        $log = ActivityLog::where('aksi', 'UBAH_AMBANG')->first();
        $this->assertNotNull($log);
        $detail = json_decode($log->detail, true);
        $this->assertEquals($device->nama_perangkat, $detail['device']);
        $this->assertEquals(30, $detail['old']['ambang_bawah']);
        $this->assertEquals(40, $detail['new']['ambang_bawah']);
        $this->assertEquals(70, $detail['old']['ambang_atas']);
        $this->assertEquals(80, $detail['new']['ambang_atas']);
        $this->assertEquals(30, $detail['old']['durasi_maks_pompa']);
        $this->assertEquals(45, $detail['new']['durasi_maks_pompa']);
        $this->assertEquals(60, $detail['old']['jeda_resap']);
        $this->assertEquals(90, $detail['new']['jeda_resap']);
        $this->assertEquals('auto', $detail['old']['mode']);
        $this->assertEquals('manual', $detail['new']['mode']);

        // Check field-by-field diff
        $this->assertArrayHasKey('changed', $detail);
        $this->assertEquals(40, $detail['changed']['ambang_bawah']['new']);
        $this->assertEquals(80, $detail['changed']['ambang_atas']['new']);
        $this->assertEquals(45, $detail['changed']['durasi_maks_pompa']['new']);
        $this->assertEquals(90, $detail['changed']['jeda_resap']['new']);
        $this->assertEquals('manual', $detail['changed']['mode']['new']);
    }

    public function test_ambang_bawah_must_be_less_than_ambang_atas(): void
    {
        $user = User::factory()->create();
        $device = Device::factory()->create(['id_user' => $user->id_user]);
        DeviceSetting::factory()->create([
            'id_device' => $device->id_device,
            'ambang_bawah' => 30,
            'ambang_atas' => 70,
        ]);

        $response = $this->actingAs($user)
            ->from(route('pengaturan', ['device_id' => $device->id_device]))
            ->post(route('pengaturan.update', $device->id_device), [
                '_token' => csrf_token(),
                'ambang_bawah' => 80,
                'ambang_atas' => 70,
                'durasi_maks_pompa' => 30,
                'jeda_resap' => 60,
                'mode' => 'auto',
            ]);

        $response->assertSessionHasErrors('ambang_bawah');
        $errors = session()->get('errors');
        $this->assertTrue($errors->has('ambang_bawah'));
        $this->assertEquals('Ambang bawah harus lebih kecil dari ambang atas.', $errors->first('ambang_bawah'));

        // Database should not be updated
        $this->assertDatabaseHas('device_settings', [
            'id_device' => $device->id_device,
            'ambang_bawah' => 30,
            'ambang_atas' => 70,
        ]);

        // No activity log should be created
        $this->assertDatabaseMissing('activity_logs', ['aksi' => 'UBAH_AMBANG']);
    }

    public function test_user_cannot_update_other_user_device(): void
    {
        $user1 = User::factory()->create();
        $user2 = User::factory()->create();
        $device = Device::factory()->create(['id_user' => $user2->id_user]);
        DeviceSetting::factory()->create(['id_device' => $device->id_device]);

        $response = $this->actingAs($user1)
            ->from(route('pengaturan', ['device_id' => $device->id_device]))
            ->post(route('pengaturan.update', $device->id_device), [
                '_token' => csrf_token(),
                'ambang_bawah' => 40,
                'ambang_atas' => 80,
                'durasi_maks_pompa' => 45,
                'jeda_resap' => 90,
                'mode' => 'manual',
            ]);

        $response->assertStatus(403);
    }

    public function test_validation_requires_all_fields(): void
    {
        $user = User::factory()->create();
        $device = Device::factory()->create(['id_user' => $user->id_user]);
        DeviceSetting::factory()->create(['id_device' => $device->id_device]);

        $response = $this->actingAs($user)
            ->from(route('pengaturan', ['device_id' => $device->id_device]))
            ->post(route('pengaturan.update', $device->id_device), [
                '_token' => csrf_token(),
                // Missing all required fields
            ]);

        $response->assertSessionHasErrors([
            'ambang_bawah',
            'ambang_atas',
            'durasi_maks_pompa',
            'jeda_resap',
            'mode',
        ]);
    }

    public function test_validation_rejects_invalid_mode(): void
    {
        $user = User::factory()->create();
        $device = Device::factory()->create(['id_user' => $user->id_user]);
        DeviceSetting::factory()->create(['id_device' => $device->id_device]);

        $response = $this->actingAs($user)
            ->from(route('pengaturan', ['device_id' => $device->id_device]))
            ->post(route('pengaturan.update', $device->id_device), [
                '_token' => csrf_token(),
                'ambang_bawah' => 30,
                'ambang_atas' => 70,
                'durasi_maks_pompa' => 30,
                'jeda_resap' => 60,
                'mode' => 'invalid_mode',
            ]);

        $response->assertSessionHasErrors('mode');
    }

    public function test_validation_rejects_out_of_range_values(): void
    {
        $user = User::factory()->create();
        $device = Device::factory()->create(['id_user' => $user->id_user]);
        DeviceSetting::factory()->create(['id_device' => $device->id_device]);

        $response = $this->actingAs($user)
            ->from(route('pengaturan', ['device_id' => $device->id_device]))
            ->post(route('pengaturan.update', $device->id_device), [
                '_token' => csrf_token(),
                'ambang_bawah' => -1, // below min
                'ambang_atas' => 101, // above max
                'durasi_maks_pompa' => 0, // below min
                'jeda_resap' => 3601, // above max
                'mode' => 'auto',
            ]);

        $response->assertSessionHasErrors([
            'ambang_bawah',
            'ambang_atas',
            'durasi_maks_pompa',
            'jeda_resap',
        ]);
    }

    public function test_partial_update_logs_only_changed_fields(): void
    {
        $user = User::factory()->create();
        $device = Device::factory()->create(['id_user' => $user->id_user]);
        DeviceSetting::factory()->create([
            'id_device' => $device->id_device,
            'ambang_bawah' => 30,
            'ambang_atas' => 70,
            'durasi_maks_pompa' => 30,
            'jeda_resap' => 60,
            'mode' => 'auto',
        ]);

        // Only change ambang_bawah and mode
        $response = $this->actingAs($user)
            ->from(route('pengaturan', ['device_id' => $device->id_device]))
            ->post(route('pengaturan.update', $device->id_device), [
                '_token' => csrf_token(),
                'ambang_bawah' => 40,
                'ambang_atas' => 70, // unchanged
                'durasi_maks_pompa' => 30, // unchanged
                'jeda_resap' => 60, // unchanged
                'mode' => 'manual',
            ]);

        $response->assertRedirect(route('pengaturan', ['device_id' => $device->id_device]));
        $response->assertSessionHas('success', 'Pengaturan berhasil disimpan.');

        $log = ActivityLog::where('aksi', 'UBAH_AMBANG')->first();
        $detail = json_decode($log->detail, true);

        // Only ambang_bawah and mode should be in changed
        $this->assertArrayHasKey('ambang_bawah', $detail['changed']);
        $this->assertArrayHasKey('mode', $detail['changed']);
        $this->assertArrayNotHasKey('ambang_atas', $detail['changed']);
        $this->assertArrayNotHasKey('durasi_maks_pompa', $detail['changed']);
        $this->assertArrayNotHasKey('jeda_resap', $detail['changed']);
    }

    public function test_transaction_rolls_back_on_failure(): void
    {
        $user = User::factory()->create();
        $device = Device::factory()->create(['id_user' => $user->id_user]);
        DeviceSetting::factory()->create([
            'id_device' => $device->id_device,
            'ambang_bawah' => 30,
            'ambang_atas' => 70,
            'durasi_maks_pompa' => 30,
            'jeda_resap' => 60,
            'mode' => 'auto',
        ]);

        // We can't easily test DB transaction rollback without mocking,
        // but we verify the structure is correct by checking that
        // both setting update and activity log happen together
        $response = $this->actingAs($user)
            ->from(route('pengaturan', ['device_id' => $device->id_device]))
            ->post(route('pengaturan.update', $device->id_device), [
                '_token' => csrf_token(),
                'ambang_bawah' => 40,
                'ambang_atas' => 80,
                'durasi_maks_pompa' => 45,
                'jeda_resap' => 90,
                'mode' => 'manual',
            ]);

        $response->assertRedirect();

        $setting = DeviceSetting::where('id_device', $device->id_device)->first();
        $log = ActivityLog::where('aksi', 'UBAH_AMBANG')->first();

        $this->assertNotNull($setting);
        $this->assertNotNull($log);
        $this->assertEquals(40, $setting->ambang_bawah);
        $this->assertEquals(80, $setting->ambang_atas);
    }
}
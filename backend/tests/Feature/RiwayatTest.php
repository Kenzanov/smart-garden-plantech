<?php

namespace Tests\Feature;

use App\Models\Device;
use App\Models\DeviceSetting;
use App\Models\SensorReading;
use App\Models\User;
use App\Models\WateringLog;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RiwayatTest extends TestCase
{
    use RefreshDatabase;

    public function test_riwayat_page_loads_for_authenticated_user(): void
    {
        $user = User::factory()->create();
        Device::factory()->create(['id_user' => $user->id_user]);

        $response = $this->actingAs($user)->get(route('riwayat'));

        $response->assertStatus(200);
        $response->assertSee('Pilih Perangkat');
    }

    public function test_riwayat_shows_selected_device_data(): void
    {
        $user = User::factory()->create();
        $device = Device::factory()->create(['id_user' => $user->id_user]);
        DeviceSetting::factory()->create([
            'id_device' => $device->id_device,
            'ambang_bawah' => 40,
            'ambang_atas' => 60,
        ]);
        SensorReading::factory()->create([
            'id_device' => $device->id_device,
            'waktu' => now()->subDays(2),
            'kelembaban_persen' => 55,
        ]);
        WateringLog::factory()->create([
            'id_device' => $device->id_device,
            'mulai' => now()->subDays(1),
            'pemicu' => 'auto',
        ]);

        $response = $this->actingAs($user)->get(route('riwayat', ['device_id' => $device->id_device]));

        $response->assertStatus(200);
        $response->assertSee($device->nama_perangkat);
        $response->assertSee('Grafik Kelembaban');
        $response->assertSee('Riwayat Penyiraman');
        $response->assertDontSee('Tidak ada data');
    }

    public function test_riwayat_shows_berlangsung_for_ongoing_watering_log(): void
    {
        $user = User::factory()->create();
        $device = Device::factory()->create(['id_user' => $user->id_user]);

        WateringLog::factory()->create([
            'id_device' => $device->id_device,
            'mulai' => now()->subHour(),
            'selesai' => null,
            'durasi_detik' => null,
            'pemicu' => 'auto',
            'kelembaban_awal' => 45,
            'kelembaban_akhir' => null,
        ]);

        $response = $this->actingAs($user)->get(route('riwayat', ['device_id' => $device->id_device]));

        $response->assertStatus(200);
        $response->assertSee('Berlangsung');
        $response->assertDontSee('0 detik');
        $response->assertDontSee(' detik');
    }

    public function test_riwayat_shows_tidak_ada_data_when_empty(): void
    {
        $user = User::factory()->create();
        $device = Device::factory()->create(['id_user' => $user->id_user]);
        DeviceSetting::factory()->create(['id_device' => $device->id_device]);

        $response = $this->actingAs($user)->get(route('riwayat', ['device_id' => $device->id_device]));

        $response->assertStatus(200);
        $response->assertSee($device->nama_perangkat);
        $response->assertSee('Tidak ada data untuk rentang waktu yang dipilih.');
    }

    public function test_riwayat_error_when_end_date_before_start_date(): void
    {
        $user = User::factory()->create();
        $device = Device::factory()->create(['id_user' => $user->id_user]);

        $response = $this->actingAs($user)->get(route('riwayat', [
            'device_id' => $device->id_device,
            'start_date' => '2026-01-10',
            'end_date' => '2026-01-05',
        ]));

        $response->assertStatus(200);
        $response->assertSee('Tanggal akhir tidak boleh lebih awal dari tanggal awal.');
    }

    public function test_api_riwayat_chart_returns_data(): void
    {
        $user = User::factory()->create();
        $device = Device::factory()->create(['id_user' => $user->id_user]);
        DeviceSetting::factory()->create([
            'id_device' => $device->id_device,
            'ambang_bawah' => 30,
            'ambang_atas' => 70,
        ]);
        SensorReading::factory()->create([
            'id_device' => $device->id_device,
            'waktu' => '2026-01-05 08:00:00',
            'kelembaban_persen' => 50,
        ]);
        SensorReading::factory()->create([
            'id_device' => $device->id_device,
            'waktu' => '2026-01-06 08:00:00',
            'kelembaban_persen' => 45,
        ]);

        $response = $this->actingAs($user)->get(route('api.riwayat.chart', $device->id_device).'?start_date=2026-01-05&end_date=2026-01-06');

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'labels', 'data', 'ambang_bawah', 'ambang_atas',
        ]);
        $response->assertJson([
            'ambang_bawah' => 30,
            'ambang_atas' => 70,
        ]);
        $this->assertCount(2, $response->json('labels'));
        $this->assertCount(2, $response->json('data'));
    }

    public function test_api_riwayat_chart_filters_by_date_range(): void
    {
        $user = User::factory()->create();
        $device = Device::factory()->create(['id_user' => $user->id_user]);
        SensorReading::factory()->create([
            'id_device' => $device->id_device,
            'waktu' => '2026-01-05 08:00:00',
            'kelembaban_persen' => 50,
        ]);
        SensorReading::factory()->create([
            'id_device' => $device->id_device,
            'waktu' => '2026-01-10 08:00:00',
            'kelembaban_persen' => 80,
        ]);

        $response = $this->actingAs($user)->get(route('api.riwayat.chart', $device->id_device).'?start_date=2026-01-05&end_date=2026-01-07');

        $response->assertStatus(200);
        $this->assertCount(1, $response->json('labels'));
        $this->assertSame('05/01 08:00', $response->json('labels.0'));
    }

    public function test_api_riwayat_chart_rejects_other_user_device(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();
        $device = Device::factory()->create(['id_user' => $other->id_user]);

        $response = $this->actingAs($user)->get(route('api.riwayat.chart', $device->id_device), [
            'start_date' => '2026-01-05',
            'end_date' => '2026-01-07',
        ]);

        $response->assertStatus(404);
    }

    public function test_riwayat_data_attributes_contain_raw_json_not_js_expression(): void
    {
        $user = User::factory()->create();
        $device = Device::factory()->create(['id_user' => $user->id_user]);
        DeviceSetting::factory()->create(['id_device' => $device->id_device]);
        SensorReading::factory()->create([
            'id_device' => $device->id_device,
            'waktu' => '2026-01-05 08:00:00',
            'kelembaban_persen' => 50,
        ]);

        $response = $this->actingAs($user)->get(route('riwayat', [
            'device_id' => $device->id_device,
            'start_date' => '2026-01-05',
            'end_date' => '2026-01-05',
        ]));

        $response->assertStatus(200);

        $content = $response->getContent();

        // Data grafik sekarang ada di <script> window.moistureChartData, bukan di atribut data-*
        preg_match('/window\.moistureChartData\s*=\s*(\{.*?\})\s*;\s*<\/script>/s', $content, $chartMatch);

        $this->assertNotEmpty($chartMatch[1] ?? null, 'window.moistureChartData harus tersedia');

        preg_match('/labels:\s*(\[.*?\])\s*,\s*values:\s*(\[.*?\])/s', $chartMatch[1], $dataMatch);
        $this->assertCount(3, $dataMatch, 'labels/values JSON harus tersedia');

        $labels = json_decode($dataMatch[1], true);
        $values = json_decode($dataMatch[2], true);
        $this->assertIsArray($labels);
        $this->assertIsArray($values);
        $this->assertNotEmpty($labels);
        $this->assertNotEmpty($values);
    }
}

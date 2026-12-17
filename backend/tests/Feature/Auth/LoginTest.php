<?php

namespace Tests\Feature\Auth;

use App\Models\ActivityLog;
use App\Models\Device;
use App\Models\SensorReading;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_login_benar_admin_redirect_ke_kelola()
    {
        $response = $this->post('/login', [
            'email' => 'admin@plantech.test',
            'password' => 'password',
        ]);

        $response->assertRedirect(route('admin.kelola'));
        $this->assertAuthenticatedAs(User::where('email', 'admin@plantech.test')->first());

        $log = ActivityLog::where('aksi', 'LOGIN')
            ->where('id_user', 1)
            ->where('detail', 'Login berhasil.')
            ->latest()
            ->first();
        $this->assertNotNull($log);
    }

    public function test_login_benar_user_redirect_ke_dashboard()
    {
        $response = $this->post('/login', [
            'email' => 'budi@plantech.test',
            'password' => 'password',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs(User::where('email', 'budi@plantech.test')->first());
    }

    public function test_login_salah_email_atau_password()
    {
        $response = $this->post('/login', [
            'email' => 'budi@plantech.test',
            'password' => 'salah',
        ]);

        $response->assertSessionHasErrors('email');
        $errors = session()->get('errors')->get('email');
        $this->assertStringContainsString('Email atau kata sandi salah', $errors[0]);
        $this->assertGuest();

        $log = ActivityLog::where('aksi', 'LOGIN_GAGAL')
            ->where('detail', 'Email atau kata sandi salah.')
            ->latest()
            ->first();
        $this->assertNotNull($log);
    }

    public function test_login_email_tidak_terdaftar()
    {
        $response = $this->post('/login', [
            'email' => 'tidakada@plantech.test',
            'password' => 'password',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_logout()
    {
        $this->actingAs(User::where('email', 'budi@plantech.test')->first());

        $response = $this->post('/logout');

        $response->assertRedirect('/');
        $this->assertGuest();
    }

    public function test_rate_limit_login()
    {
        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', [
                'email' => 'budi@plantech.test',
                'password' => 'salah',
            ]);
        }

        $response = $this->post('/login', [
            'email' => 'budi@plantech.test',
            'password' => 'salah',
        ]);

        $response->assertSessionHasErrors('email');
        $errors = session()->get('errors')->get('email');
        $this->assertStringContainsString('Terlalu banyak percobaan login', $errors[0]);
    }

    public function test_non_admin_akses_kelola_403()
    {
        $this->actingAs(User::where('email', 'budi@plantech.test')->first());

        $response = $this->get('/kelola');

        $response->assertStatus(403);
    }

    public function test_admin_akses_kelola_200()
    {
        $this->actingAs(User::where('email', 'admin@plantech.test')->first());

        $response = $this->get('/kelola');

        $response->assertStatus(200);
    }

    public function test_guest_akses_dashboard_redirect_login()
    {
        $response = $this->get('/dashboard');

        $response->assertRedirect(route('login'));
    }

    public function test_user_sudah_login_akses_login_redirect_ke_dashboard()
    {
        $this->actingAs(User::where('email', 'budi@plantech.test')->first());

        $response = $this->get('/login');

        $response->assertRedirect(route('dashboard'));
    }

    public function test_admin_sudah_login_akses_login_redirect_ke_kelola()
    {
        $this->actingAs(User::where('email', 'admin@plantech.test')->first());

        $response = $this->get('/login');

        $response->assertRedirect(route('admin.kelola'));
    }

    public function test_login_form_validation_required_fields()
    {
        $response = $this->post('/login', [
            'email' => '',
            'password' => '',
        ]);

        $response->assertSessionHasErrors(['email', 'password']);
    }

    public function test_login_page_has_toggle_links_with_aria_current()
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
        $response->assertSeeHtml('aria-current="page"');
        $response->assertSeeHtml('aria-current="false"');
    }

    public function test_login_form_has_csrf_token()
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
        $response->assertSeeHtml('name="_token"');
    }

    public function test_admin_melihat_activity_logs_200()
    {
        $this->actingAs(User::where('email', 'admin@plantech.test')->first());

        $response = $this->get('/kelola/activity-logs');

        $response->assertStatus(200);
    }

    public function test_admin_melihat_activity_logs_dengan_filter_tanggal()
    {
        $this->actingAs(User::where('email', 'admin@plantech.test')->first());

        $response = $this->get('/kelola/activity-logs?from_date='.now()->format('Y-m-d').'&to_date='.now()->format('Y-m-d'));

        $response->assertStatus(200);
    }

    public function test_non_admin_akses_activity_logs_403()
    {
        $this->actingAs(User::where('email', 'budi@plantech.test')->first());

        $response = $this->get('/kelola/activity-logs');

        $response->assertStatus(403);
    }

    public function test_baris_log_login_muncul_di_activity_logs()
    {
        $admin = User::where('email', 'admin@plantech.test')->first();

        $this->actingAs($admin);

        $this->post('/login', [
            'email' => 'admin@plantech.test',
            'password' => 'password',
        ]);

        $response = $this->get('/kelola/activity-logs');

        $response->assertStatus(200);
        $response->assertSee('LOGIN');
    }

    public function test_chatbot_pesan_valid_200()
    {
        config([
            'services.llm.api_key' => 'sk-test-key',
            'services.llm.base_url' => 'https://api.openai.com/v1',
            'services.llm.model' => 'gpt-4o-mini',
        ]);

        Http::fake([
            'api.openai.com/*' => Http::response([
                'choices' => [['message' => ['content' => 'Ini adalah balasan dari asisten.']]],
            ], 200),
        ]);

        $response = $this->post('/chatbot', [
            'message' => 'Halo, bagaimana kabar?',
        ]);

        $response->assertStatus(200);
        $response->assertJson(['response' => 'Ini adalah balasan dari asisten.']);
    }

    public function test_chatbot_pesan_kosong_422()
    {
        $response = $this->post('/chatbot', [
            'message' => '',
        ], [
            'Accept' => 'application/json',
        ]);

        $response->assertStatus(422);
    }

    public function test_chatbot_pesan_terlalu_panjang_422()
    {
        $response = $this->post('/chatbot', [
            'message' => str_repeat('a', 501),
        ], [
            'Accept' => 'application/json',
        ]);

        $response->assertStatus(422);
    }

    public function test_chatbot_rate_limit_429()
    {
        config([
            'services.llm.api_key' => 'sk-test-key',
            'services.llm.base_url' => 'https://api.openai.com/v1',
            'services.llm.model' => 'gpt-4o-mini',
        ]);

        Http::fake([
            'api.openai.com/*' => Http::response([
                'choices' => [['message' => ['content' => 'Balasan.']]],
            ], 200),
        ]);

        for ($i = 0; $i < 20; $i++) {
            $this->post('/chatbot', [
                'message' => 'Pesan tes '.$i,
            ]);
        }

        $response = $this->post('/chatbot', [
            'message' => 'Pesan ke 21',
        ]);

        $response->assertStatus(429);
    }

    public function test_chatbot_user_login_hanya_data_sendiri_ke_konteks()
    {
        config([
            'services.llm.api_key' => 'sk-test-key',
            'services.llm.base_url' => 'https://api.openai.com/v1',
            'services.llm.model' => 'gpt-4o-mini',
        ]);
        $systemPromptCaptured = null;

        Http::fake([
            'api.openai.com/*' => function ($request) use (&$systemPromptCaptured) {
                $body = json_decode($request->body(), true);
                $messages = $body['messages'] ?? [];
                $systemPromptCaptured = $messages[0]['content'] ?? '';

                return Http::response([
                    'choices' => [['message' => ['content' => 'Balasan konteks.']]],
                ], 200);
            },
        ]);

        $user1 = User::where('email', 'budi@plantech.test')->first();
        $this->actingAs($user1);

        $device1 = Device::where('id_user', $user1->id_user)->first();
        SensorReading::factory()->create([
            'id_device' => $device1->id_device,
            'kelembaban_persen' => 45,
            'status_pompa' => false,
            'status_servo' => true,
            'waktu' => now(),
        ]);

        $this->post('/chatbot', [
            'message' => 'Bagaimana kondisi tanamanku?',
        ]);

        $this->assertStringContainsString($device1->nama_perangkat, $systemPromptCaptured);
        $this->assertStringNotContainsString('Siti', $systemPromptCaptured);
    }

    public function test_chatbot_api_401_pesan_ramah_tanpa_key()
    {
        config([
            'services.llm.api_key' => 'sk-test-key',
            'services.llm.base_url' => 'https://api.openai.com/v1',
            'services.llm.model' => 'gpt-4o-mini',
        ]);

        Http::fake([
            'api.openai.com/*' => Http::response([], 401),
        ]);

        $response = $this->post('/chatbot', [
            'message' => 'Halo',
        ]);

        $response->assertStatus(200);
        $json = $response->json();
        $this->assertStringContainsString('Maaf', $json['response']);
        $this->assertStringNotContainsString('LLM_API_KEY', $json['response']);
        $this->assertStringNotContainsString('sk-test', $json['response']);
    }

    public function test_chatbot_api_429_pesan_ramah()
    {
        config([
            'services.llm.api_key' => 'sk-test-key',
            'services.llm.base_url' => 'https://api.openai.com/v1',
            'services.llm.model' => 'gpt-4o-mini',
        ]);

        Http::fake([
            'api.openai.com/*' => Http::response([], 429),
        ]);

        $response = $this->post('/chatbot', [
            'message' => 'Halo',
        ]);

        $response->assertStatus(200);
        $json = $response->json();
        $this->assertStringContainsString('Maaf', $json['response']);
        $this->assertStringContainsString('terlalu banyak', $json['response']);
    }

    public function test_chatbot_timeout_pesan_ramah()
    {
        config([
            'services.llm.api_key' => 'sk-test-key',
            'services.llm.base_url' => 'https://api.openai.com/v1',
            'services.llm.model' => 'gpt-4o-mini',
        ]);

        Http::fake([
            'api.openai.com/*' => function () {
                throw new ConnectionException('Connection timed out');
            },
        ]);

        $response = $this->post('/chatbot', [
            'message' => 'Halo',
        ]);

        $response->assertStatus(200);
        $json = $response->json();
        $this->assertStringContainsString('Maaf', $json['response']);
    }

    public function test_chatbot_respons_kosong_pesan_ramah()
    {
        config([
            'services.llm.api_key' => 'sk-test-key',
            'services.llm.base_url' => 'https://api.openai.com/v1',
            'services.llm.model' => 'gpt-4o-mini',
        ]);

        Http::fake([
            'api.openai.com/*' => Http::response([], 200),
        ]);

        $response = $this->post('/chatbot', [
            'message' => 'Halo',
        ]);

        $response->assertStatus(200);
        $json = $response->json();
        $this->assertStringContainsString('Maaf', $json['response']);
        $this->assertStringContainsString('tidak mendapatkan respons', $json['response']);
    }
}

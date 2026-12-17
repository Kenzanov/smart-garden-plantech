<?php

namespace Tests\Feature\Auth;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class RegisterTest extends TestCase
{
    use RefreshDatabase;

    public function test_daftar_sukses_membuat_pengguna_user_dan_login_otomatis()
    {
        $response = $this->post('/daftar', [
            'nama' => 'Budi Santoso',
            'email' => 'budi@plantech.test',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticated();

        $user = User::where('email', 'budi@plantech.test')->first();
        $this->assertNotNull($user);
        $this->assertEquals('user', $user->role);
        $this->assertTrue($user->id_user === auth()->user()->id_user);

        $this->assertDatabaseHas('activity_logs', [
            'id_user' => $user->id_user,
            'aksi' => 'DAFTAR',
            'detail' => 'Pengguna baru mendaftar.',
        ]);

        $log = ActivityLog::where('aksi', 'DAFTAR')->latest()->first();
        $this->assertNotNull($log);
        $this->assertStringNotContainsString('rahasia123', $log->detail);
        $this->assertNotNull($log->ip_address);
    }

    public function test_role_admin_dari_request_diabaikan_roleselalu_user()
    {
        $response = $this->post('/daftar', [
            'nama' => 'Hacker',
            'email' => 'hacker@plantech.test',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
            'role' => 'admin',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticated();

        $user = User::where('email', 'hacker@plantech.test')->first();
        $this->assertNotNull($user);
        $this->assertEquals('user', $user->role);
        $this->assertFalse($user->isAdmin());
    }

    public function test_email_duplikat_ditolak()
    {
        $existing = User::factory()->create(['email' => 'budi@plantech.test']);

        $response = $this->post('/daftar', [
            'nama' => 'Budi Lagi',
            'email' => 'budi@plantech.test',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ]);

        $response->assertSessionHasErrors('email');
        $errors = session()->get('errors')->get('email');
        $this->assertStringContainsString('sudah terdaftar', $errors[0]);
        $this->assertGuest();
    }

    public function test_kata_sandi_tidak_cocok_ditolak()
    {
        $response = $this->post('/daftar', [
            'nama' => 'Budi',
            'email' => 'budi@plantech.test',
            'password' => 'rahasia123',
            'password_confirmation' => 'salah12345',
        ]);

        $response->assertSessionHasErrors('password');
        $this->assertGuest();
    }

    public function test_validasi_field_wajib()
    {
        $response = $this->post('/daftar', [
            'nama' => '',
            'email' => '',
            'password' => '',
            'password_confirmation' => '',
        ]);

        $response->assertSessionHasErrors(['nama', 'email', 'password', 'password_confirmation']);
    }

    public function test_kata_sandi_minimal_8_karakter()
    {
        $response = $this->post('/daftar', [
            'nama' => 'Budi',
            'email' => 'budi@plantech.test',
            'password' => '123',
            'password_confirmation' => '123',
        ]);

        $response->assertSessionHasErrors('password');
    }

    public function test_throttle_daftar_hasilkan_429()
    {
        $ip = '127.0.0.1';
        $key = 'register:'.$ip;

        for ($i = 0; $i < 5; $i++) {
            RateLimiter::hit($key, 60);
        }

        $response = $this->post('/daftar', [
            'nama' => 'User ke 6',
            'email' => 'user6@plantech.test',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ], [
            'Accept' => 'application/json',
        ]);

        $response->assertStatus(429);
    }

    public function test_pengguna_sudah_login_diarahkan_dari_daftar()
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/daftar');

        $response->assertRedirect(route('dashboard'));
    }

    public function test_pengguna_tanpa_perangkat_membuka_dashboard_200()
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertStatus(200);
        $response->assertSee('Belum ada perangkat yang terhubung ke akunmu');
    }

    public function test_halaman_daftar_200()
    {
        $response = $this->get('/daftar');

        $response->assertStatus(200);
        $response->assertSee('Daftar Akun');
        $response->assertSee('Sudah punya akun?');
    }

    public function test_daftar_page_has_toggle_links_with_aria_current()
    {
        $response = $this->get('/daftar');

        $response->assertStatus(200);
        $response->assertSeeHtml('aria-current="page"');
        $response->assertSeeHtml('aria-current="false"');
    }

    public function test_daftar_form_has_csrf_token()
    {
        $response = $this->get('/daftar');

        $response->assertStatus(200);
        $response->assertSeeHtml('name="_token"');
    }
}

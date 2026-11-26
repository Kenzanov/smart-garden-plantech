<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    public function show()
    {
        if (Auth::check()) {
            return $this->redirectByRole(Auth::user());
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $ip = $request->ip();
        $key = 'login:'.$ip;

        // Rate limiting: 5 attempts per minute
        if (RateLimiter::tooManyAttempts($key, 5)) {
            $seconds = RateLimiter::availableIn($key);
            $this->logActivity(null, 'LOGIN_GAGAL', "Rate limit exceeded. Try again in {$seconds} seconds.", $ip);

            throw ValidationException::withMessages([
                'email' => 'Terlalu banyak percobaan login. Silakan coba lagi dalam '.$seconds.' detik.',
            ]);
        }

        $credentials = $request->only('email', 'password');
        $remember = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();
            RateLimiter::clear($key);

            $user = Auth::user();
            $this->logActivity($user->id_user, 'LOGIN', 'Login berhasil.', $ip);

            return $this->redirectByRole($user);
        }

        RateLimiter::hit($key, 60);
        $this->logActivity(null, 'LOGIN_GAGAL', 'Email atau kata sandi salah.', $ip);

        throw ValidationException::withMessages([
            'email' => 'Email atau kata sandi salah.',
        ]);
    }

    public function logout(Request $request)
    {
        $user = Auth::user();
        $ip = $request->ip();

        if ($user) {
            $this->logActivity($user->id_user, 'LOGIN', 'Logout.', $ip);
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('success', 'Anda telah keluar.');
    }

    private function redirectByRole(User $user)
    {
        if ($user->isAdmin()) {
            return redirect()->route('admin.kelola');
        }

        return redirect()->route('dashboard');
    }

    private function logActivity(?int $userId, string $aksi, string $detail, string $ip): void
    {
        ActivityLog::create([
            'id_user' => $userId,
            'aksi' => $aksi,
            'detail' => $detail,
            'ip_address' => $ip,
        ]);
    }
}

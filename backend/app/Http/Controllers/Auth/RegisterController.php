<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegisterRequest;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;

class RegisterController extends Controller
{
    public function show()
    {
        if (Auth::check()) {
            return $this->redirectByRole(Auth::user());
        }

        return view('auth.register');
    }

    public function register(RegisterRequest $request)
    {
        $ip = $request->ip();
        $key = 'register:'.$ip;

        if (RateLimiter::tooManyAttempts($key, 5)) {
            $seconds = RateLimiter::availableIn($key);

            return response()->json([
                'message' => 'Terlalu banyak percobaan daftar. Silakan coba lagi dalam '.$seconds.' detik.',
            ], 429);
        }

        $validated = $request->validated();

        $user = User::create([
            'nama' => $validated['nama'],
            'email' => $validated['email'],
            'password_hash' => Hash::make($validated['password']),
            'role' => 'user',
        ]);

        RateLimiter::hit($key, 60);

        ActivityLog::create([
            'id_user' => $user->id_user,
            'aksi' => 'DAFTAR',
            'detail' => 'Pengguna baru mendaftar.',
            'ip_address' => $ip,
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('dashboard');
    }

    private function redirectByRole(User $user)
    {
        if ($user->isAdmin()) {
            return redirect()->route('admin.kelola');
        }

        return redirect()->route('dashboard');
    }
}

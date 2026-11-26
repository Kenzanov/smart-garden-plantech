@extends('layouts.app')

@section('title', 'Masuk — Plantech')

@section('content')
    <section class="section-bone min-h-[calc(100vh-200px)] flex items-center justify-center">
        <div class="container-main">
            <div class="max-w-md mx-auto">
                <div class="text-center mb-10">
                    <a href="/" class="inline-flex items-center gap-2 mb-6" aria-label="Plantech Home">
                        <svg class="w-12 h-12" viewBox="0 0 32 32" fill="none" aria-hidden="true">
                            <path d="M16 2C10.5 2 6 6.5 6 12c0 3.5 2 6.5 5 9.5 1.5 1.5 3.5 2.5 5.5 2.5s4-1 5.5-2.5C26 18.5 28 15.5 28 12c0-5.5-4.5-10-10-10z" stroke="currentColor" stroke-width="2"/>
                            <path d="M16 6c3 0 5.5 2 6.5 4.5C21 13.5 18.5 16 16 18.5S9 13.5 9.5 10.5C10.5 8 13 6 16 6z" stroke="currentColor" stroke-width="1.5"/>
                        </svg>
                        <span class="font-serif text-heading tracking-[-0.012em] lowercase">plantech</span>
                    </a>
                    <h1 class="font-serif text-heading tracking-[-0.012em] mb-2">Masuk ke Akun</h1>
                    <p class="text-body text-pewter">Masuk untuk memantau dan mengelola tanaman Anda</p>
                </div>

                <x-card variant="default">
                    <form method="POST" action="{{ route('login') }}" class="space-y-5" novalidate>
                        @csrf

                        {{-- Email --}}
                        <div>
                            <label for="email" class="block text-body-sm text-charcoal mb-2 font-medium">Email</label>
                            <input
                                type="email"
                                name="email"
                                id="email"
                                value="{{ old('email') }}"
                                placeholder="nama@contoh.com"
                                class="input"
                                required
                                autocomplete="email"
                                autofocus
                                aria-describedby="email-error"
                            />
                            @error('email')
                                <p id="email-error" class="mt-1.5 text-caption text-red-600" role="alert">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Password --}}
                        <div>
                            <label for="password" class="block text-body-sm text-charcoal mb-2 font-medium">Kata Sandi</label>
                            <input
                                type="password"
                                name="password"
                                id="password"
                                placeholder="••••••••"
                                class="input"
                                required
                                autocomplete="current-password"
                                aria-describedby="password-error"
                            />
                            @error('password')
                                <p id="password-error" class="mt-1.5 text-caption text-red-600" role="alert">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Submit --}}
                        <button
                            type="submit"
                            class="btn-primary w-full py-3 text-body"
                        >
                            Masuk
                        </button>
                    </form>

                    {{-- Demo accounts info --}}
                    <div class="mt-6 pt-6 border-t border-moss">
                        <p class="text-caption text-pewter text-center mb-3">Akun Demo</p>
                        <div class="space-y-2 text-caption text-pewter">
                            <p><strong>Admin:</strong> admin@plantech.test / password</p>
                            <p><strong>User 1:</strong> budi@plantech.test / password</p>
                            <p><strong>User 2:</strong> siti@plantech.test / password</p>
                        </div>
                    </div>
                </x-card>

                <p class="text-center text-caption text-pewter mt-6">
                    Belum punya akun? <a href="#daftar" class="text-forest-ink hover:underline font-medium">Daftar di sini</a>
                </p>
            </div>
        </div>
    </section>
@endsection
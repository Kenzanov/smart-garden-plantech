@props([
    'mode' => 'login',
])

@php
    $isLogin = $mode === 'login';
    $title = $isLogin ? 'Masuk ke Akun' : 'Daftar Akun';
    $subtitle = $isLogin
        ? 'Masuk untuk memantau dan mengelola tanaman Anda'
        : 'Buat akun baru untuk memantau dan mengelola tanaman Anda';
    $action = $isLogin ? route('login') : route('register.post');
    $submitLabel = $isLogin ? 'Masuk' : 'Daftar';
    $loginActive = $isLogin;
    $registerActive = !$isLogin;
@endphp

<section class="section-bone pb-[64px]">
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
            </div>

            <x-card variant="default" class="p-[30px] mt-[48px]">
                <div class="grid grid-cols-2 w-full bg-ash-gray rounded-[var(--radius-pill)] p-[1px] mb-8" role="tablist" aria-label="Mode autentikasi">
                    <a href="{{ route('login') }}"
                       role="tab"
                       aria-selected="{{ $loginActive ? 'true' : 'false' }}"
                       aria-current="{{ $loginActive ? 'page' : 'false' }}"
                       class="flex h-[44px] items-center justify-center rounded-[var(--radius-pill)] text-body-sm font-medium transition-colors
                               {{ $loginActive ? 'bg-forest-ink text-pure-white' : 'text-charcoal hover:text-forest-ink' }}">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}"
                       role="tab"
                       aria-selected="{{ $registerActive ? 'true' : 'false' }}"
                       aria-current="{{ $registerActive ? 'page' : 'false' }}"
                       class="flex h-[44px] items-center justify-center rounded-[var(--radius-pill)] text-body-sm font-medium transition-colors
                               {{ $registerActive ? 'bg-forest-ink text-pure-white' : 'text-charcoal hover:text-forest-ink' }}">
                        Daftar
                    </a>
                </div>

                <div class="relative w-20 h-20 mx-auto mb-6" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">
                    <svg class="w-full h-full transform -rotate-90" viewBox="0 0 36 36">
                        <circle cx="18" cy="18" r="18" stroke="var(--color-moss)" stroke-width="4" fill="none"/>
                        <circle cx="18" cy="18" r="18" stroke="var(--color-forest-ink)" stroke-width="4" fill="none"
                                stroke-dasharray="113.1"
                                :style="{ strokeDashoffset: (113.1 * (1 - progress)) + 'px' }"/>
                    </svg>
                    <span class="absolute inset-0 flex items-center justify-center text-caption font-medium text-pewter" aria-hidden="true" x-text="Math.round(progress * 100) + '%'">0%</span>
                    <span class="sr-only">Kelengkapan formulir</span>
                </div>

                <h1 class="font-serif text-[32px] tracking-[-0.012em] text-center mb-2">{{ $title }}</h1>
                <p class="text-body text-charcoal/80 text-center mb-8 max-w-[40ch] mx-auto text-wrap-balance">{{ $subtitle }}</p>

                <form x-data="authDial()" x-init="init()" method="POST" action="{{ $action }}" class="space-y-5" novalidate>
                    @csrf

                    @if (!$isLogin)
                    {{-- Nama --}}
                    <div>
                        <label for="nama" class="block text-body-sm text-charcoal mb-2 font-medium">Nama Lengkap</label>
                        <input
                            type="text"
                            name="nama"
                            id="nama"
                            value="{{ old('nama') }}"
                            placeholder="Budi Santoso"
                            class="input"
                            required
                            autocomplete="name"
                            autofocus
                            aria-describedby="nama-error"
                        />
                        @error('nama')
                            <p id="nama-error" class="mt-1.5 text-caption text-red-600" role="alert">{{ $message }}</p>
                        @enderror
                    </div>
                    @endif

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
                            {{ $isLogin ? 'autofocus' : '' }}
                            aria-describedby="email-error"
                        />
                        @error('email')
                            <p id="email-error" class="mt-1.5 text-caption text-red-600" role="alert">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Kata Sandi --}}
                    <div>
                        <label for="password" class="block text-body-sm text-charcoal mb-2 font-medium">Kata Sandi</label>
                        <input
                            type="password"
                            name="password"
                            id="password"
                            placeholder="••••••••"
                            class="input"
                            required
                            autocomplete="{{ $isLogin ? 'current-password' : 'new-password' }}"
                            aria-describedby="password-error"
                        />
                        @error('password')
                            <p id="password-error" class="mt-1.5 text-caption text-red-600" role="alert">{{ $message }}</p>
                        @enderror
                    </div>

                    @if (!$isLogin)
                    {{-- Konfirmasi Kata Sandi --}}
                    <div>
                        <label for="password_confirmation" class="block text-body-sm text-charcoal mb-2 font-medium">Konfirmasi Kata Sandi</label>
                        <input
                            type="password"
                            name="password_confirmation"
                            id="password_confirmation"
                            placeholder="••••••••"
                            class="input"
                            required
                            autocomplete="new-password"
                            aria-describedby="password-confirm-error"
                        />
                        @error('password_confirmation')
                            <p id="password-confirm-error" class="mt-1.5 text-caption text-red-600" role="alert">{{ $message }}</p>
                        @enderror
                    </div>
                    @endif

                    <x-button type="submit" variant="primary" class="w-full">{{ $submitLabel }}</x-button>
                </form>

                @if ($isLogin && app()->environment('local'))
                <div class="mt-6 pt-6 border-t border-moss">
                    <p class="text-caption text-pewter text-center mb-3">Akun Demo</p>
                    <div class="space-y-2 text-caption text-pewter">
                        <p><strong>Admin:</strong> admin@plantech.test / password</p>
                        <p><strong>User 1:</strong> budi@plantech.test / password</p>
                        <p><strong>User 2:</strong> siti@plantech.test / password</p>
                    </div>
                </div>
                @endif

                @if (!$isLogin)
                <p class="text-center text-caption text-pewter mt-6">
                    Sudah punya akun? <a href="{{ route('login') }}" class="text-forest-ink hover:underline font-medium">Masuk</a>
                </p>
                @endif
            </x-card>
        </div>
    </div>
</section>

<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('authDial', () => ({
        progress: 0,
        init() {
            const form = this.$el;
            const required = form.querySelectorAll('input[required]');
            const total = required.length;

            const update = () => {
                let valid = 0;
                required.forEach((input) => {
                    if (input.checkValidity()) {
                        valid++;
                    }
                });
                this.progress = total > 0 ? valid / total : 0;
            };

            required.forEach((input) => {
                input.addEventListener('input', update);
                input.addEventListener('change', update);
                input.addEventListener('focusin', update);
            });

            setTimeout(update, 300);
        }
    }));
});
</script>

@props(['mode' => 'login'])
@php
    $isLogin = $mode === 'login';
    $title = $isLogin ? 'Masuk ke Akun' : 'Daftar Akun';
    $subtitle = $isLogin ? 'Masuk untuk memantau dan mengelola tanaman Anda' : 'Buat akun baru untuk memantau dan mengelola tanaman Anda';
    $action = $isLogin ? route('login') : route('register.post');
    $submitLabel = $isLogin ? 'Masuk' : 'Daftar';
@endphp
<style>
.rp-dev-wrap{padding:10.5rem 16px 5rem;font-family:'Space Mono',monospace;color:#141310}
.rp-dev{position:relative;width:min(520px,100%);margin:0 auto;background:linear-gradient(168deg,#f6cd63,#ecb83e 46%,#d99f27 118%);border:3px solid #141310;border-radius:30px;box-shadow:12px 14px 0 rgba(0,0,0,.85),inset 0 2px 0 rgba(255,255,255,.45);padding:26px clamp(16px,4.5vw,30px) 20px}
.rp-vents{position:absolute;top:16px;display:flex;gap:5px}.rp-vents.left{left:22px}.rp-vents.right{right:22px}
.rp-vents i{width:5px;height:16px;border-radius:3px;background:rgba(20,19,16,.55);transform:rotate(24deg)}
.rp-micro{text-align:center;font-size:10px;font-weight:700;letter-spacing:.34em;color:rgba(20,19,16,.62);margin:2px 0 18px}
.rp-head{display:flex;align-items:center;gap:14px;position:static!important;background:transparent!important;box-shadow:none!important;border:none!important}
.rp-logo{width:56px;height:56px;display:grid;place-items:center;background:#141310;border-radius:14px;box-shadow:4px 4px 0 #141310;color:#7df0b2;font-family:'Press Start 2P',monospace;font-size:26px;text-decoration:none}
.rp-head h1{margin:0;font-family:'Press Start 2P',monospace;font-size:clamp(15px,4.4vw,20px);line-height:1.35}
.rp-head p{margin:5px 0 0;font-size:11px;font-weight:700;letter-spacing:.22em;color:rgba(20,19,16,.66)}
.rp-badge{margin-left:auto;display:inline-flex;align-items:center;gap:8px;background:#141310;color:#fff4d8;border-radius:999px;padding:8px 13px;font-size:11px;font-weight:700;letter-spacing:.18em;box-shadow:4px 4px 0 #141310}
.rp-badge i{width:9px;height:9px;border-radius:50%;background:#7df0b2;box-shadow:0 0 9px #7df0b2}
.rp-tabs{display:grid;grid-template-columns:1fr 1fr;gap:12px;margin:22px 0 20px}
.rp-tab{min-height:52px;display:flex;align-items:center;justify-content:center;border:2px solid #141310;border-radius:13px;background:#fff4d8;box-shadow:4px 4px 0 #141310;font-family:'Press Start 2P',monospace;font-size:11px;color:#141310;text-decoration:none}
.rp-tab.active{background:#141310;color:#7df0b2}
.rp-card{background:#fff4d8;border:2px solid #141310;border-radius:16px;box-shadow:5px 5px 0 #141310;padding:22px}
.rp-card h2{font-family:'Press Start 2P',monospace;font-size:15px;line-height:1.7;text-align:center;margin:0 0 8px}
.rp-sub{text-align:center;color:rgba(20,19,16,.62);font-size:12px;line-height:1.7;margin:0 0 18px}
.rp-face{text-align:center;font-family:'Press Start 2P',monospace;font-size:26px;margin-bottom:12px}
.rp-progress{height:18px;border:2px solid #141310;border-radius:9px;background:#e8d9ae;overflow:hidden;margin-bottom:6px}
.rp-progress i{display:block;height:100%;background:#2fbf71;transition:width .25s}
.rp-progress-label{text-align:center;font-size:11px;font-weight:700;letter-spacing:.14em;margin-bottom:18px}
.rp-field{margin-bottom:16px}
.rp-field label{display:block;font-weight:700;font-size:12px;letter-spacing:.08em;text-transform:uppercase;margin-bottom:8px}
.rp-input{width:100%;min-height:54px;background:#fff;border:2px solid #141310;border-radius:12px;box-shadow:3px 3px 0 #141310;padding:12px 14px;font-family:'Space Mono',monospace;font-size:15px;position:static!important;display:block!important}
.rp-err{color:#c0392b;font-size:12px;font-weight:700;margin:7px 0 0}
.rp-save{text-transform:uppercase;width:100%;min-height:58px;background:#141310;color:#7df0b2;border:2px solid #141310;border-radius:13px;box-shadow:5px 5px 0 #141310;font-family:'Press Start 2P',monospace;font-size:12px;cursor:pointer}
.rp-demo{margin-top:20px;padding-top:16px;border-top:2px dashed rgba(20,19,16,.25);font-size:12px;color:rgba(20,19,16,.65);line-height:1.9;text-align:center}
.rp-foot{display:flex;justify-content:space-between;gap:12px;margin-top:24px;padding-top:16px;border-top:2px dashed rgba(20,19,16,.3);font-size:11px;font-weight:700;letter-spacing:.2em;color:rgba(20,19,16,.68);background:transparent!important;box-shadow:none!important}
@media(max-width:640px){.rp-dev-wrap{padding-top:9rem}.rp-logo{width:48px;height:48px}}
</style>
<div class="rp-dev-wrap"><main class="rp-dev">
  <div class="rp-vents left" aria-hidden="true"><i></i><i></i><i></i></div>
  <div class="rp-vents right" aria-hidden="true"><i></i><i></i><i></i></div>
  <div class="rp-micro">SMART GARDEN CONSOLE</div>
  <div class="rp-head">
    <a class="rp-logo" href="/" aria-label="Plantech Home">P</a>
    <div><h1>PLANTECH PET</h1><p>v1.0 • OLED EDITION</p></div>
    <span class="rp-badge"><i></i>ONLINE</span>
  </div>
  <nav class="rp-tabs" role="tablist" aria-label="Mode autentikasi">
    <a class="rp-tab {{ $isLogin ? 'active' : '' }}" href="{{ route('login') }}" role="tab" aria-selected="{{ $isLogin ? 'true' : 'false' }}" aria-current="{{ $isLogin ? 'page' : 'false' }}">MASUK</a>
    <a class="rp-tab {{ !$isLogin ? 'active' : '' }}" href="{{ route('register') }}" role="tab" aria-selected="{{ !$isLogin ? 'true' : 'false' }}" aria-current="{{ !$isLogin ? 'page' : 'false' }}">DAFTAR</a>
  </nav>

  <section class="rp-card" x-data="authDial()" x-init="init()">
    <div class="rp-face" aria-hidden="true">&gt;_&lt;</div>
    <h2>{{ $title }}</h2>
    <p class="rp-sub">{{ $subtitle }}</p>
    <div class="rp-progress" role="progressbar" aria-valuemin="0" aria-valuemax="100" :aria-valuenow="Math.round(progress * 100)"><i :style="'width:' + Math.round(progress * 100) + '%'"></i></div>
    <div class="rp-progress-label"><span x-text="Math.round(progress * 100) + '%'">0%</span> KELENGKAPAN FORMULIR</div>

    <form method="POST" action="{{ $action }}" novalidate>
      @csrf
      @if (!$isLogin)
      <div class="rp-field">
        <label for="nama">Nama Lengkap</label>
        <input class="rp-input" type="text" name="nama" id="nama" value="{{ old('nama') }}" placeholder="Budi Santoso" required autocomplete="name" autofocus aria-describedby="nama-error">
        @error('nama')<p id="nama-error" class="rp-err" role="alert">{{ $message }}</p>@enderror
      </div>
      @endif
      <div class="rp-field">
        <label for="email">Email</label>
        <input class="rp-input" type="email" name="email" id="email" value="{{ old('email') }}" placeholder="nama@contoh.com" required autocomplete="email" {{ $isLogin ? 'autofocus' : '' }} aria-describedby="email-error">
        @error('email')<p id="email-error" class="rp-err" role="alert">{{ $message }}</p>@enderror
      </div>
      <div class="rp-field">
        <label for="password">Kata Sandi</label>
        <input class="rp-input" type="password" name="password" id="password" placeholder="••••••••" required autocomplete="{{ $isLogin ? 'current-password' : 'new-password' }}" aria-describedby="password-error">
        @error('password')<p id="password-error" class="rp-err" role="alert">{{ $message }}</p>@enderror
      </div>
      @if (!$isLogin)
      <div class="rp-field">
        <label for="password_confirmation">Konfirmasi Kata Sandi</label>
        <input class="rp-input" type="password" name="password_confirmation" id="password_confirmation" placeholder="••••••••" required autocomplete="new-password" aria-describedby="password-confirm-error">
        @error('password_confirmation')<p id="password-confirm-error" class="rp-err" role="alert">{{ $message }}</p>@enderror
      </div>
      @endif
      <button class="rp-save" type="submit">{{ $submitLabel }}</button>
    </form>

@if ($isLogin && app()->environment('local'))
                <div class="rp-demo">
                    <p >Akun Demo</p>
                    <div >
                        <p><strong>Admin:</strong> admin@plantech.test / password</p>
                        <p><strong>User 1:</strong> budi@plantech.test / password</p>
                        <p><strong>User 2:</strong> siti@plantech.test / password</p>
                    </div>
                </div>
                @endif

                
    @if (!$isLogin)
      <p class="rp-sub" style="margin-top:18px">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
    @endif
  </section>
  <div class="rp-foot"><span>© PLANTECH 2026</span><span>SELECT • START</span></div>
</main></div>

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

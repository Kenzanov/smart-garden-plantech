@extends('layouts.app')
@section('title', 'Pengaturan — Plantech')
@section('content')
<style>
.rp-dev-wrap{padding:10.5rem 16px 5rem;font-family:'Space Mono',monospace;color:#141310}
.rp-dev{position:relative;width:min(600px,100%);margin:0 auto;background:linear-gradient(168deg,#f6cd63,#ecb83e 46%,#d99f27 118%);border:3px solid #141310;border-radius:30px;box-shadow:12px 14px 0 rgba(0,0,0,.85),inset 0 2px 0 rgba(255,255,255,.45);padding:26px clamp(16px,4.5vw,30px) 20px}
.rp-vents{position:absolute;top:16px;display:flex;gap:5px}.rp-vents.left{left:22px}.rp-vents.right{right:22px}
.rp-vents i{width:5px;height:16px;border-radius:3px;background:rgba(20,19,16,.55);transform:rotate(24deg)}
.rp-micro{text-align:center;font-size:10px;font-weight:700;letter-spacing:.34em;color:rgba(20,19,16,.62);margin:2px 0 18px}
.rp-head{display:flex;align-items:center;gap:14px}
.rp-logo{width:56px;height:56px;display:grid;place-items:center;background:#141310;border-radius:14px;box-shadow:4px 4px 0 #141310;color:#7df0b2;font-family:'Press Start 2P',monospace;font-size:26px}
.rp-head h1{margin:0;font-family:'Press Start 2P',monospace;font-size:clamp(15px,4.4vw,20px);line-height:1.35}
.rp-head p{margin:5px 0 0;font-size:11px;font-weight:700;letter-spacing:.22em;color:rgba(20,19,16,.66)}
.rp-badge{margin-left:auto;display:inline-flex;align-items:center;gap:8px;background:#141310;color:#fff4d8;border-radius:999px;padding:8px 13px;font-size:11px;font-weight:700;letter-spacing:.18em;box-shadow:4px 4px 0 #141310}
.rp-badge i{width:9px;height:9px;border-radius:50%;background:#7df0b2;box-shadow:0 0 9px #7df0b2}
.rp-tabs{display:grid;grid-template-columns:repeat(3,1fr);gap:12px;margin:22px 0 20px}
.rp-tab{min-height:48px;display:flex;align-items:center;justify-content:center;border:2px solid #141310;border-radius:13px;background:#fff4d8;box-shadow:4px 4px 0 #141310;font-family:'Press Start 2P',monospace;font-size:clamp(9px,2.8vw,11px);color:#141310;text-decoration:none}
.rp-tab.active{background:#141310;color:#7df0b2}
.rp-card{background:#fff4d8;border:2px solid #141310;border-radius:16px;box-shadow:5px 5px 0 #141310;padding:18px}
.rp-card-head{display:flex;justify-content:space-between;align-items:center;gap:10px;margin-bottom:14px}
.rp-card-title{font-family:'Press Start 2P',monospace;font-size:11px;line-height:1.6}
.rp-value{background:#141310;color:#7df0b2;border-radius:9px;padding:5px 10px;font-weight:700;font-size:13px;box-shadow:3px 3px 0 rgba(20,19,16,.35)}
.rp-set-row{display:flex;justify-content:space-between;align-items:center;gap:14px;padding:4px 0 16px;border-bottom:2px dashed rgba(20,19,16,.22)}
.rp-lbl{font-weight:700;font-size:13px;letter-spacing:.08em;text-transform:uppercase;line-height:1.5}
.rp-sub{font-size:11px;color:rgba(20,19,16,.58);margin-top:3px;line-height:1.5}
.rp-switch{flex:0 0 auto;width:74px;height:44px;border:2px solid #141310;border-radius:999px;background:#e8d9ae;box-shadow:4px 4px 0 #141310;position:relative;cursor:pointer;padding:0}
.rp-switch::after{content:"";position:absolute;top:4px;left:4px;width:30px;height:30px;border-radius:50%;background:#fff4d8;border:2px solid #141310;transition:left .16s}
.rp-switch[aria-checked="true"]{background:#2fbf71}.rp-switch[aria-checked="true"]::after{left:34px;background:#7df0b2}
.rp-slider{padding:16px 0 4px}
.rp-slider input[type=range]{-webkit-appearance:none;appearance:none;width:100%;height:30px;background:transparent;cursor:pointer}
.rp-slider input[type=range]::-webkit-slider-runnable-track{height:20px;border:2px solid #141310;border-radius:10px;background:linear-gradient(90deg,#2fbf71 var(--fill,50%),#e8d9ae var(--fill,50%))}
.rp-slider input[type=range]::-webkit-slider-thumb{-webkit-appearance:none;width:30px;height:30px;margin-top:-7px;border-radius:9px;background:#ecb83e;border:3px solid #141310;box-shadow:3px 3px 0 #141310}
.rp-slider input[type=range]::-moz-range-track{height:16px;border:2px solid #141310;border-radius:10px;background:#e8d9ae}
.rp-slider input[type=range]::-moz-range-progress{height:16px;border-radius:10px;background:#2fbf71}
.rp-slider input[type=range]::-moz-range-thumb{width:24px;height:24px;border-radius:8px;background:#ecb83e;border:3px solid #141310}
.rp-scale{display:flex;justify-content:space-between;font-size:10px;font-weight:700;letter-spacing:.16em;color:rgba(20,19,16,.55)}
.rp-note{margin-top:16px;background:#141310;color:#fff4d8;border-radius:12px;padding:12px 14px;font-size:11px;letter-spacing:.08em;line-height:1.7;text-transform:uppercase}
.rp-note b{color:#ffb340}
.rp-num-grid{display:grid;grid-template-columns:1fr 1fr;gap:14px;margin-top:16px}
.rp-num{width:100%;min-height:50px;background:#fff;border:2px solid #141310;border-radius:11px;box-shadow:3px 3px 0 #141310;padding:10px 12px;font-family:'Space Mono',monospace;font-weight:700;font-size:16px}
.rp-select{width:100%;min-height:50px;background:#fff;border:2px solid #141310;border-radius:11px;box-shadow:3px 3px 0 #141310;padding:10px 12px;font-family:'Space Mono',monospace;font-weight:700;margin-bottom:16px}
.rp-save{width:100%;margin-top:18px;min-height:56px;background:#141310;color:#7df0b2;border:2px solid #141310;border-radius:13px;box-shadow:5px 5px 0 #141310;font-family:'Press Start 2P',monospace;font-size:11px;cursor:pointer}
.rp-msg{min-height:20px;margin-top:12px;text-align:center;font-size:12px;font-weight:700;letter-spacing:.1em;text-transform:uppercase;color:#146c3c}
.rp-err{color:#c0392b;font-size:12px;font-weight:700;margin:6px 0 0}
.rp-foot{display:flex;justify-content:space-between;gap:12px;margin-top:24px;padding-top:16px;border-top:2px dashed rgba(20,19,16,.3);font-size:11px;font-weight:700;letter-spacing:.2em;color:rgba(20,19,16,.68)}
@media(max-width:640px){.rp-dev-wrap{padding-top:9rem}.rp-num-grid{grid-template-columns:1fr}.rp-logo{width:48px;height:48px}}
.rp-dev-wrap{display:block!important;width:100%!important}
.rp-dev{margin-left:auto!important;margin-right:auto!important;float:none!important}
.rp-dev input,.rp-dev select{position:static!important;transform:none!important}
.rp-foot{background:transparent!important;box-shadow:none!important}
.rp-head{position:static!important}
.rp-card-head{position:static!important;background:transparent!important}
.rp-num-grid>div{min-width:0}
</style>
<div class="rp-dev-wrap"><main class="rp-dev">
  <div class="rp-vents left" aria-hidden="true"><i></i><i></i><i></i></div>
  <div class="rp-vents right" aria-hidden="true"><i></i><i></i><i></i></div>
  <div class="rp-micro">SMART GARDEN CONSOLE</div>
  <header class="rp-head" style="position:static!important;background:transparent!important;box-shadow:none!important;border:none!important">
    <div class="rp-logo" aria-hidden="true">P</div>
    <div><h1>PLANTECH PET</h1><p>v1.0 • OLED EDITION</p></div>
    <span class="rp-badge"><i></i>ONLINE</span>
  </header>
  <nav class="rp-tabs" aria-label="Menu dashboard">
    <a class="rp-tab" href="{{ route('dashboard') }}">MONITOR</a>
    <a class="rp-tab" href="{{ route('riwayat', ['device_id' => $selectedDeviceId]) }}">RIWAYAT</a>
    <a class="rp-tab active" href="{{ route('pengaturan') }}" aria-current="page">SETELAN</a>
  </nav>

  <section class="rp-card">
    <div class="rp-card-head"><span class="rp-card-title">KONFIGURASI SISTEM</span><span class="rp-value">v1.0</span></div>

    @if ($devices->count() > 0)
      <label class="rp-lbl" for="device-filter">Perangkat</label>
      <select id="device-filter" class="rp-select" onchange="changeDevice()">
        <option value="">-- Pilih Perangkat --</option>
        @foreach ($devices as $deviceOption)
          <option value="{{ $deviceOption->id_device }}" {{ $selectedDeviceId == $deviceOption->id_device ? 'selected' : '' }}>{{ $deviceOption->nama_perangkat }}</option>
        @endforeach
      </select>
    @endif

    @if (session('success'))<p class="rp-msg" role="alert">{{ session('success') }}</p>@endif

    @if ($devices->isEmpty())
      <p class="rp-sub">Belum ada perangkat yang terhubung ke akunmu. Hubungi admin untuk menambahkan perangkat.</p>
      @if (Auth::user()->isAdmin())<a class="rp-save" style="display:flex;align-items:center;justify-content:center;text-decoration:none" href="{{ route('admin.kelola') }}">KELOLA PERANGKAT</a>@endif
    @elseif ($selectedDeviceId && $device)
      <form method="POST" action="{{ route('pengaturan.update', $device->id_device) }}" novalidate>
        @csrf @method('POST')
        <div class="rp-set-row">
          <div><div class="rp-lbl">Mode Otomatis</div><div class="rp-sub">Pompa + katup menyiram sendiri saat tanah kering</div></div>
          <button type="button" class="rp-switch" id="autoSwitch" role="switch" aria-checked="{{ (old('mode', $settings->mode ?? 'auto') === 'auto') ? 'true' : 'false' }}" aria-label="Mode otomatis"></button>
          <input type="hidden" name="mode" id="modeInput" value="{{ old('mode', $settings->mode ?? 'auto') }}">
        </div>
        @error('mode')<p class="rp-err" role="alert">{{ $message }}</p>@enderror

        <div class="rp-slider">
          <div class="rp-card-head"><label class="rp-lbl" for="ambang_bawah">Batas Kering — Mulai Siram</label><span class="rp-value" id="lowValue">{{ old('ambang_bawah', $settings->ambang_bawah ?? 40) }}%</span></div>
          <input type="range" id="ambang_bawah" name="ambang_bawah" min="10" max="70" step="1" value="{{ old('ambang_bawah', $settings->ambang_bawah ?? 40) }}" aria-label="Batas kering mulai siram dalam persen">
          <div class="rp-scale"><span>10%</span><span>70%</span></div>
          @error('ambang_bawah')<p class="rp-err" role="alert">{{ $message }}</p>@enderror
        </div>

        <div class="rp-slider">
          <div class="rp-card-head"><label class="rp-lbl" for="ambang_atas">Batas Basah — Berhenti Siram</label><span class="rp-value" id="highValue">{{ old('ambang_atas', $settings->ambang_atas ?? 60) }}%</span></div>
          <input type="range" id="ambang_atas" name="ambang_atas" min="30" max="95" step="1" value="{{ old('ambang_atas', $settings->ambang_atas ?? 60) }}" aria-label="Batas basah berhenti siram dalam persen">
          <div class="rp-scale"><span>30%</span><span>95%</span></div>
          @error('ambang_atas')<p class="rp-err" role="alert">{{ $message }}</p>@enderror
        </div>

        <div class="rp-num-grid">
          <div>
            <label class="rp-lbl" for="durasi_maks_pompa">Durasi Maks Pompa (detik)</label>
            <input class="rp-num" style="position:static!important;display:block!important;width:100%!important;margin:8px 0 0!important" type="number" id="durasi_maks_pompa" name="durasi_maks_pompa" value="{{ old('durasi_maks_pompa', $settings->durasi_maks_pompa ?? 30) }}" min="1" max="3600" required>
            @error('durasi_maks_pompa')<p class="rp-err" role="alert">{{ $message }}</p>@enderror
          </div>
          <div>
            <label class="rp-lbl" for="jeda_resap">Jeda Resap (detik)</label>
            <input class="rp-num" style="position:static!important;display:block!important;width:100%!important;margin:8px 0 0!important" type="number" id="jeda_resap" name="jeda_resap" value="{{ old('jeda_resap', $settings->jeda_resap ?? 60) }}" min="1" max="3600" required>
            @error('jeda_resap')<p class="rp-err" role="alert">{{ $message }}</p>@enderror
          </div>
        </div>

        <div class="rp-note">Pengaman pompa: <b>maks {{ old('durasi_maks_pompa', $settings->durasi_maks_pompa ?? 30) }} detik</b> per sesi siram, lalu berhenti otomatis.</div>
        <button class="rp-save" type="submit">SIMPAN PENGATURAN</button>
        <p class="rp-msg" id="setMsg" role="status" aria-live="polite"></p>
      </form>
    @elseif ($selectedDeviceId && !$device)
      <p class="rp-sub">Perangkat yang dipilih tidak tersedia atau bukan milik Anda.</p>
    @else
      <p class="rp-sub">Pilih perangkat di atas untuk mengubah pengaturannya.</p>
    @endif
  </section>
  <div class="rp-foot"><span>© PLANTECH 2026</span><span>SELECT • START</span></div>
</main></div>
<script>
function changeDevice(){const id=document.getElementById('device-filter').value;const p=new URLSearchParams();if(id)p.set('device_id',id);window.location.href='{{ route('pengaturan') }}?'+p.toString();}
document.addEventListener('DOMContentLoaded',function(){
  const sw=document.getElementById('autoSwitch'),mode=document.getElementById('modeInput');
  if(sw&&mode){sw.addEventListener('click',function(){const on=sw.getAttribute('aria-checked')!=='true';sw.setAttribute('aria-checked',on?'true':'false');mode.value=on?'auto':'manual';});}
  [['ambang_bawah','lowValue'],['ambang_atas','highValue']].forEach(function(pair){
    const el=document.getElementById(pair[0]),badge=document.getElementById(pair[1]);if(!el)return;
    function upd(){const pct=(el.value-el.min)/(el.max-el.min)*100;el.style.setProperty('--fill',pct+'%');if(badge)badge.textContent=el.value+'%';}
    el.addEventListener('input',upd);upd();
  });
  const low=document.getElementById('ambang_bawah'),high=document.getElementById('ambang_atas');
  function valid(){if(low&&high)high.setCustomValidity(parseInt(low.value)>=parseInt(high.value)?'Ambang atas harus lebih besar dari ambang bawah':'');}
  low?.addEventListener('input',valid);high?.addEventListener('input',valid);
});
</script>
@endsection

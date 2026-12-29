@extends('layouts.app')
@section('title', 'Riwayat — Plantech')
@section('content')
<style>
.rp-dev-wrap{padding:10.5rem 16px 5rem;font-family:'Space Mono',monospace;color:#141310}
.rp-dev{position:relative;width:min(680px,100%);margin:0 auto;background:linear-gradient(168deg,#f6cd63,#ecb83e 46%,#d99f27 118%);border:3px solid #141310;border-radius:30px;box-shadow:12px 14px 0 rgba(0,0,0,.85),inset 0 2px 0 rgba(255,255,255,.45);padding:26px clamp(16px,4.5vw,30px) 20px}
.rp-vents{position:absolute;top:16px;display:flex;gap:5px}.rp-vents.left{left:22px}.rp-vents.right{right:22px}
.rp-vents i{width:5px;height:16px;border-radius:3px;background:rgba(20,19,16,.55);transform:rotate(24deg)}
.rp-micro{text-align:center;font-size:10px;font-weight:700;letter-spacing:.34em;color:rgba(20,19,16,.62);margin:2px 0 18px}
.rp-head{display:flex;align-items:center;gap:14px;position:static!important;background:transparent!important;box-shadow:none!important;border:none!important}
.rp-logo{width:56px;height:56px;display:grid;place-items:center;background:#141310;border-radius:14px;box-shadow:4px 4px 0 #141310;color:#7df0b2;font-family:'Press Start 2P',monospace;font-size:26px}
.rp-head h1{margin:0;font-family:'Press Start 2P',monospace;font-size:clamp(15px,4.4vw,20px);line-height:1.35}
.rp-head p{margin:5px 0 0;font-size:11px;font-weight:700;letter-spacing:.22em;color:rgba(20,19,16,.66)}
.rp-badge{margin-left:auto;display:inline-flex;align-items:center;gap:8px;background:#141310;color:#fff4d8;border-radius:999px;padding:8px 13px;font-size:11px;font-weight:700;letter-spacing:.18em;box-shadow:4px 4px 0 #141310}
.rp-badge i{width:9px;height:9px;border-radius:50%;background:#7df0b2;box-shadow:0 0 9px #7df0b2}
.rp-tabs{display:grid;grid-template-columns:repeat(3,1fr);gap:12px;margin:22px 0 20px}
.rp-tab{min-height:48px;display:flex;align-items:center;justify-content:center;border:2px solid #141310;border-radius:13px;background:#fff4d8;box-shadow:4px 4px 0 #141310;font-family:'Press Start 2P',monospace;font-size:clamp(9px,2.8vw,11px);color:#141310;text-decoration:none}
.rp-tab.active{background:#141310;color:#7df0b2}
.rp-card{background:#fff4d8;border:2px solid #141310;border-radius:16px;box-shadow:5px 5px 0 #141310;padding:18px;margin-bottom:20px}
.rp-card-head{display:flex;justify-content:space-between;align-items:center;gap:10px;margin-bottom:14px;position:static!important;background:transparent!important}
.rp-card-title{font-family:'Press Start 2P',monospace;font-size:11px;line-height:1.6}
.rp-live{display:inline-flex;align-items:center;gap:7px;background:#d9f7e4;color:#146c3c;border:2px solid #141310;border-radius:999px;padding:5px 11px;font-size:10px;font-weight:700;letter-spacing:.2em;box-shadow:3px 3px 0 #141310}
.rp-live i{width:8px;height:8px;border-radius:50%;background:#2fbf71}
.rp-filter{display:grid;grid-template-columns:1fr 1fr 1fr;gap:10px;margin-bottom:12px}
.rp-filter label{font-size:11px;font-weight:700;letter-spacing:.08em;text-transform:uppercase}
.rp-input{width:100%;min-height:48px;background:#fff;border:2px solid #141310;border-radius:11px;box-shadow:3px 3px 0 #141310;padding:9px 10px;font-family:'Space Mono',monospace;font-weight:700;position:static!important;display:block!important;margin-top:6px}
.rp-filter-btns{display:grid;grid-template-columns:1fr 1fr;gap:10px}
.rp-btn{min-height:48px;display:flex;align-items:center;justify-content:center;border:2px solid #141310;border-radius:12px;box-shadow:4px 4px 0 #141310;font-family:'Press Start 2P',monospace;font-size:10px;cursor:pointer;text-decoration:none;color:#141310;background:#fff4d8}
.rp-btn.primary{background:#141310;color:#7df0b2}
.rp-oled{background:#050807;border:3px solid #141310;border-radius:16px;padding:16px}
.rp-stats{display:grid;grid-template-columns:repeat(4,1fr);gap:10px;margin-bottom:20px}
.rp-stat{background:#141310;color:#fff4d8;border:2px solid #141310;border-radius:14px;box-shadow:4px 4px 0 rgba(20,19,16,.45);padding:14px 8px;text-align:center}
.rp-stat b{display:block;font-family:'Press Start 2P',monospace;font-size:15px;color:#7df0b2;line-height:1.5}
.rp-stat span{font-size:10px;font-weight:700;letter-spacing:.12em;text-transform:uppercase;color:#b9c9bd}
.rp-log{list-style:none;margin:0;padding:0}
.rp-log-row{display:grid;grid-template-columns:86px 1fr auto;align-items:center;gap:12px;padding:12px 2px;border-bottom:2px dashed rgba(20,19,16,.22)}
.rp-log-row:last-child{border-bottom:none}
.rp-log-time{font-weight:700;font-size:11px;color:rgba(20,19,16,.6);line-height:1.6}
.rp-log-event{font-weight:700;font-size:12px;letter-spacing:.04em;text-transform:uppercase;line-height:1.6}
.rp-log-event small{display:block;color:rgba(20,19,16,.58);text-transform:none;letter-spacing:0}
.rp-val{border:2px solid #141310;border-radius:8px;padding:3px 8px;font-size:11px;font-weight:700;background:#b9f2d2;box-shadow:2px 2px 0 #141310;white-space:nowrap}
.rp-val.amber{background:#ffd98f}.rp-val.cyan{background:#b3ecf5}.rp-val.coral{background:#ffc2ba}
.rp-empty{text-align:center;color:rgba(20,19,16,.6);font-weight:700;padding:28px 10px;line-height:1.7}
.rp-msg{text-align:center;font-size:12px;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:#146c3c;margin:0 0 14px}
.rp-err{color:#c0392b}
.rp-foot{display:flex;justify-content:space-between;gap:12px;margin-top:24px;padding-top:16px;border-top:2px dashed rgba(20,19,16,.3);font-size:11px;font-weight:700;letter-spacing:.2em;color:rgba(20,19,16,.68);background:transparent!important;box-shadow:none!important}
@media(max-width:640px){.rp-dev-wrap{padding-top:9rem}.rp-filter{grid-template-columns:1fr}.rp-stats{grid-template-columns:1fr 1fr}.rp-logo{width:48px;height:48px}.rp-log-row{grid-template-columns:70px 1fr}}
</style>

<div class="rp-dev-wrap" id="riwayat-app" data-route="{{ route('riwayat') }}"><main class="rp-dev">
  <div class="rp-vents left" aria-hidden="true"><i></i><i></i><i></i></div>
  <div class="rp-vents right" aria-hidden="true"><i></i><i></i><i></i></div>
  <div class="rp-micro">SMART GARDEN CONSOLE</div>
  <div class="rp-head">
    <div class="rp-logo" aria-hidden="true">P</div>
    <div><h1>PLANTECH PET</h1><p>v1.0 • OLED EDITION</p></div>
    <span class="rp-badge"><i></i>ONLINE</span>
  </div>
  <nav class="rp-tabs" aria-label="Menu dashboard">
    <a class="rp-tab" href="{{ route('dashboard') }}">MONITOR</a>
    <a class="rp-tab active" href="{{ route('riwayat') }}" aria-current="page">RIWAYAT</a>
    <a class="rp-tab" href="{{ route('pengaturan', ['device_id' => $selectedDeviceId]) }}">SETELAN</a>
  </nav>

  @if (session('success'))<p class="rp-msg" role="alert">{{ session('success') }}</p>@endif
  @if ($errors->any())<p class="rp-msg rp-err" role="alert">{{ $errors->first() }}</p>@endif

  @if ($devices->count() > 0)
    <section class="rp-card">
      <div class="rp-card-head"><span class="rp-card-title">FILTER DATA</span><span class="rp-live"><i></i>LIVE</span></div>
      <form id="filter-form" action="{{ route('riwayat') }}" method="GET">
        <div class="rp-filter">
          <div><label for="device-filter">Perangkat</label>
            <select id="device-filter" name="device_id" class="rp-input">
              <option value="">-- Pilih Perangkat --</option>
              @foreach ($devices as $deviceOption)
                <option value="{{ $deviceOption->id_device }}" {{ $selectedDeviceId == $deviceOption->id_device ? 'selected' : '' }}>{{ $deviceOption->nama_perangkat }}</option>
              @endforeach
            </select>
          </div>
          <div><label for="start-date">Dari</label><input type="date" id="start-date" name="start_date" class="rp-input" value="{{ $startDate }}"></div>
          <div><label for="end-date">Sampai</label><input type="date" id="end-date" name="end_date" class="rp-input" value="{{ $endDate }}"></div>
        </div>
        <div class="rp-filter-btns">
          <button type="submit" class="rp-btn primary">TERAPKAN</button>
          <a href="{{ route('riwayat') }}" class="rp-btn">RESET</a>
        </div>
      </form>
    </section>
  @endif

  @if ($devices->isEmpty())
    <section class="rp-card"><div class="rp-empty">BELUM ADA PERANGKAT<br>Hubungi admin untuk menambahkan perangkat.</div>
      @if (Auth::user()->isAdmin())<a class="rp-btn primary" href="{{ route('admin.kelola') }}">KELOLA PERANGKAT</a>@endif
    </section>
  @elseif ($selectedDeviceId && $device)
    <section class="rp-card">
      <div class="rp-card-head"><span class="rp-card-title" style="text-transform:uppercase">Grafik Kelembaban</span><span class="rp-live"><i></i>{{ $device->nama_perangkat }}</span></div>
      @if ($readings->isEmpty())
        <div class="rp-empty">Tidak ada data untuk rentang waktu yang dipilih.</div>
      @else
        <div class="rp-oled" style="height:320px">
          <canvas id="moistureChart" data-ambang-bawah="{{ $settings?->ambang_bawah ?? 40 }}" data-ambang-atas="{{ $settings?->ambang_atas ?? 60 }}" aria-label="Grafik kelembaban tanah dalam persen seiring waktu"></canvas>
          <script>
            @php
              $chartLabels = json_encode($readings->map(fn($r) => $r->waktu->format('d/m H:i'))->values());
              $chartValues = json_encode($readings->map(fn($r) => (float) $r->kelembaban_persen)->values());
            @endphp
            window.moistureChartData = { labels: {!! $chartLabels !!}, values: {!! $chartValues !!} };
          </script>
        </div>
        <p style="font-size:11px;font-weight:700;letter-spacing:.08em">AMBANG BAWAH {{ $settings?->ambang_bawah ?? 40 }}% • AMBANG ATAS {{ $settings?->ambang_atas ?? 60 }}%</p>
      @endif
    </section>

    @if ($wateringLogs->isNotEmpty())
      @php $averageDuration = $wateringLogs->whereNotNull('durasi_detik')->avg('durasi_detik'); @endphp
      <div class="rp-stats">
        <div class="rp-stat"><b>{{ $wateringLogs->count() }}</b><span>Total Siram</span></div>
        <div class="rp-stat"><b>{{ $averageDuration === null ? '-' : number_format($averageDuration, 0).'s' }}</b><span>Rata Durasi</span></div>
        <div class="rp-stat"><b>{{ $wateringLogs->where('pemicu', 'auto')->count() }}</b><span>Otomatis</span></div>
        <div class="rp-stat"><b>{{ $wateringLogs->where('pemicu', 'manual')->count() }}</b><span>Manual</span></div>
      </div>
    @endif

    <section class="rp-card">
      <div class="rp-card-head"><span class="rp-card-title" style="text-transform:uppercase">Riwayat Penyiraman</span><span class="rp-live"><i></i>LIVE</span></div>
      @if ($wateringLogs->isEmpty())
        <div class="rp-empty">Tidak ada riwayat penyiraman untuk rentang waktu yang dipilih.</div>
      @else
        <ul class="rp-log">
          @foreach ($wateringLogs as $log)
            <li class="rp-log-row">
              <span class="rp-log-time">{{ $log->mulai->format('d/m') }}<br>{{ $log->mulai->format('H:i:s') }}</span>
              <span class="rp-log-event">Penyiraman {{ ucfirst($log->pemicu) }}
                <small>{{ $log->mulai->format('d/m/Y H:i:s') }} → {{ $log->selesai?->format('d/m/Y H:i:s') ?? 'Berlangsung' }} • {{ $log->durasi_detik === null ? '-' : $log->durasi_detik.' detik' }}</small>
              </span>
              <span class="rp-val {{ $log->pemicu === 'manual' ? 'cyan' : ($log->pemicu === 'sensor_error' ? 'coral' : 'mint') }}">{{ $log->kelembaban_awal ?? '-' }}% → {{ $log->kelembaban_akhir ?? '-' }}%</span>
            </li>
          @endforeach
        </ul>
      @endif
    </section>
  @elseif ($selectedDeviceId && !$device)
    <section class="rp-card"><div class="rp-empty">PERANGKAT TIDAK DITEMUKAN<br>Perangkat yang dipilih tidak tersedia atau bukan milik Anda.</div></section>
  @else
    <section class="rp-card"><div class="rp-empty">PILIH PERANGKAT<br>Pilih perangkat di atas untuk melihat riwayatnya.</div></section>
  @endif

  <div class="rp-foot"><span>© PLANTECH 2026</span><span>SELECT • START</span></div>
</main></div>

<script>
document.addEventListener('DOMContentLoaded', function () {
  var app = document.getElementById('riwayat-app');
  var routeRiwayat = app ? app.dataset.route : '';
  var urlParams = new URLSearchParams(window.location.search);
  var deviceSelect = document.getElementById('device-filter');
  if (!urlParams.has('device_id') && deviceSelect) {
    var firstOption = deviceSelect.querySelector('option[value]:not([value=""])');
    if (firstOption) {
      var params = new URLSearchParams();
      params.set('device_id', firstOption.value);
      window.location.href = routeRiwayat + '?' + params.toString();
      return;
    }
  }
  var canvas = document.getElementById('moistureChart');
  if (!canvas) return;
  var data = window.moistureChartData || { labels: [], values: [] };
  var ambangBawah = parseInt(canvas.dataset.ambangBawah || '40', 10);
  var ambangAtas = parseInt(canvas.dataset.ambangAtas || '60', 10);
  function initChart() {
    if (typeof Chart === 'undefined') { setTimeout(initChart, 50); return; }
    if (!data.labels.length) return;
    new Chart(canvas, {
      type: 'line',
      data: { labels: data.labels, datasets: [
        { label: 'Kelembaban (%)', data: data.values, borderColor: '#7df0b2', backgroundColor: 'rgba(125,240,178,.16)', fill: true, tension: .35, borderWidth: 2.5, pointRadius: 0, pointHoverRadius: 5, spanGaps: true },
        { label: 'Ambang Bawah', data: new Array(data.labels.length).fill(ambangBawah), borderColor: '#ffb340', borderDash: [6,6], borderWidth: 1.5, pointRadius: 0 },
        { label: 'Ambang Atas', data: new Array(data.labels.length).fill(ambangAtas), borderColor: '#5fd8e8', borderDash: [6,6], borderWidth: 1.5, pointRadius: 0 }
      ]},
      options: { responsive: true, maintainAspectRatio: false, interaction: { mode: 'index', intersect: false },
        plugins: { legend: { labels: { color: '#fff4d8', font: { family: 'Space Mono', size: 11 } } },
          tooltip: { backgroundColor: '#141310', titleColor: '#fff4d8', bodyColor: '#fff4d8' } },
        scales: {
          x: { grid: { display: false }, ticks: { maxTicksLimit: 7, maxRotation: 0, color: '#b9c9bd', font: { family: 'Space Mono', size: 11 } } },
          y: { min: 0, max: 100, grid: { color: 'rgba(255,244,216,.12)' }, ticks: { stepSize: 20, color: '#b9c9bd', font: { family: 'Space Mono', size: 11 }, callback: function(v){ return v + '%'; } } }
        } }
    });
  }
  initChart();
});
</script>
@endsection

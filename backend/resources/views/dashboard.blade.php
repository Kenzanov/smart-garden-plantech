@extends('layouts.app')
@section('title', 'Dashboard — Plantech')
@section('content')
<style>
.rp-dev-wrap{background:transparent;min-height:100vh;padding:10.5rem 16px 5rem;font-family:'Space Mono',monospace;color:#141310}
.rp-dev{position:relative;width:min(520px,100%);margin:0 auto;background:linear-gradient(168deg,#f6cd63,#ecb83e 46%,#d99f27 118%);border:3px solid #141310;border-radius:30px;box-shadow:12px 14px 0 rgba(0,0,0,.85),inset 0 2px 0 rgba(255,255,255,.45);padding:26px clamp(16px,4.5vw,30px) 20px}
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
.rp-bezel{background:#1b1c19;border:3px solid #141310;border-radius:20px;padding:12px;box-shadow:5px 5px 0 #141310}
.rp-bezel-bar{display:flex;justify-content:space-between;color:#b9c9bd;font-size:10px;font-weight:700;letter-spacing:.2em;padding:2px 4px 10px}
.rp-bezel-bar i{display:inline-block;width:8px;height:8px;border-radius:50%;background:#ff6b5e;margin-right:6px}
.rp-screen{background:#050807;border-radius:14px;padding:18px;color:#fff4d8;box-shadow:inset 0 0 24px rgba(125,240,178,.12)}
.rp-screen-top{display:flex;justify-content:space-between;gap:10px;font-size:11px;font-weight:700;letter-spacing:.14em;text-transform:uppercase}
.rp-status{color:#7df0b2;font-weight:700;letter-spacing:.06em;margin:14px 0 4px}
.rp-main{display:flex;align-items:center;justify-content:space-between;gap:12px}
.rp-percent{font-family:'Press Start 2P',monospace;font-size:clamp(38px,10vw,58px);color:#7df0b2;line-height:1.2}
.rp-percent small{font-size:.45em}
.rp-lembab{font-size:10px;font-weight:700;letter-spacing:.3em;color:#b9c9bd}
.rp-face{font-family:'Press Start 2P',monospace;font-size:clamp(30px,8vw,46px);color:#fff;text-shadow:0 0 16px rgba(125,240,178,.5);white-space:nowrap}
.rp-meta{display:flex;justify-content:space-between;gap:8px;font-size:11px;font-weight:700;letter-spacing:.1em;color:#b9c9bd;margin-top:12px}
.rp-auto{background:#123528;color:#7df0b2;border-radius:6px;padding:2px 8px}
.rp-led{display:grid;grid-template-columns:repeat(20,1fr);gap:3px;margin-top:12px}
.rp-led i{height:14px;border-radius:3px;background:#1d2a24}
.rp-led i.on-dry{background:#ffb340}.rp-led i.on-ok{background:#7df0b2}.rp-led i.on-wet{background:#5fd8e8}
.rp-sub{color:#b9c9bd;font-size:11px;margin-top:10px;line-height:1.7}
.rp-controls{display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-top:20px}
.rp-control{background:#141310;color:#fff4d8;border:2px solid #141310;border-radius:16px;box-shadow:5px 5px 0 #141310;padding:17px 16px 16px}
.rp-control h3{margin:6px 0;font-family:'Press Start 2P',monospace;font-size:11px;line-height:1.6}
.rp-state{display:flex;align-items:center;gap:8px;font-size:11px;font-weight:700;letter-spacing:.1em;color:#b9c9bd;text-transform:uppercase;min-height:18px}
.rp-state i{width:9px;height:9px;border-radius:50%;background:#5a5a50}
.rp-state.on{color:#7df0b2}.rp-state.on i{background:#7df0b2;box-shadow:0 0 9px #7df0b2}
.rp-timer{font-size:10px;letter-spacing:.12em;color:#8d9a8f;margin-top:5px;text-transform:uppercase;line-height:1.6}
.rp-ctl{width:100%;margin-top:13px;min-height:50px;border:2px solid #141310;border-radius:12px;box-shadow:4px 4px 0 rgba(255,244,216,.9);font-family:'Press Start 2P',monospace;font-size:10px;line-height:1.55;color:#141310;cursor:pointer}
.rp-ctl.coral{background:#ff6b5e}.rp-ctl.cyan{background:#5fd8e8}
.rp-ctl:disabled{opacity:.45;cursor:not-allowed}
.rp-card{background:#fff4d8;border:2px solid #141310;border-radius:16px;box-shadow:5px 5px 0 #141310;padding:18px;margin-top:20px}
.rp-alert{background:#fff4d8;border:2px solid #141310;border-radius:14px;box-shadow:4px 4px 0 #141310;padding:14px;margin-top:16px;font-weight:700;font-size:12px;line-height:1.7}
.rp-select{width:100%;min-height:50px;background:#fff;border:2px solid #141310;border-radius:11px;box-shadow:3px 3px 0 #141310;padding:10px 12px;font-family:'Space Mono',monospace;font-weight:700;position:static!important;display:block!important}
.rp-msg{text-align:center;font-size:12px;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:#146c3c}
.rp-foot{display:flex;justify-content:space-between;gap:12px;margin-top:24px;padding-top:16px;border-top:2px dashed rgba(20,19,16,.3);font-size:11px;font-weight:700;letter-spacing:.2em;color:rgba(20,19,16,.68);background:transparent!important;box-shadow:none!important}
@media(max-width:640px){.rp-dev-wrap{padding-top:9rem}.rp-controls{grid-template-columns:1fr}.rp-logo{width:48px;height:48px}}
</style>
<div class="rp-dev-wrap"><main class="rp-dev">
  <div class="rp-vents left" aria-hidden="true"><i></i><i></i><i></i></div>
  <div class="rp-vents right" aria-hidden="true"><i></i><i></i><i></i></div>
  <div class="rp-micro">SMART GARDEN CONSOLE</div>
  <div class="rp-head">
    <div class="rp-logo" aria-hidden="true">P</div>
    <div><h1>PLANTECH PET</h1><p>v1.0 • OLED EDITION</p></div>
    <span class="rp-badge"><i></i>ONLINE</span>
  </div>
  <nav class="rp-tabs" aria-label="Menu dashboard">
    <a class="rp-tab active" href="{{ route('dashboard') }}" aria-current="page">MONITOR</a>
    <a class="rp-tab" href="{{ route('riwayat', ['device_id' => $devices->first()?->id_device]) }}">RIWAYAT</a>
    <a class="rp-tab" href="{{ route('pengaturan', ['device_id' => $devices->first()?->id_device]) }}">SETELAN</a>
  </nav>

  @if (session('success'))<p class="rp-msg" role="alert">{{ session('success') }}</p>@endif

  @if ($devices->count() > 1)
    <section class="rp-card" style="margin-top:0;margin-bottom:20px">
      <label for="device-selector" style="font-weight:700;font-size:12px;letter-spacing:.08em">PILIH PERANGKAT</label>
      <select id="device-selector" class="rp-select" wire:model.live="selectedDeviceId">
        <option value="">-- Pilih Perangkat --</option>
        @foreach ($devices as $deviceOption)
          <option value="{{ $deviceOption->id_device }}">{{ $deviceOption->nama_perangkat }}</option>
        @endforeach
      </select>
    </section>
  @endif

  @if ($devices->isEmpty())
    <section class="rp-card" style="text-align:center">
      <p style="font-family:'Press Start 2P',monospace;font-size:12px;line-height:1.8">BELUM ADA PERANGKAT</p>
      <p>Belum ada perangkat yang terhubung ke akunmu. Hubungi admin untuk menambahkan perangkat.</p>
      <a class="rp-ctl cyan" style="display:flex;align-items:center;justify-content:center;text-decoration:none" href="{{ route('admin.kelola') }}">KELOLA PERANGKAT</a>
    </section>
  @else
    @foreach ($devices as $device)
    <div x-data="deviceDashboard({{ $device->id_device }})" x-init="init()" @confirm.window="sendCommand($event.detail.aksi)" :key="device.id_device">
      <x-confirm-dialog id="confirm-siram-{{ $device->id_device }}" title="Siram Sekarang" message="Pompa akan menyiram tanaman segera. Pastikan tanaman butuh air sebelum menyiram." confirm-label="Ya, Siram Sekarang" cancel-label="Batal" confirm-variant="primary"></x-confirm-dialog>

      <div x-show="loading" class="rp-card" style="text-align:center;font-family:'Press Start 2P',monospace;font-size:11px">MEMUAT DATA...</div>

      <div x-show="!loading">
        <section class="rp-bezel">
          <div class="rp-bezel-bar"><span><i></i>PWR</span><span x-text="formatDateTime(device.waktu_baca)"></span></div>
          <div class="rp-screen">
            <div class="rp-screen-top"><span>{{ $device->nama_perangkat }}</span><span x-text="device.is_online ? 'Online' : 'Offline'"></span></div>
            <p class="rp-status" x-text="!device.is_online ? '> PERANGKAT OFFLINE' : (device.status_pompa ? '> SEDANG MENYIRAM...' : (device.kelembaban === null ? '> MENUNGGU DATA SENSOR' : (device.kelembaban < (device.settings?.ambang_bawah ?? 40) ? '> TANAH KERING, BUTUH AIR!' : (device.kelembaban > (device.settings?.ambang_atas ?? 60) ? '> TANAH TERLALU BASAH' : '> TANAMAN SEHAT!'))))"></p>
            <div class="rp-main">
              <div><div class="rp-percent"><span x-text="device.kelembaban === null ? '--' : Math.round(device.kelembaban)"></span><small>%</small></div><div class="rp-lembab">LEMBAB</div></div>
              <div class="rp-face" aria-hidden="true" x-text="!device.is_online ? '-_-' : (device.status_pompa ? '^▽^' : (device.kelembaban === null ? '•_•' : (device.kelembaban < (device.settings?.ambang_bawah ?? 40) ? 'T_T' : (device.kelembaban > (device.settings?.ambang_atas ?? 60) ? '@_@' : '>_<'))))"></div>
            </div>
            <div class="rp-meta">
              <span x-text="'MIN ' + (device.settings?.ambang_bawah ?? 40) + '%'"></span>
              <span class="rp-auto" x-text="device.is_online ? 'AUTO ON' : 'AUTO -'"></span>
              <span x-text="'MAX ' + (device.settings?.ambang_atas ?? 60) + '%'"></span>
            </div>
            <div class="rp-led" aria-hidden="true">
              <template x-for="i in 20" :key="i"><i :class="device.kelembaban !== null && i <= Math.round(device.kelembaban / 5) ? (device.kelembaban < (device.settings?.ambang_bawah ?? 40) ? 'on-dry' : (device.kelembaban > (device.settings?.ambang_atas ?? 60) ? 'on-wet' : 'on-ok')) : ''"></i></template>
            </div>
            <p class="rp-sub">{{ $device->lokasi ?? 'Lokasi tidak disetel' }} • Kelembaban Tanah <span x-text="formatMoisture(device.kelembaban)"></span><br>Diperbarui: <span x-text="formatDateTime(device.waktu_baca)"></span> • Terakhir terlihat: <span x-text="formatDateTime(device.last_seen)"></span></p>
            <p class="rp-sub" x-show="device.kelembaban === null">Nyalakan perangkat atau simulator untuk mulai menerima data.</p>
            <p class="rp-sub" style="color:#ff8a7a" x-show="device.sensor_error" role="alert">Peringatan: Sensor Error (nilai di luar jangkauan 0-100%)</p>
          </div>
        </section>

        <div class="rp-controls">
          <section class="rp-control">
            <h3>POMPA AIR</h3>
            <div class="rp-state" :class="device.status_pompa ? 'on' : ''"><i></i><span x-text="device.status_pompa ? 'Menyala' : 'Mati • Siaga'"></span></div>
            <div class="rp-timer">Status Pompa • Batas aman 30 detik</div>
            <button class="rp-ctl coral" @click="$dispatch('buka-konfirmasi', { id: 'confirm-siram-' + {{ $device->id_device }}, aksi: 'pump_on' })" :disabled="sendingCommand || pendingCommand || !device.is_online" aria-label="Siram sekarang"><span x-show="!sendingCommand">Siram Sekarang</span><span x-show="sendingCommand">Mengirim...</span></button>
          </section>
          <section class="rp-control">
            <h3>SERVO KATUP</h3>
            <div class="rp-state" :class="device.status_servo ? 'on' : ''"><i></i><span x-text="device.status_servo ? 'Terbuka' : 'Tertutup • 0°'"></span></div>
            <div class="rp-timer">Status Servo • Sprinkler putar 360°</div>
            <button class="rp-ctl cyan" @click="$dispatch('buka-konfirmasi', { id: 'confirm-siram-' + {{ $device->id_device }}, aksi: 'pump_off' })" :disabled="sendingCommand || pendingCommand || !device.is_online" aria-label="Matikan pompa"><span x-show="!sendingCommand">Matikan Pompa</span><span x-show="sendingCommand">Mengirim...</span></button>
          </section>
        </div>

        <template x-if="pendingCommand">
          <div class="rp-alert" role="status" aria-live="polite">
            <span x-text="pendingCommand.aksi === 'pump_on' ? 'Menyiram...' : 'Mematikan pompa...'"></span><br>
            <span x-text="pendingCommand.aksi === 'pump_on' ? 'Perintah siram dikirim, menunggu perangkat' : 'Perintah matikan dikirim, menunggu perangkat'"></span>
          </div>
        </template>
        <div class="rp-alert" x-show="!device.is_online && !pendingCommand" role="status">
          Perangkat offline. Aksi tidak tersedia.<br>Data terakhir: <span x-text="formatDateTime(device.last_seen)"></span>
        </div>
        <template x-if="pendingCommand && pendingCommand.status === 'executed'"><div class="rp-alert" role="status">Perintah berhasil dieksekusi.</div></template>
        <template x-if="pendingCommand && pendingCommand.status === 'rejected'"><div class="rp-alert" role="alert">Perintah ditolak perangkat.</div></template>
        <template x-if="pendingCommand && pendingCommand.status === 'expired'"><div class="rp-alert" role="alert">Perintah kedaluwarsa (perangkat offline &gt; 60 detik).</div></template>

        <div class="rp-controls">
          <a class="rp-ctl cyan" style="display:flex;align-items:center;justify-content:center;text-decoration:none" href="{{ route('riwayat') }}?device_id={{ $device->id_device }}">Lihat Riwayat</a>
          <a class="rp-ctl coral" style="display:flex;align-items:center;justify-content:center;text-decoration:none" href="{{ route('pengaturan') }}?device_id={{ $device->id_device }}">Pengaturan</a>
        </div>
      </div>
    </div>
    @endforeach
  @endif

  <div class="rp-foot"><span>© PLANTECH 2026</span><span>SELECT • START</span></div>
</main></div>

<script>
function deviceDashboard(deviceId) {
    return {
        device: {
            id_device: deviceId,
            is_online: false,
            last_seen: '-',
            status_pompa: false,
            status_servo: false,
            kelembaban: null,
            waktu_baca: '-',
            sensor_error: false,
            settings: {
                ambang_bawah: 40,
                ambang_atas: 60,
            },
        },
        pendingCommand: null,
        sendingCommand: false,
        pollInterval: null,
        loading: false,

        async init() {
            await this.fetchData();
            this.loading = false;
            this.startPolling();
        },

        // Safe date formatting: returns "Belum ada data" for empty/invalid, else "dd/mm/yyyy HH:MM:SS"
        formatDateTime(dateStr) {
            if (!dateStr || dateStr === '-' || dateStr === 'Invalid Date') {
                return 'Belum ada data';
            }
            // Server sends "dd/mm/yyyy HH:MM:SS" - parse manually to avoid JS date issues
            const parts = dateStr.match(/^(\d{2})\/(\d{2})\/(\d{4})\s+(\d{2}):(\d{2}):(\d{2})$/);
            if (!parts) {
                // Fallback: try native parse
                const d = new Date(dateStr);
                if (isNaN(d.getTime())) return 'Belum ada data';
                return d.toLocaleString('id-ID', { day: '2-digit', month: '2-digit', year: 'numeric', hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: false }).replace(',', '');
            }
            const [, day, month, year, hour, minute, second] = parts;
            return `${day}/${month}/${year} ${hour}:${minute}:${second}`;
        },

        // Format moisture: 35.00 -> 35, 35.5 -> 35.5
        formatMoisture(val) {
            if (val === null || val === undefined) return '--%';
            const num = Number(val);
            if (isNaN(num)) return '--%';
            // Show 1 decimal only if actually has decimal part
            const formatted = num % 1 === 0 ? num.toFixed(0) : num.toFixed(1);
            return `${formatted}%`;
        },

        async fetchData() {
            try {
                const response = await fetch(`/api/device/${this.device.id_device}/data`, {
                    credentials: 'same-origin',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                });
                if (response.ok) {
                    const data = await response.json();
                    requestAnimationFrame(() => {
                        this.device = { ...this.device, ...data.device };
                        if (!this.device.settings) {
                            this.device.settings = { ambang_bawah: 40, ambang_atas: 60 };
                        }
                        this.pendingCommand = data.pending_command;
                    });
                } else {
                    const msg = `Gagal mengambil data perangkat (${response.status}).`;
                    this.$dispatch('show-toast', { type: 'error', message: msg });
                    if (window.isDev) {
                        console.warn('[Plantech] GET /api/device/' + this.device.id_device + '/data -> ' + response.status);
                    }
                }
            } catch (error) {
                this.$dispatch('show-toast', { type: 'error', message: 'Gagal mengambil data perangkat.' });
                if (window.isDev) {
                    console.warn('[Plantech] GET /api/device/' + this.device.id_device + '/data -> ' + error.message);
                }
            }
        },

        startPolling() {
            this.pollInterval = setInterval(() => {
                requestAnimationFrame(() => {
                    this.fetchData();
                });
            }, 8000); // 8 detik
        },

        async sendCommand(aksi) {
            this.sendingCommand = true;
            try {
                const response = await fetch(`/api/device/${this.device.id_device}/command`, {
                    credentials: 'same-origin',
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
                    },
                    body: JSON.stringify({ aksi }),
                });
                const data = await response.json();
                if (data.success) {
                    this.pendingCommand = data.command;
                    this.$dispatch('show-toast', { type: 'success', message: 'Perintah berhasil dikirim ke perangkat.' });
                    setTimeout(() => this.fetchData(), 1000);
                } else {
                    this.$dispatch('show-toast', { type: 'error', message: data.message || 'Gagal mengirim perintah' });
                    if (window.isDev) {
                        console.warn('[Plantech] POST /api/device/' + this.device.id_device + '/command -> ' + response.status);
                    }
                }
            } catch (error) {
                this.$dispatch('show-toast', { type: 'error', message: 'Terjadi kesalahan saat mengirim perintah' });
                if (window.isDev) {
                    console.warn('[Plantech] POST /api/device/' + this.device.id_device + '/command -> ' + error.message);
                }
            } finally {
                this.sendingCommand = false;
            }
        },

        // Cleanup on destroy
        __destroy() {
            if (this.pollInterval) {
                clearInterval(this.pollInterval);
            }
        }
    }
}
</script>
@endsection
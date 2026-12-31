@extends('layouts.app')

@section('title', 'Plantech — Smart Garden')
@section('metaDescription', 'Sistem penyiraman tanaman otomatis berbasis kelembaban tanah dengan ESP32, sensor kapasitif, dan dashboard web. Tanaman sehat, tanpa lupa menyiram.')
@section('ogTitle', 'Plantech — Smart Garden')
@section('ogDescription', 'Penyiraman otomatis, tanaman sehat, air hemat. Sistem berbasis ESP32 dengan dashboard web real-time.')
@section('ogImage', asset('images/og-plantech.png'))

@section('content')
<style id="rp-scale">
.wrap{width:min(1080px,100% - 40px)!important}
.hero{padding:128px 0 18px!important}
.hero-grid{gap:34px!important}
.hero-title{font-size:clamp(32px,4vw,50px)!important;line-height:1.25!important}
.hero-sub{font-size:14px!important;line-height:1.75!important}
.section{padding:48px 0 4px!important}
.console{max-width:500px;margin-left:auto}
h2{font-size:clamp(19px,2.6vw,27px)!important}
.flow-panel{max-width:920px!important;margin:0 auto!important}
.flow-screen{min-height:340px!important;display:flex!important;align-items:center!important;justify-content:center!important}
.scene{width:100%!important}
.scene-in{display:flex!important;flex-direction:column!important;align-items:center!important;text-align:center!important;padding:34px 24px!important}
.scene-in svg{width:230px!important;height:auto!important;margin-bottom:22px!important}
.big-px{font-family:'Press Start 2P',monospace!important;font-size:clamp(14px,2.4vw,20px)!important;color:#7df0b2!important;text-align:center!important;line-height:1.6!important}
.scene .sub{text-align:center!important;max-width:580px!important;margin:14px auto 0!important;line-height:1.8!important;font-size:13px!important}
.step-cards{max-width:920px!important;margin-left:auto!important;margin-right:auto!important}
.stats{max-width:920px!important;margin-left:auto!important;margin-right:auto!important}
.flow-panel{width:min(920px,100%)!important}
.flow-screen{height:auto!important;min-height:400px!important}
.scene-in{padding:28px 24px!important}
.scene-in svg{width:200px!important}
.step-cards{width:min(920px,100%)!important;display:grid!important;grid-template-columns:repeat(4,1fr)!important;gap:16px!important}
@media(max-width:820px){.step-cards{grid-template-columns:1fr 1fr!important}}
.flow-panel{width:100%!important;max-width:none!important}
.step-cards{width:100%!important;max-width:none!important}
.stats{width:100%!important;max-width:none!important}
.flow-screen{min-height:360px!important}
.scene svg{width:160px!important;height:112px!important;margin-bottom:14px!important}
.scene .big-px{font-size:18px!important}
.scene .sub{font-size:13px!important}
#cara-kerja .wrap{margin-left:auto!important;margin-right:auto!important}
#cara-kerja .flow-panel,#cara-kerja .step-cards,#cara-kerja .stats{margin-left:auto!important;margin-right:auto!important}
#cara-kerja .wrap{display:block!important;width:min(1080px,94vw)!important;margin-left:auto!important;margin-right:auto!important}
#cara-kerja .flow-panel,#cara-kerja .step-cards,#cara-kerja .stats{width:100%!important;max-width:none!important;margin-left:auto!important;margin-right:auto!important}
</style>

    {{-- Hero --}}
    <main id="atas">
    <section class="hero">
    <div class="wrap hero-grid">
      <div>
        <span class="badge"><i></i>Retro Pixel Edition</span>
        <h1 class="hero-title">Tanaman <span class="hl">sehat</span>,<br>tanpa lupa<br><span class="hl2">menyiram.</span></h1>
        <p class="hero-sub">Plantech membaca kelembaban tanah setiap 5 detik dan menyiram otomatis hanya saat tanaman benar-benar butuh air. Kamu tinggal pantau dari dashboard — di rumah, di kantor, atau saat bepergian.</p>
        <div class="hero-cta">
          @guest
            <a class="btn btn-primary btn-lg" style="background:#ecb83e" href="{{ route('login') }}">▶ Ke Dashboard</a>
          @else
            <a class="btn btn-primary btn-lg" style="background:#ecb83e" href="{{ Auth::user()->isAdmin() ? route('admin.kelola') : route('dashboard') }}">▶ Ke Dashboard</a>
          @endguest
          <a class="btn mint" href="#cara-kerja">Lihat Cara Kerja</a>
        </div>
        <div class="hero-points" style="margin-top:26px">
          <span>Sensor <b>5 dtk</b></span>
          <span>Ambang <b>40% / 60%</b></span>
          <span>Servo <b>360°</b></span>
          <span>Hemat air <b>hingga 50%</b></span>
        </div>
        <a class="scroll-hint" href="#fitur"><span class="arr">↓</span> Scroll to Explore</a>
      </div>

      <div class="console hero-console" aria-label="Konsol Plantech dengan animasi kebun pixel minimalis">
        <div class="vents left" aria-hidden="true"><i></i><i></i><i></i><i></i></div>
        <div class="vents right" aria-hidden="true"><i></i><i></i><i></i><i></i></div>
        <p class="microtext">Plantech Smart Garden</p>
        <div class="bezel">
          <div class="bezel-bar">
            <span class="pwr"><i></i>PWR</span>
            <span>Kebun Pixel · Live</span>
            <span class="clock" id="clock">--:--:--</span>
          </div>
          <div class="garden" id="heroScreen" role="button" tabindex="0" aria-label="Animasi kebun pixel minimalis Plantech.">
            <canvas id="gardenCanvas" width="960" height="600" aria-hidden="true"></canvas>
            <span class="garden-chip left"><i></i>Live</span>
          </div>
          <div class="readout">
            <div class="moist-row">
              <div>
                <div class="moist-label">Kelembaban Tanah</div>
                <div class="moist-num"><span id="moistNum">38</span><small>%</small></div>
              </div>
              <div class="status-pill" id="statusPill">Menyiram…<br><small>menuju 60%</small></div>
            </div>
            <div class="led-bar" id="ledBar" aria-hidden="true"></div>
            <div class="led-scale"><span>0%</span><span class="th">▼ 40% POMPA ON</span><span class="th">60% OFF ▼</span><span>100%</span></div>
          </div>
        </div>
        <div class="console-controls">
          <button class="chip-btn" type="button" data-preset="dry">KERING<br>25%</button>
          <button class="chip-btn" type="button" data-preset="ideal">IDEAL<br>55%</button>
          <button class="chip-btn" type="button" data-preset="wet">BASAH<br>85%</button>
        </div>
        <div class="console-foot">
          <span class="pump-dot" id="pumpDot"><i></i><span id="pumpText">Pompa menyala</span></span>
          <span>Ketuk kebun = sapa tanaman</span>
        </div>
      </div>
    </div>
  </section>
  </main>
  <!-- mini game -->
  <section class="section" id="game">
    <div class="wrap">
      <div class="sec-head">
        <span class="sec-tag">[ MINI GAME ]</span>
        <h2>Jaga 40–60: Siram Tepat Sasaran</h2>
        <p>Tanah terus mengering sendiri. Tahan tombol pompa untuk menyiram, lepas untuk berhenti — dan jaga kelembaban tetap di zona ideal 40–60% selama mungkin. Terlalu kering tanaman haus, terlalu basah akar kebanjiran.</p>
      </div>

      <div class="console game-console" aria-label="Konsol mini game Plantech Jaga 40 sampai 60">
        <div class="vents left" aria-hidden="true"><i></i><i></i><i></i><i></i></div>
        <div class="vents right" aria-hidden="true"><i></i><i></i><i></i><i></i></div>
        <p class="microtext">Plantech Arcade · Game-01</p>
        <div class="bezel">
          <div class="bezel-bar">
            <span class="pwr"><i></i>PWR</span>
            <span>OLED · JAGA 40–60</span>
            <span class="clock" id="gameStageLabel">TAHAP: TUNAS</span>
          </div>
          <div class="screen game-screen" id="gameScreen">
            <div class="screen-top"><span class="live">● GAME</span><span>KELEMBABAN TANAH</span><span>ESP32</span></div>
            <div class="game-banner" id="gameBanner" aria-live="polite">JAGA DI ZONA HIJAU 40–60%</div>

            <div class="game-hud" aria-label="Papan skor permainan">
              <div class="hud-box"><div class="hl-label">Skor</div><div class="hl-val mint" id="hudScore">0</div></div>
              <div class="hud-box"><div class="hl-label">Waktu</div><div class="hl-val" id="hudTime">0:00</div></div>
              <div class="hud-box"><div class="hl-label">Terbaik</div><div class="hl-val amber" id="hudBest">0</div></div>
              <div class="hud-box"><div class="hl-label">Kesehatan</div><div class="hl-val coral hearts" id="hudHearts" aria-label="Kesehatan tanaman penuh">♥♥♥</div></div>
            </div>

            <div class="game-stage">
              <canvas id="gameCanvas" width="480" height="280" role="img" aria-label="Tanaman pixel di dalam pot. Tanaman tumbuh dari tunas menjadi berbunga selama kelembaban dijaga di zona ideal, dan wajahnya berubah saat haus atau kebanjiran."></canvas>
              <div class="game-overlay" id="gameOverlay">
                <div>
                  <h3 id="ovTitle">JAGA 40–60</h3>
                  <p id="ovText">Tahan tombol pompa (atau tombol spasi) untuk menyiram. Lepas sebelum lewat 60% — jaga tanah di zona hijau dan buat tanamanmu berbunga!</p>
                  <div class="ov-stats" id="ovStats" hidden></div>
                  <button class="btn mint" type="button" id="ovBtn">▶ MULAI MAIN</button>
                </div>
              </div>
            </div>

            <div class="moist-row game-moist">
              <div>
                <div class="moist-label">Kelembaban</div>
                <div class="moist-num"><span id="gameMoistNum">50</span><small>%</small></div>
              </div>
              <div>
                <div class="zone-pill" id="gameZone">IDEAL (^‿^)</div>
                <div class="combo-line" id="gameCombo">Combo <b>×1</b></div>
              </div>
            </div>

            <div class="meter" aria-hidden="true">
              <div class="zone-frame"></div>
              <div class="marker" id="meterMarker"></div>
            </div>
            <div class="meter-labels" aria-hidden="true">
              <span>Kering &lt;40%</span><span class="ideal-l">▼ Ideal 40–60% ▼</span><span>Basah &gt;60%</span>
            </div>

            <div class="health-row">
              <span class="h-label">Kesehatan</span>
              <div class="health-bar" aria-hidden="true"><div class="health-fill" id="healthFill"></div></div>
              <span class="h-label" id="healthPct">100%</span>
            </div>
          </div>
        </div>

        <div class="game-controls">
          <button class="pump-btn" type="button" id="pumpBtn" aria-pressed="false" aria-label="Tahan untuk menyiram tanaman">
            TAHAN UNTUK MENYIRAM
            <small>Mouse · Sentuh · Spasi — lepas untuk berhenti</small>
          </button>
          <div class="game-side-btns">
            <button class="chip-btn" type="button" id="gamePauseBtn" aria-pressed="false" disabled>❚❚ JEDA</button>
            <button class="chip-btn" type="button" id="gameMuteBtn" aria-pressed="false">SUARA: ON</button>
          </div>
        </div>
        <div class="console-foot">
          <span class="pump-dot" id="gamePumpDot"><i></i><span id="gamePumpText">Pompa mati</span></span>
          <span>Zona hijau = skor + tanaman tumbuh</span>
        </div>
      </div>

      <div class="game-bridge">
        <p>Susah menjaga 40–60% manual?<br><span class="hl2">Plantech melakukannya otomatis.</span></p>
        <button class="btn primary" type="button" data-dashboard>▶ Ke Dashboard</button>
      </div>
    </div>
  </section>

  <!-- mengapa plantech -->
  <section class="section" id="fitur">
    <div class="wrap">
      <div class="sec-head">
        <span class="sec-tag">[ FITUR ]</span>
        <h2>Mengapa Plantech?</h2>
        <p>Bukan sekadar timer penyiraman. Plantech mengambil keputusan dari kondisi tanah yang sebenarnya, lalu melaporkannya ke dashboard secara real-time.</p>
      </div>
      <div class="grid c4">
        <article class="card">
          <span class="num">01</span>
          <div class="icon-tile" style="--tile:#c9f5da">
            <svg viewBox="0 0 16 16" aria-hidden="true"><polygon fill="#2fbf71" points="7,1 9,1 9,3 11,5 11,7 13,9 13,13 11,15 5,15 3,13 3,9 5,7 5,5 7,3"/><rect x="5" y="9" width="2" height="4" fill="#fff4d8"/></svg>
          </div>
          <h3>Penyiraman Sesuai Kebutuhan</h3>
          <p>Sensor kapasitif membaca kelembaban tanah tiap 5 detik. Pompa hanya menyala saat tanah benar-benar kering — bukan karena jadwal.</p>
        </article>
        <article class="card">
          <span class="num">02</span>
          <div class="icon-tile" style="--tile:#ffe9b8">
            <svg viewBox="0 0 16 16" aria-hidden="true"><rect x="3" y="1" width="10" height="2" fill="#141310"/><polygon fill="#ffb340" points="4,3 12,3 9,7 9,9 12,13 4,13 7,9 7,7"/><rect x="3" y="13" width="10" height="2" fill="#141310"/></svg>
          </div>
          <h3>Hemat Air &amp; Waktu</h3>
          <p>Ambang bawah dan atas (default 40% dan 60%) menjaga tanah tetap ideal tanpa boros. Hemat air hingga 50% dibanding menyiram manual.</p>
        </article>
        <article class="card">
          <span class="num">03</span>
          <div class="icon-tile" style="--tile:#c4eef5">
            <svg viewBox="0 0 16 16" aria-hidden="true"><rect x="4" y="1" width="8" height="14" fill="#141310"/><rect x="5" y="3" width="6" height="9" fill="#5fd8e8"/><rect x="6" y="9" width="1" height="2" fill="#141310"/><rect x="8" y="7" width="1" height="4" fill="#141310"/><rect x="10" y="5" width="1" height="6" fill="#141310"/><rect x="7" y="13" width="2" height="1" fill="#fff4d8"/></svg>
          </div>
          <h3>Pantau dari HP Kapan Saja</h3>
          <p>Dashboard real-time menampilkan grafik kelembaban, status pompa dan servo, riwayat penyiraman, plus kontrol siram manual.</p>
        </article>
        <article class="card">
          <span class="num">04</span>
          <div class="icon-tile" style="--tile:#ffd9e2">
            <svg viewBox="0 0 16 16" aria-hidden="true"><rect x="7" y="6" width="2" height="4" fill="#141310"/><rect x="5" y="10" width="6" height="3" fill="#2fbf71"/><rect x="7" y="13" width="2" height="2" fill="#141310"/><rect x="2" y="3" width="2" height="2" fill="#5fd8e8"/><rect x="12" y="3" width="2" height="2" fill="#5fd8e8"/><rect x="4" y="1" width="2" height="2" fill="#5fd8e8"/><rect x="10" y="1" width="2" height="2" fill="#5fd8e8"/><rect x="1" y="7" width="2" height="2" fill="#5fd8e8"/><rect x="13" y="7" width="2" height="2" fill="#5fd8e8"/></svg>
          </div>
          <h3>Sebaran Air Merata</h3>
          <p>Kepala penyiram digerakkan servo 360° yang berputar selama pompa menyala, jadi air tersebar merata ke seluruh permukaan pot.</p>
        </article>
      </div>
    </div>
  </section>

  <!-- masalah -->
  <section class="section">
    <div class="wrap">
      <div class="sec-head">
        <span class="sec-tag">[ MASALAH ]</span>
        <h2>Masalah yang Kami Selesaikan</h2>
        <p>Tiga penyebab paling umum tanaman di rumah layu atau mati — dan semuanya soal air yang tidak terpantau.</p>
      </div>
      <div class="grid c3">
        <article class="card dark">
          <span class="num">!</span>
          <div class="icon-tile" style="--tile:#ffd9a8">
            <svg viewBox="0 0 16 16" aria-hidden="true"><rect x="5" y="2" width="6" height="2" fill="#141310"/><rect x="2" y="5" width="12" height="9" fill="#ffb340"/><rect x="2" y="8" width="12" height="2" fill="#141310"/><rect x="7" y="7" width="2" height="4" fill="#fff4d8"/></svg>
          </div>
          <h3>Penyiraman Terlewat Saat Bepergian</h3>
          <p>Pulang dari liburan, tanaman sudah layu. Plantech tetap menyiram sendiri selama kamu pergi — logikanya berjalan langsung di perangkat.</p>
        </article>
        <article class="card dark">
          <span class="num">!</span>
          <div class="icon-tile" style="--tile:#ffc9c2">
            <svg viewBox="0 0 16 16" aria-hidden="true"><rect x="7" y="1" width="2" height="5" fill="#2fbf71"/><rect x="4" y="2" width="3" height="2" fill="#2fbf71"/><rect x="9" y="2" width="3" height="2" fill="#2fbf71"/><rect x="2" y="7" width="12" height="2" fill="#8a5a33"/><rect x="7" y="9" width="2" height="3" fill="#c98d54"/><rect x="4" y="11" width="2" height="2" fill="#c98d54"/><rect x="10" y="11" width="2" height="2" fill="#c98d54"/><rect x="3" y="14" width="2" height="2" fill="#5fd8e8"/><rect x="11" y="14" width="2" height="2" fill="#5fd8e8"/></svg>
          </div>
          <h3>Air Berlebihan Membuat Akar Busuk</h3>
          <p>Menyiram “biar aman” justru membunuh akar. Plantech berhenti tepat di ambang atas 60%, jadi tanah tidak pernah kebanjiran.</p>
        </article>
        <article class="card dark">
          <span class="num">!</span>
          <div class="icon-tile" style="--tile:#c4eef5">
            <svg viewBox="0 0 16 16" aria-hidden="true"><rect x="7" y="11" width="2" height="2" fill="#141310"/><rect x="4" y="8" width="2" height="2" fill="#141310"/><rect x="10" y="8" width="2" height="2" fill="#141310"/><rect x="2" y="5" width="2" height="2" fill="#141310"/><rect x="12" y="5" width="2" height="2" fill="#141310"/><rect x="5" y="3" width="6" height="2" fill="#141310"/><polygon fill="#ff6b5e" points="13,1 15,1 3,15 1,15"/></svg>
          </div>
          <h3>Tidak Bisa Memantau dari Jauh</h3>
          <p>Tanpa data, kamu menebak-nebak kondisi tanaman. Telemetri tiap 10 detik membuat status tanah dan pompa selalu terlihat di dashboard.</p>
        </article>
      </div>
    </div>
  </section>

  <!-- komponen -->
  <section class="section">
    <div class="wrap">
      <div class="sec-head">
        <span class="sec-tag">[ HARDWARE ]</span>
        <h2>Komponen Perangkat</h2>
        <p>Empat komponen inti yang bekerja sama di dalam satu pot pintar — sederhana, murah, dan mudah dirakit ulang.</p>
      </div>
      <div class="grid c4">
        <article class="card">
          <div class="icon-tile" style="--tile:#c9f5da">
            <svg viewBox="0 0 16 16" aria-hidden="true"><rect x="4" y="3" width="8" height="10" fill="#141310"/><rect x="6" y="5" width="4" height="4" fill="#7df0b2"/><rect x="6" y="11" width="4" height="1" fill="#ecb83e"/><rect x="2" y="4" width="2" height="1" fill="#141310"/><rect x="2" y="7" width="2" height="1" fill="#141310"/><rect x="2" y="10" width="2" height="1" fill="#141310"/><rect x="12" y="4" width="2" height="1" fill="#141310"/><rect x="12" y="7" width="2" height="1" fill="#141310"/><rect x="12" y="10" width="2" height="1" fill="#141310"/><rect x="7" y="1" width="2" height="2" fill="#5fd8e8"/></svg>
          </div>
          <h3>ESP32</h3>
          <p>Membaca sensor, menjalankan logika penyiraman, dan mengirim data ke dashboard lewat Wi-Fi.</p>
        </article>
        <article class="card">
          <div class="icon-tile" style="--tile:#ffe9b8">
            <svg viewBox="0 0 16 16" aria-hidden="true"><rect x="6" y="1" width="4" height="3" fill="#141310"/><rect x="7" y="4" width="2" height="6" fill="#2fbf71"/><rect x="1" y="10" width="14" height="5" fill="#8a5a33"/><rect x="3" y="12" width="2" height="1" fill="#5d3c20"/><rect x="11" y="13" width="2" height="1" fill="#5d3c20"/><rect x="7" y="10" width="2" height="4" fill="#2fbf71"/></svg>
          </div>
          <h3>Sensor Kelembaban Kapasitif</h3>
          <p>Mengukur kelembaban tanah setiap 5 detik tanpa kontak logam langsung, jadi lebih awet dan tidak berkarat.</p>
        </article>
        <article class="card">
          <div class="icon-tile" style="--tile:#c4eef5">
            <svg viewBox="0 0 16 16" aria-hidden="true"><rect x="1" y="7" width="4" height="3" fill="#141310"/><rect x="5" y="5" width="7" height="7" fill="#5fd8e8"/><rect x="7" y="7" width="3" height="3" fill="#141310"/><rect x="12" y="7" width="3" height="3" fill="#141310"/><polygon fill="#5fd8e8" points="13,11 15,11 15,13 14,15 12,15 12,13"/></svg>
          </div>
          <h3>Pompa Air</h3>
          <p>Menyala saat kelembaban di bawah 40%, berhenti saat mencapai 60% atau setelah 30 detik (pengaturan bawaan).</p>
        </article>
        <article class="card">
          <div class="icon-tile" style="--tile:#ffd9e2">
            <svg viewBox="0 0 16 16" aria-hidden="true"><rect x="3" y="8" width="10" height="6" fill="#141310"/><rect x="6" y="10" width="4" height="2" fill="#ff8fab"/><rect x="7" y="5" width="2" height="3" fill="#141310"/><rect x="4" y="4" width="8" height="2" fill="#ecb83e"/><rect x="12" y="2" width="2" height="2" fill="#2fbf71"/><rect x="10" y="1" width="2" height="1" fill="#2fbf71"/><rect x="2" y="2" width="2" height="2" fill="#2fbf71"/></svg>
          </div>
          <h3>Servo 360°</h3>
          <p>Berputar saat pompa menyala, menggerakkan kepala penyiram agar air tersebar merata ke semua sisi.</p>
        </article>
      </div>
    </div>
  </section>



    {{-- Fitur: Mengapa Plantech + Masalah yang Kami Selesaikan --}}

  <section class="section" id="cara-kerja">
    <div class="wrap">
      <header class="sec-head" style="position:static;background:transparent;box-shadow:none;border:none;text-align:center">
        <span class="sec-tag">[ ALUR SISTEM ]</span>
        <h2>Cara Kerja</h2>
        <p style="text-align:center;margin-left:auto;margin-right:auto;max-width:640px">Empat langkah yang berputar terus, dari tanah sampai layar HP kamu. Klik kartunya untuk melompat ke langkah tertentu.</p>
      </header>
      <div class="flow-panel" style="width:100%!important;max-width:none!important;margin-left:auto!important;margin-right:auto!important;box-sizing:border-box!important">
        <div class="flow-screen" aria-live="polite">
          <div class="scene active" data-scene="0">
            <div class="scene-in">
              <svg viewBox="0 0 32 22" aria-hidden="true">
                <rect x="14" y="1" width="4" height="4" fill="#7df0b2"/>
                <rect x="15" y="5" width="2" height="8" fill="#2fbf71"/>
                <rect x="2" y="13" width="28" height="8" fill="#8a5a33"/>
                <rect x="5" y="16" width="3" height="2" fill="#5d3c20"/>
                <rect x="23" y="17" width="3" height="2" fill="#5d3c20"/>
                <rect x="15" y="13" width="2" height="6" fill="#2fbf71"/>
                <rect x="9" y="3" width="2" height="2" fill="#5fd8e8" class="blink"/>
                <rect x="21" y="3" width="2" height="2" fill="#5fd8e8" class="blink"/>
                <rect x="6" y="6" width="2" height="2" fill="#5fd8e8"/>
                <rect x="24" y="6" width="2" height="2" fill="#5fd8e8"/>
              </svg>
              <div class="big-px">01 · SENSOR MEMBACA TANAH</div>
              <p class="sub">Sensor kapasitif mengukur kelembaban tanah setiap <b>5 detik</b> dan mengirim nilainya ke ESP32.</p>
            </div>
          </div>
          <div class="scene" data-scene="1">
            <div class="scene-in">
              <svg viewBox="0 0 32 22" aria-hidden="true">
                <rect x="10" y="4" width="12" height="14" fill="#141310" stroke="#7df0b2" stroke-width="1"/>
                <rect x="13" y="7" width="6" height="6" fill="#7df0b2"/>
                <rect x="13" y="15" width="6" height="1" fill="#ecb83e"/>
                <rect x="6" y="6" width="4" height="2" fill="#7df0b2"/>
                <rect x="6" y="10" width="4" height="2" fill="#7df0b2"/>
                <rect x="6" y="14" width="4" height="2" fill="#7df0b2"/>
                <rect x="22" y="6" width="4" height="2" fill="#7df0b2"/>
                <rect x="22" y="10" width="4" height="2" fill="#7df0b2"/>
                <rect x="22" y="14" width="4" height="2" fill="#7df0b2"/>
                <rect x="15" y="1" width="2" height="3" fill="#5fd8e8" class="blink"/>
              </svg>
              <div class="big-px">02 · ESP32 MEMUTUSKAN</div>
              <p class="sub">Di bawah <b>40%</b> pompa <span class="blink" style="color:var(--cyan);font-weight:700">ON</span>. Di atas <b>60%</b> atau lebih dari <b>30 detik</b>, pompa OFF. Keputusan diambil lokal di perangkat.</p>
            </div>
          </div>
          <div class="scene" data-scene="2">
            <div class="scene-in">
              <svg viewBox="0 0 32 22" aria-hidden="true">
                <rect x="13" y="8" width="6" height="5" fill="#ecb83e"/>
                <rect x="15" y="13" width="2" height="4" fill="#fff4d8"/>
                <rect x="9" y="17" width="14" height="4" fill="#8a5a33"/>
                <rect x="4" y="4" width="3" height="3" fill="#5fd8e8" class="blink"/>
                <rect x="25" y="4" width="3" height="3" fill="#5fd8e8" class="blink"/>
                <rect x="7" y="9" width="3" height="3" fill="#5fd8e8"/>
                <rect x="22" y="9" width="3" height="3" fill="#5fd8e8"/>
                <rect x="2" y="10" width="3" height="3" fill="#5fd8e8"/>
                <rect x="27" y="10" width="3" height="3" fill="#5fd8e8"/>
                <rect x="10" y="2" width="3" height="3" fill="#5fd8e8"/>
                <rect x="19" y="2" width="3" height="3" fill="#5fd8e8"/>
              </svg>
              <div class="big-px">03 · POMPA + SERVO <span class="cyn">MENYIRAM</span></div>
              <p class="sub">Pompa mengalirkan air sementara servo 360° memutar kepala penyiram, jadi sebarannya merata ke seluruh pot.</p>
            </div>
          </div>
          <div class="scene" data-scene="3">
            <div class="scene-in">
              <svg viewBox="0 0 32 22" aria-hidden="true">
                <rect x="11" y="1" width="10" height="20" fill="#141310" stroke="#7df0b2" stroke-width="1"/>
                <rect x="13" y="4" width="6" height="12" fill="#0c1712"/>
                <rect x="14" y="12" width="1" height="3" fill="#7df0b2"/>
                <rect x="16" y="9" width="1" height="6" fill="#7df0b2"/>
                <rect x="18" y="6" width="1" height="9" fill="#ecb83e"/>
                <rect x="15" y="18" width="2" height="1" fill="#fff4d8"/>
                <rect x="4" y="6" width="2" height="2" fill="#5fd8e8" class="blink"/>
                <rect x="26" y="6" width="2" height="2" fill="#5fd8e8" class="blink"/>
                <rect x="6" y="11" width="2" height="2" fill="#5fd8e8"/>
                <rect x="24" y="11" width="2" height="2" fill="#5fd8e8"/>
              </svg>
              <div class="big-px">04 · DATA TAMPIL DI DASHBOARD</div>
              <p class="sub">Telemetri dikirim ke server tiap <b>10 detik</b>: kelembaban, status pompa, dan status servo tampil real-time.</p>
            </div>
          </div>
        </div>
        <div class="flow-bar">
          <div class="flow-segs" id="flowSegs" role="group" aria-label="Pilih langkah cara kerja">
            <button type="button" data-step="0" aria-label="Langkah 1: Sensor membaca tanah"><i></i></button>
            <button type="button" data-step="1" aria-label="Langkah 2: ESP32 memutuskan"><i></i></button>
            <button type="button" data-step="2" aria-label="Langkah 3: Pompa dan servo menyiram"><i></i></button>
            <button type="button" data-step="3" aria-label="Langkah 4: Data tampil di dashboard"><i></i></button>
          </div>
          <button class="pause-btn" type="button" id="pauseBtn" aria-pressed="false">❚❚ Jeda animasi</button>
        </div>
      </div>

      <div class="grid c4 step-cards" id="stepCards" style="width:100%!important;max-width:none!important;margin-left:auto!important;margin-right:auto!important;box-sizing:border-box!important">
        <button class="card step-card" type="button" data-step="0" data-cara-kerja-step="0" aria-pressed="true" aria-current="step">
          <span class="num">01</span>
          <h3>Sensor Membaca Tanah</h3>
          <p>Kelembaban tanah diukur tiap 5 detik oleh sensor kapasitif.</p>
        </button>
        <button class="card step-card" type="button" data-step="1" data-cara-kerja-step="1" aria-pressed="false">
          <span class="num">02</span>
          <h3>ESP32 Memutuskan</h3>
          <p>Di bawah 40% pompa ON; di atas 60% atau &gt;30 detik pompa OFF.</p>
        </button>
        <button class="card step-card" type="button" data-step="2" data-cara-kerja-step="2" aria-pressed="false">
          <span class="num">03</span>
          <h3>Pompa + Servo Menyiram</h3>
          <p>Air disemprot merata oleh kepala penyiram yang berputar 360°.</p>
        </button>
        <button class="card step-card" type="button" data-step="3" data-cara-kerja-step="3" aria-pressed="false">
          <span class="num">04</span>
          <h3>Data Tampil di Dashboard</h3>
          <p>Telemetri masuk server tiap 10 detik dan tampil real-time.</p>
        </button>
      </div>

      <div class="stats" style="width:100%!important;max-width:none!important;margin-left:auto!important;margin-right:auto!important;box-sizing:border-box!important" aria-label="Statistik sistem Plantech">
        <div class="stat"><div class="v">5 dtk</div><div class="l">Baca Sensor</div></div>
        <div class="stat"><div class="v">10 dtk</div><div class="l">Data Masuk Server</div></div>
        <div class="stat"><div class="v">40% / 60%</div><div class="l">Ambang Default</div></div>
        <div class="stat"><div class="v">30 dtk</div><div class="l">Proteksi Maks Pompa</div></div>
      </div>
    </div>
  </section>

  <!-- faq -->
  <section class="section" id="faq">
    <div class="wrap">
      <div class="sec-head">
        <span class="sec-tag">[ FAQ ]</span>
        <h2>Pertanyaan Umum</h2>
        <p>Hal-hal yang paling sering ditanyakan soal cara Plantech bekerja.</p>
      </div>
      <div class="faq-list" id="faqList">
        <div class="faq">
          <button class="q" type="button" aria-expanded="false"><span class="mark">?</span>Bagaimana cara kerja ambang 40% dan 60%? <span class="chev">▶</span></button>
          <div class="a"><p>Saat kelembaban tanah turun di bawah 40%, ESP32 menyalakan pompa dan servo. Penyiraman berhenti begitu kelembaban mencapai 60% — atau setelah 30 detik sebagai proteksi, mana yang tercapai lebih dulu. Kedua ambang bisa diubah dari halaman Pengaturan.</p></div>
        </div>
        <div class="faq">
          <button class="q" type="button" aria-expanded="false"><span class="mark">?</span>Apa yang terjadi saat Wi-Fi putus? <span class="chev">▶</span></button>
          <div class="a"><p>Tanaman tetap aman. Logika penyiraman berjalan lokal di ESP32 (edge computing), jadi pompa tetap menyala dan berhenti sesuai ambang meski Wi-Fi mati. Dashboard akan menampilkan data terakhir sampai koneksi pulih dan telemetri terkirim lagi.</p></div>
        </div>
        <div class="faq">
          <button class="q" type="button" aria-expanded="false"><span class="mark">?</span>Berapa lama data masuk ke server? <span class="chev">▶</span></button>
          <div class="a"><p>Sensor membaca tanah setiap 5 detik, dan ESP32 mengirim telemetri ke server setiap 10 detik lewat REST API. Jadi angka di dashboard paling tertinggal sekitar 10 detik dari kondisi tanah sebenarnya.</p></div>
        </div>
        <div class="faq">
          <button class="q" type="button" aria-expanded="false"><span class="mark">?</span>Apakah satu perangkat untuk satu tanaman? <span class="chev">▶</span></button>
          <div class="a"><p>Ya — satu sensor membaca satu pot atau satu zona tanah, dan satu pompa menyiram zona itu. Untuk tanaman lain dengan kebutuhan air berbeda, tambahkan perangkat Plantech lain; semuanya bisa dipantau dari akun yang sama.</p></div>
        </div>
        <div class="faq">
          <button class="q" type="button" aria-expanded="false"><span class="mark">?</span>Apakah bisa menyiram secara manual? <span class="chev">▶</span></button>
          <div class="a"><p>Bisa. Dari dashboard ada tombol siram manual untuk menyalakan pompa kapan pun kamu mau. Proteksi maksimum 30 detik tetap berlaku supaya tanaman tidak kebanjiran dan pompa tidak kepanasan.</p></div>
        </div>
        <div class="faq">
          <button class="q" type="button" aria-expanded="false"><span class="mark">?</span>Berapa perkiraan biaya prototipe? <span class="chev">▶</span></button>
          <div class="a"><p>Sekitar Rp450–500 ribu untuk satu unit: ESP32, sensor kelembaban kapasitif, relay, pompa air mini, servo 360°, selang, dan catu daya. Server dashboard berjalan di Laravel + MySQL.</p></div>
        </div>
      </div>
    </div>
  </section>

  <!-- kata pengguna -->
  <section class="section">
    <div class="wrap">
      <div class="sec-head">
        <span class="sec-tag">[ TESTIMONI ]</span>
        <h2>Kata Pengguna</h2>
        <p>Plantech sedang diuji oleh pengguna awal. Ulasan mereka akan tampil di sini setelah wawancara selesai.</p>
      </div>
      <div class="grid c3">
        <article class="card quote-card">
          <div class="stars" aria-hidden="true">★★★★★</div>
          <p>“Menunggu hasil wawancara pengguna.”</p>
          <div class="who"><span class="avatar">P</span><span><b>Pengguna Plantech</b><span>Beta tester</span></span></div>
        </article>
        <article class="card quote-card">
          <div class="stars" aria-hidden="true">★★★★★</div>
          <p>“Menunggu hasil wawancara pengguna.”</p>
          <div class="who"><span class="avatar">P</span><span><b>Pengguna Plantech</b><span>Beta tester</span></span></div>
        </article>
        <article class="card quote-card">
          <div class="stars" aria-hidden="true">★★★★★</div>
          <p>“Menunggu hasil wawancara pengguna.”</p>
          <div class="who"><span class="avatar">P</span><span><b>Pengguna Plantech</b><span>Beta tester</span></span></div>
        </article>
      </div>
    </div>
  </section>

  <!-- tentang -->
  <section class="section" id="tentang">
    <div class="wrap">
      <div class="sec-head">
        <span class="sec-tag">[ TENTANG ]</span>
        <h2>Tentang Plantech</h2>
      </div>
      <div class="about-grid">
        <article class="card" style="padding:30px 28px">
          <h3 style="font-size:14px">Smart Garden untuk Semua Orang</h3>
          <p>Misi kami sederhana: membuat perawatan tanaman jadi mudah, efisien, dan menyenangkan — bahkan untuk orang yang sering lupa menyiram atau sering bepergian.</p>
          <p>Karena itu logika penyiraman Plantech berjalan sebagai <b>edge computing</b> langsung di perangkat ESP32, bukan bergantung pada server. Dashboard Laravel + MySQL bertugas memantau, mencatat riwayat, dan memberi kontrol manual dari mana saja.</p>
          <p>Dengan estimasi biaya prototipe sekitar <b>Rp450–500 ribu</b> per unit, kebun pintar bukan lagi barang mewah.</p>
        </article>
        <aside class="spec-card" aria-label="Spesifikasi ringkas Plantech">
          <h3>SPESIFIKASI RINGKAS</h3>
          <div class="spec-row"><span>Mikrokontroler</span><b>ESP32</b></div>
          <div class="spec-row"><span>Sensor</span><b>Kapasitif · baca 5 dtk</b></div>
          <div class="spec-row"><span>Ambang default</span><b>40% ON · 60% OFF</b></div>
          <div class="spec-row"><span>Proteksi pompa</span><b>Maks 30 detik</b></div>
          <div class="spec-row"><span>Telemetri</span><b>Tiap 10 detik · REST API</b></div>
          <div class="spec-row"><span>Server</span><b>Laravel + MySQL</b></div>
          <div class="spec-row"><span>Biaya prototipe</span><b>± Rp450–500 ribu</b></div>
        </aside>
      </div>

      <div class="cta">
        <h2>Mulai merawat tanaman<br>dengan cerdas</h2>
        <p>Biarkan sensor yang berjaga dan pompa yang bekerja. Kamu cukup membuka dashboard dan melihat tanamanmu senang.</p>
        <a class="btn" href="{{ route('dashboard') }}">▶ Ke Dashboard</a>
      </div>
    </div>
  </section>

    @vite(['resources/css/landing-retro.css', 'resources/js/landing-retro.js'])
@endsection

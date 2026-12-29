(function(){
  "use strict";
  var reduced = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

  /* ---------- marquee ---------- */
  var track = document.getElementById("marqueeTrack");
  var phrase = "✓ Plantech Smart Garden — Penyiraman otomatis, tanaman sehat, air hemat";
  var html = "";
  for (var i = 0; i < 8; i++) html += "<span>" + phrase + "</span>";
  if (track) track.innerHTML = html + html;

  /* ---------- jam ---------- */
  var clock = document.getElementById("clock");
  function tickClock(){
    var d = new Date();
    function p(n){ return (n < 10 ? "0" : "") + n; }
    clock.textContent = p(d.getHours()) + ":" + p(d.getMinutes()) + ":" + p(d.getSeconds());
  }
  if (clock){ tickClock(); setInterval(tickClock, 1000); }

  /* ---------- toast ---------- */
  var toast = document.getElementById("toast"), toastTimer = null;
  function showToast(msg){
    if (!toast) return;
    toast.textContent = msg;
    toast.classList.add("show");
    clearTimeout(toastTimer);
    toastTimer = setTimeout(function(){ toast.classList.remove("show"); }, 3200);
  }
  document.querySelectorAll("[data-dashboard]").forEach(function(el){
    el.addEventListener("click", function(e){
      e.preventDefault();
      showToast("Ini prototipe landing retro pixel — dashboard aslinya jalan di Laravel kamu.");
    });
  });
  var logoutBtn = document.getElementById("logoutBtn");
  if (logoutBtn) logoutBtn.addEventListener("click", function(){
    showToast("Di prototipe ini kamu tetap masuk sebagai Satrio.");
  });

  /* ---------- simulasi kelembaban + diorama kebun pixel ---------- */
  var moisture = 38, pumping = true, tickleUntil = 0, dryHoldUntil = 0;
  var moistNum = document.getElementById("moistNum");
  var statusPill = document.getElementById("statusPill");
  var pumpDot = document.getElementById("pumpDot");
  var pumpText = document.getElementById("pumpText");
  var ledBar = document.getElementById("ledBar");
  var leds = [];
  if (ledBar) for (var li = 0; li < 20; li++){ var seg = document.createElement("i"); ledBar.appendChild(seg); leds.push(seg); }

  function faceState(now){
    if (now < tickleUntil) return "tickle";
    if (pumping) return "watering";
    if (moisture < 40) return "dry";
    if (moisture > 60) return "wet";
    return "happy";
  }
  var STATUS = {
    happy:    ["Tanah ideal<br><small>tanaman senang</small>", "#a8e6c3", "on-mint"],
    dry:      ["Tanah kering<br><small>tanaman haus</small>", "#eec27a", "on-amber"],
    wet:      ["Tanah basah<br><small>pompa menunggu</small>", "#a5dde8", "on-cyan"],
    watering: ["Menyiram…<br><small>menuju 60%</small>", "#a5dde8", "on-cyan"],
    tickle:   ["Geli!<br><small>hihi, terima kasih</small>", "#f0b8a6", "on-mint"]
  };
  function renderSim(){
    if (!moistNum || !statusPill || !pumpDot || !pumpText) return;
    var st = faceState(Date.now());
    var shown = Math.round(moisture);
    moistNum.textContent = shown;
    moistNum.style.color = STATUS[st][1];
    moistNum.style.textShadow = "0 0 18px " + STATUS[st][1] + "40";
    statusPill.innerHTML = STATUS[st][0];
    statusPill.style.color = STATUS[st][1];
    var lit = Math.round(moisture / 5);
    leds.forEach(function(el, idx){
      el.className = idx < lit ? (moisture < 40 && !pumping ? (idx < 4 ? "on-coral" : "on-amber") : STATUS[st][2]) : "";
    });
    pumpDot.classList.toggle("on", pumping);
    pumpText.textContent = pumping ? "Pompa menyala" : "Pompa mati";
  }
  setInterval(function(){
    if (pumping){
      moisture += 0.55;
      if (moisture >= 60){ moisture = 60; pumping = false; showToast("Kelembaban 60% — pompa berhenti. Tanaman senang!"); }
    } else {
      moisture -= 0.16;
      if (moisture < 40 && Date.now() > dryHoldUntil){ pumping = true; showToast("Tanah di bawah 40% — pompa + servo menyiram otomatis."); }
    }
    if (moisture < 0) moisture = 0;
    if (moisture > 100) moisture = 100;
    renderSim();
  }, 200);
  renderSim();

  var dryTimer = null;
  document.querySelectorAll("[data-preset]").forEach(function(btn){
    btn.addEventListener("click", function(){
      var kind = btn.getAttribute("data-preset");
      clearTimeout(dryTimer);
      if (kind === "dry"){
        moisture = 25; pumping = false; dryHoldUntil = Date.now() + 1500;
        showToast("Preset KERING 25% — tanaman layu, ESP32 menyalakan pompa…");
        dryTimer = setTimeout(function(){
          if (moisture < 40){ pumping = true; renderSim(); showToast("Pompa + servo menyiram sampai kelembaban naik ke zona ideal."); }
        }, 1500);
      }
      if (kind === "ideal"){ moisture = 55; pumping = false; showToast("Preset IDEAL 55% — tanah pas, pompa istirahat."); }
      if (kind === "wet"){ moisture = 85; pumping = false; showToast("Preset BASAH 85% — pompa tetap mati sampai tanah mengering."); }
      renderSim();
    });
  });

  /* diorama kebun pixel minimalis di canvas (960 x 600, anti-alias lembut) */
  var cv = document.getElementById("gardenCanvas");
  var ctx = cv ? cv.getContext("2d") : null;
  var GW = 960, GH = 600;

  /* keadaan visual yang dihaluskan: transisi kering/ideal/basah memudar pelan */
  var vis = { dry: 0, wet: 0, water: 0, tickle: 0 };
  var lastFrame = null;

  function clamp01(v){ return v < 0 ? 0 : v > 1 ? 1 : v; }
  function mix(a, b, t){ return a + (b - a) * t; }
  function hexRgb(h){
    return [parseInt(h.slice(1, 3), 16), parseInt(h.slice(3, 5), 16), parseInt(h.slice(5, 7), 16)];
  }
  function mixCol(c1, c2, t, alpha){
    var a = hexRgb(c1), b = hexRgb(c2);
    return "rgba(" + Math.round(mix(a[0], b[0], t)) + "," + Math.round(mix(a[1], b[1], t)) + "," +
      Math.round(mix(a[2], b[2], t)) + "," + (alpha === undefined ? 1 : alpha) + ")";
  }
  /* warna daun mengikuti keadaan: sage segar -> olive kering / teal basah */
  function leafCol(base, dryC, wetC, alpha){
    var c = mixCol(base, dryC, vis.dry, 1);
    if (vis.wet > 0.01){
      var m = c.match(/\d+/g).map(Number), w = hexRgb(wetC);
      c = "rgba(" + Math.round(mix(m[0], w[0], vis.wet)) + "," + Math.round(mix(m[1], w[1], vis.wet)) + "," +
        Math.round(mix(m[2], w[2], vis.wet)) + ",1)";
    }
    if (alpha !== undefined) c = c.replace(/,1\)$/, "," + alpha + ")");
    return c;
  }

  function rr(x, y, w, h, r, color){
    ctx.beginPath();
    ctx.moveTo(x + r, y);
    ctx.arcTo(x + w, y, x + w, y + h, r);
    ctx.arcTo(x + w, y + h, x, y + h, r);
    ctx.arcTo(x, y + h, x, y, r);
    ctx.arcTo(x, y, x + w, y, r);
    ctx.closePath();
    ctx.fillStyle = color;
    ctx.fill();
  }
  function circ(x, y, r, color){
    ctx.beginPath(); ctx.arc(x, y, r, 0, Math.PI * 2);
    ctx.fillStyle = color; ctx.fill();
  }
  function ell(x, y, rx, ry, color){
    ctx.beginPath(); ctx.ellipse(x, y, rx, ry, 0, 0, Math.PI * 2);
    ctx.fillStyle = color; ctx.fill();
  }
  /* satu pixel lembut: kotak kecil bersudut membulat */
  function px(x, y, s, color){
    rr(x - s / 2, y - s / 2, s, s, s * 0.32, color);
  }

  /* daun tetes air: pangkal di (x,y), ujung searah angle */
  function leaf(x, y, len, wid, angle, color, vein){
    ctx.save();
    ctx.translate(x, y);
    ctx.rotate(angle);
    ctx.beginPath();
    ctx.moveTo(0, 0);
    ctx.bezierCurveTo(wid, -len * 0.28, wid * 0.72, -len * 0.78, 0, -len);
    ctx.bezierCurveTo(-wid * 0.72, -len * 0.78, -wid, -len * 0.28, 0, 0);
    ctx.closePath();
    ctx.fillStyle = color;
    ctx.fill();
    if (vein){
      ctx.beginPath();
      ctx.moveTo(0, -len * 0.08);
      ctx.quadraticCurveTo(wid * 0.08, -len * 0.5, 0, -len * 0.88);
      ctx.strokeStyle = vein;
      ctx.lineWidth = 3;
      ctx.lineCap = "round";
      ctx.stroke();
    }
    ctx.restore();
  }

  var DOTS = [[90,70],[300,52],[640,64],[856,88],[770,150],[180,190],[880,230],[70,300],[905,340],[420,44]];

  function cloud(x, y, scale, alpha){
    ctx.save();
    ctx.translate(x, y);
    ctx.scale(scale, scale);
    var col = "rgba(243,238,220," + alpha + ")";
    rr(-78, -9, 156, 18, 9, col);
    rr(-48, -22, 92, 20, 10, col);
    rr(6, -16, 66, 16, 8, col);
    ctx.restore();
  }

  function drawGarden(now){
    var st = faceState(now);
    var t = reduced ? 12 : now / 1000;

    /* haluskan keadaan visual menuju target (morph, bukan ganti kasar) */
    var dt = lastFrame === null ? 16 : Math.min(80, now - lastFrame);
    lastFrame = now;
    var k = reduced ? 1 : 1 - Math.pow(0.0015, dt / 1000);
    vis.dry += (clamp01((42 - moisture) / 20) - vis.dry) * k;
    vis.wet += (clamp01((moisture - 58) / 24) - vis.wet) * k;
    vis.water += ((pumping ? 1 : 0) - vis.water) * (reduced ? 1 : 1 - Math.pow(0.01, dt / 1000));
    vis.tickle += ((st === "tickle" ? 1 : 0) - vis.tickle) * (reduced ? 1 : 1 - Math.pow(0.001, dt / 1000));

    var sway = reduced ? 0 : Math.sin(t * 0.55) * 0.022 + vis.tickle * Math.sin(t * 9) * 0.02;
    var droop = vis.dry * 0.34 + vis.wet * 0.16 - vis.water * 0.05;

    /* ---- langit teal gelap yang tenang ---- */
    var sky = ctx.createLinearGradient(0, 0, 0, GH);
    sky.addColorStop(0, mixCol("#0b2429", "#122a26", vis.dry));
    sky.addColorStop(0.55, mixCol("#10322f", "#17352c", vis.dry));
    sky.addColorStop(1, mixCol("#174237", "#1d4030", vis.dry));
    ctx.fillStyle = sky;
    ctx.fillRect(0, 0, GW, GH);

    /* cahaya lembut di belakang tanaman */
    var glow = ctx.createRadialGradient(480, 285, 30, 480, 285, 330);
    glow.addColorStop(0, "rgba(190,232,200," + (0.16 - vis.dry * 0.07).toFixed(3) + ")");
    glow.addColorStop(1, "rgba(190,232,200,0)");
    ctx.fillStyle = glow;
    ctx.fillRect(120, 0, 720, GH);

    /* titik pixel mungil, berkelip sangat pelan */
    DOTS.forEach(function(d, i){
      var a = reduced ? 0.22 : 0.13 + 0.11 * (0.5 + 0.5 * Math.sin(t * 0.7 + i * 1.9));
      px(d[0], d[1], 5, "rgba(243,238,220," + a.toFixed(3) + ")");
    });

    /* matahari pixel kecil, sederhana */
    var sunX = 148, sunY = 108;
    circ(sunX, sunY, 52, "rgba(232,201,122,0.10)");
    circ(sunX, sunY, 38, "rgba(232,201,122,0.10)");
    var sunCol = mixCol("#e9cf8f", "#e4b96f", vis.dry);
    [[0,-3],[-1,-2],[0,-2],[1,-2],[-2,-1],[-1,-1],[0,-1],[1,-1],[2,-1],
     [-2,0],[-1,0],[0,0],[1,0],[2,0],[-2,1],[-1,1],[0,1],[1,1],[2,1],
     [-1,2],[0,2],[1,2],[0,3]].forEach(function(p){
      px(sunX + p[0] * 11, sunY + p[1] * 11, 10, sunCol);
    });

    /* satu-dua awan tipis, berjalan sangat lambat */
    var c1x = reduced ? 640 : ((t * 5 + 560) % 1180) - 110;
    var c2x = reduced ? 330 : ((t * 3 + 150) % 1180) - 110;
    cloud(c1x, 96, 1, 0.30 - vis.wet * 0.05);
    cloud(c2x, 158, 0.66, 0.18);

    /* ---- tanah: satu garis horizon yang bersih ---- */
    ctx.beginPath();
    ctx.moveTo(0, 486);
    ctx.quadraticCurveTo(480, 462, GW, 486);
    ctx.lineTo(GW, GH); ctx.lineTo(0, GH); ctx.closePath();
    ctx.fillStyle = mixCol("#14362c", "#1c3a2a", vis.dry);
    ctx.fill();
    ctx.beginPath();
    ctx.moveTo(0, 486);
    ctx.quadraticCurveTo(480, 462, GW, 486);
    ctx.strokeStyle = "rgba(190,232,200,0.16)";
    ctx.lineWidth = 2;
    ctx.stroke();

    /* genangan tipis saat terlalu basah */
    if (vis.wet > 0.03){
      ell(480, 512, 150 * vis.wet + 30, 13, "rgba(165,221,232," + (0.20 * vis.wet).toFixed(3) + ")");
      ell(448, 510, 52 * vis.wet, 5, "rgba(230,248,250," + (0.28 * vis.wet).toFixed(3) + ")");
    }

    /* bayangan halus di bawah pot */
    ell(480, 508, 138, 15, "rgba(0,0,0,0.30)");
    ell(480, 505, 104, 11, "rgba(0,0,0,0.22)");

    /* selang tipis dari tangki ke sprinkler, nyaris tak terlihat */
    ctx.beginPath();
    ctx.moveTo(238, 492);
    ctx.quadraticCurveTo(480, 522, 728, 492);
    ctx.strokeStyle = "rgba(165,221,232," + (0.14 + vis.water * 0.22).toFixed(3) + ")";
    ctx.lineWidth = 4;
    ctx.lineCap = "round";
    ctx.stroke();

    /* ---- tangki mungil di kiri ---- */
    rr(196, 402, 54, 88, 14, "rgba(243,238,220,0.10)");
    var lvl = 0.45 + vis.water * 0.06 + (reduced ? 0 : Math.sin(t * 0.9) * 0.012);
    ctx.save();
    rr(200, 406, 46, 80, 11, "rgba(0,0,0,0)");
    ctx.clip();
    ctx.fillStyle = "rgba(140,205,220,0.55)";
    ctx.fillRect(200, 486 - 80 * lvl, 46, 80 * lvl);
    ctx.fillStyle = "rgba(230,248,250,0.5)";
    ctx.fillRect(200, 486 - 80 * lvl, 46, 3);
    ctx.restore();
    ctx.strokeStyle = "rgba(243,238,220,0.34)";
    ctx.lineWidth = 2;
    ctx.beginPath();
    ctx.moveTo(210, 402); ctx.lineTo(236, 402);
    ctx.arcTo(250, 402, 250, 416, 14);
    ctx.lineTo(250, 476); ctx.arcTo(250, 490, 236, 490, 14);
    ctx.lineTo(210, 490); ctx.arcTo(196, 490, 196, 476, 14);
    ctx.lineTo(196, 416); ctx.arcTo(196, 402, 210, 402, 14);
    ctx.stroke();
    rr(214, 390, 18, 12, 5, "rgba(243,238,220,0.35)");

    /* indikator LED mungil (ESP32) di samping pot */
    var ledPulse = reduced ? 0.9 : 0.55 + 0.45 * (0.5 + 0.5 * Math.sin(t * 2.4));
    rr(322, 452, 52, 34, 11, "rgba(10,26,24,0.72)");
    circ(337, 469, 4.5, "rgba(168,230,195," + ledPulse.toFixed(3) + ")");
    circ(352, 469, 4.5, vis.water > 0.05
      ? "rgba(165,221,232," + (0.35 + vis.water * 0.65).toFixed(3) + ")"
      : "rgba(243,238,220,0.22)");
    circ(365, 469, 4.5, vis.dry > 0.4
      ? "rgba(238,194,122," + (0.4 + vis.dry * 0.6).toFixed(3) + ")"
      : "rgba(243,238,220,0.22)");

    /* ---- sprinkler servo ramping di kanan ---- */
    ell(735, 494, 42, 8, "rgba(0,0,0,0.26)");
    rr(731, 318, 7, 172, 3.5, "rgba(243,238,220,0.5)");
    rr(712, 486, 46, 10, 5, "rgba(243,238,220,0.32)");
    var headTilt = reduced ? 0 : Math.sin(t * 0.8) * 0.05 * (0.3 + vis.water);
    ctx.save();
    ctx.translate(735, 312);
    ctx.rotate(headTilt - 0.1);
    rr(-30, -11, 60, 22, 11, mixCol("#e5c476", "#dcb25e", vis.dry));
    rr(-30, -11, 60, 9, 4.5, "rgba(255,255,255,0.28)");
    circ(-30, 0, 7, "#c9a24e");
    circ(18, 0, 4, "rgba(90,64,20,0.55)");
    ctx.restore();

    /* ---- lengkungan air tipis dan elegan ---- */
    if (vis.water > 0.02){
      var sx = 700, sy = 302, cxp = 598, cyp = 128, ex = 498, ey = 238;
      ctx.beginPath();
      ctx.moveTo(sx, sy);
      ctx.quadraticCurveTo(cxp, cyp, ex, ey);
      ctx.strokeStyle = "rgba(190,232,240," + (0.16 * vis.water).toFixed(3) + ")";
      ctx.lineWidth = 3;
      ctx.stroke();
      for (var di = 0; di < 26; di++){
        var prog = reduced ? di / 26 : ((t * 0.32 + di / 26) % 1);
        var q = 1 - prog;
        var dx = q * q * sx + 2 * q * prog * cxp + prog * prog * ex;
        var dy = q * q * sy + 2 * q * prog * cyp + prog * prog * ey;
        var fade = Math.sin(prog * Math.PI);
        var spread = ((di % 3) - 1) * 5 * prog;
        var a = (0.18 + 0.62 * fade) * vis.water;
        px(dx + spread * 0.4, dy + spread, 4.5 + fade * 2.5,
          "rgba(196,236,244," + a.toFixed(3) + ")");
      }
      /* riak halus tempat air mendarat */
      if (!reduced){
        var rip = (t * 0.7) % 1;
        ctx.beginPath();
        ctx.ellipse(492, 392, 14 + rip * 30, 3.5 + rip * 6, 0, 0, Math.PI * 2);
        ctx.strokeStyle = "rgba(196,236,244," + ((1 - rip) * 0.4 * vis.water).toFixed(3) + ")";
        ctx.lineWidth = 2;
        ctx.stroke();
      }
    }

    /* ---- tanaman: satu fokus di tengah ---- */
    var baseX = 480, soilY = 392;
    var stemCol = leafCol("#7fae8b", "#a39a63", "#5f9c8d");
    ctx.save();
    ctx.translate(baseX, soilY);
    ctx.rotate(sway);
    ctx.translate(-baseX, -soilY);

    /* batang melengkung lembut */
    ctx.beginPath();
    ctx.moveTo(baseX, soilY);
    ctx.quadraticCurveTo(baseX + 6, 322, baseX, 262);
    ctx.strokeStyle = stemCol;
    ctx.lineWidth = 9;
    ctx.lineCap = "round";
    ctx.stroke();

    var breathe = reduced ? 0 : Math.sin(t * 0.8) * 0.012;
    /* daun bawah kecil */
    leaf(baseX - 2, 356, 78, 30, -1.02 - droop * 0.7 + breathe,
      leafCol("#8fbc96", "#b0a468", "#6fae9c"), "rgba(20,54,44,0.20)");
    leaf(baseX + 3, 344, 84, 32, 1.0 + droop * 0.7 - breathe,
      leafCol("#84b58e", "#a89e60", "#65a491"), "rgba(20,54,44,0.20)");
    /* daun utama kiri-kanan */
    leaf(baseX - 2, 308, 148, 52, -0.78 - droop + breathe * 1.6,
      leafCol("#a8cfae", "#bcb078", "#7fb8a4"), "rgba(20,54,44,0.18)");
    leaf(baseX + 3, 292, 158, 56, 0.74 + droop - breathe * 1.6,
      leafCol("#9dc7a4", "#b3a66e", "#74ad99"), "rgba(20,54,44,0.18)");
    /* daun pucuk */
    leaf(baseX, 268, 122, 44, -0.06 - droop * 0.35 + breathe,
      leafCol("#bcdcc0", "#c6ba86", "#8fc2ae"), "rgba(20,54,44,0.16)");

    /* tetesan berkilau tipis di daun saat menyiram */
    if (vis.water > 0.1 && !reduced){
      [[428,238],[540,222],[484,182],[452,292],[522,286]].forEach(function(p, i){
        var tw = 0.5 + 0.5 * Math.sin(t * 2.2 + i * 1.7);
        px(p[0], p[1], 5, "rgba(230,248,250," + (vis.water * (0.25 + tw * 0.55)).toFixed(3) + ")");
      });
    }
    ctx.restore();

    /* ---- pot minimalis krem hangat ---- */
    ctx.beginPath();
    ctx.moveTo(398, 404);
    ctx.lineTo(562, 404);
    ctx.lineTo(542, 492);
    ctx.quadraticCurveTo(540, 502, 528, 502);
    ctx.lineTo(432, 502);
    ctx.quadraticCurveTo(420, 502, 418, 492);
    ctx.closePath();
    ctx.fillStyle = mixCol("#e8dcc4", "#e2d2b2", vis.dry);
    ctx.fill();
    /* sisi teduh pot */
    ctx.beginPath();
    ctx.moveTo(508, 404);
    ctx.lineTo(562, 404);
    ctx.lineTo(542, 492);
    ctx.quadraticCurveTo(540, 502, 528, 502);
    ctx.lineTo(500, 502);
    ctx.quadraticCurveTo(510, 452, 508, 404);
    ctx.closePath();
    ctx.fillStyle = "rgba(160,128,84,0.20)";
    ctx.fill();
    /* bibir pot */
    rr(386, 380, 188, 30, 13, mixCol("#f2e7cf", "#ecd9b4", vis.dry));
    rr(386, 380, 188, 12, 6, "rgba(255,255,255,0.35)");
    /* tanah di permukaan pot */
    ell(480, 388, 82, 11, mixCol("#4a3826", "#6b4e30", vis.dry));
    if (vis.wet > 0.03){
      ell(480, 387, 76 * vis.wet + 8, 9, "rgba(140,205,220," + (0.30 * vis.wet).toFixed(3) + ")");
    }
    if (vis.dry > 0.25){
      ctx.strokeStyle = "rgba(30,20,12," + (0.45 * vis.dry).toFixed(3) + ")";
      ctx.lineWidth = 2;
      ctx.lineCap = "round";
      [[438,390,452,386],[500,392,516,388],[468,394,480,390]].forEach(function(c){
        ctx.beginPath(); ctx.moveTo(c[0], c[1]); ctx.lineTo(c[2], c[3]); ctx.stroke();
      });
    }
    /* sensor mungil tertancap di tanah */
    rr(538, 356, 6, 34, 3, "rgba(243,238,220,0.55)");
    circ(541, 352, 6, "rgba(10,26,24,0.8)");
    circ(541, 352, 2.6, "rgba(168,230,195," + ledPulse.toFixed(3) + ")");

    /* ---- wajah sederhana dan manis di pot ---- */
    var faceCol = "rgba(74,56,38,0.88)";
    var blink = !reduced && (now % 5200) < 150 && st !== "tickle";
    var eyeY = 448;
    function eye(ex, happy){
      if (happy){
        ctx.beginPath();
        ctx.arc(ex, eyeY + 3, 9, Math.PI * 1.12, Math.PI * 1.88);
        ctx.strokeStyle = faceCol; ctx.lineWidth = 4.5; ctx.lineCap = "round"; ctx.stroke();
      } else if (blink || vis.dry > 0.75){
        rr(ex - 8, eyeY - 2, 16, 4, 2, faceCol);
      } else {
        ell(ex, eyeY, 5.5, 7.5 - vis.wet * 2, faceCol);
        circ(ex + 1.8, eyeY - 2.6, 1.7, "rgba(255,255,255,0.85)");
      }
    }
    var happyEyes = st === "tickle" || (st === "watering" && vis.water > 0.6);
    eye(448, happyEyes);
    eye(512, happyEyes);
    /* pipi lembut */
    var cheekA = 0.30 + vis.tickle * 0.3 + vis.water * 0.12 - vis.dry * 0.18;
    ell(426, 464, 13, 7, "rgba(232,160,138," + Math.max(0.06, cheekA).toFixed(3) + ")");
    ell(534, 464, 13, 7, "rgba(232,160,138," + Math.max(0.06, cheekA).toFixed(3) + ")");
    /* mulut mengikuti keadaan, berubah halus */
    ctx.beginPath();
    ctx.strokeStyle = faceCol;
    ctx.lineWidth = 4.5;
    ctx.lineCap = "round";
    if (st === "tickle" || st === "watering"){
      ctx.arc(480, 458, 11, Math.PI * 0.12, Math.PI * 0.88);
      ctx.stroke();
      ell(480, 466, 6, 3.4, "rgba(232,160,138,0.75)");
    } else if (vis.dry > 0.45){
      ctx.arc(480, 476, 10, Math.PI * 1.18, Math.PI * 1.82);
      ctx.stroke();
    } else if (vis.wet > 0.45){
      ctx.moveTo(468, 466);
      ctx.quadraticCurveTo(474, 460, 480, 466);
      ctx.quadraticCurveTo(486, 472, 492, 466);
      ctx.stroke();
    } else {
      ctx.arc(480, 456, 12, Math.PI * 0.18, Math.PI * 0.82);
      ctx.stroke();
    }

    /* tiga bilah rumput mungil, tidak lebih */
    ctx.strokeStyle = leafCol("#7fae8b", "#a39a63", "#5f9c8d", 0.8);
    ctx.lineWidth = 3.5;
    ctx.lineCap = "round";
    [[330,500,-8],[344,502,4],[622,501,8]].forEach(function(g, i){
      var bend = reduced ? 0 : Math.sin(t * 0.7 + i * 1.4) * 2.5;
      ctx.beginPath();
      ctx.moveTo(g[0], g[1]);
      ctx.quadraticCurveTo(g[0] + g[2] * 0.4, g[1] - 16, g[0] + g[2] + bend, g[1] - 28);
      ctx.stroke();
    });

    requestAnimationFrame(drawGarden);
  }
  if (cv && ctx) requestAnimationFrame(drawGarden);

  var heroScreen = document.getElementById("heroScreen");
  function tickle(){
    tickleUntil = Date.now() + 1600;
    renderSim();
    showToast("Tanamanmu geli disapa. (>◡<)");
  }
  if (heroScreen) heroScreen.addEventListener("click", tickle);
  if (heroScreen) heroScreen.addEventListener("keydown", function(e){
    if (e.key === "Enter" || e.key === " "){ e.preventDefault(); tickle(); }
  });

  /* ---------- cara kerja: animasi 4 langkah ---------- */
  var scenes = Array.prototype.slice.call(document.querySelectorAll(".scene"));
  var segBtns = Array.prototype.slice.call(document.querySelectorAll("#flowSegs button"));
  var stepCards = Array.prototype.slice.call(document.querySelectorAll(".step-card"));
  var pauseBtn = document.getElementById("pauseBtn");
  var STEP_MS = 3400, step = 0, stepElapsed = 0, paused = reduced, lastTs = null;

  function setStep(n){
    step = n; stepElapsed = 0;
    scenes.forEach(function(s, i){ s.classList.toggle("active", i === n); });
    stepCards.forEach(function(c, i){ c.setAttribute("aria-pressed", i === n ? "true" : "false"); });
    segBtns.forEach(function(b, i){
      b.classList.toggle("done", i < n);
      var bi=b.querySelector("i"); if(bi) bi.style.width = i < n ? "100%" : "0%";
    });
  }
  function flowLoop(ts){
    if (lastTs === null) lastTs = ts;
    var dt = ts - lastTs; lastTs = ts;
    if (!paused){
      stepElapsed += dt;
      var fill = segBtns[step] ? segBtns[step].querySelector("i") : null;
      if (fill) fill.style.width = Math.min(100, stepElapsed / STEP_MS * 100) + "%";
      if (stepElapsed >= STEP_MS) setStep((step + 1) % 4);
    }
    requestAnimationFrame(flowLoop);
  }
  function syncPauseBtn(){
    if (!pauseBtn) return;
    pauseBtn.textContent = paused ? "▶ Lanjut animasi" : "❚❚ Jeda animasi";
    pauseBtn.setAttribute("aria-pressed", paused ? "true" : "false");
  }
  if (pauseBtn) pauseBtn.addEventListener("click", function(){ paused = !paused; syncPauseBtn(); });
  segBtns.concat(stepCards).forEach(function(el){
    el.addEventListener("click", function(){ setStep(parseInt(el.getAttribute("data-step"), 10)); });
  });
  setStep(0); syncPauseBtn();
  requestAnimationFrame(flowLoop);

  /* ---------- FAQ akordeon ---------- */
  document.querySelectorAll(".faq").forEach(function(item){
    var btn = item.querySelector("button.q");
    var panel = item.querySelector(".a");
    btn.addEventListener("click", function(){
      var wasOpen = item.classList.contains("open");
      document.querySelectorAll(".faq.open").forEach(function(other){
        other.classList.remove("open");
        other.querySelector(".a").style.maxHeight = "0px";
        other.querySelector("button.q").setAttribute("aria-expanded", "false");
      });
      if (!wasOpen){
        item.classList.add("open");
        panel.style.maxHeight = panel.scrollHeight + "px";
        btn.setAttribute("aria-expanded", "true");
      }
    });
  });

  /* ---------- mini game: JAGA 40-60 ---------- */
  (function(){
    var cv = document.getElementById("gameCanvas");
    if (!cv) return;
    var g = cv.getContext("2d");
    var U = 8; /* grid 60 x 35 pixel */
    function R(x, y, w, h, color){ g.fillStyle = color; g.fillRect(x * U, y * U, w * U, h * U); }
    function P(list, color){ list.forEach(function(p){ R(p[0], p[1], 1, 1, color); }); }

    var el = {};
    ["gameBanner","hudScore","hudTime","hudBest","hudHearts","gameMoistNum","gameZone","gameCombo",
     "meterMarker","healthFill","healthPct","gameOverlay","ovTitle","ovText","ovStats","ovBtn",
     "pumpBtn","gamePauseBtn","gameMuteBtn","gamePumpDot","gamePumpText","gameStageLabel"]
      .forEach(function(id){ el[id] = document.getElementById(id); });

    var state = "idle"; /* idle | playing | paused | over */
    var moist = 50, health = 100, score = 0, best = 0, elapsed = 0;
    var streak = 0, combo = 1, growth = 0, pumping = false;
    var eventKind = null, eventUntil = 0, nextEventAt = 12;
    var lastStage = 0, warnAt = 0, pumpSndAt = 0, bannerUntil = 0;
    var muted = false, audioCtx = null;

    var STAGES = ["TUNAS", "DAUN", "RIMBUN", "BERBUNGA"];
    function stageOf(){ return growth < 30 ? 0 : growth < 65 ? 1 : growth < 85 ? 2 : 3; }
    function zoneOf(){ return moist < 40 ? "dry" : moist > 60 ? "wet" : "ideal"; }

    /* ----- bunyi bleep retro (hanya setelah interaksi) ----- */
    function ensureAudio(){
      if (!audioCtx){
        var AC = window.AudioContext || window.webkitAudioContext;
        if (AC) audioCtx = new AC();
      }
      if (audioCtx && audioCtx.state === "suspended") audioCtx.resume();
    }
    function beep(freq, dur, type, vol, delay, slideTo){
      if (muted || !audioCtx) return;
      var t = audioCtx.currentTime + (delay || 0);
      var osc = audioCtx.createOscillator(), gain = audioCtx.createGain();
      osc.type = type || "square";
      osc.frequency.setValueAtTime(freq, t);
      if (slideTo) osc.frequency.exponentialRampToValueAtTime(slideTo, t + dur);
      gain.gain.setValueAtTime(vol || 0.05, t);
      gain.gain.exponentialRampToValueAtTime(0.0001, t + dur);
      osc.connect(gain); gain.connect(audioCtx.destination);
      osc.start(t); osc.stop(t + dur + 0.02);
    }
    function jingle(notes, type, vol){
      notes.forEach(function(n, i){ beep(n, 0.14, type || "square", vol || 0.05, i * 0.11); });
    }

    /* ----- banner kejadian ----- */
    function setBanner(text, cls, holdSec){
      var clsName = "game-banner" + (cls ? " " + cls : "");
      if (el.gameBanner.textContent !== text) el.gameBanner.textContent = text;
      if (el.gameBanner.className !== clsName) el.gameBanner.className = clsName;
      bannerUntil = holdSec ? elapsed + holdSec : 0;
    }
    function zoneBanner(){
      var z = zoneOf();
      if (z === "ideal") setBanner(streak >= 6 ? "COMBO ×" + combo + "! PERTAHANKAN!" : "DI ZONA IDEAL — TANAMAN TUMBUH!", "");
      else if (z === "dry") setBanner("TERLALU KERING! SIRAM SEKARANG!", "bad");
      else setBanner("KEBANJIRAN! LEPAS POMPANYA!", "rain");
    }

    /* ----- overlay ----- */
    function showOverlay(title, text, btnLabel, statsHtml){
      el.ovTitle.textContent = title;
      el.ovText.textContent = text;
      el.ovBtn.textContent = btnLabel;
      if (statsHtml){ el.ovStats.innerHTML = statsHtml; el.ovStats.hidden = false; }
      else { el.ovStats.hidden = true; el.ovStats.innerHTML = ""; }
      el.gameOverlay.hidden = false;
    }
    function hideOverlay(){ el.gameOverlay.hidden = true; }

    function setPumping(on){
      pumping = on && state === "playing";
      el.pumpBtn.classList.toggle("pumping", pumping);
      el.pumpBtn.setAttribute("aria-pressed", pumping ? "true" : "false");
      el.gamePumpDot.classList.toggle("on", pumping);
      el.gamePumpText.textContent = pumping ? "Pompa menyala" : "Pompa mati";
    }

    function resetGame(){
      moist = 50; health = 100; score = 0; elapsed = 0;
      streak = 0; combo = 1; growth = 0;
      eventKind = null; eventUntil = 0; nextEventAt = 12;
      lastStage = 0; warnAt = 0; bannerUntil = 0;
      setPumping(false);
    }
    function startGame(){
      ensureAudio();
      resetGame();
      state = "playing";
      hideOverlay();
      el.gamePauseBtn.disabled = false;
      el.gamePauseBtn.textContent = "❚❚ JEDA";
      el.gamePauseBtn.setAttribute("aria-pressed", "false");
      setBanner("JAGA DI ZONA HIJAU 40–60%", "", 2.5);
      jingle([523, 659, 784, 1047]);
      renderHud();
    }
    function pauseGame(){
      if (state !== "playing") return;
      state = "paused";
      setPumping(false);
      el.gamePauseBtn.textContent = "▶ LANJUT";
      el.gamePauseBtn.setAttribute("aria-pressed", "true");
      showOverlay("JEDA", "Tanamanmu menunggu. Kelembaban berhenti berubah selama jeda.", "▶ LANJUT MAIN", null);
      beep(392, 0.12, "square", 0.04);
    }
    function resumeGame(){
      if (state !== "paused") return;
      ensureAudio();
      state = "playing";
      hideOverlay();
      el.gamePauseBtn.textContent = "❚❚ JEDA";
      el.gamePauseBtn.setAttribute("aria-pressed", "false");
      beep(659, 0.12, "square", 0.04);
    }
    function gameOver(){
      state = "over";
      setPumping(false);
      var finalScore = Math.floor(score);
      var isBest = finalScore > best;
      if (isBest) best = finalScore;
      el.gamePauseBtn.disabled = true;
      el.gamePauseBtn.textContent = "❚❚ JEDA";
      el.gamePauseBtn.setAttribute("aria-pressed", "false");
      var mins = Math.floor(elapsed / 60), secs = Math.floor(elapsed % 60);
      var timeStr = mins + ":" + (secs < 10 ? "0" : "") + secs;
      showOverlay(
        moist < 40 ? "TANAMAN LAYU…" : "AKAR KEBANJIRAN…",
        (isBest ? "Skor terbaik baru! " : "") +
          "Menjaga 40–60% terus-menerus itu memang susah. Untungnya Plantech melakukannya otomatis, 24 jam.",
        "↻ MAIN LAGI",
        "<span>SKOR " + finalScore + "</span><span>TERBAIK " + best + "</span>" +
        "<span>BERTAHAN " + timeStr + "</span><span>TAHAP " + STAGES[stageOf()] + "</span>"
      );
      jingle([392, 330, 262, 196], "triangle", 0.07);
      renderHud();
    }

    el.ovBtn.addEventListener("click", function(){
      if (state === "paused") resumeGame(); else startGame();
    });
    el.gamePauseBtn.addEventListener("click", function(){
      if (state === "playing") pauseGame(); else if (state === "paused") resumeGame();
    });
    el.gameMuteBtn.addEventListener("click", function(){
      muted = !muted;
      el.gameMuteBtn.textContent = muted ? "SUARA: OFF" : "SUARA: ON";
      el.gameMuteBtn.setAttribute("aria-pressed", muted ? "true" : "false");
      if (!muted){ ensureAudio(); beep(880, 0.1, "square", 0.04); }
    });
    document.addEventListener("visibilitychange", function(){
      if (document.hidden && state === "playing") pauseGame();
    });

    /* ----- tombol pompa: tahan / lepas ----- */
    el.pumpBtn.addEventListener("pointerdown", function(e){
      e.preventDefault();
      ensureAudio();
      if (state !== "playing"){
        showToast(state === "paused" ? "Game sedang jeda — tekan LANJUT dulu." : "Tekan MULAI MAIN dulu, baru tahan pompa.");
        return;
      }
      try { el.pumpBtn.setPointerCapture(e.pointerId); } catch (err) {}
      setPumping(true);
      beep(440, 0.09, "sine", 0.05, 0, 720);
    });
    ["pointerup", "pointercancel", "lostpointercapture"].forEach(function(ev){
      el.pumpBtn.addEventListener(ev, function(){ setPumping(false); });
    });
    el.pumpBtn.addEventListener("contextmenu", function(e){ e.preventDefault(); });

    document.addEventListener("keydown", function(e){
      if (e.code !== "Space" && e.key !== " ") return;
      var tag = (e.target && e.target.tagName) || "";
      if (tag === "INPUT" || tag === "TEXTAREA") return;
      if (state === "playing"){
        e.preventDefault();
        if (!e.repeat){ ensureAudio(); setPumping(true); }
      }
    });
    document.addEventListener("keyup", function(e){
      if (e.code === "Space" || e.key === " ") setPumping(false);
    });

    /* ----- kejadian acak ----- */
    function startEvent(){
      var kinds = ["sun", "rain", "wind"];
      eventKind = kinds[Math.floor(Math.random() * kinds.length)];
      eventUntil = elapsed + 5 + Math.random() * 2;
      if (eventKind === "sun"){
        setBanner("MATAHARI TERIK! TANAH CEPAT KERING!", "warn");
        beep(880, 0.25, "sawtooth", 0.035, 0, 440);
      } else if (eventKind === "rain"){
        setBanner("HUJAN TURUN! KELEMBABAN NAIK SENDIRI!", "rain");
        beep(1200, 0.3, "sine", 0.04, 0, 500);
      } else {
        setBanner("ANGIN KENCANG! PENGUAPAN NAIK!", "warn");
        beep(300, 0.35, "triangle", 0.05, 0, 700);
      }
    }

    /* ----- logika permainan ----- */
    function update(dt){
      elapsed += dt;

      if (eventKind && elapsed >= eventUntil){
        eventKind = null;
        nextEventAt = elapsed + 9 + Math.random() * 7;
        zoneBanner();
      }
      if (!eventKind && elapsed >= nextEventAt) startEvent();

      var evap = 2.0 + Math.min(2.6, elapsed * 0.032); /* makin lama makin cepat mengering */
      if (eventKind === "sun") evap *= 2.1;
      else if (eventKind === "wind") evap *= 1.5 + (Math.sin(elapsed * 3.2) > 0 ? 0.5 : 0);
      else if (eventKind === "rain") evap *= 0.35;

      moist -= evap * dt;
      if (eventKind === "rain") moist += 3.6 * dt;
      if (pumping){
        moist += 13 * dt;
        if (elapsed >= pumpSndAt){
          pumpSndAt = elapsed + 0.19;
          beep(500 + Math.random() * 350, 0.07, "sine", 0.028);
        }
      }
      if (moist < 0) moist = 0;
      if (moist > 100) moist = 100;

      var z = zoneOf();
      if (z === "ideal"){
        streak += dt;
        var newCombo = streak >= 12 ? 5 : streak >= 7 ? 3 : streak >= 3 ? 2 : 1;
        if (newCombo > combo){
          combo = newCombo;
          setBanner("COMBO ×" + combo + "! SKOR MAKIN DERAS!", "", 1.6);
          jingle([880, 1175, 1568], "square", 0.04);
        }
        score += 10 * combo * dt;
        growth = Math.min(100, growth + 1.8 * dt);
        health = Math.min(100, health + 2 * dt);
        var st = stageOf();
        if (st > lastStage){
          lastStage = st;
          setBanner(st === 3 ? "BERBUNGA! TANAMANMU BAHAGIA!" : "TANAMAN TUMBUH: " + STAGES[st] + "!", "", 2.4);
          jingle([659, 784, 988, 1319], "square", 0.045);
        }
      } else {
        if (streak >= 3 && !eventKind) setBanner("COMBO PUTUS! KEMBALI KE ZONA HIJAU!", "warn", 1.6);
        streak = 0; combo = 1;
        var dist = z === "dry" ? 40 - moist : moist - 60;
        health -= (2 + dist * 0.18) * dt;
        if (elapsed >= warnAt){
          warnAt = elapsed + 1.1;
          beep(z === "dry" ? 196 : 165, 0.13, "square", 0.035);
        }
      }

      if (!eventKind && elapsed >= bannerUntil) zoneBanner();

      if (health <= 0){ health = 0; gameOver(); }
    }

    /* ----- HUD ----- */
    var lastHudKey = "";
    function renderHud(){
      var z = zoneOf();
      var key = [Math.floor(score), Math.floor(elapsed), Math.round(moist * 2),
                 Math.round(health), combo, Math.floor(streak), z, pumping, stageOf(), best].join("|");
      if (key === lastHudKey) return;
      lastHudKey = key;
      el.hudScore.textContent = Math.floor(score);
      var mins = Math.floor(elapsed / 60), secs = Math.floor(elapsed % 60);
      el.hudTime.textContent = mins + ":" + (secs < 10 ? "0" : "") + secs;
      el.hudBest.textContent = Math.max(best, Math.floor(score));
      var hearts = health > 66 ? 3 : health > 33 ? 2 : health > 0 ? 1 : 0;
      el.hudHearts.textContent = "♥♥♥".slice(0, hearts) + "♡♡♡".slice(0, 3 - hearts);
      el.hudHearts.setAttribute("aria-label", "Kesehatan tanaman " + Math.round(health) + " persen");
      el.gameMoistNum.textContent = Math.round(moist);
      var zoneInfo = {
        ideal: ["IDEAL (^‿^)", "#7df0b2"],
        dry:   ["KERING T_T HAUS", "#ffb340"],
        wet:   ["BASAH @_@ PUSING", "#5fd8e8"]
      }[z];
      el.gameZone.textContent = pumping ? "MENYIRAM… (^▽^)" : zoneInfo[0];
      el.gameZone.style.color = pumping ? "#5fd8e8" : zoneInfo[1];
      el.gameMoistNum.parentNode.style.color = zoneInfo[1];
      el.gameCombo.innerHTML = "Combo <b>×" + combo + "</b>" +
        (z === "ideal" && streak > 0 ? " · " + Math.floor(streak) + " dtk di zona" : "");
      el.meterMarker.style.left = moist + "%";
      el.healthFill.style.width = health + "%";
      el.healthFill.className = "health-fill" + (health <= 33 ? " low" : health <= 66 ? " mid" : "");
      el.healthPct.textContent = Math.round(health) + "%";
      el.gameStageLabel.textContent = "TAHAP: " + STAGES[stageOf()];
    }

    /* ----- gambar tanaman pixel ----- */
    function draw(now){
      var z = zoneOf();
      R(0, 0, 60, 35, "#050807");
      /* titik dot-matrix latar */
      g.fillStyle = "rgba(125,240,178,.07)";
      for (var dx = 1; dx < 60; dx += 2)
        for (var dy = 1; dy < 27; dy += 2)
          g.fillRect(dx * U, dy * U, 2, 2);
      /* bintang / kilau */
      P([[4,3],[12,2],[48,3],[55,6],[8,8],[52,11]], "rgba(255,244,216,.5)");

      var t = reduced ? 0 : now / 1000;

      if (eventKind === "sun"){
        R(49, 2, 6, 6, "#ffb340"); R(50, 3, 4, 4, "#f6cd63");
        P([[47,2],[56,2],[47,7],[56,7],[51,0],[52,0],[46,4],[57,4]], "#ffb340");
        if (!reduced) P([[20,6 + Math.floor(t * 2) % 2],[34,5 + Math.floor(t * 2 + 1) % 2],[42,8]], "rgba(255,179,64,.65)");
      } else if (eventKind === "rain"){
        R(6, 2, 16, 3, "#3a4a52"); R(9, 1, 10, 1, "#3a4a52");
        R(38, 2, 16, 3, "#3a4a52"); R(41, 1, 10, 1, "#3a4a52");
        for (var ri = 0; ri < 26; ri++){
          var rx = (ri * 7 + 3) % 58 + 1;
          var ry = reduced ? 8 + (ri % 14) : 6 + Math.floor((t * 14 + ri * 3) % 19);
          R(rx, ry, 1, 2, "#5fd8e8");
        }
      } else if (eventKind === "wind"){
        for (var wi = 0; wi < 5; wi++){
          var wx = reduced ? 6 + wi * 10 : Math.floor((t * 22 + wi * 17) % 64) - 4;
          R(wx, 4 + wi * 4, 6, 1, "rgba(95,216,232,.55)");
          R(wx + 2, 5 + wi * 4, 3, 1, "rgba(95,216,232,.35)");
        }
      } else {
        R(51, 2, 4, 4, "#ecb83e"); R(52, 3, 2, 2, "#f6cd63"); /* matahari kecil */
      }

      /* tanah */
      var soil = moist < 40 ? "#8a5a33" : moist > 60 ? "#3d2716" : "#5d3c20";
      R(0, 28, 60, 7, soil);
      R(0, 28, 60, 1, moist < 40 ? "#a87444" : "#2e1d0f");
      P([[5,31],[14,33],[45,32],[53,30],[24,33],[37,31]], "rgba(0,0,0,.35)");
      if (moist < 30) P([[8,29],[9,30],[10,30],[48,29],[49,30],[50,30]], "#2e1d0f"); /* tanah retak */
      if (moist > 70){ R(16, 27, 10, 1, "#5fd8e8"); R(36, 27, 9, 1, "#5fd8e8"); }   /* genangan */

      /* tanaman */
      var stemH = 5 + Math.round(growth / 100 * 11);
      var topY = 22 - stemH;
      var droop = health < 40 || z === "dry" ? 1 : 0;
      var leaf = z === "dry" ? "#a8a04a" : z === "wet" ? "#2a9d8f" : "#2fbf71";
      var leafHi = z === "dry" ? "#c9bd6a" : "#7df0b2";
      R(29, topY, 2, stemH, "#2fbf71");
      var pairs = 1 + Math.floor(growth / 22);
      for (var li = 0; li < pairs; li++){
        var ly = 21 - li * 3;
        if (ly <= topY) break;
        var len = 4 + Math.min(4, Math.floor(growth / 24));
        R(29 - len, ly + droop, len, 1, leaf);
        R(29 - len, ly + droop - 1, 2, 1, leafHi);
        R(31, ly - 1 + droop, len, 1, leaf);
        R(31 + len - 2, ly - 2 + droop, 2, 1, leafHi);
      }
      /* pucuk / bunga */
      if (growth >= 85){
        P([[28,topY-2],[31,topY-2],[27,topY-1],[32,topY-1],[28,topY],[31,topY]], "#ff8fab");
        R(29, topY - 1, 2, 1, "#f6cd63");
        P([[24,topY+2],[35,topY+2]], "#ff8fab");
      } else if (growth >= 60){
        P([[29,topY-1],[30,topY-1],[29,topY]], "#ff8fab");
      } else {
        R(27, topY - 1, 2, 1, leafHi); R(31, topY - 1, 2, 1, leafHi);
      }

      /* pot */
      R(20, 22, 20, 2, "#c96f4a"); R(20, 22, 20, 1, "#e08a5f");
      R(21, 24, 18, 2, "#b85c38");
      R(22, 26, 16, 2, "#a34e2e");
      R(23, 28, 14, 2, "#8f4226");
      R(22, 21, 16, 1, soil); /* permukaan tanah di pot */

      /* wajah di pot */
      var blink = !reduced && state !== "over" && (now % 3400) < 150;
      var face = z === "dry" ? "#ffb340" : z === "wet" ? "#5fd8e8" : "#fff4d8";
      if (state === "over"){
        P([[26,25],[28,27],[28,25],[26,27],[32,25],[34,27],[34,25],[32,27]], face); /* mata X X */
        P([[28,29],[29,28],[30,29],[31,28]], face);
      } else if (blink){
        P([[26,26],[27,26],[33,26],[34,26]], face);
        P([[28,28],[29,29],[30,29],[31,28]], face);
      } else if (pumping){
        P([[25,27],[26,26],[27,25],[28,26],[29,27]], face);   /* mata ^ ^ */
        P([[31,27],[32,26],[33,25],[34,26],[35,27]], face);
        R(28, 28, 4, 1, face); R(29, 29, 2, 1, "#ff8fab");
      } else if (z === "ideal"){
        P([[25,25],[26,26],[27,27],[26,28],[25,29]], face);   /* mata > < */
        P([[35,25],[34,26],[33,27],[34,28],[35,29]], face);
        P([[28,28],[29,29],[30,29],[31,28]], face);
        g.globalAlpha = 0.8; R(23, 28, 2, 1, "#ff8fab"); R(35, 28, 2, 1, "#ff8fab"); g.globalAlpha = 1;
      } else if (z === "dry"){
        P([[25,25],[26,25],[27,25],[26,26],[26,27]], face);   /* mata T T */
        P([[33,25],[34,25],[35,25],[34,26],[34,27]], face);
        var tear = reduced ? 28 : 28 + Math.floor((now / 240) % 2);
        R(26, tear, 1, 1, "#5fd8e8"); R(34, tear, 1, 1, "#5fd8e8");
        P([[28,29],[29,28],[30,28],[31,29]], face);
      } else {
        P([[25,25],[27,27],[27,25],[25,27],[33,25],[35,27],[35,25],[33,27]], face); /* mata X X pusing */
        P([[28,28],[29,29],[30,28],[31,29]], face);
      }

      /* sprinkler servo saat menyiram */
      if (pumping){
        R(29, 0, 2, 3, "#5fd8e8"); R(27, 3, 6, 1, "#ecb83e");
        for (var si = 0; si < 18; si++){
          var side = si % 2 === 0 ? -1 : 1;
          var prog = reduced ? (si % 6) / 6 : ((t * 1.6 + si / 18) % 1);
          var sx = 30 + side * Math.round(prog * 11);
          var sy = 4 + Math.round(prog * prog * 16);
          if (sy < 22) R(sx, sy, 1, 2, "#5fd8e8");
        }
      }
    }

    var lastTs = null;
    function loop(ts){
      if (lastTs === null) lastTs = ts;
      var dt = Math.min(0.05, (ts - lastTs) / 1000);
      lastTs = ts;
      if (state === "playing") update(dt);
      draw(ts);
      renderHud();
      requestAnimationFrame(loop);
    }
    renderHud();
    requestAnimationFrame(loop);
  })();

  /* ---------- asisten terminal ---------- */
  var panel = document.getElementById("assistantPanel");
  var openBtn = document.getElementById("assistantBtn");
  var log = document.getElementById("termLog");
  var greeted = false;
  function addMsg(who, text, cls){
    var div = document.createElement("div");
    div.className = "msg" + (cls ? " " + cls : "");
    var w = document.createElement("span");
    w.className = "who"; w.textContent = who + " ";
    div.appendChild(w);
    div.appendChild(document.createTextNode(text));
    log.appendChild(div);
    log.scrollTop = log.scrollHeight;
  }
  function answer(q){
    var s = q.toLowerCase();
    if (s.indexOf("status") > -1 || s.indexOf("cek") > -1 || s.indexOf("lembab") > -1){
      return "Kelembaban tanah sekarang " + Math.round(moisture) + "%. Pompa " +
        (pumping ? "sedang menyala, menyiram sampai 60%." : "mati") +
        (moisture < 40 ? " Tanah kering, penyiraman otomatis berjalan." :
         moisture > 60 ? " Tanah masih basah, pompa menunggu sampai kering." :
         " Kondisi tanah ideal di rentang 40–60%.");
    }
    if (s.indexOf("cara") > -1 || s.indexOf("kerja") > -1 || s.indexOf("alur") > -1){
      return "Sensor membaca tanah tiap 5 detik → ESP32 memutuskan (di bawah 40% pompa ON, di atas 60% atau >30 detik OFF) → pompa + servo 360° menyiram → telemetri tampil di dashboard tiap 10 detik.";
    }
    if (s.indexOf("biaya") > -1 || s.indexOf("harga") > -1 || s.indexOf("prototipe") > -1){
      return "Estimasi biaya prototipe satu unit sekitar Rp450–500 ribu: ESP32, sensor kapasitif, relay, pompa mini, servo 360°, selang, dan catu daya.";
    }
    if (s.indexOf("wifi") > -1 || s.indexOf("wi-fi") > -1 || s.indexOf("putus") > -1 || s.indexOf("offline") > -1){
      return "Kalau Wi-Fi putus, tanaman tetap disiram: logika ambang berjalan lokal di ESP32. Dashboard menampilkan data terakhir sampai koneksi pulih.";
    }
    if (s.indexOf("manual") > -1 || s.indexOf("siram") > -1){
      return "Bisa siram manual dari dashboard kapan saja. Proteksi maksimum 30 detik tetap berlaku supaya tidak kebanjiran.";
    }
    if (s.indexOf("ambang") > -1 || s.indexOf("40") > -1 || s.indexOf("60") > -1){
      return "Ambang default: pompa menyala saat kelembaban di bawah 40% dan berhenti di 60%. Keduanya bisa diubah di halaman Pengaturan.";
    }
    if (s.indexOf("servo") > -1){
      return "Servo 360° berputar selama pompa menyala, menggerakkan kepala penyiram agar air tersebar merata.";
    }
    if (s.indexOf("sensor") > -1){
      return "Sensornya kapasitif, membaca kelembaban tanah setiap 5 detik. Karena tanpa kontak logam langsung, sensornya awet dan tidak berkarat.";
    }
    if (s.indexOf("halo") > -1 || s.indexOf("hai") > -1 || s.indexOf("hello") > -1){
      return "Halo, Satrio! Tanya saja soal status tanaman, cara kerja, atau biaya prototipe Plantech.";
    }
    return "Saya asisten prototipe Plantech. Coba tanya: cek status, cara kerja, biaya prototipe, Wi-Fi putus, atau siram manual.";
  }
  function ask(q){
    addMsg("kamu>", q, "user");
    setTimeout(function(){ addMsg("plantech>", answer(q)); }, 260);
  }
  function togglePanel(open){
    panel.classList.toggle("open", open);
    openBtn.setAttribute("aria-expanded", open ? "true" : "false");
    if (open && !greeted){
      greeted = true;
      addMsg("plantech>", "Halo, Satrio! Saya Asisten Plantech. Mau cek status tanaman atau tanya cara kerjanya?");
    }
    if (open) document.getElementById("termInput").focus();
  }
  if (openBtn && panel) openBtn.addEventListener("click", function(){ togglePanel(!panel.classList.contains("open")); });
  var ac=document.getElementById("assistantClose"); if(ac) ac.addEventListener("click", function(){ togglePanel(false); });
  document.addEventListener("keydown", function(e){
    if (e.key === "Escape" && panel.classList.contains("open")) togglePanel(false);
  });
  document.querySelectorAll("[data-ask]").forEach(function(chip){
    chip.addEventListener("click", function(){
      var kind = chip.getAttribute("data-ask");
      ask(kind === "status" ? "Cek status tanaman" : kind === "cara" ? "Bagaimana cara kerjanya?" : "Berapa biaya prototipenya?");
    });
  });
  var tf=document.getElementById("termForm"); if(tf) tf.addEventListener("submit", function(e){
    e.preventDefault();
    var input = document.getElementById("termInput");
    var q = input.value.trim();
    if (!q) return;
    input.value = "";
    ask(q);
  });
})();

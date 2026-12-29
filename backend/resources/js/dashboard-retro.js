(function(){
  "use strict";

  var state = {
    moisture: 55,
    low: 40,
    high: 60,
    auto: true,
    pump: false,
    servo: false,
    pumpStartedAt: 0,
    cooldownUntil: 0,
    autoStartTimer: null
  };
  var settingsDirty = false;
  var pendingAuto = true;

  var $ = function(id){ return document.getElementById(id); };
  var screen = $("screen"), statusLine = $("statusLine"), percentNum = $("percentNum"),
      face = $("face"), metaMin = $("metaMin"), metaMax = $("metaMax"), metaAuto = $("metaAuto"),
      ledBar = $("ledBar"), toast = $("toast"),
      simSlider = $("simSlider"), simValue = $("simValue"),
      pumpCard = $("pumpCard"), pumpState = $("pumpState"), pumpTimer = $("pumpTimer"), pumpBtn = $("pumpBtn"),
      servoCard = $("servoCard"), servoState = $("servoState"), servoBtn = $("servoBtn"),
      logList = $("logList"),
      autoSwitch = $("autoSwitch"),
      lowSlider = $("lowSlider"), highSlider = $("highSlider"),
      lowValue = $("lowValue"), highValue = $("highValue"),
      setMsg = $("setMsg");

  /* LED bar: 20 segmen */
  var leds = [];
  for (var i = 0; i < 20; i++){
    var led = document.createElement("span");
    led.className = "led";
    ledBar.appendChild(led);
    leds.push(led);
  }

  function pad(n){ return (n < 10 ? "0" : "") + n; }
  function timeNow(){
    var d = new Date();
    return pad(d.getHours()) + ":" + pad(d.getMinutes()) + ":" + pad(d.getSeconds());
  }
  function watering(){ return state.pump && state.servo; }
  function condition(){
    if (watering()) return "watering";
    if (state.moisture < state.low) return "dry";
    if (state.moisture > state.high) return "wet";
    return "ideal";
  }

  /* ---------- toast ---------- */
  var toastTimer = null;
  function showToast(text){
    toast.textContent = text;
    toast.classList.add("show");
    clearTimeout(toastTimer);
    toastTimer = setTimeout(function(){ toast.classList.remove("show"); }, 2400);
  }

  /* ---------- log ---------- */
  function addLog(event, value, tone){
    var li = document.createElement("li");
    li.className = "log-row";
    var t = document.createElement("span"); t.className = "log-time"; t.textContent = timeNow();
    var e = document.createElement("span"); e.className = "log-event"; e.textContent = event;
    var v = document.createElement("span"); v.className = "log-val" + (tone ? " " + tone : ""); v.textContent = value;
    li.appendChild(t); li.appendChild(e); li.appendChild(v);
    logList.insertBefore(li, logList.firstChild);
    while (logList.children.length > 30) logList.removeChild(logList.lastChild);
  }

  /* ---------- render ---------- */
  function setFill(slider){
    var min = +slider.min, max = +slider.max, val = +slider.value;
    slider.style.setProperty("--fill", ((val - min) / (max - min) * 100) + "%");
  }

  var STATUS = {
    ideal:    "> TANAMAN SEHAT!",
    dry:      "> HAUS! BUTUH AIR!",
    wet:      "> KEBANJIRAN!",
    watering: "> MENYIRAM TANAMAN..."
  };
  var FACE_LABEL = {
    ideal: "Wajah pixel senang, mata chevron",
    dry: "Wajah pixel haus, mata T_T menangis",
    wet: "Wajah pixel pusing, mata spiral",
    watering: "Wajah pixel senang sedang disiram"
  };

  function render(){
    var m = Math.round(state.moisture);
    var cond = condition();
    screen.dataset.state = cond;
    statusLine.textContent = STATUS[cond];
    percentNum.textContent = m;
    face.setAttribute("aria-label", FACE_LABEL[cond]);

    metaMin.textContent = "MIN " + state.low + "%";
    metaMax.textContent = "MAX " + state.high + "%";
    metaAuto.textContent = state.auto ? "AUTO ON" : "AUTO OFF";
    metaAuto.classList.toggle("off", !state.auto);

    var lit = Math.round(state.moisture / 100 * 20);
    leds.forEach(function(led, idx){
      var pct = (idx + 1) / 20 * 100;
      var tone = pct <= state.low ? "amber" : (pct <= state.high ? "mint" : "cyan");
      led.className = "led" + (idx < lit ? " on " + tone : "");
    });

    if (document.activeElement !== simSlider) simSlider.value = m;
    simValue.textContent = m + "%";
    setFill(simSlider);

    pumpCard.classList.toggle("on", state.pump);
    pumpState.textContent = state.pump ? "MENYALA • MENYIRAM" : "MATI • SIAGA";
    pumpBtn.textContent = state.pump ? "MATIKAN POMPA" : "NYALAKAN POMPA";

    servoCard.classList.toggle("on", state.servo);
    servoState.textContent = state.servo ? "TERBUKA • 90°" : "TERTUTUP • 0°";
    servoBtn.textContent = state.servo ? "TUTUP KATUP" : "BUKA KATUP";

    if (!settingsDirty){
      pendingAuto = state.auto;
      autoSwitch.setAttribute("aria-checked", String(state.auto));
    }
  }

  /* ---------- pompa & servo ---------- */
  function startWatering(source){
    if (!state.pump){
      state.pump = true;
      state.pumpStartedAt = Date.now();
    }
    state.servo = true;
    addLog(source === "auto" ? "Siram otomatis dimulai" : "Penyiraman dimulai",
           Math.round(state.moisture) + "%", "cyan");
    render();
  }
  function stopWatering(reason, tone){
    var wasOn = state.pump || state.servo;
    state.pump = false;
    state.servo = false;
    pumpTimer.textContent = "Batas aman 30 detik";
    if (wasOn) addLog(reason, Math.round(state.moisture) + "%", tone || "mint");
    render();
  }
  function manualOverride(){
    if (state.auto){
      state.auto = false;
      showToast("MODE MANUAL AKTIF");
      addLog("Mode manual diambil alih", "AUTO OFF", "amber");
    }
    clearTimeout(state.autoStartTimer);
  }

  pumpBtn.addEventListener("click", function(){
    manualOverride();
    if (state.pump){
      state.pump = false;
      pumpTimer.textContent = "Batas aman 30 detik";
      addLog("Pompa dimatikan manual", Math.round(state.moisture) + "%", "coral");
      showToast("POMPA MATI");
    } else {
      state.pump = true;
      state.pumpStartedAt = Date.now();
      addLog("Pompa dinyalakan manual", Math.round(state.moisture) + "%", "cyan");
      showToast(state.servo ? "MENYIRAM..." : "POMPA ON • KATUP TERTUTUP!");
    }
    render();
  });

  servoBtn.addEventListener("click", function(){
    manualOverride();
    state.servo = !state.servo;
    addLog(state.servo ? "Katup servo dibuka" : "Katup servo ditutup",
           state.servo ? "90°" : "0°", state.servo ? "cyan" : "amber");
    showToast(state.servo ? (state.pump ? "MENYIRAM..." : "KATUP TERBUKA") : "KATUP TERTUTUP");
    render();
  });

  /* ---------- mode otomatis ---------- */
  function autoCheck(immediate){
    if (!state.auto) return;
    if (state.moisture < state.low && !watering() && Date.now() >= state.cooldownUntil){
      if (immediate){
        startWatering("auto");
        showToast("KERING • SIRAM OTOMATIS");
      } else if (!state.autoStartTimer){
        state.autoStartTimer = setTimeout(function(){
          state.autoStartTimer = null;
          if (state.auto && state.moisture < state.low && !watering()){
            startWatering("auto");
            showToast("KERING • SIRAM OTOMATIS");
          }
        }, 1100);
      }
    }
    if (watering() && state.moisture >= state.high){
      stopWatering("Target lembab tercapai", "mint");
      showToast("TARGET " + state.high + "% TERCAPAI • STOP");
    }
  }

  /* ---------- simulasi ---------- */
  simSlider.addEventListener("input", function(){
    state.moisture = +simSlider.value;
    render();
    autoCheck(false);
  });
  simSlider.addEventListener("change", function(){
    addLog("Sensor tanah diatur", Math.round(state.moisture) + "%",
           condition() === "dry" ? "amber" : condition() === "wet" ? "cyan" : "mint");
  });

  document.querySelectorAll(".preset").forEach(function(btn){
    btn.addEventListener("click", function(){
      state.moisture = +btn.dataset.preset;
      showToast("PRESET " + btn.dataset.name + " • " + btn.dataset.preset + "%");
      addLog("Preset " + btn.dataset.name.toLowerCase() + " dipilih", btn.dataset.preset + "%",
             btn.dataset.name === "KERING" ? "amber" : btn.dataset.name === "BASAH" ? "cyan" : "mint");
      if (state.auto && watering() && state.moisture >= state.high){
        stopWatering("Penyiraman dihentikan", "mint");
      }
      render();
      autoCheck(false);
    });
  });

  /* ---------- loop simulasi ---------- */
  setInterval(function(){
    var changed = false;
    if (watering()){
      state.moisture = Math.min(100, state.moisture + 0.85);
      changed = true;
    } else if (!state.pump){
      state.moisture = Math.max(0, state.moisture - 0.015);
      changed = true;
    }

    if (state.pump){
      var elapsed = Math.floor((Date.now() - state.pumpStartedAt) / 1000);
      pumpTimer.textContent = "Berjalan " + pad(Math.floor(elapsed / 60)) + ":" + pad(elapsed % 60) + " / maks 00:30";
      if (elapsed >= 30){
        state.cooldownUntil = Date.now() + 15000;
        stopWatering("Batas pompa 30 detik", "coral");
        showToast("BATAS POMPA 30 DETIK • STOP");
        changed = false;
      }
    }

    if (changed) render();
    autoCheck(true);
  }, 500);

  /* ---------- jam & kedip ---------- */
  function tickClock(){ $("clock").textContent = timeNow(); }
  tickClock();
  setInterval(tickClock, 1000);

  setInterval(function(){
    face.classList.add("blink");
    setTimeout(function(){ face.classList.remove("blink"); }, 150);
  }, 3800);

  /* ---------- tab ---------- */
  var tabs = document.querySelectorAll(".tab");
  tabs.forEach(function(tab){
    tab.addEventListener("click", function(){
      tabs.forEach(function(t){
        var active = t === tab;
        t.setAttribute("aria-selected", String(active));
        $(t.getAttribute("aria-controls")).hidden = !active;
      });
    });
  });

  /* ---------- setelan ---------- */
  autoSwitch.addEventListener("click", function(){
    pendingAuto = !pendingAuto;
    settingsDirty = true;
    autoSwitch.setAttribute("aria-checked", String(pendingAuto));
    setMsg.textContent = "";
    setMsg.className = "set-msg";
  });
  function syncSettingLabels(){
    lowValue.textContent = lowSlider.value + "%";
    highValue.textContent = highSlider.value + "%";
    setFill(lowSlider); setFill(highSlider);
    settingsDirty = true;
  }
  lowSlider.addEventListener("input", syncSettingLabels);
  highSlider.addEventListener("input", syncSettingLabels);

  $("saveBtn").addEventListener("click", function(){
    var low = +lowSlider.value, high = +highSlider.value;
    if (low >= high - 4){
      setMsg.textContent = "Batas kering harus di bawah batas basah!";
      setMsg.className = "set-msg err";
      return;
    }
    state.low = low;
    state.high = high;
    state.auto = pendingAuto;
    settingsDirty = false;
    setMsg.textContent = "Pengaturan tersimpan ✓";
    setMsg.className = "set-msg ok";
    addLog("Pengaturan diperbarui", low + "%–" + high + "%", "mint");
    render();
    autoCheck(false);
  });
  setFill(lowSlider); setFill(highSlider);

  /* ---------- asisten ---------- */
  var chat = $("chatPanel"), chatBody = $("chatBody"), assistantBtn = $("assistantBtn");
  function toggleChat(open){
    chat.classList.toggle("open", open);
    chat.setAttribute("aria-hidden", String(!open));
    if (open) chat.removeAttribute("inert"); else chat.setAttribute("inert", "");
    assistantBtn.setAttribute("aria-expanded", String(open));
  }
  assistantBtn.addEventListener("click", function(){
    toggleChat(!chat.classList.contains("open"));
  });
  $("chatClose").addEventListener("click", function(){ toggleChat(false); });

  function addMsg(text, who){
    var div = document.createElement("div");
    div.className = "msg " + who;
    div.innerHTML = text;
    chatBody.appendChild(div);
    chatBody.scrollTop = chatBody.scrollHeight;
  }
  function conditionWord(){
    var c = condition();
    return c === "dry" ? "kering, tanaman haus" :
           c === "wet" ? "terlalu basah, kebanjiran" :
           c === "watering" ? "sedang disiram" : "ideal, tanaman sehat";
  }

  $("askStatus").addEventListener("click", function(){
    addMsg("&gt; CEK STATUS", "me");
    setTimeout(function(){
      addMsg("Kelembaban tanah <b>" + Math.round(state.moisture) + "%</b> — " + conditionWord() + ". " +
             "Pompa <b>" + (state.pump ? "menyala" : "mati") + "</b>, katup servo <b>" +
             (state.servo ? "terbuka" : "tertutup") + "</b>, mode otomatis <b>" +
             (state.auto ? "aktif" : "nonaktif") + "</b> (siram di bawah " + state.low +
             "%, berhenti di " + state.high + "%).", "bot");
    }, 350);
  });

  $("askWater").addEventListener("click", function(){
    addMsg("&gt; SARAN AIR", "me");
    setTimeout(function(){
      var c = condition(), text;
      if (c === "watering"){
        text = "Penyiraman sedang berjalan. Tunggu sampai kelembaban mencapai <b>" + state.high +
               "%</b>, pompa akan berhenti sendiri (maks 30 detik).";
      } else if (c === "dry"){
        text = state.auto
          ? "Tanah di bawah <b>" + state.low + "%</b> — mode otomatis akan menyiram sebentar lagi. Tidak perlu tindakan manual."
          : "Tanah kering di bawah <b>" + state.low + "%</b> dan mode otomatis nonaktif. Nyalakan pompa lalu buka katup, atau aktifkan mode otomatis di tab Setelan.";
      } else if (c === "wet"){
        text = "Tanah sudah di atas <b>" + state.high + "%</b>, jangan disiram dulu. Biarkan mengering alami sampai kembali ke zona ideal " +
               state.low + "–" + state.high + "%.";
      } else {
        text = "Kelembaban <b>" + Math.round(state.moisture) + "%</b> masih di zona ideal " +
               state.low + "–" + state.high + "%. Belum perlu disiram, cukup pantau saja.";
      }
      addMsg(text, "bot");
    }, 350);
  });

  /* ---------- awal ---------- */
  addLog("Mode otomatis aktif", state.low + "%–" + state.high + "%", "mint");
  addLog("Sensor tanah terhubung", Math.round(state.moisture) + "%", "mint");
  addLog("Sistem Plantech online", "ESP32", "cyan");
  render();
})();

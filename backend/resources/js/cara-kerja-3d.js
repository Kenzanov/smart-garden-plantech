// Fungsi pembingkaian murni: hitung jarak kamera agar sebuah bola dengan `radius`
// muat di bingkai pada `fovDeg` dan `aspek`, dikali `margin`. Tanpa referensi DOM,
// sehingga dapat diuji dengan `node --test` tanpa browser.
export function hitungJarak({ radius, fovDeg, aspek, margin = 1.15 }) {
    const vFov = fovDeg * Math.PI / 180;
    const jarakVertikal = radius / Math.sin(vFov / 2);
    const hFov = 2 * Math.atan(Math.tan(vFov / 2) * aspek);
    const jarakHorizontal = radius / Math.sin(hFov / 2);
    return Math.max(jarakVertikal, jarakHorizontal) * margin;
}

const DIMENSI = {
    alas: { radius: 3.4, tinggi: 0.18 },
    pot: {
        posisi: [-1.15, 0.18, 0.15],
        radiusAtas: 1.02,
        radiusBawah: 0.78,
        tinggi: 1.05,
        bibirRadius: 1.1,
        bibirTinggi: 0.16,
        tanahRadius: 0.92,
        tanahTinggi: 0.1,
        tanahY: 1.0,
    },
    tanaman: {
        batangTinggi: 0.85,
        daun: [
            { posisi: [0, 1.35, 0], radius: 0.36 },
            { posisi: [0.28, 1.12, 0.12], radius: 0.27 },
            { posisi: [-0.27, 1.15, -0.1], radius: 0.25 },
            { posisi: [0.05, 1.05, 0.3], radius: 0.22 },
        ],
        kerucut: [
            { posisi: [0.38, 0.95, -0.18], tinggi: 0.55, miring: 0.7 },
            { posisi: [-0.4, 0.9, 0.2], tinggi: 0.48, miring: -0.65 },
        ],
    },
    sensor: {
        posisi: [0.55, 0.62, 0.38],
        lebar: 0.1,
        tinggi: 1.5,
        dalam: 0.44,
        cincin: [0.2, 0.34, 0.48],
        cincinY: 1.48,
    },
    esp32: {
        posisi: [1.2, 0.24, 1.05],
        rotasiY: -0.35,
        papan: [1.55, 0.1, 1.0],
        chip: [0.58, 0.09, 0.58],
        pinJumlah: 8,
        pinLentik: 0.38,
    },
    pompa: {
        posisi: [2.05, 0.55, 0.35],
        rotasiY: 0.5,
        radius: 0.34,
        panjang: 0.95,
    },
    servo: {
        tiangPosisi: [-2.05, 0.18, -0.55],
        tiangTinggi: 2.7,
        kepalaPosisi: [-1.15, 2.78, 0.15],
        kepalaRadius: 0.24,
        noselTinggi: 0.34,
    },
    selang: {
        radius: 0.065,
        titik: [
            [1.9, 0.95, 0.25],
            [1.25, 1.95, -0.35],
            [0.15, 2.55, -0.45],
            [-0.95, 2.88, 0.05],
        ],
    },
    tetesan: {
        jumlah: 26,
        radiusSebar: 0.55,
        skala: [0.055, 0.11, 0.055],
    },
    layar: {
        posisi: [2.45, 1.75, -1.25],
        rotasiY: -0.42,
        lebar: 2.3,
        tinggi: 1.5,
        tiangTinggi: 1.15,
    },
    kamera: {
        fov: 40,
        azimutMin: -0.2,
        azimutMaks: 1.6,
        polarMin: 0.85,
        polarMaks: 1.45,
    },
    labelPosisi: [
        [0.55, 1.6, 0.38],
        [1.2, 0.7, 1.05],
        [2.05, 0.9, 0.35],
        [-1.15, 2.9, 0.15],
        [2.45, 2.6, -1.25],
    ],
};

const LANGKAH = [
    {
        judul: 'Sensor Membaca Tanah',
        keterangan: 'Sensor kelembaban kapasitif membaca kadar air tanah, lalu nilainya diteruskan ke ESP32.',
    },
    {
        judul: 'ESP32 Memutuskan',
        keterangan: 'ESP32 membandingkan kelembaban dengan ambang bawah dan atas untuk memutuskan pompa menyala atau mati.',
    },
    {
        judul: 'Pompa + Servo Menyiram',
        keterangan: 'Pompa menyala dan kepala penyiram berservo berputar agar air tersebar merata ke seluruh area pot.',
    },
    {
        judul: 'Data Tampil di Dashboard',
        keterangan: 'Data telemetri tampil di dashboard sebagai grafik kelembaban dan status perangkat.',
    },
];

const WARNA = {
    forest: 0x07503f,
    bone: 0xf1efdf,
    sage: 0xe6ecd5,
    sky: 0xb2cee7,
    skyTua: 0x8fb4d9,
    peach: 0xfceace,
    moss: 0xc3cda7,
    terakota: 0xb4664a,
    terakotaTua: 0x9d5638,
    tanah: 0x6e4b30,
    daun: 0x4a7c59,
    daunMuda: 0x6f9a72,
    papan: 0x0a5c46,
    grafit: 0x353535,
    perak: 0x9aa5a0,
};

const root = typeof document !== 'undefined' ? document.getElementById('cara-kerja-3d') : null;

if (root) {
    const canvas = root.querySelector('[data-cara-kerja-canvas]');
    const canvasWrap = root.querySelector('[data-cara-kerja-canvas-wrap]');
    const fallback = root.querySelector('[data-cara-kerja-fallback]');
    const caption = root.querySelector('[data-cara-kerja-caption]');
    const toggleButton = root.querySelector('[data-cara-kerja-toggle]');
    const stepButtons = [...document.querySelectorAll('[data-cara-kerja-step]')];

    const motionQuery = window.matchMedia('(prefers-reduced-motion: reduce)');
    let reducedMotion = motionQuery.matches;
    let activeStep = 0;
    let paused = reducedMotion;
    let autoTimer = null;
    let autoActive = false;
    let sceneApi = null;
    let fallbackStage = null;
    let fallbackError = null;
    let tickErrors = 0;
    const TICK_ERROR_LIMIT = 5;

    const fallbackCauseEl = document.createElement('p');
    fallbackCauseEl.style.cssText = 'color:#b00020;font-weight:600;font-size:13px;text-align:center;max-width:28ch;';
    const fallbackRetryEl = document.createElement('button');
    fallbackRetryEl.type = 'button';
    fallbackRetryEl.textContent = 'Coba lagi';
    fallbackRetryEl.style.cssText = 'padding:6px 14px;font-size:13px;cursor:pointer;border:1px solid #b00020;background:#fff;color:#b00020;border-radius:8px;';
    fallbackRetryEl.addEventListener('click', () => {
        fallbackStage = null;
        fallbackError = null;
        if (fallback) { fallback.classList.add('hidden'); fallback.setAttribute('hidden', ''); }
        if (canvas) canvas.classList.remove('hidden');
        if (toggleButton) { toggleButton.classList.remove('hidden'); toggleButton.removeAttribute('hidden'); }
        if (sceneApi) { sceneApi.dispose(); sceneApi = null; }
        autoActive = false;
        loadScene();
    });
    const fallbackDebugEl = document.createElement('p');
    fallbackDebugEl.style.cssText = 'color:#666;font-size:11px;text-align:center;max-width:40ch;white-space:pre-wrap;opacity:0.8;';
    fallbackDebugEl.hidden = true;

    const renderFallbackUi = () => {
        if (!fallback) return;
        const hasCause = fallbackStage || fallbackError;
        fallbackCauseEl.textContent = fallbackStage
            ? `Gagal ${fallbackStage.replace(/-/g, ' ')}.`
            : '';
        fallbackCauseEl.hidden = !hasCause;
        fallbackDebugEl.textContent = fallbackError ? String(fallbackError) : '';
        fallbackDebugEl.hidden = !debug3d || !fallbackError;
        fallbackRetryEl.hidden = !hasCause;
        [fallbackCauseEl, fallbackRetryEl, fallbackDebugEl].forEach((el) => {
            if (el.parentNode !== fallback) fallback.appendChild(el);
        });
    };

    const showFallback = (stage, error) => {
        fallbackStage = stage;
        fallbackError = error;
        if (error) {
            console.error(`Cara Kerja 3D [${stage}]:`, error);
        }
        autoActive = true;
        if (fallback) { fallback.classList.remove('hidden'); fallback.removeAttribute('hidden'); }
        if (canvas) canvas.classList.add('hidden');
        if (toggleButton) { toggleButton.classList.add('hidden'); toggleButton.setAttribute('hidden', ''); }
        renderFallbackUi();
        scheduleAuto();
    };

    const hideFallback = () => {
        fallbackStage = null;
        fallbackError = null;
        if (fallback) { fallback.classList.add('hidden'); fallback.setAttribute('hidden', ''); }
        if (canvas) canvas.classList.remove('hidden');
        if (toggleButton) { toggleButton.classList.remove('hidden'); toggleButton.removeAttribute('hidden'); }
        renderFallbackUi();
    };

    const updateToggleUi = () => {
        if (!toggleButton) return;
        toggleButton.textContent = paused ? 'Putar animasi' : 'Jeda animasi';
        toggleButton.setAttribute('aria-pressed', paused ? 'true' : 'false');
    };

    const scheduleAuto = () => {
        window.clearTimeout(autoTimer);
        autoTimer = null;
        if (!autoActive || paused || reducedMotion || document.hidden) return;
        autoTimer = window.setTimeout(() => setStep((activeStep + 1) % LANGKAH.length), 5000);
    };

    function setStep(index, fromUser = false) {
        activeStep = ((index % LANGKAH.length) + LANGKAH.length) % LANGKAH.length;

        stepButtons.forEach((button, i) => {
            const isActive = i === activeStep;
            if (isActive) button.setAttribute('aria-current', 'step');
            else button.removeAttribute('aria-current');
            button.classList.toggle('border-forest-ink', isActive);
            button.classList.toggle('border-moss', !isActive);
        });

        if (caption) {
            caption.textContent = `Langkah ${activeStep + 1} — ${LANGKAH[activeStep].judul}. ${LANGKAH[activeStep].keterangan}`;
        }

        if (sceneApi) sceneApi.focusStep(activeStep);

        scheduleAuto();
    }

    stepButtons.forEach((button, i) => button.addEventListener('click', () => setStep(i, true)));

    if (toggleButton) {
        toggleButton.addEventListener('click', () => {
            paused = !paused;
            updateToggleUi();
            if (sceneApi) sceneApi.setPaused(paused);
            scheduleAuto();
        });
    }

    document.addEventListener('visibilitychange', () => {
        if (document.hidden) {
            window.clearTimeout(autoTimer);
            autoTimer = null;
        } else {
            scheduleAuto();
            if (sceneApi) sceneApi.onVisible();
        }
    });

    const onMotionChange = (event) => {
        reducedMotion = event.matches;
        if (reducedMotion) {
            paused = true;
            updateToggleUi();
            if (sceneApi) sceneApi.setPaused(true);
        }
        scheduleAuto();
    };

    if (typeof motionQuery.addEventListener === 'function') {
        motionQuery.addEventListener('change', onMotionChange);
    }

    updateToggleUi();
    setStep(0);

    const debug3d = typeof location !== 'undefined' && location.search.includes('debug3d=1');

    const loadScene = async () => {
        try {
            const THREE = await import('three');
            try {
                initScene(THREE);
            } catch (error) {
                showFallback('build-scene', error);
            }
        } catch (error) {
            showFallback('import-three', error);
        }
    };

    const lazyObserver = new IntersectionObserver(
        (entries) => { if (entries.some(e => e.isIntersecting)) { lazyObserver.disconnect(); loadScene(); } },
        { rootMargin: '240px 0px', threshold: 0 },
    );
    lazyObserver.observe(root);

    function initScene(THREE) {
        let renderer;
        try {
            if (!canvas || !window.WebGLRenderingContext) throw new Error('WebGL tidak tersedia');
            renderer = new THREE.WebGLRenderer({
                canvas,
                alpha: true,
                antialias: true,
                powerPreference: 'high-performance',
            });
        } catch (error) {
            showFallback('webgl-context', error);
            return;
        }

        renderer.outputColorSpace = THREE.SRGBColorSpace;
        renderer.toneMapping = THREE.ACESFilmicToneMapping;
        renderer.toneMappingExposure = 1.0;
        renderer.shadowMap.enabled = true;
        renderer.shadowMap.type = THREE.PCFShadowMap;

        const scene = new THREE.Scene();
        const camera = new THREE.PerspectiveCamera(DIMENSI.kamera.fov, 1, 0.1, 100);

        scene.add(new THREE.HemisphereLight(WARNA.bone, WARNA.moss, 0.9));

        const dirLight = new THREE.DirectionalLight(0xffffff, 1.8);
        dirLight.position.set(6, 10, 5);
        dirLight.castShadow = true;
        dirLight.shadow.mapSize.width = 2048;
        dirLight.shadow.mapSize.height = 2048;
        dirLight.shadow.camera.near = 0.5;
        dirLight.shadow.camera.far = 25;
        dirLight.shadow.camera.left = -7;
        dirLight.shadow.camera.right = 7;
        dirLight.shadow.camera.top = 7;
        dirLight.shadow.camera.bottom = -7;
        dirLight.shadow.bias = -0.0005;
        dirLight.shadow.normalBias = 0.02;
        dirLight.shadow.radius = 4;
        dirLight.shadow.blurSamples = 8;
        scene.add(dirLight);

        const fillLight = new THREE.DirectionalLight(0xffffff, 0.6);
        fillLight.position.set(-5, 6, -4);
        scene.add(fillLight);

        scene.add(new THREE.AmbientLight(0xffffff, 0.25));

        const gradientData = new Uint8Array([110, 170, 220, 255]);
        const gradientMap = new THREE.DataTexture(gradientData, gradientData.length, 1, THREE.RedFormat);
        gradientMap.minFilter = THREE.NearestFilter;
        gradientMap.magFilter = THREE.NearestFilter;
        gradientMap.generateMipmaps = false;
        gradientMap.needsUpdate = true;

        const stepMaterials = LANGKAH.map(() => []);
        const toon = (color, stepIndex = -1, options = {}) => {
            const material = new THREE.MeshToonMaterial({ color, gradientMap, ...options });
            if (stepIndex >= 0) {
                material.emissive = new THREE.Color(WARNA.forest);
                material.emissiveIntensity = 0;
                stepMaterials[stepIndex].push(material);
            }
            return material;
        };

        const cube = (material, size, castShadow = false, receiveShadow = false) => {
            const mesh = new THREE.Mesh(new THREE.BoxGeometry(size[0], size[1], size[2]), material);
            mesh.castShadow = castShadow;
            mesh.receiveShadow = receiveShadow;
            return mesh;
        };

        const cylinder = (material, radiusTop, radiusBottom, height, radialSegments, castShadow = false, receiveShadow = false) => {
            const mesh = new THREE.Mesh(new THREE.CylinderGeometry(radiusTop, radiusBottom, height, radialSegments), material);
            mesh.castShadow = castShadow;
            mesh.receiveShadow = receiveShadow;
            return mesh;
        };

        const world = new THREE.Group();
        scene.add(world);

        const shadowPlaneGeo = new THREE.PlaneGeometry(12, 12);
        const shadowMaterial = new THREE.ShadowMaterial({ opacity: 0.18 });
        const shadowPlane = new THREE.Mesh(shadowPlaneGeo, shadowMaterial);
        shadowPlane.rotation.x = -Math.PI / 2;
        shadowPlane.position.y = DIMENSI.alas.tinggi;
        shadowPlane.receiveShadow = true;
        world.add(shadowPlane);

        const alas = cylinder(toon(WARNA.sage), DIMENSI.alas.radius, DIMENSI.alas.radius, DIMENSI.alas.tinggi, 48, false, true);
        alas.position.y = DIMENSI.alas.tinggi / 2;
        world.add(alas);

        const bibirAlas = new THREE.Mesh(
            new THREE.TorusGeometry(DIMENSI.alas.radius, 0.045, 8, 48),
            toon(WARNA.moss),
        );
        bibirAlas.rotation.x = Math.PI / 2;
        bibirAlas.position.y = DIMENSI.alas.tinggi;
        world.add(bibirAlas);

        const potGroup = new THREE.Group();
        potGroup.position.set(...DIMENSI.pot.posisi);
        world.add(potGroup);

        const badanPot = cylinder(toon(WARNA.terakota), DIMENSI.pot.radiusAtas, DIMENSI.pot.radiusBawah, DIMENSI.pot.tinggi, 48, true, true);
        badanPot.position.y = DIMENSI.pot.tinggi / 2;
        potGroup.add(badanPot);

        const bibirPot = cylinder(toon(WARNA.terakotaTua), DIMENSI.pot.bibirRadius, DIMENSI.pot.bibirRadius, DIMENSI.pot.bibirTinggi, 48, false, false);
        bibirPot.position.y = DIMENSI.pot.tinggi;
        potGroup.add(bibirPot);

        const tanah = cylinder(toon(WARNA.tanah), DIMENSI.pot.tanahRadius, DIMENSI.pot.tanahRadius, DIMENSI.pot.tanahTinggi, 48, false, true);
        tanah.position.y = DIMENSI.pot.tanahY;
        potGroup.add(tanah);

        const plantGroup = new THREE.Group();
        plantGroup.position.y = DIMENSI.pot.tanahY;
        potGroup.add(plantGroup);

        const batang = cylinder(toon(WARNA.daun), 0.045, 0.065, DIMENSI.tanaman.batangTinggi, 8, false, false);
        batang.position.y = DIMENSI.tanaman.batangTinggi / 2;
        plantGroup.add(batang);

        DIMENSI.tanaman.daun.forEach((daun, i) => {
            const bola = new THREE.Mesh(new THREE.IcosahedronGeometry(daun.radius, 0), toon(i % 2 === 0 ? WARNA.daun : WARNA.daunMuda, -1));
            bola.position.set(...daun.posisi);
            plantGroup.add(bola);
        });

        DIMENSI.tanaman.kerucut.forEach((kerucut) => {
            const daunKerucut = new THREE.Mesh(new THREE.ConeGeometry(0.16, kerucut.tinggi, 6), toon(WARNA.daunMuda, -1));
            daunKerucut.position.set(...kerucut.posisi);
            daunKerucut.rotation.z = kerucut.miring;
            plantGroup.add(daunKerucut);
        });

        const sensorGroup = new THREE.Group();
        sensorGroup.position.set(...DIMENSI.sensor.posisi);
        potGroup.add(sensorGroup);

        const probSensor = cube(toon(WARNA.skyTua, 0), [DIMENSI.sensor.lebar, DIMENSI.sensor.tinggi, DIMENSI.sensor.dalam], false, false);
        sensorGroup.add(probSensor);

        const kepalaSensor = cube(toon(WARNA.forest, 0), [0.2, 0.22, 0.5], false, false);
        kepalaSensor.position.y = DIMENSI.sensor.tinggi / 2 + 0.08;
        sensorGroup.add(kepalaSensor);

        const lampSensor = new THREE.Mesh(new THREE.SphereGeometry(0.07, 10, 8), toon(WARNA.peach, 0));
        lampSensor.position.set(0, DIMENSI.sensor.tinggi / 2 + 0.24, 0);
        sensorGroup.add(lampSensor);

        const ringMaterials = [];
        const rings = DIMENSI.sensor.cincin.map((radius, i) => {
            const material = new THREE.MeshBasicMaterial({ color: WARNA.forest, transparent: true, opacity: 0.75 });
            ringMaterials.push(material);
            const ring = new THREE.Mesh(new THREE.TorusGeometry(radius, 0.02, 8, 40), material);
            ring.rotation.x = Math.PI / 2;
            ring.position.y = DIMENSI.sensor.cincinY + i * 0.02;
            ring.userData.offset = i / DIMENSI.sensor.cincin.length;
            sensorGroup.add(ring);
            return ring;
        });

        const espGroup = new THREE.Group();
        espGroup.position.set(...DIMENSI.esp32.posisi);
        espGroup.rotation.y = DIMENSI.esp32.rotasiY;
        world.add(espGroup);

        const papan = cube(toon(WARNA.papan, 1), DIMENSI.esp32.papan, true, true);
        espGroup.add(papan);

        const chip = cube(toon(WARNA.grafit, 1), DIMENSI.esp32.chip, false, false);
        chip.position.y = DIMENSI.esp32.papan[1] / 2 + DIMENSI.esp32.chip[1] / 2;
        espGroup.add(chip);

        const pinGeometry = new THREE.BoxGeometry(0.09, 0.07, 0.18);
        const pinMaterial = toon(WARNA.perak, 1);
        for (let i = 0; i < DIMENSI.esp32.pinJumlah; i++) {
            const x = -DIMENSI.esp32.pinLentik + (i * DIMENSI.esp32.pinLentik * 2) / (DIMENSI.esp32.pinJumlah - 1);
            [-1, 1].forEach((sisi) => {
                const pin = new THREE.Mesh(pinGeometry, pinMaterial);
                pin.position.set(x, 0, sisi * (DIMENSI.esp32.papan[2] / 2 + 0.08));
                espGroup.add(pin);
            });
        }

        const antena = cube(toon(WARNA.moss, 1), [0.42, 0.04, 0.3], false, false);
        antena.position.set(-0.48, DIMENSI.esp32.papan[1] / 2 + 0.03, 0);
        espGroup.add(antena);

        const ledMaterial = new THREE.MeshToonMaterial({ color: WARNA.peach, gradientMap, emissive: new THREE.Color(WARNA.peach), emissiveIntensity: 0.4 });
        const led = cube(ledMaterial, [0.14, 0.08, 0.14], false, false);
        led.position.set(0.55, DIMENSI.esp32.papan[1] / 2 + 0.05, 0.32);
        espGroup.add(led);

        const pumpGroup = new THREE.Group();
        pumpGroup.position.set(...DIMENSI.pompa.posisi);
        pumpGroup.rotation.y = DIMENSI.pompa.rotasiY;
        world.add(pumpGroup);

        const badanPompa = cylinder(toon(WARNA.sky, 2), DIMENSI.pompa.radius, DIMENSI.pompa.radius, DIMENSI.pompa.panjang, 48, true, true);
        badanPompa.rotation.z = Math.PI / 2;
        pumpGroup.add(badanPompa);

        const tutupPompa = cylinder(toon(WARNA.forest, 2), 0.2, 0.2, 0.18, 32, false, false);
        tutupPompa.position.y = DIMENSI.pompa.radius + 0.06;
        pumpGroup.add(tutupPompa);

        [-0.3, 0.3].forEach((x) => {
            const kaki = cube(toon(WARNA.moss, 2), [0.18, 0.3, 0.3], false, false);
            kaki.position.set(x, -DIMENSI.pompa.radius + 0.05, 0);
            pumpGroup.add(kaki);
        });

        const tiangGroup = new THREE.Group();
        tiangGroup.position.set(...DIMENSI.servo.tiangPosisi);
        world.add(tiangGroup);

        const tiang = cylinder(toon(WARNA.moss, 2), 0.07, 0.07, DIMENSI.servo.tiangTinggi, 16, false, false);
        tiang.position.y = DIMENSI.servo.tiangTinggi / 2;
        tiangGroup.add(tiang);

        const servoBox = cube(toon(WARNA.forest, 2), [0.42, 0.3, 0.42], false, false);
        servoBox.position.y = DIMENSI.servo.tiangTinggi - 0.1;
        tiangGroup.add(servoBox);

        const titikKepala = new THREE.Vector3(...DIMENSI.servo.kepalaPosisi);
        const titikTiangAtas = new THREE.Vector3(DIMENSI.servo.tiangPosisi[0], DIMENSI.servo.tiangPosisi[1] + DIMENSI.servo.tiangTinggi - 0.05, DIMENSI.servo.tiangPosisi[2]);
        const arahLengan = titikKepala.clone().sub(titikTiangAtas);
        const lengan = cylinder(toon(WARNA.moss, 2), 0.055, 0.055, arahLengan.length(), 16, false, false);
        lengan.position.copy(titikTiangAtas).add(arahLengan.clone().multiplyScalar(0.5));
        lengan.quaternion.setFromUnitVectors(new THREE.Vector3(0, 1, 0), arahLengan.clone().normalize());
        world.add(lengan);

        const headGroup = new THREE.Group();
        headGroup.position.copy(titikKepala);
        world.add(headGroup);

        const piringanKepala = cylinder(toon(WARNA.peach, 2), DIMENSI.servo.kepalaRadius, DIMENSI.servo.kepalaRadius, 0.14, 32, false, false);
        headGroup.add(piringanKepala);

        const nosel = new THREE.Mesh(new THREE.ConeGeometry(0.2, DIMENSI.servo.noselTinggi, 24), toon(WARNA.forest, 2));
        nosel.rotation.x = Math.PI;
        nosel.position.y = -DIMENSI.servo.noselTinggi / 2 - 0.05;
        headGroup.add(nosel);

        const hoseCurve = new THREE.CatmullRomCurve3(DIMENSI.selang.titik.map(t => new THREE.Vector3(...t)));
        const selang = new THREE.Mesh(new THREE.TubeGeometry(hoseCurve, 64, DIMENSI.selang.radius, 16), toon(WARNA.grafit, 2));
        world.add(selang);

        const dropGeometry = new THREE.SphereGeometry(1, 8, 6);
        const dropMaterial = new THREE.MeshLambertMaterial({ color: WARNA.sky, emissive: WARNA.sky, emissiveIntensity: 0.25, transparent: true, opacity: 0.9 });
        const drops = new THREE.InstancedMesh(dropGeometry, dropMaterial, DIMENSI.tetesan.jumlah);
        drops.instanceMatrix.setUsage(THREE.DynamicDrawUsage);
        drops.castShadow = false;
        drops.receiveShadow = false;
        world.add(drops);

        const dropOffsets = Array.from({ length: DIMENSI.tetesan.jumlah }, (_, i) => {
            const sudut = (i / DIMENSI.tetesan.jumlah) * Math.PI * 2;
            const radius = DIMENSI.tetesan.radiusSebar * (0.25 + 0.75 * ((i * 37) % 10) / 9);
            return { x: Math.cos(sudut) * radius, z: Math.sin(sudut) * radius, fase: ((i * 29) % 20) / 20 };
        });

        const dummy = new THREE.Object3D();
        {
            const atasY = DIMENSI.servo.kepalaPosisi[1] - DIMENSI.servo.noselTinggi - 0.15;
            const bawahY = DIMENSI.pot.posisi[1] + DIMENSI.pot.tanahY + DIMENSI.pot.tanahTinggi / 2;
            dropOffsets.forEach((offset, i) => {
                dummy.position.set(DIMENSI.servo.kepalaPosisi[0] + offset.x, atasY + (bawahY - atasY) * offset.fase, DIMENSI.servo.kepalaPosisi[2] + offset.z);
                dummy.scale.set(...DIMENSI.tetesan.skala);
                dummy.rotation.set(0, 0, 0);
                dummy.updateMatrix();
                drops.setMatrixAt(i, dummy.matrix);
            });
            drops.instanceMatrix.needsUpdate = true;
        }

        const screenTexture = createDashboardTexture(THREE, renderer);

        const screenGroup = new THREE.Group();
        screenGroup.position.set(...DIMENSI.layar.posisi);
        screenGroup.rotation.y = DIMENSI.layar.rotasiY;
        world.add(screenGroup);

        const tiangLayar = cylinder(toon(WARNA.moss, 3), 0.06, 0.06, DIMENSI.layar.tiangTinggi, 16, false, false);
        tiangLayar.position.y = -DIMENSI.layar.tinggi / 2 - DIMENSI.layar.tiangTinggi / 2 + 0.15;
        screenGroup.add(tiangLayar);

        const kakiLayar = cube(toon(WARNA.forest, 3), [0.7, 0.09, 0.42], false, false);
        kakiLayar.position.y = -DIMENSI.layar.tinggi / 2 - DIMENSI.layar.tiangTinggi + 0.2;
        screenGroup.add(kakiLayar);

        const bingkaiLayar = cube(toon(WARNA.forest, 3), [DIMENSI.layar.lebar + 0.12, DIMENSI.layar.tinggi + 0.12, 0.08], false, false);
        screenGroup.add(bingkaiLayar);

        const layarMesh = new THREE.Mesh(new THREE.PlaneGeometry(DIMENSI.layar.lebar, DIMENSI.layar.tinggi), new THREE.MeshBasicMaterial({ map: screenTexture }));
        layarMesh.position.z = 0.05;
        screenGroup.add(layarMesh);

        // Variabel yang dibutuhkan di luar blok framing (applyPose, pemasangan kamera awal).
        const fovDeg = DIMENSI.kamera.fov;
        const marginBingkai = 1.15;
        const jangkauanAman = 0.92;
        let radiusDiorama;
        const jarakKeseluruhan = (aspek) => hitungJarak({ radius: radiusDiorama, fovDeg, aspek, margin: marginBingkai });

        const stepPresets = [
            { lookAt: null },
            { lookAt: null },
            { lookAt: null },
            { lookAt: null },
        ];
        // Label yang disorot per langkah (indeks pada DIMENSI.labelPosisi)
        const stepLabels = [[0], [1], [2, 3], [4]];

        // Bounding sphere seluruh diorama diukur SETELAH semua objek ditambahkan ke adegan.
        scene.updateMatrixWorld(true);
        const boxDunia = new THREE.Box3();
        [alas, bibirAlas, potGroup, pumpGroup, tiangGroup, lengan, headGroup, selang, espGroup, screenGroup].forEach((o) => boxDunia.expandByObject(o));
        const center = boxDunia.getCenter(new THREE.Vector3());
        const sphereDunia = new THREE.Sphere();
        boxDunia.getBoundingSphere(sphereDunia);
        radiusDiorama = Math.max(sphereDunia.radius, 0.01);

        const viewDir = new THREE.Vector3(0.7, 0.5, 1).normalize();

        // --- Kamera dan pose per langkah ---
        // Jarak kamera diturunkan dari fungsi pembingkaian murni hitungJarak, bukan
        // perkalian konstan sembarang, sehingga seluruh diorama terlihat utuh.

        const sensorCenter = new THREE.Vector3(...DIMENSI.sensor.posisi).add(new THREE.Vector3(0, DIMENSI.sensor.tinggi / 2, 0));
        const espCenter = new THREE.Vector3(...DIMENSI.esp32.posisi);
        const pumpCenter = new THREE.Vector3(...DIMENSI.pompa.posisi);
        const servoCenter = new THREE.Vector3(...DIMENSI.servo.kepalaPosisi);
        const pumpServoCenter = pumpCenter.clone().add(servoCenter).multiplyScalar(0.5);
        const screenCenter = new THREE.Vector3(...DIMENSI.layar.posisi).add(new THREE.Vector3(0, DIMENSI.layar.tinggi / 2, 0));

        // Radius bounding sphere komponen per langkah (batas bawah jarak = radiusKomponen * 4).
        const sphereTmp = new THREE.Sphere();
        const boxCampuran = new THREE.Box3();
        [pumpGroup, tiangGroup, lengan, headGroup].forEach((o) => boxCampuran.expandByObject(o));
        boxCampuran.getBoundingSphere(sphereTmp);
        const radiusPompaServo = Math.max(sphereTmp.radius, 0.01);
        const hitungRadiusGrup = (grup) => {
            const b = new THREE.Box3();
            b.expandByObject(grup);
            b.getBoundingSphere(sphereTmp);
            return Math.max(sphereTmp.radius, 0.01);
        };
        const radiusBawahLangkah = [
            hitungRadiusGrup(sensorGroup),   // 0 Sensor
            hitungRadiusGrup(espGroup),      // 1 ESP32
            radiusPompaServo,                // 2 Pompa + Servo
            hitungRadiusGrup(screenGroup),   // 3 Dashboard
        ];

        stepPresets[0].lookAt = sensorCenter;
        stepPresets[1].lookAt = espCenter;
        stepPresets[2].lookAt = pumpServoCenter;
        stepPresets[3].lookAt = screenCenter;

        // 8 sudut kotak komponen aktif + titik tepi alas untuk penjaga bingkai.
        const titikUjungAlas = [];
        const rAlas = DIMENSI.alas.radius;
        const tAlas = DIMENSI.alas.tinggi;
        for (const x of [-rAlas, rAlas]) {
            for (const z of [-rAlas, rAlas]) {
                titikUjungAlas.push(new THREE.Vector3(x, 0, z));
                titikUjungAlas.push(new THREE.Vector3(x, tAlas, z));
            }
        }

        const hitungTitikUjungLangkah = (index) => {
            const b = new THREE.Box3();
            if (index === 0) {
                b.expandByObject(sensorGroup);
            } else if (index === 1) {
                b.expandByObject(espGroup);
            } else if (index === 2) {
                [pumpGroup, tiangGroup, lengan, headGroup].forEach((o) => b.expandByObject(o));
            } else {
                b.expandByObject(screenGroup);
            }
            const corners = [];
            for (const x of [b.min.x, b.max.x]) {
                for (const y of [b.min.y, b.max.y]) {
                    for (const z of [b.min.z, b.max.z]) {
                        corners.push(new THREE.Vector3(x, y, z));
                    }
                }
            }
            return [...corners, ...titikUjungAlas];
        };

        // Tentukan pose kamera untuk langkah `index` pada `aspek`. Mundurkan kamera 6%
        // setiap iterasi jika titik ujung proyeksi NDC di luar ±0,92 (maks. 20 iterasi).
        const hitungPoseLangkah = (index, aspek) => {
            const dOverall = jarakKeseluruhan(aspek);
            let distance = Math.max(dOverall * 0.8, radiusBawahLangkah[index] * 4);
            if (!Number.isFinite(distance)) distance = dOverall;
            const titikUjung = hitungTitikUjungLangkah(index);
            const lookAt = stepPresets[index].lookAt.clone();
            let pose = null;
            for (let i = 0; i < 20; i++) {
                const pos = lookAt.clone().addScaledVector(viewDir, distance);
                if (!Number.isFinite(pos.x) || !Number.isFinite(pos.y) || !Number.isFinite(pos.z)) break;
                camera.position.copy(pos);
                camera.lookAt(lookAt);
                camera.updateMatrixWorld(true);
                let semuaDalam = true;
                for (const p of titikUjung) {
                    const v = p.clone().project(camera);
                    if (!Number.isFinite(v.x) || !Number.isFinite(v.y) || Math.abs(v.x) > jangkauanAman || Math.abs(v.y) > jangkauanAman) {
                        semuaDalam = false;
                        break;
                    }
                }
                if (semuaDalam) {
                    pose = { position: pos.clone(), lookAt: lookAt.clone(), distance, dOverall };
                    break;
                }
                distance *= 1.06; // mundurkan kamera 6%
            }
            if (!pose) {
                console.error('[cara-kerja-3d] pose kamera tidak valid, kembali ke pose keseluruhan', { index, aspek });
                const d = jarakKeseluruhan(aspek);
                pose = {
                    position: center.clone().addScaledVector(viewDir, d),
                    lookAt: center.clone(),
                    distance: d,
                    dOverall: d,
                };
            }
            camera.near = pose.distance / 100;
            camera.far = pose.distance * 20;
            camera.updateProjectionMatrix();
            return pose;
        };

        const applyPose = (pose) => {
            camera.position.copy(pose.position);
            camera.lookAt(pose.lookAt);
            desiredCameraPos.copy(pose.position);
            desiredLookTarget.copy(pose.lookAt);
            currentDistance = pose.distance;
            if (debug3d) {
                console.log(
                    `[cara-kerja-3d debug] langkah ${sceneStep + 1}: fov=${fovDeg} aspek=${camera.aspect.toFixed(3)} ` +
                    `radiusDiorama=${radiusDiorama.toFixed(3)} jarakKeseluruhan=${pose.dOverall.toFixed(3)} ` +
                    `jarakLangkah=${pose.distance.toFixed(3)} pos=(${pose.position.x.toFixed(2)},${pose.position.y.toFixed(2)},${pose.position.z.toFixed(2)})`,
                );
            }
        };

        camera.position.copy(center.clone().addScaledVector(viewDir, jarakKeseluruhan(1)));
        camera.lookAt(center);
        camera.near = jarakKeseluruhan(1) / 100;
        camera.far = jarakKeseluruhan(1) * 20;
        camera.updateProjectionMatrix();

        let sceneStep = activeStep;
        let currentPreset = stepPresets[0];
        let currentDistance = jarakKeseluruhan(1);
        const desiredCameraPos = camera.position.clone();
        const desiredLookTarget = center.clone();
        const setDesiredFromPreset = () => {
            const pose = hitungPoseLangkah(sceneStep, camera.aspect);
            currentPreset = stepPresets[sceneStep];
            applyPose(pose);
        };
        let lastTime = performance.now();

        let disposed = false;
        let started = false;
        let inViewport = false;
        let rafId = null;
        let currentPixelRatio = 1;
        let frameTimeSum = 0;
        let frameCount = 0;
        let qualityReduced = false;
        let isRendering = false;
        let isTicking = false;

        const labelContainer = document.createElement('div');
        labelContainer.style.cssText = 'position:absolute;top:0;left:0;width:100%;height:100%;pointer-events:none;z-index:10;';
        canvasWrap.style.position = 'relative';
        canvasWrap.appendChild(labelContainer);

        const labels = DIMENSI.labelPosisi.map((pos, i) => {
            const el = document.createElement('span');
            el.textContent = ['Sensor', 'ESP32', 'Pompa', 'Servo', 'Dashboard'][i];
            el.style.cssText = 'position:absolute;background:#fff;border:1px solid var(--color-moss);color:var(--color-charcoal);padding:2px 8px;border-radius:100px;font-size:11px;font-weight:500;font-family:var(--font-sans);white-space:nowrap;opacity:0;transition:opacity 0.3s;transform:translate(-50%,-50%);pointer-events:none;';
            el.setAttribute('aria-hidden', 'true');
            labelContainer.appendChild(el);
            return { element: el, position: new THREE.Vector3(...pos), index: i };
        });

        const updateLabels = () => {
            const canvasRect = canvas.getBoundingClientRect();
            labels.forEach(({ element, position, index }) => {
                const vec = position.clone().project(camera);
                const x = (vec.x * 0.5 + 0.5) * canvasRect.width;
                const y = (-vec.y * 0.5 + 0.5) * canvasRect.height;
                element.style.left = `${x}px`;
                element.style.top = `${y}px`;
                const isActive = stepLabels[sceneStep].includes(index);
                element.style.opacity = isActive ? '1' : '0.25';
            });
        };

        const applyFocusInstant = (index) => {
            sceneStep = index;
            const pose = hitungPoseLangkah(index, camera.aspect);
            currentPreset = stepPresets[index];
            applyPose(pose);
        };

        const renderFrame = () => {
            if (disposed || !started || isRendering) return;
            isRendering = true;
            renderer.render(scene, camera);
            updateLabels();
            isRendering = false;
        };

        const shouldAnimate = () => started && !disposed && !paused && !reducedMotion && inViewport && !document.hidden;

        const computePixelRatio = (width) => {
            const narrow = width < 640;
            const dpr = window.devicePixelRatio || 1;
            return narrow ? Math.min(dpr, 1.5) : Math.min(2, Math.max(dpr, 1.75));
        };

        const tick = () => {
            rafId = null;
            if (!shouldAnimate() || isTicking) return;
            isTicking = true;
            try {
                const now = performance.now();
                const dt = Math.min((now - lastTime) / 1000, 0.05);
                lastTime = now;
                const t = now / 1000;

                frameTimeSum += dt * 1000;
                frameCount++;
                if (frameCount >= 120) {
                    const avgFrameMs = frameTimeSum / frameCount;
                    if (avgFrameMs > 24 && !qualityReduced && currentPixelRatio > 1) {
                        currentPixelRatio = Math.max(1, currentPixelRatio - 0.25);
                        renderer.setPixelRatio(currentPixelRatio);
                        qualityReduced = true;
                    }
                    frameTimeSum = 0;
                    frameCount = 0;
                }

                stepMaterials.forEach((materials, i) => {
                    const target = i === sceneStep ? 0.42 + Math.sin(t * 3) * 0.08 : 0;
                    materials.forEach((material) => {
                        material.emissiveIntensity += (target - material.emissiveIntensity) * Math.min(1, dt * 6);
                    });
                });

                rings.forEach((ring) => {
                    const aktif = sceneStep === 0;
                    ring.visible = aktif;
                    if (aktif) {
                        const fase = (t * 0.55 + ring.userData.offset) % 1;
                        const skala = 1 + fase * 0.9;
                        ring.scale.set(skala, skala, 1);
                        ring.material.opacity = 0.85 * (1 - fase);
                    }
                });

                ledMaterial.emissiveIntensity = sceneStep === 1 ? (Math.sin(t * 6) > 0 ? 2.4 : 0.25) : 0.45;

                const menyiram = sceneStep === 2;
                drops.visible = menyiram;
                headGroup.rotation.y += menyiram ? dt * 2.4 : 0;
                pumpGroup.position.y = DIMENSI.pompa.posisi[1] + (menyiram ? Math.sin(t * 28) * 0.012 : 0);

                if (menyiram) {
                    const atasY = DIMENSI.servo.kepalaPosisi[1] - DIMENSI.servo.noselTinggi - 0.15;
                    const bawahY = DIMENSI.pot.posisi[1] + DIMENSI.pot.tanahY + DIMENSI.pot.tanahTinggi / 2;
                    const sudutKepala = headGroup.rotation.y;
                    const cosKepala = Math.cos(sudutKepala);
                    const sinKepala = Math.sin(sudutKepala);
                    dropOffsets.forEach((offset, i) => {
                        const fase = (t * 0.9 + offset.fase) % 1;
                        dummy.position.set(
                            DIMENSI.servo.kepalaPosisi[0] + offset.x * cosKepala - offset.z * sinKepala,
                            atasY + (bawahY - atasY) * fase,
                            DIMENSI.servo.kepalaPosisi[2] + offset.x * sinKepala + offset.z * cosKepala,
                        );
                        dummy.scale.set(...DIMENSI.tetesan.skala);
                        dummy.rotation.set(0, 0, 0);
                        dummy.updateMatrix();
                        drops.setMatrixAt(i, dummy.matrix);
                    });
                    drops.instanceMatrix.needsUpdate = true;
                }

                plantGroup.rotation.z = Math.sin(t * 0.9) * 0.03;
                plantGroup.rotation.x = Math.cos(t * 0.7) * 0.02;

                const lerpFactor = 1 - Math.pow(0.001, dt);
                camera.position.lerp(desiredCameraPos, lerpFactor);
                desiredLookTarget.lerp(currentPreset.lookAt, lerpFactor);
                camera.lookAt(desiredLookTarget);

                renderFrame();
                tickErrors = 0;
            } catch (err) {
                tickErrors += 1;
                console.error(`Cara Kerja 3D [tick]:`, err);
                if (tickErrors >= TICK_ERROR_LIMIT) {
                    showFallback('tick', err);
                    isTicking = false;
                    return;
                }
            } finally {
                isTicking = false;
            }
            rafId = requestAnimationFrame(tick);
        };

        const kick = () => {
            if (rafId === null && shouldAnimate()) {
                lastTime = performance.now();
                rafId = requestAnimationFrame(tick);
            }
        };

        const resize = () => {
            if (disposed || !canvasWrap) return;
            const rect = canvasWrap.getBoundingClientRect();
            const width = rect.width;
            const height = rect.height;
            if (!width || !height) return;

            currentPixelRatio = computePixelRatio(width);
            renderer.setPixelRatio(currentPixelRatio);
            renderer.setSize(width, height, false);
            camera.aspect = width / height;
            camera.updateProjectionMatrix();

            setDesiredFromPreset();
            if (!shouldAnimate()) {
                camera.position.copy(desiredCameraPos);
                desiredLookTarget.copy(currentPreset.lookAt);
                camera.lookAt(desiredLookTarget);
            }

            if (shouldAnimate()) kick(); else renderFrame();
        };

        const resizeObserver = new ResizeObserver(resize);
        resizeObserver.observe(canvasWrap);

        window.addEventListener('resize', () => {
            currentPixelRatio = computePixelRatio(canvasWrap.clientWidth);
            renderer.setPixelRatio(currentPixelRatio);
        });

        const viewportObserver = new IntersectionObserver((entries) => {
            inViewport = entries.some(e => e.isIntersecting);
            if (inViewport) kick();
            else { if (rafId !== null) { cancelAnimationFrame(rafId); rafId = null; } renderFrame(); }
        }, { threshold: 0.05 });
        viewportObserver.observe(canvasWrap);

        const disposeScene = () => {
            if (disposed) return;
            disposed = true;
            if (rafId !== null) { cancelAnimationFrame(rafId); rafId = null; }
            resizeObserver.disconnect();
            viewportObserver.disconnect();
            window.removeEventListener('resize', resize);
            labelContainer.remove();
            scene.traverse((object) => {
                if (object.geometry) object.geometry.dispose();
                const materials = Array.isArray(object.material) ? object.material : object.material ? [object.material] : [];
                materials.forEach((material) => {
                    if (material.map) material.map.dispose();
                    if (material.gradientMap && material.gradientMap !== gradientMap) material.gradientMap.dispose();
                    material.dispose();
                });
            });
            gradientMap.dispose();
            if (screenTexture) { screenTexture.dispose(); }
            renderer.dispose();
            if (typeof renderer.forceContextLoss === 'function') renderer.forceContextLoss();
        };
        window.addEventListener('pagehide', disposeScene, { once: true });

        if (canvas) canvas.classList.remove('hidden');
        if (fallback) { fallback.classList.add('hidden'); fallback.setAttribute('hidden', ''); }
        if (toggleButton) { toggleButton.classList.remove('hidden'); toggleButton.removeAttribute('hidden'); }

        started = true;
        autoActive = true;
        scheduleAuto();

        resize();
        applyFocusInstant(activeStep);
        stepMaterials.forEach((materials, i) => materials.forEach(m => m.emissiveIntensity = i === activeStep ? 0.42 : 0));
        rings.forEach((ring, i) => { ring.visible = activeStep === 0; ring.material.opacity = activeStep === 0 ? 0.8 - i * 0.18 : 0; });
        ledMaterial.emissiveIntensity = activeStep === 1 ? 2.2 : 0.45;
        drops.visible = activeStep === 2;
        renderFrame();
        lastTime = performance.now();
        kick();

        const ratio = canvas.width / canvas.clientWidth;
        console.log(`[Plantech 3D] Canvas ratio: ${ratio.toFixed(2)} (canvas: ${canvas.width}x${canvas.height}, CSS: ${canvas.clientWidth}x${canvas.clientHeight})`);

        sceneApi = {
            focusStep(index) {
                sceneStep = index;
                currentPreset = stepPresets[index];
                setDesiredFromPreset();
                if (paused || reducedMotion) {
                    stepMaterials.forEach((materials, i) => materials.forEach(m => m.emissiveIntensity = i === index ? 0.42 : 0));
                    rings.forEach(ring => ring.visible = index === 0);
                    drops.visible = index === 2;
                    ledMaterial.emissiveIntensity = index === 1 ? 2.2 : 0.45;
                    applyFocusInstant(index);
                    renderFrame();
                }
            },
            setPaused(value) {
                if (value) { if (rafId !== null) { cancelAnimationFrame(rafId); rafId = null; } renderFrame(); }
                else if (!reducedMotion) { lastTime = performance.now(); kick(); }
            },
            onVisible() { if (shouldAnimate()) { lastTime = performance.now(); kick(); } else renderFrame(); },
            dispose() { disposeScene(); },
        };
    }

    function createDashboardTexture(THREE, renderer) {
        const w = 2048, h = 1280;
        const canvas = document.createElement('canvas');
        canvas.width = w; canvas.height = h;
        const ctx = canvas.getContext('2d');
        const dpr = window.devicePixelRatio || 1;
        ctx.scale(dpr, dpr);
        const cssW = w / dpr, cssH = h / dpr;

        ctx.fillStyle = '#ffffff'; ctx.fillRect(0, 0, cssW, cssH);
        ctx.fillStyle = '#07503f'; ctx.fillRect(0, 0, cssW, cssH * 0.14);

        ctx.fillStyle = '#ffffff'; ctx.font = '700 56px Inter, sans-serif'; ctx.fillText('Plantech Dashboard', 44, 72);

        ctx.fillStyle = '#e6ecd5';
        const cardH = cssH * 0.22, cardY = cssH * 0.18, radius = 28;
        if (typeof ctx.roundRect === 'function') {
            ctx.roundRect(44, cardY, cssW * 0.42, cardH, radius);
            ctx.roundRect(cssW * 0.5, cardY, cssW * 0.46, cardH, radius);
        } else { ctx.rect(44, cardY, cssW * 0.42, cardH); ctx.rect(cssW * 0.5, cardY, cssW * 0.46, cardH); }
        ctx.fill();

        ctx.fillStyle = '#07503f'; ctx.font = '600 42px Inter, sans-serif';
        ctx.fillText('Kelembaban', 80, cardY + 72);
        ctx.fillText('Status Perangkat', cssW * 0.5 + 80, cardY + 72);

        ctx.fillStyle = '#b2cee7';
        ctx.beginPath();
        const cx = 130, cy = cardY + 160, r = 48;
        ctx.arc(cx, cy, r, 0, Math.PI * 2); ctx.fill();

        ctx.strokeStyle = '#07503f'; ctx.lineWidth = 10; ctx.lineCap = 'round'; ctx.lineJoin = 'round';
        ctx.beginPath(); ctx.moveTo(cx - 30, cy); ctx.lineTo(cx, cy - 30); ctx.lineTo(cx + 35, cy + 10); ctx.stroke();

        ctx.fillStyle = '#fceace';
        const boxW = 160, boxH = 56, gap = 24;
        ctx.fillRect(cssW * 0.5 + 80, cardY + 90, boxW, boxH, 14);
        ctx.fillRect(cssW * 0.5 + 80 + boxW + gap, cardY + 90, boxW, boxH, 14);

        ctx.strokeStyle = '#c3cda7'; ctx.lineWidth = 4;
        ctx.beginPath(); ctx.moveTo(44, cssH * 0.58); ctx.lineTo(cssW - 44, cssH * 0.58);
        ctx.moveTo(44, cssH * 0.4); ctx.lineTo(44, cssH * 0.58); ctx.stroke();

        ctx.strokeStyle = '#07503f'; ctx.lineWidth = 10; ctx.lineCap = 'round'; ctx.lineJoin = 'round';
        const pts = [[44, cssH * 0.54], [cssW * 0.18, cssH * 0.5], [cssW * 0.32, cssH * 0.52], [cssW * 0.46, cssH * 0.44], [cssW * 0.6, cssH * 0.47], [cssW * 0.74, cssH * 0.4], [cssW - 44, cssH * 0.42]];
        ctx.beginPath(); pts.forEach(([x, y], i) => i === 0 ? ctx.moveTo(x, y) : ctx.lineTo(x, y)); ctx.stroke();

        ctx.fillStyle = '#b2cee7';
        pts.forEach(([x, y]) => { ctx.beginPath(); ctx.arc(x, y, 12, 0, Math.PI * 2); ctx.fill(); });

        const texture = new THREE.CanvasTexture(canvas);
        texture.colorSpace = THREE.SRGBColorSpace;
        texture.anisotropy = renderer?.capabilities?.getMaxAnisotropy?.() ?? 16;
        texture.generateMipmaps = true;
        texture.minFilter = THREE.LinearMipmapLinearFilter;
        texture.magFilter = THREE.LinearFilter;
        return texture;
    }
}
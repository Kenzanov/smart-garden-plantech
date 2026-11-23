/* ==========================================================================
   Smart Garden — Main Application
   Three.js visualisasi sebagai latar belakang, UI terrender ke #app
   ========================================================================== */

import {gsap} from 'https://cdn.jsdelivr.net/npm/gsap@3.12.2/+esm';

// ==========================================================================
// Global state
// ==========================================================================
let scene = null;
let camera = null;
let renderer = null;
let gardenGroup = null;
let gatewayGroup = null;
let soilGroup = null;

// Theme management
const prefersDarkScheme = window.matchMedia('(prefers-color-scheme: dark)');
let currentTheme = 'light';

if (prefersDarkScheme.matches) {
  currentTheme = 'dark';
  document.documentElement.setAttribute('data-theme', 'dark');
}

// ==========================================================================
// Initialize Three.js as BACKGROUND visualization
// z-index: 0 in CSS, so UI content above it remains visible
// ==========================================================================
function initThreeJS() {
  const threeCanvas = document.getElementById('three-canvas');
  if (!threeCanvas) return;

  // Get canvas size
  const canvasWidth = threeCanvas.clientWidth;
  const canvasHeight = threeCanvas.clientHeight;

  // Create scene
  scene = new THREE.Scene();
  scene.background = new THREE.Color(currentTheme === 'dark' ? 0x0A1A16 : 0xF5FBF8);

  // Create camera
  camera = new THREE.PerspectiveCamera(
    60,
    canvasWidth / canvasHeight,
    0.1,
    1000
  );
  camera.position.set(8, 8, 12);

  // Create renderer
  renderer = new THREE.WebGLRenderer({
    canvas: threeCanvas,
    antialias: true,
    alpha: true,
  });
  renderer.setSize(canvasWidth, canvasHeight);
  renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));

  // Garden group
  gardenGroup = new THREE.Group();
  scene.add(gardenGroup);

  // Create garden elements
  createGardenPlots();
  createGateway();
  createSensors();
  createPlants();

  // Add lighting
  addLighting();

  // Add Orbit Controls for desktop
  if (window.innerWidth > 768) {
    createControls();
  }

  // Handle resize
  window.addEventListener('resize', onWindowResize);
}

// Create garden plots
function createGardenPlots() {
  const plotCount = 8;
  const angles = Array.from({length: plotCount}, (_, i) => (i / plotCount) * Math.PI * 2);
  const radius = 2;

  for (let i = 0; i < plotCount; i++) {
    const angle = angles[i];
    const plotGroup = new THREE.Group();

    // Plot base - rounded rectangle shape
    const plotShape = new THREE.Shape();
    plotGroup.position.set(
      Math.cos(angle) * radius,
      0,
      Math.sin(angle) * radius
    );

    // Main plot shape
    const plotShapeGeo = new THREE.ShapeGeometry(plotShape);
    plotShapeGeo.rotateX(-Math.PI / 2);

    const plotMaterial = new THREE.MeshStandardMaterial({
      color: 0xc3cda7,
      roughness: 0.8,
      metalness: 0.1,
    });
    const plotMesh = new THREE.Mesh(plotShapeGeo, plotMaterial);
    plotMesh.position.y = -0.05;
    plotGroup.add(plotMesh);

    // Plant markers
    const plantCount = 3 + Math.floor(Math.random() * 4);
    for (let j = 0; j < plantCount; j++) {
      const plantAngle = (j / plantCount) * Math.PI * 2;
      const plantRadius = 0.35 + Math.random() * 0.2;

      // Plant position on plot
      const plantPos = new THREE.Vector3(
        Math.cos(plantAngle) * plantRadius,
        0,
        Math.sin(plantAngle) * plantRadius
      );

      // Create plant as simple cylinder/leaf shape
      const leafGeometry = new THREE.ConeGeometry(0.12, 0.35, 8);
      leafGeometry.rotateX(Math.PI / 2);
      const leafMaterial = new THREE.MeshStandardMaterial({
        color: 0xc3cda7,
        roughness: 0.9,
      });
      const leaf = new THREE.Mesh(leafGeometry, leafMaterial);
      leaf.position.copy(plantPos);
      leaf.rotation.z = Math.random() * Math.PI;
      leaf.scale.y = 0.5 + Math.random() * 0.5;
      plotGroup.add(leaf);
    }

    // Sensor nodes on plot
    for (let k = 0; k < 2; k++) {
      const sensorAngle = Math.random() * Math.PI * 2;
      const sensorRadius = 0.25 + Math.random() * 0.15;

      const sensorGeometry = new THREE.SphereGeometry(0.08, 8, 8);
      const sensorMaterial = new THREE.MeshStandardMaterial({
        color: 0xe8fe85,
        emissive: 0xe8fe85,
        emissiveIntensity: 0.3,
      });
      const sensor = new THREE.Mesh(sensorGeometry, sensorMaterial);
      sensor.position.set(
        Math.cos(sensorAngle) * sensorRadius,
        0.1,
        Math.sin(sensorAngle) * sensorRadius
      );
      plotGroup.add(sensor);
    }

    gardenGroup.add(plotGroup);
  }
}

// Create gateway hub
function createGateway() {
  gatewayGroup = new THREE.Group();

  // Gateway main body
  const gatewayGeometry = new THREE.CapsuleGeometry(0.6, 1.8, 8, 16);
  const gatewayMaterial = new THREE.MeshStandardMaterial({
    color: 0x07503f,
    metalness: 0.3,
    roughness: 0.4,
    flatShading: false,
  });
  const gatewayBody = new THREE.Mesh(gatewayGeometry, gatewayMaterial);
  gatewayBody.position.y = -0.2;
  gatewayGroup.add(gatewayBody);

  // Gateway antenna
  const antennaGeometry = new THREE.CylinderGeometry(0.02, 0.04, 0.8, 8);
  const antennaMaterial = new THREE.MeshStandardMaterial({
    color: 0xe8fe85,
    metalness: 0.8,
  });
  const antenna = new THREE.Mesh(antennaGeometry, antennaMaterial);
  antenna.position.set(0, 0.9, 0);
  gatewayGroup.add(antenna);

  // Gateway cap
  const capGeometry = new THREE.SphereGeometry(0.25, 16, 16);
  const cap = new THREE.Mesh(capGeometry, gatewayMaterial);
  cap.position.set(0, 1.75, 0);
  gatewayGroup.add(cap);

  // Gateway screen/interface
  const screenGeometry = new THREE.PlaneGeometry(0.4, 0.6);
  const screenMaterial = new THREE.MeshStandardMaterial({
    color: 0xe6ecd5,
    metalness: 0.1,
    roughness: 0.3,
  });
  const screen = new THREE.Mesh(screenGeometry, screenMaterial);
  screen.position.set(0, 0.45, 0.28);
  screen.rotation.z = Math.PI / 2;
  gatewayGroup.add(screen);

  gatewayGroup.position.set(0, -0.3, 0);
  scene.add(gatewayGroup);
}

// Create sensor nodes around gateway
function createSensors() {
  // Soil sensor
  const soilGroup
 = new THREE.Group();
  soilGroup
.position.set(-2, 0.1, 0);

  const soilBodyGeometry = new THREE.SphereGeometry(0.15, 12, 12);
  const soilBodyMaterial = new THREE.MeshStandardMaterial({
    color: 0xc3cda7,
    metalness: 0.1,
  });
  const soilBody = new THREE.Mesh(soilBodyGeometry, soilBodyMaterial);
  soilGroup
.add(soilBody);

  // Sensor cap
  const capGeometry = new THREE.SphereGeometry(0.12, 12, 12);
  const capMaterial = new THREE.MeshStandardMaterial({
    color: 0x07503f,
  });
  const capMesh = new THREE.Mesh(capGeometry, capMaterial);
  capMesh.position.y = 0.18;
  soilGroup
.add(capMesh);

  // Sensor tip
  const tipGeometry = new THREE.ConeGeometry(0.08, 0.3, 12);
  tipGeometry.rotateX(Math.PI / 2);
  const tipMaterial = new THREE.MeshStandardMaterial({
    color: 0xc3cda7,
    emissive: 0xc3cda7,
    emissiveIntensity: 0.2,
  });
  const tip = new THREE.Mesh(tipGeometry, tipMaterial);
  tip.position.y = -0.25;
  soilGroup
.add(tip);

  soilGroup
.userData = {type: 'soil', value: Math.random() * 100};

  scene.add(soilGroup
);
}

// Create plant models
function createPlants() {
  const plantTypes = [
    { color: 0x2E7D32, shape: 'cone', height: 0.4 },
    { color: 0x1565C0, shape: 'sphere', height: 0.25 },
    { color: 0xF57F17, shape: 'cylinder', height: 0.35 },
  ];

  const plantCount = 4;

  for (let i = 0; i < plantCount; i++) {
    const plantGroup = new THREE.Group();

    const type = plantTypes[i % plantTypes.length];
    const plantAngle = (i / plantCount) * Math.PI * 2;

    // Main plant body
    let plantMesh;
    if (type.shape === 'cone') {
      const geometry = new THREE.ConeGeometry(0.15, type.height, 12);
      plantMesh = new THREE.Mesh(geometry, new THREE.MeshStandardMaterial({
        color: type.color,
        roughness: 0.9,
      }));
    } else if (type.shape === 'sphere') {
      const geometry = new THREE.SphereGeometry(0.15, 16, 16);
      plantMesh = new THREE.Mesh(geometry, new THREE.MeshStandardMaterial({
        color: type.color,
        roughness: 0.7,
      }));
    } else {
      const geometry = new THREE.CylinderGeometry(0.1, 0.12, type.height, 12);
      plantMesh = new THREE.Mesh(geometry, new THREE.MeshStandardMaterial({
        color: type.color,
        roughness: 0.8,
      }));
    }

    plantMesh.position.y = type.height / 2;
    plantGroup.add(plantMesh);

    // Position plants around center
    plantGroup.position.set(
      Math.cos(plantAngle) * 3,
      0,
      Math.sin(plantAngle) * 3
    );

    // Add leaf
    const leafGeometry = new THREE.ConeGeometry(0.1, 0.25, 8);
    leafGeometry.rotateX(Math.PI / 2);
    const leafMaterial = new THREE.MeshStandardMaterial({
      color: type.color,
      roughness: 0.9,
    });
    const leaf = new THREE.Mesh(leafGeometry, leafMaterial);
    leaf.position.y = type.height * 0.6;
    leaf.rotation.z = Math.random() * Math.PI * 2;
    plantGroup.add(leaf);

    scene.add(plantGroup);
  }
}

// Add lighting
function addLighting() {
  // Ambient light
  const ambientLight = new THREE.AmbientLight(0xffffff, 0.6);
  scene.add(ambientLight);

  // Directional light - sun/moon
  const dirLight = new THREE.DirectionalLight(0xffffff, 0.6);
  dirLight.position.set(5, 10, 7);
  scene.add(dirLight);

  // Hemisphere light for ambient occlusion feel
  const hemiLight = new THREE.HemisphereLight(0x07503f, 0xE8F5ED, 0.4);
  scene.add(hemiLight);

  // Point lights around garden
  for (let i = 0; i < 3; i++) {
    const pointLight = new THREE.PointLight(0xe8fe81, 0.3, 10);
    pointLight.position.set(
      (Math.random() - 0.5) * 8,
      2 + Math.random() * 3,
      (Math.random() - 0.5) * 8
    );
    scene.add(pointLight);
  }

  // Glow effect for gateway
  const gatewayGlow = new THREE.Mesh(
    new THREE.SphereGeometry(0.3, 16, 16),
    new THREE.MeshBasicMaterial({
      color: 0x07503f,
      transparent: true,
      opacity: 0.4,
    })
  );
  scene.add(gatewayGlow);
}

// Orbit controls (desktop only)
function createControls() {
  if (typeof THREE.OrbitControls !== 'function') {
    console.warn('OrbitControls is not available, skipping orbit controls');
    return null;
  }

  const controls = new THREE.OrbitControls(camera, renderer.domElement);
  controls.enableDamping = true;
  controls.dampingFactor = 0.05;
  controls.maxPolarAngle = Math.PI / 2.1;
  controls.minDistance = 5;
  controls.maxDistance = 20;
  controls.autoRotate = true;
  controls.autoRotateSpeed = 0.3;

  return controls;
}

// Window resize handler
function onWindowResize() {
  const canvas = document.getElementById('three-canvas');
  if (!canvas) return;

  const width = canvas.clientWidth;
  const height = canvas.clientHeight;

  if (camera) {
    camera.aspect = width / height;
    camera.updateProjectionMatrix();
  }

  if (renderer) {
    renderer.setSize(width, height);
  }
}

// ==========================================================================
// UI Rendering - Render main application UI into #app
// ==========================================================================
function renderApp() {
  const appDiv = document.getElementById('app');
  if (!appDiv) return;

  // Get page data from injected JSON script element
  // The JSON is injected in index.html with type="application/json"
  // and data-page="app" attributes
  let pageData = window.__PAGE_DATA__;

  // If not globally available, try to find and parse the JSON script element
  if (!pageData) {
    const jsonScripts = document.querySelectorAll('script[data-page="app"][type="application/json"]');
    if (jsonScripts.length > 0) {
      const scriptElement = jsonScripts[0];
      try {
        pageData = JSON.parse(scriptElement.textContent);
        // Make it globally available for other potential consumers
        window.__PAGE_DATA__ = pageData;
      } catch (e) {
        console.error('Failed to parse page JSON data', e);
        return;
      }
    }
  }

  if (!pageData) {
    console.warn('No page data found for app hydration');
    // Fallback UI: show basic content even without JSON data
    renderFallbackUI(appDiv);
    return;
  }

  // Render header/navigation
  renderHeader(appDiv);

  // Render hero section
  renderHero(appDiv, pageData);

  // Render capabilities
  renderCapabilities(appDiv, pageData);

  // Render steps section
  renderSteps(appDiv, pageData);

  // Render showcase
  renderShowcase(appDiv, pageData);

  // Render CTA
  renderCTA(appDiv, pageData);

  // Render footer
  renderFooter(appDiv);

  // Render FAQ accordion
  renderFAQ(appDiv, pageData);
}

// Header / Navigation
function renderHeader(container) {
  const header = document.createElement('header');
  header.className = 'header';
  header.innerHTML = `
    <div class="header-inner">
      <a href="#" class="logo" aria-label="Smart Garden">
        <div class="logo-mark">SG</div>
        Smart Garden
      </a>
      <nav class="nav-desktop" aria-label="Main navigation">
        <a href="#capabilities" class="nav-link">Kapasitas</a>
        <a href="#steps" class="nav-link">Cara Kerja</a>
        <a href="#showcase" class="nav-link">Showcase</a>
        <a href="#cta" class="nav-link">CTA</a>
      </nav>
      <div class="header-actions">
        <button class="btn btn-ghost mobile-menu-btn" aria-label="Toggle menu" aria-controls="nav-desktop" aria-expanded="false">
          <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
            <line x1="3" y1="6" x2="21" y2="6"></line>
            <line x1="3" y1="12" x2="21" y2="12"></line>
            <line x1="3" y1="18" x2="21" y2="18"></line>
          </svg>
        </button>
        <button class="btn btn-ghost btn-ghost theme-toggle" aria-label="Toggle theme" id="theme-toggle">
          <svg width="1.25rem" height="1.25rem" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <circle cx="12" cy="12" r="5" />
            <path d="M12 1v2M12 21v2M4.22 4.22l1.42 1.42M18.36 18.36l1.42 1.42M1 12h2M21 12h2M4.22 19.78l1.42-1.42M18.36 5.64l1.42-1.42" />
          </svg>
        </button>
      </div>
    </div>
  `;
  container.appendChild(header);
}

// Mobile menu toggle - event delegation for dynamically rendered elements
// Listener attached to document, handles .mobile-menu-btn clicks via event.target
document.addEventListener('click', (e) => {
  const mobileMenuBtn = e.target.closest('.mobile-menu-btn');
  if (!mobileMenuBtn) return;

  const navDesktop = document.querySelector('.nav-desktop');
  if (!navDesktop) return;

  const isOpen = navDesktop.classList.toggle('open');
  mobileMenuBtn.setAttribute('aria-expanded', String(isOpen));
  // Transform icon between hamburger and X when menu opens/closes
  if (isOpen) {
    mobileMenuBtn.querySelector('svg').style.transform = 'rotate(180deg)';
  } else {
    mobileMenuBtn.querySelector('svg').style.transform = 'rotate(0deg)';
  }
});

// Close mobile menu when a nav link is clicked (event delegation)
document.addEventListener('click', (e) => {
  const navLink = e.target.closest('.nav-desktop .nav-link');
  if (navLink) {
    const navDesktop = document.querySelector('.nav-desktop');
    if (navDesktop) {
      navDesktop.classList.remove('open');
      // Find the toggling button and reset it
      const btn = document.querySelector('.mobile-menu-btn');
      if (btn) {
        btn.setAttribute('aria-expanded', 'false');
        btn.querySelector('svg').style.transform = 'rotate(0deg)';
      }
    }
  }
});

// Close menu when clicking outside (event delegation on document)
document.addEventListener('click', (e) => {
  const isClickInside = document.querySelector('.mobile-menu-btn')?.contains(e.target) ||
                       document.querySelector('.nav-desktop')?.contains(e.target);
  const navDesktop = document.querySelector('.nav-desktop');
  if (navDesktop && navDesktop.classList.contains('open') && !isClickInside) {
    navDesktop.classList.remove('open');
    const btn = document.querySelector('.mobile-menu-btn');
    if (btn) {
      btn.setAttribute('aria-expanded', 'false');
      btn.querySelector('svg').style.transform = 'rotate(0deg)';
    }
  }
});

// FAQ accordion using event delegation
// We use a single listener on the document for .faq-question clicks
// This works even if FAQ items are rendered dynamically later
document.addEventListener('click', (e) => {
  const faqQuestion = e.target.closest('.faq-question');
  if (!faqQuestion) return;

  const faqItem = faqQuestion.closest('.faq-item');
  if (!faqItem) return;

  const isOpen = faqItem.classList.contains('open');
  const answer = faqItem.querySelector('.faq-answer');
  const icon = faqQuestion.querySelector('.faq-icon');

  if (prefersReducedMotion) {
    // Instant toggle with no animation
    faqItem.classList.toggle('open');
    faqQuestion.setAttribute('aria-expanded', !isOpen);

    // Close all other open items (single-open behavior)
    document.querySelectorAll('.faq-item').forEach(otherItem => {
      if (otherItem !== faqItem && otherItem.classList.contains('open')) {
        otherItem.classList.remove('open');
        const otherQuestion = otherItem.querySelector('.faq-question');
        if (otherQuestion) {
          otherQuestion.setAttribute('aria-expanded', 'false');
        }
        const otherAnswer = otherItem.querySelector('.faq-answer');
        if (otherAnswer) {
          otherAnswer.style.maxHeight = '0';
        }
        if (otherQuestion?.querySelector('.faq-icon')) {
          otherQuestion.querySelector('.faq-icon').style.transform = 'rotate(0deg)';
        }
      }
    });
  } else {
    // Smooth animation toggle
    if (isOpen) {
      // Closing this item
      faqItem.classList.remove('open');
      faqQuestion.setAttribute('aria-expanded', 'false');
      if (answer) answer.style.maxHeight = '0';
      if (icon) icon.style.transform = 'rotate(0deg)';
    } else {
      // Opening this item, close all others first (single-open)
      document.querySelectorAll('.faq-item').forEach(otherItem => {
        if (otherItem !== faqItem && otherItem.classList.contains('open')) {
          otherItem.classList.remove('open');
          const otherQuestion = otherItem.querySelector('.faq-question');
          if (otherQuestion) {
            otherQuestion.setAttribute('aria-expanded', 'false');
          }
          const otherAnswer = otherItem.querySelector('.faq-answer');
          if (otherAnswer) {
            otherAnswer.style.maxHeight = '0';
          }
          if (otherQuestion?.querySelector('.faq-icon')) {
            otherQuestion.querySelector('.faq-icon').style.transform = 'rotate(0deg)';
          }
        }
      });

      // Open this item
      faqItem.classList.add('open');
      faqQuestion.setAttribute('aria-expanded', 'true');
      if (answer) {
        // Trigger reflow for animation
        void answer.offsetWidth;
        answer.style.maxHeight = answer.scrollHeight + 'px';
      }
      if (icon) icon.style.transform = 'rotate(180deg)';
    }
  }
});
document.addEventListener('DOMContentLoaded', () => {
  const faqItems = document.querySelectorAll('.faq-item');

  if (faqItems.length > 0) {
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    faqItems.forEach(item => {
      const question = item.querySelector('.faq-question');
      const answer = item.querySelector('.faq-answer');

      if (question && answer) {
        question.addEventListener('click', (e) => {
          // Don't toggle if clicking the icon or interacting with reduced motion in a specific way
          const isOpen = item.classList.contains('open');

          if (prefersReducedMotion) {
            // Instant toggle with no animation
            item.classList.toggle('open');
            question.setAttribute('aria-expanded', item.classList.contains('open'));

            // Close all other open items (single-open behavior)
            faqItems.forEach(otherItem => {
              if (otherItem !== item && otherItem.classList.contains('open')) {
                otherItem.classList.remove('open');
                const otherQuestion = otherItem.querySelector('.faq-question');
                if (otherQuestion) {
                  otherQuestion.setAttribute('aria-expanded', 'false');
                }
                const otherAnswer = otherItem.querySelector('.faq-answer');
                if (otherAnswer) {
                  otherAnswer.style.maxHeight = '0';
                }
              }
            });
          } else {
            // Smooth animation toggle
            if (isOpen) {
              // Closing this item
              item.classList.remove('open');
              question.setAttribute('aria-expanded', 'false');
              answer.style.maxHeight = '0';
            } else {
              // Opening this item, close all others first (single-open)
              faqItems.forEach(otherItem => {
                if (otherItem !== item && otherItem.classList.contains('open')) {
                  otherItem.classList.remove('open');
                  const otherQuestion = otherItem.querySelector('.faq-question');
                  if (otherQuestion) {
                    otherQuestion.setAttribute('aria-expanded', 'false');
                  }
                  const otherAnswer = otherItem.querySelector('.faq-answer');
                  if (otherAnswer) {
                    otherAnswer.style.maxHeight = '0';
                  }
                }
              });

              // Open this item
              item.classList.add('open');
              question.setAttribute('aria-expanded', 'true');

              // Trigger reflow for animation
              void answer.offsetWidth;
              answer.style.maxHeight = answer.scrollHeight + 'px';
            }
          }
        });
      }
    });
  }
});

// Hero section
function renderHero(container, pageData) {
  const data = pageData?.props?.landingContent;
  const hero = document.createElement('section');
  hero.className = 'hero';

  // Hero video source - use chapter-1.mp4 as the full-screen background video
  const heroVideoSource = 'assets/videos/chapter-1.mp4';

  // Hero intro content - editorial layout centered vertically
  const introHTML = `
    <div class="hero-eyebrow">SMART AGRICULTURE • IoT TECHNOLOGY</div>
    <h1 class="hero-headline">"Grow smarter.<br>Live greener."</h1>
    <p class="hero-supporting">Teknologi cerdas untuk masa depan pertanian.</p>
    <div class="hero-cta">
      <button class="btn btn-primary hero-cta-primary">Jelajahi Smart Garden</button>
      <button class="btn btn-secondary hero-cta-secondary">Pelajari Teknologi</button>
    </div>
  `;

  hero.innerHTML = `
    <!-- Full-screen hero video background -->
    <div class="hero-video-wrapper">
      <video playsinline loop muted preload="metadata" autoplay>
        <source src="${heroVideoSource}" type="video/mp4">
        Your browser does not support the video tag.
      </video>
    </div>

    <!-- Hero content overlay - sits on top of video -->
    <div class="hero-content">
      ${introHTML}
    </div>

    <!-- Scroll indicator at bottom center -->
    <div class="hero-scroll-indicator">
      <span class="hero-scroll-label">Scroll untuk menjelajahi</span>
      <svg width="1.5rem" height="1.5rem" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
        <polyline points="6 9 12 15 18 9"></polyline>
      </svg>
    </div>
  `;

  container.appendChild(hero);

  // Initialize hero video and interactions
  initHeroVideo();
}

// Capabilities section
function renderCapabilities(container, pageData) {
  const capabilities = pageData?.props?.landingContent.capabilities;
  const capSection = document.createElement('section');
  capSection.className = 'capabilities';
  capSection.id = 'capabilities';
  capSection.innerHTML = `
    <div class="section-header">
      <div class="section-tag">Kapasitas Utama</div>
      <h2 class="section-title">Fitur Smart Garden</h2>
    </div>
    <div class="capabilities-grid">
      ${capabilities.map((cap, i) => `
        <div class="capability-card reveal" data-index="${i}">
          <div class="capability-tag">${i + 1}</div>
          <h3 class="capability-title">${cap.title}</h3>
          <p class="capability-desc">${cap.desc}</p>
        </div>
      `).join('')}
    </div>
  `;
  container.appendChild(capSection);
}

// Steps section
function renderSteps(container, pageData) {
  const steps = pageData?.props?.landingContent.capabilities; // reuse capability data for steps, or we can add steps to the JSON
  // Actually, let's use the capabilities as steps placeholder, or we can add a steps field
  // For now, render a simplified version
  const stepsSection = document.createElement('section');
  stepsSection.className = 'steps';
  stepsSection.id = 'steps';
  stepsSection.innerHTML = `
    <div class="section-header">
      <div class="section-tag">Cara Kerja</div>
      <h2 class="section-title">Smart Garden dalam 5 Langkah</h2>
    </div>
    <div class="steps-grid">
      ${[1, 2, 3, 4, 5].map((i) => `
        <div class="step-card reveal">
          <div class="step-number">${i}</div>
          <div class="step-image">
            <img src="assets/images/soil-sensor.jpg" alt="Langkah ${i}" loading="lazy">
          </div>
          <h3 class="step-title">Langkah ${i}</h3>
          <p class="step-desc">Deskripsi langkah ${i}</p>
        </div>
      `).join('')}
    </div>
  `;
  container.appendChild(stepsSection);
}

// Showcase section
function renderShowcase(container, pageData) {
  const showcase = pageData?.props?.landingContent;
  const showcaseSection = document.createElement('section');
  showcaseSection.className = 'showcase';
  showcaseSection.id = 'showcase';
  showcaseSection.innerHTML = `
    <div class="section-header">
      <div class="section-tag">Tampilan Sistem</div>
      <h2 class="section-title">Showcase Smart Garden</h2>
    </div>
    <div class="showcase-grid">
      ${[1, 2, 3, 4].map((i) => `
        <div class="showcase-item${i === 2 ? ' large' : ''} reveal">
          <img src="${showcase[`showcase_${i}_img`]}" alt="Showcase ${i}" loading="lazy">
          <div class="showcase-overlay">
            <div class="showcase-content">
              <div class="showcase-tag">Tampil ${i}</div>
              <h3 class="showcase-title">Fitur ${i}</h3>
            </div>
          </div>
        </div>
      `).join('')}
    </div>
  `;
  container.appendChild(showcaseSection);
}

// CTA section
function renderCTA(container, pageData) {
  const data = pageData?.props?.landingContent;
  const ctaSection = document.createElement('section');
  ctaSection.className = 'cta';
  ctaSection.id = 'cta';
  ctaSection.innerHTML = `
    <div class="cta-bg">
      <img src="${data.video_poster}" alt="CTA background" loading="lazy">
    </div>
    <div class="cta-content">
      <h2 class="cta-title">${data.hero_title}</h2>
      <p class="cta-desc">${data.hero_subtitle}</p>
      <div class="cta-buttons">
        <button class="btn btn-primary">${data.cta_button_text}</button>
        <button class="btn btn-outline">${data.cta_text}</button>
      </div>
    </div>
  `;
  container.appendChild(ctaSection);
}

// Footer
function renderFooter(container) {
  const footer = document.createElement('footer');
  footer.className = 'footer';
  footer.innerHTML = `
    <div class="footer-bg">
      <img src="assets/images/hydroponic.jpg" alt="Footer background" loading="lazy">
    </div>
    <div class="footer-content">
      <div class="footer-grid">
        <div class="footer-brand">
          <a href="#" class="logo" aria-label="Smart Garden">
            <div class="logo-mark">SG</div>
            Smart Garden
          </a>
          <p class="footer-desc">Platform IoT pertanian presisi dengan sensor multi-parameter, AI prediktif, dan kontrol irigasi otomatis. Solusi lengkap untuk petani modern.</p>
        </div>
        <div>
          <h4 class="footer-title">Produk</h4>
          <ul class="footer-links">
            <li><a href="#kapasitas">Kapasitas</a></li>
            <li><a href="#cara-kerja">Cara Kerja</a></li>
            <li><a href="#tampilan">Showcase</a></li>
          </ul>
        </div>
        <div>
          <h4 class="footer-title">Layanan</h4>
          <ul class="footer-links">
            <li><a href="#pertanyaan">Pertanyaan Umum</a></li>
            <li><a href="#tentang">Tentang Kami</a></li>
          </ul>
        </div>
        <div>
          <h4 class="footer-title">Kontak</h4>
          <div class="footer-contact">
            <div class="contact-item">
              <span class="contact-icon" aria-label="Email">📧</span>
              <support@smartgarden.example.com>
            </div>
            <div class="contact-item">
              <span class="contact-icon" aria-label="Phone">📞</span>
              <span>+62 812-3456-7890</span>
            </div>
          </div>
        </div>
      </div>
      <div class="footer-bottom">
        <p class="footer-copyright">© 2026 Smart Garden · Pertanian Cerdas untuk Masa Depan Berkelanjutan.</p>
        <div class="footer-legal">
          <a href="#">Kebijakan Privasi</a>
          <a href="#">Syarat Layanan</a>
        </div>
      </div>
    </div>
  `;
  container.appendChild(footer);
}

// FAQ accordion renderer - renders FAQ items from page JSON data
function renderFAQ(container, pageData) {
  const data = pageData?.props?.landingContent;
  const faqs = data && data.faqs ? data.faqs : [];

  if (faqs.length === 0) return;

  const faqSection = document.createElement('section');
  faqSection.className = 'faq';
  faqSection.innerHTML = `
    <div class="faq-list">
      ${faqs.map((faq, index) => `
        <div class="faq-item" id="faq-${index}" role="region" aria-labelledby="faq-question-${index}">
          <button class="faq-question" aria-expanded="${index === 0 ? 'true' : 'false'}" aria-controls="faq-answer-${index}">
            <span>${faq.q}</span>
            <svg class="faq-icon" width="1.5rem" height="1.5rem" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M5 12h14M12 5l7 7-7 7" />
            </svg>
          </button>
          <div class="faq-answer" id="faq-answer-${index}" aria-hidden="true">
            <div class="faq-answer-inner">${faq.a}</div>
          </div>
        </div>
      `).join('')}
    </div>
  `;

  container.appendChild(faqSection);
}
// ==========================================================================
// Fallback UI - Render basic UI when JSON data is unavailable
// ==========================================================================
function renderFallbackUI(container) {
  // Render minimal but functional UI when JSON hydration fails
  const fallback = document.createElement('div');
  fallback.className = 'fallback-ui';
  fallback.innerHTML = `
    <header class="header">
      <div class="header-inner">
        <a href="#" class="logo" aria-label="Smart Garden">
          <div class="logo-mark">SG</div>
          Smart Garden
        </a>
        <nav class="nav-desktop" aria-label="Main navigation">
          <a href="#capabilities" class="nav-link">Kapasitas</a>
          <a href="#steps" class="nav-link">Cara Kerja</a>
          <a href="#showcase" class="nav-link">Showcase</a>
          <a href="#cta" class="nav-link">CTA</a>
        </nav>
        <div class="header-actions">
          <button class="btn btn-ghost mobile-menu-btn" aria-label="Toggle menu" aria-controls="nav-desktop" aria-expanded="false">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
              <line x1="3" y1="6" x2="21" y2="6"></line>
              <line x1="3" y1="12" x2="21" y2="12"></line>
              <line x1="3" y1="18" x2="21" y2="18"></line>
            </svg>
          </button>
          <button class="btn btn-ghost btn-ghost theme-toggle" aria-label="Toggle theme" id="theme-toggle">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
              <circle cx="12" cy="12" r="5" />
              <path d="M12 1v2M12 21v2M4.22 4.22l1.42 1.42M18.36 18.36l1.42 1.42M1 12h2M21 12h2M4.22 19.78l1.42-1.42M18.36 5.64l1.42-1.42" />
            </svg>
          </button>
        </div>
      </div>
    </header>
    <main class="main-content">
      <section class="hero">
        <div class="hero-content">
          <div class="hero-tag">Sistem Monitoring & Otomasi Tanaman Cerdas</div>
          <h1 class="hero-title">SMART GARDEN</h1>
          <p class="hero-subtitle">Platform IoT pertanian presisi dengan sensor multi-parameter, AI prediktif untuk jadwal siram & pupuk, serta kontrol irigasi otomatis offline-first.</p>
          <div class="hero-buttons">
            <button class="btn btn-primary">Buka Versi Demo</button>
            <button class="btn btn-outline">Uji langsung respons</button>
          </div>
        </div>
      </section>
      <section class="capabilities" style="padding: 2rem 0;">
        <div class="section-header">
          <div class="section-tag">Kapasitas Utama</div>
          <h2 class="section-title">Fitur Smart Garden</h2>
        </div>
        <div class="capabilities-grid" style="grid-template-columns: 1fr;">
          <div class="capability-card reveal" style="margin: 1rem 0;">
            <div class="capability-tag">1</div>
            <h3 class="capability-title">Arsitektur 1 Gateway : 1-8 Zone</h3>
            <p class="capability-desc">Satu Gateway memantau hingga 8 zone tanam berdempetan via kabel shielded maksimal 10-15m.</p>
          </div>
        </div>
      </section>
      <section class="steps" style="padding: 2rem 0;">
        <div class="section-header">
          <div class="section-tag">Cara Kerja</div>
          <h2 class="section-title">Smart Garden dalam 5 Langkah</h2>
        </div>
        <div class="steps-grid" style="grid-template-columns: repeat(1, 1fr);">
          <div class="step-card reveal" style="margin: 1rem 0;">
            <div class="step-number">1</div>
            <div class="step-image" style="background: var(--brand-pale); aspect-ratio: 1; border-radius: var(--radius-xl); display: flex; align-items: center; justify-content: center; color: var(--brand);">
              <span>1</span>
            </div>
            <h3 class="step-title" style="margin: 0.5rem 0;">Langkah 1</h3>
            <p class="step-desc" style="font-size: 0.875rem;">Deskripsi</p>
          </div>
        </div>
      </section>
      <section class="showcase" style="padding: 2rem 0; background: var(--neutral-50);">
        <div class="section-header">
          <div class="section-tag">Tampilan Sistem</div>
          <h2 class="section-title">Showcase Smart Garden</h2>
        </div>
        <div class="showcase-grid" style="grid-template-columns: 1fr;">
          <div class="showcase-item reveal" style="aspect-ratio: 1; border-radius: var(--radius-xl); overflow: hidden; background: var(--neutral-100);">
            <img src="assets/images/hydroponic.jpg" alt="Showcase" loading="lazy" style="width: 100%; height: 100%; object-fit: cover;">
            <div class="showcase-overlay" style="background: linear-gradient(180deg, transparent 40%, rgba(10, 26, 22, 0.8) 100%); display: flex; align-items: flex-end; padding: 1rem;">
              <div>
                <div class="showcase-tag">Tampil 1</div>
                <h3 class="showcase-title" style="color: var(--neutral-0);">Fitur Utama</h3>
              </div>
            </div>
          </div>
        </div>
      </section>
      <section class="cta" style="background: var(--brand); padding: 2rem 0;">
        <div class="cta-content" style="max-width: 48rem; margin: 0 auto; color: var(--neutral-950); text-align: center;">
          <h2 class="cta-title" style="font-size: 2rem; margin-bottom: 1rem;">SMART GARDEN</h2>
          <p class="cta-desc" style="font-size: 1.25rem; margin-bottom: 1.5rem;">Platform IoT pertanian presisi dengan sensor multi-parameter dan AI prediktif.</p>
          <div class="cta-buttons" style="justify-content: center; gap: 1rem;">
            <button class="btn btn-primary" style="background: var(--brand-accent); color: var(--neutral-950);">Buka Versi Demo</button>
            <button class="btn btn-outline" style="border-color: var(--neutral-950); color: var(--neutral-950);">Lainnya</button>
          </div>
        </div>
      </section>
    </main>
    <footer class="footer" style="background: var(--neutral-950); color: var(--neutral-300);">
      <div class="footer-bg" style="opacity: 0.15; inset: 0;"></div>
      <div class="footer-content" style="position: relative; z-index: var(--z-footer); padding: 2rem 0 1rem;">
        <div class="footer-grid" style="display: grid; gap: 1rem; margin-bottom: 1rem;">
          <div class="footer-brand" style="text-align: center;">
            <a href="#" class="logo" style="color: var(--brand-ink); margin-bottom: 0.5rem;">
              <div class="logo-mark" style="background: var(--brand);"></div>
              Smart Garden
            </a>
            <p class="footer-desc" style="font-size: 0.875rem; color: var(--neutral-400); max-width: 20rem; margin: 0 auto;">Platform IoT pertanian presisi dengan sensor multi-parameter, AI prediktif, dan kontrol irigasi otomatis. Solusi lengkap untuk petani modern.</p>
          </div>
          <div>
            <h4 class="footer-title" style="font-size: 1rem; color: var(--brand-ink); margin-bottom: 0.5rem;">Produk</h4>
            <ul class="footer-links" style="font-size: 0.875rem; color: var(--neutral-400); gap: 0.25rem;">
              <li><a href="#kapasitas" style="color: var(--neutral-400);">Kapasitas</a></li>
              <li><a href="#cara-kerja" style="color: var(--neutral-400);">Cara Kerja</a></li>
            </ul>
          </div>
          <div>
            <h4 class="footer-title" style="font-size: 1rem; color: var(--brand-ink); margin-bottom: 0.5rem;">Kontak</h4>
            <div class="footer-contact" style="font-size: 0.875rem; color: var(--neutral-400); gap: 0.5rem;">
              <div class="contact-item" style="display: flex; align-items: center; gap: 0.5rem;">
                <span class="contact-icon" aria-label="Email">📧</span>
                <a href="mailto:support@smartgarden.example.com" style="color: var(--neutral-400);">support@smartgarden.example.com</a>
              </div>
              <div class="contact-item" style="display: flex; align-items: center; gap: 0.5rem;">
                <span class="contact-icon" aria-label="Phone">📞</span>
                <span style="color: var(--neutral-400);">+62 812-3456-7890</span>
              </div>
            </div>
          </div>
        </div>
        <div class="footer-bottom" style="padding-top: 1rem; border-top: 1px solid var(--neutral-800); display: flex; justify-content: space-between; align-items: center; text-align: left;">
          <p class="footer-copyright" style="font-size: 0.75rem; color: var(--neutral-500);">© 2026 Smart Garden · Pertanian Cerdas untuk Masa Depan Berkelanjutan.</p>
          <div class="footer-legal" style="display: flex; gap: 1rem;">
            <a href="#" style="font-size: 0.75rem; color: var(--neutral-500);">Kebijakan Privasi</a>
            <a href="#" style="font-size: 0.75rem; color: var(--neutral-500);">Syarat Layanan</a>
          </div>
        </div>
      </div>
    </footer>
  `;
  container.appendChild(fallback);
}

// Theme toggle
// ==========================================================================
function toggleTheme() {
  currentTheme = currentTheme === 'light' ? 'dark' : 'light';
  document.documentElement.setAttribute('data-theme', currentTheme);

  // Update Three.js background
  if (scene) {
    scene.background = new THREE.Color(currentTheme === 'dark' ? 0x0A1A16 : 0xF5FBF8);
  }

  // Update theme toggle icon
  const themeToggle = document.getElementById('theme-toggle');
  if (themeToggle) {
    if (currentTheme === 'dark') {
      themeToggle.innerHTML = `<svg width="1.25rem" height="1.25rem" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <path d="M21 15a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V3a2 2 0 0 1 2-2h6l2 3h14a2 2 0 0 1 2 2z" />
        <path d="M13 21v-2a2 2 0 0 0-2-2H3a2 2 0 0 0-2 2v2" />
        <circle cx="8" cy="16" r="5" />
        <path d="M22 7l-5-5" />
      </svg>`;
    } else {
      themeToggle.innerHTML = `<svg width="1.25rem" height="1.25rem" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <circle cx="12" cy="12" r="5" />
        <path d="M12 1v2M12 21v2M4.22 4.22l1.42 1.42M18.36 18.36l1.42 1.42M1 12h2M21 12h2M4.22 19.78l1.42-1.42M18.36 5.64l1.42-1.42" />
      </svg>`;
    }
  }
}

// ==========================================================================
// Initialize hero video - full-screen background video with content on top
// ==========================================================================
function initHeroVideo() {
  const videos = document.querySelectorAll('hero video');
  // Actually the video is inside .hero-video-wrapper, select it properly
  const heroVideo = document.querySelector('.hero-video-wrapper video');
  if (!heroVideo) return;

  // Ensure video plays inline and is muted
  heroVideo.muted = true;
  heroVideo.playsinline = true;
  heroVideo.loop = true;

  // Set video to fill the hero wrapper (positioned absolute within relative wrapper)
  function setVideoSize() {
    heroVideo.style.width = '100%';
    heroVideo.style.height = '100%';
    heroVideo.style.objectFit = 'cover';
    // Position absolute within relative .hero-video-wrapper
    heroVideo.style.position = 'absolute';
    heroVideo.style.top = 0;
    heroVideo.style.left = 0;
    heroVideo.style.zIndex = 0;
  }

  setVideoSize();
  window.addEventListener('resize', setVideoSize);

  // Hide video controls and prevent default mobile controls
  heroVideo.setAttribute('controls', 'none');
  heroVideo.style.opacity = 1;

  // On mobile, we may need to user gesture to start video play
  // The autoplay + muted should work on most mobile browsers now
}

// ==========================================================================
// Initialize capability card hover effects
// ==========================================================================
function initCapabilityHoverEffects() {
  const cards = document.querySelectorAll('.capability-card');
  cards.forEach(card => {
    card.addEventListener('mouseenter', () => {
      const tag = card.querySelector('.capability-tag');
      if (tag) {
        tag.style.transition = 'transform 0.3s ease';
        tag.style.transform = 'translateY(-2px)';
      }
    });

    card.addEventListener('mouseleave', () => {
      const tag = card.querySelector('.capability-tag');
      if (tag) {
        tag.style.transform = 'translateY(0)';
      }
    });
  });
}

// ==========================================================================
// Initialize CTA button interactions
// ==========================================================================
function initCTAInteractions() {
  const ctaButtons = document.querySelectorAll('.cta button');
  ctaButtons.forEach(btn => {
    btn.addEventListener('click', (e) => {
      // Add ripple effect
      const ripple = document.createElement('span');
      ripple.className = 'ripple';
      btn.appendChild(ripple);

      setTimeout(() => {
        ripple.remove();
      }, 600);
    });
  });
}

// ==========================================================================
// Initialize scroll reveal
// ==========================================================================
function initScrollReveal() {
  const reveals = document.querySelectorAll('.reveal');
  const revealObserver = new IntersectionObserver(
    (entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('visible');
        }
      });
    },
    {
      threshold: 0.1,
      rootMargin: '0px 0px -50px 0px',
    }
  );

  reveals.forEach(el => revealObserver.observe(el));
}

// ==========================================================================
// Startup: Initialize Three.js background, then render UI
// ==========================================================================
document.addEventListener('DOMContentLoaded', () => {
  // Safely initialize Three.js (background visualization)
  // If Three.js fails to load, UI will still render completely
  function initThreeJSSafely() {
    if (typeof THREE === 'undefined') {
      console.warn('Three.js not yet available, skipping background visualization');
      // Continue without Three.js - UI will render normally
      return;
    }
    try {
      initThreeJS();
    } catch (e) {
      console.error('Three.js initialization failed, continuing without background visualization', e);
    }
  }

  initThreeJSSafely();

  // Start animation loop only if Three.js initialized successfully
  function animateGarden() {
    if (!gardenGroup || !scene) {
      // Three.js not available, skip animation
      requestAnimationFrame(animateGarden);
      return;
    }

    const now = performance.now() / 1000;

    // Rotate gateway
    if (gatewayGroup) {
      gatewayGroup.rotation.y = now * 0.1;
    }

    // Rotate sensor values visualization
    if (soilGroup) {
      soilGroup.rotation.y = now * 0.2;
    }

    if (renderer && scene && camera) {
      renderer.render(scene, camera);
    }

    requestAnimationFrame(animateGarden);
  }
  animateGarden();

  // Initialize UI - ALWAYS runs, regardless of Three.js status
  renderApp();

  // Theme toggle
  const themeToggle = document.getElementById('theme-toggle');
  if (themeToggle) {
    themeToggle.addEventListener('click', toggleTheme);
  }

  // Initialize capability card hover effects
  initCapabilityHoverEffects();

  // Initialize CTA button interactions
  initCTAInteractions();

  // Initialize scroll reveal
  initScrollReveal();
});

// ==========================================================================
// Fallback: If Three.js fails to initialize, still show UI
// ==========================================================================
window.addEventListener('error', (e) => {
  if (e.target && e.target.src && e.target.src.includes('three.min.js')) {
    console.error('Three.js failed to load, but UI will still work', e);
    // UI will still render since Three.js is only for visualization
    // renderApp() already ran on DOMContentLoaded, so UI is already in place
  }
});

// Ensure Three.js loads properly - if it hasn't loaded after DOMContentLoaded
// and THREE is still undefined, mark it as unavailable
setTimeout(() => {
  if (typeof THREE === 'undefined') {
    console.warn('Three.js did not load within timeout period. UI will function without background visualization.');
  }
}, 5000);

// GSAP ScrollTrigger initialization - NO LONGER NEEDED for video hero
// The new hero is a full-screen video with content overlaid.
// ScrollTrigger was only needed for the chapter-based hero structure.
// The scroll indicator at the bottom simply scrolls the page normally.

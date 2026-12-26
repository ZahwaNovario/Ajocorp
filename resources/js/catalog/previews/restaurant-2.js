(() => {
  const root = document.querySelector('[data-preview-root="restaurant-2"]');
  if (!root) {
    return;
  }

  const PHONE = '6281234567890';
  const CART_KEY = 'tmpl-cart';

  function onReady(callback) {
    if (document.readyState === 'loading') {
      document.addEventListener('DOMContentLoaded', callback, { once: true });
    } else {
      callback();
    }
  }

  function formatLocalDate(date) {
    const year = date.getFullYear();
    const month = String(date.getMonth() + 1).padStart(2, '0');
    const day = String(date.getDate()).padStart(2, '0');
    return `${year}-${month}-${day}`;
  }

  /* ---------------- HOURS TICKER ---------------- */

  function updateHours() {
    const now = new Date();
    const minutes = now.getHours() * 60 + now.getMinutes();
    const open = minutes >= 7 * 60 && minutes < 22 * 60;
    const label = open ? 'Buka - tutup 22.00' : 'Tutup - buka 07.00';

    root.querySelectorAll('[data-hours-ticker]').forEach((ticker) => {
      const dot = ticker.querySelector('[data-hours-dot]');
      const text = ticker.querySelector('[data-hours-label]');

      if (dot) {
        dot.classList.toggle('kopi-nav-dot--open', open);
        dot.classList.toggle('kopi-nav-dot--closed', !open);
      }
      if (text) {
        text.textContent = label;
      }
    });
  }

  /* ---------------- TODAY'S BREW ---------------- */

  function updateTodayBrew() {
    const ticker = root.querySelector('[data-brews]');
    if (!ticker) {
      return;
    }

    let brews = [];
    try {
      brews = JSON.parse(ticker.dataset.brews || '[]');
    } catch {
      return;
    }

    if (!Array.isArray(brews) || !brews.length) {
      return;
    }

    const brew = brews[new Date().getDay() % brews.length];
    root.querySelectorAll('[data-today-brew]').forEach((node) => {
      node.textContent = brew;
    });
  }

  /* ---------------- MENU FILTER ---------------- */

  function setupMenuFilter() {
    const pills = Array.from(root.querySelectorAll('[data-menu-filter]'));
    const cards = Array.from(root.querySelectorAll('[data-menu-card]'));
    const count = root.querySelector('[data-menu-count]');

    if (!pills.length) {
      return;
    }

    function applyFilter(filter) {
      let visible = 0;

      pills.forEach((pill) => {
        const active = pill.dataset.menuFilter === filter;
        pill.classList.toggle('kopi-pill--active', active);
        pill.setAttribute('aria-pressed', active ? 'true' : 'false');
      });

      cards.forEach((card) => {
        const show = filter === 'Semua' || card.dataset.category === filter;
        card.hidden = !show;
        if (show) {
          visible += 1;
        }
      });

      if (count) {
        count.textContent = String(visible);
      }
    }

    pills.forEach((pill) => {
      pill.addEventListener('click', () => applyFilter(pill.dataset.menuFilter || 'Semua'));
    });
  }

  /* ---------------- CART UI ---------------- */

  function updateCartUi(count, total) {
    const badge = root.querySelector('[data-cart-count]');
    const bar = root.querySelector('[data-cart-bar]');
    const summary = root.querySelector('[data-cart-bar-summary]');

    if (badge) {
      badge.textContent = String(count);
      badge.hidden = count <= 0;
    }

    if (bar) {
      bar.hidden = count <= 0;
    }

    if (summary) {
      summary.textContent = `${count} item - Rp ${Number(total || 0).toLocaleString('id-ID')}`;
    }
  }

  function setupCart() {
    document.addEventListener('preview:cart-change', (event) => {
      const detail = (event && event.detail) || {};
      if (detail.storageKey && detail.storageKey !== CART_KEY) {
        return;
      }
      updateCartUi(Number(detail.count) || 0, Number(detail.total) || 0);
    });

    function syncFromApi() {
      const cart = window.AjoTemplateCart;
      if (cart && typeof cart.count === 'function' && typeof cart.total === 'function') {
        updateCartUi(Number(cart.count()) || 0, Number(cart.total()) || 0);
        return true;
      }
      return false;
    }

    if (!syncFromApi()) {
      window.setTimeout(syncFromApi, 60);
    }

    const checkoutButton = root.querySelector('[data-cart-bar-checkout]');
    if (checkoutButton) {
      checkoutButton.addEventListener('click', () => {
        const cart = window.AjoTemplateCart;
        if (cart && typeof cart.checkout === 'function') {
          cart.checkout();
        }
      });
    }
  }

  /* ---------------- RESERVATION ---------------- */

  function setupReservation() {
    const form = root.querySelector('[data-reservation-form]');
    if (!form) {
      return;
    }

    const field = (name) => form.querySelector(`[data-res-field="${name}"]`);
    const dateInput = field('tanggal');
    const nameInput = field('nama');
    const phoneInput = field('phone');
    const noteInput = field('catatan');
    const guestsValue = form.querySelector('[data-res-guests]');
    const decButton = form.querySelector('[data-stepper="dec"]');
    const incButton = form.querySelector('[data-stepper="inc"]');
    const submitButton = form.querySelector('[data-res-submit]');
    const submitLabel = form.querySelector('[data-res-submit-label]');
    const slotButtons = Array.from(form.querySelectorAll('[data-res-slot]'));

    if (!dateInput || !nameInput || !phoneInput || !submitButton) {
      return;
    }

    dateInput.min = formatLocalDate(new Date());

    const state = {
      tanggal: '',
      waktu: '',
      tamu: 2,
      catatan: '',
      success: false,
    };

    function isValid() {
      return Boolean(
        state.tanggal
        && state.waktu
        && nameInput.value.trim() !== ''
        && phoneInput.value.trim() !== ''
      );
    }

    function sync() {
      if (guestsValue) {
        guestsValue.textContent = String(state.tamu);
      }
      if (decButton) {
        decButton.disabled = state.tamu <= 1;
      }
      if (incButton) {
        incButton.disabled = state.tamu >= 20;
      }
      if (submitLabel) {
        submitLabel.textContent = state.success ? 'Terima kasih! WhatsApp terbuka.' : 'Kirim via WhatsApp';
      }
      submitButton.disabled = !isValid() || state.success;
    }

    slotButtons.forEach((button) => {
      button.addEventListener('click', () => {
        state.waktu = button.dataset.resSlot || '';
        slotButtons.forEach((slot) => {
          const active = slot.dataset.resSlot === state.waktu;
          slot.classList.toggle('kopi-chip--active', active);
          slot.setAttribute('aria-pressed', active ? 'true' : 'false');
        });
        sync();
      });
    });

    if (decButton) {
      decButton.addEventListener('click', () => {
        state.tamu = Math.max(1, state.tamu - 1);
        sync();
      });
    }

    if (incButton) {
      incButton.addEventListener('click', () => {
        state.tamu = Math.min(20, state.tamu + 1);
        sync();
      });
    }

    dateInput.addEventListener('input', () => {
      state.tanggal = dateInput.value;
      sync();
    });
    nameInput.addEventListener('input', sync);
    phoneInput.addEventListener('input', sync);

    if (noteInput) {
      noteInput.addEventListener('input', () => {
        state.catatan = noteInput.value;
      });
    }

    form.addEventListener('submit', (event) => {
      event.preventDefault();

      if (!isValid() || state.success) {
        sync();
        return;
      }

      const lines = [
        'Halo Kopi Rumah, saya mau reservasi tempat duduk:',
        '',
        `Tanggal: ${state.tanggal}`,
        `Jam: ${state.waktu}`,
        `Jumlah: ${state.tamu} orang`,
        `Nama: ${nameInput.value.trim()}`,
        `WhatsApp: ${phoneInput.value.trim()}`,
      ];

      if (state.catatan.trim() !== '') {
        lines.push(`Catatan: ${state.catatan.trim()}`);
      }

      const url = `https://wa.me/${PHONE}?text=${encodeURIComponent(lines.join('\n'))}`;

      state.success = true;
      sync();

      window.setTimeout(() => {
        window.open(url, '_blank', 'noopener,noreferrer');
        state.success = false;
        sync();
      }, 1200);
    });

    sync();
  }

  /* ---------------- SMOOTH SCROLL ---------------- */

  function setupScrollLinks() {
    root.querySelectorAll('[data-scroll-link]').forEach((link) => {
      link.addEventListener('click', (event) => {
        const href = link.getAttribute('href') || '';
        if (!href.startsWith('#') || href === '#') {
          return;
        }
        const target = root.querySelector(href);
        if (!target) {
          return;
        }
        event.preventDefault();
        const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        const top = target.getBoundingClientRect().top + window.scrollY - 80;
        window.scrollTo({ top, behavior: reduced ? 'auto' : 'smooth' });
      });
    });
  }

  /* ---------------- 3D CUP ---------------- */

  let mouseX = 0;
  let mouseY = 0;

  function setupMouseTracking() {
    root.addEventListener('mousemove', (event) => {
      const rect = root.getBoundingClientRect();
      if (rect.width === 0 || rect.height === 0) {
        return;
      }
      mouseX = ((event.clientX - rect.left) / rect.width) * 2 - 1;
      mouseY = -(((event.clientY - rect.top) / rect.height) * 2 - 1);
    });
  }

  function initCup() {
    const canvas = root.querySelector('.kopi-hero__cup-canvas');
    if (!(canvas instanceof HTMLCanvasElement)) {
      return;
    }

    const rect = canvas.getBoundingClientRect();
    if (rect.width === 0 || rect.height === 0) {
      return;
    }

    const dpr = Math.min(window.devicePixelRatio || 1, 2);
    canvas.width = rect.width * dpr;
    canvas.height = rect.height * dpr;

    let gl = null;
    try {
      gl = canvas.getContext('webgl2') || canvas.getContext('webgl');
    } catch {
      return;
    }
    if (!gl) {
      return;
    }

    const vs = `
      attribute vec2 aPos;
      attribute float aType;
      attribute float aSeed;
      uniform float uTime;
      uniform vec2 uMouse;
      varying float vAlpha;
      varying float vType;
      void main() {
        vec2 p = aPos;
        float t = uTime;
        if (aType < 0.5) {
          // cup body vertices
          p += uMouse * 0.04;
          vAlpha = 0.9;
        } else {
          // steam particles
          float life = fract(t * 0.15 + aSeed);
          float y = life * 1.4;
          float x = sin(t * 0.8 + aSeed * 6.28) * 0.06 * (1.0 - life);
          p = aPos + vec2(x + uMouse.x * 0.02, y);
          vAlpha = (1.0 - life) * 0.35;
        }
        vType = aType;
        gl_Position = vec4(p, 0.0, 1.0);
        gl_PointSize = aType < 0.5 ? 1.0 : mix(24.0, 8.0, fract(aSeed + t * 0.15));
      }
    `;
    const fs = `
      precision mediump float;
      varying float vAlpha;
      varying float vType;
      void main() {
        if (vType < 0.5) discard;
        float d = length(gl_PointCoord - vec2(0.5));
        float a = smoothstep(0.5, 0.0, d) * vAlpha;
        gl_FragColor = vec4(0.95, 0.92, 0.85, a);
      }
    `;

    const vert = gl.createShader(gl.VERTEX_SHADER);
    const frag = gl.createShader(gl.FRAGMENT_SHADER);
    if (!vert || !frag) {
      return;
    }

    gl.shaderSource(vert, vs);
    gl.compileShader(vert);
    gl.shaderSource(frag, fs);
    gl.compileShader(frag);

    const program = gl.createProgram();
    if (!program) {
      return;
    }
    gl.attachShader(program, vert);
    gl.attachShader(program, frag);
    gl.linkProgram(program);

    // Build cup geometry: lathe profile (silhouette of cup + saucer).
    const cupProfile = [];

    const saucerPts = [[-0.35, -0.55], [-0.3, -0.58], [0.3, -0.58], [0.35, -0.55]];
    for (const pt of saucerPts) {
      cupProfile.push(pt[0], pt[1], 0.0, 0.0);
    }

    const cupPts = [
      [-0.22, -0.5], [-0.2, -0.35], [-0.18, -0.15], [-0.16, 0.0],
      [-0.14, 0.12], [-0.12, 0.18], [-0.1, 0.2],
      [0.1, 0.2], [0.12, 0.18], [0.14, 0.12],
      [0.16, 0.0], [0.18, -0.15], [0.2, -0.35], [0.22, -0.5],
    ];
    for (const pt of cupPts) {
      cupProfile.push(pt[0], pt[1], 0.0, 0.0);
    }

    const coffeePts = [[-0.1, 0.19], [0.0, 0.2], [0.1, 0.19]];
    for (const pt of coffeePts) {
      cupProfile.push(pt[0], pt[1], 0.0, 0.0);
    }

    const handlePts = [
      [0.22, 0.1], [0.28, 0.05], [0.3, -0.05], [0.28, -0.15], [0.22, -0.2],
    ];
    for (const pt of handlePts) {
      cupProfile.push(pt[0], pt[1], 0.0, 0.0);
    }

    // Steam particles (50 particles at cup rim).
    const steamPts = [];
    for (let i = 0; i < 50; i += 1) {
      const sx = (Math.random() - 0.5) * 0.18;
      const sy = 0.2 + Math.random() * 0.05;
      steamPts.push(sx, sy, 1.0, Math.random());
    }

    const allData = new Float32Array([...cupProfile, ...steamPts]);
    const buffer = gl.createBuffer();
    if (!buffer) {
      return;
    }
    gl.bindBuffer(gl.ARRAY_BUFFER, buffer);
    gl.bufferData(gl.ARRAY_BUFFER, allData, gl.STATIC_DRAW);

    const cupVertexCount = cupProfile.length / 4;
    const totalVertices = cupVertexCount + steamPts.length / 4;

    const posLocation = gl.getAttribLocation(program, 'aPos');
    const typeLocation = gl.getAttribLocation(program, 'aType');
    const seedLocation = gl.getAttribLocation(program, 'aSeed');
    const timeLocation = gl.getUniformLocation(program, 'uTime');
    const mouseLocation = gl.getUniformLocation(program, 'uMouse');

    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const startTime = performance.now();
    let inView = true;

    const observer = new IntersectionObserver(
      (entries) => {
        inView = entries[0] ? entries[0].isIntersecting : false;
      },
      { threshold: 0.05 },
    );
    observer.observe(canvas);

    function tick() {
      window.requestAnimationFrame(tick);
      if (!inView) {
        return;
      }

      const elapsed = reducedMotion ? 0 : (performance.now() - startTime) / 1000;

      gl.viewport(0, 0, gl.drawingBufferWidth, gl.drawingBufferHeight);
      gl.clearColor(0, 0, 0, 0);
      gl.clear(gl.COLOR_BUFFER_BIT);
      gl.enable(gl.BLEND);
      gl.blendFunc(gl.SRC_ALPHA, gl.ONE_MINUS_SRC_ALPHA);
      gl.useProgram(program);
      gl.bindBuffer(gl.ARRAY_BUFFER, buffer);

      const stride = 16;
      gl.enableVertexAttribArray(posLocation);
      gl.vertexAttribPointer(posLocation, 2, gl.FLOAT, false, stride, 0);
      gl.enableVertexAttribArray(typeLocation);
      gl.vertexAttribPointer(typeLocation, 1, gl.FLOAT, false, stride, 8);
      gl.enableVertexAttribArray(seedLocation);
      gl.vertexAttribPointer(seedLocation, 1, gl.FLOAT, false, stride, 12);
      gl.uniform1f(timeLocation, elapsed);
      gl.uniform2f(mouseLocation, mouseX, mouseY);

      gl.drawArrays(gl.LINE_LOOP, 0, cupVertexCount);
      gl.drawArrays(gl.POINTS, cupVertexCount, totalVertices - cupVertexCount);
    }

    tick();
  }

  onReady(() => {
    updateHours();
    window.setInterval(updateHours, 30000);
    updateTodayBrew();

    setupMenuFilter();
    setupCart();
    setupReservation();
    setupScrollLinks();
    setupMouseTracking();

    window.setTimeout(initCup, 80);
  });
})();

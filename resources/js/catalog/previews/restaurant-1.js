(() => {
  const root = document.querySelector('[data-preview-root="restaurant-1"]');
  if (!root) {
    return;
  }

  const PHONE = '6285188627365';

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
    const day = now.getDay();
    const minutes = now.getHours() * 60 + now.getMinutes();
    const openTime = 18 * 60;
    const closeTime = 22 * 60 + 30;

    let open = false;
    let label = '';

    if (day === 0) {
      label = 'Tutup - buka Selasa 18.00';
    } else if (day === 1) {
      label = 'Tutup - buka besok 18.00';
    } else if (minutes >= openTime && minutes < closeTime) {
      open = true;
      label = 'Buka - last seating 21.00';
    } else if (day === 6) {
      label = 'Tutup - buka Selasa 18.00';
    } else {
      label = 'Tutup - buka besok 18.00';
    }

    root.querySelectorAll('[data-hours-ticker]').forEach((ticker) => {
      const dot = ticker.querySelector('[data-hours-dot]');
      const text = ticker.querySelector('[data-hours-label]');

      if (dot) {
        dot.classList.toggle('sasana-nav-dot--open', open);
        dot.classList.toggle('sasana-nav-dot--closed', !open);
      }
      if (text) {
        text.textContent = label;
      }
    });
  }

  /* ---------------- MENU FILTER ---------------- */

  function setupMenuFilter() {
    const pills = Array.from(root.querySelectorAll('[data-menu-filter]'));
    const dishes = Array.from(root.querySelectorAll('[data-dish-category]'));
    const count = root.querySelector('[data-menu-count]');

    if (!pills.length) {
      return;
    }

    function applyFilter(filter) {
      let visible = 0;

      pills.forEach((pill) => {
        const active = pill.dataset.menuFilter === filter;
        pill.classList.toggle('sasana-pill--active', active);
        pill.setAttribute('aria-pressed', active ? 'true' : 'false');
      });

      dishes.forEach((dish) => {
        const show = filter === 'Semua' || dish.dataset.dishCategory === filter;
        dish.hidden = !show;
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

  /* ---------------- RESERVATION ---------------- */

  function isSunday(dateStr) {
    if (!dateStr) {
      return false;
    }
    return new Date(`${dateStr}T00:00:00`).getDay() === 0;
  }

  function setupReservation() {
    const form = root.querySelector('[data-reservation-form]');
    if (!form) {
      return;
    }

    const field = (name) => form.querySelector(`[data-res-field="${name}"]`);
    const dateInput = field('tanggal');
    const selectInput = field('acara');
    const nameInput = field('nama');
    const phoneInput = field('phone');
    const noteInput = field('catatan');
    const sundayError = form.querySelector('[data-sunday-error]');
    const counter = form.querySelector('[data-char-count]');
    const guestsValue = form.querySelector('[data-res-guests]');
    const decButton = form.querySelector('[data-stepper="dec"]');
    const incButton = form.querySelector('[data-stepper="inc"]');
    const submitButton = form.querySelector('[data-res-submit]');
    const submitLabel = form.querySelector('[data-res-submit-label]');
    const codeElement = form.querySelector('[data-res-code]');
    const slotButtons = Array.from(form.querySelectorAll('[data-res-slot]'));
    const idleLabel = 'Kirim permintaan \u2192';

    if (!dateInput || !nameInput || !phoneInput || !submitButton) {
      return;
    }

    const minDate = new Date();
    minDate.setDate(minDate.getDate() + 1);
    dateInput.min = formatLocalDate(minDate);

    const state = {
      tanggal: '',
      waktu: '',
      tamu: 2,
      acara: '',
      catatan: '',
      success: false,
    };

    const code = (codeElement && codeElement.textContent.trim()) || 'SAS-0000';

    function isValid() {
      return Boolean(
        state.tanggal
        && state.waktu
        && nameInput.value.trim() !== ''
        && phoneInput.value.trim() !== ''
        && !isSunday(state.tanggal)
      );
    }

    function sync() {
      const sunday = isSunday(state.tanggal);

      if (sundayError) {
        sundayError.hidden = !sunday;
      }

      if (guestsValue) {
        guestsValue.textContent = String(state.tamu);
      }
      if (decButton) {
        decButton.disabled = state.tamu <= 2;
      }
      if (incButton) {
        incButton.disabled = state.tamu >= 12;
      }

      if (counter && noteInput) {
        counter.textContent = String(noteInput.value.length);
      }

      if (submitLabel) {
        submitLabel.textContent = state.success ? 'WhatsApp terbuka' : idleLabel;
      }

      submitButton.disabled = !isValid() || state.success;
    }

    slotButtons.forEach((button) => {
      button.addEventListener('click', () => {
        state.waktu = button.dataset.resSlot || '';
        slotButtons.forEach((slot) => {
          const active = slot.dataset.resSlot === state.waktu;
          slot.classList.toggle('sasana-chip--active', active);
          slot.setAttribute('aria-pressed', active ? 'true' : 'false');
        });
        sync();
      });
    });

    if (decButton) {
      decButton.addEventListener('click', () => {
        state.tamu = Math.max(2, state.tamu - 1);
        sync();
      });
    }

    if (incButton) {
      incButton.addEventListener('click', () => {
        state.tamu = Math.min(12, state.tamu + 1);
        sync();
      });
    }

    dateInput.addEventListener('input', () => {
      state.tanggal = dateInput.value;
      sync();
    });
    nameInput.addEventListener('input', sync);
    phoneInput.addEventListener('input', sync);

    if (selectInput) {
      selectInput.addEventListener('change', () => {
        state.acara = selectInput.value;
      });
    }

    if (noteInput) {
      noteInput.addEventListener('input', () => {
        state.catatan = noteInput.value;
        sync();
      });
    }

    form.addEventListener('submit', (event) => {
      event.preventDefault();

      if (!isValid() || state.success) {
        sync();
        return;
      }

      const lines = [
        'Halo Sasana, saya mau reservasi:',
        '',
        `Tanggal: ${state.tanggal}`,
        `Slot: ${state.waktu}`,
        `Tamu: ${state.tamu} orang`,
        `Acara: ${state.acara || 'Makan malam'}`,
        `Nama: ${nameInput.value.trim()}`,
        `WhatsApp: ${phoneInput.value.trim()}`,
      ];

      if (state.catatan.trim() !== '') {
        lines.push(`Catatan: ${state.catatan.trim()}`);
      }

      lines.push('', `Kode reservasi: ${code}`);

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

  /* ---------------- EVENT WHATSAPP ---------------- */

  function setupEventButtons() {
    root.querySelectorAll('[data-event-name]').forEach((button) => {
      button.addEventListener('click', () => {
        const name = button.dataset.eventName || '';
        const message = `Halo Sasana, saya tertarik dengan acara "${name}". Bisa info ketersediaan?`;
        window.open(`https://wa.me/${PHONE}?text=${encodeURIComponent(message)}`, '_blank', 'noopener,noreferrer');
      });
    });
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

  /* ---------------- 3D PARTICLES ---------------- */

  const PARTICLE_SEEDS = [
    { x: -0.7, y: 0.4, freq: 0.18, seed: 0.0 },
    { x: -0.3, y: -0.5, freq: 0.22, seed: 1.4 },
    { x: 0.1, y: 0.3, freq: 0.15, seed: 2.7 },
    { x: 0.4, y: -0.2, freq: 0.25, seed: 4.1 },
    { x: 0.6, y: 0.5, freq: 0.19, seed: 5.5 },
    { x: 0.8, y: -0.4, freq: 0.21, seed: 7.2 },
  ];

  function initParticles() {
    const canvas = root.querySelector('.sasana-hero__particles');
    if (!(canvas instanceof HTMLCanvasElement)) {
      return;
    }

    const rect = canvas.getBoundingClientRect();
    if (rect.width === 0 || rect.height === 0) {
      return;
    }

    const dpr = Math.min(window.devicePixelRatio || 1, 1.5);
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
      attribute float aFreq;
      attribute float aSeed;
      uniform float uTime;
      void main() {
        float t = uTime;
        vec2 p = aPos + vec2(
          sin(t * aFreq + aSeed) * 0.04,
          cos(t * aFreq * 0.7 + aSeed) * 0.06
        ) * 0.6;
        gl_Position = vec4(p, 0.0, 1.0);
        gl_PointSize = 80.0;
      }
    `;
    const fs = `
      precision mediump float;
      void main() {
        float d = length(gl_PointCoord - vec2(0.5));
        float a = smoothstep(0.5, 0.0, d) * 0.5;
        gl_FragColor = vec4(0.247, 0.353, 0.227, a);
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

    const data = [];
    for (const p of PARTICLE_SEEDS) {
      data.push(p.x, p.y, p.freq, p.seed);
    }

    const buffer = gl.createBuffer();
    if (!buffer) {
      return;
    }
    gl.bindBuffer(gl.ARRAY_BUFFER, buffer);
    gl.bufferData(gl.ARRAY_BUFFER, new Float32Array(data), gl.STATIC_DRAW);

    const posLocation = gl.getAttribLocation(program, 'aPos');
    const freqLocation = gl.getAttribLocation(program, 'aFreq');
    const seedLocation = gl.getAttribLocation(program, 'aSeed');
    const timeLocation = gl.getUniformLocation(program, 'uTime');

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

      gl.enableVertexAttribArray(posLocation);
      gl.vertexAttribPointer(posLocation, 2, gl.FLOAT, false, 16, 0);
      gl.enableVertexAttribArray(freqLocation);
      gl.vertexAttribPointer(freqLocation, 1, gl.FLOAT, false, 16, 8);
      gl.enableVertexAttribArray(seedLocation);
      gl.vertexAttribPointer(seedLocation, 1, gl.FLOAT, false, 16, 12);
      gl.uniform1f(timeLocation, elapsed);
      gl.drawArrays(gl.POINTS, 0, PARTICLE_SEEDS.length);
    }

    tick();
  }

  onReady(() => {
    updateHours();
    window.setInterval(updateHours, 30000);

    setupMenuFilter();
    setupReservation();
    setupEventButtons();
    setupScrollLinks();

    window.setTimeout(initParticles, 80);
  });
})();

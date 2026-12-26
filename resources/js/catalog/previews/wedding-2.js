(() => {
  const root = document.querySelector('[data-preview-root="wedding-2"]');
  if (!root) {
    return;
  }

  const PREFIX = 'db';
  const WHATSAPP_PHONE = '6285188627365';
  const LIVE_STREAM_MESSAGE = 'Halo, saya mau link live streaming pernikahan Dita & Budi.';

  const copiedTimers = new WeakMap();

  function onReady(callback) {
    if (document.readyState === 'loading') {
      document.addEventListener('DOMContentLoaded', callback, { once: true });
    } else {
      callback();
    }
  }

  function openLightbox(index) {
    root.dispatchEvent(new CustomEvent('preview:lightbox-open', {
      detail: { index },
      bubbles: true,
    }));
  }

  function markCopied(bank) {
    const copyIcon = bank.querySelector('[data-bank-icon="copy"]');
    const checkIcon = bank.querySelector('[data-bank-icon="check"]');
    const label = bank.querySelector('[data-bank-label]');

    bank.classList.add(`${PREFIX}-bank--copied`);
    if (copyIcon) copyIcon.style.display = 'none';
    if (checkIcon) checkIcon.style.display = 'inline-flex';
    if (label) label.textContent = 'Tersalin';

    const existing = copiedTimers.get(bank);
    if (existing) window.clearTimeout(existing);

    const timer = window.setTimeout(() => {
      bank.classList.remove(`${PREFIX}-bank--copied`);
      if (copyIcon) copyIcon.style.display = 'inline-flex';
      if (checkIcon) checkIcon.style.display = 'none';
      if (label) label.textContent = 'Salin';
      copiedTimers.delete(bank);
    }, 1800);

    copiedTimers.set(bank, timer);
  }

  function setupCopyButtons() {
    root.querySelectorAll('[data-copy-bank]').forEach((button) => {
      button.addEventListener('click', async () => {
        const bank = button.closest('[data-bank-id]');
        if (!bank) return;

        const text = `${bank.dataset.bankName || ''} ${bank.dataset.bankNumber || ''} a.n. ${bank.dataset.bankHolder || ''}`;
        try {
          if (navigator.clipboard && typeof navigator.clipboard.writeText === 'function') {
            await navigator.clipboard.writeText(text);
          }
        } catch {
          // Keep the visual confirmation even when clipboard access is unavailable.
        }

        markCopied(bank);
      });
    });
  }

  function setupGallery() {
    root.querySelectorAll('[data-lightbox-index]').forEach((button) => {
      button.addEventListener('click', () => {
        const index = Number.parseInt(button.dataset.lightboxIndex || '', 10);
        if (Number.isNaN(index)) return;
        openLightbox(index);
      });
    });
  }

  function downloadICS() {
    const event = [
      'BEGIN:VCALENDAR',
      'VERSION:2.0',
      'PRODID:-//AjoClub//Wedding//ID',
      'BEGIN:VEVENT',
      'UID:dita-budi-wedding-2026@ajoclub.id',
      'DTSTAMP:20260101T000000Z',
      'DTSTART:20260620T020000Z',
      'DTEND:20260620T140000Z',
      'SUMMARY:Akad Nikah & Resepsi Dita & Budi',
      'DESCRIPTION:Pernikahan Dita & Budi, Sabtu 20 Juni 2026, Jakarta. Akad 09:00 di Masjid Raya Al-Azhar, Resepsi 12:00 di Hotel Mulia Senayan.',
      'LOCATION:Masjid Raya Al-Azhar, Jakarta Selatan',
      'END:VEVENT',
      'END:VCALENDAR',
    ].join('\r\n');

    const blob = new Blob([event], { type: 'text/calendar;charset=utf-8' });
    const url = URL.createObjectURL(blob);
    const link = document.createElement('a');
    link.href = url;
    link.download = 'dita-budi-wedding.ics';
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
    URL.revokeObjectURL(url);
  }

  function openLiveStream() {
    const url = `https://wa.me/${WHATSAPP_PHONE}?text=${encodeURIComponent(LIVE_STREAM_MESSAGE)}`;
    window.open(url, '_blank', 'noopener,noreferrer');
  }

  function setupActions() {
    const icsButton = root.querySelector('[data-download-ics]');
    if (icsButton) icsButton.addEventListener('click', downloadICS);

    const liveButton = root.querySelector('[data-open-live-stream]');
    if (liveButton) liveButton.addEventListener('click', openLiveStream);
  }

  function initTorus() {
    const canvas = root.querySelector('.db-hero__torus');
    if (!(canvas instanceof HTMLCanvasElement)) return;

    const rect = canvas.getBoundingClientRect();
    if (rect.width === 0 || rect.height === 0) return;

    const dpr = Math.min(window.devicePixelRatio || 1, 1.5);
    canvas.width = rect.width * dpr;
    canvas.height = rect.height * dpr;

    let gl = null;
    try {
      gl = canvas.getContext('webgl2') || canvas.getContext('webgl');
    } catch {
      return;
    }
    if (!gl) return;

    const aspect = rect.width / rect.height;
    const seg = 64;
    const tubeSeg = 24;
    const R = 0.38;
    const r = 0.12;
    const verts = [];

    for (let i = 0; i <= seg; i += 1) {
      const u = (i / seg) * Math.PI * 2;
      for (let j = 0; j <= tubeSeg; j += 1) {
        const v = (j / tubeSeg) * Math.PI * 2;
        const x = (R + r * Math.cos(v)) * Math.cos(u);
        const y = (R + r * Math.cos(v)) * Math.sin(u);
        const z = r * Math.sin(v);
        verts.push(x, y, z);
      }
    }

    const indices = [];
    for (let i = 0; i < seg; i += 1) {
      for (let j = 0; j < tubeSeg; j += 1) {
        const a = i * (tubeSeg + 1) + j;
        const b = a + tubeSeg + 1;
        indices.push(a, b, a + 1);
        indices.push(b, b + 1, a + 1);
      }
    }

    const vs = `
      attribute vec3 aPos;
      uniform float uTime;
      uniform float uAspect;
      void main() {
        float c = cos(uTime * 0.12);
        float s = sin(uTime * 0.12);
        vec3 p = aPos;
        p.xz = mat2(c, s, -s, c) * p.xz;
        float c2 = cos(uTime * 0.06 + 1.5);
        float s2 = sin(uTime * 0.06 + 1.5);
        p.yz = mat2(c2, s2, -s2, c2) * p.yz;
        p.x /= uAspect;
        gl_Position = vec4(p * 0.85, 1.0);
      }
    `;
    const fs = `
      precision mediump float;
      void main() {
        gl_FragColor = vec4(0.28, 0.36, 0.55, 0.07);
      }
    `;

    const vert = gl.createShader(gl.VERTEX_SHADER);
    const frag = gl.createShader(gl.FRAGMENT_SHADER);
    if (!vert || !frag) return;

    gl.shaderSource(vert, vs);
    gl.compileShader(vert);
    gl.shaderSource(frag, fs);
    gl.compileShader(frag);

    const program = gl.createProgram();
    if (!program) return;
    gl.attachShader(program, vert);
    gl.attachShader(program, frag);
    gl.linkProgram(program);

    const vertexBuffer = gl.createBuffer();
    if (!vertexBuffer) return;
    gl.bindBuffer(gl.ARRAY_BUFFER, vertexBuffer);
    gl.bufferData(gl.ARRAY_BUFFER, new Float32Array(verts), gl.STATIC_DRAW);

    const indexBuffer = gl.createBuffer();
    if (!indexBuffer) return;
    gl.bindBuffer(gl.ELEMENT_ARRAY_BUFFER, indexBuffer);
    gl.bufferData(gl.ELEMENT_ARRAY_BUFFER, new Uint16Array(indices), gl.STATIC_DRAW);

    const posLocation = gl.getAttribLocation(program, 'aPos');
    const timeLocation = gl.getUniformLocation(program, 'uTime');
    const aspectLocation = gl.getUniformLocation(program, 'uAspect');
    const startTime = performance.now();

    function tick() {
      const elapsed = (performance.now() - startTime) / 1000;

      gl.viewport(0, 0, gl.drawingBufferWidth, gl.drawingBufferHeight);
      gl.clearColor(0, 0, 0, 0);
      gl.clear(gl.COLOR_BUFFER_BIT);
      gl.enable(gl.BLEND);
      gl.blendFunc(gl.SRC_ALPHA, gl.ONE_MINUS_SRC_ALPHA);
      gl.useProgram(program);
      gl.bindBuffer(gl.ARRAY_BUFFER, vertexBuffer);
      gl.enableVertexAttribArray(posLocation);
      gl.vertexAttribPointer(posLocation, 3, gl.FLOAT, false, 12, 0);
      gl.uniform1f(timeLocation, elapsed);
      gl.uniform1f(aspectLocation, aspect);
      gl.drawElements(gl.LINES, indices.length, gl.UNSIGNED_SHORT, 0);

      window.requestAnimationFrame(tick);
    }

    tick();
  }

  onReady(() => {
    setupCopyButtons();
    setupGallery();
    setupActions();

    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (!reducedMotion) {
      window.setTimeout(initTorus, 100);
    }
  });
})();

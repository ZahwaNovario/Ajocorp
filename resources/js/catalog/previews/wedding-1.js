(() => {
  const root = document.querySelector('[data-preview-root="wedding-1"]');
  if (!root) {
    return;
  }

  const PREFIX = 'ar';
  const WHATSAPP_PHONE = '6285188627365';
  const LIVE_STREAM_MESSAGE = 'Halo, saya mau link live streaming pernikahan Anindya & Rama.';
  const DUST_COUNT = 7;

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
      'UID:anindya-rama-wedding-2026@ajoclub.id',
      'DTSTAMP:20260101T000000Z',
      'DTSTART:20260314T010000Z',
      'DTEND:20260314T150000Z',
      'SUMMARY:Akad Nikah & Resepsi Anindya & Rama',
      'DESCRIPTION:Pernikahan Anindya & Rama, Sabtu 14 Maret 2026, Bandung. Akad 08:00 di Masjid Al-Ikhlas, Resepsi 11:00 di Sasana Budaya Ganesha.',
      'LOCATION:Masjid Al-Ikhlas, Bandung',
      'END:VEVENT',
      'END:VCALENDAR',
    ].join('\r\n');

    const blob = new Blob([event], { type: 'text/calendar;charset=utf-8' });
    const url = URL.createObjectURL(blob);
    const link = document.createElement('a');
    link.href = url;
    link.download = 'anindya-rama-wedding.ics';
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

  function initDust() {
    const canvas = root.querySelector('.ar-hero__dust');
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
    const vs = `
      attribute vec2 aPos;
      attribute vec2 aDir;
      attribute float aSize;
      uniform float uTime;
      uniform float uAspect;
      void main() {
        vec2 p = aPos + aDir * 0.15 * sin(uTime * 0.3 + aDir.x * 10.0) + aDir * 0.08 * sin(uTime * 0.15 + aDir.y * 7.0);
        p.y += sin(uTime * 0.05 + aDir.x * 5.0) * 0.05 - 0.02;
        p.x /= uAspect;
        gl_Position = vec4(p, 0.0, 1.0);
        gl_PointSize = aSize;
      }
    `;
    const fs = `
      precision mediump float;
      uniform vec3 uColor;
      void main() {
        vec2 c = gl_PointCoord - vec2(0.5);
        float d = length(c);
        if (d > 0.5) discard;
        float alpha = smoothstep(0.5, 0.0, d) * 0.5;
        gl_FragColor = vec4(uColor, alpha);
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

    const data = [];
    for (let i = 0; i < DUST_COUNT; i += 1) {
      const x = (Math.random() - 0.5) * 1.2;
      const y = (Math.random() - 0.5) * 0.8;
      const dx = (Math.random() - 0.5) * 2;
      const dy = (Math.random() - 0.5) * 2;
      const size = 4 + Math.random() * 6;
      data.push(x, y, dx, dy, size);
    }

    const buffer = gl.createBuffer();
    if (!buffer) return;
    gl.bindBuffer(gl.ARRAY_BUFFER, buffer);
    gl.bufferData(gl.ARRAY_BUFFER, new Float32Array(data), gl.STATIC_DRAW);

    const posLocation = gl.getAttribLocation(program, 'aPos');
    const dirLocation = gl.getAttribLocation(program, 'aDir');
    const sizeLocation = gl.getAttribLocation(program, 'aSize');
    const timeLocation = gl.getUniformLocation(program, 'uTime');
    const aspectLocation = gl.getUniformLocation(program, 'uAspect');

    gl.useProgram(program);
    gl.uniform3f(gl.getUniformLocation(program, 'uColor'), 1.0, 0.95, 0.88);

    const startTime = performance.now();

    function tick() {
      const elapsed = (performance.now() - startTime) / 1000;

      gl.viewport(0, 0, gl.drawingBufferWidth, gl.drawingBufferHeight);
      gl.clearColor(0, 0, 0, 0);
      gl.clear(gl.COLOR_BUFFER_BIT);
      gl.useProgram(program);
      gl.bindBuffer(gl.ARRAY_BUFFER, buffer);

      gl.enableVertexAttribArray(posLocation);
      gl.vertexAttribPointer(posLocation, 2, gl.FLOAT, false, 20, 0);
      gl.enableVertexAttribArray(dirLocation);
      gl.vertexAttribPointer(dirLocation, 2, gl.FLOAT, false, 20, 8);
      gl.enableVertexAttribArray(sizeLocation);
      gl.vertexAttribPointer(sizeLocation, 1, gl.FLOAT, false, 20, 16);

      gl.uniform1f(timeLocation, elapsed);
      gl.uniform1f(aspectLocation, aspect);
      gl.drawArrays(gl.POINTS, 0, DUST_COUNT);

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
      window.setTimeout(initDust, 100);
    }
  });
})();

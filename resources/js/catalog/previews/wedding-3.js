(() => {
  const root = document.querySelector('[data-preview-root="wedding-3"]');
  if (!root) {
    return;
  }

  const PREFIX = 'sk';
  const WHATSAPP_PHONE = '6285188627365';
  const LIVE_STREAM_MESSAGE = 'Halo, saya mau tanya link live streaming pernikahan Sarah & Kevin di Bali.';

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
      'UID:sarah-kevin-wedding-2026@ajoclub.id',
      'DTSTAMP:20260101T000000Z',
      'DTSTART:20260314T010000Z',
      'DTEND:20260314T130000Z',
      'SUMMARY:Pernikahan Sarah & Kevin di Bali',
      'DESCRIPTION:Akad 08:00 Pantai Melasti, Resepsi 14:00 Villa Infinity, Makan Malam 19:00 Sundara Beach Club.',
      'LOCATION:Pantai Melasti, Ungasan, Bali',
      'END:VEVENT',
      'END:VCALENDAR',
    ].join('\r\n');

    const blob = new Blob([event], { type: 'text/calendar;charset=utf-8' });
    const url = URL.createObjectURL(blob);
    const link = document.createElement('a');
    link.href = url;
    link.download = 'sarah-kevin-bali.ics';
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

  function initWave() {
    const canvas = root.querySelector('.sk-hero__wave');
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
    const segX = 48;
    const segZ = 24;
    const verts = [];

    for (let iz = 0; iz <= segZ; iz += 1) {
      for (let ix = 0; ix <= segX; ix += 1) {
        const x = (ix / segX - 0.5) * 2.0;
        const z = (iz / segZ - 0.5) * 1.2;
        verts.push(x, 0, z);
      }
    }

    const indices = [];
    for (let iz = 0; iz < segZ; iz += 1) {
      for (let ix = 0; ix < segX; ix += 1) {
        const a = iz * (segX + 1) + ix;
        const b = a + segX + 1;
        indices.push(a, b);
        indices.push(a, a + 1);
      }
    }

    const vs = `
      attribute vec3 aPos;
      uniform float uTime;
      uniform float uAspect;
      varying float vAlpha;
      void main() {
        vec3 p = aPos;
        float wave = sin(p.x * 2.0 + uTime * 0.4) * 0.06
                   + sin(p.z * 3.0 + uTime * 0.3) * 0.04
                   + sin((p.x + p.z) * 1.5 + uTime * 0.2) * 0.03;
        p.y += wave;
        float c = cos(uTime * 0.06);
        float s = sin(uTime * 0.06);
        p.xz = mat2(c, s, -s, c) * p.xz;
        p.x /= uAspect;
        p.y -= 0.15;
        gl_Position = vec4(p * 0.7, 1.0);
        float dist = length(aPos.xz);
        vAlpha = smoothstep(1.2, 0.3, dist) * 0.55;
      }
    `;
    const fs = `
      precision mediump float;
      varying float vAlpha;
      void main() {
        gl_FragColor = vec4(0.58, 0.42, 0.32, vAlpha * 0.06);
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
      window.setTimeout(initWave, 100);
    }
  });
})();

(() => {
  const SELECTOR = '[data-preview-root="saas-1"]';
  const WHATSAPP_PHONE = '6285188627365';
  const REFERRAL_CODE = 'ATUR-X7K2';
  const THEME_KEY = 'atur-theme';

  const lightTheme = {
    '--tmpl-bg': 'oklch(98% 0.005 90)',
    '--tmpl-fg': 'oklch(15% 0.02 280)',
    '--tmpl-muted': 'oklch(50% 0.01 280)',
    '--tmpl-border': 'oklch(90% 0.005 90)',
    '--tmpl-surface': 'oklch(96% 0.005 90)',
    '--tmpl-surface-elevated': 'oklch(99% 0.005 90)',
    '--tmpl-accent': 'oklch(45% 0.16 305)',
    '--tmpl-accent-soft': 'oklch(92% 0.04 305)',
    '--tmpl-accent-fg': 'oklch(99% 0.005 90)',
    '--tmpl-bg-elevated': 'oklch(99% 0.005 90)',
  };

  const darkTheme = {
    '--tmpl-bg': 'oklch(12% 0.02 280)',
    '--tmpl-fg': 'oklch(96% 0.005 90)',
    '--tmpl-muted': 'oklch(70% 0.01 280)',
    '--tmpl-border': 'oklch(25% 0.02 280)',
    '--tmpl-surface': 'oklch(18% 0.02 280)',
    '--tmpl-surface-elevated': 'oklch(22% 0.02 280)',
    '--tmpl-accent': 'oklch(72% 0.16 305)',
    '--tmpl-accent-soft': 'oklch(25% 0.10 305)',
    '--tmpl-accent-fg': 'oklch(12% 0.02 280)',
    '--tmpl-bg-elevated': 'oklch(22% 0.02 280)',
  };

  const PRICING = {
    studio: { base: 99000, perSeat: 0, label: 'Atur Studio', audience: 'Untuk: studio 1-3 orang' },
    agensi: { base: 249000, perSeat: 25000, label: 'Atur Agensi', audience: 'Untuk: agensi 4-15 orang' },
    'studio-pro': { base: 499000, perSeat: 40000, label: 'Atur Studio Pro', audience: 'Untuk: studio 15+ orang' },
  };

  let toastTimer = null;

  function showToast(root, message) {
    const toast = root.querySelector('[data-atur-toast]');
    if (!toast) {
      return;
    }
    toast.textContent = message;
    toast.hidden = false;
    if (toastTimer) {
      window.clearTimeout(toastTimer);
    }
    toastTimer = window.setTimeout(() => {
      toast.hidden = true;
    }, 1800);
  }

  function initTheme(root) {
    let isDark = false;
    try {
      isDark = localStorage.getItem(THEME_KEY) === 'dark';
    } catch {
      isDark = false;
    }

    const toggleButtons = Array.from(root.querySelectorAll('[data-theme-toggle]'));

    const applyTheme = (dark) => {
      const theme = dark ? darkTheme : lightTheme;
      document.documentElement.classList.toggle('dark', dark);
      Object.entries(theme).forEach(([name, value]) => {
        root.style.setProperty(name, value);
      });
      root.style.background = theme['--tmpl-bg'];
      root.style.color = theme['--tmpl-fg'];
      toggleButtons.forEach((button) => {
        button.setAttribute('aria-pressed', dark ? 'true' : 'false');
        button.setAttribute('aria-label', dark ? 'Aktifkan mode terang' : 'Aktifkan mode gelap');
      });
    };

    const toggleTheme = () => {
      isDark = !isDark;
      applyTheme(isDark);
      try {
        localStorage.setItem(THEME_KEY, isDark ? 'dark' : 'light');
      } catch {
        // Storage can be unavailable in private browsing.
      }
    };

    applyTheme(isDark);

    root.addEventListener('click', (event) => {
      const toggle = event.target.closest('[data-theme-toggle], [data-preview-theme-toggle]');
      if (toggle && root.contains(toggle)) {
        toggleTheme();
      }
    });
    document.addEventListener('preview:theme-toggle', toggleTheme);
  }

  function initPricing(root) {
    const planSelect = root.querySelector('[data-atur-plan]');
    const seatsInput = root.querySelector('[data-atur-seats-input]');
    const seatsValue = root.querySelector('[data-atur-seats]');
    const billingButtons = Array.from(root.querySelectorAll('[data-atur-billing]'));
    const totalEl = root.querySelector('[data-atur-total]');
    const billingLabel = root.querySelector('[data-atur-billing-label]');
    const planLabel = root.querySelector('[data-atur-plan-label]');
    const planAudience = root.querySelector('[data-atur-plan-audience]');
    const tiers = Array.from(root.querySelectorAll('[data-atur-tier]'));

    let plan = 'agensi';
    let billing = 'monthly';
    let seats = 5;

    const fmtRp = (value) => `Rp ${value.toLocaleString('id-ID')}`;

    const render = () => {
      const current = PRICING[plan];
      if (!current) {
        return;
      }
      const total = (current.base + current.perSeat * (seats - 1)) * (billing === 'yearly' ? 10 : 1);
      if (totalEl) {
        totalEl.textContent = fmtRp(total);
      }
      if (seatsValue) {
        seatsValue.textContent = String(seats);
      }
      if (billingLabel) {
        billingLabel.textContent = billing === 'yearly' ? 'tahun' : 'bulan';
      }
      if (planLabel) {
        planLabel.textContent = current.label;
      }
      if (planAudience) {
        planAudience.textContent = current.audience;
      }
      if (planSelect && planSelect.value !== plan) {
        planSelect.value = plan;
      }
      billingButtons.forEach((button) => {
        button.classList.toggle('active', button.dataset.aturBilling === billing);
      });
      tiers.forEach((tier) => {
        tier.classList.toggle('atur-tier--active', tier.dataset.aturTier === plan);
      });
    };

    if (planSelect) {
      planSelect.addEventListener('change', () => {
        plan = planSelect.value;
        render();
      });
    }

    if (seatsInput) {
      seatsInput.addEventListener('input', () => {
        const next = Number(seatsInput.value);
        seats = Number.isFinite(next) ? Math.min(50, Math.max(1, next)) : 1;
        render();
      });
    }

    billingButtons.forEach((button) => {
      button.addEventListener('click', () => {
        billing = button.dataset.aturBilling === 'yearly' ? 'yearly' : 'monthly';
        render();
      });
    });

    tiers.forEach((tier) => {
      tier.addEventListener('click', () => {
        const key = tier.dataset.aturTier;
        if (key && PRICING[key]) {
          plan = key;
          render();
        }
      });
    });

    render();
  }

  function initFaq(root) {
    const items = Array.from(root.querySelectorAll('[data-atur-faq-item]'));
    if (items.length === 0) {
      return;
    }
    let openIndex = items.findIndex((item) => item.classList.contains('atur-faq__item--open'));
    if (openIndex < 0) {
      openIndex = null;
    }

    const render = () => {
      items.forEach((item, index) => {
        const open = openIndex === index;
        item.classList.toggle('atur-faq__item--open', open);
        const button = item.querySelector('[data-atur-faq-btn]');
        const answer = item.querySelector('.atur-faq__a');
        if (button) {
          button.setAttribute('aria-expanded', open ? 'true' : 'false');
        }
        if (answer) {
          answer.hidden = !open;
        }
      });
    };

    items.forEach((item, index) => {
      const button = item.querySelector('[data-atur-faq-btn]');
      if (!button) {
        return;
      }
      button.addEventListener('click', () => {
        openIndex = openIndex === index ? null : index;
        render();
      });
    });
  }

  function initReferral(root) {
    const button = root.querySelector('[data-atur-copy]');
    if (!button) {
      return;
    }
    button.addEventListener('click', async () => {
      try {
        await navigator.clipboard.writeText(REFERRAL_CODE);
        showToast(root, 'Disalin! Bagikan ke teman.');
      } catch {
        showToast(root, `Salin manual: ${REFERRAL_CODE}`);
      }
    });
  }

  function initDemoModal(root) {
    const modal = root.querySelector('[data-atur-modal]');
    const backdrop = root.querySelector('[data-atur-modal-backdrop]');
    const openButton = root.querySelector('[data-atur-open-demo]');
    const closeButton = root.querySelector('[data-atur-modal-close]');
    const form = root.querySelector('[data-atur-demo-form]');
    if (!modal || !form) {
      return;
    }
    const dateInput = form.querySelector('[data-atur-demo-date]');
    const timeSelect = form.querySelector('[data-atur-demo-time]');
    const nameInput = form.querySelector('[data-atur-demo-name]');
    const studioInput = form.querySelector('[data-atur-demo-studio]');

    const setOpen = (open) => {
      modal.hidden = !open;
      if (backdrop) {
        backdrop.hidden = !open;
      }
      if (open && dateInput) {
        dateInput.focus();
      }
    };

    if (openButton) {
      openButton.addEventListener('click', () => setOpen(true));
    }
    if (closeButton) {
      closeButton.addEventListener('click', () => setOpen(false));
    }
    if (backdrop) {
      backdrop.addEventListener('click', () => setOpen(false));
    }
    document.addEventListener('keydown', (event) => {
      if (event.key === 'Escape' && !modal.hidden) {
        setOpen(false);
      }
    });

    form.addEventListener('submit', (event) => {
      event.preventDefault();
      const date = dateInput ? dateInput.value : '';
      const name = nameInput ? nameInput.value.trim() : '';
      if (!date || !name) {
        showToast(root, 'Tanggal dan nama dulu ya');
        return;
      }
      const studio = studioInput ? studioInput.value.trim() : '';
      const time = timeSelect ? timeSelect.value : '14:00';
      const message = `Halo Atur, saya ${name || '[nama]'} dari ${studio || '[studio]'} mau jadwalkan demo hari ${date || '[tanggal]'} jam ${time} WIB. Thanks!`;
      window.open(`https://wa.me/${WHATSAPP_PHONE}?text=${encodeURIComponent(message)}`, '_blank', 'noopener,noreferrer');
      setOpen(false);
    });
  }

  function initLine3D(root, reduceMotion) {
    const canvas = root.querySelector('[data-atur-line]');
    if (!canvas) {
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

    const aspect = rect.width / rect.height;
    const vs = `
      attribute vec2 aPos;
      attribute float aDir;
      uniform float uDraw;
      uniform float uReverse;
      uniform float uAspect;
      void main() {
        float drawCutoff = uDraw - aDir;
        float reverseCutoff = aDir - (1.0 - uReverse);
        if (drawCutoff < 0.0 || reverseCutoff > 0.0) {
          gl_Position = vec4(2.0, 2.0, 2.0, 1.0);
          return;
        }
        vec2 p = aPos;
        p.x /= uAspect;
        gl_Position = vec4(p, 0.0, 1.0);
      }
    `;
    const fs = `
      precision mediump float;
      uniform vec3 uColor;
      void main() {
        gl_FragColor = vec4(uColor, 1.0);
      }
    `;

    const compile = (type, source) => {
      const shader = gl.createShader(type);
      gl.shaderSource(shader, source);
      gl.compileShader(shader);
      return shader;
    };
    const program = gl.createProgram();
    gl.attachShader(program, compile(gl.VERTEX_SHADER, vs));
    gl.attachShader(program, compile(gl.FRAGMENT_SHADER, fs));
    gl.linkProgram(program);
    if (!gl.getProgramParameter(program, gl.LINK_STATUS)) {
      return;
    }

    const segments = 200;
    const data = [];
    for (let i = 0; i <= segments; i += 1) {
      const t = i / segments;
      const x = t * 2 - 1;
      const y = -0.3 + Math.sin(t * Math.PI * 1.5) * 0.25 - t * 0.05;
      data.push(x, y, t);
    }

    const buffer = gl.createBuffer();
    gl.bindBuffer(gl.ARRAY_BUFFER, buffer);
    gl.bufferData(gl.ARRAY_BUFFER, new Float32Array(data), gl.STATIC_DRAW);
    gl.useProgram(program);
    gl.uniform3f(gl.getUniformLocation(program, 'uColor'), 0.48, 0.16, 0.28);

    const aPos = gl.getAttribLocation(program, 'aPos');
    const aDir = gl.getAttribLocation(program, 'aDir');
    const uDraw = gl.getUniformLocation(program, 'uDraw');
    const uReverse = gl.getUniformLocation(program, 'uReverse');
    const uAspect = gl.getUniformLocation(program, 'uAspect');

    const draw = (progress, reverse) => {
      gl.viewport(0, 0, gl.drawingBufferWidth, gl.drawingBufferHeight);
      gl.clearColor(0, 0, 0, 0);
      gl.clear(gl.COLOR_BUFFER_BIT);
      gl.useProgram(program);
      gl.bindBuffer(gl.ARRAY_BUFFER, buffer);
      gl.enableVertexAttribArray(aPos);
      gl.vertexAttribPointer(aPos, 2, gl.FLOAT, false, 12, 0);
      gl.enableVertexAttribArray(aDir);
      gl.vertexAttribPointer(aDir, 1, gl.FLOAT, false, 12, 8);
      gl.uniform1f(uDraw, progress);
      gl.uniform1f(uReverse, reverse);
      gl.uniform1f(uAspect, aspect);
      gl.drawArrays(gl.LINE_STRIP, 0, segments + 1);
    };

    if (reduceMotion) {
      draw(1, 0);
      return;
    }

    const startTime = performance.now();
    const tick = () => {
      const elapsed = (performance.now() - startTime) / 1000;
      let progress = 1;
      let reverse = 0;
      if (elapsed < 1.6) {
        progress = elapsed / 1.6;
      } else if (elapsed >= 3.2) {
        reverse = Math.min(1, Math.max(0, (elapsed - 3.2) / 2));
      }
      draw(progress, reverse);
      if (elapsed < 5.3) {
        requestAnimationFrame(tick);
      }
    };
    requestAnimationFrame(tick);
  }

  function initCloud3D(root, reduceMotion) {
    const canvas = root.querySelector('[data-atur-cloud]');
    if (!canvas) {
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

    const aspect = rect.width / rect.height;
    const vs = `
      attribute vec2 aPos;
      attribute float aDir;
      attribute float aTarget;
      attribute float aRandom;
      uniform float uProgress;
      uniform float uTime;
      uniform float uMouseX;
      uniform float uMouseY;
      uniform float uAspect;
      void main() {
        vec2 origin = aPos;
        origin.x /= uAspect;
        float ang = aDir * 6.2831853;
        float radius = 0.4 + aTarget * 0.1;
        vec2 target = vec2(cos(ang), sin(ang)) * radius;
        target.x /= uAspect;
        vec2 p = mix(origin, target, uProgress);
        p.x += uMouseX * 0.02;
        p.y += uMouseY * 0.02;
        gl_Position = vec4(p, 0.0, 1.0);
        gl_PointSize = 1.5 + aRandom * 1.5;
      }
    `;
    const fs = `
      precision mediump float;
      uniform vec3 uColorA;
      uniform vec3 uColorB;
      void main() {
        vec2 c = gl_PointCoord - vec2(0.5);
        float d = length(c);
        if (d > 0.5) discard;
        float a = smoothstep(0.5, 0.0, d) * 0.7;
        vec3 col = mix(uColorA, uColorB, gl_PointCoord.x);
        gl_FragColor = vec4(col, a);
      }
    `;

    const compile = (type, source) => {
      const shader = gl.createShader(type);
      gl.shaderSource(shader, source);
      gl.compileShader(shader);
      return shader;
    };
    const program = gl.createProgram();
    gl.attachShader(program, compile(gl.VERTEX_SHADER, vs));
    gl.attachShader(program, compile(gl.FRAGMENT_SHADER, fs));
    gl.linkProgram(program);
    if (!gl.getProgramParameter(program, gl.LINK_STATUS)) {
      return;
    }

    const count = reduceMotion ? 240 : 600;
    const data = [];
    for (let i = 0; i < count; i += 1) {
      const t = i / count;
      const ox = t * 2 - 1;
      const oy = 0.55 + (Math.random() - 0.5) * 0.08;
      const ang = t;
      const radius = 0.4 + Math.random() * 0.1;
      const tx = Math.cos(ang * Math.PI * 2) * radius;
      const ty = Math.sin(ang * Math.PI * 2) * radius;
      data.push(ox, oy, t, ang, tx, ty, Math.random());
    }

    const buffer = gl.createBuffer();
    gl.bindBuffer(gl.ARRAY_BUFFER, buffer);
    gl.bufferData(gl.ARRAY_BUFFER, new Float32Array(data), gl.STATIC_DRAW);
    gl.useProgram(program);
    gl.uniform3f(gl.getUniformLocation(program, 'uColorA'), 0.48, 0.16, 0.28);
    gl.uniform3f(gl.getUniformLocation(program, 'uColorB'), 0.66, 0.32, 0.18);

    const aPos = gl.getAttribLocation(program, 'aPos');
    const aDir = gl.getAttribLocation(program, 'aDir');
    const aTarget = gl.getAttribLocation(program, 'aTarget');
    const aRandom = gl.getAttribLocation(program, 'aRandom');
    const uProgress = gl.getUniformLocation(program, 'uProgress');
    const uTime = gl.getUniformLocation(program, 'uTime');
    const uMouseX = gl.getUniformLocation(program, 'uMouseX');
    const uMouseY = gl.getUniformLocation(program, 'uMouseY');
    const uAspect = gl.getUniformLocation(program, 'uAspect');

    let mouseX = 0;
    let mouseY = 0;
    let inView = false;

    window.addEventListener('mousemove', (event) => {
      mouseX = (event.clientX / window.innerWidth) * 2 - 1;
      mouseY = -((event.clientY / window.innerHeight) * 2 - 1);
    });

    if ('IntersectionObserver' in window) {
      const observer = new IntersectionObserver(
        (entries) => {
          inView = entries[0] ? entries[0].isIntersecting : false;
        },
        { threshold: 0.1 },
      );
      observer.observe(canvas);
    } else {
      inView = true;
    }

    const startTime = performance.now();

    const tick = () => {
      requestAnimationFrame(tick);
      if (!inView) {
        return;
      }
      const elapsed = (performance.now() - startTime) / 1000;
      const progress = 0.5 + 0.5 * Math.sin(elapsed * 0.2);

      gl.viewport(0, 0, gl.drawingBufferWidth, gl.drawingBufferHeight);
      gl.clearColor(0, 0, 0, 0);
      gl.clear(gl.COLOR_BUFFER_BIT);
      gl.useProgram(program);
      gl.bindBuffer(gl.ARRAY_BUFFER, buffer);
      gl.enableVertexAttribArray(aPos);
      gl.vertexAttribPointer(aPos, 2, gl.FLOAT, false, 28, 0);
      gl.enableVertexAttribArray(aDir);
      gl.vertexAttribPointer(aDir, 1, gl.FLOAT, false, 28, 8);
      gl.enableVertexAttribArray(aTarget);
      gl.vertexAttribPointer(aTarget, 1, gl.FLOAT, false, 28, 12);
      gl.enableVertexAttribArray(aRandom);
      gl.vertexAttribPointer(aRandom, 1, gl.FLOAT, false, 28, 24);
      gl.uniform1f(uProgress, progress);
      gl.uniform1f(uTime, elapsed);
      gl.uniform1f(uMouseX, mouseX);
      gl.uniform1f(uMouseY, mouseY);
      gl.uniform1f(uAspect, aspect);
      gl.drawArrays(gl.POINTS, 0, count);
    };

    requestAnimationFrame(tick);
  }

  function init() {
    const root = document.querySelector(SELECTOR);
    if (!root) {
      return;
    }
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    initTheme(root);
    initPricing(root);
    initFaq(root);
    initReferral(root);
    initDemoModal(root);
    initLine3D(root, reduceMotion);
    window.setTimeout(() => initCloud3D(root, reduceMotion), 80);
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init, { once: true });
  } else {
    init();
  }
})();

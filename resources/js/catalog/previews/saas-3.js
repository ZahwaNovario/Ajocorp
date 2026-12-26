(() => {
  const SELECTOR = '[data-preview-root="saas-3"]';
  const YEARLY_DISCOUNT = 0.83;

  function initBilling(root) {
    const buttons = Array.from(root.querySelectorAll('[data-lintas-billing]'));
    const prices = Array.from(root.querySelectorAll('[data-lintas-price]'));
    if (buttons.length === 0) {
      return;
    }
    let billing = 'monthly';
    const fmtRp = (value) => `Rp ${value.toLocaleString('id-ID')}`;

    const render = () => {
      buttons.forEach((button) => {
        button.classList.toggle('active', button.dataset.lintasBilling === billing);
      });
      prices.forEach((el) => {
        const base = Number(el.dataset.base);
        if (!Number.isFinite(base)) {
          return;
        }
        const price = billing === 'yearly' ? Math.round(base * YEARLY_DISCOUNT) : base;
        el.textContent = fmtRp(price);
      });
    };

    buttons.forEach((button) => {
      button.addEventListener('click', () => {
        billing = button.dataset.lintasBilling === 'yearly' ? 'yearly' : 'monthly';
        render();
      });
    });
  }

  function initFaq(root) {
    const items = Array.from(root.querySelectorAll('[data-lintas-faq-item]'));
    if (items.length === 0) {
      return;
    }
    let openIndex = items.findIndex((item) => item.classList.contains('lintas-faq__item--open'));
    if (openIndex < 0) {
      openIndex = null;
    }

    const render = () => {
      items.forEach((item, index) => {
        const open = openIndex === index;
        item.classList.toggle('lintas-faq__item--open', open);
        const button = item.querySelector('[data-lintas-faq-btn]');
        const answer = item.querySelector('.lintas-faq__a');
        if (button) {
          button.setAttribute('aria-expanded', open ? 'true' : 'false');
        }
        if (answer) {
          answer.hidden = !open;
        }
      });
    };

    items.forEach((item, index) => {
      const button = item.querySelector('[data-lintas-faq-btn]');
      if (!button) {
        return;
      }
      button.addEventListener('click', () => {
        openIndex = openIndex === index ? null : index;
        render();
      });
    });
  }

  function initBlob(root) {
    const canvas = root.querySelector('[data-lintas-blob]');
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

    const vs = `
      attribute vec2 aPos;
      void main() {
        gl_Position = vec4(aPos, 0.0, 1.0);
      }
    `;
    const fs = `
      precision mediump float;
      uniform vec2 uResolution;
      uniform float uTime;
      uniform vec2 uMouse;
      vec3 mod289(vec3 x) { return x - floor(x * (1.0/289.0)) * 289.0; }
      vec2 mod289(vec2 x) { return x - floor(x * (1.0/289.0)) * 289.0; }
      vec3 permute(vec3 x) { return mod289(((x*34.0)+1.0)*x); }
      float snoise(vec2 v) {
        const vec4 C = vec4(0.211324865405187, 0.366025403784439, -0.577350269189626, 0.024390243902439);
        vec2 i = floor(v + dot(v, C.yy));
        vec2 x0 = v - i + dot(i, C.xx);
        vec2 i1;
        i1 = (x0.x > x0.y) ? vec2(1.0, 0.0) : vec2(0.0, 1.0);
        vec4 x12 = x0.xyxy + C.xxzz;
        x12.xy -= i1;
        i = mod289(i);
        vec3 p = permute(permute(i.y + vec3(0.0, i1.y, 1.0)) + i.x + vec3(0.0, i1.x, 1.0));
        vec3 m = max(0.5 - vec3(dot(x0,x0), dot(x12.xy,x12.xy), dot(x12.zw,x12.zw)), 0.0);
        m = m*m;
        m = m*m;
        vec3 x = 2.0 * fract(p * C.www) - 1.0;
        vec3 h = abs(x) - 0.5;
        vec3 ox = floor(x + 0.5);
        vec3 a0 = x - ox;
        m *= 1.79284291400159 - 0.85373472095314 * (a0*a0+h*h);
        vec3 g;
        g.x = a0.x * x0.x + h.x * x0.y;
        g.yz = a0.yz * x12.xz + h.yz * x12.yw;
        return 130.0 * dot(m, g);
      }

      void main() {
        vec2 uv = gl_FragCoord.xy / uResolution;
        vec2 p = uv * 2.0 - 1.0;
        p.x *= uResolution.x / uResolution.y;
        vec2 mouse = uMouse * 0.15;
        float t = uTime * 0.3;
        float n1 = snoise(p * 1.2 + vec2(t, 0.0) + mouse);
        float n2 = snoise(p * 2.0 + vec2(0.0, t * 0.7) - mouse * 0.5);
        float n3 = snoise(p * 0.8 + vec2(t * 0.5, t * 0.3));
        float radius = 0.55 + n1 * 0.18 + n2 * 0.08 + n3 * 0.05;
        float d = length(p);
        float blob = smoothstep(radius + 0.08, radius - 0.08, d);
        float angle = atan(p.y, p.x) / 6.2831853 + 0.5;
        vec3 violet = vec3(0.55, 0.20, 0.82);
        vec3 teal = vec3(0.20, 0.72, 0.65);
        vec3 col = mix(violet, teal, angle + n1 * 0.3);
        float glow = exp(-d * 2.5) * 0.3;
        col += glow * vec3(0.4, 0.2, 0.6);
        float alpha = blob * 0.7 + glow * 0.3;
        gl_FragColor = vec4(col, alpha);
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

    const quad = new Float32Array([-1, -1, 1, -1, -1, 1, 1, 1]);
    const buffer = gl.createBuffer();
    gl.bindBuffer(gl.ARRAY_BUFFER, buffer);
    gl.bufferData(gl.ARRAY_BUFFER, quad, gl.STATIC_DRAW);

    const aPos = gl.getAttribLocation(program, 'aPos');
    const uResolution = gl.getUniformLocation(program, 'uResolution');
    const uTime = gl.getUniformLocation(program, 'uTime');
    const uMouse = gl.getUniformLocation(program, 'uMouse');

    let mouseX = 0;
    let mouseY = 0;
    let inView = true;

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
    }

    const startTime = performance.now();

    const tick = () => {
      requestAnimationFrame(tick);
      if (!inView) {
        return;
      }
      const elapsed = (performance.now() - startTime) / 1000;

      gl.viewport(0, 0, gl.drawingBufferWidth, gl.drawingBufferHeight);
      gl.clearColor(0, 0, 0, 0);
      gl.clear(gl.COLOR_BUFFER_BIT);
      gl.enable(gl.BLEND);
      gl.blendFunc(gl.SRC_ALPHA, gl.ONE_MINUS_SRC_ALPHA);
      gl.useProgram(program);
      gl.bindBuffer(gl.ARRAY_BUFFER, buffer);
      gl.enableVertexAttribArray(aPos);
      gl.vertexAttribPointer(aPos, 2, gl.FLOAT, false, 0, 0);
      gl.uniform2f(uResolution, gl.drawingBufferWidth, gl.drawingBufferHeight);
      gl.uniform1f(uTime, elapsed);
      gl.uniform2f(uMouse, mouseX, mouseY);
      gl.drawArrays(gl.TRIANGLE_STRIP, 0, 4);
    };

    requestAnimationFrame(tick);
  }

  function init() {
    const root = document.querySelector(SELECTOR);
    if (!root) {
      return;
    }
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    initBilling(root);
    initFaq(root);
    if (!reduceMotion) {
      window.setTimeout(() => initBlob(root), 80);
    }
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init, { once: true });
  } else {
    init();
  }
})();

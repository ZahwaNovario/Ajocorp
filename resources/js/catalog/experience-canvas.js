import * as THREE from 'three';

const PRESETS = ['sphere', 'particle-morph', 'orbit-product', 'shader-portal', 'case-timeline', 'cinematic-scroll'];
const INTENSITIES = ['calm', 'balanced', 'immersive'];
const FALLBACK_ACCENT = '#fb7185';

const SIMPLEX_NOISE_3D = /* glsl */ `
  vec3 mod289(vec3 x) { return x - floor(x * (1.0 / 289.0)) * 289.0; }
  vec4 mod289(vec4 x) { return x - floor(x * (1.0 / 289.0)) * 289.0; }
  vec4 permute(vec4 x) { return mod289(((x*34.0)+1.0)*x); }
  vec4 taylorInvSqrt(vec4 r) { return 1.79284291400159 - 0.85373472095314 * r; }
  float snoise(vec3 v) {
    const vec2 C = vec2(1.0/6.0, 1.0/3.0);
    const vec4 D = vec4(0.0, 0.5, 1.0, 2.0);
    vec3 i  = floor(v + dot(v, C.yyy));
    vec3 x0 = v - i + dot(i, C.xxx);
    vec3 g = step(x0.yzx, x0.xyz);
    vec3 l = 1.0 - g;
    vec3 i1 = min(g.xyz, l.zxy);
    vec3 i2 = max(g.xyz, l.zxy);
    vec3 x1 = x0 - i1 + C.xxx;
    vec3 x2 = x0 - i2 + C.yyy;
    vec3 x3 = x0 - D.yyy;
    i = mod289(i);
    vec4 p = permute(permute(permute(
      i.z + vec4(0.0, i1.z, i2.z, 1.0))
      + i.y + vec4(0.0, i1.y, i2.y, 1.0))
      + i.x + vec4(0.0, i1.x, i2.x, 1.0));
    float n_ = 0.142857142857;
    vec3 ns = n_ * D.wyz - D.xzx;
    vec4 j = p - 49.0 * floor(p * ns.z * ns.z);
    vec4 x_ = floor(j * ns.z);
    vec4 y_ = floor(j - 7.0 * x_);
    vec4 x = x_ * ns.x + ns.yyyy;
    vec4 y = y_ * ns.x + ns.yyyy;
    vec4 h = 1.0 - abs(x) - abs(y);
    vec4 b0 = vec4(x.xy, y.xy);
    vec4 b1 = vec4(x.zw, y.zw);
    vec4 s0 = floor(b0)*2.0 + 1.0;
    vec4 s1 = floor(b1)*2.0 + 1.0;
    vec4 sh = -step(h, vec4(0.0));
    vec4 a0 = b0.xzyw + s0.xzyw*sh.xxyy;
    vec4 a1 = b1.xzyw + s1.xzyw*sh.zzww;
    vec3 p0 = vec3(a0.xy, h.x);
    vec3 p1 = vec3(a0.zw, h.y);
    vec3 p2 = vec3(a1.xy, h.z);
    vec3 p3 = vec3(a1.zw, h.w);
    vec4 norm = taylorInvSqrt(vec4(dot(p0,p0), dot(p1,p1), dot(p2,p2), dot(p3,p3)));
    p0 *= norm.x; p1 *= norm.y; p2 *= norm.z; p3 *= norm.w;
    vec4 m = max(0.6 - vec4(dot(x0,x0), dot(x1,x1), dot(x2,x2), dot(x3,x3)), 0.0);
    m = m * m;
    return 42.0 * dot(m*m, vec4(dot(p0,x0), dot(p1,x1), dot(p2,x2), dot(p3,x3)));
  }
`;

const VERTEX_SHADER = /* glsl */ `
  ${SIMPLEX_NOISE_3D}
  uniform float uTime;
  uniform vec2 uMouse;
  uniform float uScroll;
  uniform float uIntensity;
  uniform float uNoiseScale;
  uniform float uNoiseStrength;
  varying vec3 vNormal;
  varying vec3 vPosition;
  varying float vDisplacement;
  varying float vFresnel;

  void main() {
    vec3 pos = position;
    float noise = snoise(pos * uNoiseScale + uTime * 0.3) * uNoiseStrength * uIntensity;
    pos += normal * noise;
    vDisplacement = noise;

    float mouseInfluence = 0.15 * uIntensity;
    pos.x += uMouse.x * mouseInfluence * (1.0 + abs(pos.y) * 0.3);
    pos.y += uMouse.y * mouseInfluence * (1.0 + abs(pos.x) * 0.3);

    pos *= 1.0 - uScroll * 0.12;

    vNormal = normalMatrix * normal;
    vPosition = (modelViewMatrix * vec4(pos, 1.0)).xyz;

    vec3 viewDir = normalize(-vPosition);
    vFresnel = pow(1.0 - max(dot(normalize(vNormal), viewDir), 0.0), 3.0);

    gl_Position = projectionMatrix * modelViewMatrix * vec4(pos, 1.0);
  }
`;

const FRAGMENT_SHADER = /* glsl */ `
  uniform vec3 uAccent;
  uniform vec3 uAccentComplement;
  uniform float uTime;
  uniform float uIntensity;
  varying vec3 vNormal;
  varying vec3 vPosition;
  varying float vDisplacement;
  varying float vFresnel;

  void main() {
    vec3 baseColor = mix(uAccent, uAccentComplement, vDisplacement * 2.0 + 0.5);

    vec3 lightDir = normalize(vec3(0.5, 0.5, 1.0));
    float diffuse = max(dot(normalize(vNormal), lightDir), 0.0);
    float ambient = 0.25;

    vec3 rimColor = mix(uAccent, vec3(1.0), 0.5);
    vec3 rim = rimColor * vFresnel * 0.6 * uIntensity;

    vec3 viewDir = normalize(-vPosition);
    vec3 halfDir = normalize(lightDir + viewDir);
    float spec = pow(max(dot(normalize(vNormal), halfDir), 0.0), 32.0);

    vec3 finalColor = baseColor * (ambient + diffuse * 0.7) + rim + vec3(spec * 0.3);
    finalColor += uAccent * 0.08;

    gl_FragColor = vec4(finalColor, 0.92);
  }
`;

function supportsWebGL() {
    try {
        const canvas = document.createElement('canvas');

        return Boolean(
            window.WebGLRenderingContext
            && (canvas.getContext('webgl2') || canvas.getContext('webgl') || canvas.getContext('experimental-webgl')),
        );
    } catch {
        return false;
    }
}

function damp(current, target, lambda, delta) {
    return current + (target - current) * (1 - Math.exp(-lambda * delta));
}

function parseAccent(raw, host) {
    const value = String(raw || '').trim() || FALLBACK_ACCENT;

    if (/^#([A-Fa-f\d]{3}|[A-Fa-f\d]{6})$/.test(value)) {
        return new THREE.Color(value);
    }

    try {
        const probe = document.createElement('span');
        probe.style.cssText = `position:absolute;left:-9999px;top:-9999px;visibility:hidden;color:${value}`;
        (host || document.body).appendChild(probe);
        const computed = window.getComputedStyle(probe).color;
        probe.remove();

        if (computed) {
            const canvas = document.createElement('canvas');
            canvas.width = 1;
            canvas.height = 1;
            const context = canvas.getContext('2d', { willReadFrequently: true });

            if (context) {
                context.fillStyle = FALLBACK_ACCENT;
                context.fillStyle = computed;
                context.fillRect(0, 0, 1, 1);
                const data = context.getImageData(0, 0, 1, 1).data;

                return new THREE.Color().setRGB(
                    data[0] / 255,
                    data[1] / 255,
                    data[2] / 255,
                    THREE.SRGBColorSpace,
                );
            }
        }
    } catch {
        /* Use the fallback accent below. */
    }

    return new THREE.Color(FALLBACK_ACCENT);
}

class ExperienceScene {
    constructor(host) {
        this.host = host;
        this.preset = PRESETS.includes(host.dataset.preset) ? host.dataset.preset : 'sphere';
        this.accentRaw = (host.dataset.accent || '').trim();
        this.intensity = INTENSITIES.includes(host.dataset.intensity) ? host.dataset.intensity : 'balanced';
        this.enabled = host.dataset.enabled !== '0';
        this.reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        this.renderer = null;
        this.scene = null;
        this.camera = null;
        this.primaryGroup = null;
        this.particleMesh = null;
        this.primaryMaterial = null;

        this.frame = 0;
        this.lastTime = 0;
        this.noiseTime = 0;
        this.pointer = { x: 0, y: 0 };
        this.smoothPointer = { x: 0, y: 0 };
        this.scrollProgress = 0;
        this.smoothScroll = 0;

        this.inView = true;
        this.pageVisible = !document.hidden;
        this.contextLost = false;
        this.ready = false;
        this.destroyed = false;

        this.ro = null;
        this.io = null;
        this.handlers = {};
    }

    qualityProfile() {
        const width = window.innerWidth || 1280;
        const dpr = window.devicePixelRatio || 1;

        if (this.reducedMotion) {
            return { particles: 200, dpr: 1 };
        }

        if (width < 640) {
            return { particles: 600, dpr: 1 };
        }

        if (width < 1024) {
            return { particles: 1200, dpr: 1.25 };
        }

        if (dpr > 1.5) {
            return { particles: 2000, dpr: 1.35 };
        }

        return { particles: 2500, dpr: 1.5 };
    }

    presetGeometry() {
        switch (this.preset) {
            case 'orbit-product':
                return new THREE.IcosahedronGeometry(3.4, 3);
            case 'case-timeline':
                return new THREE.TorusKnotGeometry(2.25, 0.28, 200, 16);
            case 'shader-portal':
                return new THREE.TorusGeometry(2.8, 0.18, 24, 160);
            case 'cinematic-scroll':
                return new THREE.OctahedronGeometry(3.1, 3);
            case 'sphere':
                return new THREE.SphereGeometry(2.8, 80, 80);
            default:
                return new THREE.DodecahedronGeometry(3, 3);
        }
    }

    createPresetMaterial(accent) {
        const intensity = this.intensity === 'immersive' ? 1.2 : this.intensity === 'calm' ? 0.4 : 0.7;

        return new THREE.ShaderMaterial({
            uniforms: {
                uTime: { value: 0 },
                uAccent: { value: accent },
                uAccentComplement: { value: new THREE.Color(accent).offsetHSL(0.5, 0, 0) },
                uMouse: { value: new THREE.Vector2(0, 0) },
                uScroll: { value: 0 },
                uIntensity: { value: intensity },
                uNoiseScale: { value: 0.8 },
                uNoiseStrength: { value: 0.3 },
            },
            vertexShader: VERTEX_SHADER,
            fragmentShader: FRAGMENT_SHADER,
            transparent: true,
            side: THREE.DoubleSide,
            wireframe: this.preset === 'shader-portal',
        });
    }

    buildScene() {
        const host = this.host;
        const rect = host.getBoundingClientRect();
        let width = rect.width;
        let height = rect.height;

        if (width === 0 || height === 0) {
            const parent = host.parentElement;

            if (parent) {
                const parentRect = parent.getBoundingClientRect();
                width = parentRect.width;
                height = parentRect.height;
            }

            if (width === 0 || height === 0) {
                width = window.innerWidth;
                height = window.innerHeight;
            }
        }

        this.scene = new THREE.Scene();
        this.camera = new THREE.PerspectiveCamera(45, width / height, 0.1, 100);
        this.camera.position.set(0, 0.5, 10);

        try {
            this.renderer = new THREE.WebGLRenderer({
                alpha: true,
                antialias: true,
                powerPreference: 'high-performance',
                preserveDrawingBuffer: false,
            });
        } catch (error) {
            console.error('[catalog-preview] WebGL renderer creation failed:', error);
            this.host.dataset.canvasMode = 'fallback';
            return false;
        }

        this.renderer.setClearColor(0x000000, 0);

        const quality = this.qualityProfile();
        this.renderer.setPixelRatio(Math.min(quality.dpr, 1.5));
        this.renderer.setSize(width, height);

        const canvas = this.renderer.domElement;
        canvas.setAttribute('aria-hidden', 'true');
        host.appendChild(canvas);

        this.handlers.contextLoss = (event) => {
            event.preventDefault();
            console.warn('[catalog-preview] 3D: WebGL context lost. Pausing.');
            this.contextLost = true;
        };
        this.handlers.contextRestored = () => {
            this.contextLost = false;
        };
        canvas.addEventListener('webglcontextlost', this.handlers.contextLoss);
        canvas.addEventListener('webglcontextrestored', this.handlers.contextRestored);

        const accent = parseAccent(this.accentRaw, host);

        this.primaryMaterial = this.createPresetMaterial(accent);
        this.primaryGroup = new THREE.Group();
        this.primaryGroup.add(new THREE.Mesh(this.presetGeometry(), this.primaryMaterial));

        if (this.preset === 'case-timeline') {
            for (let i = 0; i < 5; i++) {
                const node = new THREE.Mesh(
                    new THREE.SphereGeometry(0.16, 24, 24),
                    new THREE.MeshBasicMaterial({ color: i % 2 ? 0xffffff : accent }),
                );
                node.position.set(-3 + i * 1.5, Math.sin(i) * 1.25, -0.4);
                this.primaryGroup.add(node);
            }
        }

        if (this.preset === 'sphere' || this.preset === 'orbit-product') {
            const wireGeometry = new THREE.IcosahedronGeometry(3.6, 1);
            const wireMaterial = new THREE.MeshBasicMaterial({
                color: new THREE.Color(accent).offsetHSL(0.5, 0, 0),
                wireframe: true,
                transparent: true,
                opacity: 0.12,
            });
            this.primaryGroup.add(new THREE.Mesh(wireGeometry, wireMaterial));
        }

        this.scene.add(this.primaryGroup);
        this.scene.add(new THREE.AmbientLight(0xffffff, 0.55));

        const keyLight = new THREE.PointLight(accent, 30, 30);
        keyLight.position.set(5, 5, 7);
        this.scene.add(keyLight);

        const rimLight = new THREE.PointLight(0xffffff, 10, 24);
        rimLight.position.set(-5, -2, 5);
        this.scene.add(rimLight);

        const accentLight = new THREE.PointLight(accent, 15, 20);
        accentLight.position.set(0, -3, 3);
        this.scene.add(accentLight);

        const particleCount = quality.particles;
        const particleGeometry = new THREE.BufferGeometry();
        const positions = new Float32Array(particleCount * 3);
        const colors = new Float32Array(particleCount * 3);
        const sizes = new Float32Array(particleCount);
        const complement = new THREE.Color(accent).offsetHSL(0.3, 0, 0);
        const white = new THREE.Color(0xffffff);

        for (let i = 0; i < particleCount; i++) {
            const i3 = i * 3;
            const radius = 5 + Math.random() * 8;
            const theta = Math.random() * Math.PI * 2;
            const phi = Math.acos((Math.random() * 2) - 1);

            positions[i3] = radius * Math.sin(phi) * Math.cos(theta);
            positions[i3 + 1] = radius * Math.sin(phi) * Math.sin(theta);
            positions[i3 + 2] = radius * Math.cos(phi);

            const t = Math.random();
            const color = t > 0.7 ? white : t > 0.4 ? accent : complement;

            colors[i3] = color.r;
            colors[i3 + 1] = color.g;
            colors[i3 + 2] = color.b;

            sizes[i] = 0.02 + Math.random() * 0.04;
        }

        particleGeometry.setAttribute('position', new THREE.BufferAttribute(positions, 3));
        particleGeometry.setAttribute('color', new THREE.BufferAttribute(colors, 3));
        particleGeometry.setAttribute('size', new THREE.BufferAttribute(sizes, 1));

        this.particleMesh = new THREE.Points(
            particleGeometry,
            new THREE.PointsMaterial({
                size: this.intensity === 'calm' ? 0.03 : 0.045,
                vertexColors: true,
                transparent: true,
                opacity: 0.85,
                blending: THREE.AdditiveBlending,
                depthWrite: false,
                sizeAttenuation: true,
            }),
        );
        this.scene.add(this.particleMesh);

        this.ready = true;
        host.classList.add('is-ready');
        host.dataset.canvasMode = 'webgl';

        return true;
    }

    resize() {
        if (!this.host || !this.renderer || !this.camera) {
            return;
        }

        const rect = this.host.getBoundingClientRect();

        if (rect.width === 0 || rect.height === 0) {
            return;
        }

        this.camera.aspect = rect.width / rect.height;
        this.camera.updateProjectionMatrix();
        this.renderer.setSize(rect.width, rect.height);
    }

    startLoop() {
        this.lastTime = performance.now();

        const loop = (now) => {
            if (this.destroyed) {
                return;
            }

            this.frame = window.requestAnimationFrame(loop);
            this.renderFrame(now);
        };

        this.frame = window.requestAnimationFrame(loop);
    }

    renderFrame(now) {
        const { renderer, scene, camera, primaryGroup, particleMesh } = this;

        if (!renderer || !scene || !camera || !primaryGroup || !particleMesh) {
            return;
        }

        if (!this.ready || !this.inView || !this.pageVisible || this.contextLost) {
            this.lastTime = now;
            return;
        }

        const delta = Math.min(0.05, Math.max(0.001, (now - this.lastTime) / 1000 || 1 / 60));
        this.lastTime = now;
        this.noiseTime += delta;

        const time = now * 0.001;
        const motion = this.intensity === 'immersive' ? 1.2 : this.intensity === 'calm' ? 0.45 : 0.75;

        this.smoothPointer.x = damp(this.smoothPointer.x, this.pointer.x, 8, delta);
        this.smoothPointer.y = damp(this.smoothPointer.y, this.pointer.y, 8, delta);
        this.smoothScroll = damp(this.smoothScroll, this.scrollProgress, 6, delta);

        const scrollLift = this.smoothScroll * 1.8;

        if (this.primaryMaterial) {
            this.primaryMaterial.uniforms.uTime.value = this.noiseTime;
            this.primaryMaterial.uniforms.uMouse.value.set(this.smoothPointer.x, this.smoothPointer.y);
            this.primaryMaterial.uniforms.uScroll.value = this.smoothScroll;
        }

        primaryGroup.rotation.x += ((this.smoothPointer.y * 0.22) - primaryGroup.rotation.x) * 0.04;
        primaryGroup.rotation.y += ((this.smoothPointer.x * 0.3) - primaryGroup.rotation.y) * 0.04;
        primaryGroup.rotation.z = Math.sin(time * 0.4) * 0.08 * motion;
        primaryGroup.position.y = Math.sin(time * 0.7) * 0.18 - scrollLift;
        primaryGroup.scale.setScalar(1 + this.smoothScroll * 0.16);

        particleMesh.rotation.y += 0.0016 * motion;
        particleMesh.rotation.x += 0.0007 * motion;
        particleMesh.rotation.z = Math.sin(time * 0.2) * 0.02 * motion;

        camera.position.z = 10 - this.smoothScroll * 2;
        camera.position.x = damp(camera.position.x, this.smoothPointer.x * 0.45, 5, delta);
        camera.position.y = damp(camera.position.y, this.smoothPointer.y * 0.2, 5, delta);
        camera.lookAt(0, 0, 0);

        try {
            renderer.render(scene, camera);
        } catch (error) {
            console.error('[catalog-preview] 3D render error:', error);
            this.ready = false;
            this.host.dataset.canvasMode = 'error';
        }
    }

    start() {
        const hasWebGL = supportsWebGL();

        if (this.accentRaw && !this.accentRaw.includes('var(')) {
            this.host.style.setProperty('--tmpl-accent', this.accentRaw);
        }

        if (!hasWebGL || this.reducedMotion || !this.enabled) {
            this.host.dataset.canvasReason = !this.enabled
                ? 'disabled'
                : (this.reducedMotion ? 'reduced-motion' : 'no-webgl');
            return;
        }

        window.requestAnimationFrame(() => {
            if (this.destroyed) {
                return;
            }

            try {
                if (!this.buildScene()) {
                    return;
                }

                this.startLoop();
                this.observe();
            } catch (error) {
                console.error('[catalog-preview] 3D scene error:', error);
                this.host.dataset.canvasMode = 'error';
                this.destroy();
            }
        });
    }

    observe() {
        const host = this.host;

        if ('ResizeObserver' in window) {
            this.ro = new ResizeObserver(() => {
                window.requestAnimationFrame(() => this.resize());
            });
            this.ro.observe(host);
        }

        if ('IntersectionObserver' in window) {
            this.io = new IntersectionObserver((entries) => {
                for (const entry of entries) {
                    this.inView = entry.isIntersecting;
                }
            }, { rootMargin: '50px', threshold: 0 });
            this.io.observe(host);
        }

        this.handlers.pointerMove = (event) => {
            this.pointer = {
                x: (event.clientX / window.innerWidth) * 2 - 1,
                y: -((event.clientY / window.innerHeight) * 2 - 1),
            };
        };
        window.addEventListener('pointermove', this.handlers.pointerMove, { passive: true });

        this.handlers.scroll = () => {
            this.scrollProgress = Math.min(window.scrollY / Math.max(window.innerHeight, 1), 1);
        };
        this.handlers.scroll();
        window.addEventListener('scroll', this.handlers.scroll, { passive: true });

        this.handlers.resize = () => {
            window.requestAnimationFrame(() => this.resize());
        };
        window.addEventListener('resize', this.handlers.resize);

        this.handlers.visibility = () => {
            this.pageVisible = !document.hidden;
        };
        document.addEventListener('visibilitychange', this.handlers.visibility);
    }

    destroy() {
        this.destroyed = true;

        if (this.frame) {
            window.cancelAnimationFrame(this.frame);
        }
        this.frame = 0;

        if (this.ro) {
            this.ro.disconnect();
            this.ro = null;
        }

        if (this.io) {
            this.io.disconnect();
            this.io = null;
        }

        if (this.handlers.pointerMove) {
            window.removeEventListener('pointermove', this.handlers.pointerMove);
        }
        if (this.handlers.scroll) {
            window.removeEventListener('scroll', this.handlers.scroll);
        }
        if (this.handlers.resize) {
            window.removeEventListener('resize', this.handlers.resize);
        }
        if (this.handlers.visibility) {
            document.removeEventListener('visibilitychange', this.handlers.visibility);
        }

        if (this.scene) {
            this.scene.traverse((object) => {
                if (object instanceof THREE.Mesh || object instanceof THREE.Points) {
                    if (object.geometry) {
                        object.geometry.dispose();
                    }

                    const materials = Array.isArray(object.material) ? object.material : [object.material];
                    materials.forEach((material) => {
                        if (material) {
                            material.dispose();
                        }
                    });
                }
            });
        }

        if (this.renderer) {
            const canvas = this.renderer.domElement;

            if (canvas && this.handlers.contextLoss) {
                canvas.removeEventListener('webglcontextlost', this.handlers.contextLoss);
            }
            if (canvas && this.handlers.contextRestored) {
                canvas.removeEventListener('webglcontextrestored', this.handlers.contextRestored);
            }

            this.renderer.dispose();

            if (canvas && canvas.parentNode) {
                canvas.parentNode.removeChild(canvas);
            }
        }

        this.handlers = {};
        this.renderer = null;
        this.scene = null;
        this.camera = null;
        this.primaryGroup = null;
        this.particleMesh = null;
        this.primaryMaterial = null;
        this.ready = false;
        this.host.classList.remove('is-ready');
    }
}

export function initExperienceCanvases() {
    const hosts = document.querySelectorAll('[data-experience-canvas]');
    const scenes = [];

    for (const host of hosts) {
        if (host.dataset.experienceReady === '1') {
            continue;
        }
        host.dataset.experienceReady = '1';

        const scene = new ExperienceScene(host);
        host.__tmplExperience = scene;
        scenes.push(scene);
        scene.start();
    }

    return scenes;
}

(()=>{function e(e){let t=Array.from(e.querySelectorAll(`[data-lintas-billing]`)),n=Array.from(e.querySelectorAll(`[data-lintas-price]`));if(t.length===0)return;let r=`monthly`,i=e=>`Rp ${e.toLocaleString(`id-ID`)}`,a=()=>{t.forEach(e=>{e.classList.toggle(`active`,e.dataset.lintasBilling===r)}),n.forEach(e=>{let t=Number(e.dataset.base);if(!Number.isFinite(t))return;let n=r===`yearly`?Math.round(t*.83):t;e.textContent=i(n)})};t.forEach(e=>{e.addEventListener(`click`,()=>{r=e.dataset.lintasBilling===`yearly`?`yearly`:`monthly`,a()})})}function t(e){let t=Array.from(e.querySelectorAll(`[data-lintas-faq-item]`));if(t.length===0)return;let n=t.findIndex(e=>e.classList.contains(`lintas-faq__item--open`));n<0&&(n=null);let r=()=>{t.forEach((e,t)=>{let r=n===t;e.classList.toggle(`lintas-faq__item--open`,r);let i=e.querySelector(`[data-lintas-faq-btn]`),a=e.querySelector(`.lintas-faq__a`);i&&i.setAttribute(`aria-expanded`,r?`true`:`false`),a&&(a.hidden=!r)})};t.forEach((e,t)=>{let i=e.querySelector(`[data-lintas-faq-btn]`);i&&i.addEventListener(`click`,()=>{n=n===t?null:t,r()})})}function n(e){let t=e.querySelector(`[data-lintas-blob]`);if(!t)return;let n=t.getBoundingClientRect();if(n.width===0||n.height===0)return;let r=Math.min(window.devicePixelRatio||1,2);t.width=n.width*r,t.height=n.height*r;let i=null;try{i=t.getContext(`webgl2`)||t.getContext(`webgl`)}catch{return}if(!i)return;let a=(e,t)=>{let n=i.createShader(e);return i.shaderSource(n,t),i.compileShader(n),n},o=i.createProgram();if(i.attachShader(o,a(i.VERTEX_SHADER,`
      attribute vec2 aPos;
      void main() {
        gl_Position = vec4(aPos, 0.0, 1.0);
      }
    `)),i.attachShader(o,a(i.FRAGMENT_SHADER,`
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
    `)),i.linkProgram(o),!i.getProgramParameter(o,i.LINK_STATUS))return;let s=new Float32Array([-1,-1,1,-1,-1,1,1,1]),c=i.createBuffer();i.bindBuffer(i.ARRAY_BUFFER,c),i.bufferData(i.ARRAY_BUFFER,s,i.STATIC_DRAW);let l=i.getAttribLocation(o,`aPos`),u=i.getUniformLocation(o,`uResolution`),d=i.getUniformLocation(o,`uTime`),f=i.getUniformLocation(o,`uMouse`),p=0,m=0,h=!0;window.addEventListener(`mousemove`,e=>{p=e.clientX/window.innerWidth*2-1,m=-(e.clientY/window.innerHeight*2-1)}),`IntersectionObserver`in window&&new IntersectionObserver(e=>{h=e[0]?e[0].isIntersecting:!1},{threshold:.1}).observe(t);let g=performance.now(),_=()=>{if(requestAnimationFrame(_),!h)return;let e=(performance.now()-g)/1e3;i.viewport(0,0,i.drawingBufferWidth,i.drawingBufferHeight),i.clearColor(0,0,0,0),i.clear(i.COLOR_BUFFER_BIT),i.enable(i.BLEND),i.blendFunc(i.SRC_ALPHA,i.ONE_MINUS_SRC_ALPHA),i.useProgram(o),i.bindBuffer(i.ARRAY_BUFFER,c),i.enableVertexAttribArray(l),i.vertexAttribPointer(l,2,i.FLOAT,!1,0,0),i.uniform2f(u,i.drawingBufferWidth,i.drawingBufferHeight),i.uniform1f(d,e),i.uniform2f(f,p,m),i.drawArrays(i.TRIANGLE_STRIP,0,4)};requestAnimationFrame(_)}function r(){let r=document.querySelector(`[data-preview-root="saas-3"]`);if(!r)return;let i=window.matchMedia(`(prefers-reduced-motion: reduce)`).matches;e(r),t(r),i||window.setTimeout(()=>n(r),80)}document.readyState===`loading`?document.addEventListener(`DOMContentLoaded`,r,{once:!0}):r()})();
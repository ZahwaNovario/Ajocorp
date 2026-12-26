(()=>{let e=`ATUR-X7K2`,t=`atur-theme`,n={"--tmpl-bg":`oklch(98% 0.005 90)`,"--tmpl-fg":`oklch(15% 0.02 280)`,"--tmpl-muted":`oklch(50% 0.01 280)`,"--tmpl-border":`oklch(90% 0.005 90)`,"--tmpl-surface":`oklch(96% 0.005 90)`,"--tmpl-surface-elevated":`oklch(99% 0.005 90)`,"--tmpl-accent":`oklch(45% 0.16 305)`,"--tmpl-accent-soft":`oklch(92% 0.04 305)`,"--tmpl-accent-fg":`oklch(99% 0.005 90)`,"--tmpl-bg-elevated":`oklch(99% 0.005 90)`},r={"--tmpl-bg":`oklch(12% 0.02 280)`,"--tmpl-fg":`oklch(96% 0.005 90)`,"--tmpl-muted":`oklch(70% 0.01 280)`,"--tmpl-border":`oklch(25% 0.02 280)`,"--tmpl-surface":`oklch(18% 0.02 280)`,"--tmpl-surface-elevated":`oklch(22% 0.02 280)`,"--tmpl-accent":`oklch(72% 0.16 305)`,"--tmpl-accent-soft":`oklch(25% 0.10 305)`,"--tmpl-accent-fg":`oklch(12% 0.02 280)`,"--tmpl-bg-elevated":`oklch(22% 0.02 280)`},i={studio:{base:99e3,perSeat:0,label:`Atur Studio`,audience:`Untuk: studio 1-3 orang`},agensi:{base:249e3,perSeat:25e3,label:`Atur Agensi`,audience:`Untuk: agensi 4-15 orang`},"studio-pro":{base:499e3,perSeat:4e4,label:`Atur Studio Pro`,audience:`Untuk: studio 15+ orang`}},a=null;function o(e,t){let n=e.querySelector(`[data-atur-toast]`);n&&(n.textContent=t,n.hidden=!1,a&&window.clearTimeout(a),a=window.setTimeout(()=>{n.hidden=!0},1800))}function s(e){let i=!1;try{i=localStorage.getItem(t)===`dark`}catch{i=!1}let a=Array.from(e.querySelectorAll(`[data-theme-toggle]`)),o=t=>{let i=t?r:n;document.documentElement.classList.toggle(`dark`,t),Object.entries(i).forEach(([t,n])=>{e.style.setProperty(t,n)}),e.style.background=i[`--tmpl-bg`],e.style.color=i[`--tmpl-fg`],a.forEach(e=>{e.setAttribute(`aria-pressed`,t?`true`:`false`),e.setAttribute(`aria-label`,t?`Aktifkan mode terang`:`Aktifkan mode gelap`)})},s=()=>{i=!i,o(i);try{localStorage.setItem(t,i?`dark`:`light`)}catch{}};o(i),e.addEventListener(`click`,t=>{let n=t.target.closest(`[data-theme-toggle], [data-preview-theme-toggle]`);n&&e.contains(n)&&s()}),document.addEventListener(`preview:theme-toggle`,s)}function c(e){let t=e.querySelector(`[data-atur-plan]`),n=e.querySelector(`[data-atur-seats-input]`),r=e.querySelector(`[data-atur-seats]`),a=Array.from(e.querySelectorAll(`[data-atur-billing]`)),o=e.querySelector(`[data-atur-total]`),s=e.querySelector(`[data-atur-billing-label]`),c=e.querySelector(`[data-atur-plan-label]`),l=e.querySelector(`[data-atur-plan-audience]`),u=Array.from(e.querySelectorAll(`[data-atur-tier]`)),d=`agensi`,f=`monthly`,p=5,m=e=>`Rp ${e.toLocaleString(`id-ID`)}`,h=()=>{let e=i[d];if(!e)return;let n=(e.base+e.perSeat*(p-1))*(f===`yearly`?10:1);o&&(o.textContent=m(n)),r&&(r.textContent=String(p)),s&&(s.textContent=f===`yearly`?`tahun`:`bulan`),c&&(c.textContent=e.label),l&&(l.textContent=e.audience),t&&t.value!==d&&(t.value=d),a.forEach(e=>{e.classList.toggle(`active`,e.dataset.aturBilling===f)}),u.forEach(e=>{e.classList.toggle(`atur-tier--active`,e.dataset.aturTier===d)})};t&&t.addEventListener(`change`,()=>{d=t.value,h()}),n&&n.addEventListener(`input`,()=>{let e=Number(n.value);p=Number.isFinite(e)?Math.min(50,Math.max(1,e)):1,h()}),a.forEach(e=>{e.addEventListener(`click`,()=>{f=e.dataset.aturBilling===`yearly`?`yearly`:`monthly`,h()})}),u.forEach(e=>{e.addEventListener(`click`,()=>{let t=e.dataset.aturTier;t&&i[t]&&(d=t,h())})}),h()}function l(e){let t=Array.from(e.querySelectorAll(`[data-atur-faq-item]`));if(t.length===0)return;let n=t.findIndex(e=>e.classList.contains(`atur-faq__item--open`));n<0&&(n=null);let r=()=>{t.forEach((e,t)=>{let r=n===t;e.classList.toggle(`atur-faq__item--open`,r);let i=e.querySelector(`[data-atur-faq-btn]`),a=e.querySelector(`.atur-faq__a`);i&&i.setAttribute(`aria-expanded`,r?`true`:`false`),a&&(a.hidden=!r)})};t.forEach((e,t)=>{let i=e.querySelector(`[data-atur-faq-btn]`);i&&i.addEventListener(`click`,()=>{n=n===t?null:t,r()})})}function u(t){let n=t.querySelector(`[data-atur-copy]`);n&&n.addEventListener(`click`,async()=>{try{await navigator.clipboard.writeText(e),o(t,`Disalin! Bagikan ke teman.`)}catch{o(t,`Salin manual: ${e}`)}})}function d(e){let t=e.querySelector(`[data-atur-modal]`),n=e.querySelector(`[data-atur-modal-backdrop]`),r=e.querySelector(`[data-atur-open-demo]`),i=e.querySelector(`[data-atur-modal-close]`),a=e.querySelector(`[data-atur-demo-form]`);if(!t||!a)return;let s=a.querySelector(`[data-atur-demo-date]`),c=a.querySelector(`[data-atur-demo-time]`),l=a.querySelector(`[data-atur-demo-name]`),u=a.querySelector(`[data-atur-demo-studio]`),d=e=>{t.hidden=!e,n&&(n.hidden=!e),e&&s&&s.focus()};r&&r.addEventListener(`click`,()=>d(!0)),i&&i.addEventListener(`click`,()=>d(!1)),n&&n.addEventListener(`click`,()=>d(!1)),document.addEventListener(`keydown`,e=>{e.key===`Escape`&&!t.hidden&&d(!1)}),a.addEventListener(`submit`,t=>{t.preventDefault();let n=s?s.value:``,r=l?l.value.trim():``;if(!n||!r){o(e,`Tanggal dan nama dulu ya`);return}let i=u?u.value.trim():``,a=c?c.value:`14:00`,f=`Halo Atur, saya ${r||`[nama]`} dari ${i||`[studio]`} mau jadwalkan demo hari ${n||`[tanggal]`} jam ${a} WIB. Thanks!`;window.open(`https://wa.me/6285188627365?text=${encodeURIComponent(f)}`,`_blank`,`noopener,noreferrer`),d(!1)})}function f(e,t){let n=e.querySelector(`[data-atur-line]`);if(!n)return;let r=n.getBoundingClientRect();if(r.width===0||r.height===0)return;let i=Math.min(window.devicePixelRatio||1,2);n.width=r.width*i,n.height=r.height*i;let a=null;try{a=n.getContext(`webgl2`)||n.getContext(`webgl`)}catch{return}if(!a)return;let o=r.width/r.height,s=(e,t)=>{let n=a.createShader(e);return a.shaderSource(n,t),a.compileShader(n),n},c=a.createProgram();if(a.attachShader(c,s(a.VERTEX_SHADER,`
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
    `)),a.attachShader(c,s(a.FRAGMENT_SHADER,`
      precision mediump float;
      uniform vec3 uColor;
      void main() {
        gl_FragColor = vec4(uColor, 1.0);
      }
    `)),a.linkProgram(c),!a.getProgramParameter(c,a.LINK_STATUS))return;let l=[];for(let e=0;e<=200;e+=1){let t=e/200,n=t*2-1,r=-.3+Math.sin(t*Math.PI*1.5)*.25-t*.05;l.push(n,r,t)}let u=a.createBuffer();a.bindBuffer(a.ARRAY_BUFFER,u),a.bufferData(a.ARRAY_BUFFER,new Float32Array(l),a.STATIC_DRAW),a.useProgram(c),a.uniform3f(a.getUniformLocation(c,`uColor`),.48,.16,.28);let d=a.getAttribLocation(c,`aPos`),f=a.getAttribLocation(c,`aDir`),p=a.getUniformLocation(c,`uDraw`),m=a.getUniformLocation(c,`uReverse`),h=a.getUniformLocation(c,`uAspect`),g=(e,t)=>{a.viewport(0,0,a.drawingBufferWidth,a.drawingBufferHeight),a.clearColor(0,0,0,0),a.clear(a.COLOR_BUFFER_BIT),a.useProgram(c),a.bindBuffer(a.ARRAY_BUFFER,u),a.enableVertexAttribArray(d),a.vertexAttribPointer(d,2,a.FLOAT,!1,12,0),a.enableVertexAttribArray(f),a.vertexAttribPointer(f,1,a.FLOAT,!1,12,8),a.uniform1f(p,e),a.uniform1f(m,t),a.uniform1f(h,o),a.drawArrays(a.LINE_STRIP,0,201)};if(t){g(1,0);return}let _=performance.now(),v=()=>{let e=(performance.now()-_)/1e3,t=1,n=0;e<1.6?t=e/1.6:e>=3.2&&(n=Math.min(1,Math.max(0,(e-3.2)/2))),g(t,n),e<5.3&&requestAnimationFrame(v)};requestAnimationFrame(v)}function p(e,t){let n=e.querySelector(`[data-atur-cloud]`);if(!n)return;let r=n.getBoundingClientRect();if(r.width===0||r.height===0)return;let i=Math.min(window.devicePixelRatio||1,1.5);n.width=r.width*i,n.height=r.height*i;let a=null;try{a=n.getContext(`webgl2`)||n.getContext(`webgl`)}catch{return}if(!a)return;let o=r.width/r.height,s=(e,t)=>{let n=a.createShader(e);return a.shaderSource(n,t),a.compileShader(n),n},c=a.createProgram();if(a.attachShader(c,s(a.VERTEX_SHADER,`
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
    `)),a.attachShader(c,s(a.FRAGMENT_SHADER,`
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
    `)),a.linkProgram(c),!a.getProgramParameter(c,a.LINK_STATUS))return;let l=t?240:600,u=[];for(let e=0;e<l;e+=1){let t=e/l,n=t*2-1,r=.55+(Math.random()-.5)*.08,i=t,a=.4+Math.random()*.1,o=Math.cos(i*Math.PI*2)*a,s=Math.sin(i*Math.PI*2)*a;u.push(n,r,t,i,o,s,Math.random())}let d=a.createBuffer();a.bindBuffer(a.ARRAY_BUFFER,d),a.bufferData(a.ARRAY_BUFFER,new Float32Array(u),a.STATIC_DRAW),a.useProgram(c),a.uniform3f(a.getUniformLocation(c,`uColorA`),.48,.16,.28),a.uniform3f(a.getUniformLocation(c,`uColorB`),.66,.32,.18);let f=a.getAttribLocation(c,`aPos`),p=a.getAttribLocation(c,`aDir`),m=a.getAttribLocation(c,`aTarget`),h=a.getAttribLocation(c,`aRandom`),g=a.getUniformLocation(c,`uProgress`),_=a.getUniformLocation(c,`uTime`),v=a.getUniformLocation(c,`uMouseX`),y=a.getUniformLocation(c,`uMouseY`),b=a.getUniformLocation(c,`uAspect`),x=0,S=0,C=!1;window.addEventListener(`mousemove`,e=>{x=e.clientX/window.innerWidth*2-1,S=-(e.clientY/window.innerHeight*2-1)}),`IntersectionObserver`in window?new IntersectionObserver(e=>{C=e[0]?e[0].isIntersecting:!1},{threshold:.1}).observe(n):C=!0;let w=performance.now(),T=()=>{if(requestAnimationFrame(T),!C)return;let e=(performance.now()-w)/1e3,t=.5+.5*Math.sin(e*.2);a.viewport(0,0,a.drawingBufferWidth,a.drawingBufferHeight),a.clearColor(0,0,0,0),a.clear(a.COLOR_BUFFER_BIT),a.useProgram(c),a.bindBuffer(a.ARRAY_BUFFER,d),a.enableVertexAttribArray(f),a.vertexAttribPointer(f,2,a.FLOAT,!1,28,0),a.enableVertexAttribArray(p),a.vertexAttribPointer(p,1,a.FLOAT,!1,28,8),a.enableVertexAttribArray(m),a.vertexAttribPointer(m,1,a.FLOAT,!1,28,12),a.enableVertexAttribArray(h),a.vertexAttribPointer(h,1,a.FLOAT,!1,28,24),a.uniform1f(g,t),a.uniform1f(_,e),a.uniform1f(v,x),a.uniform1f(y,S),a.uniform1f(b,o),a.drawArrays(a.POINTS,0,l)};requestAnimationFrame(T)}function m(){let e=document.querySelector(`[data-preview-root="saas-1"]`);if(!e)return;let t=window.matchMedia(`(prefers-reduced-motion: reduce)`).matches;s(e),c(e),l(e),u(e),d(e),f(e,t),window.setTimeout(()=>p(e,t),80)}document.readyState===`loading`?document.addEventListener(`DOMContentLoaded`,m,{once:!0}):m()})();
(()=>{let e=document.querySelector(`[data-preview-root="wedding-1"]`);if(!e)return;let t=new WeakMap;function n(e){document.readyState===`loading`?document.addEventListener(`DOMContentLoaded`,e,{once:!0}):e()}function r(t){e.dispatchEvent(new CustomEvent(`preview:lightbox-open`,{detail:{index:t},bubbles:!0}))}function i(e){let n=e.querySelector(`[data-bank-icon="copy"]`),r=e.querySelector(`[data-bank-icon="check"]`),i=e.querySelector(`[data-bank-label]`);e.classList.add(`ar-bank--copied`),n&&(n.style.display=`none`),r&&(r.style.display=`inline-flex`),i&&(i.textContent=`Tersalin`);let a=t.get(e);a&&window.clearTimeout(a);let o=window.setTimeout(()=>{e.classList.remove(`ar-bank--copied`),n&&(n.style.display=`inline-flex`),r&&(r.style.display=`none`),i&&(i.textContent=`Salin`),t.delete(e)},1800);t.set(e,o)}function a(){e.querySelectorAll(`[data-copy-bank]`).forEach(e=>{e.addEventListener(`click`,async()=>{let t=e.closest(`[data-bank-id]`);if(!t)return;let n=`${t.dataset.bankName||``} ${t.dataset.bankNumber||``} a.n. ${t.dataset.bankHolder||``}`;try{navigator.clipboard&&typeof navigator.clipboard.writeText==`function`&&await navigator.clipboard.writeText(n)}catch{}i(t)})})}function o(){e.querySelectorAll(`[data-lightbox-index]`).forEach(e=>{e.addEventListener(`click`,()=>{let t=Number.parseInt(e.dataset.lightboxIndex||``,10);Number.isNaN(t)||r(t)})})}function s(){let e=new Blob([`BEGIN:VCALENDAR\r
VERSION:2.0\r
PRODID:-//AjoClub//Wedding//ID\r
BEGIN:VEVENT\r
UID:anindya-rama-wedding-2026@ajoclub.id\r
DTSTAMP:20260101T000000Z\r
DTSTART:20260314T010000Z\r
DTEND:20260314T150000Z\r
SUMMARY:Akad Nikah & Resepsi Anindya & Rama\r
DESCRIPTION:Pernikahan Anindya & Rama, Sabtu 14 Maret 2026, Bandung. Akad 08:00 di Masjid Al-Ikhlas, Resepsi 11:00 di Sasana Budaya Ganesha.\r
LOCATION:Masjid Al-Ikhlas, Bandung\r
END:VEVENT\r
END:VCALENDAR`],{type:`text/calendar;charset=utf-8`}),t=URL.createObjectURL(e),n=document.createElement(`a`);n.href=t,n.download=`anindya-rama-wedding.ics`,document.body.appendChild(n),n.click(),document.body.removeChild(n),URL.revokeObjectURL(t)}function c(){window.open(`https://wa.me/6285188627365?text=Halo%2C%20saya%20mau%20link%20live%20streaming%20pernikahan%20Anindya%20%26%20Rama.`,`_blank`,`noopener,noreferrer`)}function l(){let t=e.querySelector(`[data-download-ics]`);t&&t.addEventListener(`click`,s);let n=e.querySelector(`[data-open-live-stream]`);n&&n.addEventListener(`click`,c)}function u(){let t=e.querySelector(`.ar-hero__dust`);if(!(t instanceof HTMLCanvasElement))return;let n=t.getBoundingClientRect();if(n.width===0||n.height===0)return;let r=Math.min(window.devicePixelRatio||1,1.5);t.width=n.width*r,t.height=n.height*r;let i=null;try{i=t.getContext(`webgl2`)||t.getContext(`webgl`)}catch{return}if(!i)return;let a=n.width/n.height,o=i.createShader(i.VERTEX_SHADER),s=i.createShader(i.FRAGMENT_SHADER);if(!o||!s)return;i.shaderSource(o,`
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
    `),i.compileShader(o),i.shaderSource(s,`
      precision mediump float;
      uniform vec3 uColor;
      void main() {
        vec2 c = gl_PointCoord - vec2(0.5);
        float d = length(c);
        if (d > 0.5) discard;
        float alpha = smoothstep(0.5, 0.0, d) * 0.5;
        gl_FragColor = vec4(uColor, alpha);
      }
    `),i.compileShader(s);let c=i.createProgram();if(!c)return;i.attachShader(c,o),i.attachShader(c,s),i.linkProgram(c);let l=[];for(let e=0;e<7;e+=1){let e=(Math.random()-.5)*1.2,t=(Math.random()-.5)*.8,n=(Math.random()-.5)*2,r=(Math.random()-.5)*2,i=4+Math.random()*6;l.push(e,t,n,r,i)}let u=i.createBuffer();if(!u)return;i.bindBuffer(i.ARRAY_BUFFER,u),i.bufferData(i.ARRAY_BUFFER,new Float32Array(l),i.STATIC_DRAW);let d=i.getAttribLocation(c,`aPos`),f=i.getAttribLocation(c,`aDir`),p=i.getAttribLocation(c,`aSize`),m=i.getUniformLocation(c,`uTime`),h=i.getUniformLocation(c,`uAspect`);i.useProgram(c),i.uniform3f(i.getUniformLocation(c,`uColor`),1,.95,.88);let g=performance.now();function _(){let e=(performance.now()-g)/1e3;i.viewport(0,0,i.drawingBufferWidth,i.drawingBufferHeight),i.clearColor(0,0,0,0),i.clear(i.COLOR_BUFFER_BIT),i.useProgram(c),i.bindBuffer(i.ARRAY_BUFFER,u),i.enableVertexAttribArray(d),i.vertexAttribPointer(d,2,i.FLOAT,!1,20,0),i.enableVertexAttribArray(f),i.vertexAttribPointer(f,2,i.FLOAT,!1,20,8),i.enableVertexAttribArray(p),i.vertexAttribPointer(p,1,i.FLOAT,!1,20,16),i.uniform1f(m,e),i.uniform1f(h,a),i.drawArrays(i.POINTS,0,7),window.requestAnimationFrame(_)}_()}n(()=>{a(),o(),l(),window.matchMedia(`(prefers-reduced-motion: reduce)`).matches||window.setTimeout(u,100)})})();
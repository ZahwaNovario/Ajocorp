(()=>{let e=document.querySelector(`[data-preview-root="wedding-3"]`);if(!e)return;let t=new WeakMap;function n(e){document.readyState===`loading`?document.addEventListener(`DOMContentLoaded`,e,{once:!0}):e()}function r(t){e.dispatchEvent(new CustomEvent(`preview:lightbox-open`,{detail:{index:t},bubbles:!0}))}function i(e){let n=e.querySelector(`[data-bank-icon="copy"]`),r=e.querySelector(`[data-bank-icon="check"]`),i=e.querySelector(`[data-bank-label]`);e.classList.add(`sk-bank--copied`),n&&(n.style.display=`none`),r&&(r.style.display=`inline-flex`),i&&(i.textContent=`Tersalin`);let a=t.get(e);a&&window.clearTimeout(a);let o=window.setTimeout(()=>{e.classList.remove(`sk-bank--copied`),n&&(n.style.display=`inline-flex`),r&&(r.style.display=`none`),i&&(i.textContent=`Salin`),t.delete(e)},1800);t.set(e,o)}function a(){e.querySelectorAll(`[data-copy-bank]`).forEach(e=>{e.addEventListener(`click`,async()=>{let t=e.closest(`[data-bank-id]`);if(!t)return;let n=`${t.dataset.bankName||``} ${t.dataset.bankNumber||``} a.n. ${t.dataset.bankHolder||``}`;try{navigator.clipboard&&typeof navigator.clipboard.writeText==`function`&&await navigator.clipboard.writeText(n)}catch{}i(t)})})}function o(){e.querySelectorAll(`[data-lightbox-index]`).forEach(e=>{e.addEventListener(`click`,()=>{let t=Number.parseInt(e.dataset.lightboxIndex||``,10);Number.isNaN(t)||r(t)})})}function s(){let e=new Blob([`BEGIN:VCALENDAR\r
VERSION:2.0\r
PRODID:-//AjoClub//Wedding//ID\r
BEGIN:VEVENT\r
UID:sarah-kevin-wedding-2026@ajoclub.id\r
DTSTAMP:20260101T000000Z\r
DTSTART:20260314T010000Z\r
DTEND:20260314T130000Z\r
SUMMARY:Pernikahan Sarah & Kevin di Bali\r
DESCRIPTION:Akad 08:00 Pantai Melasti, Resepsi 14:00 Villa Infinity, Makan Malam 19:00 Sundara Beach Club.\r
LOCATION:Pantai Melasti, Ungasan, Bali\r
END:VEVENT\r
END:VCALENDAR`],{type:`text/calendar;charset=utf-8`}),t=URL.createObjectURL(e),n=document.createElement(`a`);n.href=t,n.download=`sarah-kevin-bali.ics`,document.body.appendChild(n),n.click(),document.body.removeChild(n),URL.revokeObjectURL(t)}function c(){window.open(`https://wa.me/6285188627365?text=Halo%2C%20saya%20mau%20tanya%20link%20live%20streaming%20pernikahan%20Sarah%20%26%20Kevin%20di%20Bali.`,`_blank`,`noopener,noreferrer`)}function l(){let t=e.querySelector(`[data-download-ics]`);t&&t.addEventListener(`click`,s);let n=e.querySelector(`[data-open-live-stream]`);n&&n.addEventListener(`click`,c)}function u(){let t=e.querySelector(`.sk-hero__wave`);if(!(t instanceof HTMLCanvasElement))return;let n=t.getBoundingClientRect();if(n.width===0||n.height===0)return;let r=Math.min(window.devicePixelRatio||1,1.5);t.width=n.width*r,t.height=n.height*r;let i=null;try{i=t.getContext(`webgl2`)||t.getContext(`webgl`)}catch{return}if(!i)return;let a=n.width/n.height,o=[];for(let e=0;e<=24;e+=1)for(let t=0;t<=48;t+=1){let n=(t/48-.5)*2,r=(e/24-.5)*1.2;o.push(n,0,r)}let s=[];for(let e=0;e<24;e+=1)for(let t=0;t<48;t+=1){let n=e*49+t,r=n+48+1;s.push(n,r),s.push(n,n+1)}let c=i.createShader(i.VERTEX_SHADER),l=i.createShader(i.FRAGMENT_SHADER);if(!c||!l)return;i.shaderSource(c,`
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
    `),i.compileShader(c),i.shaderSource(l,`
      precision mediump float;
      varying float vAlpha;
      void main() {
        gl_FragColor = vec4(0.58, 0.42, 0.32, vAlpha * 0.06);
      }
    `),i.compileShader(l);let u=i.createProgram();if(!u)return;i.attachShader(u,c),i.attachShader(u,l),i.linkProgram(u);let d=i.createBuffer();if(!d)return;i.bindBuffer(i.ARRAY_BUFFER,d),i.bufferData(i.ARRAY_BUFFER,new Float32Array(o),i.STATIC_DRAW);let f=i.createBuffer();if(!f)return;i.bindBuffer(i.ELEMENT_ARRAY_BUFFER,f),i.bufferData(i.ELEMENT_ARRAY_BUFFER,new Uint16Array(s),i.STATIC_DRAW);let p=i.getAttribLocation(u,`aPos`),m=i.getUniformLocation(u,`uTime`),h=i.getUniformLocation(u,`uAspect`),g=performance.now();function _(){let e=(performance.now()-g)/1e3;i.viewport(0,0,i.drawingBufferWidth,i.drawingBufferHeight),i.clearColor(0,0,0,0),i.clear(i.COLOR_BUFFER_BIT),i.enable(i.BLEND),i.blendFunc(i.SRC_ALPHA,i.ONE_MINUS_SRC_ALPHA),i.useProgram(u),i.bindBuffer(i.ARRAY_BUFFER,d),i.enableVertexAttribArray(p),i.vertexAttribPointer(p,3,i.FLOAT,!1,12,0),i.uniform1f(m,e),i.uniform1f(h,a),i.drawElements(i.LINES,s.length,i.UNSIGNED_SHORT,0),window.requestAnimationFrame(_)}_()}n(()=>{a(),o(),l(),window.matchMedia(`(prefers-reduced-motion: reduce)`).matches||window.setTimeout(u,100)})})();
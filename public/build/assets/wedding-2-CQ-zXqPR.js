(()=>{let e=document.querySelector(`[data-preview-root="wedding-2"]`);if(!e)return;let t=new WeakMap;function n(e){document.readyState===`loading`?document.addEventListener(`DOMContentLoaded`,e,{once:!0}):e()}function r(t){e.dispatchEvent(new CustomEvent(`preview:lightbox-open`,{detail:{index:t},bubbles:!0}))}function i(e){let n=e.querySelector(`[data-bank-icon="copy"]`),r=e.querySelector(`[data-bank-icon="check"]`),i=e.querySelector(`[data-bank-label]`);e.classList.add(`db-bank--copied`),n&&(n.style.display=`none`),r&&(r.style.display=`inline-flex`),i&&(i.textContent=`Tersalin`);let a=t.get(e);a&&window.clearTimeout(a);let o=window.setTimeout(()=>{e.classList.remove(`db-bank--copied`),n&&(n.style.display=`inline-flex`),r&&(r.style.display=`none`),i&&(i.textContent=`Salin`),t.delete(e)},1800);t.set(e,o)}function a(){e.querySelectorAll(`[data-copy-bank]`).forEach(e=>{e.addEventListener(`click`,async()=>{let t=e.closest(`[data-bank-id]`);if(!t)return;let n=`${t.dataset.bankName||``} ${t.dataset.bankNumber||``} a.n. ${t.dataset.bankHolder||``}`;try{navigator.clipboard&&typeof navigator.clipboard.writeText==`function`&&await navigator.clipboard.writeText(n)}catch{}i(t)})})}function o(){e.querySelectorAll(`[data-lightbox-index]`).forEach(e=>{e.addEventListener(`click`,()=>{let t=Number.parseInt(e.dataset.lightboxIndex||``,10);Number.isNaN(t)||r(t)})})}function s(){let e=new Blob([`BEGIN:VCALENDAR\r
VERSION:2.0\r
PRODID:-//AjoClub//Wedding//ID\r
BEGIN:VEVENT\r
UID:dita-budi-wedding-2026@ajoclub.id\r
DTSTAMP:20260101T000000Z\r
DTSTART:20260620T020000Z\r
DTEND:20260620T140000Z\r
SUMMARY:Akad Nikah & Resepsi Dita & Budi\r
DESCRIPTION:Pernikahan Dita & Budi, Sabtu 20 Juni 2026, Jakarta. Akad 09:00 di Masjid Raya Al-Azhar, Resepsi 12:00 di Hotel Mulia Senayan.\r
LOCATION:Masjid Raya Al-Azhar, Jakarta Selatan\r
END:VEVENT\r
END:VCALENDAR`],{type:`text/calendar;charset=utf-8`}),t=URL.createObjectURL(e),n=document.createElement(`a`);n.href=t,n.download=`dita-budi-wedding.ics`,document.body.appendChild(n),n.click(),document.body.removeChild(n),URL.revokeObjectURL(t)}function c(){window.open(`https://wa.me/6285188627365?text=Halo%2C%20saya%20mau%20link%20live%20streaming%20pernikahan%20Dita%20%26%20Budi.`,`_blank`,`noopener,noreferrer`)}function l(){let t=e.querySelector(`[data-download-ics]`);t&&t.addEventListener(`click`,s);let n=e.querySelector(`[data-open-live-stream]`);n&&n.addEventListener(`click`,c)}function u(){let t=e.querySelector(`.db-hero__torus`);if(!(t instanceof HTMLCanvasElement))return;let n=t.getBoundingClientRect();if(n.width===0||n.height===0)return;let r=Math.min(window.devicePixelRatio||1,1.5);t.width=n.width*r,t.height=n.height*r;let i=null;try{i=t.getContext(`webgl2`)||t.getContext(`webgl`)}catch{return}if(!i)return;let a=n.width/n.height,o=.38,s=.12,c=[];for(let e=0;e<=64;e+=1){let t=e/64*Math.PI*2;for(let e=0;e<=24;e+=1){let n=e/24*Math.PI*2,r=(o+s*Math.cos(n))*Math.cos(t),i=(o+s*Math.cos(n))*Math.sin(t),a=s*Math.sin(n);c.push(r,i,a)}}let l=[];for(let e=0;e<64;e+=1)for(let t=0;t<24;t+=1){let n=e*25+t,r=n+24+1;l.push(n,r,n+1),l.push(r,r+1,n+1)}let u=i.createShader(i.VERTEX_SHADER),d=i.createShader(i.FRAGMENT_SHADER);if(!u||!d)return;i.shaderSource(u,`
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
    `),i.compileShader(u),i.shaderSource(d,`
      precision mediump float;
      void main() {
        gl_FragColor = vec4(0.28, 0.36, 0.55, 0.07);
      }
    `),i.compileShader(d);let f=i.createProgram();if(!f)return;i.attachShader(f,u),i.attachShader(f,d),i.linkProgram(f);let p=i.createBuffer();if(!p)return;i.bindBuffer(i.ARRAY_BUFFER,p),i.bufferData(i.ARRAY_BUFFER,new Float32Array(c),i.STATIC_DRAW);let m=i.createBuffer();if(!m)return;i.bindBuffer(i.ELEMENT_ARRAY_BUFFER,m),i.bufferData(i.ELEMENT_ARRAY_BUFFER,new Uint16Array(l),i.STATIC_DRAW);let h=i.getAttribLocation(f,`aPos`),g=i.getUniformLocation(f,`uTime`),_=i.getUniformLocation(f,`uAspect`),v=performance.now();function y(){let e=(performance.now()-v)/1e3;i.viewport(0,0,i.drawingBufferWidth,i.drawingBufferHeight),i.clearColor(0,0,0,0),i.clear(i.COLOR_BUFFER_BIT),i.enable(i.BLEND),i.blendFunc(i.SRC_ALPHA,i.ONE_MINUS_SRC_ALPHA),i.useProgram(f),i.bindBuffer(i.ARRAY_BUFFER,p),i.enableVertexAttribArray(h),i.vertexAttribPointer(h,3,i.FLOAT,!1,12,0),i.uniform1f(g,e),i.uniform1f(_,a),i.drawElements(i.LINES,l.length,i.UNSIGNED_SHORT,0),window.requestAnimationFrame(y)}y()}n(()=>{a(),o(),l(),window.matchMedia(`(prefers-reduced-motion: reduce)`).matches||window.setTimeout(u,100)})})();
import fs from "node:fs"; import path from "node:path"; import { chromium } from "playwright-core";
function exe(){const d=path.join(process.env.LOCALAPPDATA||"","ms-playwright");for(const dir of fs.readdirSync(d).filter(n=>/^chromium-\d+$/.test(n)).sort().reverse()){for(const rel of ["chrome-win64/chrome.exe","chrome-win/chrome.exe"]){const c=path.join(d,dir,rel);if(fs.existsSync(c))return c;}}}
const out=path.resolve("storage/app/visual-audit");
const b=await chromium.launch({executablePath:exe(),headless:true,args:["--no-sandbox"]});
const ctx=await b.newContext({viewport:{width:375,height:812},isMobile:true,hasTouch:true,deviceScaleFactor:2});
const p=await ctx.newPage();
await p.goto("http://localhost:8000",{waitUntil:"domcontentloaded"});
await p.waitForFunction(()=>!document.querySelector("[data-ajo-preloader]"),{timeout:8000}).catch(()=>{});
await p.waitForTimeout(600);
for (const [name,sel] of [["capabilities","#capabilities"],["process","#process"],["work","#work"],["studio","#studio"]]) {
  await p.locator(sel).scrollIntoViewIfNeeded();
  await p.waitForTimeout(500);
  await p.screenshot({path:path.join(out,`mobile-${name}.png`)});
}
await b.close();
console.log("ok");


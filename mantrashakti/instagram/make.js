// node instagram/make.js  -> 1080x1350 Instagram images, one per pair in POSTS
const {chromium}=require('playwright'),path=require('path');
const G={ // zodiac glyphs, 100x100
mesha:'<path d="M50 92V44C50 20 42 10 29 10 17 10 10 19 10 30c0 10 7 17 16 17M50 44C50 20 58 10 71 10c12 0 19 9 19 20 0 10-7 17-16 17"/>',
vrishabha:'<circle cx="50" cy="65" r="26"/><path d="M12 9c5 20 18 30 38 30S83 29 88 9"/>'};
const POSTS=[{file:'01-mesha-vrishabha',signs:[
{id:'mesha',d:'मेष',n:'Mesha',e:'Aries',h:'Build quietly, then step forward',m:'January, July',md:'ॐ भौमाय नमः',
 q:[['Career','Visible all year. Take the bigger role, with terms in writing.'],['Money','Spend carefully until June. Savings improve after.'],['Love','Patience at home first. Warmth returns from late June.'],['Health','Protect your sleep. Go slower June to October.']]},
{id:'vrishabha',d:'वृषभ',n:'Vrishabha',e:'Taurus',h:'Gains first, then simplify',m:'March',md:'ॐ शुक्राय नमः',
 q:[['Career','January to May is the time to ask for a raise or client.'],['Money','Collect dues early. Review loans June to October.'],['Love','Comfort and family joy grow from 26 June.'],['Health','Rest matters more from June. Keep evenings quiet.']]}]}];
const col=s=>`<section class="${s.id}"><div class="med"><svg viewBox="0 0 100 100">${G[s.id]}</svg></div><h2><span class="dev">${s.d}</span>${s.n} <i>(${s.e})</i></h2><p class="h">${s.h}</p><dl>${s.q.map(([a,b])=>`<dt>${a}</dt><dd>${b}</dd>`).join('')}</dl><p class="b"><b>${s.m.includes(',')?'Best months':'Best month'}</b>${s.m}</p><p class="mm"><b>Mantra</b><span class="dev">${s.md}</span></p></section>`;
const page=p=>`<meta charset=utf-8><link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@700&family=DM+Sans:wght@400;500;700;800&family=Tiro+Devanagari+Hindi&display=block" rel=stylesheet><style>
*{box-sizing:border-box;margin:0}body{width:1080px;height:1350px;display:grid;grid-template-rows:138px 1fr 162px;font:500 28px/1.3 "DM Sans";background:#3d0c05;overflow:hidden}
header{display:flex;align-items:center;justify-content:space-between;padding:0 52px;color:#ffd978}h1{font:700 76px/1 "Cormorant Garamond"}header span{font:700 34px "Cormorant Garamond";color:#fff3da}
main{display:grid;grid-template-columns:1fr 1fr}section{padding:30px 44px 26px 52px;display:flex;flex-direction:column;--a:#ffd978;--t:#fff3da;--g:#ffbd4a;background:linear-gradient(160deg,#a5331a,#6a190c 80%);color:var(--t)}
section:nth-child(2){--a:#8f2412;--t:#2a1914;--g:#8f2412;background:linear-gradient(160deg,#fff3d8,#fbd999);padding:30px 52px 26px 44px}
.med{width:196px;height:196px;margin:0 auto 10px;border-radius:50%;display:grid;place-items:center;background:repeating-conic-gradient(from -3deg,var(--g) 0 6deg,transparent 6deg 15deg);-webkit-mask:none;position:relative}
.med::before{content:"";position:absolute;inset:15px;border-radius:50%;background:#7a1f10;border:4px solid var(--g)}section:nth-child(2) .med::before{background:#fff8ea}
svg{position:relative;width:98px;fill:none;stroke:var(--g);stroke-width:10;stroke-linecap:round}
h2{text-align:center;font:700 38px/1.1 "Cormorant Garamond"}h2 .dev{display:block;font-size:72px;line-height:1.25;color:var(--a);font-weight:400}h2 i{font-style:normal}.dev{font-family:"Tiro Devanagari Hindi"}
.h{text-align:center;font:700 33px/1.1 "Cormorant Garamond";color:var(--a);margin:8px 0 14px;white-space:nowrap}
dl{flex:1;display:flex;flex-direction:column;justify-content:space-between}dt{font-weight:800;color:var(--a);font-size:27px}dd{margin:0 0 6px;font-size:27px;line-height:1.27}
.b,.mm{display:flex;justify-content:space-between;align-items:center;border-top:2px solid var(--g);padding:9px 0;font-weight:700}.b{margin-top:8px}.b b,.mm b{color:var(--a);font-weight:800}.mm{padding-bottom:0}.mm .dev{font-size:34px;font-weight:400}
footer{background:#ffbd4a;color:#3d0c05;display:grid;grid-template-columns:1.35fr 1fr;align-items:center;padding:0 52px;gap:34px}footer b{display:block;font-size:31px;font-weight:800;line-height:1.2}footer div{font-size:26px;white-space:nowrap}footer div+div{background:#3d0c05;color:#fff3da;border-radius:20px;padding:18px 24px;text-align:center}footer div+div b{color:#ffd978}
</style><header><h1>Rashifal 2027</h1><span><span class="dev" style="font-size:36px;color:#ffd978">ॐ</span> Mantra Shakti</span></header><main>${p.signs.map(col).join('')}</main><footer><div><b>Read your detailed horoscope</b>mantrashakti.divyrs.com<br>Link in bio</div><div><b>Mantra Shakti ebook</b>₹199, link in bio</div></footer>`;
(async()=>{const b=await chromium.launch();for(const p of POSTS){const t=await b.newPage({viewport:{width:1080,height:1350}});await t.setContent(page(p),{waitUntil:'networkidle'});await t.evaluate(()=>document.fonts.ready);
console.log(p.file,await t.evaluate(()=>[document.body.scrollHeight,...[...document.querySelectorAll('main,section,.h,dl,footer div')].map(e=>e.scrollWidth-e.clientWidth+'/'+(e.scrollHeight-e.clientHeight))].join(' ')));
await t.screenshot({path:path.join(__dirname,p.file+'.png')})}await b.close()})()

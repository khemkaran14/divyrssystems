// node instagram/make.js  -> one 1080x1350 Instagram image per rashi
const {chromium}=require('playwright'),path=require('path');
const S=[
{id:'01-mesha',g:'<path d="M50 92V44C50 20 42 10 29 10 17 10 10 19 10 30c0 10 7 17 16 17M50 44C50 20 58 10 71 10c12 0 19 9 19 20 0 10-7 17-16 17"/>',
 d:'मेष',n:'Mesha',e:'Aries',h:'Build quietly, then step forward',bm:['Best months','January, July'],md:'ॐ भौमाय नमः',mn:'Om Bhaumaya Namah',day:'Chant 108 times on Tuesday',
 q:[['Career','Your work is visible all year. Take the bigger role, but get the terms in writing.'],['Money','Expenses run high until June. Keep a reserve. Savings improve in the second half.'],['Love','Home needs patience first. Warmth and romance return from late June.'],['Health','Protect your sleep. Go slower from June to October and eat on time.']]},
{id:'02-vrishabha',light:1,g:'<circle cx="50" cy="65" r="26"/><path d="M12 9c5 20 18 30 38 30S83 29 88 9"/>',
 d:'वृषभ',n:'Vrishabha',e:'Taurus',h:'Gains first, then simplify',bm:['Best month','March'],md:'ॐ शुक्राय नमः',mn:'Om Shukraya Namah',day:'Chant 108 times on Friday',
 q:[['Career','January to May is the time to ask for a raise or a new client.'],['Money','Collect dues and save early. Review loans and spending from June to October.'],['Love','Comfort and family joy grow from 26 June. Be gentle with siblings early on.'],['Health','Rest matters more from June. Keep evenings quiet and leave work outside the bedroom.']]},
{id:'03-mithuna',g:'<path d="M14 12c22 11 50 11 72 0M14 90c22-11 50-11 72 0M35 20v62M65 20v62"/>',
 d:'मिथुन',n:'Mithuna',e:'Gemini',h:'Your work starts to pay',bm:['Best months','April, May, June, September'],md:'ॐ बुधाय नमः',mn:'Om Budhaya Namah',day:'Chant 108 times on Wednesday',
 q:[['Career','Heavy duty until June builds your name. Ask for better terms from June to October.'],['Money','The first half is best for saving. Avoid shortcuts, tips and loan guarantees.'],['Love','Family talks go well before June. Short trips and siblings bring joy later.'],['Health','Get small symptoms checked early. Slow breathing calms a busy mind.']]},
{id:'04-karka',light:1,g:'<circle cx="27" cy="38" r="15"/><circle cx="73" cy="62" r="15"/><path d="M13 32C26 10 64 8 90 26M87 68C74 90 36 92 10 74"/>',
 d:'कर्क',n:'Karka',e:'Cancer',h:'Guru stands beside you',bm:['Best months','August, October'],md:'ॐ सोमाय नमः',mn:'Om Somaya Namah',day:'Chant 108 times on Monday',
 q:[['Career','Mentors and learning help until June. Then work grows and careful effort is noticed.'],['Money','26 June to 26 November supports savings. Plan big purchases for then.'],['Love','Partnerships feel intense. Speak plainly and give new bonds time.'],['Health','Energy and hope are good early on. Watch your diet and keep a fixed bedtime.']]}];
const page=s=>`<meta charset=utf-8><link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@700&family=DM+Sans:wght@500;700;800&family=Tiro+Devanagari+Hindi&display=block" rel=stylesheet><style>
*{box-sizing:border-box;margin:0}body{--a:#ffd978;--t:#fff3da;--g:#ffbd4a;--in:#7a1f10;width:1080px;height:1350px;display:grid;grid-template-rows:auto auto 1fr auto 150px;font:500 32px/1.32 "DM Sans";color:var(--t);background:radial-gradient(circle at 24% 24%,#b5401f,#7c2010 45%,#4a1007);overflow:hidden}
body.l{--a:#8f2412;--t:#2a1914;--g:#8f2412;--in:#fff8ea;background:radial-gradient(circle at 24% 24%,#fffaf0,#ffeac2 50%,#f8cf86)}
.c{font-family:"Cormorant Garamond";font-weight:700}.dev{font-family:"Tiro Devanagari Hindi";font-weight:400}
header{display:flex;justify-content:space-between;align-items:center;padding:44px 64px 0;font-size:44px;line-height:1}header b{color:var(--a)}
.top{display:grid;grid-template-columns:340px 1fr;gap:48px;align-items:center;padding:22px 64px 20px}
.med{width:340px;height:340px;border-radius:50%;display:grid;place-items:center;position:relative;background:repeating-conic-gradient(from -3deg,var(--g) 0 6deg,transparent 6deg 15deg)}.med::before{content:"";position:absolute;inset:25px;border-radius:50%;background:var(--in);border:6px solid var(--g)}
svg{position:relative;width:170px;fill:none;stroke:var(--g);stroke-width:10;stroke-linecap:round}
h1{font-size:150px;line-height:1.2;color:var(--a)}h2{font-size:58px;line-height:1}.h{font-size:44px;line-height:1.05;color:var(--a);margin-top:16px}
main{display:grid;grid-template-columns:1fr 1fr;gap:0 52px;margin:0 64px;border-top:3px solid var(--g);align-content:space-evenly}h3{font-size:36px;font-weight:800;color:var(--a);margin-bottom:4px}
.r{margin:0 64px 34px;display:grid;grid-template-columns:1fr 1.75fr;border:3px solid var(--g);border-radius:26px}.r>div{padding:18px 28px}.r>div+div{border-left:3px solid var(--g);display:grid;grid-template-columns:auto 1fr;gap:0 26px;align-items:center}.r b{display:block;color:var(--a);font-size:29px}.r .dev{font-size:50px;line-height:1.3;white-space:nowrap}.r small{font-size:26px;line-height:1.3}.r strong{font-size:33px}
footer{background:#3d0c05;color:#fff3da;display:grid;grid-template-columns:1.25fr 1fr;align-items:center;padding:0 64px;gap:30px;font-size:29px}footer b{display:block;color:#ffd978;font-size:33px;line-height:1.25;white-space:nowrap}footer div+div{background:#ffbd4a;color:#3d0c05;border-radius:20px;padding:14px 20px;text-align:center}footer div+div b{color:#3d0c05}
</style><body class="${s.light?'l':''}"><header class=c><b>Rashifal 2027</b><span><span class=dev>ॐ</span> Mantra Shakti</span></header>
<div class=top><div class=med><svg viewBox="0 0 100 100">${s.g}</svg></div><div><h1 class=dev>${s.d}</h1><h2 class=c>${s.n} (${s.e})</h2><p class="h c">${s.h}</p></div></div>
<main>${s.q.map(([a,b])=>`<div><h3>${a}</h3><p>${b}</p></div>`).join('')}</main>
<div class=r><div><b>${s.bm[0]}</b><strong>${s.bm[1]}</strong></div><div><span class=dev>${s.md}</span><small><b>Remedy</b>${s.day}</small></div></div>
<footer><div><b>Read your detailed horoscope</b>mantrashakti.divyrs.com</div><div><b>Mantra Shakti ebook</b>₹199, link in bio</div></footer>`;
(async()=>{const b=await chromium.launch();await Promise.all(S.map(async s=>{const t=await b.newPage({viewport:{width:1080,height:1350}});await t.setContent(page(s),{waitUntil:'networkidle'});await t.evaluate(()=>document.fonts.ready);
console.log(s.id,await t.evaluate(()=>[document.body.scrollHeight,...[...document.querySelectorAll('main,.top>div,.r>div,footer div')].map(e=>e.scrollWidth-e.clientWidth+'/'+(e.scrollHeight-e.clientHeight))].join(' ')));
await t.screenshot({path:path.join(__dirname,s.id+'.png')})}));await b.close()})()

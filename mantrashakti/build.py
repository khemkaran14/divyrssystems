"""Builds horoscope-2027.html.  pip install astronomy-engine; python3 build.py
Positions: geocentric, sidereal (Lahiri), mean lunar node. Months are read at noon IST on the 15th."""
import astronomy as A, html, math, pathlib
from content import JUP, SAT, NODE, LORD, REM, HABIT
HERE = pathlib.Path(__file__).parent
BUY = "https://pages.razorpay.com/pl_RxRd5BGitVFnyb/view"
MON = "Jan Feb Mar Apr May Jun Jul Aug Sep Oct Nov Dec".split()
R = [  # id, name, devanagari, english, lord, mantra, mantra devanagari, headline, overview, career, money, love, health
("mesha","Mesha","मेष","Aries","Mangal","Om Bhaumaya Namah","ॐ भौमाय नमः","Build quietly, then step forward",
 "Sade Sati is in its first phase and turns more personal while Shani visits your own sign from June to October. Guru’s move into Simha on 26 June brings warmth to exactly those months, so effort and encouragement arrive together.",
 "Rahu in the tenth house keeps your work visible all year. Take the larger role if it is offered, but get the terms in writing. From 26 November Guru favours service, process and clearing old backlogs.",
 "Expenses run ahead of plans until June, often for home or travel. Keep a reserve before you commit to property. The second half is better for savings linked to children or education.",
 "Home needs your patience in the first half. From late June, romance and time with children lift the mood. While Shani is in your sign, say plainly when you are tired.",
 "Protect sleep first. June to October rewards a slower pace, regular meals and steady exercise over intense bursts."),
("vrishabha","Vrishabha","वृषभ","Taurus","Shukra","Om Shukraya Namah","ॐ शुक्राय नमः","Gains first, then a pause to simplify",
 "The year opens with Shani in the eleventh house, one of his best positions, so long efforts can pay. Sade Sati begins lightly from June to October, a preview that asks you to cut what you no longer need.",
 "Use January to May for asks: a raise, a client, a new network. Rahu in the ninth points to distant places, higher study and unusual teachers.",
 "The first five months are the time to collect dues and build savings. From June to October, review subscriptions, loans and spending on others.",
 "Guru in the fourth house from 26 June brings comfort to family life and suits a house move or a gathering. Siblings may need a gentler tone early in the year.",
 "Rest becomes important from June. Keep evenings quiet and avoid carrying work to bed."),
("mithuna","Mithuna","मिथुन","Gemini","Budh","Om Budhaya Namah","ॐ बुधाय नमः","Your work starts to pay you back",
 "Guru in the second house until late June supports income, speech and family. Shani then touches the eleventh house from June to October, a well regarded place for results that were earned slowly.",
 "Responsibility is heavy until June and people notice how you carry it. June to October is the time to turn that reputation into better terms.",
 "The first half is your strongest for saving. With Rahu in the eighth house, stay away from shortcuts, tips and guarantees given for others.",
 "Family conversations go well before June. Later, short trips and time with siblings help. Keep private matters private.",
 "Do not ignore small symptoms this year; get them checked early. Breath practice suits your busy mind."),
("karka","Karka","कर्क","Cancer","Chandra","Om Somaya Namah","ॐ सोमाय नमः","Guru stands beside you",
 "Guru is exalted in your own sign from 25 January to 26 June, the most talked-about placement of the year. Ketu shares the sign, so growth comes with a wish to let go of old identities.",
 "Mentors and learning help until June. When Shani moves to the tenth house in June, workload rises and careful work is remembered.",
 "Guru in the second house from 26 June to 26 November supports savings and family assets. Decide the big purchase then, not in a hurry earlier.",
 "Rahu in the seventh house makes partnerships intense. Listen for what is said plainly, and give new relationships time before promises.",
 "Good recovery and optimism early in the year, though weight and appetite may need watching. Keep a fixed bedtime."),
("simha","Simha","सिंह","Leo","Surya","Om Suryaya Namah","ॐ सूर्याय नमः","A slow start, a bright second half",
 "Shani’s Dhaiya asks for patience until June. Then the picture turns: Guru enters your sign on 26 June while Shani moves to the ninth house. Prepare in the first half, launch in the second.",
 "Rahu in the sixth house helps you handle rivals, exams and difficult tasks all year. Hold major changes until July if you can.",
 "Expect spending on travel, learning or family care before June. From 26 November Guru in the second house favours rebuilding savings.",
 "You may want more time alone early on. From July your warmth returns and others feel it, which helps marriage talks and reconciliations.",
 "Take routine check-ups seriously in the first five months. Morning sunlight and a steady walk are simple supports."),
("kanya","Kanya","कन्या","Virgo","Budh","Om Budhaya Namah","ॐ बुधाय नमः","Collect early, consolidate later",
 "Guru in the eleventh house until 26 June is excellent for income, friends and long-held wishes. The middle of the year is quieter, with Shani’s Dhaiya from June to October, before Guru reaches your sign on 26 November.",
 "Say yes to collaborations before June. From June to October, finish what is open and avoid resigning on impulse.",
 "January to June is the best window for gains. Set part of it aside, because the months after ask for more spending and care.",
 "Shani in the seventh house until June favours commitment over excitement. Married couples do well by sharing duties clearly.",
 "Rahu in the fifth can keep the mind racing. From June to October keep your routine simple and do not skip medical advice."),
("tula","Tula","तुला","Libra","Shukra","Om Shukraya Namah","ॐ शुक्राय नमः","Steady work becomes real reward",
 "Shani in the sixth house until June helps you outlast problems. Guru in the eleventh from 26 June to 26 November is the high point of your year for income, friendships and wishes.",
 "The first half carries duty and changing roles. Results and recognition are more likely from July, so keep records of what you deliver.",
 "Clear debts before June. Use the July to November gains for one clear goal instead of many small treats.",
 "Shani enters the seventh house in June and tests partnerships for honesty. Relationships with shared purpose grow stronger.",
 "Rahu in the fourth can disturb rest at home. Reduce noise, screens and late meals."),
("vrishchika","Vrishchika","वृश्चिक","Scorpio","Mangal","Om Bhaumaya Namah","ॐ भौमाय नमः","Fortune favours your courage",
 "Guru in the ninth house until 26 June is a classic sign of support from teachers, elders and faith. Rahu in the third adds nerve, and Shani in the sixth from June to October helps you overcome obstacles.",
 "A strong year for applications, exams, media and travel for work. From 26 June responsibility grows, and with it your standing.",
 "Spend on learning in the first half. From 26 November Guru in the eleventh house opens a better phase for gains.",
 "Romance is serious until June, and parents may worry about children’s progress. Patience works better than control.",
 "Energy is good from June. Channel it into a regular sport and avoid overtraining."),
("dhanu","Dhanu","धनु","Sagittarius","Guru","Om Gurave Namah","ॐ गुरवे नमः","Inner work opens the road",
 "The first half is reflective, with Shani’s Dhaiya at home and Guru in the eighth house. From 26 June Guru reaches the ninth, his natural home, and the year opens out.",
 "Research, repair and study suit January to June. From July to November look to promotions, higher education and long journeys.",
 "Avoid lending and rushed property papers before June. Rahu in the second house asks for care in both spending and speech.",
 "Give family elders time in the first half. From June, matters of the heart become serious and ask for honesty.",
 "Rest the back, knees and mind early in the year. A daily walk and earlier dinner go far."),
("makara","Makara","मकर","Capricorn","Shani","Om Shanaishcharaya Namah","ॐ शनैश्चराय नमः","Partnership is your doorway",
 "Exalted Guru in the seventh house from 25 January to 26 June blesses marriage, partnership and clients. Rahu in your sign gives ambition; the task is to stay grounded while Shani visits the fourth house from June to October.",
 "Shani in the third house until June rewards initiative. Sign partnerships before the middle of the year, then work on systems.",
 "Joint income looks better in the first half. From July to November, review insurance, tax and shared loans.",
 "The best window for marriage talks is before 26 June. Afterwards, home duties need patience and a shared plan.",
 "Restlessness is the main thing to manage. Fixed hours for sleep and prayer will steady you."),
("kumbha","Kumbha","कुम्भ","Aquarius","Shani","Om Shanaishcharaya Namah","ॐ शनैश्चराय नमः","The weight begins to lift",
 "You are in the last phase of Sade Sati. From June to October Shani steps into the third house and you can feel what life after it is like. Guru in the seventh from 26 June brings good company.",
 "Service and problem solving fill the first half. From late June, clients, partners and public work move ahead.",
 "Shani in the second house asks for a real budget until June. Rahu in the twelfth can hide small leaks, so check statements monthly.",
 "Guru looks after relationships from 26 June to 26 November, a good time for engagement, marriage or mending a bond. Speak softly before that.",
 "Digestion and daily habits need attention early on. Reduce late nights and time on screens."),
("meena","Meena","मीन","Pisces","Guru","Om Gurave Namah","ॐ गुरवे नमः","Hold steady, grace is near",
 "You are in the middle phase of Sade Sati, yet your own lord Guru is exalted in the fifth house from 25 January to 26 June. Creativity, children, study and prayer carry you through a demanding time.",
 "Rahu in the eleventh house widens your network and helps with gains. Take on fewer promises and complete them well.",
 "Income can grow through contacts and technology. From June to October Shani in the second house asks you to save before you spend.",
 "The first half is tender for romance and for couples hoping for a child. From 26 November Guru in the seventh supports commitment.",
 "Shani in your sign can feel tiring. Ask for help early, rest without guilt and keep movement gentle."),
]
GOOD = {"Sun":{3,6,10,11},"Mars":{3,6,11},"Mercury":{2,4,6,8,10,11},"Jupiter":{2,5,7,9,11},
        "Venus":{1,2,3,4,5,8,9,11,12},"Saturn":{3,6,11},"Rahu":{3,6,11}}
def lon(b, t):
    T = t.tt/36525
    ay = 23.853 + (5029.0966*T + 1.1*T*T)/3600
    L = 125.04452-1934.136261*T if b == "Rahu" else A.Ecliptic(A.GeoVector(getattr(A.Body, b), t, True)).elon
    return (L-ay) % 360
MID = [{b:int(lon(b, A.Time.Make(2027,m,15,6,30,0))//30) for b in GOOD} for m in range(1,13)]
def score(i, m): return sum(((MID[m][b]-i)%12+1) in g for b, g in GOOD.items())
JH = {1:"Growth, confidence and a fresh view of yourself",2:"Savings, family and kind speech",3:"Effort, short trips and siblings; push gently",4:"Home, mother and property; seek calm",5:"Children, study, romance and creativity",6:"Service, routine and clearing dues",7:"Marriage, partners and clients",8:"Research and inner change; avoid haste",9:"Fortune, teachers and pilgrimage",10:"Duty and changing roles at work",11:"Income, friends and wishes",12:"Giving, travel and retreat"}
SH = {1:"Patience with yourself; lighten the load",2:"Budget well and speak with care",3:"Courage and initiative are rewarded",4:"Duties at home; look after your rest",5:"Serious study; patience with children",6:"Strength over obstacles and debts",7:"Commitment and clear agreements",8:"Go slowly; attend to health and papers",9:"Discipline in faith and learning",10:"Heavy workload, lasting reputation",11:"Slow efforts bring steady gains",12:"Simplify, spend less, sleep more"}
RH = {1:"Ambition rises; stay grounded",2:"Care with money and words",3:"Bold effort and communication",4:"Change around home",5:"An active mind; avoid speculation",6:"An edge over rivals and tests",7:"Intense partnerships",8:"Avoid shortcuts and hidden terms",9:"Distant places, new teachers",10:"Visibility at work",11:"Wider network and gains",12:"Foreign links; watch small leaks"}
def nth(n): return f"{n}{'th' if 10<=n<=20 else {1:'st',2:'nd',3:'rd'}.get(n%10,'th')}"
SADE = {0:"Sade Sati, first phase; middle phase 3 Jun to 20 Oct",1:"Sade Sati previews 3 Jun to 20 Oct",4:"Dhaiya until 3 Jun, and again from 20 Oct",5:"Dhaiya 3 Jun to 20 Oct",8:"Dhaiya until 3 Jun, and again from 20 Oct",9:"Dhaiya 3 Jun to 20 Oct",10:"Sade Sati, last phase; relief 3 Jun to 20 Oct",11:"Sade Sati, middle phase; last phase 3 Jun to 20 Oct"}
SHANI='<section class="shani"><h3>Extra support for Sade Sati or Dhaiya</h3><p>Read the Hanuman Chalisa on Saturdays, light a sesame oil lamp in the evening, and help an elderly person, a labourer or someone with a disability. Shani is pleased by honesty, patience and service, so expensive rituals are not needed.</p></section>'
def names(ms): 
    ms=[MON[m] for m in ms]; return ms[0] if len(ms)==1 else ", ".join(ms[:-1])+" and "+ms[-1]
def area(i, r, k):
    id_,name=r[0],r[1]; h=lambda s:(s-i)%12+1
    key,title,off,why=[("career","Career and study",9,"tenth house of work"),("money","Money and savings",1,"second house of wealth"),("love","Love, marriage and family",6,"seventh house of partnership"),("health","Health and rest",0,"first house of the body")][k]
    P=[("Guru, 25 January to 26 June",JUP[h(3)-1][k]),("Guru, 26 June to 26 November",JUP[h(4)-1][k]),("Guru, from 26 November",JUP[h(5)-1][k]),
       ("Shani, until 3 June and from 20 October",SAT[h(11)-1][k]),("Shani, 3 June to 20 October",SAT[h(0)-1][k]),("Rahu and Ketu, all year",NODE[h(9)-1][k])]
    g=LORD[(i+off)%12]; m,dv,day,wor,daan=REM[g]
    body="".join(f"<h4>{a}</h4><p>{b}</p>" for a,b in P)
    return f'''<section class="area" id="{id_}-{key}"><div class="txt"><h3>{title}</h3><p class="lead">{r[9+k]}</p>{body}</div>
<aside class="rem"><h4>Remedies for {title.split(",")[0].split(" and")[0].lower()}</h4><p>{g} rules your {why}, so these are {g} remedies.</p><p class="dev rm" lang="hi">{dv}</p><ul><li><b>Mantra:</b> repeat “{m}” 108 times on {day}, or 11 times daily.</li><li><b>Worship:</b> {wor}</li><li><b>Daan:</b> on {day}, give {daan} to someone in need, within your means.</li><li><b>Daily habit:</b> {HABIT[g][k]}</li></ul></aside></section>'''
def reading(i, r):
    e=[html.escape(x) for x in r]; id_,n,d,en,lord,mn,md,head,over,car,mon,lov,hea=e
    h=lambda s:(s-i)%12+1
    sc=[score(i,m) for m in range(12)]; hi,lo=max(sc),min(sc)
    bars="".join(f'<li{" class=hi" if s==hi else ""}><b>{s}</b><i style="height:{s/7*100:.0f}%"></i><span>{MON[m]}</span></li>' for m,s in enumerate(sc))
    row=lambda g,w,s,t:f"<tr><td>{g}</td><td>{w}</td><td>{nth(h(s))} house</td><td>{t[h(s)]}</td></tr>"
    tr=(row("Guru","25 Jan – 26 Jun",3,JH)+row("Guru","26 Jun – 26 Nov",4,JH)+row("Guru","from 26 Nov",5,JH)
       +row("Shani","until 3 Jun, from 20 Oct",11,SH)+row("Shani","3 Jun – 20 Oct",0,SH)+row("Rahu","all year",9,RH))
    return f'''<article class="read" id="{id_}" aria-labelledby="h-{id_}">
<header><span class="dev" lang="hi">{d}</span><div><p>{n} rashi ({en}), ruled by {lord}</p><h2 id="h-{id_}">{head}</h2></div></header>
<div class="two"><div><p class="lead">{over}</p>{f'<p class="note"><strong>Shani this year:</strong> {SADE[i]}</p>' if i in SADE else ''}</div>
<figure><figcaption><strong>Your most supported months: {names([m for m in range(12) if sc[m]==hi])}</strong><br>Grahas in a favourable house from your Moon, out of 7. Quietest: {names([m for m in range(12) if sc[m]==lo])}.</figcaption><ol class="bars">{bars}</ol></figure></div>
<nav class="jump" aria-label="{n} sections"><a href="#{id_}-career">Career</a><a href="#{id_}-money">Money</a><a href="#{id_}-love">Love and family</a><a href="#{id_}-health">Health</a></nav>
{"".join(area(i,r,k) for k in range(4))}{SHANI if i in SADE else ""}
<h3 class="th">What moves, and when</h3><table class="stack"><thead><tr><th>Graha</th><th>Dates</th><th>Place</th><th>Traditional theme</th></tr></thead><tbody>{tr}</tbody></table>
<aside class="mantra"><div><p>Your mantra for 2027</p><strong class="dev" lang="hi">{md}</strong><span>{mn}</span></div><div><p>A simple way to begin: 11 or 108 calm repetitions each morning. The Mantra Shakti guide shows how to prepare, count and keep going for 7, 21 or 40 days.</p><a class="btn gold" href="{BUY}" target="_blank" rel="noopener noreferrer">Get the guide for ₹199</a></div></aside>
</article>'''
def wheel():
    P=lambda r,a:(300+r*math.cos(math.radians(a)),300+r*math.sin(math.radians(a)))
    out=[]
    for i,r in enumerate(R):
        a=-105+30*i;(x1,y1),(x2,y2),(x3,y3),(x4,y4)=P(285,a),P(285,a+30),P(165,a+30),P(165,a);tx,ty=P(226,a+15)
        out.append(f'<a href="#{r[0]}" aria-label="{r[1]}, {r[3]}"><path d="M{x1:.1f} {y1:.1f}A285 285 0 0 1 {x2:.1f} {y2:.1f}L{x3:.1f} {y3:.1f}A165 165 0 0 0 {x4:.1f} {y4:.1f}Z"/><text x="{tx:.1f}" y="{ty:.1f}" class="dev" lang="hi">{r[2]}</text><text x="{tx:.1f}" y="{ty+23:.1f}" class="en">{r[3]}</text></a>')
    for s,n,off in [(3,"Guru",-6),(3,"Ketu",10),(11,"Shani",0),(9,"Rahu",0)]:
        x,y=P(132,-90+30*s+off*1.9); out.append(f'<g class="gr"><circle cx="{x:.1f}" cy="{y:.1f}" r="22"/><text x="{x:.1f}" y="{y+5:.1f}">{n}</text></g>')
    return "".join(out)
LET=[("चू चे चो ला ली लू ले लो अ","Chu, Che, Cho, La, Li, Lu, Le, Lo, A"),("ई उ ए ओ वा वी वू वे वो","I, U, E, O, Va, Vi, Vu, Ve, Vo"),("का की कू घ ङ छ के को हा","Ka, Ki, Ku, Gha, Chha, Ke, Ko, Ha"),("ही हू हे हो डा डी डू डे डो","Hi, Hu, He, Ho, Da, Di, Du, De, Do (hard D)"),("मा मी मू मे मो टा टी टू टे","Ma, Mi, Mu, Me, Mo, Ta, Ti, Tu, Te (hard T)"),("टो पा पी पू ष ण ठ पे पो","To (hard T), Pa, Pi, Pu, Sha, Tha, Pe, Po"),("रा री रू रे रो ता ती तू ते","Ra, Ri, Ru, Re, Ro, Ta, Ti, Tu, Te (soft T)"),("तो ना नी नू ने नो या यी यू","To (soft T), Na, Ni, Nu, Ne, No, Ya, Yi, Yu"),("ये यो भा भी भू धा फा ढा भे","Ye, Yo, Bha, Bhi, Bhu, Dha, Pha, Bhe"),("भो जा जी खी खू खे खो गा गी","Bho, Ja, Ji, Khi, Khu, Khe, Kho, Ga, Gi"),("गू गे गो सा सी सू से सो दा","Gu, Ge, Go, Sa, Si, Su, Se, So, Da (soft D)"),("दी दू थ झ ञ दे दो चा ची","Di, Du, De, Do (soft D), Tha, Jha, Cha, Chi")]
page=(HERE/"template.html").read_text()
for k,v in {"@@WHEEL":wheel(),"@@READINGS":"\n".join(reading(i,r) for i,r in enumerate(R)),"@@BUY":BUY,
  "@@LETTERS":"".join(f'<a href="#{r[0]}"><b>{r[1]}</b><span class="dev" lang="hi">{l[0]}</span><small>{l[1]}</small></a>' for r,l in zip(R,LET)),
  "@@CHIPS":"".join(f'<a href="#{r[0]}">{r[1]}<small>{r[3]}</small></a>' for r in R)}.items(): page=page.replace(k,v)
(HERE/"horoscope-2027.html").write_text(page)

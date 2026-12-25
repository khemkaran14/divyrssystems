<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="theme-color" content="#5a150b" />
  <title>Mantra Shakti | Ancient Mantra Wisdom for Modern Life</title>
  <meta name="description" content="Discover Mantra Shakti — a practical spiritual guide to mantra, discipline, inner calm, clarity and devotional daily practice. Get instant access for ₹199." />
  <meta name="keywords" content="Mantra Shakti, Sanatan mantra, mantra chanting, spiritual growth, meditation, daily mantra practice, devotional guide" />
  <meta property="og:title" content="Mantra Shakti | Ancient Mantra Wisdom for Modern Life" />
  <meta property="og:description" content="A practical, devotional and beginner-friendly guide to building a consistent mantra practice." />
  <meta property="og:type" content="website" />

  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />

  <style>
    :root {
      --wine: #5a150b;
      --wine-2: #7c2010;
      --saffron: #f29b1f;
      --saffron-2: #ffbd4a;
      --gold: #d59a2f;
      --cream: #fff8ea;
      --cream-2: #fff1d6;
      --rose: #f7e4df;
      --ink: #2a1914;
      --muted: #6f5a50;
      --green: #19753f;
      --green-dark: #125d32;
      --white: #ffffff;
      --line: rgba(90, 21, 11, 0.13);
      --shadow: 0 20px 60px rgba(70, 27, 9, 0.14);
      --shadow-soft: 0 12px 35px rgba(90, 21, 11, 0.08);
      --radius-lg: 30px;
      --radius-md: 20px;
      --radius-sm: 14px;
      --max: 1180px;
    }

    * { box-sizing: border-box; }
    html { scroll-behavior: smooth; }

    body {
      margin: 0;
      color: var(--ink);
      background:
        radial-gradient(circle at 10% 10%, rgba(242, 155, 31, 0.11), transparent 28%),
        radial-gradient(circle at 92% 22%, rgba(168, 46, 20, 0.08), transparent 24%),
        linear-gradient(180deg, #fffaf0 0%, #ffffff 42%, #fff8eb 100%);
      font-family: "DM Sans", sans-serif;
      line-height: 1.7;
      overflow-x: hidden;
    }

    a { color: inherit; }
    img { max-width: 100%; }
    button, input, textarea, select { font: inherit; }

    .container {
      width: min(var(--max), calc(100% - 36px));
      margin: 0 auto;
    }

    .eyebrow {
      display: inline-flex;
      align-items: center;
      gap: 9px;
      color: var(--wine-2);
      font-size: 0.82rem;
      font-weight: 800;
      letter-spacing: 0.12em;
      text-transform: uppercase;
    }

    .eyebrow::before,
    .eyebrow::after {
      content: "";
      width: 34px;
      height: 1px;
      background: linear-gradient(90deg, transparent, var(--gold));
    }

    .eyebrow::after {
      background: linear-gradient(90deg, var(--gold), transparent);
    }

    .section-title {
      margin: 10px 0 16px;
      color: var(--wine);
      font-family: "Cormorant Garamond", serif;
      font-size: clamp(2.35rem, 5vw, 4.4rem);
      line-height: 0.98;
      letter-spacing: -0.03em;
    }

    .section-lead {
      max-width: 760px;
      margin: 0 auto;
      color: var(--muted);
      font-size: 1.04rem;
    }

    .section-head {
      max-width: 900px;
      margin: 0 auto 48px;
      text-align: center;
    }

    .btn {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
      min-height: 56px;
      padding: 15px 26px;
      border: 0;
      border-radius: 999px;
      text-decoration: none;
      font-weight: 800;
      transition: transform 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
      cursor: pointer;
    }

    .btn:hover { transform: translateY(-2px); }

    .btn-primary {
      color: #fff;
      background: linear-gradient(135deg, var(--green), var(--green-dark));
      box-shadow: 0 14px 28px rgba(25, 117, 63, 0.24);
    }

    .btn-primary:hover {
      box-shadow: 0 18px 38px rgba(25, 117, 63, 0.32);
    }

    .btn-gold {
      color: var(--wine);
      background: linear-gradient(135deg, #ffd978, var(--saffron-2));
      box-shadow: 0 14px 34px rgba(213, 154, 47, 0.25);
    }

    .btn-outline {
      color: var(--wine);
      background: rgba(255, 255, 255, 0.75);
      border: 1px solid rgba(90, 21, 11, 0.18);
      backdrop-filter: blur(10px);
    }

    .topbar {
      position: relative;
      z-index: 20;
      padding: 10px 18px;
      color: #fff7e5;
      background: var(--wine);
      text-align: center;
      font-size: 0.9rem;
      font-weight: 700;
    }

    .topbar strong { color: #ffd879; }

    .nav {
      position: sticky;
      top: 0;
      z-index: 30;
      border-bottom: 1px solid rgba(90, 21, 11, 0.1);
      background: rgba(255, 250, 240, 0.88);
      backdrop-filter: blur(16px);
    }

    .nav-inner {
      display: flex;
      align-items: center;
      justify-content: space-between;
      min-height: 72px;
      gap: 24px;
    }

    .brand {
      display: flex;
      align-items: center;
      gap: 12px;
      text-decoration: none;
    }

    .brand-mark {
      display: grid;
      width: 44px;
      height: 44px;
      place-items: center;
      border: 1px solid rgba(90, 21, 11, 0.15);
      border-radius: 50%;
      color: var(--wine);
      background: radial-gradient(circle, #fff7df 0 48%, #f0b855 50% 53%, transparent 54%);
      box-shadow: var(--shadow-soft);
      font-size: 1.5rem;
    }

    .brand-copy strong {
      display: block;
      color: var(--wine);
      font-family: "Cormorant Garamond", serif;
      font-size: 1.45rem;
      line-height: 1;
    }

    .brand-copy span {
      color: var(--muted);
      font-size: 0.73rem;
      letter-spacing: 0.08em;
      text-transform: uppercase;
    }

    .nav-links {
      display: flex;
      align-items: center;
      gap: 22px;
    }

    .nav-links a:not(.btn) {
      color: #5d4035;
      text-decoration: none;
      font-size: 0.92rem;
      font-weight: 700;
    }

    .nav .btn { min-height: 44px; padding: 10px 20px; }

    .hero {
      position: relative;
      min-height: 760px;
      padding: 88px 0 72px;
      overflow: hidden;
      background:
        linear-gradient(90deg, rgba(255, 249, 235, 0.97) 0%, rgba(255, 249, 235, 0.9) 46%, rgba(255, 249, 235, 0.68) 100%),
        radial-gradient(circle at 79% 50%, rgba(242, 155, 31, 0.18), transparent 34%),
        linear-gradient(145deg, #fff6dd, #f8dfcf);
    }

    .hero::before {
      content: "ॐ";
      position: absolute;
      right: -30px;
      top: 42px;
      color: rgba(90, 21, 11, 0.055);
      font-family: serif;
      font-size: clamp(18rem, 40vw, 38rem);
      line-height: 1;
      transform: rotate(-5deg);
    }

    .hero::after {
      content: "";
      position: absolute;
      inset: auto 0 0;
      height: 94px;
      background: linear-gradient(180deg, transparent, #fff);
      pointer-events: none;
    }

    .hero-grid {
      position: relative;
      z-index: 3;
      display: grid;
      grid-template-columns: 1.06fr 0.94fr;
      align-items: center;
      gap: 64px;
    }

    .hero-badge {
      display: inline-flex;
      align-items: center;
      gap: 9px;
      padding: 8px 13px;
      border: 1px solid rgba(90, 21, 11, 0.13);
      border-radius: 999px;
      color: var(--wine-2);
      background: rgba(255, 255, 255, 0.6);
      box-shadow: var(--shadow-soft);
      font-size: 0.82rem;
      font-weight: 800;
      backdrop-filter: blur(10px);
    }

    .hero-badge .dot {
      width: 9px;
      height: 9px;
      border-radius: 50%;
      background: var(--saffron);
      box-shadow: 0 0 0 5px rgba(242, 155, 31, 0.16);
    }

    .hero h1 {
      max-width: 720px;
      margin: 18px 0 16px;
      color: var(--wine);
      font-family: "Cormorant Garamond", serif;
      font-size: clamp(4.15rem, 8vw, 7.4rem);
      line-height: 0.82;
      letter-spacing: -0.055em;
    }

    .hero h1 span {
      display: block;
      margin-top: 22px;
      color: var(--wine-2);
      font-family: "DM Sans", sans-serif;
      font-size: clamp(1rem, 2.3vw, 1.45rem);
      line-height: 1.35;
      letter-spacing: 0.04em;
      text-transform: uppercase;
    }

    .hero-copy {
      max-width: 670px;
      margin: 0 0 24px;
      color: #5d4a42;
      font-size: 1.08rem;
    }

    .hero-quote {
      max-width: 650px;
      margin: 24px 0;
      padding: 18px 20px;
      border-left: 4px solid var(--saffron);
      border-radius: 0 var(--radius-sm) var(--radius-sm) 0;
      color: var(--wine);
      background: rgba(255, 255, 255, 0.58);
      font-family: "Cormorant Garamond", serif;
      font-size: 1.36rem;
      font-weight: 600;
      box-shadow: var(--shadow-soft);
    }

    .hero-actions {
      display: flex;
      flex-wrap: wrap;
      gap: 13px;
      margin-top: 26px;
    }

    .price-line {
      display: flex;
      align-items: center;
      flex-wrap: wrap;
      gap: 10px;
      margin: 18px 0 0;
      color: var(--muted);
      font-size: 0.95rem;
    }

    .price-line del { color: #9f8c83; }

    .price-line strong {
      color: #c4311b;
      font-size: 1.34rem;
    }

    .trust-line {
      display: flex;
      flex-wrap: wrap;
      gap: 14px 22px;
      margin-top: 24px;
      color: #5c4c43;
      font-size: 0.88rem;
      font-weight: 700;
    }

    .trust-line span {
      display: inline-flex;
      align-items: center;
      gap: 7px;
    }

    .trust-line i {
      display: grid;
      width: 22px;
      height: 22px;
      place-items: center;
      border-radius: 50%;
      color: #fff;
      background: var(--green);
      font-style: normal;
      font-size: 0.72rem;
    }

    .hero-art {
      position: relative;
      min-height: 610px;
      display: grid;
      place-items: center;
    }

    .mandala {
      position: absolute;
      width: min(540px, 93%);
      aspect-ratio: 1;
      border-radius: 50%;
      background:
        repeating-conic-gradient(from 0deg, rgba(90, 21, 11, 0.16) 0 2deg, transparent 2deg 15deg),
        radial-gradient(circle, transparent 0 34%, rgba(213, 154, 47, 0.18) 35% 36%, transparent 37% 49%, rgba(90, 21, 11, 0.1) 50% 51%, transparent 52% 63%, rgba(213, 154, 47, 0.15) 64% 65%, transparent 66%);
      opacity: 0.83;
      animation: rotate 42s linear infinite;
    }

    .mandala::before,
    .mandala::after {
      content: "";
      position: absolute;
      inset: 11%;
      border: 1px solid rgba(90, 21, 11, 0.17);
      border-radius: 50%;
    }

    .mandala::after { inset: 22%; }

    @keyframes rotate { to { transform: rotate(360deg); } }

    .book-wrap {
      position: relative;
      z-index: 3;
      width: min(390px, 80%);
      perspective: 1100px;
    }

    .book {
      position: relative;
      min-height: 510px;
      padding: 54px 36px 40px;
      border: 10px solid #782112;
      border-radius: 7px 18px 18px 7px;
      color: #fff7dc;
      background:
        linear-gradient(90deg, rgba(255,255,255,0.08), transparent 7%),
        radial-gradient(circle at 50% 25%, rgba(255,196,87,0.2), transparent 34%),
        linear-gradient(160deg, #8f2815, #481108 78%);
      box-shadow:
        22px 24px 0 #dca84c,
        34px 38px 42px rgba(67, 21, 8, 0.28);
      text-align: center;
      transform: rotateY(-9deg) rotateZ(-1deg);
    }

    .book::before {
      content: "";
      position: absolute;
      inset: 18px;
      border: 1px solid rgba(255, 217, 120, 0.72);
      border-radius: 4px 11px 11px 4px;
      pointer-events: none;
    }

    .book::after {
      content: "";
      position: absolute;
      left: -11px;
      top: 0;
      width: 20px;
      height: 100%;
      background: linear-gradient(90deg, #3a0c06, #6d1c0e);
      border-radius: 8px 0 0 8px;
    }

    .book-om {
      display: grid;
      width: 112px;
      height: 112px;
      margin: 0 auto 32px;
      place-items: center;
      border: 1px solid rgba(255, 220, 126, 0.7);
      border-radius: 50%;
      color: #ffd977;
      background: rgba(255, 216, 119, 0.06);
      box-shadow: inset 0 0 0 10px rgba(255, 217, 119, 0.04);
      font-family: serif;
      font-size: 4.5rem;
    }

    .book small {
      display: block;
      margin-bottom: 12px;
      color: #f3be5c;
      font-size: 0.76rem;
      font-weight: 800;
      letter-spacing: 0.16em;
      text-transform: uppercase;
    }

    .book h2 {
      margin: 0;
      color: #fff4ca;
      font-family: "Cormorant Garamond", serif;
      font-size: 4rem;
      line-height: 0.9;
    }

    .book p {
      max-width: 250px;
      margin: 22px auto 0;
      color: #f7dcae;
      font-size: 0.95rem;
      line-height: 1.5;
    }

    .floating-card {
      position: absolute;
      z-index: 4;
      display: flex;
      align-items: center;
      gap: 11px;
      min-width: 170px;
      padding: 14px 16px;
      border: 1px solid rgba(90, 21, 11, 0.1);
      border-radius: 16px;
      color: var(--wine);
      background: rgba(255, 255, 255, 0.88);
      box-shadow: var(--shadow);
      backdrop-filter: blur(12px);
      font-weight: 800;
    }

    .floating-card .icon {
      display: grid;
      width: 38px;
      height: 38px;
      place-items: center;
      border-radius: 12px;
      background: var(--cream-2);
      font-size: 1.2rem;
    }

    .float-one { top: 54px; left: -12px; }
    .float-two { right: -20px; bottom: 86px; }

    .benefit-strip {
      position: relative;
      z-index: 5;
      margin-top: -12px;
    }

    .benefit-strip-inner {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      overflow: hidden;
      border: 1px solid rgba(90, 21, 11, 0.11);
      border-radius: 22px;
      background: #fff;
      box-shadow: var(--shadow);
    }

    .benefit-item {
      display: flex;
      align-items: center;
      gap: 14px;
      padding: 24px;
      border-right: 1px solid var(--line);
    }

    .benefit-item:last-child { border-right: 0; }

    .benefit-icon {
      display: grid;
      flex: 0 0 48px;
      width: 48px;
      height: 48px;
      place-items: center;
      border-radius: 15px;
      color: var(--wine);
      background: linear-gradient(145deg, #fff4d9, #ffe0a4);
      font-size: 1.35rem;
    }

    .benefit-item strong {
      display: block;
      color: var(--wine);
      font-size: 0.96rem;
    }

    .benefit-item span {
      color: var(--muted);
      font-size: 0.8rem;
    }

    section { padding: 100px 0; }

    .story-grid {
      display: grid;
      grid-template-columns: 0.9fr 1.1fr;
      align-items: center;
      gap: 70px;
    }

    .story-visual {
      position: relative;
      min-height: 520px;
      border-radius: var(--radius-lg);
      overflow: hidden;
      background:
        radial-gradient(circle at 50% 36%, rgba(255, 216, 119, 0.44), transparent 25%),
        linear-gradient(180deg, #7c1f0f 0%, #3c0d07 100%);
      box-shadow: var(--shadow);
    }

    .story-visual::before {
      content: "ॐ";
      position: absolute;
      inset: 0;
      display: grid;
      place-items: center;
      color: #ffd46c;
      font-family: serif;
      font-size: 15rem;
      text-shadow: 0 0 55px rgba(255, 208, 98, 0.45);
    }

    .story-visual::after {
      content: "Ancient wisdom • Simple daily practice";
      position: absolute;
      left: 28px;
      right: 28px;
      bottom: 28px;
      padding: 18px;
      border: 1px solid rgba(255, 238, 191, 0.22);
      border-radius: 16px;
      color: #fff1c9;
      background: rgba(255, 255, 255, 0.08);
      text-align: center;
      font-weight: 700;
      backdrop-filter: blur(10px);
    }

    .story-copy h2 {
      margin: 14px 0 18px;
      color: var(--wine);
      font-family: "Cormorant Garamond", serif;
      font-size: clamp(2.7rem, 5vw, 4.5rem);
      line-height: 0.98;
    }

    .story-copy p { color: var(--muted); }

    .check-list {
      display: grid;
      gap: 12px;
      margin: 28px 0;
      padding: 0;
      list-style: none;
    }

    .check-list li {
      display: flex;
      gap: 12px;
      align-items: flex-start;
      color: #4f3d35;
    }

    .check-list li::before {
      content: "✓";
      display: grid;
      flex: 0 0 24px;
      width: 24px;
      height: 24px;
      place-items: center;
      border-radius: 50%;
      color: #fff;
      background: var(--green);
      font-size: 0.75rem;
      font-weight: 900;
      margin-top: 2px;
    }

    .problem-section {
      background:
        radial-gradient(circle at 10% 20%, rgba(242, 155, 31, 0.1), transparent 26%),
        linear-gradient(180deg, #fff8ea, #fff);
    }

    .problem-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 20px;
    }

    .problem-card,
    .learn-card,
    .routine-card,
    .audience-card,
    .faq-item,
    .value-card {
      border: 1px solid var(--line);
      background: rgba(255, 255, 255, 0.92);
      box-shadow: var(--shadow-soft);
    }

    .problem-card {
      padding: 28px;
      border-radius: var(--radius-md);
    }

    .problem-card .num {
      display: grid;
      width: 42px;
      height: 42px;
      margin-bottom: 20px;
      place-items: center;
      border-radius: 14px;
      color: var(--wine);
      background: var(--cream-2);
      font-family: "Cormorant Garamond", serif;
      font-size: 1.55rem;
      font-weight: 700;
    }

    .problem-card h3,
    .learn-card h3,
    .routine-card h3,
    .audience-card h3,
    .value-card h3 {
      margin: 0 0 10px;
      color: var(--wine);
      font-size: 1.08rem;
    }

    .problem-card p,
    .learn-card p,
    .routine-card p,
    .audience-card p,
    .value-card p {
      margin: 0;
      color: var(--muted);
      font-size: 0.93rem;
    }

    .cta-band {
      position: relative;
      overflow: hidden;
      padding: 54px 0;
      color: #fff5de;
      background: linear-gradient(135deg, #541309, #831f0f 55%, #5d1308);
    }

    .cta-band::before {
      content: "ॐ";
      position: absolute;
      right: 5%;
      top: -80px;
      color: rgba(255, 216, 119, 0.09);
      font-family: serif;
      font-size: 18rem;
    }

    .cta-band-inner {
      position: relative;
      z-index: 2;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 30px;
    }

    .cta-band h2 {
      max-width: 700px;
      margin: 0;
      font-family: "Cormorant Garamond", serif;
      font-size: clamp(2.1rem, 4vw, 3.6rem);
      line-height: 1;
    }

    .cta-band p {
      max-width: 690px;
      margin: 12px 0 0;
      color: #f3d9c1;
    }

    .learn-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 20px;
    }

    .learn-card {
      position: relative;
      min-height: 240px;
      padding: 30px;
      border-radius: var(--radius-md);
      overflow: hidden;
    }

    .learn-card::after {
      content: attr(data-number);
      position: absolute;
      right: 14px;
      bottom: -38px;
      color: rgba(90, 21, 11, 0.045);
      font-family: "Cormorant Garamond", serif;
      font-size: 8rem;
      font-weight: 700;
      line-height: 1;
    }

    .learn-card .icon,
    .routine-card .icon,
    .audience-card .icon {
      display: grid;
      width: 52px;
      height: 52px;
      margin-bottom: 20px;
      place-items: center;
      border-radius: 16px;
      color: var(--wine);
      background: linear-gradient(145deg, #fff3d4, #ffd994);
      font-size: 1.5rem;
    }

    .routine-section {
      background: linear-gradient(180deg, #fff, #fff8ec);
    }

    .routine-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 22px;
    }

    .routine-card {
      padding: 30px;
      border-radius: var(--radius-md);
    }

    .routine-card.highlight {
      color: #fff;
      border-color: transparent;
      background: linear-gradient(145deg, #7a1d0e, #4d1007);
      transform: translateY(-12px);
      box-shadow: 0 22px 52px rgba(88, 23, 10, 0.24);
    }

    .routine-card.highlight h3 { color: #fff5dc; }
    .routine-card.highlight p { color: #f5d9c3; }
    .routine-card.highlight .icon { background: rgba(255, 218, 125, 0.16); color: #ffd776; }

    .contents-wrap {
      display: grid;
      grid-template-columns: 1.03fr 0.97fr;
      gap: 60px;
      align-items: start;
    }

    .contents-list {
      display: grid;
      gap: 14px;
    }

    .content-row {
      display: grid;
      grid-template-columns: 44px 1fr;
      gap: 14px;
      align-items: center;
      padding: 16px 18px;
      border: 1px solid var(--line);
      border-radius: 14px;
      background: #fff;
      box-shadow: 0 7px 22px rgba(90, 21, 11, 0.05);
    }

    .content-row span {
      display: grid;
      width: 38px;
      height: 38px;
      place-items: center;
      border-radius: 12px;
      color: var(--wine);
      background: var(--cream-2);
      font-family: "Cormorant Garamond", serif;
      font-size: 1.1rem;
      font-weight: 700;
    }

    .content-row strong { color: #4c3026; }

    .offer-card {
      position: sticky;
      top: 104px;
      padding: 34px;
      border: 1px solid rgba(90, 21, 11, 0.13);
      border-radius: var(--radius-lg);
      background:
        radial-gradient(circle at 90% 0%, rgba(242, 155, 31, 0.17), transparent 32%),
        #fff;
      box-shadow: var(--shadow);
    }

    .offer-card h3 {
      margin: 6px 0 4px;
      color: var(--wine);
      font-family: "Cormorant Garamond", serif;
      font-size: 2.65rem;
      line-height: 1;
    }

    .offer-price {
      display: flex;
      align-items: end;
      gap: 12px;
      margin: 22px 0 8px;
    }

    .offer-price strong {
      color: var(--wine);
      font-family: "Cormorant Garamond", serif;
      font-size: 4.4rem;
      line-height: 0.8;
    }

    .offer-price div {
      padding-bottom: 6px;
      color: var(--muted);
      font-size: 0.9rem;
    }

    .offer-price del { display: block; }

    .offer-card .btn { width: 100%; margin-top: 18px; }

    .offer-list {
      display: grid;
      gap: 11px;
      margin: 24px 0 0;
      padding: 0;
      list-style: none;
    }

    .offer-list li {
      display: flex;
      align-items: flex-start;
      gap: 10px;
      color: #59483f;
      font-size: 0.92rem;
    }

    .offer-list li::before {
      content: "✓";
      color: var(--green);
      font-weight: 900;
    }

    .safe-note {
      margin-top: 18px;
      padding: 13px 14px;
      border-radius: 12px;
      color: #5e4d43;
      background: #fff8e8;
      text-align: center;
      font-size: 0.82rem;
      font-weight: 700;
    }

    .audience-section { background: #fff8eb; }

    .audience-grid {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 18px;
    }

    .audience-card {
      padding: 26px;
      border-radius: var(--radius-md);
    }

    .principles {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 18px;
      margin-top: 44px;
    }

    .principle {
      padding: 22px;
      border-top: 3px solid var(--saffron);
      border-radius: 0 0 14px 14px;
      background: #fff;
      box-shadow: var(--shadow-soft);
      text-align: center;
    }

    .principle strong {
      display: block;
      color: var(--wine);
      margin-bottom: 5px;
    }

    .principle span {
      color: var(--muted);
      font-size: 0.87rem;
    }

    .video-shell {
      position: relative;
      overflow: hidden;
      aspect-ratio: 16 / 9;
      border: 1px solid rgba(90, 21, 11, 0.13);
      border-radius: 26px;
      background: linear-gradient(145deg, #6a190d, #310805);
      box-shadow: var(--shadow);
    }

    .video-shell iframe { width: 100%; height: 100%; border: 0; }

    .video-placeholder {
      position: absolute;
      inset: 0;
      display: grid;
      place-items: center;
      padding: 30px;
      color: #ffe7bc;
      text-align: center;
      background:
        radial-gradient(circle at center, rgba(255, 215, 118, 0.12), transparent 33%),
        linear-gradient(145deg, #711c0e, #3d0b05);
    }

    .video-placeholder .play {
      display: grid;
      width: 82px;
      height: 82px;
      margin: 0 auto 18px;
      place-items: center;
      border: 1px solid rgba(255, 224, 155, 0.45);
      border-radius: 50%;
      color: var(--wine);
      background: #ffd979;
      box-shadow: 0 14px 38px rgba(0, 0, 0, 0.22);
      font-size: 1.7rem;
    }

    .video-placeholder strong {
      display: block;
      font-family: "Cormorant Garamond", serif;
      font-size: 2.3rem;
    }

    .video-placeholder span {
      display: block;
      max-width: 610px;
      margin-top: 8px;
      color: #efcfb2;
    }

    .faq-list {
      max-width: 900px;
      margin: 0 auto;
      display: grid;
      gap: 14px;
    }

    .faq-item {
      overflow: hidden;
      border-radius: 16px;
    }

    .faq-question {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 24px;
      width: 100%;
      padding: 22px 24px;
      border: 0;
      color: var(--wine);
      background: transparent;
      text-align: left;
      font-weight: 800;
      cursor: pointer;
    }

    .faq-question span:last-child {
      flex: 0 0 auto;
      font-size: 1.35rem;
      transition: transform 0.2s ease;
    }

    .faq-answer {
      display: none;
      padding: 0 24px 22px;
      color: var(--muted);
      font-size: 0.95rem;
    }

    .faq-item.open .faq-answer { display: block; }
    .faq-item.open .faq-question span:last-child { transform: rotate(45deg); }

    .final-cta {
      padding: 100px 0;
      color: #fff5df;
      background:
        radial-gradient(circle at 20% 20%, rgba(255, 214, 118, 0.12), transparent 28%),
        radial-gradient(circle at 84% 50%, rgba(255, 214, 118, 0.12), transparent 26%),
        linear-gradient(135deg, #3f0b05, #7d1d0e 52%, #4b0e06);
      text-align: center;
    }

    .final-cta .section-title { color: #fff1c9; }
    .final-cta .section-lead { color: #edcfb4; }
    .final-cta .eyebrow { color: #ffd979; }
    .final-cta .eyebrow::before,
    .final-cta .eyebrow::after { background: linear-gradient(90deg, transparent, #ffd979); }
    .final-cta .eyebrow::after { background: linear-gradient(90deg, #ffd979, transparent); }

    .final-actions {
      display: flex;
      justify-content: center;
      flex-wrap: wrap;
      gap: 14px;
      margin-top: 28px;
    }

    .final-proof {
      display: flex;
      justify-content: center;
      flex-wrap: wrap;
      gap: 20px;
      margin-top: 24px;
      color: #f0d7bf;
      font-size: 0.87rem;
      font-weight: 700;
    }

    footer {
      padding: 50px 0 110px;
      border-top: 1px solid var(--line);
      color: var(--muted);
      background: #fffaf0;
    }

    .footer-grid {
      display: grid;
      grid-template-columns: 1.2fr 0.8fr;
      gap: 44px;
    }

    footer h3 {
      margin: 0 0 12px;
      color: var(--wine);
      font-family: "Cormorant Garamond", serif;
      font-size: 2rem;
    }

    footer a {
      color: var(--wine-2);
      font-weight: 800;
      text-decoration: none;
    }

    .legal {
      margin-top: 24px;
      padding-top: 22px;
      border-top: 1px solid var(--line);
      font-size: 0.8rem;
      line-height: 1.65;
    }

    .sticky-buy {
      position: fixed;
      z-index: 60;
      left: 50%;
      bottom: 16px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 20px;
      width: min(760px, calc(100% - 28px));
      padding: 10px 10px 10px 20px;
      border: 1px solid rgba(255, 230, 178, 0.24);
      border-radius: 999px;
      color: #fff6df;
      background: rgba(73, 14, 7, 0.94);
      box-shadow: 0 18px 48px rgba(45, 8, 3, 0.3);
      transform: translateX(-50%);
      backdrop-filter: blur(12px);
    }

    .sticky-copy strong { color: #ffd976; }
    .sticky-copy span { color: #eecfb7; font-size: 0.82rem; }
    .sticky-buy .btn { min-height: 46px; padding: 10px 22px; }

    .mobile-menu { display: none; }

    @media (max-width: 980px) {
      .nav-links a:not(.btn) { display: none; }
      .hero-grid,
      .story-grid,
      .contents-wrap,
      .footer-grid { grid-template-columns: 1fr; }
      .hero { padding-top: 66px; }
      .hero-grid { gap: 34px; }
      .hero-copy-block { text-align: center; }
      .hero-copy, .hero-quote { margin-left: auto; margin-right: auto; }
      .hero-actions, .price-line, .trust-line { justify-content: center; }
      .hero-art { min-height: 560px; }
      .benefit-strip-inner { grid-template-columns: repeat(2, 1fr); }
      .benefit-item:nth-child(2) { border-right: 0; }
      .benefit-item:nth-child(-n+2) { border-bottom: 1px solid var(--line); }
      .problem-grid, .learn-grid, .routine-grid { grid-template-columns: repeat(2, 1fr); }
      .audience-grid, .principles { grid-template-columns: repeat(2, 1fr); }
      .cta-band-inner { align-items: flex-start; flex-direction: column; }
      .offer-card { position: static; }
    }

    @media (max-width: 680px) {
      .container { width: min(100% - 24px, var(--max)); }
      .topbar { font-size: 0.77rem; }
      .nav-inner { min-height: 64px; }
      .brand-copy span { display: none; }
      .nav-links .btn { padding: 9px 15px; font-size: 0.82rem; }
      section { padding: 72px 0; }
      .hero { min-height: auto; padding: 56px 0 44px; }
      .hero h1 { font-size: clamp(3.8rem, 19vw, 5.4rem); }
      .hero h1 span { margin-top: 18px; font-size: 0.92rem; }
      .hero-actions { flex-direction: column; }
      .hero-actions .btn { width: 100%; }
      .hero-art { min-height: 470px; }
      .book-wrap { width: 77%; }
      .book { min-height: 410px; padding: 42px 22px 30px; box-shadow: 14px 18px 0 #dca84c, 24px 28px 34px rgba(67, 21, 8, 0.25); }
      .book-om { width: 90px; height: 90px; font-size: 3.5rem; margin-bottom: 24px; }
      .book h2 { font-size: 3.1rem; }
      .float-one { top: 28px; left: -2px; }
      .float-two { right: -3px; bottom: 40px; }
      .floating-card { min-width: 145px; padding: 11px 12px; font-size: 0.82rem; }
      .floating-card .icon { width: 32px; height: 32px; }
      .benefit-strip { margin-top: 0; }
      .benefit-strip-inner,
      .problem-grid,
      .learn-grid,
      .routine-grid,
      .audience-grid,
      .principles { grid-template-columns: 1fr; }
      .benefit-item { border-right: 0; border-bottom: 1px solid var(--line); }
      .benefit-item:last-child { border-bottom: 0; }
      .routine-card.highlight { transform: none; }
      .story-visual { min-height: 420px; }
      .story-visual::before { font-size: 11rem; }
      .cta-band { padding: 46px 0; text-align: center; }
      .cta-band-inner { align-items: center; }
      .offer-price strong { font-size: 3.8rem; }
      .sticky-buy { gap: 12px; padding-left: 14px; }
      .sticky-copy span { display: none; }
      .sticky-buy .btn { min-width: 150px; }
    }

    @media (prefers-reduced-motion: reduce) {
      html { scroll-behavior: auto; }
      .mandala { animation: none; }
      .btn { transition: none; }
    }
    .horo-band { margin-top: 56px; padding: 44px 0; color: #fff3da; background: linear-gradient(150deg, #7c2010, #3d0c05 75%); }
    .horo-band h2 { margin: 0 0 8px; font-family: "Cormorant Garamond", serif; font-size: clamp(2rem, 4vw, 3rem); line-height: 1.05; color: #ffd978; }
    .horo-band p { margin: 0; }
    .horo-band .btn { flex: none; }
  </style>
</head>

<body>
  <div class="topbar">
    Devotional Launch Offer: <strong>Get Mantra Shakti for ₹199</strong> • Instant digital access after payment
  </div>

  <nav class="nav" aria-label="Primary navigation">
    <div class="container nav-inner">
      <a href="#top" class="brand" aria-label="Mantra Shakti home">
        <span class="brand-mark">ॐ</span>
        <span class="brand-copy">
          <strong>Mantra Shakti</strong>
          <span>Ancient Wisdom • Modern Practice</span>
        </span>
      </a>

      <div class="nav-links">
        <a href="#about">About</a>
        <a href="#inside">What You Learn</a>
        <a href="#practice">Practice Plans</a>
        <a href="/horoscope-2027.html">2027 Horoscope</a>
        <a href="#faq">FAQ</a>
        <a href="https://pages.razorpay.com/pl_RxRd5BGitVFnyb/view" target="_blank" rel="noopener noreferrer" class="btn btn-primary">Get Access ₹199</a>
      </div>
    </div>
  </nav>

  <main id="top">
    <header class="hero">
      <div class="container hero-grid">
        <div class="hero-copy-block">
          <div class="hero-badge"><span class="dot"></span> A practical devotional guide for everyday life</div>

          <h1>
            Mantra Shakti
            <span>The Power of Ancient Mantra Secrets</span>
          </h1>

          <p class="hero-copy">
            Discover a simple and disciplined way to bring more calm, clarity, devotion and inner strength into your daily life through the timeless practice of mantra, sound, breath and focused intention.
          </p>

          <div class="hero-quote">
            “You do not need complicated rituals to begin. You need the right understanding, a sincere heart and a practice you can follow consistently.”
          </div>

          <div class="hero-actions">
            <a href="https://pages.razorpay.com/pl_RxRd5BGitVFnyb/view" target="_blank" rel="noopener noreferrer" class="btn btn-primary">Begin Your Mantra Journey →</a>
            <a href="#inside" class="btn btn-outline">Explore What Is Inside</a>
          </div>

          <div class="price-line">
            <span>Regular value <del>₹1999</del></span>
            <strong>Today ₹199</strong>
            <span>• One-time payment</span>
          </div>

          <div class="trust-line">
            <span><i>✓</i> Beginner friendly</span>
            <span><i>✓</i> Simple daily routines</span>
            <span><i>✓</i> Instant digital access</span>
          </div>
        </div>

        <div class="hero-art" aria-label="Mantra Shakti devotional book illustration">
          <div class="mandala"></div>
          <div class="floating-card float-one"><span class="icon">🪔</span> Daily Devotion</div>
          <div class="floating-card float-two"><span class="icon">🧘</span> Calm & Clarity</div>
          <div class="book-wrap">
            <div class="book">
              <div class="book-om">ॐ</div>
              <small>Sanatan Mantra Wisdom</small>
              <h2>Mantra<br />Shakti</h2>
              <p>The Power of Ancient Mantra Secrets for a focused, peaceful and disciplined life.</p>
            </div>
          </div>
        </div>
      </div>
    </header>

    <div class="container benefit-strip" aria-label="Benefits overview">
      <div class="benefit-strip-inner">
        <div class="benefit-item"><div class="benefit-icon">🕉️</div><div><strong>Inner Calm</strong><span>Build a peaceful daily rhythm</span></div></div>
        <div class="benefit-item"><div class="benefit-icon">🔥</div><div><strong>Discipline</strong><span>Follow a clear, consistent practice</span></div></div>
        <div class="benefit-item"><div class="benefit-icon">✨</div><div><strong>Clarity</strong><span>Reduce mental noise and distraction</span></div></div>
        <div class="benefit-item"><div class="benefit-icon">🙏</div><div><strong>Devotion</strong><span>Deepen your spiritual connection</span></div></div>
      </div>
    </div>

    <section class="horo-band" aria-label="2027 horoscope">
      <div class="container cta-band-inner">
        <div>
          <h2>Your 2027 horoscope is here</h2>
          <p>Read the year for all 12 rashis: career, money, love, health, key dates and a mantra. Free to read.</p>
        </div>
        <a href="/horoscope-2027.html" class="btn btn-gold">Read my rashi →</a>
      </div>
    </section>

    <section id="about">
      <div class="container story-grid">
        <div class="story-visual" aria-hidden="true"></div>

        <div class="story-copy">
          <div class="eyebrow">A meaningful beginning</div>
          <h2>Mantra practice should feel sacred, clear and achievable.</h2>
          <p>
            Many people feel drawn towards mantra chanting, yet they do not know where to begin, how to stay consistent, or how to make the practice part of modern everyday life. Information online is often scattered, overly complicated or presented without a clear routine.
          </p>
          <p>
            <strong>Mantra Shakti</strong> brings the essential ideas together in one practical guide. It explains mantra practice in simple language and helps you create a devotional routine that can be followed at home without expensive items or difficult ceremonies.
          </p>

          <ul class="check-list">
            <li>Understand the role of sound, attention, repetition and intention.</li>
            <li>Learn how to prepare your mind and space before chanting.</li>
            <li>Build morning, evening, 7-day, 21-day and 40-day routines.</li>
            <li>Approach the practice with respect instead of fear or superstition.</li>
          </ul>

          <a href="https://pages.razorpay.com/pl_RxRd5BGitVFnyb/view" target="_blank" rel="noopener noreferrer" class="btn btn-primary">Get Mantra Shakti for ₹199</a>
        </div>
      </div>
    </section>

    <section class="problem-section">
      <div class="container">
        <div class="section-head">
          <div class="eyebrow">Why this guide exists</div>
          <h2 class="section-title">A spiritual path becomes easier when the next step is clear.</h2>
          <p class="section-lead">This guide is designed for people who feel sincere interest but struggle with confusion, inconsistency or lack of practical guidance.</p>
        </div>

        <div class="problem-grid">
          <article class="problem-card"><div class="num">01</div><h3>You do not know where to begin</h3><p>You have heard many mantras, but you are unsure which practices are suitable for a simple daily routine.</p></article>
          <article class="problem-card"><div class="num">02</div><h3>Your mind feels restless</h3><p>You want calmness and focus, but sitting silently or following long rituals feels difficult.</p></article>
          <article class="problem-card"><div class="num">03</div><h3>You start but do not continue</h3><p>Without a structure, even sincere spiritual intentions can fade after a few days.</p></article>
          <article class="problem-card"><div class="num">04</div><h3>Online advice feels contradictory</h3><p>Different timings, counts and rules create confusion rather than confidence.</p></article>
          <article class="problem-card"><div class="num">05</div><h3>You want devotion without complexity</h3><p>You prefer a respectful practice that fits around family, work and everyday responsibilities.</p></article>
          <article class="problem-card"><div class="num">06</div><h3>You want practical understanding</h3><p>You want to know what you are doing, why consistency matters and how to build the right mindset.</p></article>
        </div>
      </div>
    </section>

    <section class="cta-band" aria-label="Purchase call to action">
      <div class="container cta-band-inner">
        <div>
          <h2>Start with one sincere practice — not another collection of complicated information.</h2>
          <p>Receive the complete Mantra Shakti digital guide and begin building a calmer, more disciplined devotional routine.</p>
        </div>
        <a href="https://pages.razorpay.com/pl_RxRd5BGitVFnyb/view" target="_blank" rel="noopener noreferrer" class="btn btn-gold">Unlock Instant Access ₹199</a>
      </div>
    </section>

    <section id="inside">
      <div class="container">
        <div class="section-head">
          <div class="eyebrow">Inside Mantra Shakti</div>
          <h2 class="section-title">Clear guidance for a strong devotional foundation.</h2>
          <p class="section-lead">The guide combines spiritual context with practical steps so you can understand the practice and follow it with greater confidence.</p>
        </div>

        <div class="learn-grid">
          <article class="learn-card" data-number="1"><div class="icon">🕉️</div><h3>Meaning and purpose of mantra</h3><p>Learn how mantra relates to attention, sound, repetition and inner discipline.</p></article>
          <article class="learn-card" data-number="2"><div class="icon">🌅</div><h3>Preparing your daily practice</h3><p>Create a simple environment, choose a suitable time and reduce unnecessary confusion.</p></article>
          <article class="learn-card" data-number="3"><div class="icon">🌬️</div><h3>Breath, rhythm and focus</h3><p>Understand how a calm breath and steady rhythm support mindful repetition.</p></article>
          <article class="learn-card" data-number="4"><div class="icon">🧠</div><h3>Calmness and mental clarity</h3><p>Use structured repetition as part of a peaceful and focused personal routine.</p></article>
          <article class="learn-card" data-number="5"><div class="icon">🔥</div><h3>Discipline and confidence</h3><p>Strengthen consistency through manageable daily commitments instead of extreme routines.</p></article>
          <article class="learn-card" data-number="6"><div class="icon">❤️</div><h3>Harmony and gratitude</h3><p>Bring a more reflective, grateful and balanced mindset into relationships and everyday action.</p></article>
          <article class="learn-card" data-number="7"><div class="icon">🛡️</div><h3>Grounded spiritual protection</h3><p>Understand protection-oriented chanting without fear-based claims or sensational promises.</p></article>
          <article class="learn-card" data-number="8"><div class="icon">📿</div><h3>Repetition and counting</h3><p>Learn practical approaches to counting, duration and building consistency at your own pace.</p></article>
          <article class="learn-card" data-number="9"><div class="icon">📖</div><h3>Common mistakes to avoid</h3><p>Recognise unrealistic expectations, inconsistency and overcomplication before they weaken your practice.</p></article>
        </div>

        <div style="text-align:center;margin-top:38px;">
          <a href="https://pages.razorpay.com/pl_RxRd5BGitVFnyb/view" target="_blank" rel="noopener noreferrer" class="btn btn-primary">Yes, I Want the Complete Guide →</a>
        </div>
      </div>
    </section>

    <section id="practice" class="routine-section">
      <div class="container">
        <div class="section-head">
          <div class="eyebrow">Practice at your pace</div>
          <h2 class="section-title">Begin simply. Deepen gradually.</h2>
          <p class="section-lead">Mantra Shakti includes structured practice ideas so beginners can start small and committed practitioners can continue for longer periods.</p>
        </div>

        <div class="routine-grid">
          <article class="routine-card"><div class="icon">7</div><h3>7-Day Foundation</h3><p>A short starting routine to help you prepare your space, establish timing and become comfortable with daily repetition.</p></article>
          <article class="routine-card highlight"><div class="icon">21</div><h3>21-Day Consistency Journey</h3><p>The recommended guided routine for creating momentum, improving discipline and making the practice part of daily life.</p></article>
          <article class="routine-card"><div class="icon">40</div><h3>40-Day Devotional Commitment</h3><p>A longer practice framework for those who want to continue with greater sincerity, patience and steadiness.</p></article>
        </div>
      </div>
    </section>

    <section>
      <div class="container contents-wrap">
        <div>
          <div class="eyebrow">Complete digital guide</div>
          <h2 class="section-title" style="font-size:clamp(2.5rem,5vw,4rem);">What you receive after purchase</h2>
          <p class="section-lead" style="margin:0 0 30px;text-align:left;">A focused resource you can revisit whenever you need to refresh your understanding or restart your practice.</p>

          <div class="contents-list">
            <div class="content-row"><span>01</span><strong>Introduction to mantra and devotional discipline</strong></div>
            <div class="content-row"><span>02</span><strong>Simple preparation of time, place, posture and mindset</strong></div>
            <div class="content-row"><span>03</span><strong>Guidance for calmness, focus, confidence and harmony</strong></div>
            <div class="content-row"><span>04</span><strong>Morning and evening practice suggestions</strong></div>
            <div class="content-row"><span>05</span><strong>7-day, 21-day and 40-day practice structures</strong></div>
            <div class="content-row"><span>06</span><strong>Common questions and mistakes beginners should avoid</strong></div>
            <div class="content-row"><span>07</span><strong>A practical framework you can repeat at your own pace</strong></div>
          </div>
        </div>

        <aside class="offer-card">
          <div class="eyebrow" style="justify-content:flex-start;">Special digital offer</div>
          <h3>Begin your practice today</h3>
          <p style="margin:0;color:var(--muted);">One simple payment. Instant access to the Mantra Shakti digital guide.</p>

          <div class="offer-price">
            <strong>₹199</strong>
            <div><del>₹1999</del><span>Special launch price</span></div>
          </div>

          <ul class="offer-list">
            <li>Beginner-friendly explanations</li>
            <li>Simple daily routines</li>
            <li>Structured 7, 21 and 40-day plans</li>
            <li>Read on mobile, tablet or computer</li>
            <li>Instant access after successful payment</li>
          </ul>

          <a href="https://pages.razorpay.com/pl_RxRd5BGitVFnyb/view" target="_blank" rel="noopener noreferrer" class="btn btn-primary">Get Instant Access Now</a>
          <div class="safe-note">Secure payment through Razorpay • One-time purchase</div>
        </aside>
      </div>
    </section>

    <section class="audience-section">
      <div class="container">
        <div class="section-head">
          <div class="eyebrow">Made for sincere beginners</div>
          <h2 class="section-title">This guide may be right for you if…</h2>
        </div>

        <div class="audience-grid">
          <article class="audience-card"><div class="icon">🌄</div><h3>You want a meaningful morning routine</h3><p>You want to begin the day with greater awareness, gratitude and steadiness.</p></article>
          <article class="audience-card"><div class="icon">💼</div><h3>You have a busy professional life</h3><p>You need a spiritual practice that can fit around work, family and responsibilities.</p></article>
          <article class="audience-card"><div class="icon">🧘</div><h3>You are new to mantra chanting</h3><p>You want simple explanations rather than complicated spiritual terminology.</p></article>
          <article class="audience-card"><div class="icon">🙏</div><h3>You want devotion with understanding</h3><p>You value traditional wisdom but also want to understand the purpose behind the practice.</p></article>
        </div>

        <div class="principles">
          <div class="principle"><strong>Respectful</strong><span>No sensational or fear-based claims</span></div>
          <div class="principle"><strong>Practical</strong><span>Clear routines for everyday life</span></div>
          <div class="principle"><strong>Accessible</strong><span>Created for beginners</span></div>
          <div class="principle"><strong>Devotional</strong><span>Rooted in sincerity and discipline</span></div>
        </div>
      </div>
    </section>

    <section id="video" hidden>
      <div class="container">
        <div class="section-head">
          <div class="eyebrow">Watch before you begin</div>
          <h2 class="section-title">Understand the vision behind Mantra Shakti.</h2>
          <p class="section-lead">Replace the placeholder below with your final YouTube video ID when the promotional video is ready.</p>
        </div>

        <div class="video-shell">
          <div class="video-placeholder">
            <div>
              <div class="play">▶</div>
              <strong>Your Mantra Shakti Video</strong>
              <span>Add your YouTube video by replacing <code>VIDEO_ID_HERE</code> in the HTML file. The page is already prepared for a responsive video.</span>
            </div>
          </div>
          <!-- To activate the video, remove the placeholder above and uncomment the iframe below. -->
          <!-- <iframe src="https://www.youtube.com/embed/VIDEO_ID_HERE" title="Mantra Shakti introduction" allowfullscreen></iframe> -->
        </div>

        <div style="text-align:center;margin-top:32px;">
          <a href="https://pages.razorpay.com/pl_RxRd5BGitVFnyb/view" target="_blank" rel="noopener noreferrer" class="btn btn-primary">Get Mantra Shakti for ₹199</a>
        </div>
      </div>
    </section>

    <section id="faq" style="background:#fff8ec;">
      <div class="container">
        <div class="section-head">
          <div class="eyebrow">Frequently asked questions</div>
          <h2 class="section-title">Everything you need to know before beginning.</h2>
        </div>

        <div class="faq-list">
          <div class="faq-item open">
            <button class="faq-question" type="button"><span>Is Mantra Shakti suitable for complete beginners?</span><span>+</span></button>
            <div class="faq-answer">Yes. The guide is designed to introduce the ideas in simple language and help beginners create a manageable daily practice without complicated rituals.</div>
          </div>
          <div class="faq-item">
            <button class="faq-question" type="button"><span>Do I need special items or an expensive setup?</span><span>+</span></button>
            <div class="faq-answer">No. The core emphasis is on sincerity, consistency, a respectful environment and a routine you can realistically maintain.</div>
          </div>
          <div class="faq-item">
            <button class="faq-question" type="button"><span>How much time should I spend each day?</span><span>+</span></button>
            <div class="faq-answer">The guide supports flexible practice. Beginners can start with a short period and gradually build consistency according to their routine and comfort.</div>
          </div>
          <div class="faq-item">
            <button class="faq-question" type="button"><span>How will I receive the guide?</span><span>+</span></button>
            <div class="faq-answer">After successful payment through Razorpay, you will receive digital access according to the delivery setup connected to your Razorpay page.</div>
          </div>
          <div class="faq-item">
            <button class="faq-question" type="button"><span>Does this guarantee health, wealth or a specific result?</span><span>+</span></button>
            <div class="faq-answer">No. Mantra Shakti is a spiritual educational resource. Individual experiences vary, and no financial, medical, relationship or other outcome is guaranteed.</div>
          </div>
          <div class="faq-item">
            <button class="faq-question" type="button"><span>Can this replace medical or mental-health support?</span><span>+</span></button>
            <div class="faq-answer">No. It is not medical, psychological or therapeutic treatment. Seek qualified professional support for health or mental-health concerns.</div>
          </div>
        </div>
      </div>
    </section>

    <section class="final-cta">
      <div class="container">
        <div class="section-head" style="margin-bottom:0;">
          <div class="eyebrow">Your next step can be simple</div>
          <h2 class="section-title">Bring sacred intention into your everyday life.</h2>
          <p class="section-lead">Begin with a clear practice, continue with discipline and allow the journey to deepen naturally over time.</p>
        </div>

        <div class="final-actions">
          <a href="https://pages.razorpay.com/pl_RxRd5BGitVFnyb/view" target="_blank" rel="noopener noreferrer" class="btn btn-gold">Begin Now for ₹199 →</a>
          <a href="#inside" class="btn btn-outline">Review What You Receive</a>
        </div>

        <div class="final-proof">
          <span>✓ Secure Razorpay checkout</span>
          <span>✓ Digital access</span>
          <span>✓ One-time payment</span>
        </div>
      </div>
    </section>
  </main>

  <footer>
    <div class="container">
      <div class="footer-grid">
        <div>
          <h3>Mantra Shakti</h3>
          <p>A devotional and educational guide created to make traditional mantra practice simpler, clearer and more accessible for modern everyday life.</p>
        </div>
        <div>
          <h3>Contact & Support</h3>
          <p>Email: <a href="mailto:livelifetricks@gmail.com">livelifetricks@gmail.com</a></p>
          <p><a href="#faq">Frequently Asked Questions</a></p>
          <p><a href="/horoscope-2027.html">2027 Horoscope</a></p>
        </div>
      </div>

      <div class="legal">
        <p><strong>Disclaimer:</strong> Mantra Shakti is a spiritual and educational resource. It does not provide medical, mental-health, legal, financial or professional advice. Experiences vary according to the individual, their circumstances and their consistency. No specific result is promised or guaranteed.</p>
        <p>© 2026 Mantra Shakti. All rights reserved.</p>
      </div>
    </div>
  </footer>

  <div class="sticky-buy" aria-label="Sticky purchase action">
    <div class="sticky-copy"><strong>Mantra Shakti ₹199</strong><br /><span>Instant digital access • Secure Razorpay payment</span></div>
    <a href="https://pages.razorpay.com/pl_RxRd5BGitVFnyb/view" target="_blank" rel="noopener noreferrer" class="btn btn-gold">Get Access</a>
  </div>

  <script>
    document.querySelectorAll('.faq-question').forEach((button) => {
      button.addEventListener('click', () => {
        const item = button.closest('.faq-item');
        item.classList.toggle('open');
      });
    });
  </script>
</body>
</html>
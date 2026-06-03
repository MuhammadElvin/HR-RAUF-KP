<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>HR.RAUF ISLAMIC SCHOOL</title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="style.css">
  <link rel="icon" type="image/png" href="hr rauf.png">
  <style>
    :root {
      --primary:      #0e5aad;
      --primary-dark: #0a4080;
      --primary-mid:  #1a72d4;
      --gold:         #22c55e; /* diubah ke hijau muda/fresh green */
      --gold-light:   #dcfce7; /* diubah ke hijau sangat muda */
      --dark:         #0c1a2e;
      --text:         #2d3a4a;
      --muted:        #6b7b8d;
      --bg:           #f6f8fb;
      --white:        #ffffff;
      --radius:       18px;
      --radius-sm:    10px;
      --shadow:       0 8px 32px rgba(14,90,173,.13);
      --shadow-lg:    0 20px 60px rgba(14,90,173,.18);
    }

    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    html { scroll-behavior: smooth; }
    body {
      font-family: 'Plus Jakarta Sans', sans-serif;
      background: var(--bg);
      color: var(--text);
      overflow-x: hidden;
    }

    /* ═══════════════════════════════════════
       HERO
    ═══════════════════════════════════════ */
    .hero {
      min-height: 100vh;
      background: url('foto madrasah/Hadist.jpeg') center/cover no-repeat;
      display: flex;
      align-items: center;
      position: relative;
      margin-top: 70px;
      overflow: hidden;
    }
    .hero::before {
      content: '';
      position: absolute; inset: 0;
      background: linear-gradient(115deg,
        rgba(10,40,90,.90) 0%,
        rgba(14,90,173,.78) 45%,
        rgba(14,90,173,.20) 100%);
    }
    /* Decorative geometric */
    .hero::after {
      content: '';
      position: absolute;
      right: -120px; bottom: -120px;
      width: 600px; height: 600px;
      border-radius: 50%;
      background: radial-gradient(circle, rgba(34,197,94,.15) 0%, transparent 70%); /* diubah ke hijau */
      pointer-events: none;
    }
    .hero-inner {
      position: relative; z-index: 2;
      max-width: 1200px; margin: 0 auto;
      padding: 60px 40px;
      display: grid;
      grid-template-columns: 1fr 1fr;
      align-items: center;
      gap: 60px;
      width: 100%;
    }
    .hero-left { max-width: 600px; }

    .hero-eyebrow {
      display: inline-flex; align-items: center; gap: 8px;
      background: rgba(34,197,94,.15); /* diubah ke hijau */
      border: 1px solid rgba(34,197,94,.35); /* diubah ke hijau */
      border-radius: 50px;
      padding: 6px 16px;
      font-size: 11px; font-weight: 700;
      color: #86efac; /* diubah ke teks hijau muda terang */
      letter-spacing: 1.5px; text-transform: uppercase;
      margin-bottom: 22px;
    }
    .hero-eyebrow i { font-size: 12px; color: var(--gold); }

    .hero-title {
      font-family: 'Playfair Display', serif;
      font-size: clamp(36px, 5vw, 58px);
      font-weight: 900;
      color: #fff;
      line-height: 1.15;
      margin-top: 60px;
      margin-bottom: 10px;
    }
    .hero-title .accent { color: #86efac; } /* diubah ke hijau muda */

    .hero-desc {
      font-size: 15px; color: rgba(255,255,255,.80);
      line-height: 1.8; margin-bottom: 36px;
      max-width: 480px;
    }

    .hero-btns { display: flex; gap: 14px; flex-wrap: wrap; }
    .hbtn {
      display: inline-flex; align-items: center; gap: 8px;
      padding: 13px 26px; border-radius: 50px;
      font-size: 13px; font-weight: 700;
      text-decoration: none; transition: all .25s;
    }
    .hbtn-primary {
      background: var(--gold); color: #fff;
      box-shadow: 0 6px 24px rgba(34,197,94,.4); /* diubah shadow-nya */
    }
    .hbtn-primary:hover { background: #15803d; transform: translateY(-2px); box-shadow: 0 10px 30px rgba(34,197,94,.5); } /* hover hijau tua */
    .hbtn-outline {
      background: rgba(255,255,255,.12);
      border: 1.5px solid rgba(255,255,255,.45);
      color: #fff; backdrop-filter: blur(4px);
    }
    .hbtn-outline:hover { background: rgba(255,255,255,.22); transform: translateY(-2px); }

    /* Stats strip */
    .hero-stats {
      display: flex; gap: 0;
      margin-top: 44px;
      background: rgba(255,255,255,.10);
      border: 1px solid rgba(255,255,255,.15);
      border-radius: 14px; overflow: hidden;
      backdrop-filter: blur(6px);
    }
    .hstat {
      flex: 1; padding: 16px 20px; text-align: center;
      border-right: 1px solid rgba(255,255,255,.12);
    }
    .hstat:last-child { border-right: none; }
    .hstat-num {
      font-family: 'Playfair Display', serif;
      font-size: 26px; font-weight: 900; color: #86efac; /* diubah ke hijau muda */
      line-height: 1;
    }
    .hstat-lbl { font-size: 10px; color: rgba(255,255,255,.65); margin-top: 4px; text-transform: uppercase; letter-spacing: .8px; }

    /* Right decorative card */
    .hero-right {
      display: flex; justify-content: center; align-items: center;
    }
    .hero-card-stack { position: relative; width: 340px; height: 340px; }
    .hcard-back {
      position: absolute; inset: 0;
      background: rgba(255,255,255,.08);
      border: 1px solid rgba(255,255,255,.18);
      border-radius: 24px;
      transform: rotate(6deg);
      backdrop-filter: blur(4px);
    }
    .hcard-front {
      position: absolute; inset: 0;
      background: rgba(255,255,255,.14);
      border: 1px solid rgba(255,255,255,.25);
      border-radius: 24px;
      backdrop-filter: blur(10px);
      display: flex; flex-direction: column;
      align-items: center; justify-content: center;
      padding: 30px; text-align: center;
    }
    .hcard-icon { font-size: 52px; margin-bottom: 14px; }
    .hcard-front h3 { font-family: 'Playfair Display',serif; color:#fff; font-size:20px; margin-bottom:8px; }
    .hcard-front p  { color:rgba(255,255,255,.75); font-size:13px; line-height:1.6; }
    .hcard-badges { display:flex; gap:8px; margin-top:18px; flex-wrap:wrap; justify-content:center; }
    .hbadge { background:rgba(34,197,94,.25); border:1px solid rgba(34,197,94,.45); border-radius:50px; /* diubah ke hijau */
              padding:4px 12px; font-size:10px; color:#86efac; font-weight:700; }

    /* Scroll hint */
    .scroll-hint {
      position: absolute; bottom: 36px; left: 50%; transform: translateX(-50%);
      z-index: 3; display: flex; flex-direction: column; align-items: center; gap: 6px;
      color: rgba(255,255,255,.55); font-size: 11px; animation: bounce 2s infinite;
    }
    @keyframes bounce { 0%,100%{transform:translateX(-50%) translateY(0)} 50%{transform:translateX(-50%) translateY(6px)} }

    /* ═══════════════════════════════════════
       SECTION HEADINGS (reusable)
    ═══════════════════════════════════════ */
    .sec-label {
      display: inline-flex; align-items: center; gap: 7px;
      font-size: 11px; font-weight: 700; letter-spacing: 1.6px;
      text-transform: uppercase; color: var(--primary);
      background: rgba(14,90,173,.08); padding: 5px 14px;
      border-radius: 50px; border-left: 3px solid var(--primary);
      margin-bottom: 12px;
    }
    .sec-title {
      font-family: 'Playfair Display', serif;
      font-size: clamp(26px, 3.5vw, 38px);
      font-weight: 700; color: var(--dark);
      line-height: 1.25;
    }
    .sec-title .gold { color: var(--gold); }
    .sec-sub {
      font-size: 14px; color: var(--muted); line-height: 1.75;
      max-width: 520px; margin-top: 10px;
    }
    .sec-head { margin-bottom: 44px; }
    .sec-head.center { text-align: center; }
    .sec-head.center .sec-sub { margin-left: auto; margin-right: auto; }

    /* ═══════════════════════════════════════
       SAMBUTAN
    ═══════════════════════════════════════ */
    .sambutan {
      background: var(--white);
      padding: 90px 40px;
    }
    .sambutan-inner {
      max-width: 1200px; margin: 0 auto;
      display: grid; grid-template-columns: 1fr 1.15fr; gap: 70px; align-items: center;
    }
    .sambutan-visual { position: relative; }
    .sambutan-photo {
      width: 100%; aspect-ratio: 4/5;
      background: linear-gradient(145deg, var(--primary) 0%, var(--primary-dark) 100%);
      border-radius: 24px;
      display: flex; align-items: center; justify-content: center;
      overflow: hidden; position: relative;
    }
    .sambutan-photo::after {
      content: ''; position: absolute; inset: 0;
      background: url("data:image/svg+xml,%3Csvg width='40' height='40' viewBox='0 0 40 40' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='%23fff' fill-opacity='0.04' fill-rule='evenodd'%3E%3Cpath d='M0 40L40 0H20L0 20M40 40V20L20 40'/%3E%3C/g%3E%3C/svg%3E");
    }
    .photo-placeholder { font-size: 70px; position: relative; z-index: 1; }
    .sambutan-tag {
      position: absolute; bottom: -20px; right: -20px;
      background: var(--gold); color: #fff;
      border-radius: 16px; padding: 14px 20px;
      box-shadow: 0 8px 24px rgba(34,197,94,.3); /* diubah ke shadow hijau */
      font-size: 12px; font-weight: 700;
      text-align: center; z-index: 2;
    }
    .sambutan-tag span { display: block; font-size: 22px; font-weight: 900; font-family: 'Playfair Display',serif; }

    .sambutan-text blockquote {
      font-family: 'Playfair Display', serif;
      font-size: 18px; font-style: italic;
      color: var(--primary); line-height: 1.6;
      border-left: 4px solid var(--gold);
      padding-left: 20px; margin: 18px 0 22px;
    }
    .sambutan-text p {
      font-size: 14px; color: #4a5568; line-height: 1.85; margin-bottom: 14px;
    }
    .profil-card {
      display: flex; align-items: center; gap: 14px;
      background: var(--bg); border-radius: 14px; padding: 16px 20px;
      border: 1px solid #e8eef5; margin-top: 24px;
    }
    .profil-avatar {
      width: 48px; height: 48px; border-radius: 12px;
      background: var(--primary-mid); display: flex; align-items: center;
      justify-content: center; font-size: 20px; flex-shrink: 0;
    }
    .profil-card strong { display: block; font-size: 14px; color: var(--dark); }
    .profil-card span   { font-size: 12px; color: var(--muted); }

    /* ═══════════════════════════════════════
       KEUNGGULAN
    ═══════════════════════════════════════ */
    .keunggulan {
      background: var(--dark);
      padding: 90px 40px;
      position: relative; overflow: hidden;
    }
    .keunggulan::before {
      content: '';
      position: absolute; top: -200px; right: -200px;
      width: 500px; height: 500px; border-radius: 50%;
      background: radial-gradient(circle, rgba(34,197,94,.12) 0%, transparent 70%); /* diubah ke hijau */
    }
    .keunggulan .sec-label { background: rgba(34,197,94,.15); color: var(--gold); border-color: var(--gold); } /* diubah ke hijau */
    .keunggulan .sec-title { color: #fff; }
    .keunggulan .sec-sub   { color: rgba(255,255,255,.55); }

    .kung-grid {
      display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px;
      max-width: 1200px; margin: 0 auto;
    }
    .kung-card {
      background: rgba(255,255,255,.05);
      border: 1px solid rgba(255,255,255,.10);
      border-radius: var(--radius); padding: 28px 24px;
      transition: all .3s; position: relative; overflow: hidden;
    }
    .kung-card::before {
      content: '';
      position: absolute; inset: 0;
      background: linear-gradient(135deg, rgba(255,255,255,.04) 0%, transparent 60%);
      opacity: 0; transition: opacity .3s;
    }
    .kung-card:hover { border-color: rgba(34,197,94,.45); transform: translateY(-5px); box-shadow: 0 20px 40px rgba(0,0,0,.3); } /* diubah border hover-nya */
    .kung-card:hover::before { opacity: 1; }
    .kung-icon {
      width: 52px; height: 52px; border-radius: 14px;
      background: rgba(34,197,94,.15); border: 1px solid rgba(34,197,94,.3); /* diubah ke hijau */
      display: flex; align-items: center; justify-content: center;
      font-size: 24px; margin-bottom: 18px;
    }
    .kung-card h3 { font-size: 15px; font-weight: 700; color: #fff; margin-bottom: 8px; }
    .kung-card p  { font-size: 12px; color: rgba(255,255,255,.55); line-height: 1.7; }
    .kung-num {
      position: absolute; top: 20px; right: 20px;
      font-family: 'Playfair Display',serif;
      font-size: 42px; font-weight: 900;
      color: rgba(255,255,255,.04); line-height: 1;
    }

    /* ═══════════════════════════════════════
       BERITA
    ═══════════════════════════════════════ */
    .berita-sec { padding: 90px 40px; background: var(--bg); }
    .berita-sec .sec-head { max-width:1200px; margin:0 auto 44px; }
    .berita-grid {
      max-width: 1200px; margin: 0 auto;
      display: grid; grid-template-columns: 1.6fr 1fr; gap: 24px;
    }

    /* Featured */
    .berita-featured {
      background: var(--white); border-radius: var(--radius);
      box-shadow: var(--shadow); overflow: hidden;
      display: flex; flex-direction: column;
      transition: box-shadow .3s;
    }
    .berita-featured:hover { box-shadow: var(--shadow-lg); }
    .bf-img {
      height: 260px; overflow: hidden; position: relative;
    }
    .bf-img img { width:100%; height:100%; object-fit:cover; transition: transform .5s; }
    .berita-featured:hover .bf-img img { transform: scale(1.04); }
    .bf-tag {
      position: absolute; top: 16px; left: 16px;
      background: var(--primary); color: #fff;
      border-radius: 8px; padding: 4px 12px;
      font-size: 10px; font-weight: 700; letter-spacing: .8px; text-transform: uppercase;
    }
    .bf-body { padding: 24px; flex: 1; display: flex; flex-direction: column; }
    .bf-body h3 {
      font-family: 'Playfair Display', serif;
      font-size: 20px; font-weight: 700; color: var(--dark);
      line-height: 1.35; margin-bottom: 12px;
    }
    .bf-body p { font-size: 13px; color: var(--muted); line-height: 1.75; flex: 1; }
    .bf-footer {
      display: flex; align-items: center; justify-content: space-between;
      margin-top: 20px; padding-top: 16px; border-top: 1px solid #eef2f7;
    }
    .bf-date { font-size: 11px; color: var(--muted); display: flex; align-items: center; gap: 5px; }
    .read-more {
      display: inline-flex; align-items: center; gap: 5px;
      font-size: 12px; font-weight: 700; color: var(--primary);
      text-decoration: none;
    }
    .read-more i { transition: transform .2s; }
    .read-more:hover i { transform: translateX(3px); }

    /* Small cards */
    .berita-side { display: flex; flex-direction: column; gap: 16px; }
    .bcard-sm {
      background: var(--white); border-radius: var(--radius-sm);
      box-shadow: 0 4px 12px rgba(0,0,0,.06);
      display: flex; gap: 14px; overflow: hidden;
      transition: box-shadow .3s, transform .3s;
    }
    .bcard-sm:hover { transform: translateX(4px); box-shadow: 0 8px 24px rgba(0,0,0,.1); }
    .bcard-sm-img { width: 90px; flex-shrink: 0; overflow: hidden; }
    .bcard-sm-img img { width:100%; height:100%; object-fit:cover; display:block; transition: transform .5s; }
    .bcard-sm:hover .bcard-sm-img img { transform: scale(1.06); }
    .bcard-sm-body { padding: 14px 14px 14px 0; display: flex; flex-direction: column; justify-content: center; }
    .bcard-sm-body h4 { font-size: 13px; font-weight: 600; color: var(--dark); line-height: 1.4; margin-bottom: 6px; }
    .bcard-sm-body span { font-size: 11px; color: var(--muted); }

    /* Pagination */
    .pagination {
      display: flex; justify-content: center; gap: 8px;
      max-width: 1200px; margin: 36px auto 0;
    }
    .pagination a {
      width: 36px; height: 36px; border-radius: 8px;
      display: flex; align-items: center; justify-content: center;
      font-size: 13px; font-weight: 600; text-decoration: none;
      background: var(--white); color: var(--text);
      border: 1.5px solid #e2e8f0; transition: all .2s;
    }
    .pagination a:hover, .pagination a.active {
      background: var(--primary); color: #fff; border-color: var(--primary);
    }

    /* ═══════════════════════════════════════
       ABOUT / WHY US
    ═══════════════════════════════════════ */
    .about-sec {
      background: var(--white);
      padding: 90px 40px;
    }
    .about-inner {
      max-width: 1200px; margin: 0 auto;
      display: grid; grid-template-columns: 1fr 1fr; gap: 70px; align-items: center;
    }
    .about-visual {
      position: relative;
    }
    .about-bg-card {
      background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
      border-radius: 24px; aspect-ratio: 1.2;
      display: flex; align-items: center; justify-content: center;
      font-size: 80px; position: relative; overflow: hidden;
    }
    .about-bg-card::before {
      content: 'بِسْمِ اللّٰهِ';
      position: absolute; bottom: 20px; right: 20px;
      font-size: 26px; color: rgba(255,255,255,.12);
      font-family: serif;
    }
    .about-stat-float {
      position: absolute; bottom: -20px; left: -20px;
      background: #fff; border-radius: 16px;
      box-shadow: var(--shadow-lg);
      padding: 16px 20px;
      display: flex; align-items: center; gap: 12px;
    }
    .asf-icon { width:44px; height:44px; border-radius:12px; background:var(--primary-mid); display:flex; align-items:center; justify-content:center; color:#fff; font-size:18px; }
    .asf-num { font-family:'Playfair Display',serif; font-size:22px; font-weight:900; color:var(--dark); line-height:1; }
    .asf-lbl { font-size:11px; color:var(--muted); }

    .about-pillars { margin-top: 28px; display: flex; flex-direction: column; gap: 14px; }
    .pillar {
      display: flex; align-items: flex-start; gap: 14px;
      padding: 16px 18px; border-radius: 12px;
      background: var(--bg); border: 1px solid #e8eef5;
      transition: border-color .2s, box-shadow .2s;
    }
    .pillar:hover { border-color: var(--primary); box-shadow: 0 4px 16px rgba(14,90,173,.1); }
    .pillar-icon { width:38px; height:38px; border-radius:10px; background:var(--primary-mid); display:flex; align-items:center; justify-content:center; color:#fff; font-size:16px; flex-shrink:0; }
    .pillar h4 { font-size:13px; font-weight:700; color:var(--dark); margin-bottom:3px; }
    .pillar p  { font-size:12px; color:var(--muted); line-height:1.6; }
    .btn-about {
      display: inline-flex; align-items: center; gap: 8px;
      margin-top: 28px; padding: 13px 28px; border-radius: 50px;
      background: var(--primary); color: #fff; text-decoration: none;
      font-size: 13px; font-weight: 700;
      box-shadow: 0 6px 20px rgba(14,90,173,.3);
      transition: all .25s;
    }
    .btn-about:hover { background: var(--primary-dark); transform: translateY(-2px); box-shadow: 0 10px 28px rgba(14,90,173,.4); }

    /* ═══════════════════════════════════════
       CTA
    ═══════════════════════════════════════ */
    .cta-sec {
      background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary) 60%, #2980d4 100%);
      padding: 80px 40px;
      text-align: center; position: relative; overflow: hidden;
    }
    .cta-sec::before {
      content: '';
      position: absolute; inset: 0;
      background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='%23ffffff' fill-opacity='0.04'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/svg%3E");
    }
    .cta-sec::after {
      content: '';
      position: absolute; bottom: -100px; left: 50%; transform: translateX(-50%);
      width: 500px; height: 200px; border-radius: 50%;
      background: rgba(34,197,94,.15); /* diubah ke hijau */
    }
    .cta-inner { position: relative; z-index: 1; max-width: 640px; margin: 0 auto; }
    .cta-sec h2 {
      font-family: 'Playfair Display', serif;
      font-size: clamp(26px, 4vw, 40px); font-weight: 900;
      color: #fff; margin-bottom: 16px;
    }
    .cta-sec p { font-size: 15px; color: rgba(255,255,255,.75); line-height: 1.75; margin-bottom: 36px; }
    .cta-btns { display: flex; gap: 14px; justify-content: center; flex-wrap: wrap; }
    .cta-btn-main {
      display: inline-flex; align-items: center; gap: 8px;
      padding: 14px 30px; border-radius: 50px;
      background: var(--gold); color: #fff; text-decoration: none;
      font-size: 14px; font-weight: 700;
      box-shadow: 0 8px 28px rgba(34,197,94,.4); /* diubah ke shadow hijau */
      transition: all .25s;
    }
    .cta-btn-main:hover { background: #15803d; transform: translateY(-2px); } /* hover hijau tua */
    .cta-btn-ghost {
      display: inline-flex; align-items: center; gap: 8px;
      padding: 14px 30px; border-radius: 50px;
      background: rgba(255,255,255,.12); color: #fff;
      border: 1.5px solid rgba(255,255,255,.35);
      text-decoration: none; font-size: 14px; font-weight: 600;
      backdrop-filter: blur(4px); transition: all .25s;
    }
    .cta-btn-ghost:hover { background: rgba(255,255,255,.22); transform: translateY(-2px); }

    /* ═══════════════════════════════════════
       ENTRANCE ANIMATIONS
    ═══════════════════════════════════════ */
    .reveal {
      opacity: 0; transform: translateY(28px);
      transition: opacity .65s ease, transform .65s ease;
    }
    .reveal.visible { opacity: 1; transform: none; }

    /* ═══════════════════════════════════════
       RESPONSIVE
    ═══════════════════════════════════════ */
    @media (max-width: 1024px) {
      .hero-right  { display: none; }
      .hero-inner  { grid-template-columns: 1fr; }
      .kung-grid   { grid-template-columns: repeat(2, 1fr); }
      .sambutan-inner, .about-inner { grid-template-columns: 1fr; }
      .sambutan-visual, .about-visual { display: none; }
    }
    @media (max-width: 768px) {
      .hero, .berita-sec, .keunggulan, .about-sec, .cta-sec, .sambutan { padding-left: 20px; padding-right: 20px; }
      .berita-grid  { grid-template-columns: 1fr; }
      .hero-stats   { display: none; }
      .kung-grid    { grid-template-columns: 1fr 1fr; }
    }
    @media (max-width: 480px) {
      .kung-grid { grid-template-columns: 1fr; }
      .hstat-num { font-size: 20px; }
    }
</style>
</head>
<body>

<?php include 'config.php'; ?>
<?php include 'includes/navbar.php'; ?>

<!-- ═══════════════════════════════════════
     HERO
═══════════════════════════════════════ -->
<section class="hero">
  <div class="hero-inner">
    <!-- Kiri -->
    <div class="hero-left">
      <span class="hero-eyebrow">
        <i class="fas fa-star"></i>
        Sekolah Dasar Islam Unggulan
      </span>
      <h1 class="hero-title">
        Membentuk Generasi<br>
        <span class="accent">Qur'ani</span> yang<br>
          Bertakwa, Cerdas & Kreatif
      </h1>
      <p class="hero-desc">
       HR.RAUF ISLAMIC SCHOOL hadir untuk mencetak generasi penerus bangsa yang unggul secara akademik, kuat dalam iman, dan mulia dalam akhlak.
      </p>
      <div class="hero-btns">
        <a href="info-pendaftaran.php" class="hbtn hbtn-primary">
          <i class="fas fa-user-plus"></i> Daftar Sekarang
        </a>
        <a href="tentang.php" class="hbtn hbtn-outline">
          <i class="fas fa-play-circle"></i> Tentang Kami
        </a>
      </div>
      <div class="hero-stats">
        <div class="hstat">
          <div class="hstat-num">100+</div>
          <div class="hstat-lbl">Siswa Aktif</div>
        </div>
        <div class="hstat">
          <div class="hstat-num">4+</div>
          <div class="hstat-lbl">Tahun Berdiri</div>
        </div>
        <div class="hstat">
          <div class="hstat-num">98%</div>
          <div class="hstat-lbl">Lulus Ujian</div>
        </div>
        <div class="hstat">
          <div class="hstat-num">15+</div>
          <div class="hstat-lbl">Guru Profesional</div>
        </div>
      </div>
    </div>

    <!-- Kanan: card dekoratif -->
    <div class="hero-right">
      <div class="hero-card-stack">
        <div class="hcard-back"></div>
        <div class="hcard-front">
          <div class="hcard-icon"><i class="fa-solid fa-kaaba" style="color: rgb(255, 255, 255);"></i></i></div>
          <h3>Program Tahfidz</h3>
          <p>Hafalan Al-Quran terintegrasi dengan kurikulum nasional untuk membentuk generasi Qur'ani</p>
          <div class="hcard-badges">
            <span class="hbadge">6 Juz</span>
            <span class="hbadge">Metode Talaqqi</span>
            <span class="hbadge">Mutqin</span>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="scroll-hint">
    <span>Scroll</span>
    <i class="fas fa-chevron-down"></i>
  </div>
</section>


<!-- ═══════════════════════════════════════
     SAMBUTAN
═══════════════════════════════════════ -->
<section class="sambutan">
  <div class="sambutan-inner">
    <!-- Visual kiri -->
    <div class="sambutan-visual reveal">
      <div class="sambutan-photo">
        <span class="photo-placeholder"><i class="fa-solid fa-user-tie" style="color: rgb(255, 255, 255);"></i></span>
      </div>
      <div class="sambutan-tag">
        Sejak <span>2021</span>
      </div>
    </div>

    <!-- Teks -->
    <div class="sambutan-text reveal">
      <div class="sec-label"><i class="fas fa-quote-left"></i> Sambutan Kepala Sekolah</div>
      <h2 class="sec-title">Membangun Generasi <span class="gold">Qur'ani</span> yang Unggul</h2>
      <blockquote>
        "Assalamu'alaikum Warahmatullahi Wabarakatuh."
      </blockquote>
      <p>HR.RAUF ISLAMIC SCHOOL berkomitmen mencetak generasi yang tidak hanya cerdas secara akademik, tetapi juga memiliki akhlak mulia dan nilai-nilai Islami yang kuat.</p>
      <p>Dengan dukungan tenaga pendidik profesional dan fasilitas yang memadai, kami terus berupaya menciptakan lingkungan belajar yang inspiratif dan menyenangkan bagi seluruh siswa.</p>
      <div class="profil-card">
        <div class="profil-avatar"><i class="fa-solid fa-user-tie" style="color: rgb(255, 255, 255);"></i></div>
        <div>
          <strong>Akhmad Saleh N.A, S.Pd.I</strong>
          <span>Kepala Sekolah</span>
        </div>
      </div>
    </div>
  </div>
</section>


<!-- ═══════════════════════════════════════
     KEUNGGULAN
═══════════════════════════════════════ -->
<section class="keunggulan">
  <div style="max-width:1200px;margin:0 auto;">
    <div class="sec-head center reveal">
      <div class="sec-label"><i class="fas fa-medal"></i> Mengapa Kami</div>
      <h2 class="sec-title" style="color:#fff;">Keunggulan <span class="gold">Kami</span></h2>
      <p class="sec-sub" style="color:rgba(255,255,255,.55);"> HR.RAUF ISLAMIC SHCOOL berkomitmen memberikan pendidikan terbaik dengan pendekatan holistik Islami.</p>
    </div>
    <div class="kung-grid">
      <?php
      $kards = [
        ['<i class="fa-solid fa-book-quran" style="color: rgb(243, 244, 245);"></i>','Kurikulum Terpadu',  'Menggabungkan kurikulum nasional dengan nilai-nilai Islam yang komprehensif'],
        ['<i class="fa-solid fa-person-chalkboard" style="color: rgb(255, 255, 255);"></i>','Guru Berkualitas',    'Tenaga pengajar bersertifikat, profesional, dan berdedikasi tinggi'],
        ['<i class="fa-solid fa-award" style="color: rgb(255, 255, 255);"></i>','Prestasi Gemilang',  'Raih berbagai penghargaan akademik dan non-akademik tingkat kota & nasional'],
        ['<i class="fa-solid fa-star-and-crescent" style="color: rgb(255, 255, 255);"></i>','Karakter Islami',    'Membentuk siswa berakhlak mulia, bertaqwa, dan cinta Al-Quran'],
      ];
      foreach ($kards as $i => $k):
      ?>
      <div class="kung-card reveal" style="transition-delay:<?= $i*0.1 ?>s;">
        <div class="kung-num">0<?= $i+1 ?></div>
        <div class="kung-icon"><?= $k[0] ?></div>
        <h3><?= $k[1] ?></h3>
        <p><?= $k[2] ?></p>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>


<!-- ═══════════════════════════════════════
     BERITA
═══════════════════════════════════════ -->
<section class="berita-sec">
  <div class="sec-head reveal" style="max-width:1200px;margin:0 auto 44px;">
    <div class="sec-label"><i class="fas fa-newspaper"></i> Terkini</div>
    <div style="display:flex;justify-content:space-between;align-items:flex-end;flex-wrap:wrap;gap:16px;">
      <div>
        <h2 class="sec-title">Highlight <span class="gold">Berita</span></h2>
        <p class="sec-sub">Informasi terbaru seputar kegiatan dan pencapaian sekolah kami.</p>
      </div>
      <a href="berita.php" style="font-size:13px;font-weight:700;color:var(--primary);text-decoration:none;white-space:nowrap;">
        Lihat Semua <i class="fas fa-arrow-right"></i>
      </a>
    </div>
  </div>

  <?php
  $limit = 4;
  $page  = isset($_GET['page']) ? (int)$_GET['page'] : 1;
  $start = ($page - 1) * $limit;
  $berita = mysqli_query($connect,
    "SELECT * FROM berita WHERE status='publish' ORDER BY id DESC LIMIT $start,$limit");
  $rows = [];
  while ($r = mysqli_fetch_assoc($berita)) $rows[] = $r;
  ?>

  <div class="berita-grid reveal">

    <!-- Featured (row 0) -->
    <?php if (!empty($rows)): $feat = $rows[0]; ?>
    <div class="berita-featured">
      <div class="bf-img">
        <img src="uploads/berita/<?= htmlspecialchars($feat['gambar']) ?>" alt="<?= htmlspecialchars($feat['judul']) ?>"
             onerror="this.style.background='linear-gradient(135deg,#0e5aad,#0a4080)';this.style.display='block';">
        <span class="bf-tag">Utama</span>
      </div>
      <div class="bf-body">
        <h3><?= htmlspecialchars($feat['judul']) ?></h3>
        <p><?= substr(strip_tags($feat['isi']), 0, 180) ?>…</p>
        <div class="bf-footer">
          <span class="bf-date">
            <i class="fas fa-calendar-alt"></i>
            <?= date('d M Y', strtotime($feat['created_at'] ?? 'now')) ?>
          </span>
          <a href="berita-detail.php?id=<?= $feat['id'] ?>" class="read-more">
            Baca Selengkapnya <i class="fas fa-arrow-right"></i>
          </a>
        </div>
      </div>
    </div>
    <?php endif; ?>

    <!-- Side list (rows 1–3) -->
    <div class="berita-side">
      <?php for ($i = 1; $i < count($rows); $i++):
        $r = $rows[$i]; ?>
      <a class="bcard-sm" href="berita-detail.php?id=<?= $r['id'] ?>" style="text-decoration:none;">
        <div class="bcard-sm-img">
          <img src="uploads/berita/<?= htmlspecialchars($r['gambar']) ?>" alt="<?= htmlspecialchars($r['judul']) ?>"
               onerror="this.parentNode.style.background='linear-gradient(135deg,#0e5aad,#0a4080)';">
        </div>
        <div class="bcard-sm-body">
          <h4><?= htmlspecialchars($r['judul']) ?></h4>
          <span><i class="fas fa-calendar-alt" style="font-size:10px;margin-right:4px;"></i>
            <?= date('d M Y', strtotime($r['created_at'] ?? 'now')) ?></span>
        </div>
      </a>
      <?php endfor; ?>
    </div>

  </div>

  <!-- Pagination -->
  <?php
  $total_data = mysqli_num_rows(mysqli_query($connect, "SELECT id FROM berita WHERE status='publish'"));
  $total_page = ceil($total_data / $limit);
  if ($total_page > 1):
  ?>
  <div class="pagination reveal">
    <?php for ($i = 1; $i <= $total_page; $i++): ?>
    <a href="?page=<?= $i ?>" class="<?= $i == $page ? 'active' : '' ?>"><?= $i ?></a>
    <?php endfor; ?>
  </div>
  <?php endif; ?>
</section>


<!-- ═══════════════════════════════════════
     ABOUT
═══════════════════════════════════════ -->
<section class="about-sec">
  <div class="about-inner">
    <!-- Visual -->
    <div class="about-visual reveal">
      <div class="about-bg-card"><i class="fa-solid fa-building" style="color: rgb(255, 255, 255);"></i></div>
      <div class="about-stat-float">
        <div class="asf-icon"><i class="fas fa-user-graduate"></i></div>
        <div>
          <div class="asf-num">0</div>
          <div class="asf-lbl">belum Memiliki Alumni</div>
        </div>
      </div>
    </div>

    <!-- Text -->
    <div class="reveal">
      <div class="sec-label"><i class="fas fa-school"></i> Tentang Kami</div>
      <h2 class="sec-title">Pendidikan Berkualitas dengan <span class="gold">Nilai Islami</span></h2>
      <p class="sec-sub">HR.RAUF ISLAMIC SCHOOL telah berdiri sejak 2021 yang ingin mencetak generasi sukses.</p>

      <div class="about-pillars">
        <?php
        $pillars = [
          ['fas fa-book-open',  'Kurikulum Terintegrasi',   'Memadukan kurikulum nasional dengan pendidikan agama Islam secara holistik.'],
          ['fas fa-mosque',     'Lingkungan Islami',         'Suasana belajar yang kondusif, Islami, dan penuh nilai-nilai kebaikan.'],
          ['fas fa-trophy',     'Fasilitas Modern',          'Dilengkapi fasilitas belajar modern untuk mendukung potensi siswa maksimal.'],
        ];
        foreach ($pillars as $p):
        ?>
        <div class="pillar">
          <div class="pillar-icon"><i class="<?= $p[0] ?>"></i></div>
          <div>
            <h4><?= $p[1] ?></h4>
            <p><?= $p[2] ?></p>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
      <a href="tentang.php" class="btn-about">
        <i class="fas fa-arrow-right"></i> Pelajari Lebih Lanjut
      </a>
    </div>
  </div>
</section>


<!-- ═══════════════════════════════════════
     CTA
═══════════════════════════════════════ -->
<section class="cta-sec">
  <div class="cta-inner reveal">
    <h2>Bergabunglah dengan Keluarga Besar HR.RAUF</h2>
    <p>Daftarkan putra-putri Anda di HR.RAUF ISLAMIC SCHOOL dan berikan mereka pendidikan terbaik untuk masa depan yang gemilang dan penuh berkah.</p>
    <div class="cta-btns">
      <a href="info-pendaftaran.php" class="cta-btn-main">
        <i class="fas fa-user-plus"></i> Info Pendaftaran
      </a>
      <a href="kontak.php" class="cta-btn-ghost">
        <i class="fas fa-headset"></i> Hubungi Kami
      </a>
    </div>
  </div>
</section>


<?php include 'includes/footer.php'; ?>

<script>
// Scroll reveal
const revealEls = document.querySelectorAll('.reveal');
const io = new IntersectionObserver((entries) => {
  entries.forEach(e => {
    if (e.isIntersecting) { e.target.classList.add('visible'); io.unobserve(e.target); }
  });
}, { threshold: 0.12 });
revealEls.forEach(el => io.observe(el));
</script>

</body>
</html>
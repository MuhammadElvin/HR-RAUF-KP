<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Profil - HR.RAUF ISLAMIC SCHOOL</title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="style.css">
  <link rel="icon" type="image/png" href="hr rauf.png">
  <style>
    :root {
      --primary:      #0e5aad;
      --primary-dark: #0a4080;
      --primary-mid:  #1a72d4;
      --primary-pale: #e8f1fb;
      --green:        #1cdb12;
      --green-light:  #dffedc;
      --gold:         #c9921a;
      --gold-light:   #fef3dc;
      --dark:         #0c1a2e;
      --text:         #2d3a4a;
      --muted:        #6b7b8d;
      --bg:           #f6f8fb;
      --white:        #ffffff;
      --radius:       16px;
      --shadow:       0 8px 32px rgba(14,90,173,.10);
      --shadow-lg:    0 20px 60px rgba(0,0,0,.18);
    }

    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    html { scroll-behavior: smooth; }
    body { font-family: 'Plus Jakarta Sans', sans-serif; background: var(--bg); color: var(--text); overflow-x: hidden; }

    .wrap { max-width: 1200px; margin: 0 auto; padding: 0 28px; }

    .sec-label {
      display: inline-flex; align-items: center; gap: 7px;
      font-size: 11px; font-weight: 700; letter-spacing: 1.5px; text-transform: uppercase;
      color: var(--primary); background: var(--primary-pale);
      padding: 5px 14px; border-radius: 50px; border-left: 3px solid var(--primary);
      margin-bottom: 12px;
    }
    .sec-title {
      font-family: 'Playfair Display', serif;
      font-size: clamp(28px, 3.8vw, 42px);
      font-weight: 700; color: var(--dark); line-height: 1.2;
    }
    .reveal { opacity: 0; transform: translateY(22px); transition: opacity .6s ease, transform .6s ease; }
    .reveal.on { opacity: 1; transform: none; }

    /* ── HERO ─────────────────────────────────────────── */
    .profil-hero {
      background: linear-gradient(120deg, #0a3366 0%, #0e5aad 50%, #1a72d4 100%);
      padding: 110px 28px 70px; margin-top: 70px;
      position: relative; overflow: hidden;
    }
    .profil-hero::before {
      content: ''; position: absolute; inset: 0;
      background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='%23ffffff' fill-opacity='0.03'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/svg%3E");
    }
    .profil-hero::after {
      content: ''; position: absolute; bottom: -120px; right: -120px;
      width: 480px; height: 480px; border-radius: 50%;
      background: radial-gradient(circle, rgba(201,146,42,.18) 0%, transparent 68%);
    }
    .hero-inner {
      position: relative; z-index: 1; max-width: 1200px; margin: 0 auto;
      display: grid; grid-template-columns: 1fr auto; align-items: center; gap: 40px;
    }
    .hero-eyebrow {
      display: inline-flex; align-items: center; gap: 8px;
      background: rgba(8,81,4,.2); border: 1px solid rgba(28,212,25,.4);
      border-radius: 50px; padding: 6px 16px;
      font-size: 11px; font-weight: 700; color: #1cdb12;
      letter-spacing: 1.2px; text-transform: uppercase; margin-bottom: 18px;
    }
    .profil-hero h1 {
      font-family: 'Playfair Display', serif;
      font-size: clamp(32px, 4.5vw, 52px); font-weight: 900;
      color: #fff; line-height: 1.15; margin-bottom: 14px;
    }
    .profil-hero h1 span { color: #1cdb12; }
    .profil-hero p { font-size: 15px; color: rgba(255,255,255,.75); line-height: 1.8; max-width: 500px; }

    .hero-stats-stack { display: flex; flex-direction: column; gap: 12px; flex-shrink: 0; }
    .hstat-card {
      background: rgba(255,255,255,.12); border: 1px solid rgba(255,255,255,.18);
      border-radius: 14px; padding: 16px 22px;
      display: flex; align-items: center; gap: 14px;
      backdrop-filter: blur(8px); min-width: 200px;
    }
    .hstat-icon {
      width: 40px; height: 40px; border-radius: 10px;
      background: rgba(255,255,255,.15);
      display: flex; align-items: center; justify-content: center;
      font-size: 18px; flex-shrink: 0;
    }
    .hstat-num { font-family: 'Playfair Display',serif; font-size: 22px; font-weight: 900; color: #fff; line-height: 1; }
    .hstat-lbl { font-size: 11px; color: rgba(255,255,255,.6); margin-top: 2px; }

    /* ── VISI MISI TUJUAN ─────────────────────────────── */
    .vmt-sec { padding: 80px 0; }
    .vmt-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px; margin-top: 44px; }

    .vmt-card {
      background: var(--white); border-radius: var(--radius);
      padding: 32px 28px; box-shadow: var(--shadow);
      border-top: 4px solid transparent;
      transition: transform .3s, box-shadow .3s;
      position: relative; overflow: hidden;
    }
    .vmt-card::before {
      content: ''; position: absolute; top: 0; left: 0; right: 0; height: 4px;
    }
    .vmt-card.visi::before   { background: linear-gradient(90deg, var(--primary), var(--primary-mid)); }
    .vmt-card.misi::before   { background: linear-gradient(90deg, #16a34a, #22c55e); }
    .vmt-card.tujuan::before { background: linear-gradient(90deg, var(--gold), #f59e0b); }
    .vmt-card:hover { transform: translateY(-6px); box-shadow: var(--shadow-lg); }

    .vmt-icon {
      width: 52px; height: 52px; border-radius: 14px;
      display: flex; align-items: center; justify-content: center;
      font-size: 22px; margin-bottom: 18px;
    }
    .vmt-card.visi   .vmt-icon { background: var(--primary-pale); color: var(--primary); }
    .vmt-card.misi   .vmt-icon { background: #dcfce7; color: #16a34a; }
    .vmt-card.tujuan .vmt-icon { background: var(--gold-light); color: var(--gold); }

    .vmt-card h2 {
      font-family: 'Playfair Display', serif;
      font-size: 22px; font-weight: 700;
      color: var(--dark); margin-bottom: 14px;
    }
    .vmt-card p, .vmt-card ul li {
      font-size: 14px; line-height: 1.8; color: var(--muted);
    }
    .vmt-card ul { padding-left: 20px; }
    .vmt-card ul li { margin-bottom: 8px; }

    /* ── SEJARAH ──────────────────────────────────────── */
    .sejarah-sec { background: var(--dark); padding: 80px 0; position: relative; overflow: hidden; }
    .sejarah-sec::before {
      content: ''; position: absolute; top: -160px; left: -160px;
      width: 400px; height: 400px; border-radius: 50%;
      background: radial-gradient(circle, rgba(14,90,173,.25) 0%, transparent 70%);
    }
    .sejarah-sec::after {
      content: ''; position: absolute; bottom: -100px; right: -100px;
      width: 300px; height: 300px; border-radius: 50%;
      background: radial-gradient(circle, rgba(201,146,42,.15) 0%, transparent 70%);
    }
    .sejarah-sec .sec-label { background: rgba(201,146,42,.15); color: var(--gold); border-color: var(--gold); }
    .sejarah-sec .sec-title { color: #fff; }
    .sejarah-inner {
      position: relative; z-index: 1;
      display: grid; grid-template-columns: 1fr 1fr; gap: 64px; align-items: center;
    }
    .sejarah-text p {
      font-size: 14px; color: rgba(255,255,255,.65); line-height: 1.9;
      margin-bottom: 18px;
    }
    .sejarah-milestones { display: flex; flex-direction: column; gap: 0; }
    .milestone {
      display: flex; gap: 20px; align-items: flex-start;
      padding: 20px 0; border-bottom: 1px solid rgba(255,255,255,.08);
    }
    .milestone:last-child { border-bottom: none; }
    .ms-year {
      font-family: 'Playfair Display', serif;
      font-size: 13px; font-weight: 700; color: var(--gold);
      background: rgba(201,146,42,.15); border: 1px solid rgba(201,146,42,.3);
      border-radius: 8px; padding: 6px 10px; white-space: nowrap; flex-shrink: 0;
      min-width: 60px; text-align: center;
    }
    .ms-body h4 { font-size: 14px; font-weight: 700; color: #fff; margin-bottom: 4px; }
    .ms-body p  { font-size: 13px; color: rgba(255,255,255,.5); line-height: 1.6; }

    /* ── FASILITAS ────────────────────────────────────── */
    .fasilitas-sec { padding: 80px 0; }
    .fas-grid {
      display: grid; grid-template-columns: repeat(4, 1fr);
      gap: 20px; margin-top: 44px;
    }
    .fas-card {
      background: var(--white); border-radius: var(--radius);
      padding: 28px 22px; box-shadow: var(--shadow);
      text-align: center;
      transition: transform .3s, box-shadow .3s;
      border: 1.5px solid transparent;
    }
    .fas-card:hover {
      transform: translateY(-6px);
      box-shadow: var(--shadow-lg);
      border-color: var(--primary-pale);
    }
    .fas-icon {
      width: 64px; height: 64px; border-radius: 18px;
      background: var(--primary-pale);
      display: flex; align-items: center; justify-content: center;
      margin: 0 auto 16px;
    }
    .fas-icon svg { fill: var(--primary); }
    .fas-card h3 { font-size: 15px; font-weight: 700; color: var(--dark); margin-bottom: 8px; }
    .fas-card p  { font-size: 13px; color: var(--muted); line-height: 1.7; }

    /* ── GURU ─────────────────────────────────────────── */
    .guru-sec { background: var(--bg); padding: 80px 0 100px; }
    .guru-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
      gap: 24px; margin-top: 44px;
    }
    .guru-card {
      background: var(--white); border-radius: var(--radius);
      overflow: hidden; box-shadow: var(--shadow);
      transition: transform .3s, box-shadow .3s;
    }
    .guru-card:hover { transform: translateY(-6px); box-shadow: var(--shadow-lg); }
    .guru-photo {
      width: 100%; height: 220px; object-fit: cover; display: block;
      transition: transform .5s ease;
    }
    .guru-card:hover .guru-photo { transform: scale(1.05); }
    .guru-photo-wrap { overflow: hidden; }
    .guru-placeholder {
      width: 100%; height: 220px; background: var(--primary-pale);
      display: flex; align-items: center; justify-content: center;
      color: var(--primary); font-size: 56px;
    }
    .guru-info { padding: 18px 20px; }
    .guru-info h3 { font-size: 15px; font-weight: 700; color: var(--dark); margin-bottom: 4px; }
    .guru-info span {
      font-size: 12px; color: var(--primary);
      background: var(--primary-pale); padding: 3px 10px; border-radius: 20px;
      display: inline-block;
    }

    .empty-guru { grid-column: 1/-1; text-align: center; padding: 60px 0; color: var(--muted); }
    .empty-guru i { font-size: 48px; opacity: .2; display: block; margin-bottom: 14px; }

    /* ── RESPONSIVE ───────────────────────────────────── */
    @media (max-width: 1024px) {
      .hero-stats-stack { display: none; }
      .hero-inner { grid-template-columns: 1fr; }
      .vmt-grid   { grid-template-columns: 1fr; }
      .sejarah-inner { grid-template-columns: 1fr; gap: 40px; }
      .fas-grid   { grid-template-columns: repeat(2, 1fr); }
    }
    @media (max-width: 640px) {
      .profil-hero  { padding-left: 16px; padding-right: 16px; }
      .fas-grid     { grid-template-columns: 1fr; }
      .wrap         { padding: 0 16px; }
    }
  </style>
</head>
<body>

<?php include 'includes/navbar.php'; ?>

<!-- ══ HERO ══════════════════════════════════════════════════════════ -->
<section class="profil-hero">
  <div class="hero-inner">
    <div>
      <span class="hero-eyebrow"><i class="fas fa-school"></i> Tentang Kami</span>
      <h1>Profil <span>HR.RAUF</span><br>Islamic School</h1>
      <p>Sekolah Dasar yang berikhtiar mendidik siswa menerapkan pendidikan Al Quran dan Hadits dengan pemahaman generasi terbaik dari kalangan sahabat, tabiin, dan tabiut tabiin.</p>
    </div>
    <div class="hero-stats-stack">
      <div class="hstat-card">
        <div class="hstat-icon"><i class="fas fa-calendar-alt" style="color:#fff;"></i></div>
        <div><div class="hstat-num">2005</div><div class="hstat-lbl">Tahun Berdiri</div></div>
      </div>
      <div class="hstat-card">
        <div class="hstat-icon"><i class="fas fa-user-graduate" style="color:#fff;"></i></div>
        <div><div class="hstat-num">500+</div><div class="hstat-lbl">Alumni</div></div>
      </div>
      <div class="hstat-card">
        <div class="hstat-icon"><i class="fas fa-chalkboard-teacher" style="color:#fff;"></i></div>
        <div><div class="hstat-num">20+</div><div class="hstat-lbl">Tenaga Pengajar</div></div>
      </div>
    </div>
  </div>
</section>

<!-- ══ VISI MISI TUJUAN ══════════════════════════════════════════════ -->
<section class="vmt-sec">
  <div class="wrap">
    <div class="reveal">
      <div class="sec-label"><i class="fas fa-star"></i> Identitas Sekolah</div>
      <h2 class="sec-title">Visi, Misi & Tujuan</h2>
    </div>
    <div class="vmt-grid">
      <div class="vmt-card visi reveal" style="transition-delay:.1s">
        <div class="vmt-icon"><i class="fas fa-eye"></i></div>
        <h2>Visi</h2>
        <p>"Berkembang, Berprestasi, Dan Berakhlaq Mulia Berlandaskan Al Quran Dan Sunnah Dengan Pemahaman Salaful Ummah."</p>
      </div>
      <div class="vmt-card misi reveal" style="transition-delay:.2s">
        <div class="vmt-icon"><i class="fas fa-bullseye"></i></div>
        <h2>Misi</h2>
        <ul>
          <li>Melaksanakan pembelajaran efektif untuk mencetak generasi penghafal Al Quran</li>
          <li>Mencetak generasi yang berakidah lurus</li>
          <li>Memberikan tuntunan berperilaku agamis dan berakhlak mulia sesuai Al Quran dan Sunnah</li>
          <li>Melaksanakan program tambahan untuk meningkatkan kemampuan siswa</li>
          <li>Meningkatkan kreativitas melalui pelatihan seni dan teknologi</li>
        </ul>
      </div>
      <div class="vmt-card tujuan reveal" style="transition-delay:.3s">
        <div class="vmt-icon"><i class="fas fa-flag"></i></div>
        <h2>Tujuan</h2>
        <p>"Mengembangkan, meningkatkan, membentuk serta mengarahkan potensi peserta didik berupa kecerdasan, pengetahuan, kepribadian, akhlak mulia, minat, bakat, dan ketrampilan berlandaskan Iman dan Takwa."</p>
      </div>
    </div>
  </div>
</section>

<!-- ══ SEJARAH ════════════════════════════════════════════════════════ -->
<section class="sejarah-sec">
  <div class="wrap">
    <div class="sejarah-inner">
      <div class="sejarah-text reveal">
        <div class="sec-label"><i class="fas fa-history"></i> Perjalanan Kami</div>
        <h2 class="sec-title" style="color:#fff;margin-bottom:24px;">Sejarah <span style="color:var(--gold);">Sekolah</span></h2>
        <p>HR.RAUF ISLAMIC SCHOOL berawal dari sebuah mimpi untuk menciptakan lembaga pendidikan Islam yang tidak hanya unggul dalam akademik, tetapi juga dalam pembentukan karakter Islami.</p>
        <p>Pada tahun 2021, di atas lahan seluas 350 M², didirikan sebuah bangunan sederhana dengan 3 ruang kelas. Para pendiri memiliki visi kuat memberikan pendidikan berkualitas yang terjangkau bagi masyarakat sekitar.</p>
        <p>Dengan 20 siswa pertama dan 8 tenaga pengajar, perjalanan panjang dimulai dengan penuh semangat dan dedikasi. Melalui kerja keras dan dukungan masyarakat, sekolah terus berkembang meraih pencapaian gemilang.</p>
      </div>
      <div class="sejarah-milestones reveal" style="transition-delay:.2s">
        <div class="milestone">
          <div class="ms-year">2021</div>
          <div class="ms-body">
            <h4>Pendirian Sekolah</h4>
            <p>3 ruang kelas, 20 siswa, 8 guru. Awal perjalanan penuh semangat.</p>
          </div>
        </div>
        <div class="milestone">
          <div class="ms-year">2022</div>
          <div class="ms-body">
            <h4>Pengembangan Fasilitas</h4>
            <p>Peningkatan gedung, perpustakaan, dan lapangan olahraga.</p>
          </div>
        </div>
        <div class="milestone">
          <div class="ms-year">2024</div>
          <div class="ms-body">
            <h4>Program Tahfidz Resmi</h4>
            <p>Program tahfidz Al-Quran menjadi unggulan dan ditetapkan secara formal.</p>
          </div>
        </div>
        <div class="milestone">
          <div class="ms-year">2026</div>
          <div class="ms-body">
            <h4>Digitalisasi Pendidikan</h4>
            <p>Transformasi digital, sistem pembelajaran modern, dan pendaftaran online.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ══ FASILITAS ══════════════════════════════════════════════════════ -->
<section class="fasilitas-sec">
  <div class="wrap">
    <div class="reveal" style="text-align:center;">
      <div class="sec-label"><i class="fas fa-building"></i> Infrastruktur</div>
      <h2 class="sec-title">Fasilitas Sekolah</h2>
      <p style="color:var(--muted);font-size:14px;margin-top:10px;">Kami menyediakan fasilitas terbaik untuk mendukung kegiatan belajar siswa</p>
    </div>
    <div class="fas-grid">
      <div class="fas-card reveal" style="transition-delay:.05s">
        <div class="fas-icon">
          <svg viewBox="0 0 122.88 118.79" width="32" height="32" xmlns="http://www.w3.org/2000/svg"><path d="M83.47,33.56h30.23h4.57c0.03,0,0.07,0,0.11-0.01L100.8,5.56c-0.13-0.2-0.29-0.49-0.44-0.77l0,0l-0.04-0.08 c-0.09-0.18-0.15-0.36-0.18-0.55H22.7c-0.17,0,0,0.3-0.18,0.63c-0.14,0.25-0.28,0.5-0.45,0.77L4.5,33.55 c0.04,0.01,0.08,0.01,0.11,0.01h4.57H83.47L83.47,33.56z M45.46,50.83h31.97v17.12H45.46V50.83L45.46,50.83z M53.72,96.04 c0.89,0,1.61,0.72,1.61,1.61c0,0.89-0.72,1.61-1.61,1.61c-0.89,0-1.61-0.72-1.61-1.61C52.11,96.76,52.83,96.04,53.72,96.04 L53.72,96.04z M54.05,75.26h14.79c2.46,0,4.7,1.01,6.32,2.63s2.63,3.86,2.63,6.32v30.42h33.83V37.72H11.26v76.91h33.83V84.21 c0-2.46,1.01-4.7,2.63-6.32C49.34,76.27,51.58,75.26,54.05,75.26L54.05,75.26z M68.83,79.41H54.05c-1.32,0-2.52,0.54-3.39,1.41 c-0.87,0.87-1.41,2.07-1.41,3.39v30.42h24.38V84.21c0-1.32-0.54-2.52-1.41-3.39C71.35,79.95,70.15,79.41,68.83,79.41L68.83,79.41z M88.18,79.66h14.81c1.15,0,2.08,0.93,2.08,2.08v17.12c0,1.15-0.93,2.08-2.08,2.08H88.18c-1.15,0-2.08-0.93-2.08-2.08V81.74 C86.1,80.59,87.03,79.66,88.18,79.66L88.18,79.66z M100.91,83.82H90.26v12.96h10.66V83.82L100.91,83.82z M88.18,48.76h14.81 c1.15,0,2.08,0.93,2.08,2.08v17.12c0,1.15-0.93,2.08-2.08,2.08H88.18c-1.15,0-2.08-0.93-2.08-2.08V50.83 C86.1,49.69,87.03,48.76,88.18,48.76L88.18,48.76z M100.91,52.91H90.26v12.96h10.66V52.91L100.91,52.91z M19.89,79.66H34.7 c1.15,0,2.08,0.93,2.08,2.08v17.12c0,1.15-0.93,2.08-2.08,2.08H19.89c-1.15,0-2.08-0.93-2.08-2.08V81.74 C17.81,80.59,18.74,79.66,19.89,79.66L19.89,79.66z M32.62,83.82H21.97v12.96h10.66V83.82L32.62,83.82z M19.89,48.76H34.7 c1.15,0,2.08,0.93,2.08,2.08v17.12c0,1.15-0.93,2.08-2.08,2.08H19.89c-1.15,0-2.08-0.93-2.08-2.08V50.83 C17.81,49.69,18.74,48.76,19.89,48.76L19.89,48.76z M32.62,52.91H21.97v12.96h10.66V52.91L32.62,52.91z M115.78,37.72v78.99 c0,1.15-0.93,2.08-2.08,2.08H75.71H47.17H9.18c-1.15,0-2.08-0.93-2.08-2.08V37.72H4.61c-0.89,0-1.87-0.32-2.66-0.81 c-0.48-0.3-0.92-0.69-1.25-1.13C0.26,35.19,0,34.51,0,33.79c0-0.55,0.15-1.1,0.48-1.63L18.57,3.35c0.11-0.17,0.22-0.38,0.33-0.58 C19.71,1.32,20.44,0,22.7,0h77.47c2.26,0,2.99,1.32,3.8,2.78v0.01c0.09,0.16,0.18,0.33,0.33,0.57l18.09,28.81 c0.33,0.53,0.48,1.08,0.48,1.63c0,0.73-0.26,1.4-0.7,1.99c-0.29,0.39-0.68,0.75-1.11,1.04l-0.14,0.1c-0.79,0.5-1.77,0.81-2.66,0.81 H115.78L115.78,37.72z"/></svg>
        </div>
        <h3>Ruang Kelas Nyaman</h3>
        <p>Dilengkapi AC dan fasilitas belajar modern yang mendukung konsentrasi siswa.</p>
      </div>
      <div class="fas-card reveal" style="transition-delay:.1s">
        <div class="fas-icon">
          <svg viewBox="0 0 122.88 101.37" width="32" height="32" xmlns="http://www.w3.org/2000/svg"><path d="M12.64,77.27l0.31-54.92h-6.2v69.88c8.52-2.2,17.07-3.6,25.68-3.66c7.95-0.05,15.9,1.06,23.87,3.76 c-4.95-4.01-10.47-6.96-16.36-8.88c-7.42-2.42-15.44-3.22-23.66-2.52c-1.86,0.15-3.48-1.23-3.64-3.08 C12.62,77.65,12.62,77.46,12.64,77.27L12.64,77.27z M103.62,19.48c-0.02-0.16-0.04-0.33-0.04-0.51c0-0.17,0.01-0.34,0.04-0.51V7.34 c-7.8-0.74-15.84,0.12-22.86,2.78c-6.56,2.49-12.22,6.58-15.9,12.44V85.9c5.72-3.82,11.57-6.96,17.58-9.1 c6.85-2.44,13.89-3.6,21.18-3.02V19.48L103.62,19.48z M110.37,15.6h9.14c1.86,0,3.37,1.51,3.37,3.37v77.66 c0,1.86-1.51,3.37-3.37,3.37c-0.38,0-0.75-0.06-1.09-0.18c-9.4-2.69-18.74-4.48-27.99-4.54c-9.02-0.06-18.03,1.53-27.08,5.52 c-0.56,0.37-1.23,0.57-1.92,0.56c-0.68,0.01-1.35-0.19-1.92-0.56c-9.04-4-18.06-5.58-27.08-5.52c-9.25,0.06-18.58,1.85-27.99,4.54 c-0.34,0.12-0.71,0.18-1.09,0.18C1.51,100.01,0,98.5,0,96.64V18.97c0-1.86,1.51-3.37,3.37-3.37h9.61l0.06-11.26 c0.01-1.62,1.15-2.96,2.68-3.28l0,0c8.87-1.85,19.65-1.39,29.1,2.23c6.53,2.5,12.46,6.49,16.79,12.25 c4.37-5.37,10.21-9.23,16.78-11.72c8.98-3.41,19.34-4.23,29.09-2.8c1.68,0.24,2.88,1.69,2.88,3.33h0V15.6L110.37,15.6z M68.13,91.82c7.45-2.34,14.89-3.3,22.33-3.26c8.61,0.05,17.16,1.46,25.68,3.66V22.35h-5.77v55.22c0,1.86-1.51,3.37-3.37,3.37 c-0.27,0-0.53-0.03-0.78-0.09c-7.38-1.16-14.53-0.2-21.51,2.29C79.09,85.15,73.57,88.15,68.13,91.82L68.13,91.82z M58.12,85.25 V22.46c-3.53-6.23-9.24-10.4-15.69-12.87c-7.31-2.8-15.52-3.43-22.68-2.41l-0.38,66.81c7.81-0.28,15.45,0.71,22.64,3.06 C47.73,78.91,53.15,81.64,58.12,85.25L58.12,85.25z"/></svg>
        </div>
        <h3>Perpustakaan</h3>
        <p>Koleksi buku lengkap dan ruang baca nyaman untuk mendukung literasi siswa.</p>
      </div>
      <div class="fas-card reveal" style="transition-delay:.15s">
        <div class="fas-icon">
          <svg viewBox="0 0 122.88 121.18" width="32" height="32" xmlns="http://www.w3.org/2000/svg"><path d="M83.42,75.18H39.63c-0.23,0-0.44-0.05-0.63-0.13H26.36v42.99H50.1v-16.8c0-2.57,1.05-4.91,2.75-6.61 c1.69-1.69,4.03-2.75,6.61-2.75h4.1c2.57,0,4.91,1.05,6.61,2.75c1.7,1.7,2.75,4.03,2.75,6.61v16.8h22.85V75.05H84.03 C83.84,75.13,83.63,75.17,83.42,75.18L83.42,75.18L83.42,75.18z M11.49,38.49h7.26v5.73h-7.26V38.49L11.49,38.49z M104.13,38.49 h7.26v5.73h-7.26V38.49L104.13,38.49z M68.4,22.97c0.04,0.76,0.05,1.25,0.03,1.47c-0.09,1.04-0.4,2.02-0.93,2.93 c-0.98,1.69-2.4,2.78-4.28,3.29c-0.13,0.03-0.26,0.06-0.38,0.09v4.93c0.03,0.05,0.06,0.1,0.09,0.16 c2.69,4.59,7.27,7.99,11.66,11.25c8.48,6.3,16.31,12.11,11.28,24.81h9.88V58.74L92.7,47.31c-0.22-0.84,0.27-1.69,1.11-1.92 c0.14-0.04,0.27-0.05,0.4-0.05v0h2.03v-10.1c0-0.23,0.05-0.44,0.13-0.63l9.37-28.2V1.57c0-0.87,0.7-1.57,1.57-1.57 c0.87,0,1.57,0.7,1.57,1.57v3.91c0.03,0.06,0.05,0.12,0.07,0.18l0,0l9.83,29.08c0.05,0.16,0.08,0.33,0.08,0.5h0v10.1h2.44 c0.87,0,1.57,0.7,1.57,1.57c0,0.23-0.05,0.44-0.13,0.64l-3.74,11.24v60.83c0,0.87-0.7,1.57-1.57,1.57H97.49h-0.16H71.34H51.67 H24.79h-0.32H4.69c-0.87,0-1.57-0.7-1.57-1.57V58.74L0.05,47.31c-0.22-0.84,0.27-1.69,1.11-1.92c0.14-0.04,0.27-0.05,0.4-0.05v0 H3.6v-10.1c0-0.23,0.05-0.44,0.13-0.63l9.37-28.2V1.57C13.1,0.7,13.8,0,14.67,0s1.57,0.7,1.57,1.57v3.91 c0.03,0.06,0.05,0.12,0.07,0.18l0,0l9.83,29.08c0.06,0.16,0.08,0.33,0.08,0.5h0v10.1h2.44c0.87,0,1.57,0.7,1.57,1.57 c0,0.23-0.05,0.44-0.13,0.64l-3.74,11.24v13.13h10.74c-5.54-13.15,2.95-19.26,11.75-25.58c4.39-3.16,8.87-6.38,11.32-10.56 c0.02-0.03,0.03-0.05,0.05-0.08v-4.86c-0.8-0.14-1.59-0.43-2.35-0.87c-1.7-0.98-2.8-2.41-3.29-4.29c-0.49-1.88-0.25-3.68,0.74-5.39 c0.73-1.26,1.84-2.24,3.33-2.93c-1.81,2.05-3.03,3.43-2.22,6.47c0.44,1.63,1.39,2.87,2.85,3.72c1.45,0.84,3,1.04,4.63,0.61 C66.98,27.33,67.52,25.58,68.4,22.97L68.4,22.97L68.4,22.97z M40.54,71.91h41.94c5-11.34-2.07-16.59-9.75-22.3 c-4.03-2.99-8.21-6.1-11.21-10.22c-2.82,3.72-6.86,6.62-10.83,9.48C42.7,54.6,35,60.14,40.54,71.91L40.54,71.91z"/></svg>
        </div>
        <h3>Masjid</h3>
        <p>Tempat ibadah yang luas dan bersih untuk pembentukan karakter Islami siswa.</p>
      </div>
      <div class="fas-card reveal" style="transition-delay:.2s">
        <div class="fas-icon">
          <svg viewBox="0 0 122.88 83.01" width="32" height="32" xmlns="http://www.w3.org/2000/svg"><path d="M4.54,0h56.9h56.9c1.25,0,2.39,0.51,3.21,1.33c0.82,0.82,1.33,1.96,1.33,3.21v15.47V63v15.47c0,1.25-0.51,2.39-1.33,3.21 c-0.82,0.82-1.96,1.33-3.21,1.33h-56.9H4.54c-1.25,0-2.39-0.51-3.21-1.33C0.51,80.86,0,79.72,0,78.47V63V20.01V4.54 c0-1.25,0.51-2.39,1.33-3.21C2.15,0.51,3.29,0,4.54,0L4.54,0z M74.8,28.15c-2.94-2.94-6.84-4.91-11.19-5.41v37.53 c4.35-0.5,8.26-2.47,11.19-5.41c3.42-3.42,5.53-8.14,5.53-13.36C80.33,36.29,78.21,31.57,74.8,28.15L74.8,28.15z M59.28,22.74c-4.35,0.5-8.26,2.47-11.19,5.41c-3.42,3.42-5.53,8.14-5.53,13.36c0,5.22,2.11,9.94,5.53,13.36 c2.94,2.94,6.84,4.91,11.19,5.41V22.74L59.28,22.74z"/></svg>
        </div>
        <h3>Lapangan Olahraga</h3>
        <p>Fasilitas olahraga lengkap untuk mendukung kesehatan dan aktivitas fisik siswa.</p>
      </div>
    </div>
  </div>
</section>

<!-- ══ DAFTAR GURU ═════════════════════════════════════════════════════ -->
<section class="guru-sec">
  <div class="wrap">
    <div class="reveal" style="text-align:center;">
      <div class="sec-label"><i class="fas fa-chalkboard-teacher"></i> Tim Pengajar</div>
      <h2 class="sec-title">Daftar Guru</h2>
      <p style="color:var(--muted);font-size:14px;margin-top:10px;">Tenaga pengajar profesional dan berpengalaman</p>
    </div>
    <div class="guru-grid">
      <?php
      $dataGuru = mysqli_query($connect, "SELECT * FROM guru ORDER BY id ASC");
      $jumlahGuru = mysqli_num_rows($dataGuru);
      if ($jumlahGuru > 0):
          $i = 0;
          while ($guru = mysqli_fetch_assoc($dataGuru)):
      ?>
      <div class="guru-card reveal" style="transition-delay:<?= min($i * 0.07, 0.4) ?>s">
        <div class="guru-photo-wrap">
          <?php if ($guru['foto'] && file_exists("uploads/guru/" . $guru['foto'])): ?>
            <img class="guru-photo" src="uploads/guru/<?= htmlspecialchars($guru['foto']) ?>" alt="<?= htmlspecialchars($guru['nama']) ?>">
          <?php else: ?>
            <div class="guru-placeholder"><i class="fas fa-user"></i></div>
          <?php endif; ?>
        </div>
        <div class="guru-info">
          <h3><?= htmlspecialchars($guru['nama']) ?></h3>
          <span><?= htmlspecialchars($guru['mata_pelajaran']) ?></span>
        </div>
      </div>
      <?php $i++; endwhile; else: ?>
      <div class="empty-guru">
        <i class="fas fa-chalkboard-teacher"></i>
        <p>Data guru belum tersedia.</p>
      </div>
      <?php endif; ?>
    </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>

<script>
const revealEls = document.querySelectorAll('.reveal');
const io = new IntersectionObserver(entries => {
  entries.forEach(e => {
    if (e.isIntersecting) { e.target.classList.add('on'); io.unobserve(e.target); }
  });
}, { threshold: 0.08 });
revealEls.forEach(el => io.observe(el));
</script>
</body>
</html>

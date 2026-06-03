<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Info Pendaftaran - HR.RAUF ISLAMIC SCHOOL</title>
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
    .daftar-hero {
      background: linear-gradient(120deg, #0a3366 0%, #0e5aad 50%, #1a72d4 100%);
      padding: 110px 28px 70px; margin-top: 70px;
      position: relative; overflow: hidden;
    }
    .daftar-hero::before {
      content: ''; position: absolute; inset: 0;
      background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='%23ffffff' fill-opacity='0.03'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/svg%3E");
    }
    .daftar-hero::after {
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
    .daftar-hero h1 {
      font-family: 'Playfair Display', serif;
      font-size: clamp(32px, 4.5vw, 52px); font-weight: 900;
      color: #fff; line-height: 1.15; margin-bottom: 14px;
    }
    .daftar-hero h1 span { color: #1cdb12; }
    .daftar-hero p { font-size: 15px; color: rgba(255,255,255,.75); line-height: 1.8; max-width: 480px; }

    .hero-badge-stack { display: flex; flex-direction: column; gap: 12px; flex-shrink: 0; }
    .hbadge {
      background: rgba(255,255,255,.12); border: 1px solid rgba(255,255,255,.18);
      border-radius: 14px; padding: 14px 20px;
      display: flex; align-items: center; gap: 12px;
      backdrop-filter: blur(8px); min-width: 190px;
    }
    .hbadge-icon {
      width: 38px; height: 38px; border-radius: 10px;
      background: rgba(255,255,255,.15);
      display: flex; align-items: center; justify-content: center;
      font-size: 16px; flex-shrink: 0;
    }
    .hbadge-num  { font-family: 'Playfair Display',serif; font-size: 20px; font-weight: 900; color: #fff; line-height: 1; }
    .hbadge-lbl  { font-size: 11px; color: rgba(255,255,255,.6); margin-top: 2px; }

    /* ── ALUR PENDAFTARAN ─────────────────────────────── */
    .alur-sec { padding: 80px 0; }
    .alur-layout {
      display: grid; grid-template-columns: 1fr 1.2fr; gap: 80px;
      align-items: start; margin-top: 48px;
    }

    /* Timeline */
    .timeline { position: relative; }
    .timeline::before {
      content: ''; position: absolute; left: 22px; top: 0; bottom: 0;
      width: 2px;
      background: linear-gradient(to bottom, var(--primary) 0%, var(--primary-mid) 50%, #e8f1fb 100%);
    }
    .tl-item {
      display: flex; gap: 24px; margin-bottom: 36px;
      position: relative;
    }
    .tl-item:last-child { margin-bottom: 0; }
    .tl-dot {
      width: 46px; height: 46px; border-radius: 50%; flex-shrink: 0;
      background: var(--white); border: 3px solid var(--primary);
      display: flex; align-items: center; justify-content: center;
      font-family: 'Playfair Display', serif;
      font-size: 16px; font-weight: 900;
      color: var(--primary); z-index: 1;
      box-shadow: 0 0 0 6px var(--primary-pale);
      transition: background .3s, color .3s;
    }
    .tl-item.active .tl-dot,
    .tl-item:hover .tl-dot {
      background: var(--primary); color: #fff;
      box-shadow: 0 0 0 6px rgba(14,90,173,.15);
    }
    .tl-body {
      background: var(--white); border-radius: var(--radius);
      padding: 20px 22px; flex: 1;
      box-shadow: var(--shadow);
      border-left: 4px solid transparent;
      transition: border-color .3s, transform .3s, box-shadow .3s;
    }
    .tl-item:hover .tl-body {
      border-left-color: var(--primary);
      transform: translateX(4px);
      box-shadow: var(--shadow-lg);
    }
    .tl-body h3 {
      font-size: 15px; font-weight: 700; color: var(--dark); margin-bottom: 6px;
    }
    .tl-body p { font-size: 13px; color: var(--muted); line-height: 1.7; }
    .tl-tag {
      display: inline-block; margin-top: 10px;
      padding: 3px 10px; border-radius: 20px;
      font-size: 10px; font-weight: 700; text-transform: uppercase;
      letter-spacing: .5px;
      background: var(--primary-pale); color: var(--primary);
    }

    /* Info Panel Kanan */
    .info-panel { display: flex; flex-direction: column; gap: 20px; }

    .info-card {
      background: var(--white); border-radius: var(--radius);
      padding: 24px 26px; box-shadow: var(--shadow);
      transition: transform .3s, box-shadow .3s;
    }
    .info-card:hover { transform: translateY(-4px); box-shadow: var(--shadow-lg); }
    .info-card-head {
      display: flex; align-items: center; gap: 12px; margin-bottom: 16px;
    }
    .info-card-icon {
      width: 42px; height: 42px; border-radius: 12px;
      display: flex; align-items: center; justify-content: center;
      font-size: 18px; flex-shrink: 0;
    }
    .info-card-icon.blue   { background: var(--primary-pale); color: var(--primary); }
    .info-card-icon.green  { background: var(--green-light);  color: #16a34a; }
    .info-card-icon.gold   { background: var(--gold-light);   color: var(--gold); }
    .info-card-icon.red    { background: #fef2f2; color: #dc2626; }
    .info-card h3 { font-size: 15px; font-weight: 700; color: var(--dark); }

    .dokumen-list { list-style: none; }
    .dokumen-list li {
      display: flex; align-items: center; gap: 10px;
      padding: 8px 0; border-bottom: 1px solid #f0f4f8;
      font-size: 13px; color: var(--text);
    }
    .dokumen-list li:last-child { border-bottom: none; }
    .dokumen-list li i { color: var(--primary); font-size: 12px; flex-shrink: 0; }

    .jadwal-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
    .jadwal-item {
      background: var(--bg); border-radius: 10px; padding: 12px 14px;
    }
    .jadwal-item .j-label { font-size: 11px; color: var(--muted); font-weight: 600; text-transform: uppercase; letter-spacing: .5px; }
    .jadwal-item .j-value { font-size: 13px; font-weight: 700; color: var(--dark); margin-top: 3px; }

    .biaya-row {
      display: flex; justify-content: space-between; align-items: center;
      padding: 10px 0; border-bottom: 1px solid #f0f4f8;
      font-size: 13px;
    }
    .biaya-row:last-child { border-bottom: none; }
    .biaya-row .b-label { color: var(--muted); }
    .biaya-row .b-val   { font-weight: 700; color: var(--dark); }
    .biaya-row.total .b-label { font-weight: 700; color: var(--dark); font-size: 14px; }
    .biaya-row.total .b-val   { color: var(--primary); font-size: 16px; }

    /* ── CTA ──────────────────────────────────────────── */
    .cta-sec {
      background: linear-gradient(120deg, #0a3366 0%, #0e5aad 60%, #1a72d4 100%);
      padding: 70px 28px; text-align: center;
      position: relative; overflow: hidden;
    }
    .cta-sec::before {
      content: ''; position: absolute; inset: 0;
      background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='%23ffffff' fill-opacity='0.03'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/svg%3E");
    }
    .cta-inner { position: relative; z-index: 1; max-width: 600px; margin: 0 auto; }
    .cta-sec h2 {
      font-family: 'Playfair Display', serif;
      font-size: clamp(26px, 3.5vw, 38px); font-weight: 900;
      color: #fff; margin-bottom: 12px;
    }
    .cta-sec h2 span { color: var(--green); }
    .cta-sec p { font-size: 15px; color: rgba(255,255,255,.7); margin-bottom: 32px; line-height: 1.7; }
    .cta-buttons { display: flex; gap: 14px; justify-content: center; flex-wrap: wrap; }
    .btn-primary {
      display: inline-flex; align-items: center; gap: 8px;
      padding: 14px 30px; border-radius: 50px;
      background: var(--green); color: #0c1a2e;
      font-size: 14px; font-weight: 700; text-decoration: none;
      transition: transform .2s, box-shadow .2s;
      box-shadow: 0 4px 20px rgba(28,219,18,.3);
    }
    .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 8px 28px rgba(28,219,18,.4); }
    .btn-outline {
      display: inline-flex; align-items: center; gap: 8px;
      padding: 14px 30px; border-radius: 50px;
      background: transparent; color: #fff;
      font-size: 14px; font-weight: 700; text-decoration: none;
      border: 2px solid rgba(255,255,255,.4);
      transition: background .2s, border-color .2s;
    }
    .btn-outline:hover { background: rgba(255,255,255,.1); border-color: rgba(255,255,255,.7); }

    /* ── FAQ ──────────────────────────────────────────── */
    .faq-sec { padding: 80px 0 100px; }
    .faq-wrap { max-width: 760px; margin: 44px auto 0; }
    .faq-item {
      background: var(--white); border-radius: var(--radius);
      margin-bottom: 12px; box-shadow: var(--shadow);
      overflow: hidden; border: 1.5px solid #eef2f7;
    }
    .faq-q {
      width: 100%; background: none; border: none; cursor: pointer;
      display: flex; align-items: center; justify-content: space-between;
      padding: 18px 22px; font-family: 'Plus Jakarta Sans', sans-serif;
      font-size: 14px; font-weight: 700; color: var(--dark);
      text-align: left; gap: 12px;
    }
    .faq-q i { font-size: 12px; color: var(--primary); transition: transform .3s; flex-shrink: 0; }
    .faq-item.open .faq-q i { transform: rotate(180deg); }
    .faq-a {
      max-height: 0; overflow: hidden;
      transition: max-height .4s ease, padding .3s;
      font-size: 13px; color: var(--muted); line-height: 1.8;
    }
    .faq-item.open .faq-a { max-height: 300px; }
    .faq-a-inner { padding: 0 22px 18px; }

    /* ── RESPONSIVE ───────────────────────────────────── */
    @media (max-width: 1024px) {
      .hero-badge-stack { display: none; }
      .hero-inner { grid-template-columns: 1fr; }
      .alur-layout { grid-template-columns: 1fr; gap: 40px; }
      .jadwal-grid { grid-template-columns: 1fr; }
    }
    @media (max-width: 640px) {
      .daftar-hero, .alur-sec, .cta-sec, .faq-sec { padding-left: 16px; padding-right: 16px; }
      .wrap { padding: 0 16px; }
    }
  </style>
</head>
<body>

<?php include 'includes/navbar.php'; ?>

<!-- ══ HERO ══════════════════════════════════════════════════════════ -->
<section class="daftar-hero">
  <div class="hero-inner">
    <div>
      <span class="hero-eyebrow"><i class="fas fa-clipboard-list"></i> Penerimaan Siswa Baru</span>
      <h1>Alur <span>Pendaftaran</span><br>Siswa Baru</h1>
      <p>HR.RAUF ISLAMIC SCHOOL Tahun Ajaran 2026/2027. Ikuti langkah-langkah pendaftaran berikut untuk bergabung bersama kami.</p>
    </div>
    <div class="hero-badge-stack">
      <div class="hbadge">
        <div class="hbadge-icon"><i class="fas fa-users" style="color:#fff;"></i></div>
        <div><div class="hbadge-num">40</div><div class="hbadge-lbl">Kuota Tersedia</div></div>
      </div>
      <div class="hbadge">
        <div class="hbadge-icon"><i class="fas fa-calendar-check" style="color:#fff;"></i></div>
        <div><div class="hbadge-num">5</div><div class="hbadge-lbl">Tahap Seleksi</div></div>
      </div>
      <div class="hbadge">
        <div class="hbadge-icon"><i class="fas fa-clock" style="color:#fff;"></i></div>
        <div><div class="hbadge-num">7 Hari</div><div class="hbadge-lbl">Proses Daftar</div></div>
      </div>
    </div>
  </div>
</section>

<!-- ══ ALUR PENDAFTARAN ════════════════════════════════════════════════ -->
<section class="alur-sec">
  <div class="wrap">
    <div class="reveal" style="text-align:center;">
      <div class="sec-label"><i class="fas fa-route"></i> Langkah demi Langkah</div>
      <h2 class="sec-title">Proses Pendaftaran</h2>
      <p style="color:var(--muted);font-size:14px;margin-top:10px;">Ikuti 5 langkah mudah berikut untuk mendaftarkan putra/putri Anda</p>
    </div>

    <div class="alur-layout">
      <!-- TIMELINE -->
      <div class="timeline reveal" style="transition-delay:.1s">
        <div class="tl-item">
          <div class="tl-dot">1</div>
          <div class="tl-body">
            <h3>Isi Formulir Pendaftaran</h3>
            <p>Calon siswa mengisi formulir pendaftaran secara online melalui website atau langsung datang ke sekolah kami.</p>
            <span class="tl-tag"><i class="fas fa-pencil-alt" style="margin-right:4px;"></i> Online / Offline</span>
          </div>
        </div>
        <div class="tl-item">
          <div class="tl-dot">2</div>
          <div class="tl-body">
            <h3>Upload & Lengkapi Berkas</h3>
            <p>Melengkapi dokumen persyaratan seperti Kartu Keluarga, akta kelahiran, dan pas foto terbaru.</p>
            <span class="tl-tag"><i class="fas fa-folder-open" style="margin-right:4px;"></i> Dokumen Lengkap</span>
          </div>
        </div>
        <div class="tl-item">
          <div class="tl-dot">3</div>
          <div class="tl-body">
            <h3>Tes & Wawancara</h3>
            <p>Calon siswa mengikuti tes kemampuan dasar dan orang tua mengikuti sesi wawancara bersama pihak sekolah.</p>
            <span class="tl-tag"><i class="fas fa-clipboard-check" style="margin-right:4px;"></i> Tatap Muka</span>
          </div>
        </div>
        <div class="tl-item">
          <div class="tl-dot">4</div>
          <div class="tl-body">
            <h3>Pengumuman Hasil Seleksi</h3>
            <p>Hasil seleksi akan diumumkan melalui website resmi sekolah atau pesan WhatsApp kepada orang tua.</p>
            <span class="tl-tag"><i class="fas fa-bullhorn" style="margin-right:4px;"></i> Via Website & WA</span>
          </div>
        </div>
        <div class="tl-item">
          <div class="tl-dot">5</div>
          <div class="tl-body">
            <h3>Daftar Ulang</h3>
            <p>Siswa yang dinyatakan lulus wajib melakukan daftar ulang sesuai jadwal yang telah ditentukan oleh sekolah.</p>
            <span class="tl-tag"><i class="fas fa-check-circle" style="margin-right:4px;"></i> Final Step</span>
          </div>
        </div>
      </div>

      <!-- INFO PANEL -->
      <div class="info-panel">
        <!-- Dokumen -->
        <div class="info-card reveal" style="transition-delay:.15s">
          <div class="info-card-head">
            <div class="info-card-icon blue"><i class="fas fa-folder-open"></i></div>
            <h3>Dokumen yang Dibutuhkan</h3>
          </div>
          <ul class="dokumen-list">
            <li><i class="fas fa-check-circle"></i> Kartu Keluarga (KK)</li>
            <li><i class="fas fa-check-circle"></i> Akta Kelahiran</li>
            <li><i class="fas fa-check-circle"></i> Pas Foto 3×4 (2 lembar)</li>
            <li><i class="fas fa-check-circle"></i> Rapor TK / PAUD (jika ada)</li>
            <li><i class="fas fa-check-circle"></i> Surat Keterangan Sehat</li>
            <li><i class="fas fa-check-circle"></i> Surat Pindah (jika pindahan)</li>
          </ul>
        </div>

        <!-- Jadwal -->
        <div class="info-card reveal" style="transition-delay:.2s">
          <div class="info-card-head">
            <div class="info-card-icon gold"><i class="fas fa-calendar-alt"></i></div>
            <h3>Jadwal Pendaftaran 2026/2027</h3>
          </div>
          <div class="jadwal-grid">
            <div class="jadwal-item">
              <div class="j-label">Pendaftaran Dibuka</div>
              <div class="j-value">1 Januari 2026</div>
            </div>
            <div class="jadwal-item">
              <div class="j-label">Batas Pendaftaran</div>
              <div class="j-value">31 Maret 2026</div>
            </div>
            <div class="jadwal-item">
              <div class="j-label">Tes & Wawancara</div>
              <div class="j-value">April 2026</div>
            </div>
            <div class="jadwal-item">
              <div class="j-label">Pengumuman</div>
              <div class="j-value">Mei 2026</div>
            </div>
          </div>
        </div>

        <!-- Kontak -->
        <div class="info-card reveal" style="transition-delay:.25s">
          <div class="info-card-head">
            <div class="info-card-icon green"><i class="fas fa-headset"></i></div>
            <h3>Informasi & Kontak</h3>
          </div>
          <ul class="dokumen-list">
            <li><i class="fab fa-whatsapp" style="color:#25D366;"></i> WhatsApp: 0812-xxxx-xxxx</li>
            <li><i class="fas fa-envelope"></i> Email: info@hrrauf.sch.id</li>
            <li><i class="fas fa-map-marker-alt"></i> Kunjungi sekolah hari kerja 07.00–15.00</li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ══ CTA ════════════════════════════════════════════════════════════ -->
<section class="cta-sec">
  <div class="cta-inner reveal">
    <h2>Siap Bergabung <span>Bersama Kami?</span></h2>
    <p>Daftarkan putra/putri Anda sekarang dan jadilah bagian dari keluarga besar HR.RAUF ISLAMIC SCHOOL.</p>
    <div class="cta-buttons">
      <a href="daftar-siswa.php" class="btn-primary">
        <i class="fas fa-paper-plane"></i> Daftar Sekarang
      </a>
      <a href="tentang.php" class="btn-outline">
        <i class="fas fa-info-circle"></i> Profil Sekolah
      </a>
    </div>
  </div>
</section>

<!-- ══ FAQ ════════════════════════════════════════════════════════════ -->
<section class="faq-sec">
  <div class="wrap">
    <div class="reveal" style="text-align:center;">
      <div class="sec-label"><i class="fas fa-question-circle"></i> FAQ</div>
      <h2 class="sec-title">Pertanyaan yang Sering Diajukan</h2>
    </div>
    <div class="faq-wrap">
      <div class="faq-item reveal" style="transition-delay:.05s">
        <button class="faq-q" onclick="toggleFaq(this)">
          Berapa usia minimal untuk mendaftar di HR.RAUF ISLAMIC SCHOOL?
          <i class="fas fa-chevron-down"></i>
        </button>
        <div class="faq-a"><div class="faq-a-inner">Usia minimal calon siswa adalah 6 tahun pada saat tahun ajaran baru dimulai. Kami menerima siswa dari jenjang Kelas 1 SD hingga pindahan dari sekolah lain.</div></div>
      </div>
      <div class="faq-item reveal" style="transition-delay:.1s">
        <button class="faq-q" onclick="toggleFaq(this)">
          Apakah ada tes khusus untuk masuk sekolah ini?
          <i class="fas fa-chevron-down"></i>
        </button>
        <div class="faq-a"><div class="faq-a-inner">Ya, terdapat tes kemampuan dasar seperti membaca, menulis, dan berhitung sederhana, serta wawancara ringan bersama orang tua untuk mengenal lebih jauh calon siswa.</div></div>
      </div>
      <div class="faq-item reveal" style="transition-delay:.15s">
        <button class="faq-q" onclick="toggleFaq(this)">
          Bagaimana sistem pembelajaran tahfidz di sekolah ini?
          <i class="fas fa-chevron-down"></i>
        </button>
        <div class="faq-a"><div class="faq-a-inner">Program tahfidz terintegrasi dalam kurikulum harian. Setiap siswa ditargetkan mampu menghafal minimal 1–2 juz selama masa studi di SD, dengan bimbingan guru tahfidz berpengalaman.</div></div>
      </div>
      <div class="faq-item reveal" style="transition-delay:.2s">
        <button class="faq-q" onclick="toggleFaq(this)">
          Apakah ada beasiswa atau keringanan biaya?
          <i class="fas fa-chevron-down"></i>
        </button>
        <div class="faq-a"><div class="faq-a-inner">Ya, kami menyediakan program beasiswa bagi siswa berprestasi dan keringanan biaya bagi keluarga yang membutuhkan. Silakan hubungi bagian administrasi untuk informasi lebih lanjut.</div></div>
      </div>
      <div class="faq-item reveal" style="transition-delay:.25s">
        <button class="faq-q" onclick="toggleFaq(this)">
          Apakah bisa mendaftar di luar jadwal yang sudah ditentukan?
          <i class="fas fa-chevron-down"></i>
        </button>
        <div class="faq-a"><div class="faq-a-inner">Pendaftaran di luar jadwal dapat dilakukan jika masih terdapat kuota yang tersedia. Silakan hubungi sekretariat sekolah untuk konfirmasi ketersediaan tempat.</div></div>
      </div>
    </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>

<script>
function toggleFaq(btn) {
  const item = btn.closest('.faq-item');
  const isOpen = item.classList.contains('open');
  document.querySelectorAll('.faq-item.open').forEach(el => el.classList.remove('open'));
  if (!isOpen) item.classList.add('open');
}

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

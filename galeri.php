<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Galeri - SD Tahfidz Al-Quran HR.RAUF</title>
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
      --green:         #1cdb12;
      --green-light:   #dffedc;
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
    .sec-title { font-family: 'Playfair Display', serif; font-size: clamp(28px, 3.8vw, 42px); font-weight: 700; color: var(--dark); line-height: 1.2; }
    .reveal { opacity: 0; transform: translateY(22px); transition: opacity .6s ease, transform .6s ease; }
    .reveal.on { opacity: 1; transform: none; }

    /* HERO */
    .galeri-hero {
      background: linear-gradient(120deg, #0a3366 0%, #0e5aad 50%, #1a72d4 100%);
      padding: 110px 28px 70px; margin-top: 70px; position: relative; overflow: hidden;
    }
    .galeri-hero::before {
      content: ''; position: absolute; inset: 0;
      background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='%23ffffff' fill-opacity='0.03'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/svg%3E");
    }
    .galeri-hero::after {
      content: ''; position: absolute; bottom: -100px; right: -100px;
      width: 440px; height: 440px; border-radius: 50%;
      background: radial-gradient(circle, rgba(201,146,42,.18) 0%, transparent 68%);
    }
    .hero-inner {
      position: relative; z-index: 1; max-width: 1200px; margin: 0 auto;
      display: grid; grid-template-columns: 1fr auto; align-items: center; gap: 40px;
    }
    .hero-eyebrow {
      display: inline-flex; align-items: center; gap: 8px;
      background: rgba(8,81,4,0.2); border: 1px solid rgba(28,212,25,0.4);
      border-radius: 50px; padding: 6px 16px;
      font-size: 11px; font-weight: 700; color: #1cdb12;
      letter-spacing: 1.2px; text-transform: uppercase; margin-bottom: 18px;
    }
    .galeri-hero h1 { font-family: 'Playfair Display', serif; font-size: clamp(32px, 4.5vw, 52px); font-weight: 900; color: #fff; line-height: 1.15; margin-bottom: 14px; }
    .galeri-hero h1 span { color: #1cdb12; }
    .galeri-hero p { font-size: 15px; color: rgba(255,255,255,.75); line-height: 1.8; max-width: 480px; }

    .hero-stats-stack { display: flex; flex-direction: column; gap: 12px; flex-shrink: 0; }
    .hstat-card {
      background: rgba(255,255,255,.12); border: 1px solid rgba(255,255,255,.18);
      border-radius: 14px; padding: 16px 22px;
      display: flex; align-items: center; gap: 14px;
      backdrop-filter: blur(8px); min-width: 200px;
    }
    .hstat-icon { width: 40px; height: 40px; border-radius: 10px; background: rgba(255,255,255,.15); display: flex; align-items: center; justify-content: center; font-size: 18px; flex-shrink: 0; }
    .hstat-num { font-family: 'Playfair Display',serif; font-size: 22px; font-weight: 900; color: #f9fdf9; line-height: 1; }
    .hstat-lbl { font-size: 11px; color: rgba(255,255,255,.6); margin-top: 2px; }

    /* FILTER BAR */
    .filter-bar { background: var(--white); border-bottom: 1px solid #eef2f7; position: sticky; top: 70px; z-index: 100; }
    .filter-inner {
      max-width: 1200px; margin: 0 auto; padding: 0 28px;
      display: flex; align-items: center; justify-content: space-between;
      gap: 16px; overflow-x: auto; scrollbar-width: none;
    }
    .filter-inner::-webkit-scrollbar { display: none; }
    .filter-tabs { display: flex; gap: 4px; flex-shrink: 0; }
    .ftab {
      display: inline-flex; align-items: center; gap: 6px;
      padding: 12px 18px; font-size: 12px; font-weight: 700;
      border: none; background: none; cursor: pointer;
      color: var(--muted); border-bottom: 3px solid transparent;
      font-family: 'Plus Jakarta Sans', sans-serif;
      transition: color .2s, border-color .2s; white-space: nowrap;
    }
    .ftab:hover { color: var(--primary); }
    .ftab.active { color: var(--primary); border-bottom-color: var(--primary); }
    .ftab-count { background: var(--primary-pale); color: var(--primary); border-radius: 10px; padding: 1px 7px; font-size: 10px; }
    .ftab.active .ftab-count { background: var(--primary); color: #fff; }

    .view-toggle { display: flex; gap: 4px; flex-shrink: 0; }
    .vtbtn {
      width: 34px; height: 34px; border-radius: 8px; border: 1.5px solid #e2e8f0;
      background: none; cursor: pointer; display: flex; align-items: center;
      justify-content: center; color: var(--muted); transition: all .2s;
    }
    .vtbtn.active, .vtbtn:hover { background: var(--primary); color: #fff; border-color: var(--primary); }

    /* CATEGORY BADGE */
    .cat-badge {
      position: absolute; top: 10px; right: 10px;
      padding: 3px 9px; border-radius: 7px;
      font-size: 10px; font-weight: 700; letter-spacing: .3px;
      backdrop-filter: blur(6px); text-transform: capitalize;
      opacity: 0; transition: opacity .3s;
    }
    .g-item:hover .cat-badge { opacity: 1; }
    .cat-badge.akademik { background: rgba(37,99,235,.85);  color: #fff; }
    .cat-badge.ekskul   { background: rgba(22,163,74,.85);  color: #fff; }
    .cat-badge.tahfidz  { background: rgba(202,138,4,.85);  color: #fff; }
    .cat-badge.prestasi { background: rgba(217,70,239,.85); color: #fff; }
    .cat-badge.event    { background: rgba(220,38,38,.85);  color: #fff; }
    .cat-badge.lainnya  { background: rgba(100,116,139,.85);color: #fff; }

    /* GALLERY */
    .gallery-sec { padding: 48px 0 80px; }
    .gallery-masonry { columns: 3; column-gap: 20px; max-width: 1200px; margin: 0 auto; padding: 0 28px; }
    .gallery-masonry .g-item { break-inside: avoid; margin-bottom: 20px; }
    .gallery-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; max-width: 1200px; margin: 0 auto; padding: 0 28px; }
    .gallery-grid.hidden, .gallery-masonry.hidden { display: none; }

    .g-item {
      position: relative; border-radius: var(--radius); overflow: hidden;
      cursor: pointer; background: #e8eef5;
      box-shadow: 0 4px 16px rgba(0,0,0,.07);
      transition: transform .3s, box-shadow .3s;
    }
    .g-item:hover { transform: translateY(-5px); box-shadow: var(--shadow-lg); }
    .gallery-grid .g-item { height: 240px; }
    .g-item img { width: 100%; height: 100%; object-fit: cover; display: block; transition: transform .5s ease; }
    .gallery-masonry .g-item img { height: auto; min-height: 160px; }
    .g-item:hover img { transform: scale(1.06); }

    .g-overlay {
      position: absolute; inset: 0;
      background: linear-gradient(to top, rgba(10,40,90,.85) 0%, rgba(10,40,90,.2) 60%, transparent 100%);
      display: flex; flex-direction: column; justify-content: flex-end;
      padding: 18px; opacity: 0; transition: opacity .3s;
    }
    .g-item:hover .g-overlay { opacity: 1; }
    .g-overlay h3 { font-size: 14px; font-weight: 700; color: #fff; margin-bottom: 4px; line-height: 1.35; }
    .g-overlay span { font-size: 11px; color: rgba(255,255,255,.7); }

    .g-zoom {
      position: absolute; top: 12px; right: 12px;
      width: 34px; height: 34px; border-radius: 8px;
      background: rgba(255,255,255,.2); backdrop-filter: blur(4px);
      border: 1px solid rgba(255,255,255,.3);
      display: flex; align-items: center; justify-content: center;
      color: #fff; font-size: 14px;
      opacity: 0; transition: opacity .3s, transform .3s; transform: scale(.8);
    }
    .g-item:hover .g-zoom { opacity: 1; transform: scale(1); }

    .empty-state { text-align: center; padding: 60px 28px; color: var(--muted); }
    .empty-state i { font-size: 48px; opacity: .25; display: block; margin-bottom: 14px; }
    .empty-state p { font-size: 15px; }

    /* VIDEO */
    .video-sec { background: var(--dark); padding: 80px 28px; position: relative; overflow: hidden; }
    .video-sec::before {
      content: ''; position: absolute; top: -160px; left: -160px;
      width: 400px; height: 400px; border-radius: 50%;
      background: radial-gradient(circle, rgba(14,90,173,.2) 0%, transparent 70%);
    }
    .video-sec .sec-label { background: rgba(201,146,42,.15); color: var(--green); border-color: var(--green); }
    .video-sec .sec-title { color: #fff; }
    .video-sec .sec-sub   { color: rgba(255,255,255,.55); font-size: 14px; margin-top: 8px; }
    .video-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 24px; max-width: 1200px; margin: 0 auto; }
    .video-card { background: rgba(255,255,255,.06); border: 1px solid rgba(255,255,255,.10); border-radius: var(--radius); overflow: hidden; transition: border-color .3s, transform .3s; }
    .video-card:hover { border-color: rgba(42,201,53,0.4); transform: translateY(-4px); }
    .video-wrap { position: relative; background: #000; overflow: hidden; }
    .video-wrap video { width: 100%; height: 260px; object-fit: cover; display: block; }
    .video-badge { position: absolute; top: 12px; left: 12px; background: rgba(42,201,53,0.85); color: #fff; border-radius: 8px; padding: 4px 10px; font-size: 10px; font-weight: 700; letter-spacing: .5px; text-transform: uppercase; backdrop-filter: blur(4px); }
    .video-info { padding: 18px 20px; }
    .video-info h3 { font-size: 15px; font-weight: 700; color: #fff; margin-bottom: 6px; }
    .video-info p { font-size: 12px; color: rgba(255,255,255,.55); line-height: 1.6; }
    .video-meta { display: flex; align-items: center; gap: 10px; margin-top: 12px; padding-top: 12px; border-top: 1px solid rgba(255,255,255,.08); }
    .video-meta span { display: flex; align-items: center; gap: 5px; font-size: 11px; color: rgba(255,255,255,.4); }

    /* LIGHTBOX */
    .lightbox { display: none; position: fixed; inset: 0; background: rgba(5,12,28,0.95); z-index: 2000; align-items: center; justify-content: center; padding: 20px; backdrop-filter: blur(6px); }
    .lightbox.open { display: flex; }
    .lb-inner { position: relative; max-width: min(1000px, 95vw); width: 100%; animation: lbIn .3s ease; }
    @keyframes lbIn { from{opacity:0;transform:scale(.93)} to{opacity:1;transform:none} }
    .lb-img-wrap { background: #0c1a2e; border-radius: 18px; overflow: hidden; max-height: 78vh; display: flex; align-items: center; justify-content: center; box-shadow: 0 30px 80px rgba(0,0,0,.7); }
    .lb-img-wrap img { max-width: 100%; max-height: 78vh; object-fit: contain; display: block; }
    .lb-caption { margin-top: 14px; text-align: center; }
    .lb-caption h3 { font-size: 16px; font-weight: 700; color: #fff; margin-bottom: 4px; }
    .lb-caption p { font-size: 12px; color: rgba(255,255,255,.5); }
    .lb-close { position: absolute; top: -14px; right: -14px; width: 42px; height: 42px; border-radius: 12px; background: rgba(255,255,255,.12); border: 1.5px solid rgba(255,255,255,.2); color: #fff; font-size: 18px; cursor: pointer; display: flex; align-items: center; justify-content: center; transition: background .2s; z-index: 1; }
    .lb-close:hover { background: rgba(255,255,255,.22); }
    .lb-nav { position: fixed; top: 50%; transform: translateY(-50%); width: 48px; height: 48px; border-radius: 12px; background: rgba(255,255,255,.10); border: 1.5px solid rgba(255,255,255,.18); color: #fff; font-size: 18px; cursor: pointer; display: flex; align-items: center; justify-content: center; transition: background .2s; z-index: 2001; }
    .lb-nav:hover { background: rgba(255,255,255,.22); }
    .lb-prev { left: 16px; }
    .lb-next { right: 16px; }
    .lb-counter { position: fixed; bottom: 24px; left: 50%; transform: translateX(-50%); background: rgba(255,255,255,.12); border: 1px solid rgba(255,255,255,.15); border-radius: 50px; padding: 6px 18px; font-size: 12px; font-weight: 700; color: rgba(255,255,255,.7); z-index: 2001; backdrop-filter: blur(6px); }

    @media (max-width: 1024px) {
      .hero-stats-stack { display: none; }
      .hero-inner { grid-template-columns: 1fr; }
      .gallery-masonry { columns: 2; }
      .gallery-grid { grid-template-columns: repeat(2, 1fr); }
      .video-grid { grid-template-columns: 1fr; max-width: 540px; margin: 0 auto; }
    }
    @media (max-width: 640px) {
      .galeri-hero, .gallery-sec, .video-sec { padding-left: 16px; padding-right: 16px; }
      .gallery-masonry { columns: 1; padding: 0 16px; }
      .gallery-grid { grid-template-columns: 1fr; padding: 0 16px; }
      .lb-nav { width: 38px; height: 38px; font-size: 15px; }
    }
  </style>
</head>
<body>

<?php include 'config.php'; ?>
<?php include 'includes/navbar.php'; ?>

<?php
// Auto-add kolom kategori jika belum ada
$cek_kat = mysqli_query($connect, "SHOW COLUMNS FROM galeri LIKE 'kategori'");
if (mysqli_num_rows($cek_kat) === 0) {
    mysqli_query($connect,
        "ALTER TABLE galeri ADD COLUMN kategori ENUM('akademik','ekskul','tahfidz','prestasi','event','lainnya') NOT NULL DEFAULT 'lainnya' AFTER tipe"
    );
}

$galeri_all = mysqli_query($connect, "SELECT * FROM galeri WHERE status='publish' ORDER BY id DESC");
$galeri_rows = [];
while ($r = mysqli_fetch_assoc($galeri_all)) $galeri_rows[] = $r;

$galeri_foto  = array_values(array_filter($galeri_rows, fn($r) => empty($r['tipe']) || $r['tipe'] === 'foto'));
$galeri_video = array_values(array_filter($galeri_rows, fn($r) => !empty($r['tipe']) && $r['tipe'] === 'video'));
$total_foto   = count($galeri_foto);
$total_video  = count($galeri_video);

$kat_list = ['akademik','ekskul','tahfidz','prestasi','event','lainnya'];
$kat_count = [];
foreach ($kat_list as $k) {
    $kat_count[$k] = count(array_filter($galeri_foto, fn($r) => ($r['kategori'] ?? 'lainnya') === $k));
}
?>

<!-- HERO -->
<section class="galeri-hero">
  <div class="hero-inner">
    <div>
      <span class="hero-eyebrow"><i class="fas fa-images"></i> Dokumentasi Sekolah</span>
      <h1>Galeri <span>Kegiatan</span><br>& Prestasi Kami</h1>
      <p>Rekam jejak perjalanan akademik, ekstrakurikuler, tahfidz, dan berbagai prestasi gemilang siswa HR.RAUF ISLAMIC SCHOOL</p>
    </div>
    <div class="hero-stats-stack">
      <div class="hstat-card">
        <div class="hstat-icon"><i class="fa-solid fa-images" style="color: rgb(251, 253, 255);"></i></div>
        <div><div class="hstat-num"><?= $total_foto ?>+</div><div class="hstat-lbl">Total Foto</div></div>
      </div>
      <div class="hstat-card">
        <div class="hstat-icon"><i class="fa-solid fa-film" style="color: rgb(251, 253, 255);"></i></div>
        <div><div class="hstat-num"><?= $total_video ?></div><div class="hstat-lbl">Video Kegiatan</div></div>
      </div>
      <div class="hstat-card">
        <div class="hstat-icon"><i class="fa-solid fa-medal" style="color: rgb(251, 253, 255);"></i></div>
        <div><div class="hstat-num">50+</div><div class="hstat-lbl">Momen Berharga</div></div>
      </div>
    </div>
  </div>
</section>

<!-- FILTER BAR -->
<div class="filter-bar">
  <div class="filter-inner">
    <div class="filter-tabs">
      <button class="ftab active" data-filter="all" onclick="filterGaleri(this,'all')">
        <i class="fas fa-th"></i> Semua <span class="ftab-count"><?= $total_foto ?></span>
      </button>
      <button class="ftab" data-filter="akademik" onclick="filterGaleri(this,'akademik')">
        <i class="fas fa-book-open"></i> Akademik <span class="ftab-count"><?= $kat_count['akademik'] ?></span>
      </button>
      <button class="ftab" data-filter="ekskul" onclick="filterGaleri(this,'ekskul')">
        <i class="fas fa-futbol"></i> Ekstrakurikuler <span class="ftab-count"><?= $kat_count['ekskul'] ?></span>
      </button>
      <button class="ftab" data-filter="tahfidz" onclick="filterGaleri(this,'tahfidz')">
        <i class="fas fa-quran"></i> Tahfidz <span class="ftab-count"><?= $kat_count['tahfidz'] ?></span>
      </button>
      <button class="ftab" data-filter="prestasi" onclick="filterGaleri(this,'prestasi')">
        <i class="fas fa-trophy"></i> Prestasi <span class="ftab-count"><?= $kat_count['prestasi'] ?></span>
      </button>
      <button class="ftab" data-filter="event" onclick="filterGaleri(this,'event')">
        <i class="fas fa-calendar-star"></i> Event <span class="ftab-count"><?= $kat_count['event'] ?></span>
      </button>
    </div>
    <div class="view-toggle">
      <button class="vtbtn active" id="btnMasonry" onclick="switchView('masonry')" title="Masonry">
        <i class="fas fa-grip-vertical"></i>
      </button>
      <button class="vtbtn" id="btnGrid" onclick="switchView('grid')" title="Grid">
        <i class="fas fa-th"></i>
      </button>
    </div>
  </div>
</div>

<!-- GALLERY -->
<section class="gallery-sec">
  <?php if (empty($galeri_foto)): ?>
  <div class="empty-state">
    <i class="fas fa-images"></i>
    <p>Belum ada foto yang dipublikasikan.</p>
  </div>
  <?php else: ?>

  <?php
  $kat_labels = [
    'akademik' => 'Akademik', 'ekskul' => 'Ekstrakurikuler',
    'tahfidz'  => 'Tahfidz',  'prestasi' => 'Prestasi',
    'event'    => 'Event',    'lainnya'  => 'Lainnya'
  ];
  ?>

  <!-- MASONRY VIEW -->
  <div class="gallery-masonry" id="masonryView">
    <?php foreach ($galeri_foto as $i => $row):
      $kat = $row['kategori'] ?? 'lainnya';
      $kat_label = $kat_labels[$kat] ?? 'Lainnya';
    ?>
    <div class="g-item reveal"
         style="transition-delay:<?= min($i * 0.05, 0.4) ?>s;"
         data-category="<?= htmlspecialchars($kat) ?>"
         data-title="<?= htmlspecialchars($row['judul']) ?>"
         data-index="<?= $i ?>"
         onclick="openLightbox(<?= $i ?>)">
      <img src="uploads/galeri/<?= htmlspecialchars($row['foto']) ?>"
           alt="<?= htmlspecialchars($row['judul']) ?>"
           loading="lazy"
           onerror="this.parentNode.style.minHeight='160px';this.style.display='none';">
      <div class="g-overlay">
        <h3><?= htmlspecialchars($row['judul']) ?></h3>
        <span><i class="fas fa-camera" style="margin-right:4px;font-size:10px;"></i><?= $kat_label ?></span>
      </div>
      <span class="cat-badge <?= $kat ?>"><?= $kat_label ?></span>
      <div class="g-zoom"><i class="fas fa-expand-alt"></i></div>
    </div>
    <?php endforeach; ?>
  </div>

  <!-- GRID VIEW -->
  <div class="gallery-grid hidden" id="gridView">
    <?php foreach ($galeri_foto as $i => $row):
      $kat = $row['kategori'] ?? 'lainnya';
      $kat_label = $kat_labels[$kat] ?? 'Lainnya';
    ?>
    <div class="g-item reveal"
         style="transition-delay:<?= min($i * 0.05, 0.4) ?>s;"
         data-category="<?= htmlspecialchars($kat) ?>"
         data-title="<?= htmlspecialchars($row['judul']) ?>"
         data-index="<?= $i ?>"
         onclick="openLightbox(<?= $i ?>)">
      <img src="uploads/galeri/<?= htmlspecialchars($row['foto']) ?>"
           alt="<?= htmlspecialchars($row['judul']) ?>"
           loading="lazy"
           onerror="this.style.display='none';">
      <div class="g-overlay">
        <h3><?= htmlspecialchars($row['judul']) ?></h3>
        <span><i class="fas fa-camera" style="margin-right:4px;font-size:10px;"></i><?= $kat_label ?></span>
      </div>
      <span class="cat-badge <?= $kat ?>"><?= $kat_label ?></span>
      <div class="g-zoom"><i class="fas fa-expand-alt"></i></div>
    </div>
    <?php endforeach; ?>
  </div>

  <?php endif; ?>
</section>

<!-- VIDEO SECTION -->
<section class="video-sec">
  <div class="wrap">
    <div class="sec-head reveal" style="margin-bottom:40px;">
      <div class="sec-label"><i class="fas fa-play-circle"></i> Video</div>
      <div style="display:flex;justify-content:space-between;align-items:flex-end;flex-wrap:wrap;gap:16px;">
        <div>
          <h2 class="sec-title" style="color:#fff;">Video <span style="color:var(--gold);">Kegiatan</span> Sekolah</h2>
          <p class="sec-sub">Saksikan langsung berbagai aktivitas dan kegiatan menarik di HR.RAUF ISLAMIC SCHOOL</p>
        </div>
      </div>
    </div>
    <?php if (empty($galeri_video)): ?>
    <p style="color:rgba(255,255,255,.45);font-size:14px;text-align:center;padding:40px 0;">Belum ada video yang dipublikasikan.</p>
    <?php else: ?>
    <div class="video-grid">
      <?php foreach ($galeri_video as $vi => $vrow): ?>
      <div class="video-card reveal" style="transition-delay:<?= min($vi * 0.1, 0.4) ?>s;">
        <div class="video-wrap">
          <video src="uploads/galeri/<?= htmlspecialchars($vrow['foto']) ?>" controls preload="metadata">
            Browser Anda tidak mendukung video.
          </video>
          <span class="video-badge"><i class="fa-solid fa-film" style="color: rgb(251, 253, 255);"></i> Video</span>
        </div>
        <div class="video-info">
          <h3><?= htmlspecialchars($vrow['judul']) ?></h3>
          <p>Dokumentasi kegiatan sekolah.</p>
          <div class="video-meta">
            <span><i class="fas fa-calendar"></i> <?= date('Y', strtotime($vrow['created_at'])) ?></span>
            <span><i class="fas fa-video"></i> Video Galeri</span>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>
</section>

<?php include 'includes/footer.php'; ?>

<!-- LIGHTBOX -->
<div class="lightbox" id="lightbox" onclick="closeLightboxBg(event)">
  <button class="lb-nav lb-prev" onclick="lbNavigate(-1)"><i class="fas fa-chevron-left"></i></button>
  <button class="lb-nav lb-next" onclick="lbNavigate(1)"><i class="fas fa-chevron-right"></i></button>
  <div class="lb-inner">
    <button class="lb-close" onclick="closeLightbox()"><i class="fas fa-times"></i></button>
    <div class="lb-img-wrap"><img id="lbImg" src="" alt=""></div>
    <div class="lb-caption">
      <h3 id="lbTitle"></h3>
      <p id="lbSub"></p>
    </div>
  </div>
  <div class="lb-counter" id="lbCounter">1 / 1</div>
</div>

<script>
const fotoDataAll = [
  <?php foreach ($galeri_foto as $i => $row):
    $kat = $row['kategori'] ?? 'lainnya';
    $kat_label = $kat_labels[$kat] ?? 'Lainnya';
  ?>
  {
    src:      "uploads/galeri/<?= addslashes($row['foto']) ?>",
    title:    "<?= addslashes(htmlspecialchars($row['judul'])) ?>",
    category: "<?= $kat ?>",
    catLabel: "<?= $kat_label ?>",
    index:    <?= $i ?>
  }<?= $i < count($galeri_foto)-1 ? ',' : '' ?>
  <?php endforeach; ?>
];

let currentFilter = 'all';
let filteredData  = [...fotoDataAll];
let lbIndex = 0;

function openLightbox(originalIdx) {
  const pos = filteredData.findIndex(f => f.index === originalIdx);
  lbIndex = pos >= 0 ? pos : 0;
  renderLb();
  document.getElementById('lightbox').classList.add('open');
  document.body.style.overflow = 'hidden';
}
function closeLightbox() {
  document.getElementById('lightbox').classList.remove('open');
  document.body.style.overflow = '';
}
function closeLightboxBg(e) {
  if (e.target === document.getElementById('lightbox')) closeLightbox();
}
function lbNavigate(dir) {
  lbIndex = (lbIndex + dir + filteredData.length) % filteredData.length;
  renderLb();
}
function renderLb() {
  const f = filteredData[lbIndex];
  const img = document.getElementById('lbImg');
  img.style.opacity = '0';
  img.src = f.src;
  img.onload = () => { img.style.transition = 'opacity .25s'; img.style.opacity = '1'; };
  document.getElementById('lbTitle').textContent   = f.title;
  document.getElementById('lbSub').textContent     = f.catLabel;
  document.getElementById('lbCounter').textContent = (lbIndex + 1) + ' / ' + filteredData.length;
}
document.addEventListener('keydown', e => {
  if (!document.getElementById('lightbox').classList.contains('open')) return;
  if (e.key === 'ArrowLeft')  lbNavigate(-1);
  if (e.key === 'ArrowRight') lbNavigate(1);
  if (e.key === 'Escape')     closeLightbox();
});

function switchView(v) {
  const masonry = document.getElementById('masonryView');
  const grid    = document.getElementById('gridView');
  const btnM    = document.getElementById('btnMasonry');
  const btnG    = document.getElementById('btnGrid');
  if (v === 'masonry') {
    masonry.classList.remove('hidden'); grid.classList.add('hidden');
    btnM.classList.add('active');      btnG.classList.remove('active');
  } else {
    grid.classList.remove('hidden');   masonry.classList.add('hidden');
    btnG.classList.add('active');      btnM.classList.remove('active');
  }
}

function filterGaleri(btn, cat) {
  currentFilter = cat;
  filteredData  = cat === 'all' ? [...fotoDataAll] : fotoDataAll.filter(f => f.category === cat);
  document.querySelectorAll('.ftab').forEach(t => t.classList.remove('active'));
  btn.classList.add('active');
  document.querySelectorAll('.g-item').forEach(el => {
    const show = cat === 'all' || el.dataset.category === cat;
    el.style.display = show ? '' : 'none';
  });
}

const revealEls = document.querySelectorAll('.reveal');
const io = new IntersectionObserver(entries => {
  entries.forEach(e => { if (e.isIntersecting) { e.target.classList.add('on'); io.unobserve(e.target); } });
}, { threshold: 0.08 });
revealEls.forEach(el => io.observe(el));
</script>
</body>
</html>
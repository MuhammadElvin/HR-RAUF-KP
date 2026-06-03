<?php include 'config.php'; ?>
<?php
// Ambil ID dari URL
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id <= 0) {
    header("Location: home.php");
    exit;
}

// Ambil data berita
$q    = mysqli_query($connect, "SELECT * FROM berita WHERE id='$id' AND status='publish'");
$data = mysqli_fetch_assoc($q);

if (!$data) {
    header("Location: home.php");
    exit;
}

// Berita terkait (4 berita lain selain yang sedang dibuka)
$q_related = mysqli_query($connect,
    "SELECT * FROM berita WHERE status='publish' AND id != '$id' ORDER BY id DESC LIMIT 4"
);
$related = [];
while ($r = mysqli_fetch_assoc($q_related)) $related[] = $r;

// Navigasi: berita sebelumnya & sesudahnya
$q_prev = mysqli_query($connect, "SELECT id, judul FROM berita WHERE status='publish' AND id < '$id' ORDER BY id DESC LIMIT 1");
$prev   = mysqli_fetch_assoc($q_prev);

$q_next = mysqli_query($connect, "SELECT id, judul FROM berita WHERE status='publish' AND id > '$id' ORDER BY id ASC LIMIT 1");
$next   = mysqli_fetch_assoc($q_next);

$tanggal = date('d F Y', strtotime($data['created_at'] ?? 'now'));
$judul   = htmlspecialchars($data['judul']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $judul ?> - HR.RAUF ISLAMIC SCHOOL</title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="style.css">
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

    /* ── HERO BANNER ──────────────────────────────────── */
    .detail-hero {
      position: relative; margin-top: 70px;
      height: 460px; overflow: hidden;
    }
    .detail-hero-img {
      width: 100%; height: 100%; object-fit: cover; display: block;
      transition: transform 8s ease;
    }
    .detail-hero:hover .detail-hero-img { transform: scale(1.04); }
    .detail-hero-overlay {
      position: absolute; inset: 0;
      background: linear-gradient(to top,
        rgba(10,32,80,.92) 0%,
        rgba(10,32,80,.55) 50%,
        rgba(10,32,80,.15) 100%);
    }
    .detail-hero-content {
      position: absolute; bottom: 0; left: 0; right: 0;
      padding: 40px;
      max-width: 900px; margin: 0 auto;
    }
    .hero-breadcrumb {
      display: flex; align-items: center; gap: 8px;
      font-size: 12px; color: rgba(255,255,255,.65);
      margin-bottom: 16px;
    }
    .hero-breadcrumb a { color: rgba(255,255,255,.65); text-decoration: none; transition: color .2s; }
    .hero-breadcrumb a:hover { color: #fff; }
    .hero-breadcrumb i { font-size: 10px; }

    .detail-tag {
      display: inline-flex; align-items: center; gap: 6px;
      background: var(--primary); color: #fff;
      padding: 5px 14px; border-radius: 8px;
      font-size: 10px; font-weight: 700;
      letter-spacing: .8px; text-transform: uppercase;
      margin-bottom: 14px;
    }
    .detail-hero-content h1 {
      font-family: 'Playfair Display', serif;
      font-size: clamp(24px, 3.5vw, 40px);
      font-weight: 900; color: #fff; line-height: 1.25;
      margin-bottom: 16px;
    }
    .detail-meta {
      display: flex; align-items: center; gap: 20px; flex-wrap: wrap;
    }
    .detail-meta span {
      display: flex; align-items: center; gap: 6px;
      font-size: 12px; color: rgba(255,255,255,.7);
    }
    .detail-meta span i { font-size: 11px; }

    /* ── LAYOUT ───────────────────────────────────────── */
    .detail-wrap {
      max-width: 1100px; margin: 0 auto;
      padding: 56px 28px 80px;
      display: grid; grid-template-columns: 1fr 320px; gap: 48px;
      align-items: start;
    }

    /* ── ARTIKEL ──────────────────────────────────────── */
    .artikel-body {
      background: var(--white); border-radius: var(--radius);
      padding: 40px 44px; box-shadow: var(--shadow);
    }
    .artikel-body .isi-berita {
      font-size: 15px; color: var(--text); line-height: 1.9;
    }
    .artikel-body .isi-berita p  { margin-bottom: 18px; }
    .artikel-body .isi-berita h2,
    .artikel-body .isi-berita h3 {
      font-family: 'Playfair Display', serif;
      color: var(--dark); margin: 28px 0 12px;
    }
    .artikel-body .isi-berita img {
      max-width: 100%; border-radius: 12px;
      margin: 20px 0; box-shadow: var(--shadow);
    }
    .artikel-body .isi-berita ul,
    .artikel-body .isi-berita ol {
      padding-left: 22px; margin-bottom: 18px;
    }
    .artikel-body .isi-berita li { margin-bottom: 8px; }
    .artikel-body .isi-berita blockquote {
      border-left: 4px solid var(--primary);
      background: var(--primary-pale);
      padding: 14px 20px; border-radius: 0 10px 10px 0;
      margin: 20px 0; font-style: italic;
      color: var(--primary);
    }
    .artikel-body .isi-berita a {
      color: var(--primary); text-decoration: underline;
    }

    /* Share bar */
    .share-bar {
      display: flex; align-items: center; gap: 12px;
      margin-top: 36px; padding-top: 28px;
      border-top: 1px solid #eef2f7; flex-wrap: wrap;
    }
    .share-bar span { font-size: 13px; font-weight: 700; color: var(--dark); }
    .share-btn {
      display: inline-flex; align-items: center; gap: 7px;
      padding: 8px 16px; border-radius: 50px;
      font-size: 12px; font-weight: 700; text-decoration: none;
      transition: transform .2s, box-shadow .2s;
    }
    .share-btn:hover { transform: translateY(-2px); }
    .share-btn.wa  { background: #dcfce7; color: #15803d; }
    .share-btn.wa:hover  { box-shadow: 0 4px 14px rgba(22,163,74,.25); }
    .share-btn.fb  { background: #dbeafe; color: #1d4ed8; }
    .share-btn.fb:hover  { box-shadow: 0 4px 14px rgba(29,78,216,.2); }
    .share-btn.copy { background: var(--bg); color: var(--muted); border: 1.5px solid #e2e8f0; cursor: pointer; }
    .share-btn.copy:hover { border-color: var(--primary); color: var(--primary); }

    /* ── NAVIGASI PREV / NEXT ─────────────────────────── */
    .nav-articles {
      display: grid; grid-template-columns: 1fr 1fr; gap: 16px;
      margin-top: 28px;
    }
    .nav-art {
      background: var(--white); border-radius: 12px;
      padding: 16px 18px; box-shadow: 0 4px 14px rgba(0,0,0,.06);
      text-decoration: none; border: 1.5px solid #eef2f7;
      transition: border-color .2s, transform .2s;
      display: flex; flex-direction: column; gap: 4px;
    }
    .nav-art:hover { border-color: var(--primary); transform: translateY(-3px); }
    .nav-art .nav-dir {
      font-size: 10px; font-weight: 700; text-transform: uppercase;
      letter-spacing: .8px; color: var(--muted);
      display: flex; align-items: center; gap: 5px;
    }
    .nav-art .nav-dir i { color: var(--primary); }
    .nav-art .nav-title { font-size: 13px; font-weight: 600; color: var(--dark); line-height: 1.4; }
    .nav-art.next { text-align: right; }
    .nav-art.next .nav-dir { justify-content: flex-end; }

    /* ── SIDEBAR ──────────────────────────────────────── */
    .sidebar { display: flex; flex-direction: column; gap: 24px; }

    .sb-card {
      background: var(--white); border-radius: var(--radius);
      padding: 24px; box-shadow: var(--shadow);
    }
    .sb-card-title {
      font-size: 13px; font-weight: 700; color: var(--dark);
      text-transform: uppercase; letter-spacing: 1px;
      margin-bottom: 18px; padding-bottom: 12px;
      border-bottom: 2px solid var(--primary-pale);
      display: flex; align-items: center; gap: 8px;
    }
    .sb-card-title i { color: var(--primary); }

    /* Related news */
    .rel-item {
      display: flex; gap: 12px; text-decoration: none;
      padding: 12px 0; border-bottom: 1px solid #f0f4f8;
      transition: transform .2s;
    }
    .rel-item:last-child { border-bottom: none; padding-bottom: 0; }
    .rel-item:hover { transform: translateX(4px); }
    .rel-thumb {
      width: 72px; height: 64px; border-radius: 10px;
      overflow: hidden; flex-shrink: 0; background: var(--primary-pale);
    }
    .rel-thumb img { width: 100%; height: 100%; object-fit: cover; display: block; transition: transform .4s; }
    .rel-item:hover .rel-thumb img { transform: scale(1.08); }
    .rel-body h4 { font-size: 13px; font-weight: 600; color: var(--dark); line-height: 1.4; margin-bottom: 4px; }
    .rel-body span { font-size: 11px; color: var(--muted); display: flex; align-items: center; gap: 4px; }

    /* Info sekolah */
    .school-info { display: flex; flex-direction: column; gap: 12px; }
    .si-row {
      display: flex; align-items: flex-start; gap: 10px;
      font-size: 13px; color: var(--text);
    }
    .si-row i { color: var(--primary); margin-top: 2px; font-size: 13px; flex-shrink: 0; }

    /* Back button */
    .btn-back {
      display: inline-flex; align-items: center; gap: 8px;
      padding: 11px 20px; border-radius: 50px;
      background: var(--primary-pale); color: var(--primary);
      font-size: 13px; font-weight: 700; text-decoration: none;
      border: 1.5px solid rgba(14,90,173,.15);
      transition: background .2s, box-shadow .2s;
      width: 100%; justify-content: center;
    }
    .btn-back:hover { background: var(--primary); color: #fff; box-shadow: 0 4px 16px rgba(14,90,173,.3); }

    /* ── REVEAL ───────────────────────────────────────── */
    .reveal { opacity: 0; transform: translateY(20px); transition: opacity .6s ease, transform .6s ease; }
    .reveal.on { opacity: 1; transform: none; }

    /* ── RESPONSIVE ───────────────────────────────────── */
    @media (max-width: 1024px) {
      .detail-wrap { grid-template-columns: 1fr; }
      .sidebar { display: grid; grid-template-columns: 1fr 1fr; }
    }
    @media (max-width: 640px) {
      .detail-hero { height: 320px; }
      .detail-hero-content { padding: 24px 16px; }
      .artikel-body { padding: 24px 20px; }
      .detail-wrap { padding: 28px 16px 60px; }
      .nav-articles { grid-template-columns: 1fr; }
      .sidebar { grid-template-columns: 1fr; }
    }
  </style>
</head>
<body>

<?php include 'includes/navbar.php'; ?>

<!-- ══ HERO BANNER ════════════════════════════════════════════════════ -->
<div class="detail-hero">
  <img class="detail-hero-img"
       src="uploads/berita/<?= htmlspecialchars($data['gambar']) ?>"
       alt="<?= $judul ?>"
       onerror="this.src='';this.parentNode.style.background='linear-gradient(135deg,#0a3366,#0e5aad)';">
  <div class="detail-hero-overlay"></div>
  <div class="detail-hero-content">
    <div class="hero-breadcrumb">
      <a href="home.php"><i class="fas fa-home"></i> Beranda</a>
      <i class="fas fa-chevron-right"></i>
      <a href="home.php#berita">Berita</a>
      <i class="fas fa-chevron-right"></i>
      <span>Detail</span>
    </div>
    <div class="detail-tag"><i class="fas fa-newspaper"></i> Berita Sekolah</div>
    <h1><?= $judul ?></h1>
    <div class="detail-meta">
      <span><i class="fas fa-calendar-alt"></i> <?= $tanggal ?></span>
      <span><i class="fas fa-school"></i> HR.RAUF ISLAMIC SCHOOL</span>
    </div>
  </div>
</div>

<!-- ══ KONTEN UTAMA ════════════════════════════════════════════════════ -->
<div class="detail-wrap">

  <!-- ARTIKEL -->
  <main>
    <article class="artikel-body reveal">
      <div class="isi-berita">
        <?= $data['isi'] ?>
      </div>

      <!-- Share Bar -->
      <div class="share-bar">
        <span><i class="fas fa-share-alt" style="color:var(--primary);margin-right:4px;"></i> Bagikan:</span>
        <a class="share-btn wa"
           href="https://wa.me/?text=<?= urlencode($judul . ' - ' . (isset($_SERVER['HTTP_HOST']) ? 'https://'.$_SERVER['HTTP_HOST'].$_SERVER['REQUEST_URI'] : '')) ?>"
           target="_blank" rel="noopener">
          <i class="fab fa-whatsapp"></i> WhatsApp
        </a>
        <a class="share-btn fb"
           href="https://www.facebook.com/sharer/sharer.php?u=<?= urlencode(isset($_SERVER['HTTP_HOST']) ? 'https://'.$_SERVER['HTTP_HOST'].$_SERVER['REQUEST_URI'] : '') ?>"
           target="_blank" rel="noopener">
          <i class="fab fa-facebook-f"></i> Facebook
        </a>
        <button class="share-btn copy" onclick="copyLink(this)">
          <i class="fas fa-link"></i> Salin Link
        </button>
      </div>
    </article>

    <!-- Navigasi Prev / Next -->
    <?php if ($prev || $next): ?>
    <div class="nav-articles reveal" style="transition-delay:.1s">
      <?php if ($prev): ?>
      <a class="nav-art prev" href="berita-detail.php?id=<?= $prev['id'] ?>">
        <span class="nav-dir"><i class="fas fa-chevron-left"></i> Sebelumnya</span>
        <span class="nav-title"><?= htmlspecialchars(mb_strimwidth($prev['judul'], 0, 80, '…')) ?></span>
      </a>
      <?php else: ?>
      <div></div>
      <?php endif; ?>

      <?php if ($next): ?>
      <a class="nav-art next" href="berita-detail.php?id=<?= $next['id'] ?>">
        <span class="nav-dir">Selanjutnya <i class="fas fa-chevron-right"></i></span>
        <span class="nav-title"><?= htmlspecialchars(mb_strimwidth($next['judul'], 0, 80, '…')) ?></span>
      </a>
      <?php endif; ?>
    </div>
    <?php endif; ?>
  </main>

  <!-- SIDEBAR -->
  <aside class="sidebar">

    <!-- Tombol kembali -->
    <div class="sb-card reveal" style="transition-delay:.05s; padding:16px;">
      <a href="home.php" class="btn-back">
        <i class="fas fa-arrow-left"></i> Kembali ke Beranda
      </a>
    </div>

    <!-- Berita Terkait -->
    <?php if (!empty($related)): ?>
    <div class="sb-card reveal" style="transition-delay:.1s">
      <div class="sb-card-title"><i class="fas fa-newspaper"></i> Berita Terkait</div>
      <?php foreach ($related as $rel): ?>
      <a class="rel-item" href="berita-detail.php?id=<?= $rel['id'] ?>">
        <div class="rel-thumb">
          <img src="uploads/berita/<?= htmlspecialchars($rel['gambar']) ?>"
               alt="<?= htmlspecialchars($rel['judul']) ?>"
               onerror="this.parentNode.style.background='var(--primary-pale)';this.style.display='none';">
        </div>
        <div class="rel-body">
          <h4><?= htmlspecialchars(mb_strimwidth($rel['judul'], 0, 72, '…')) ?></h4>
          <span><i class="fas fa-calendar-alt"></i>
            <?= date('d M Y', strtotime($rel['created_at'] ?? 'now')) ?>
          </span>
        </div>
      </a>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <!-- Info Sekolah -->
    <div class="sb-card reveal" style="transition-delay:.15s">
      <div class="sb-card-title"><i class="fas fa-school"></i> Info Sekolah</div>
      <div class="school-info">
        <div class="si-row">
          <i class="fas fa-map-marker-alt"></i>
          <span>Jl. HR. Rauf, Kota, Indonesia</span>
        </div>
        <div class="si-row">
          <i class="fab fa-whatsapp"></i>
          <span>0812-xxxx-xxxx</span>
        </div>
        <div class="si-row">
          <i class="fas fa-envelope"></i>
          <span>info@hrrauf.sch.id</span>
        </div>
        <div class="si-row">
          <i class="fas fa-clock"></i>
          <span>Senin–Jumat, 07.00–15.00</span>
        </div>
      </div>
    </div>

  </aside>
</div>

<?php include 'includes/footer.php'; ?>

<script>
// Copy link
function copyLink(btn) {
  navigator.clipboard.writeText(window.location.href).then(() => {
    btn.innerHTML = '<i class="fas fa-check"></i> Tersalin!';
    btn.style.background = 'var(--green-light)';
    btn.style.color = '#15803d';
    setTimeout(() => {
      btn.innerHTML = '<i class="fas fa-link"></i> Salin Link';
      btn.style.background = '';
      btn.style.color = '';
    }, 2000);
  });
}

// Scroll reveal
const revealEls = document.querySelectorAll('.reveal');
const io = new IntersectionObserver(entries => {
  entries.forEach(e => { if (e.isIntersecting) { e.target.classList.add('on'); io.unobserve(e.target); } });
}, { threshold: 0.08 });
revealEls.forEach(el => io.observe(el));
</script>
</body>
</html>

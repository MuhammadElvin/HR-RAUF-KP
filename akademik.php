<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Akademik - HR.RAUF ISLAMIC SCHOOL</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="style.css">
  <link rel="icon" type="image/png" href="hr rauf.png">
  <style>
    /* ── Variables ─────────────────────────────────────────── */
    :root {
      --primary: #1a73e8;
      --primary-dark: #1557b0;
      --primary-light: #e8f0fe;
      --accent: #0fb76b;
      --accent-light: #e6f9f1;
      --warning: #f59e0b;
      --text: #1e293b;
      --text-muted: #64748b;
      --border: #e2e8f0;
      --bg: #f8fafc;
      --white: #ffffff;
      --shadow: 0 4px 20px rgba(0,0,0,.08);
      --radius: 16px;
    }

    /* ── Hero ──────────────────────────────────────────────── */
    .akd-hero {
      background: linear-gradient(135deg, #1a73e8 0%, #0d47a1 100%);
      color: #fff; padding: 80px 24px 100px; text-align: center; position: relative; overflow: hidden;
    }
    .akd-hero::before {
      content: ''; position: absolute; inset: 0;
      background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.04'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
    }
    .akd-hero .hero-badge {
      display: inline-flex; align-items: center; gap: 8px;
      background: rgba(255,255,255,.15); backdrop-filter: blur(10px);
      border: 1px solid rgba(255,255,255,.25); border-radius: 30px;
      padding: 6px 18px; font-size: 13px; font-weight: 500; margin-bottom: 18px; margin-top: 38px;
    }
    .akd-hero h1 { font-size: clamp(24px, 5vw, 42px); font-weight: 700; margin-bottom: 14px; line-height: 1.2; }
    .akd-hero p  { font-size: 15px; opacity: .85; max-width: 520px; margin: 0 auto 32px; line-height: 1.7; }
    .hero-stats {
      display: flex; justify-content: center; gap: 12px; flex-wrap: wrap;
    }
    .hero-stat {
      background: rgba(255,255,255,.12); backdrop-filter: blur(10px);
      border: 1px solid rgba(255,255,255,.2); border-radius: 14px;
      padding: 14px 24px; min-width: 110px;
    }
    .hero-stat .val { font-size: 24px; font-weight: 700; line-height: 1; }
    .hero-stat .lbl { font-size: 11px; opacity: .75; margin-top: 4px; text-transform: uppercase; letter-spacing: .5px; }

    /* ── Wave separator ────────────────────────────────────── */
    .wave-sep { display: block; margin-top: -2px; }

    /* ── Section wrapper ───────────────────────────────────── */
    .akd-section { padding: 60px 24px; max-width: 1200px; margin : 0 auto; }
    .section-label {
      display: inline-flex; align-items: center; gap: 8px;
      background: var(--primary-light); color: var(--primary);
      border-radius: 20px; padding: 5px 16px; font-size: 12px; font-weight: 600;
      text-transform: uppercase; letter-spacing: .5px; margin-bottom: 10px;
    }
    .section-title { font-size: clamp(20px, 3vw, 28px); font-weight: 700; color: var(--text); margin-bottom: 6px; }
    .section-desc { font-size: 14px; color: var(--text-muted); margin-bottom: 36px; max-width: 520px; }

    /* ── Kelas tabs ────────────────────────────────────────── */
    .kelas-tabs {
      display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 24px;
    }
    .kelas-tab {
      padding: 8px 20px; border-radius: 30px; border: 2px solid var(--border);
      background: var(--white); color: var(--text-muted); font-size: 13px;
      font-weight: 500; cursor: pointer; font-family: Poppins, sans-serif;
      transition: .2s;
    }
    .kelas-tab:hover { border-color: var(--primary); color: var(--primary); }
    .kelas-tab.active { background: var(--primary); border-color: var(--primary); color: #fff; }

    /* ── Mapel panel ───────────────────────────────────────── */
    .kelas-panel { display: none; }
    .kelas-panel.active { display: block; animation: fadeUp .3s ease; }
    @keyframes fadeUp { from { opacity:0; transform:translateY(12px); } to { opacity:1; transform:translateY(0); } }

    .mapel-grid {
      display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 16px;
    }
    .mapel-card {
      background: var(--white); border-radius: var(--radius); padding: 20px 22px;
      box-shadow: var(--shadow); display: flex; align-items: center; gap: 16px;
      transition: transform .2s, box-shadow .2s;
    }
    .mapel-card:hover { transform: translateY(-3px); box-shadow: 0 8px 28px rgba(0,0,0,.12); }
    .mapel-icon {
      width: 48px; height: 48px; border-radius: 14px;
      display: flex; align-items: center; justify-content: center;
      font-size: 20px; flex-shrink: 0;
    }
    .mapel-info .name { font-size: 14px; font-weight: 600; color: var(--text); }
    .mapel-info .jam {
      display: inline-flex; align-items: center; gap: 4px; margin-top: 5px;
      background: var(--primary-light); color: var(--primary);
      padding: 2px 10px; border-radius: 20px; font-size: 11px; font-weight: 600;
    }
    .empty-state {
      text-align: center; padding: 48px; color: var(--text-muted); font-size: 14px;
      background: var(--white); border-radius: var(--radius); box-shadow: var(--shadow);
    }

    /* ── Icon colors per mapel ─────────────────────────────── */
    .ic-blue   { background: #eff6ff; color: #2563eb; }
    .ic-green  { background: #f0fdf4; color: #16a34a; }
    .ic-orange { background: #fff7ed; color: #ea580c; }
    .ic-purple { background: #faf5ff; color: #9333ea; }
    .ic-red    { background: #fff1f2; color: #e11d48; }
    .ic-teal   { background: #f0fdfa; color: #0d9488; }
    .ic-pink   { background: #fdf4ff; color: #c026d3; }
    .ic-yellow { background: #fefce8; color: #ca8a04; }

    /* ── Ekskul ────────────────────────────────────────────── */
    .ekskul-grid {
      display: grid; grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); gap: 20px;
    }
    .ekskul-card {
      background: var(--white); border-radius: var(--radius); padding: 24px;
      box-shadow: var(--shadow); transition: transform .2s, box-shadow .2s;
      border-top: 4px solid transparent;
    }
    .ekskul-card:hover { transform: translateY(-4px); box-shadow: 0 10px 30px rgba(0,0,0,.12); }
    .ekskul-card:nth-child(6n+1) { border-top-color: #2563eb; }
    .ekskul-card:nth-child(6n+2) { border-top-color: #059669; }
    .ekskul-card:nth-child(6n+3) { border-top-color: #d97706; }
    .ekskul-card:nth-child(6n+4) { border-top-color: #dc2626; }
    .ekskul-card:nth-child(6n+5) { border-top-color: #7c3aed; }
    .ekskul-card:nth-child(6n+6) { border-top-color: #0891b2; }
    .ekskul-icon { font-size: 32px; margin-bottom: 12px; }
    .ekskul-name { font-size: 15px; font-weight: 700; color: var(--text); margin-bottom: 6px; }
    .ekskul-desc { font-size: 13px; color: var(--text-muted); line-height: 1.6; }

    /* ── Kalender Akademik ─────────────────────────────────── */
    .akd-bg { background: #f1f5f9; }
    .kalender-grid {
      display: grid; grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); gap: 20px;
    }
    .kal-card {
      background: var(--white); border-radius: var(--radius); padding: 24px;
      box-shadow: var(--shadow);
    }
    .kal-card .kal-head {
      display: flex; align-items: center; gap: 12px; margin-bottom: 18px;
    }
    .kal-icon {
      width: 44px; height: 44px; border-radius: 12px;
      display: flex; align-items: center; justify-content: center; font-size: 20px;
    }
    .kal-card h3 { font-size: 14px; font-weight: 700; color: var(--text); }
    .kal-list { list-style: none; padding: 0; margin: 0; }
    .kal-list li {
      display: flex; align-items: flex-start; gap: 8px;
      padding: 8px 0; border-bottom: 1px solid #f1f5f9; font-size: 13px; color: var(--text-muted);
    }
    .kal-list li:last-child { border-bottom: none; }
    .kal-list li::before { content: '•'; color: var(--primary); font-size: 18px; line-height: 1; flex-shrink: 0; }

    /* ── Responsive ────────────────────────────────────────── */
    @media (max-width: 640px) {
      .akd-section { padding: 40px 16px; }
      .hero-stats { gap: 8px; }
      .hero-stat { padding: 10px 16px; min-width: 90px; }
    }
  </style>
</head>
<body>

<?php
include 'config.php';

// Ambil mata pelajaran dikelompokkan per kelas
$mapel_by_kelas = [];
$res = mysqli_query($connect, "SELECT * FROM mata_pelajaran ORDER BY kelas, nama");
while ($row = mysqli_fetch_assoc($res)) {
    $mapel_by_kelas[$row['kelas']][] = $row;
}

// Total mapel & kelas aktif
$total_mapel = 0;
foreach ($mapel_by_kelas as $list) $total_mapel += count($list);
$kelas_aktif = count($mapel_by_kelas);

// Ambil ekstrakulikuler
$ekskul = [];
$res2 = mysqli_query($connect, "SELECT * FROM ekstrakulikuler ORDER BY id");
while ($row = mysqli_fetch_assoc($res2)) $ekskul[] = $row;

// Palet ikon mapel berdasar urutan
$icons = [
  ['fas fa-calculator','ic-blue'],
  ['fas fa-book','ic-green'],
  ['fas fa-flask','ic-orange'],
  ['fas fa-globe','ic-purple'],
  ['fas fa-paint-brush','ic-red'],
  ['fas fa-running','ic-teal'],
  ['fas fa-music','ic-pink'],
  ['fas fa-quran','ic-yellow'],
];

// Ikon ekskul
$ekskul_icons = ['🏹','🎨','🖌️','🎤','🥋','🥊','🏕️','⚽','🏀','🎸','🌿','🔬'];
?>

<?php include 'includes/navbar.php'; ?>

<!-- HERO -->
<section class="akd-hero">
  <div class="hero-badge">
    <i class="fas fa-graduation-cap"></i> Program Akademik
  </div>
  <h1>Kurikulum & Kegiatan<br>HR.RAUF ISLAMIC SCHOOL</h1>
  <p>Informasi lengkap jadwal mata pelajaran, ekstrakurikuler, dan kalender akademik sekolah kami</p>
  <div class="hero-stats">
    <div class="hero-stat">
      <div class="val"><?= $kelas_aktif ?></div>
      <div class="lbl">Kelas</div>
    </div>
    <div class="hero-stat">
      <div class="val"><?= $total_mapel ?></div>
      <div class="lbl">Mata Pelajaran</div>
    </div>
    <div class="hero-stat">
      <div class="val"><?= count($ekskul) ?></div>
      <div class="lbl">Ekskul</div>
    </div>
  </div>
</section>

<svg class="wave-sep" viewBox="0 0 1440 60" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none" style="background:#1a73e8;">
  <path d="M0,0 C360,60 1080,60 1440,0 L1440,60 L0,60 Z" fill="#f8fafc"/>
</svg>

<!-- ══ MATA PELAJARAN ══════════════════════════════════════ -->
<section class="akd-section">
  <div class="section-label"><i class="fas fa-chalkboard"></i> Kurikulum</div>
  <h2 class="section-title">Jadwal Mata Pelajaran</h2>
  <p class="section-desc">Pilih kelas untuk melihat daftar mata pelajaran dan alokasi jam per minggu</p>

  <!-- Kelas Tabs -->
  <div class="kelas-tabs">
    <?php for ($k = 1; $k <= 6; $k++): ?>
      <button class="kelas-tab <?= $k === 1 ? 'active' : '' ?>"
              onclick="switchKelas(<?= $k ?>, this)">
        Kelas <?= $k ?>
      </button>
    <?php endfor; ?>
  </div>

  <!-- Panel per kelas -->
  <?php for ($k = 1; $k <= 6; $k++): ?>
  <div class="kelas-panel <?= $k === 1 ? 'active' : '' ?>" id="panel-kelas-<?= $k ?>">
    <?php if (!empty($mapel_by_kelas[$k])): ?>
      <div class="mapel-grid">
        <?php $idx = 0; foreach ($mapel_by_kelas[$k] as $mp):
          $ic = $icons[$idx % count($icons)]; $idx++; ?>
          <div class="mapel-card">
            <div class="mapel-icon <?= $ic[1] ?>">
              <i class="<?= $ic[0] ?>"></i>
            </div>
            <div class="mapel-info">
              <div class="name"><?= htmlspecialchars($mp['nama']) ?></div>
              <span class="jam"><i class="fas fa-clock" style="font-size:10px;"></i> <?= $mp['jam_per_minggu'] ?> jam/minggu</span>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <div class="empty-state">
        <i class="fas fa-inbox" style="font-size:36px;margin-bottom:12px;display:block;opacity:.4;"></i>
        Data mata pelajaran kelas <?= $k ?> belum tersedia
      </div>
    <?php endif; ?>
  </div>
  <?php endfor; ?>
</section>

<!-- ══ EKSTRAKULIKULER ═════════════════════════════════════ -->
<div class="akd-bg">
  <section class="akd-section">
    <div class="section-label" style="background:#e6f9f1;color:#059669;"><i class="fas fa-running"></i> Kegiatan</div>
    <h2 class="section-title">Ekstrakurikuler</h2>
    <p class="section-desc">Berbagai kegiatan pengembangan diri di luar jam pelajaran untuk siswa kami</p>

    <?php if (!empty($ekskul)): ?>
    <div class="ekskul-grid">
      <?php foreach ($ekskul as $i => $e): ?>
        <div class="ekskul-card">
          <div class="ekskul-icon"><?= $ekskul_icons[$i % count($ekskul_icons)] ?></div>
          <div class="ekskul-name"><?= htmlspecialchars($e['nama']) ?></div>
          <?php if (!empty($e['deskripsi'])): ?>
            <p class="ekskul-desc"><?= htmlspecialchars($e['deskripsi']) ?></p>
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
    </div>
    <?php else: ?>
      <div class="empty-state">Belum ada data ekstrakurikuler</div>
    <?php endif; ?>
  </section>
</div>

<!-- ══ KALENDER AKADEMIK ═══════════════════════════════════ -->
<section class="akd-section">
  <div class="section-label"><i class="fas fa-calendar-alt"></i> Jadwal</div>
  <h2 class="section-title">Kalender Akademik</h2>
  <p class="section-desc">Informasi penting mengenai jadwal kegiatan akademik tahun ajaran 2026/2027</p>

  <div class="kalender-grid">
    <div class="kal-card">
      <div class="kal-head">
        <div class="kal-icon" style="background:#eff6ff;"><span style="font-size:22px;">📅</span></div>
        <h3>Kalender Akademik</h3>
      </div>
      <ul class="kal-list">
        <li>Awal Tahun Ajaran: 15 Juli 2026</li>
        <li>Ujian Tengah Semester: Oktober 2026</li>
        <li>Ujian Akhir Semester: Desember 2026</li>
        <li>Pembagian Rapor: 20 Desember 2026</li>
      </ul>
    </div>

    <div class="kal-card">
      <div class="kal-head">
        <div class="kal-icon" style="background:#f0fdf4;"><span style="font-size:22px;">🏫</span></div>
        <h3>Hari Efektif Sekolah</h3>
      </div>
      <ul class="kal-list">
        <li>Senin – Jumat: Hari aktif belajar</li>
        <li>Jam Masuk: 07.00 WIB</li>
        <li>Jam Pulang: 13.00 WIB</li>
        <li>Sabtu: Ekstrakurikuler</li>
      </ul>
    </div>

    <div class="kal-card">
      <div class="kal-head">
        <div class="kal-icon" style="background:#fff7ed;"><span style="font-size:22px;">🌴</span></div>
        <h3>Libur Semester</h3>
      </div>
      <ul class="kal-list">
        <li>Libur Semester 1: 21 Des – 5 Jan</li>
        <li>Libur Semester 2: 25 Juni – 10 Juli</li>
        <li>Libur Nasional: mengikuti kalender pemerintah</li>
      </ul>
    </div>

    <div class="kal-card">
      <div class="kal-head">
        <div class="kal-icon" style="background:#faf5ff;"><span style="font-size:22px;">📝</span></div>
        <h3>Jenis Ujian</h3>
      </div>
      <ul class="kal-list">
        <li>Ujian Tengah Semester (UTS)</li>
        <li>Ujian Akhir Semester (UAS)</li>
        <li>Ujian Praktik</li>
        <li>Ujian Sekolah</li>
      </ul>
    </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>

<script>
function switchKelas(k, btn) {
  document.querySelectorAll('.kelas-panel').forEach(p => p.classList.remove('active'));
  document.querySelectorAll('.kelas-tab').forEach(b => b.classList.remove('active'));
  document.getElementById('panel-kelas-' + k).classList.add('active');
  btn.classList.add('active');
}
</script>
</body>
</html>
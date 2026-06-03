<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kontak - SD Tahfidz Al-Quran HR.RAUF</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="style.css">
  <link rel="icon" type="image/png" href="hr rauf.png">
  <style>
    :root {
      --primary: #1a6fc4;
      --primary-dark: #155da0;
      --primary-light: #e8f1fb;
      --success: #16a34a;
      --success-light: #f0fdf4;
      --error: #dc2626;
      --error-light: #fef2f2;
      --gray-50: #f8fafc;
      --gray-100: #f1f5f9;
      --gray-200: #e2e8f0;
      --gray-400: #94a3b8;
      --gray-600: #475569;
      --gray-800: #1e293b;
      --shadow-sm: 0 1px 3px rgba(0,0,0,0.08);
      --shadow-md: 0 4px 20px rgba(0,0,0,0.10);
      --shadow-lg: 0 8px 40px rgba(0,0,0,0.12);
      --radius: 16px;
      --radius-sm: 10px;
    }

    * { box-sizing: border-box; }
    body { padding-top: 70px; font-family: 'Poppins', sans-serif; background: #f4f7fb; }

    /* ── HERO BANNER ── */
    .kontak-hero {
      background: linear-gradient(135deg, #1a6fc4 0%, #0e4a8a 60%, #0a3366 100%);
      padding: 60px 20px 80px;
      text-align: center;
      position: relative;
      overflow: hidden;
    }
    .kontak-hero::before {
      content: '';
      position: absolute; inset: 0;
      background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.04'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
    }
    .kontak-hero h1 {
      font-size: 36px; font-weight: 700; color: #fff; margin-bottom: 10px;
      position: relative;
    }
    .kontak-hero p {
      font-size: 15px; color: rgba(255,255,255,0.80); max-width: 520px;
      margin: 0 auto; line-height: 1.7; position: relative;
    }
    .hero-badge {
      display: inline-flex; align-items: center; gap: 6px;
      background: rgba(255,255,255,0.15); border: 1px solid rgba(255,255,255,0.25);
      border-radius: 50px; padding: 6px 16px; font-size: 12px; color: #fff;
      margin-bottom: 18px; backdrop-filter: blur(4px); position: relative;
    }

    /* ── LAYOUT ── */
    .kontak-wrap {
      max-width: 1140px; margin: -36px auto 60px;
      padding: 0 20px; position: relative; z-index: 2;
    }
    .kontak-grid {
      display: grid; grid-template-columns: 1fr 1.1fr; gap: 28px;
    }

    /* ── CARD BASE ── */
    .k-card {
      background: #fff; border-radius: var(--radius);
      box-shadow: var(--shadow-md); overflow: hidden;
    }
    .k-card-header {
      padding: 22px 26px 18px;
      border-bottom: 1px solid var(--gray-100);
      display: flex; align-items: center; gap: 12px;
    }
    .k-card-header .icon-box {
      width: 42px; height: 42px; border-radius: 10px;
      background: var(--primary-light);
      display: flex; align-items: center; justify-content: center;
      color: var(--primary); font-size: 18px; flex-shrink: 0;
    }
    .k-card-header h3 { font-size: 16px; font-weight: 600; color: var(--gray-800); margin: 0; }
    .k-card-header p { font-size: 12px; color: var(--gray-400); margin: 2px 0 0; }
    .k-card-body { padding: 22px 26px; }

    /* ── INFO ITEMS ── */
    .info-list { list-style: none; padding: 0; margin: 0; }
    .info-list li {
      display: flex; gap: 14px; align-items: flex-start;
      padding: 13px 0; border-bottom: 1px solid var(--gray-100);
    }
    .info-list li:last-child { border-bottom: none; }
    .info-icon {
      width: 36px; height: 36px; border-radius: 8px; flex-shrink: 0;
      display: flex; align-items: center; justify-content: center;
      font-size: 15px;
    }
    .info-icon.loc  { background: #fff3e0; color: #e65100; }
    .info-icon.tel  { background: #e8f5e9; color: #2e7d32; }
    .info-icon.mail { background: #e3f2fd; color: #1565c0; }
    .info-icon.time { background: #f3e5f5; color: #6a1b9a; }
    
    /* Warna Media Sosial */
    .info-icon.instagram { background: #fdf2f8; color: #db2777; }
    .info-icon.youtube   { background: #fff5f5; color: #dc2626; }
    .info-icon.facebook  { background: #eff6ff; color: #1d4ed8; }

    .info-text strong { display: block; font-size: 13px; font-weight: 600; color: var(--gray-800); }
    .info-text span   { font-size: 12px; color: var(--gray-600); line-height: 1.6; }
    .info-text a { color: var(--primary); text-decoration: none; font-size: 12px; transition: color 0.2s; }
    .info-text a:hover { color: var(--primary-dark); text-decoration: underline; }

    /* ── QUICK ACTION CARDS ── */
    .quick-actions { display: flex; gap: 10px; margin-top: 6px; }
    .qa-card {
      flex: 1; border-radius: 12px; padding: 16px 12px;
      text-align: center; text-decoration: none; transition: transform .2s, box-shadow .2s;
      border: 1px solid transparent;
    }
    .qa-card:hover { transform: translateY(-3px); box-shadow: var(--shadow-md); }
    .qa-card.green  { background: #f0fdf4; border-color: #bbf7d0; }
    .qa-card.blue   { background: #eff6ff; border-color: #bfdbfe; }
    .qa-card.purple { background: #faf5ff; border-color: #e9d5ff; }
    .qa-card .qa-icon { font-size: 24px; margin-bottom: 6px; display: block; }
    .qa-card h4 { font-size: 12px; font-weight: 600; color: var(--gray-800); margin: 0 0 4px; }
    .qa-card p  { font-size: 11px; color: var(--gray-600); margin: 0 0 10px; line-height: 1.4; }
    .qa-card .qa-btn {
      display: inline-block; padding: 5px 12px; border-radius: 6px;
      font-size: 11px; font-weight: 600; color: #fff; background: var(--primary);
      text-decoration: none;
    }

    /* ── MAP ── */
    .map-section { margin-top: 22px; }
    .map-section h4 { font-size: 14px; font-weight: 600; color: var(--gray-800); margin-bottom: 10px;
      display: flex; align-items: center; gap: 6px; }
    .map-frame {
      width: 100%; height: 220px; border: none;
      border-radius: 12px; display: block;
      box-shadow: var(--shadow-sm);
    }

    /* ── FORM ── */
    .form-header-badge {
      display: inline-flex; align-items: center; gap: 6px;
      background: var(--primary-light); color: var(--primary);
      border-radius: 6px; padding: 4px 10px; font-size: 11px; font-weight: 600;
      margin-bottom: 6px;
    }
    .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
    .fg { display: flex; flex-direction: column; gap: 5px; margin-bottom: 14px; }
    .fg label { font-size: 12px; font-weight: 600; color: var(--gray-800); }
    .fg label span { color: var(--error); }
    .fg input, .fg textarea, .fg select {
      padding: 10px 13px; border: 1.5px solid var(--gray-200);
      border-radius: 9px; font-family: 'Poppins', sans-serif;
      font-size: 13px; color: var(--gray-800); background: #fff;
      transition: border-color .2s, box-shadow .2s;
    }
    .fg input:focus, .fg textarea:focus, .fg select:focus {
      border-color: var(--primary); outline: none;
      box-shadow: 0 0 0 3px rgba(26,111,196,0.12);
    }
    .fg input::placeholder, .fg textarea::placeholder { color: var(--gray-400); font-size: 12px; }
    .fg textarea { resize: vertical; min-height: 110px; }

    .topik-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; margin-top: 2px; }
    .topik-item { position: relative; }
    .topik-item input[type="radio"] { position: absolute; opacity: 0; width: 0; }
    .topik-item label {
      display: flex; align-items: center; gap: 8px;
      padding: 9px 12px; border: 1.5px solid var(--gray-200);
      border-radius: 9px; cursor: pointer; font-size: 12px;
      color: var(--gray-600); transition: all .2s; font-weight: 500;
    }
    .topik-item input:checked + label {
      border-color: var(--primary); background: var(--primary-light);
      color: var(--primary); font-weight: 600;
    }
    .topik-item label .ti { font-size: 15px; }

    .char-count { font-size: 11px; color: var(--gray-400); text-align: right; margin-top: 3px; }
    .char-count.warn { color: #e65100; }

    .btn-kirim {
      width: 100%; padding: 13px; background: var(--primary);
      color: #fff; border: none; border-radius: 10px; font-family: 'Poppins', sans-serif;
      font-size: 14px; font-weight: 600; cursor: pointer;
      display: flex; align-items: center; justify-content: center; gap: 8px;
      transition: background .2s, transform .15s, box-shadow .2s;
      box-shadow: 0 4px 14px rgba(26,111,196,0.30);
    }
    .btn-kirim:hover { background: var(--primary-dark); transform: translateY(-1px); box-shadow: 0 6px 20px rgba(26,111,196,0.35); }
    .btn-kirim:active { transform: translateY(0); }

    /* ── ALERTS ── */
    .alert {
      display: flex; align-items: flex-start; gap: 10px;
      padding: 12px 16px; border-radius: 10px;
      margin-bottom: 18px; font-size: 13px; font-weight: 500;
      animation: fadeIn .3s ease;
    }
    .alert-success { background: var(--success-light); color: var(--success); border: 1px solid #bbf7d0; }
    .alert-error   { background: var(--error-light);   color: var(--error);   border: 1px solid #fecaca; }
    .alert i { font-size: 16px; margin-top: 1px; flex-shrink: 0; }
    @keyframes fadeIn { from { opacity:0; transform:translateY(-6px); } to { opacity:1; transform:none; } }

    .privacy-note {
      display: flex; align-items: center; gap: 6px;
      font-size: 11px; color: var(--gray-400); margin-top: 12px;
    }

    /* ── RESPONSIVE ── */
    @media (max-width: 900px) {
      .kontak-grid { grid-template-columns: 1fr; }
      .kontak-hero h1 { font-size: 26px; }
    }
    @media (max-width: 540px) {
      .form-row, .topik-grid { grid-template-columns: 1fr; }
      .quick-actions { flex-direction: column; }
    }
  </style>
</head>
<body>

<?php
include 'config.php';
$pesan_status = '';
$form_data = ['nama'=>'','email'=>'','topik'=>'','pesan'=>''];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['kirim_pesan'])) {
    $nama  = trim(mysqli_real_escape_string($connect, $_POST['nama']  ?? ''));
    $email = trim(mysqli_real_escape_string($connect, $_POST['email'] ?? ''));
    $topik = trim(mysqli_real_escape_string($connect, $_POST['topik'] ?? ''));
    $msg   = trim(mysqli_real_escape_string($connect, $_POST['pesan'] ?? ''));

    // Simpan form data agar tidak hilang saat error
    $form_data = ['nama'=>$_POST['nama'],'email'=>$_POST['email'],'topik'=>$_POST['topik'],'pesan'=>$_POST['pesan']];

    if ($nama && $email && $msg) {
        // Gabungkan topik ke pesan jika ada
        $pesan_db = $topik ? "[$topik] $msg" : $msg;

        $sql = "INSERT INTO konsultasi (nama, email, pesan, status, created_at)
                VALUES ('$nama','$email','$pesan_db','belum_dibaca', NOW())";

        if (mysqli_query($connect, $sql)) {
            $pesan_status = '<div class="alert alert-success">
                <i class="fas fa-circle-check"></i>
                <div><strong>Pesan berhasil dikirim!</strong><br>
                Terima kasih, kami akan merespons dalam 1×24 jam kerja.</div>
            </div>';
            $form_data = ['nama'=>'','email'=>'','topik'=>'','pesan'=>'']; // reset form
        } else {
            $pesan_status = '<div class="alert alert-error">
                <i class="fas fa-circle-exclamation"></i>
                <div><strong>Gagal mengirim pesan.</strong><br>
                Terjadi kesalahan teknis. Silakan coba beberapa saat lagi.</div>
            </div>';
        }
    } else {
        $pesan_status = '<div class="alert alert-error">
            <i class="fas fa-circle-exclamation"></i>
            <div><strong>Semua field wajib diisi.</strong><br>
            Mohon lengkapi nama, email, dan isi pesan Anda.</div>
        </div>';
    }
}
?>

<?php include 'includes/navbar.php'; ?>

<section class="kontak-hero">
  <span class="hero-badge"><i class="fas fa-headset"></i> Kami siap membantu Anda</span>
  <h1>Hubungi Kami</h1>
  <p>Punya pertanyaan seputar pendaftaran, program unggulan, atau kegiatan sekolah? Jangan ragu untuk menghubungi kami.</p>
</section>

<div class="kontak-wrap">
  <div class="kontak-grid">

    <div>

      <div class="k-card" style="margin-bottom:22px;">
        <div class="k-card-header">
          <div class="icon-box"><i class="fas fa-address-card"></i></div>
          <div>
            <h3>Informasi Kontak</h3>
            <p>Detail lengkap untuk menghubungi kami</p>
          </div>
        </div>
        <div class="k-card-body" style="padding-top:10px;padding-bottom:10px;">
          <ul class="info-list">
            
            <li>
              <div class="info-icon instagram"><i class="fab fa-instagram"></i></div>
              <div class="info-text">
                <strong>Instagram</strong>
                <a href="https://instagram.com/username_ig" target="_blank">@sdtqhr.rauf</a>
              </div>
            </li>
            <li>
              <div class="info-icon youtube"><i class="fab fa-youtube"></i></div>
              <div class="info-text">
                <strong>YouTube</strong>
                <a href="https://youtube.com/c/username_youtube" target="_blank">SD Tahfidz Al-Quran HR.RAUF</a>
              </div>
            </li>
            <li>
              <div class="info-icon facebook"><i class="fab fa-facebook-f"></i></div>
              <div class="info-text">
                <strong>Facebook</strong>
                <a href="https://facebook.com/username_fb" target="_blank">SDTQ HR RAUF</a>
              </div>
            </li>

            <li>
              <div class="info-icon tel"><i class="fas fa-phone"></i></div>
              <div class="info-text">
                <strong>Telepon / WhatsApp</strong>
                <span>08882 14000 840<br>Senin–Jumat: 07.00–16.00 WIB</span>
              </div>
            </li>

            <li>
              <div class="info-icon mail"><i class="fas fa-envelope"></i></div>
              <div class="info-text">
                <strong>Email</strong>
                <span>sdtqhr.rauf@gmail.com</span>
              </div>
            </li>

            <li>
              <div class="info-icon loc"><i class="fas fa-location-dot"></i></div>
              <div class="info-text">
                <strong>Alamat</strong>
                <span>Jl. Kubis IVB RT 006/005 Pondok Cabe Ilir,<br>Pamulang, Tangerang Selatan, Banten</span>
              </div>
            </li>

            <li>
              <div class="info-icon time"><i class="fas fa-clock"></i></div>
              <div class="info-text">
                <strong>Jam Operasional</strong>
                <span>Senin – Kamis: 07.00 – 16.00 WIB<br>Jumat: 07.00 – 11.00 WIB<br>Sabtu-Ahad & Libur Nasional: Tutup</span>
              </div>
            </li>

          </ul>
        </div>
      </div>

      <div class="k-card" style="margin-bottom:22px;">
        <div class="k-card-header">
          <div class="icon-box" style="background:#fff3e0;color:#e65100;"><i class="fas fa-bolt"></i></div>
          <div>
            <h3>Layanan Cepat</h3>
            <p>Akses langsung ke layanan kami</p>
          </div>
        </div>
        <div class="k-card-body">
          <div class="quick-actions">
            <a href="daftar-siswa.php" class="qa-card green">
              <span class="qa-icon"><i class="fa-solid fa-file-pen"></i></span>
              <h4>Pendaftaran</h4>
              <p>Daftar siswa baru secara online</p>
              <span class="qa-btn">Daftar</span>
            </a>
            <a href="konsultasi.php" class="qa-card blue">
              <span class="qa-icon"><i class="fa-solid fa-phone-volume"></i></span>
              <h4>Konsultasi</h4>
              <p>Konsultasi pendidikan gratis</p>
              <span class="qa-btn">Mulai</span>
            </a>
            <a href="kunjungan.php" class="qa-card purple">
              <span class="qa-icon"><i class="fa-solid fa-house"></i></span>
              <h4>Kunjungan</h4>
              <p>Jadwalkan kunjungan ke sekolah</p>
              <span class="qa-btn">Jadwal</span>
            </a>
          </div>
        </div>
      </div>

      <div class="k-card">
        <div class="k-card-header">
          <div class="icon-box" style="background:#fff8e1;color:#f57c00;"><i class="fas fa-map-location-dot"></i></div>
          <div>
            <h3>Lokasi Sekolah</h3>
            <p>Temukan kami di Google Maps</p>
          </div>
        </div>
        <div class="k-card-body">
          <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d253799.2526448167!2d106.49894667243115!3d-6.314419036851674!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69ef8a41db7e75%3A0xa96851dfd1971def!2sSD%20TAHFIDZ%20AL%20QURAN%20HR.RAUF!5e0!3m2!1sid!2sid!4v1779463358054!5m2!1sid!2sid" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
      </div>

    </div><div class="k-card">
      <div class="k-card-header">
        <div class="icon-box"><i class="fas fa-paper-plane"></i></div>
        <div>
          <h3>Kirim Pesan</h3>
          <p>Kami akan membalas dalam 1×24 jam kerja</p>
        </div>
      </div>
      <div class="k-card-body">

        <span class="form-header-badge"><i class="fas fa-shield-halved"></i> Pesan Anda aman & terjaga privasinya</span>

        <?= $pesan_status ?>

        <form method="POST" action="" id="kontakForm">
          <div class="form-row">
            <div class="fg">
              <label>Nama Lengkap <span>*</span></label>
              <input type="text" name="nama" placeholder="Contoh: Budi Santoso"
                     value="<?= htmlspecialchars($form_data['nama']) ?>" required>
            </div>
            <div class="fg">
              <label>Alamat Email <span>*</span></label>
              <input type="email" name="email" placeholder="nama@email.com"
                     value="<?= htmlspecialchars($form_data['email']) ?>" required>
            </div>
          </div>

          <div class="fg">
            <label>Topik Pesan</label>
            <div class="topik-grid">
              <?php
              $topik_options = [
                ['val'=>'Informasi Pendaftaran', 'icon'=>'<i class="fa-solid fa-file"></i>'],
                ['val'=>'Program Unggulan',      'icon'=>'<i class="fa-solid fa-trophy"></i>'],
                ['val'=>'Biaya & Beasiswa',      'icon'=>'<i class="fa-solid fa-sack-dollar"></i>'],
                ['val'=>'Lainnya',               'icon'=>'<i class="fa-solid fa-message"></i>'],
              ];
              foreach ($topik_options as $t):
                $checked = ($form_data['topik'] === $t['val']) ? 'checked' : '';
              ?>
              <div class="topik-item">
                <input type="radio" name="topik" id="topik_<?= md5($t['val']) ?>"
                       value="<?= $t['val'] ?>" <?= $checked ?>>
                <label for="topik_<?= md5($t['val']) ?>">
                  <span class="ti"><?= $t['icon'] ?></span> <?= $t['val'] ?>
                </label>
              </div>
              <?php endforeach; ?>
            </div>
          </div>

          <div class="fg">
            <label>Pesan / Pertanyaan <span>*</span></label>
            <textarea name="pesan" id="pesanInput" maxlength="1000"
              placeholder="Tuliskan pesan, pertanyaan, atau saran Anda di sini..." required><?= htmlspecialchars($form_data['pesan']) ?></textarea>
            <div class="char-count" id="charCount">0 / 1000 karakter</div>
          </div>

          <button type="submit" name="kirim_pesan" class="btn-kirim">
            <i class="fas fa-paper-plane"></i> Kirim Pesan Sekarang
          </button>

          <p class="privacy-note">
            <i class="fas fa-lock"></i>
            Data Anda hanya digunakan untuk keperluan komunikasi dan tidak disebarkan kepada pihak ketiga.
          </p>
        </form>

      </div>
    </div></div>
</div><?php include 'includes/footer.php'; ?>

<script>
// Char counter
const pesanInput = document.getElementById('pesanInput');
const charCount  = document.getElementById('charCount');
if (pesanInput) {
  const updateCount = () => {
    const len = pesanInput.value.length;
    charCount.textContent = len + ' / 1000 karakter';
    charCount.classList.toggle('warn', len > 900);
  };
  pesanInput.addEventListener('input', updateCount);
  updateCount();
}
</script>
</body>
</html>
<?php
session_name('SISWASESS');
session_start();

// Proteksi: harus sudah login sebagai siswa
if (!isset($_SESSION['siswa_login']) || $_SESSION['siswa_login'] !== true) {
    header("Location: login-siswa.php");
    exit;
}

include 'config.php';

$siswa_id    = intval($_SESSION['siswa_id']);
$siswa_nama  = $_SESSION['siswa_nama'];
$siswa_nisn  = $_SESSION['siswa_nisn'];
$siswa_kelas = $_SESSION['siswa_kelas'];

// ════════════════════════════════════════════════════════
//  Ambil semua master tagihan + status pembayaran siswa ini
//  JOIN LEFT ke pembayaran_siswa → jika belum ada record,
//  status default = 'belum_lunas', tanggal_lunas = NULL
// ════════════════════════════════════════════════════════
$qTagihan = mysqli_query($connect,
    "SELECT
        mt.id,
        mt.nama_tagihan,
        mt.jumlah,
        mt.bulan,
        mt.tahun,
        mt.keterangan,
        COALESCE(ps.status, 'belum_lunas')  AS status,
        ps.tanggal_lunas
     FROM master_tagihan mt
     LEFT JOIN pembayaran_siswa ps
            ON ps.master_tagihan_id = mt.id
           AND ps.siswa_id = $siswa_id
     ORDER BY mt.tahun,
              FIELD(mt.bulan,
              'Januari','Februari','Maret','April','Mei','Juni',
              'Juli','Agustus','September','Oktober','November','Desember'),
              mt.id"
);

$tagihan_list = [];
while ($t = mysqli_fetch_assoc($qTagihan)) $tagihan_list[] = $t;

$total_tagihan = count($tagihan_list);
$total_lunas   = count(array_filter($tagihan_list, fn($t) => $t['status'] === 'lunas'));
$total_belum   = $total_tagihan - $total_lunas;
$total_nominal = array_sum(array_column($tagihan_list, 'jumlah'));
$bayar_nominal = array_sum(array_map(fn($t) => $t['status'] === 'lunas' ? $t['jumlah'] : 0, $tagihan_list));
$sisa_nominal  = $total_nominal - $bayar_nominal;
$pct           = $total_tagihan > 0 ? round(($total_lunas / $total_tagihan) * 100) : 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tagihan Saya – <?= htmlspecialchars($siswa_nama) ?></title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
  <style>
    * { margin:0; padding:0; box-sizing:border-box; font-family:'Poppins',sans-serif; }
    body { background:#f0f4f8; min-height:100vh; }

    /* ── Navbar ── */
    .navbar {
      background:linear-gradient(135deg,#1e3a5f,#2563eb);
      padding:14px 24px; display:flex; align-items:center;
      justify-content:space-between; color:#fff;
    }
    .navbar .brand { font-size:14px; font-weight:700; }
    .navbar .brand span { font-size:11px; display:block; color:#bfdbfe; margin-top:1px; }
    .navbar .user-area { display:flex; align-items:center; gap:10px; }
    .navbar .user-area .avatar {
      width:36px; height:36px; background:rgba(255,255,255,.2);
      border-radius:50%; display:flex; align-items:center; justify-content:center;
      font-size:16px;
    }
    .navbar .user-area .uname { font-size:13px; font-weight:600; }
    .navbar .user-area .ukelas { font-size:11px; color:#bfdbfe; }
    .btn-logout {
      background:rgba(255,255,255,.15); border:1px solid rgba(255,255,255,.3);
      color:#fff; padding:7px 14px; border-radius:8px; font-size:12px;
      font-family:inherit; cursor:pointer; text-decoration:none;
      transition:.2s; font-weight:600;
    }
    .btn-logout:hover { background:rgba(255,255,255,.25); }

    /* ── Content ── */
    .container { max-width:960px; margin:28px auto; padding:0 16px; }

    /* Greeting */
    .greeting { margin-bottom:22px; }
    .greeting h2 { font-size:20px; font-weight:700; color:#1e293b; }
    .greeting p  { font-size:13px; color:#64748b; margin-top:4px; }

    /* Summary cards */
    .summary-grid { display:grid; grid-template-columns:repeat(auto-fit,minmax(160px,1fr)); gap:14px; margin-bottom:26px; }
    .sum-card { background:#fff; border-radius:14px; padding:18px 20px; box-shadow:0 2px 8px rgba(0,0,0,.07); }
    .sum-card .s-label { font-size:11px; color:#94a3b8; font-weight:600; text-transform:uppercase; letter-spacing:.5px; }
    .sum-card .s-value { font-size:24px; font-weight:700; margin-top:6px; }
    .sum-card .s-sub   { font-size:11px; color:#94a3b8; margin-top:2px; }
    .s-blue  { color:#2563eb; }
    .s-green { color:#16a34a; }
    .s-red   { color:#dc2626; }

    /* Progress bar */
    .progress-card { background:#fff; border-radius:14px; padding:20px 22px; box-shadow:0 2px 8px rgba(0,0,0,.07); margin-bottom:26px; }
    .progress-card .title { font-size:13px; font-weight:600; color:#475569; margin-bottom:10px; }
    .progress-bar-bg { background:#f1f5f9; border-radius:100px; height:12px; overflow:hidden; }
    .progress-bar-fill { background:linear-gradient(90deg,#16a34a,#22c55e); height:100%; border-radius:100px; transition:.5s; }
    .progress-label { display:flex; justify-content:space-between; font-size:12px; color:#64748b; margin-top:8px; }

    /* Tagihan table card */
    .table-card { background:#fff; border-radius:14px; padding:22px; box-shadow:0 2px 8px rgba(0,0,0,.07); }
    .table-card .header { display:flex; justify-content:space-between; align-items:center; margin-bottom:18px; flex-wrap:wrap; gap:8px; }
    .table-card .header h3 { font-size:15px; font-weight:700; color:#1e293b; }

    table { width:100%; border-collapse:collapse; font-size:13px; }
    th { background:#f8fafc; padding:10px 14px; text-align:left; color:#64748b; font-weight:600; font-size:11px; text-transform:uppercase; letter-spacing:.5px; border-bottom:2px solid #e2e8f0; }
    td { padding:12px 14px; border-bottom:1px solid #f1f5f9; color:#1e293b; vertical-align:middle; }
    tr:last-child td { border-bottom:none; }
    tr:hover td { background:#fafbff; }

    .badge-lunas {
      background:#dcfce7; color:#16a34a;
      padding:5px 12px; border-radius:20px; font-size:12px; font-weight:700;
      display:inline-flex; align-items:center; gap:5px; white-space:nowrap;
    }
    .badge-belum {
      background:#fef2f2; color:#dc2626;
      padding:5px 12px; border-radius:20px; font-size:12px; font-weight:700;
      display:inline-flex; align-items:center; gap:5px; white-space:nowrap;
    }

    .no-tagihan { text-align:center; padding:48px 20px; color:#94a3b8; }
    .no-tagihan i { font-size:48px; margin-bottom:14px; display:block; }

    @media (max-width:640px) {
      .summary-grid { grid-template-columns:1fr 1fr; }
      table, thead, tbody, th, td, tr { font-size:12px; }
      td, th { padding:9px 10px; }
      .navbar .btn-logout span { display:none; }
      .table-card { padding:14px; }
    }
  </style>
</head>
<body>

<!-- Navbar -->
<div class="navbar">
  <div class="brand">
    HR.RAUF ISLAMIC SCHOOL
    <span>Portal Tagihan Siswa</span>
  </div>
  <div class="user-area">
    <div class="avatar"><i class="fas fa-user-graduate"></i></div>
    <div>
      <div class="uname"><?= htmlspecialchars($siswa_nama) ?></div>
      <div class="ukelas"><?= htmlspecialchars($siswa_kelas) ?> &nbsp;|&nbsp; NISN: <?= htmlspecialchars($siswa_nisn) ?></div>
    </div>
    <a href="logout-siswa.php" class="btn-logout"><i class="fas fa-sign-out-alt"></i> <span>Keluar</span></a>
  </div>
</div>

<!-- Content -->
<div class="container">

  <!-- Greeting -->
  <div class="greeting">
    <h2>Assalamu'alaikum, <?= htmlspecialchars(explode(' ', $siswa_nama)[0]) ?> 👋</h2>
    <p>Berikut adalah daftar tagihan SPP Anda. Hubungi sekolah jika ada pertanyaan.</p>
  </div>

  <!-- Summary Cards -->
  <div class="summary-grid">
    <div class="sum-card">
      <div class="s-label">Total Tagihan</div>
      <div class="s-value s-blue"><?= $total_tagihan ?></div>
      <div class="s-sub">item tagihan</div>
    </div>
    <div class="sum-card">
      <div class="s-label">Sudah Lunas</div>
      <div class="s-value s-green"><?= $total_lunas ?></div>
      <div class="s-sub">item</div>
    </div>
    <div class="sum-card">
      <div class="s-label">Belum Lunas</div>
      <div class="s-value s-red"><?= $total_belum ?></div>
      <div class="s-sub">item</div>
    </div>
    <div class="sum-card">
      <div class="s-label">Total Terbayar</div>
      <div class="s-value s-green" style="font-size:16px;">Rp <?= number_format($bayar_nominal,0,',','.') ?></div>
      <div class="s-sub">dari Rp <?= number_format($total_nominal,0,',','.') ?></div>
    </div>
    <div class="sum-card">
      <div class="s-label">Sisa Tagihan</div>
      <div class="s-value s-red" style="font-size:16px;">Rp <?= number_format($sisa_nominal,0,',','.') ?></div>
      <div class="s-sub">perlu dibayar</div>
    </div>
  </div>

  <!-- Progress Bar -->
  <?php if ($total_tagihan > 0): ?>
  <div class="progress-card">
    <div class="title"><i class="fas fa-tasks" style="color:#2563eb;margin-right:6px;"></i>Progress Pembayaran</div>
    <div class="progress-bar-bg">
      <div class="progress-bar-fill" style="width:<?= $pct ?>%;"></div>
    </div>
    <div class="progress-label">
      <span><?= $total_lunas ?> dari <?= $total_tagihan ?> tagihan lunas</span>
      <span><?= $pct ?>% selesai</span>
    </div>
  </div>
  <?php endif; ?>

  <!-- Tabel Tagihan -->
  <div class="table-card">
    <div class="header">
      <h3><i class="fas fa-file-invoice-dollar" style="color:#2563eb;margin-right:8px;"></i>Rincian Daftar Tagihan</h3>
      <span style="font-size:12px;color:#94a3b8;">
        <i class="fas fa-sync-alt" style="margin-right:4px;"></i>
        Update: <?= date('d M Y, H:i') ?> WIB
      </span>
    </div>

    <?php if (empty($tagihan_list)): ?>
      <div class="no-tagihan">
        <i class="fas fa-file-invoice"></i>
        <p style="font-size:15px;font-weight:600;color:#475569;">Belum ada tagihan</p>
        <p style="font-size:13px;margin-top:6px;">Tagihan akan muncul setelah admin menambahkan daftar tagihan</p>
      </div>
    <?php else: ?>

    <div style="overflow-x:auto;">
      <table>
        <thead>
          <tr>
            <th>#</th>
            <th>Nama Tagihan</th>
            <th>Bulan / Tahun</th>
            <th>Jumlah</th>
            <th>Status Pembayaran</th>
            <th>Tanggal Lunas</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($tagihan_list as $no => $t): ?>
          <tr>
            <td style="color:#94a3b8;font-size:12px;"><?= $no + 1 ?></td>
            <td>
              <strong><?= htmlspecialchars($t['nama_tagihan']) ?></strong>
              <?php if (!empty($t['keterangan'])): ?>
                <div style="font-size:11px;color:#94a3b8;margin-top:2px;"><?= htmlspecialchars($t['keterangan']) ?></div>
              <?php endif; ?>
            </td>
            <td style="color:#64748b;">
              <?= $t['bulan'] ? htmlspecialchars($t['bulan']).' '.$t['tahun'] : ($t['tahun'] ?? '-') ?>
            </td>
            <td style="font-weight:600;">Rp <?= number_format($t['jumlah'],0,',','.') ?></td>
            <td>
              <?php if ($t['status'] === 'lunas'): ?>
                <span class="badge-lunas"><i class="fas fa-check-circle"></i> LUNAS</span>
              <?php else: ?>
                <span class="badge-belum"><i class="fas fa-clock"></i> BELUM LUNAS</span>
              <?php endif; ?>
            </td>
            <td style="color:#64748b;font-size:12px;">
              <?= $t['tanggal_lunas'] ? date('d M Y', strtotime($t['tanggal_lunas'])) : '-' ?>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
        <tfoot>
          <tr style="background:#f8fafc;">
            <td colspan="3" style="font-weight:700;color:#475569;font-size:12px;">TOTAL</td>
            <td style="font-weight:700;color:#1e293b;">Rp <?= number_format($total_nominal,0,',','.') ?></td>
            <td colspan="2"></td>
          </tr>
        </tfoot>
      </table>
    </div>

    <!-- Catatan -->
    <div style="margin-top:18px;background:#fffbeb;border-radius:10px;padding:12px 16px;font-size:12px;color:#92400e;border:1px solid #fcd34d;">
      <i class="fas fa-info-circle"></i>
      <strong>Catatan:</strong> Jika Anda telah melakukan pembayaran namun status masih
      <em>"Belum Lunas"</em>, harap hubungi bagian administrasi sekolah untuk konfirmasi.
      Status akan diperbarui oleh admin setelah pembayaran dikonfirmasi.
    </div>
    <?php endif; ?>
  </div>

  <p style="text-align:center;font-size:12px;color:#94a3b8;margin-top:22px;padding-bottom:30px;">
    &copy; <?= date('Y') ?> HR.RAUF ISLAMIC SCHOOL &nbsp;|&nbsp; Portal Tagihan Siswa
  </p>

</div><!-- /container -->
</body>
</html>
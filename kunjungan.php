<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kunjungan Sekolah - SD Tahfidz Al-Quran HR.RAUF</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
  <style>
    body { padding-top:70px; background:#f4f7f6; }
    .wrap { max-width:500px; margin:60px auto; background:#fff; padding:30px; border-radius:15px; box-shadow:0 10px 25px rgba(0,0,0,.1); text-align:center; }
    h1 { margin-bottom:10px; }
    .subtitle { font-size:14px; color:#666; margin-bottom:25px; }
    .input-group { margin-bottom:15px; text-align:left; }
    .input-group label { display:block; font-size:13px; font-weight:600; margin-bottom:5px; }
    input, select, textarea { width:100%; padding:12px; border-radius:8px; border:1px solid #ddd; font-family:inherit; transition:.3s; }
    input:focus, select:focus, textarea:focus { border-color:#4CAF50; outline:none; }
    button { width:100%; padding:12px; background:#4CAF50; border:none; border-radius:8px; color:#fff; font-weight:600; cursor:pointer; transition:.3s; }
    button:hover { background:#43a047; }
    .alert { padding:10px 15px; border-radius:8px; margin-bottom:15px; font-size:14px; font-weight:600; }
    .alert-success { background:#F0FDF4; color:#16A34A; border:1px solid #86EFAC; }
    .alert-error { background:#FEF2F2; color:#DC2626; border:1px solid #FCA5A5; }
  </style>
</head>
<body>

<?php
include 'config.php';
$pesan = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama    = trim(mysqli_real_escape_string($connect, $_POST['nama']));
    $instansi= trim(mysqli_real_escape_string($connect, $_POST['instansi']));
    $jumlah  = intval($_POST['jumlah']);
    $tanggal = mysqli_real_escape_string($connect, $_POST['tanggal']);
    $jam     = mysqli_real_escape_string($connect, $_POST['jam']);
    $catatan = trim(mysqli_real_escape_string($connect, $_POST['catatan']));

    if ($nama && $instansi && $jumlah > 0 && $tanggal && $jam) {
        $catatan_val = $catatan ? "'$catatan'" : "NULL";
        $sql = "INSERT INTO kunjungan (nama, instansi, jumlah_peserta, tanggal, jam, catatan)
                VALUES ('$nama','$instansi',$jumlah,'$tanggal','$jam',$catatan_val)";
        if (mysqli_query($connect, $sql)) {
            $pesan = '<div class="alert alert-success">✅ Permohonan kunjungan berhasil dikirim! Kami akan konfirmasi segera.</div>';
        } else {
            $pesan = '<div class="alert alert-error">❌ Gagal mengirim data. Silakan coba lagi.</div>';
        }
    } else {
        $pesan = '<div class="alert alert-error">❌ Semua field wajib diisi dengan benar.</div>';
    }
}
?>

<?php include 'includes/navbar.php'; ?>

<section class="kunjungan">
  <div class="wrap">
    <h1>Kunjungan Sekolah</h1>
    <p class="subtitle">Silakan isi form untuk mengajukan jadwal kunjungan ke sekolah kami.</p>
    <?= $pesan ?>
    <form method="POST" action="">
      <div class="input-group">
        <label>Nama Lengkap</label>
        <input type="text" name="nama" placeholder="Nama Lengkap" required>
      </div>
      <div class="input-group">
        <label>Asal Sekolah / Instansi</label>
        <input type="text" name="instansi" placeholder="Asal Sekolah / Instansi" required>
      </div>
      <div class="input-group">
        <label>Jumlah Peserta</label>
        <input type="number" name="jumlah" placeholder="Jumlah Peserta" min="1" required>
      </div>
      <div class="input-group">
        <label>Tanggal Kunjungan</label>
        <input type="date" name="tanggal" required>
      </div>
      <div class="input-group">
        <label>Jam Kunjungan</label>
        <select name="jam" required>
          <option value="">Pilih Jam Kunjungan</option>
          <option>08:00 - 10:00</option>
          <option>10:00 - 12:00</option>
          <option>13:00 - 15:00</option>
        </select>
      </div>
      <div class="input-group">
        <label>Catatan Tambahan (opsional)</label>
        <textarea name="catatan" rows="3" placeholder="Catatan tambahan..."></textarea>
      </div>
      <button type="submit">Ajukan Kunjungan</button>
    </form>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
</body>
</html>

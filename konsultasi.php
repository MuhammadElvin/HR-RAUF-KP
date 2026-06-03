<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Konsultasi Gratis - SD Tahfidz Al-Quran HR.RAUF</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
  <style>
    body { padding-top:70px; background:#f4f7f6; }
    .wrap { max-width:500px; margin:60px auto; background:#fff; padding:30px; border-radius:15px; box-shadow:0 10px 25px rgba(0,0,0,.1); text-align:center; }
    h1 { margin-bottom:10px; }
    .subtitle { font-size:14px; color:#666; margin-bottom:25px; }
    .input-group { margin-bottom:15px; text-align:left; }
    .input-group label { display:block; font-size:13px; font-weight:600; margin-bottom:5px; }
    input, textarea { width:100%; padding:12px; border-radius:8px; border:1px solid #ddd; font-family:inherit; transition:.3s; }
    input:focus, textarea:focus { border-color:#4CAF50; outline:none; }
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
    $nama  = trim(mysqli_real_escape_string($connect, $_POST['nama']));
    $email = trim(mysqli_real_escape_string($connect, $_POST['email']));
    $msg   = trim(mysqli_real_escape_string($connect, $_POST['pesan']));

    if ($nama && $email && $msg) {
        $sql = "INSERT INTO konsultasi (nama, email, pesan) VALUES ('$nama','$email','$msg')";
        if (mysqli_query($connect, $sql)) {
            $pesan = '<div class="alert alert-success">✅ Pesan berhasil dikirim! Kami akan segera menghubungi Anda.</div>';
        } else {
            $pesan = '<div class="alert alert-error">❌ Gagal mengirim pesan. Silakan coba lagi.</div>';
        }
    } else {
        $pesan = '<div class="alert alert-error">❌ Semua field wajib diisi.</div>';
    }
}
?>

<?php include 'includes/navbar.php'; ?>

<section class="konsultasi">
  <div class="wrap">
    <h1>Konsultasi Gratis</h1>
    <p class="subtitle">Silakan isi form di bawah ini untuk berkonsultasi dengan kami secara gratis.</p>
    <?= $pesan ?>
    <form method="POST" action="">
      <div class="input-group">
        <label>Nama Lengkap</label>
        <input type="text" name="nama" placeholder="Nama Lengkap" required>
      </div>
      <div class="input-group">
        <label>Email</label>
        <input type="email" name="email" placeholder="Email" required>
      </div>
      <div class="input-group">
        <label>Pertanyaan</label>
        <textarea name="pesan" rows="4" placeholder="Tulis pertanyaan Anda..." required></textarea>
      </div>
      <button type="submit">Kirim Konsultasi</button>
    </form>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
</body>
</html>

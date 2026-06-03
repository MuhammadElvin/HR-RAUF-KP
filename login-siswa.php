<?php
session_name('SISWASESS');
session_start();

if (isset($_SESSION['siswa_login']) && $_SESSION['siswa_login'] === true) {
    header("Location: tagihan-user.php");
    exit;
}

include 'config.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = mysqli_real_escape_string($connect, trim($_POST['username'] ?? ''));
    $password = mysqli_real_escape_string($connect, trim($_POST['password'] ?? ''));

    if ($username && $password) {

        $q = mysqli_query($connect, "
          SELECT * FROM siswa
          WHERE nama_lengkap = '$username'
          AND nisn = '$password'
          LIMIT 1
        ");

        if (mysqli_num_rows($q) > 0) {

            $siswa = mysqli_fetch_assoc($q);

            $_SESSION['siswa_login'] = true;
            $_SESSION['siswa_id']    = $siswa['id'];
            $_SESSION['siswa_nama']  = $siswa['nama_lengkap'];
            $_SESSION['siswa_nisn']  = $siswa['nisn'];
            $_SESSION['siswa_kelas'] = $siswa['kelas'];

            header("Location: tagihan-user.php");
            exit;

        } else {
            $error = 'Username atau password salah';
        }

    } else {
        $error = 'Semua field wajib diisi';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login Siswa – HR.RAUF ISLAMIC SCHOOL</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
  <link rel="icon" type="image/png" href="hr rauf.png">
  <style>
    * { margin:0; padding:0; box-sizing:border-box; font-family:'Poppins',sans-serif; }
    body {
      min-height:100vh;
      background: linear-gradient(135deg, #1e3a5f 0%, #2563eb 100%);
      display:flex; align-items:center; justify-content:center; padding:20px;
    }
    .login-card {
      background:#fff; border-radius:20px; padding:40px 36px;
      width:100%; max-width:420px;
      box-shadow: 0 20px 60px rgba(0,0,0,.25);
    }

    /* ── Logo / Foto ── */
    .logo { text-align:center; margin-bottom:28px; }
    .logo .foto-wrap {
      width:200px; height:200px;
      overflow:hidden;
      display:inline-flex; align-items:center; justify-content:center;
      margin-bottom:1px;
      background: #f1f5f9;
    }
    .logo .foto-wrap img {
      width:100%; height:100%;
      object-fit:cover;
    }
    /* Fallback jika gambar tidak ditemukan */
    .logo .foto-wrap img.error-img {
      display:none;
    }
    .logo .foto-wrap .fallback-icon {
      font-size:36px; color:#2563eb;
      display:none;
    }
    .logo h1 { font-size:16px; font-weight:700; color:#1e293b; line-height:1.4; }
    .logo p  { font-size:12px; color:#94a3b8; margin-top:4px; }

    .divider { border-top:1px solid #e2e8f0; margin:20px 0; }
    .section-title { font-size:14px; font-weight:700; color:#1e293b; margin-bottom:18px; text-align:center; }

    .field { margin-bottom:16px; }
    .field label { display:block; font-size:12px; font-weight:600; color:#475569; margin-bottom:6px; }
    .field .input-wrap { position:relative; }
    .field .input-wrap i { position:absolute; left:12px; top:50%; transform:translateY(-50%); color:#94a3b8; font-size:14px; }
    .field input {
      width:100%; padding:11px 12px 11px 36px;
      border:1.5px solid #e2e8f0; border-radius:10px;
      font-size:14px; font-family:inherit; outline:none; transition:.2s;
    }
    .field input:focus { border-color:#2563eb; box-shadow:0 0 0 3px rgba(37,99,235,.1); }

    .btn-login {
      width:100%; padding:13px;
      background:linear-gradient(135deg,#1e3a5f,#2563eb);
      color:#fff; border:none; border-radius:10px;
      font-size:15px; font-weight:700; font-family:inherit;
      cursor:pointer; transition:.2s; letter-spacing:.3px;
    }
    .btn-login:hover { opacity:.9; transform:translateY(-1px); }

    .alert-error {
      background:#fef2f2; color:#dc2626; border:1px solid #fca5a5;
      border-radius:8px; padding:10px 14px; font-size:13px;
      margin-bottom:16px; display:flex; align-items:center; gap:8px;
    }

    .hint-box {
      background:#f0f9ff; border-radius:10px; padding:14px 16px;
      margin-top:18px; font-size:12px; color:#0369a1;
      border:1px solid #bae6fd;
    }
    .hint-box strong { display:block; margin-bottom:6px; }
    .hint-box ul { padding-left:16px; }
    .hint-box li { margin-bottom:3px; }

    .back-link { text-align:center; margin-top:18px; font-size:13px; color:#64748b; }
    .back-link a { color:#2563eb; text-decoration:none; font-weight:600; }
    .back-link a:hover { text-decoration:underline; }
  </style>
</head>
<body>
  <div class="login-card">
    <div class="logo">

      <div class="foto-wrap">
        
        
        <img
          src="hr rauf.png"
          alt="Logo Sekolah"
          onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
        >
      </div>

      <h1>HR.RAUF<br>ISLAMIC SCHOOL</h1>
      <p>Portal Tagihan Siswa</p>
    </div>

    <div class="divider"></div>
    <p class="section-title">Masuk sebagai Siswa</p>

    <?php if ($error): ?>
    <div class="alert-error">
      <i class="fas fa-exclamation-circle"></i>
      <?= htmlspecialchars($error) ?>
    </div>
    <?php endif; ?>

    <form method="POST">

      <div class="field">
        <label>Username</label>
        <div class="input-wrap">
          <i class="fas fa-user"></i>
          <input type="text" name="username" required>
        </div>
      </div>

      <div class="field">
        <label>Password</label>
        <div class="input-wrap">
          <i class="fas fa-lock"></i>
          <input type="password" name="password" required>
        </div>
      </div>

      <button type="submit" class="btn-login">
        <i class="fas fa-sign-in-alt"></i> Masuk
      </button>

    </form>

    <div class="hint-box">
      <strong><i class="fas fa-info-circle"></i> Petunjuk Login:</strong>
      <ul>
        <li><b>Username:</b> Nama lengkap Anda </li>
        <li><b>Password:</b> NISN Anda</li>
        <li>Akun hanya tersedia bagi siswa yang sudah diterima</li>
      </ul>
    </div>

    <p class="back-link"><a href="home.php"><i class="fas fa-arrow-left"></i> Kembali ke Beranda</a></p>
  </div>
</body>
</html>

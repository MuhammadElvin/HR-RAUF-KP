<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login Admin - SD Tahfidz Al-Quran HR.RAUF</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
  <style>
    * { margin:0; padding:0; box-sizing:border-box; font-family:'Poppins',sans-serif; }
    body { min-height:100vh; display:flex; align-items:center; justify-content:center; background:linear-gradient(135deg,#63b9ff,#1465cf,#63b9ff); }
    .box { background:rgba(255,255,255,.96); padding:35px 30px; border-radius:12px; box-shadow:0 0 25px rgba(0,0,0,.2); width:100%; max-width:400px; }
    .box h2 { text-align:center; margin-bottom:25px; font-size:22px; }
    .form-group { margin-bottom:18px; }
    .form-group label { display:block; font-size:13px; font-weight:600; margin-bottom:6px; color:#333; }
    .form-group input { width:100%; padding:11px 14px; border:1.5px solid #ddd; border-radius:8px; font-size:14px; outline:none; transition:border-color .2s; }
    .form-group input:focus { border-color:#1465cf; }
    .pwd-wrap { position:relative; }
    .pwd-wrap input { padding-right:42px; }
    .toggle-pwd { position:absolute; right:13px; top:50%; transform:translateY(-50%); cursor:pointer; color:#888; }
    .btn-login { width:100%; padding:12px; background:#1465cf; color:#fff; border:none; border-radius:8px; font-size:15px; font-weight:600; cursor:pointer; margin-top:5px; transition:.3s; }
    .btn-login:hover { background:#0f4fa8; }
    .alert { padding:10px 14px; border-radius:8px; margin-bottom:16px; font-size:13px; font-weight:600; }
    .alert-error { background:#FEF2F2; color:#DC2626; border:1px solid #FCA5A5; }
    .back-link { display:block; text-align:center; margin-top:18px; font-size:13px; color:#1465cf; text-decoration:none; }
    .back-link:hover { text-decoration:underline; }
    hr { margin:18px 0; border:none; border-top:1px solid #eee; }
  </style>
</head>
<body>

<?php
session_name('ADMINSESS');
session_start();

// Jika sudah login, redirect ke dashboard
if (isset($_SESSION['admin_login']) && $_SESSION['admin_login'] === true) {
    header("Location: admin/dashboard.php");
    exit;
}

include 'config.php';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim(mysqli_real_escape_string($connect, $_POST['username']));
    $password = md5(trim($_POST['password']));

    $query = mysqli_query($connect,
        "SELECT * FROM admin WHERE username='$username' AND password='$password'"
    );

    if (mysqli_num_rows($query) === 1) {
        $data = mysqli_fetch_assoc($query);
        $_SESSION['admin_login']  = true;
        $_SESSION['admin_id']     = $data['id'];
        $_SESSION['admin_nama']   = $data['nama'];
        $_SESSION['admin_level']  = $data['level'];
        header("Location: admin/dashboard.php");
        exit;
    } else {
        $error = 'Username atau password salah!';
    }
}
?>

<div class="box">
  <h2>🔐 Login Admin</h2>

  <?php if ($error): ?>
    <div class="alert alert-error">❌ <?= htmlspecialchars($error) ?></div>
  <?php endif; ?>

  <form method="POST" action="">
    <div class="form-group">
      <label>Username</label>
      <input type="text" name="username" placeholder="Masukkan username" required autofocus>
    </div>
    <div class="form-group">
      <label>Password</label>
      <div class="pwd-wrap">
        <input type="password" id="password" name="password" placeholder="Masukkan password" required>
        <i class="fa fa-eye toggle-pwd" id="togglePwd"></i>
      </div>
    </div>
    <button type="submit" class="btn-login">Login</button>
  </form>

  <hr>
  <a href="home.php" class="back-link"><i class="fa fa-home"></i> Kembali ke Beranda</a>
</div>

<script>
  document.getElementById('togglePwd').addEventListener('click', function() {
    const pwd = document.getElementById('password');
    pwd.type = pwd.type === 'password' ? 'text' : 'password';
    this.classList.toggle('fa-eye-slash');
  });
</script>
</body>
</html>

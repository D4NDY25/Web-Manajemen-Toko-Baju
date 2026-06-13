<?php
session_start();
if (isset($_SESSION['user'])) { header('Location: index.php'); exit; }

include 'koneksi.php';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $username = trim($_POST['username']);
  $password = $_POST['password'];
  $username_esc = mysqli_real_escape_string($koneksi, $username);
  $result = mysqli_query($koneksi, "SELECT * FROM user WHERE username = '$username_esc'");
  $user   = mysqli_fetch_assoc($result);

  if ($user && $password === $user['password']) {
    $_SESSION['user'] = $user['username'];
    $_SESSION['role'] = $user['role'];
    header('Location: index.php');
    exit;
  } else {
    $error = 'Username atau password salah';
  }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login Isekai Boutique</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .login-card {
      width: 100%;
      max-width: 420px;
      border-radius: 16px;
      overflow: hidden;
      box-shadow: 0 20px 60px rgba(0,0,0,0.4);
    }
    .login-header {
      background: linear-gradient(135deg, #d5d543, #f8d62b);
      color: white;
      padding: 36px;
      text-align: center;
    }
    .login-header .icon { font-size: 52px; margin-bottom: 10px; }
    .login-header h2 { font-size: 26px; font-weight: 700; margin: 0; }
    .login-header p { font-size: 13px; opacity: 0.8; margin: 6px 0 0; }
    .login-body { background: white; padding: 32px; }
    .form-control:focus { border-color: #0794d5; box-shadow: 0 0 0 0.2rem rgba(7,148,213,0.2); }
    .btn-login { background: linear-gradient(135deg, #eff580, #a3b206); border: none; padding: 10px; font-weight: 600; }
    .btn-login:hover { background: linear-gradient(135deg, #0563a8, #044a8a); }
    .input-group-text { background: #f8f9fa; border-right: none; }
    .form-control { border-left: none; }
    .info-box { background: #e8f4fd; border-radius: 8px; padding: 10px 14px; font-size: 12px; color: #555; margin-top: 16px; }
  </style>
</head>
<body>
<div class="login-card">
  <div class="login-header">
    <h2>Isekai Boutique</h2>
    <p>Sistem Manajemen Toko Pakaian</p>
  </div>
  <div class="login-body">
    <?php if ($error): ?>
      <div class="alert alert-danger py-2 small"> <?= $error ?></div>
    <?php endif; ?>
    <form method="POST">
      <div class="mb-3">
        <label class="form-label fw-semibold small">Username</label>
        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-person"></i></span>
          <input type="text" name="username" class="form-control" placeholder="Masukkan username"
                 value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" required autofocus>
        </div>
      </div>
      <div class="mb-4">
        <label class="form-label fw-semibold small">Password</label>
        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-lock"></i></span>
          <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
        </div>
      </div>
      <button type="submit" class="btn btn-login btn-primary w-100">
        <i class="bi bi-box-arrow-in-right me-2"></i>Login
      </button>
    </form>
      <div class="info-box">
        <i class="bi bi-info-circle me-1"></i>
        <strong>Akun default:</strong><br>
          admin / admin123<br>
          kasir1 / kasir123<br>
          gudang1 / gudang123
</div>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

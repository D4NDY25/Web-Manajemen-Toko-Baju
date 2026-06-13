<?php
include 'auth.php';
include 'koneksi.php';

$title  = 'Profil';
$pesan  = '';
$error  = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $password_lama = $_POST['password_lama'];
  $password_baru = $_POST['password_baru'];
  $konfirmasi    = $_POST['konfirmasi'];

  // Ambil data user
  $username = $_SESSION['user'];
  $result   = mysqli_query($koneksi, "SELECT * FROM user WHERE username = '$username'");
  $user     = mysqli_fetch_assoc($result);

  if ($password_lama !== $user['password']) {
    $error = 'Password lama salah';
  } elseif (strlen($password_baru) < 6) {
    $error = 'Password baru minimal 6 karakter!';
  } elseif ($password_baru !== $konfirmasi) {
    $error = 'Konfirmasi password tidak sesuai';
  } else {
    $pw_esc = mysqli_real_escape_string($koneksi, $password_baru);
    mysqli_query($koneksi, "UPDATE user SET password = '$pw_esc' WHERE username = '$username'");
    $pesan = 'Password berhasil diubah';
  }
}

include 'sidebar.php';
?>

<div class="row justify-content-center">
  <div class="col-md-6">

    <div class="card mb-4">
      <div class="card-header bg-white border-bottom">
        <h6 class="mb-0 fw-bold"><i class="bi bi-person-circle me-2 text-primary"></i>Informasi Akun</h6>
      </div>
      <div class="card-body">
        <div class="d-flex align-items-center gap-4">
          <img src="SSNAPPYY.jpg" width="72" height="72" style="border-radius:50%;object-fit:cover;border:3px solid #0794d5">
          </div>
          <div>
            <div class="fw-bold fs-5"><?= htmlspecialchars($_SESSION['user']) ?></div>
            <div class="text-muted small">Administrator</div>
            <span class="badge bg-success mt-1">Aktif</span>
          </div>
        </div>
      </div>
    </div>

    <!-- Ganti Password -->
    <div class="card">
      <div class="card-header bg-white border-bottom">
        <h6 class="mb-0 fw-bold"><i class="bi bi-lock me-2 text-warning"></i>Ganti Password</h6>
      </div>
      <div class="card-body">

        <?php if ($pesan): ?>
          <div class="alert alert-success py-2"><i class="bi bi-check-circle me-2"></i><?= $pesan ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
          <div class="alert alert-danger py-2"><i class="bi bi-exclamation-circle me-2"></i><?= $error ?></div>
        <?php endif; ?>

        <form method="POST">
          <div class="mb-3">
            <label class="form-label fw-semibold small">Password Lama *</label>
            <input type="password" name="password_lama" class="form-control" placeholder="Masukkan password lama" required>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold small">Password Baru *</label>
            <input type="password" name="password_baru" class="form-control" placeholder="Minimal 6 karakter" required>
          </div>
          <div class="mb-4">
            <label class="form-label fw-semibold small">Konfirmasi Password Baru *</label>
            <input type="password" name="konfirmasi" class="form-control" placeholder="Ulangi password baru" required>
          </div>
          <button type="submit" class="btn btn-primary w-100">
            <i class="bi bi-save me-1"></i>Simpan Password Baru
          </button>
        </form>
      </div>
    </div>

  </div>
</div>

<?php include 'footer.php'; ?>

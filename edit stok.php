<?php
include 'auth.php';
include 'koneksi.php';

if ($_SESSION['role'] !== 'admin' && $_SESSION['role'] !== 'gudang') {
  header('Location: index.php'); exit;
}

$id = (int) ($_GET['id'] ?? 0);
if (!$id) { header('Location: index.php'); exit; }

$produk = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM produk WHERE id = $id"));
if (!$produk) { header('Location: index.php'); exit; }

$title = 'Edit Stok';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $stok = (int) $_POST['stok'];
  if ($stok < 0) {
    $error = 'Stok tidak boleh minus';
  } else {
    mysqli_query($koneksi, "UPDATE produk SET stok = $stok WHERE id = $id");
    header('Location: index.php?pesan=edit');
    exit;
  }
}

include 'sidebar.php';
?>

<div class="row justify-content-center">
  <div class="col-md-5">
    <div class="card">
      <div class="card-header bg-white border-bottom">
        <h6 class="mb-0 fw-bold"><i class="bi bi-box-seam me-2 text-success"></i>Edit Stok Produk</h6>
      </div>
      <div class="card-body">

        <?php if ($error): ?>
          <div class="alert alert-danger py-2"><?= $error ?></div>
        <?php endif; ?>

        <div class="card bg-light border-0 mb-3">
          <div class="card-body py-3">
            <div class="fw-bold"><?= htmlspecialchars($produk['nama']) ?></div>
            <div class="text-muted small"><?= $produk['kategori'] ?> | <?= $produk['warna'] ?> | <?= $produk['ukuran'] ?></div>
            <div class="mt-2">Stok saat ini: <strong><?= $produk['stok'] ?></strong></div>
          </div>
        </div>

        <form method="POST">
          <div class="mb-3">
            <label class="form-label fw-semibold small">Stok Baru *</label>
            <input type="number" name="stok" class="form-control" value="<?= $produk['stok'] ?>" min="0" required>
          </div>
          <div class="d-flex gap-2 pt-3 border-top">
            <button type="submit" class="btn btn-success"><i class="bi bi-save me-1"></i>Simpan Stok</button>
            <a href="index.php" class="btn btn-secondary">Batal</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<?php include 'footer.php'; ?>
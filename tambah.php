<?php
include 'auth.php';
include 'koneksi.php';

if ($_SESSION['role'] !== 'admin') {
  header('Location: index.php');
  exit;
}

$title = 'Tambah Produk';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $nama     = mysqli_real_escape_string($koneksi, trim($_POST['nama']));
  $kategori = mysqli_real_escape_string($koneksi, $_POST['kategori']);
  $ukuran   = mysqli_real_escape_string($koneksi, trim($_POST['ukuran']));
  $warna    = mysqli_real_escape_string($koneksi, trim($_POST['warna']));
  $harga    = (int) $_POST['harga'];
  $stok     = (int) $_POST['stok'];
  $foto     = '';

  if (!$nama || !$kategori || !$harga) {
    $error = 'Isi semua kolom yang wajib diisi!';
  } else {
    if (!empty($_FILES['foto']['name'])) {
      $ekstensi = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
      $allowed  = ['jpg', 'jpeg', 'png', 'webp'];
      if (!in_array($ekstensi, $allowed)) {
        $error = 'Format foto tidak valid! Gunakan JPG, PNG, atau WEBP.';
      } elseif ($_FILES['foto']['size'] > 2 * 1024 * 1024) {
        $error = 'Ukuran foto terlalu besar! Maksimal 2MB.';
      } else {
        $nama_simpan = uniqid() . '.' . $ekstensi;
        move_uploaded_file($_FILES['foto']['tmp_name'], 'uploads/' . $nama_simpan);
        $foto = $nama_simpan;
      }
    }
    if (!$error) {
      mysqli_query($koneksi, "INSERT INTO produk (nama, kategori, ukuran, warna, harga, stok, foto)
        VALUES ('$nama', '$kategori', '$ukuran', '$warna', $harga, $stok, '$foto')");
      header('Location: index.php?pesan=tambah');
      exit;
    }
  }
}

include 'sidebar.php';
?>

<div class="row justify-content-center">
  <div class="col-md-8">
    <div class="card">
      <div class="card-header bg-white border-bottom">
        <h6 class="mb-0 fw-bold"><i class="bi bi-plus-circle me-2 text-primary"></i>Tambah Produk Baru</h6>
      </div>
      <div class="card-body">

        <?php if ($error): ?>
          <div class="alert alert-danger py-2"><i class="bi bi-exclamation-circle me-2"></i><?= $error ?></div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label fw-semibold small">Nama Produk *</label>
              <input type="text" name="nama" class="form-control" placeholder="Nama produk" value="<?= htmlspecialchars($_POST['nama'] ?? '') ?>" required>
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold small">Kategori *</label>
              <select name="kategori" class="form-select" required>
                <option value="">-- Pilih --</option>
                <?php foreach (['Atasan','Bawahan','Dress','Outer','Aksesoris'] as $k): ?>
                  <option value="<?= $k ?>" <?= (($_POST['kategori'] ?? '') === $k) ? 'selected' : '' ?>><?= $k ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold small">Ukuran</label>
              <input type="text" name="ukuran" class="form-control" placeholder="S, M, L, XL" value="<?= htmlspecialchars($_POST['ukuran'] ?? '') ?>">
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold small">Warna</label>
              <input type="text" name="warna" class="form-control" placeholder="Merah, Hitam" value="<?= htmlspecialchars($_POST['warna'] ?? '') ?>">
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold small">Harga (Rp) *</label>
              <input type="number" name="harga" class="form-control" placeholder="0" min="0" value="<?= $_POST['harga'] ?? '' ?>" required>
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold small">Stok *</label>
              <input type="number" name="stok" class="form-control" placeholder="0" min="0" value="<?= $_POST['stok'] ?? '' ?>" required>
            </div>
            <div class="col-12">
              <label class="form-label fw-semibold small">Foto Produk</label>
              <input type="file" name="foto" class="form-control" accept=".jpg,.jpeg,.png,.webp" onchange="previewFoto(this)">
              <div class="form-text"><i class="bi bi-info-circle me-1"></i>Format: JPG, PNG, WEBP. Maks: 2MB</div>
              <img id="preview" src="" alt="preview" class="mt-2 rounded" style="width:120px;height:120px;object-fit:cover;display:none;border:1px solid #e5e7eb">
            </div>
          </div>
          <div class="d-flex gap-2 mt-4 pt-3 border-top">
            <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Simpan</button>
            <a href="index.php" class="btn btn-secondary">Batal</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<?php include 'footer.php'; ?>
<script>
function previewFoto(input) {
  const img = document.getElementById('preview');
  if (input.files && input.files[0]) {
    const reader = new FileReader();
    reader.onload = e => { img.src = e.target.result; img.style.display = 'block'; };
    reader.readAsDataURL(input.files[0]);
  }
}
</script>

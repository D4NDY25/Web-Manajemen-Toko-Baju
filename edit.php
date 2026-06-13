<?php
include 'auth.php';
include 'koneksi.php';

if ($_SESSION['role'] !== 'admin') {
  header('Location: index.php');
  exit;
}

$id = (int) ($_GET['id'] ?? 0);
if (!$id) { header('Location: index.php'); exit; }

$produk = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM produk WHERE id = $id"));
if (!$produk) { header('Location: index.php'); exit; }

$title = 'Edit Produk';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $nama     = mysqli_real_escape_string($koneksi, trim($_POST['nama']));
  $kategori = mysqli_real_escape_string($koneksi, $_POST['kategori']);
  $ukuran   = mysqli_real_escape_string($koneksi, trim($_POST['ukuran']));
  $warna    = mysqli_real_escape_string($koneksi, trim($_POST['warna']));
  $harga    = (int) $_POST['harga'];
  $stok     = (int) $_POST['stok'];
  $foto     = $produk['foto'];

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
        if ($foto && file_exists('uploads/' . $foto)) unlink('uploads/' . $foto);
        $nama_simpan = uniqid() . '.' . $ekstensi;
        move_uploaded_file($_FILES['foto']['tmp_name'], 'uploads/' . $nama_simpan);
        $foto = $nama_simpan;
      }
    }
    if (!$error) {
      mysqli_query($koneksi, "UPDATE produk SET nama='$nama', kategori='$kategori', ukuran='$ukuran', warna='$warna', harga=$harga, stok=$stok, foto='$foto' WHERE id=$id");
      header('Location: index.php?pesan=edit');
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
        <h6 class="mb-0 fw-bold"><i class="bi bi-pencil me-2 text-warning"></i>Edit Produk</h6>
      </div>
      <div class="card-body">

        <?php if ($error): ?>
          <div class="alert alert-danger py-2"><i class="bi bi-exclamation-circle me-2"></i><?= $error ?></div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label fw-semibold small">Nama Produk *</label>
              <input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($produk['nama']) ?>" required>
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold small">Kategori *</label>
              <select name="kategori" class="form-select" required>
                <option value="">-- Pilih --</option>
                <?php foreach (['Atasan','Bawahan','Dress','Outer','Aksesoris'] as $k): ?>
                  <option value="<?= $k ?>" <?= $produk['kategori'] === $k ? 'selected' : '' ?>><?= $k ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold small">Ukuran</label>
              <input type="text" name="ukuran" class="form-control" value="<?= htmlspecialchars($produk['ukuran']) ?>">
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold small">Warna</label>
              <input type="text" name="warna" class="form-control" value="<?= htmlspecialchars($produk['warna']) ?>">
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold small">Harga (Rp) *</label>
              <input type="number" name="harga" class="form-control" value="<?= $produk['harga'] ?>" required>
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold small">Stok *</label>
              <input type="number" name="stok" class="form-control" value="<?= $produk['stok'] ?>" required>
            </div>
            <div class="col-12">
              <label class="form-label fw-semibold small">Foto Produk</label>
              <?php if ($produk['foto'] && file_exists('uploads/' . $produk['foto'])): ?>
                <div class="mb-2">
                  <small class="text-muted d-block mb-1">Foto saat ini:</small>
                  <img src="uploads/<?= $produk['foto'] ?>" width="80" height="80" style="object-fit:cover;border-radius:8px;border:1px solid #e5e7eb" alt="foto">
                </div>
              <?php endif; ?>
              <input type="file" name="foto" class="form-control" accept=".jpg,.jpeg,.png,.webp" onchange="previewFoto(this)">
              <div class="form-text"><i class="bi bi-info-circle me-1"></i>Kosongkan jika tidak ingin mengganti foto. Format: JPG, PNG, WEBP. Maks: 2MB</div>
              <img id="preview" src="" alt="preview" class="mt-2 rounded" style="width:120px;height:120px;object-fit:cover;display:none;border:1px solid #e5e7eb">
            </div>
          </div>
          <div class="d-flex gap-2 mt-4 pt-3 border-top">
            <button type="submit" class="btn btn-warning"><i class="bi bi-save me-1"></i>Simpan Perubahan</button>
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

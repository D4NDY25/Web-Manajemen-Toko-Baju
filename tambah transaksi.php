<?php
include 'auth.php';
include 'koneksi.php';

$title = 'Catat Penjualan';
$produk_list = mysqli_query($koneksi, "SELECT * FROM produk ORDER BY nama ASC");
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $produk_id = (int) $_POST['produk_id'];
  $qty       = (int) $_POST['qty'];
  $pelanggan = mysqli_real_escape_string($koneksi, trim($_POST['pelanggan']) ?: 'Pelanggan');
  $tanggal   = mysqli_real_escape_string($koneksi, $_POST['tanggal']);

  if (!$produk_id || !$qty || !$tanggal) {
    $error = 'Isi semua kolom yang wajib diisi';
  } else {
    $produk = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM produk WHERE id = $produk_id"));
    if (!$produk) {
      $error = 'Produk tidak ditemukan!';
    } elseif ($produk['stok'] < $qty) {
      $error = "Stok tidak cukup. Stok tersedia: {$produk['stok']}";
    } else {
      $nama_produk = mysqli_real_escape_string($koneksi, $produk['nama']);
      $harga       = $produk['harga'];
      $total       = $harga * $qty;
      mysqli_query($koneksi, "INSERT INTO transaksi (produk_id, nama_produk, pelanggan, qty, harga, total, tanggal)
        VALUES ($produk_id, '$nama_produk', '$pelanggan', $qty, $harga, $total, '$tanggal')");
      mysqli_query($koneksi, "UPDATE produk SET stok = stok - $qty WHERE id = $produk_id");
      header('Location: transaksi.php?pesan=tambah');
      exit;
    }
  }
}

include 'sidebar.php';
?>

<div class="row justify-content-center">
  <div class="col-md-7">
    <div class="card">
      <div class="card-header bg-white border-bottom">
        <h6 class="mb-0 fw-bold"><i class="bi bi-bag-plus me-2 text-success"></i>Catat Penjualan Baru</h6>
      </div>
      <div class="card-body">

        <?php if ($error): ?>
          <div class="alert alert-danger py-2"><i class="bi bi-exclamation-circle me-2"></i><?= $error ?></div>
        <?php endif; ?>

        <form method="POST">
          <div class="mb-3">
            <label class="form-label fw-semibold small">Nama Pelanggan</label>
            <input type="text" name="pelanggan" class="form-control" placeholder="Opsional (default: Pelanggan)" value="<?= htmlspecialchars($_POST['pelanggan'] ?? '') ?>">
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold small">Pilih Produk *</label>
            <select name="produk_id" id="pilih-produk" class="form-select" onchange="updateHarga()" required>
              <option value="">-- Pilih Produk --</option>
              <?php
              mysqli_data_seek($produk_list, 0);
              while ($p = mysqli_fetch_assoc($produk_list)):
              ?>
                <option value="<?= $p['id'] ?>" data-harga="<?= $p['harga'] ?>" data-stok="<?= $p['stok'] ?>"
                  <?= (($_POST['produk_id'] ?? '') == $p['id']) ? 'selected' : '' ?>>
                  <?= htmlspecialchars($p['nama']) ?> — Stok: <?= $p['stok'] ?>
                </option>
              <?php endwhile; ?>
            </select>
          </div>
          <div class="row g-3 mb-3">
            <div class="col-md-6">
              <label class="form-label fw-semibold small">Harga Satuan</label>
              <input type="text" id="tampil-harga" class="form-control" readonly placeholder="Otomatis">
              <input type="hidden" id="harga-asli" name="harga_satuan">
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold small">Jumlah (Qty) *</label>
              <input type="number" name="qty" id="qty" class="form-control" value="<?= $_POST['qty'] ?? 1 ?>" min="1" oninput="hitungTotal()" required>
            </div>
          </div>

          <div class="card bg-light border-0 mb-3">
            <div class="card-body py-3 d-flex justify-content-between align-items-center">
              <span class="fw-semibold text-muted">Total Pembayaran</span>
              <span class="fw-bold fs-4 text-success" id="tampil-total">Rp 0</span>
            </div>
          </div>

          <div class="mb-3">
            <label class="form-label fw-semibold small">Tanggal *</label>
            <input type="date" name="tanggal" class="form-control" value="<?= $_POST['tanggal'] ?? date('Y-m-d') ?>" required>
          </div>

          <div class="d-flex gap-2 pt-3 border-top">
            <button type="submit" class="btn btn-success"><i class="bi bi-check-circle me-1"></i>Catat</button>
            <a href="transaksi.php" class="btn btn-secondary">Batal</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<?php include 'footer.php'; ?>
<script>
function formatRp(n) { return 'Rp ' + Number(n).toLocaleString('id-ID'); }
function updateHarga() {
  const sel   = document.getElementById('pilih-produk');
  const opt   = sel.options[sel.selectedIndex];
  const harga = opt.dataset.harga || 0;
  document.getElementById('tampil-harga').value = harga ? formatRp(harga) : '';
  document.getElementById('harga-asli').value   = harga;
  hitungTotal();
}
function hitungTotal() {
  const harga = parseInt(document.getElementById('harga-asli').value) || 0;
  const qty   = parseInt(document.getElementById('qty').value) || 0;
  document.getElementById('tampil-total').textContent = formatRp(harga * qty);
}
updateHarga();
</script>

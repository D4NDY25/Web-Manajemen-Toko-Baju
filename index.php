<?php
include 'auth.php';
include 'koneksi.php';

$title = 'Data Produk';

$per_halaman = 5;
$halaman     = isset($_GET['halaman']) ? (int)$_GET['halaman'] : 1;
$offset      = ($halaman - 1) * $per_halaman;

$cari  = isset($_GET['cari']) ? mysqli_real_escape_string($koneksi, $_GET['cari']) : '';
$where = $cari ? "WHERE nama LIKE '%$cari%' OR kategori LIKE '%$cari%' OR warna LIKE '%$cari%'" : '';

$total_data    = mysqli_fetch_row(mysqli_query($koneksi, "SELECT COUNT(*) FROM produk $where"))[0];
$total_halaman = ceil($total_data / $per_halaman);
$result        = mysqli_query($koneksi, "SELECT * FROM produk $where ORDER BY id DESC LIMIT $per_halaman OFFSET $offset");

$pesan = $_GET['pesan'] ?? '';

include 'sidebar.php';
?>

<?php if ($pesan === 'tambah'): ?>
  <div class="alert alert-success alert-dismissible fade show">Produk berhasil ditambahkan <button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
<?php elseif ($pesan === 'edit'): ?>
  <div class="alert alert-success alert-dismissible fade show">Produk berhasil diperbarui <button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
<?php elseif ($pesan === 'hapus'): ?>
  <div class="alert alert-warning alert-dismissible fade show">Produk berhasil dihapus <button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
<?php endif; ?>

<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2 bg-white border-bottom">
    <div>
      <h6 class="mb-0 fw-bold"><i class="bi bi-box-seam me-2 text-primary"></i>Daftar Produk</h6>
      <small class="text-muted">Total: <?= $total_data ?> produk</small>
    </div>
    <?php if ($_SESSION['role'] === 'admin'): ?>
      <a href="tambah.php" class="btn btn-primary btn-sm">+ Tambah Produk</a>
      <?php endif; ?>
      </div>
  <div class="card-body">

    <form method="GET" class="d-flex gap-2 mb-3">
      <div class="input-group" style="max-width:320px">
        <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
        <input type="text" name="cari" class="form-control border-start-0" placeholder="Cari nama, kategori, warna..." value="<?= htmlspecialchars($cari) ?>">
      </div>
      <button type="submit" class="btn btn-primary btn-sm">Cari</button>
      <?php if ($cari): ?>
        <a href="index.php" class="btn btn-secondary btn-sm">✕ Reset</a>
      <?php endif; ?>
    </form>

    <?php if ($cari): ?>
      <p class="text-muted small mb-2">Hasil: "<strong><?= htmlspecialchars($cari) ?></strong>" — <?= $total_data ?> produk ditemukan</p>
    <?php endif; ?>

    <div class="table-responsive">
      <table class="table table-hover">
        <thead>
          <tr>
            <th>No</th><th>Foto</th><th>Nama Produk</th><th>Kategori</th>
            <th>Ukuran</th><th>Warna</th><th>Harga</th><th>Stok</th><th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php if (mysqli_num_rows($result) === 0): ?>
            <tr><td colspan="9" class="text-center text-muted py-5">
              <i class="bi bi-inbox fs-2 d-block mb-2"></i>
              <?= $cari ? 'Produk tidak ditemukan.' : 'Belum ada produk.' ?>
            </td></tr>
          <?php else: ?>
            <?php $no = $offset + 1; while ($p = mysqli_fetch_assoc($result)): ?>
            <tr>
              <td class="text-muted"><?= $no++ ?></td>
              <td>
                <?php if ($p['foto'] && file_exists('uploads/' . $p['foto'])): ?>
                  <img src="uploads/<?= $p['foto'] ?>" width="45" height="45" style="object-fit:cover;border-radius:8px;border:1px solid #e5e7eb" alt="foto">
                <?php else: ?>
                <?php endif; ?>
              </td>
              <td class="fw-semibold"><?= htmlspecialchars($p['nama']) ?></td>
              <td><span class="badge bg-primary bg-opacity-10 text-primary"><?= $p['kategori'] ?></span></td>
              <td><?= htmlspecialchars($p['ukuran'] ?: '-') ?></td>
              <td><?= htmlspecialchars($p['warna'] ?: '-') ?></td>
              <td class="fw-semibold">Rp <?= number_format($p['harga'], 0, ',', '.') ?></td>
              <td>
                <span class="<?= $p['stok'] == 0 ? 'stok-habis' : ($p['stok'] <= 5 ? 'stok-low' : 'stok-ok') ?>">
                  <?= $p['stok'] ?>
                </span>
              </td>
                <td>
                   <?php if ($_SESSION['role'] === 'admin'): ?>
                    <a href="edit.php?id=<?= $p['id'] ?>" class="btn btn-warning btn-sm"><i class="bi bi-pencil"></i></a>
                    <a href="hapus.php?id=<?= $p['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus?')"><i class="bi bi-trash"></i></a>
                  <?php elseif ($_SESSION['role'] === 'gudang'): ?>
                    <a href="edit stok.php?id=<?= $p['id'] ?>" class="btn btn-success btn-sm"><i class="bi bi-box-seam"></i> Edit Stok</a>
                  <?php else: ?>
                    <span class="text-muted small">-</span>
                  <?php endif; ?>
                </td>
            </tr>
            <?php endwhile; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>

    <!-- Pagination -->
    <?php if ($total_halaman > 1): ?>
    <nav class="mt-3">
      <ul class="pagination pagination-sm justify-content-center mb-0">
        <li class="page-item <?= $halaman == 1 ? 'disabled' : '' ?>">
          <a class="page-link" href="?halaman=<?= $halaman-1 ?>&cari=<?= urlencode($cari) ?>">«</a>
        </li>
        <?php for ($i = 1; $i <= $total_halaman; $i++): ?>
          <li class="page-item <?= $i == $halaman ? 'active' : '' ?>">
            <a class="page-link" href="?halaman=<?= $i ?>&cari=<?= urlencode($cari) ?>"><?= $i ?></a>
          </li>
        <?php endfor; ?>
        <li class="page-item <?= $halaman == $total_halaman ? 'disabled' : '' ?>">
          <a class="page-link" href="?halaman=<?= $halaman+1 ?>&cari=<?= urlencode($cari) ?>">»</a>
        </li>
      </ul>
    </nav>
    <?php endif; ?>

  </div>
</div>

<?php include 'footer.php'; ?>

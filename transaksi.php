<?php
include 'auth.php';
include 'koneksi.php';

$title = 'Transaksi Penjualan';

$per_halaman = 5;
$halaman     = isset($_GET['halaman']) ? (int)$_GET['halaman'] : 1;
$offset      = ($halaman - 1) * $per_halaman;

$cari  = isset($_GET['cari']) ? mysqli_real_escape_string($koneksi, $_GET['cari']) : '';
$where = $cari ? "WHERE t.nama_produk LIKE '%$cari%' OR t.pelanggan LIKE '%$cari%'" : '';

$total_data    = mysqli_fetch_row(mysqli_query($koneksi, "SELECT COUNT(*) FROM transaksi t $where"))[0];
$total_halaman = ceil($total_data / $per_halaman);
$result        = mysqli_query($koneksi, "SELECT t.* FROM transaksi t $where ORDER BY t.id DESC LIMIT $per_halaman OFFSET $offset");

$bulan_ini = date('Y-m');
$omset     = mysqli_fetch_row(mysqli_query($koneksi, "SELECT SUM(total) FROM transaksi WHERE DATE_FORMAT(tanggal, '%Y-%m') = '$bulan_ini'"))[0] ?? 0;
$total_trx = mysqli_fetch_row(mysqli_query($koneksi, "SELECT COUNT(*) FROM transaksi WHERE DATE_FORMAT(tanggal, '%Y-%m') = '$bulan_ini'"))[0] ?? 0;

$pesan = $_GET['pesan'] ?? '';

include 'sidebar.php';
?>

<?php if ($pesan === 'tambah'): ?>
  <div class="alert alert-success alert-dismissible fade show">Transaksi baru berhasil dicatat <button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
<?php elseif ($pesan === 'hapus'): ?>
  <div class="alert alert-warning alert-dismissible fade show">Transaksi berhasil dihapus <button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
<?php endif; ?>

<!-- Ringkasan -->
<div class="row g-3 mb-4">
  <div class="col-md-6">
    <div class="card">
      <div class="card-body d-flex align-items-center gap-3">
        <div>
          <div class="fw-bold fs-5">Rp <?= number_format($omset, 0, ',', '.') ?></div>
          <div class="text-muted small">Omset <?= date('F Y') ?></div>
        </div>
      </div>
    </div>
  </div>
  <div class="col-md-6">
    <div class="card">
      <div class="card-body d-flex align-items-center gap-3">
        <div>
          <div class="fw-bold fs-5"><?= $total_trx ?> Transaksi</div>
          <div class="text-muted small">Bulan <?= date('F Y') ?></div>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2 bg-white border-bottom">
    <div>
      <h6 class="mb-0 fw-bold"><i class="bi bi-bag-check me-2 text-success"></i>Riwayat Transaksi</h6>
      <small class="text-muted">Total: <?= $total_data ?> transaksi</small>
    </div>
     <?php if ($_SESSION['role'] === 'admin' || $_SESSION['role'] === 'kasir'): ?>
      <a href="tambah transaksi.php" class="btn btn-success btn-sm"><i class="bi bi-plus-lg me-1"></i>Catat Penjualan</a>
     <?php endif; ?>
  </div>
  <div class="card-body">

    <form method="GET" class="d-flex gap-2 mb-3">
      <div class="input-group" style="max-width:320px">
        <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
        <input type="text" name="cari" class="form-control border-start-0" placeholder="Cari produk / pelanggan..." value="<?= htmlspecialchars($cari) ?>">
      </div>
      <button type="submit" class="btn btn-primary btn-sm">Cari</button>
      <?php if ($cari): ?>
        <a href="transaksi.php" class="btn btn-secondary btn-sm">✕ Reset</a>
      <?php endif; ?>
    </form>

    <div class="table-responsive">
      <table class="table table-hover">
        <thead>
          <tr>
            <th>No</th><th>Pelanggan</th><th>Produk</th>
            <th>Qty</th><th>Harga</th><th>Total</th><th>Tanggal</th><th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php if (mysqli_num_rows($result) === 0): ?>
            <tr><td colspan="8" class="text-center text-muted py-5">
              <i class="bi bi-inbox fs-2 d-block mb-2"></i>
              <?= $cari ? 'Transaksi tidak ditemukan.' : 'Belum ada transaksi.' ?>
            </td></tr>
          <?php else: ?>
            <?php $no = $offset + 1; while ($t = mysqli_fetch_assoc($result)): ?>
            <tr>
              <td class="text-muted"><?= $no++ ?></td>
              <td><?= htmlspecialchars($t['pelanggan']) ?></td>
              <td><?= htmlspecialchars($t['nama_produk']) ?></td>
              <td><?= $t['qty'] ?></td>
              <td>Rp <?= number_format($t['harga'], 0, ',', '.') ?></td>
              <td><strong>Rp <?= number_format($t['total'], 0, ',', '.') ?></strong></td>
              <td><?= $t['tanggal'] ?></td>
                <td>
                  <?php if ($_SESSION['role'] === 'admin'): ?>
                  <a href="hapus transaksi.php?id=<?= $t['id'] ?>" class="btn btn-danger btn-sm"
                    onclick="return confirm('Hapus transaksi ini?')"><i class="bi bi-trash"></i></a>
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

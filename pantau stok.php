<?php
include 'auth.php';
include 'koneksi.php';

$title = 'Stok Menipis';

$result = mysqli_query($koneksi, "SELECT * FROM produk WHERE stok <= 5 ORDER BY stok ASC");
$total  = mysqli_num_rows($result);

include 'sidebar.php';
?>

<?php if ($total > 0): ?>
  <div class="alert alert-warning">
    <i class="bi bi-exclamation-triangle me-2"></i>
    Terdapat <strong><?= $total ?></strong> produk dengan sisa stok sedikit
  </div>
<?php endif; ?>

<div class="card">
  <div class="card-header bg-white border-bottom">
    <h6 class="mb-0 fw-bold"><i class="bi bi-exclamation-triangle me-2 text-warning"></i>Produk Stok Menipis (≤ 5)</h6>
  </div>
  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-hover">
        <thead>
          <tr>
            <th>No</th><th>Foto</th><th>Nama Produk</th><th>Kategori</th>
            <th>Ukuran</th><th>Warna</th><th>Harga</th><th>Stok</th><th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php if ($total === 0): ?>
            <tr><td colspan="9" class="text-center text-muted py-5">
              <i class="bi bi-check-circle fs-2 d-block mb-2 text-success"></i>
              Semua stok produk aman
            </td></tr>
          <?php else: ?>
            <?php $no = 1; while ($p = mysqli_fetch_assoc($result)): ?>
            <tr>
              <td><?= $no++ ?></td>
              <td>
                <?php if ($p['foto'] && file_exists('uploads/' . $p['foto'])): ?>
                  <img src="uploads/<?= $p['foto'] ?>" width="45" height="45" style="object-fit:cover;border-radius:8px;border:1px solid #e5e7eb">
                <?php else: ?>
                  <div style="width:45px;height:45px;background:#f3f4f6;border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:20px"></div>
                <?php endif; ?>
              </td>
              <td class="fw-semibold"><?= htmlspecialchars($p['nama']) ?></td>
              <td><span class="badge bg-primary bg-opacity-10 text-primary"><?= $p['kategori'] ?></span></td>
              <td><?= htmlspecialchars($p['ukuran'] ?: '-') ?></td>
              <td><?= htmlspecialchars($p['warna'] ?: '-') ?></td>
              <td>Rp <?= number_format($p['harga'], 0, ',', '.') ?></td>
              <td>
                <span class="<?= $p['stok'] == 0 ? 'stok-habis' : 'stok-low' ?>">
                  <?= $p['stok'] == 0 ? 'Habis' : $p['stok'] . ' pcs' ?>
                </span>
              </td>
              <td>
                <a href="edit.php?id=<?= $p['id'] ?>" class="btn btn-warning btn-sm"><i class="bi bi-pencil"></i> Edit Stok</a>
              </td>
            </tr>
            <?php endwhile; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php include 'footer.php'; ?>

<?php
include 'auth.php';
include 'koneksi.php';

$title = 'Dashboard';

// Statistik
$total_produk   = mysqli_fetch_row(mysqli_query($koneksi, "SELECT COUNT(*) FROM produk"))[0];
$total_trx      = mysqli_fetch_row(mysqli_query($koneksi, "SELECT COUNT(*) FROM transaksi"))[0];
$stok_menipis   = mysqli_fetch_row(mysqli_query($koneksi, "SELECT COUNT(*) FROM produk WHERE stok <= 5 AND stok > 0"))[0];
$stok_habis     = mysqli_fetch_row(mysqli_query($koneksi, "SELECT COUNT(*) FROM produk WHERE stok = 0"))[0];

$bulan_ini = date('Y-m');
$omset     = mysqli_fetch_row(mysqli_query($koneksi, "SELECT SUM(total) FROM transaksi WHERE DATE_FORMAT(tanggal, '%Y-%m') = '$bulan_ini'"))[0] ?? 0;
$trx_bulan = mysqli_fetch_row(mysqli_query($koneksi, "SELECT COUNT(*) FROM transaksi WHERE DATE_FORMAT(tanggal, '%Y-%m') = '$bulan_ini'"))[0] ?? 0;

// Transaksi terbaru
$trx_terbaru = mysqli_query($koneksi, "SELECT * FROM transaksi ORDER BY id DESC LIMIT 5");

// Produk stok menipis
$produk_menipis = mysqli_query($koneksi, "SELECT * FROM produk WHERE stok <= 5 ORDER BY stok ASC LIMIT 5");

// Data grafik 6 bulan terakhir
$labels = [];
$data_omset = [];
for ($i = 5; $i >= 0; $i--) {
  $bln      = date('Y-m', strtotime("-$i months"));
  $nama_bln = date('M Y', strtotime("-$i months"));
  $omset_bln = mysqli_fetch_row(mysqli_query($koneksi, "SELECT SUM(total) FROM transaksi WHERE DATE_FORMAT(tanggal, '%Y-%m') = '$bln'"))[0] ?? 0;
  $labels[]     = $nama_bln;
  $data_omset[] = (int) $omset_bln;
}
$labels_json     = json_encode($labels);
$data_omset_json = json_encode($data_omset);

include 'sidebar.php';
?>

<div class="row g-3 mb-4">
  <div class="col-md-3 col-6">
    <div class="card h-100">
      <div class="card-body d-flex align-items-center gap-3">
        <div>
          <div class="fw-bold fs-4"><?= $total_produk ?></div>
          <div class="text-muted small">Total Produk</div>
        </div>
      </div>
    </div>
  </div>
  <div class="col-md-3 col-6">
    <div class="card h-100">
      <div class="card-body d-flex align-items-center gap-3">
        <div>
          <div class="fw-bold fs-4"><?= $total_trx ?></div>
          <div class="text-muted small">Total Transaksi</div>
        </div>
      </div>
    </div>
  </div>
  <div class="col-md-3 col-6">
    <div class="card h-100">
      <div class="card-body d-flex align-items-center gap-3">
        <div>
          <div class="fw-bold" style="font-size:15px">Rp <?= number_format($omset, 0, ',', '.') ?></div>
          <div class="text-muted small">Omset Bulan Ini</div>
        </div>
      </div>
    </div>
  </div>
  <div class="col-md-3 col-6">
    <div class="card h-100">
      <div class="card-body d-flex align-items-center gap-3">
        <div>
          <div class="fw-bold fs-4"><?= $stok_menipis + $stok_habis ?></div>
          <div class="text-muted small">Stok Bermasalah</div>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="row g-3 mb-4">
  <div class="col-md-7">
    <div class="card h-100">
      <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center">
        <h6 class="mb-0 fw-bold"><i class="bi bi-clock-history me-2 text-primary"></i>Transaksi Terbaru</h6>
        <a href="transaksi.php" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
      </div>
      <div class="card-body p-0">
        <table class="table table-hover mb-0">
          <thead>
            <tr>
              <th>Pelanggan</th><th>Produk</th><th>Total</th><th>Tanggal</th>
            </tr>
          </thead>
          <tbody>
            <?php if (mysqli_num_rows($trx_terbaru) === 0): ?>
              <tr><td colspan="4" class="text-center text-muted py-4">Belum ada transaksi</td></tr>
            <?php else: ?>
              <?php while ($t = mysqli_fetch_assoc($trx_terbaru)): ?>
              <tr>
                <td><?= htmlspecialchars($t['pelanggan']) ?></td>
                <td><?= htmlspecialchars($t['nama_produk']) ?></td>
                <td><strong>Rp <?= number_format($t['total'], 0, ',', '.') ?></strong></td>
                <td class="text-muted small"><?= $t['tanggal'] ?></td>
              </tr>
              <?php endwhile; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <div class="col-md-5">
    <div class="card h-100">
      <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center">
        <h6 class="mb-0 fw-bold"><i class="bi bi-exclamation-triangle me-2 text-warning"></i>Stok Menipis</h6>
        <a href="pantau stok.php" class="btn btn-sm btn-outline-warning">Lihat Semua</a>
      </div>
      <div class="card-body p-0">
        <table class="table table-hover mb-0">
          <thead>
            <tr><th>Produk</th><th>Stok</th></tr>
          </thead>
          <tbody>
            <?php if (mysqli_num_rows($produk_menipis) === 0): ?>
              <tr><td colspan="2" class="text-center text-muted py-4">Semua stok produk aman</td></tr>
            <?php else: ?>
              <?php while ($p = mysqli_fetch_assoc($produk_menipis)): ?>
              <tr>
                <td><?= htmlspecialchars($p['nama']) ?></td>
                <td>
                  <span class="<?= $p['stok'] == 0 ? 'stok-habis' : 'stok-low' ?>">
                    <?= $p['stok'] == 0 ? 'Habis' : $p['stok'] . ' pcs' ?>
                  </span>
                </td>
              </tr>
              <?php endwhile; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<div class="card">
  <div class="card-header bg-white border-bottom">
    <h6 class="mb-0 fw-bold"><i class="bi bi-bar-chart me-2 text-primary"></i>Grafik Omset 6 Bulan Terakhir</h6>
  </div>
  <div class="card-body">
    <canvas id="grafikOmset" height="80"></canvas>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('grafikOmset').getContext('2d');
new Chart(ctx, {
  type: 'bar',
  data: {
    labels: <?= $labels_json ?>,
    datasets: [{
      label: 'Omset (Rp)',
      data: <?= $data_omset_json ?>,
      backgroundColor: 'rgba(0, 255, 8, 0.2)',
      borderColor: 'rgb(26, 255, 64)',
      borderWidth: 2,
      borderRadius: 6,
    }]
  },
  options: {
    responsive: true,
    plugins: {
      legend: { display: false },
      tooltip: {
        callbacks: {
          label: ctx => 'Rp ' + ctx.raw.toLocaleString('id-ID')
        }
      }
    },
    scales: {
      y: {
        beginAtZero: true,
        ticks: {
          callback: val => 'Rp ' + val.toLocaleString('id-ID')
        }
      }
    }
  }
});
</script>

<?php include 'footer.php'; ?>
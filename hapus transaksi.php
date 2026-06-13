<?php
include 'auth.php';
include 'koneksi.php';

if ($_SESSION['role'] !== 'admin') {
  header('Location: transaksi.php');
  exit;
}

$id = (int) ($_GET['id'] ?? 0);
if (!$id) { header('Location: transaksi.php'); exit; }

mysqli_query($koneksi, "DELETE FROM transaksi WHERE id = $id");
header('Location: transaksi.php?pesan=hapus');
exit;

<?php
include 'auth.php';
include 'koneksi.php';

if ($_SESSION['role'] !== 'admin') {
  header('Location: index.php');
  exit;
}

$id = (int) ($_GET['id'] ?? 0);
if (!$id) { header('Location: index.php'); exit; }

$produk = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT foto FROM produk WHERE id = $id"));
if ($produk && $produk['foto'] && file_exists('uploads/' . $produk['foto'])) {
  unlink('uploads/' . $produk['foto']);
}

mysqli_query($koneksi, "DELETE FROM produk WHERE id = $id");
header('Location: index.php?pesan=hapus');
exit;

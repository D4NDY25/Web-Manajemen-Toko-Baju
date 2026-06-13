<?php
$host     = 'localhost';
$user     = 'root';
$password = '';
$database = 'data_stok_produk';

$koneksi = mysqli_connect($host, $user, $password, $database);

if (!$koneksi) {
  die('<div class="container mt-5"><div class="alert alert-danger">
    Koneksi database gagal, Pastikan Laragon sudah berjalan.<br>
    Error: ' . mysqli_connect_error() . '
  </div></div>');
}

mysqli_set_charset($koneksi, 'utf8');
?>

<?php
include 'koneksi.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $nama = $_POST['nama'];
  $harga = $_POST['harga'];
  $stok = $_POST['stok'];

  $conn->query("INSERT INTO barang (nama, harga, stok) VALUES ('$nama', '$harga', '$stok')");
  header("Location: index.php");
  exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Tambah Barang</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <h1>Tambah Barang</h1>
  <form method="POST">
    <label>Kode Barang</label>
    <input type="text" name="id" require>
    <label>Nama Barang:</label>
    <input type="text" name="nama" required>
    <label>Harga:</label>
    <input type="number" name="harga" required>
    <label>Stok:</label>
    <input type="number" name="stok" required>
    <button type="submit">Simpan</button>
    <a href="index.php" class="btn-back">Kembali</a>
  </form>
</body>
</html>

<?php
include 'koneksi.php';
$id = $_GET['id'];
$result = $conn->query("SELECT * FROM barang WHERE id=$id");
$row = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $nama = $_POST['nama'];
  $harga = $_POST['harga'];
  $stok = $_POST['stok'];

  $conn->query("UPDATE barang SET nama='$nama', harga='$harga', stok='$stok' WHERE id=$id");
  header("Location: index.php");
  exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Edit Barang</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <h1>Edit Barang</h1>
  <form method="POST">
    <label>Kode Barang</label>
    <input type="text" name="id" value="<?= $row['id'] ?>" require>
    <label>Nama Barang:</label>
    <input type="text" name="nama" value="<?= $row['nama'] ?>" required>
    <label>Harga:</label>
    <input type="number" name="harga" value="<?= $row['harga'] ?>" required>
    <label>Stok:</label>
    <input type="number" name="stok" value="<?= $row['stok'] ?>" required>
    <button type="submit">Update</button>
    <a href="index.php" class="btn-back">Kembali</a>
  </form>
</body>
</html>

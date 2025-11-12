<?php
include 'koneksi.php';
$result = $conn->query("SELECT * FROM barang");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>CRUD Barang</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <h1>Data Barang</h1>
  <a href="tambah_barang.php" class="btn">+ Tambah Barang</a>

  <table border="1" cellpadding="8" cellspacing="0">
    <tr>
      <th>Kode Barang</th>
      <th>Nama Barang</th>
      <th>Harga</th>
      <th>Aksi</th>
    </tr>
    <?php while ($row = $result->fetch_assoc()): ?>
    <tr>
      <td><?= htmlspecialchars($row['kode']) ?></td>
      <td><?= htmlspecialchars($row['nama']) ?></td>
      <td>Rp <?= number_format($row['harga'], 0, ',', '.') ?></td>
      <td>
        <a href="edit_barang.php?id=<?= $row['id'] ?>" class="edit">Edit</a>
        <a href="hapus_barang.php?id=<?= $row['id'] ?>" class="delete" onclick="return confirm('Yakin ingin hapus?')">Hapus</a>
      </td>
    </tr>
    <?php endwhile; ?>
  </table>
</body>
</html>

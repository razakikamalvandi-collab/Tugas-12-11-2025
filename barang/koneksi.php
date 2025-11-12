<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "barang";

$conn = new mysqli($servername, $username, $password);

$conn->query("CREATE DATABASE IF NOT EXISTS $dbname");
$conn->close();

$conn = new mysqli($servername, $username, $password, $dbname);

$conn->query("CREATE TABLE IF NOT EXISTS barang (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  harga INT NOT NULL,
  stok INT NOT NULL
)");
?>

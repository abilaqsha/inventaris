<?php
// Koneksi ke database
$host = "localhost";
$user = "root";
$pass = "";
$db   = "inventaris_barang";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    echo "Gagal terhubung ke database.";
    exit;
}
?>

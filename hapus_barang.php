<?php
include "koneksi.php";

$id = $_GET['id'];

$data = mysqli_query($conn, "SELECT foto FROM barang WHERE id_barang='$id'");
$row = mysqli_fetch_assoc($data);

// hapus file foto
unlink("uploads/" . $row['foto']);

mysqli_query($conn, "DELETE FROM barang WHERE id_barang='$id'");

echo "<script>alert('Data berhasil dihapus!'); window.location='list_barang.php';</script>";
?>

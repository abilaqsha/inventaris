<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}
include "koneksi.php";

// ambil jumlah kategori dan barang
$getKat = mysqli_query($conn, "SELECT COUNT(*) AS jml FROM kategori");
$jumlahKategori = mysqli_fetch_assoc($getKat)['jml'];

$getBarang = mysqli_query($conn, "SELECT COUNT(*) AS jml FROM barang");
$jumlahBarang = mysqli_fetch_assoc($getBarang)['jml'];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Inventaris</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body style="background:#eef2ff;">

<nav class="navbar navbar-dark" style="background:#1e3799;">
    <div class="container d-flex justify-content-between">
        <span class="navbar-brand"><i class="bi bi-box-seam"></i> Inventaris SMKN 2 Padang</span>
        <span class="text-white">
            <?= $_SESSION['username']; ?> | 
            <a href="logout.php" class="text-white text-decoration-none">Logout</a>
        </span>
    </div>
</nav>

<div class="container mt-5">
    <h3 class="text-center fw-bold text-primary mb-4">Selamat Datang</h3>
    <div class="row justify-content-center g-4">
        <div class="col-md-4">
            <div class="card p-4 text-center shadow-sm">
                <i class="bi bi-tags-fill" style="font-size:40px;color:#1e3799;"></i>
                <p class="mt-2 mb-1">Jumlah Kategori</p>
                <h1 class="text-primary"><?= $jumlahKategori; ?></h1>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card p-4 text-center shadow-sm">
                <i class="bi bi-box-fill" style="font-size:40px;color:#1e3799;"></i>
                <p class="mt-2 mb-1">Jumlah Barang</p>
                <h1 class="text-primary"><?= $jumlahBarang; ?></h1>
            </div>
        </div>
    </div>
    <div class="text-center mt-5">
        <a href="list_kategori.php" class="btn btn-primary me-2">Kategori</a>
        <a href="list_barang.php" class="btn btn-success">Barang</a>
    </div>
</div>

</body>
</html>

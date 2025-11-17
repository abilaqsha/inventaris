<?php include "koneksi.php"; ?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Kategori</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background:#eef3ff;">

<div class="container d-flex justify-content-center align-items-center" style="min-height:100vh;">

    <div class="card shadow-sm p-4" style="width:400px; border-radius:12px;">

        <h3 class="text-center mb-4 fw-bold text-primary">Tambah Kategori</h3>

        <form method="POST">

            <div class="mb-3">
                <label class="fw-semibold">Nama Kategori</label>
                <input type="text" name="nama_kategori" class="form-control" required>
            </div>

            <button type="submit" name="simpan" class="btn btn-primary w-100 fw-bold">Simpan</button>

        </form>

        <a href="list_kategori.php" class="btn btn-secondary w-100 mt-3">Kembali</a>

    </div>

</div>

<?php
if (isset($_POST['simpan'])) {
    $nama = $_POST['nama_kategori'];

    mysqli_query($conn, "INSERT INTO kategori (nama_kategori) VALUES ('$nama')");

    echo "<script>alert('Kategori berhasil ditambahkan!'); window.location='list_kategori.php';</script>";
}
?>

</body>
</html>

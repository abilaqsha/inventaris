<?php 
include "koneksi.php";

$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM kategori WHERE id_kategori='$id'");
$row = mysqli_fetch_assoc($data);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Kategori</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background:#eef3ff;">

<div class="container d-flex justify-content-center align-items-center" style="height:100vh;">
    <div class="card shadow-sm p-4" style="width:400px; border-radius:12px;">

        <h3 class="text-center mb-4 text-primary fw-bold">Edit Kategori</h3>

        <form method="POST">
            <label class="fw-semibold mb-1">Nama Kategori</label>
            <input type="text" name="nama_kategori" value="<?= htmlspecialchars($row['nama_kategori']); ?>" 
                   class="form-control mb-3" required>

            <button type="submit" name="update" class="btn btn-primary w-100 fw-bold">Update</button>
        </form>

        <a href="list_kategori.php" class="btn btn-secondary w-100 mt-3">Kembali</a>

    </div>
</div>

<?php
if (isset($_POST['update'])) {
    $nama = $_POST['nama_kategori'];

    mysqli_query($conn, "UPDATE kategori SET nama_kategori='$nama' WHERE id_kategori='$id'");

    echo "<script>alert('Kategori berhasil diperbarui!'); window.location='list_kategori.php';</script>";
}
?>

</body>
</html>

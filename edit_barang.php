<?php 
include "koneksi.php";

$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM barang WHERE id_barang='$id'");
$row = mysqli_fetch_assoc($data);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Barang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background-color: #eef3ff;">

<div class="container py-5">

    <h2 class="text-center text-primary fw-bold mb-4">Edit Barang</h2>

    <div class="card shadow-sm">
        <div class="card-body">

            <form method="POST" enctype="multipart/form-data" class="row g-3">

                <div class="col-md-12">
                    <label class="form-label fw-semibold">Nama Barang</label>
                    <input type="text" name="nama" class="form-control" 
                           value="<?= htmlspecialchars($row['nama_barang']); ?>" required>
                </div>

                <div class="col-md-12">
                    <label class="form-label fw-semibold">Kategori</label>
                    <select name="kategori" class="form-select" required>
                        <?php
                        $kat = mysqli_query($conn, "SELECT * FROM kategori");
                        while ($k = mysqli_fetch_assoc($kat)) {
                            $selected = $k['id_kategori'] == $row['id_kategori'] ? "selected" : "";
                            echo "<option value='{$k['id_kategori']}' $selected>{$k['nama_kategori']}</option>";
                        }
                        ?>
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Stok</label>
                    <input type="number" name="stok" class="form-control" 
                           value="<?= $row['jumlah_stok']; ?>" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Harga</label>
                    <input type="number" name="harga" class="form-control" 
                           value="<?= $row['harga_barang']; ?>" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Tanggal Masuk</label>
                    <input type="date" name="tanggal" class="form-control" 
                           value="<?= $row['tanggal_masuk']; ?>" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Foto Lama</label><br>
                    <img src="uploads/<?= $row['foto']; ?>" width="100" class="rounded border">
                </div>

                <div class="col-md-12">
                    <label class="form-label fw-semibold">Ganti Foto (Opsional)</label>
                    <input type="file" name="foto" class="form-control">
                </div>

                <div class="col-md-12">
                    <button type="submit" name="update" class="btn btn-primary w-100 fw-bold">Update</button>
                </div>

            </form>

            <a href="list_barang.php" class="btn btn-secondary mt-3 w-100">Kembali</a>

        </div>
    </div>

</div>

<?php
if (isset($_POST['update'])) {

    $nama = $_POST['nama'];
    $kat = $_POST['kategori'];
    $stok = $_POST['stok'];
    $harga = $_POST['harga'];
    $tanggal = $_POST['tanggal'];

    // jika ganti foto
    if (!empty($_FILES['foto']['name'])) {

        // hapus foto lama
        unlink("uploads/" . $row['foto']);

        // upload foto baru
        $foto = $_FILES['foto']['name'];
        $tmp  = $_FILES['foto']['tmp_name'];
        move_uploaded_file($tmp, "uploads/" . $foto);

        mysqli_query($conn, "UPDATE barang SET
            nama_barang='$nama',
            id_kategori='$kat',
            jumlah_stok='$stok',
            harga_barang='$harga',
            tanggal_masuk='$tanggal',
            foto='$foto'
            WHERE id_barang='$id'");
    } else {
        mysqli_query($conn, "UPDATE barang SET
            nama_barang='$nama',
            id_kategori='$kat',
            jumlah_stok='$stok',
            harga_barang='$harga',
            tanggal_masuk='$tanggal'
            WHERE id_barang='$id'");
    }

    echo "<script>alert('Barang berhasil diperbarui!'); window.location='list_barang.php';</script>";
}
?>

</body>
</html>

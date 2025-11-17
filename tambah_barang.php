<?php include "koneksi.php"; ?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Barang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background-color: #eef3ff;">

<div class="container py-5">

    <h2 class="text-center text-primary fw-bold mb-4">Tambah Barang</h2>

    <div class="card shadow-sm">
        <div class="card-body">

            <form method="POST" enctype="multipart/form-data" class="row g-3">

                <div class="col-md-12">
                    <label class="form-label fw-semibold">Nama Barang</label>
                    <input type="text" name="nama" class="form-control" required>
                </div>

                <div class="col-md-12">
                    <label class="form-label fw-semibold">Kategori</label>
                    <select name="kategori" class="form-select" required>
                        <option value="">-- Pilih Kategori --</option>
                        <?php
                        $kat = mysqli_query($conn, "SELECT * FROM kategori");
                        while ($k = mysqli_fetch_assoc($kat)) {
                            echo "<option value='{$k['id_kategori']}'>{$k['nama_kategori']}</option>";
                        }
                        ?>
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Stok</label>
                    <input type="number" name="stok" class="form-control" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Harga</label>
                    <input type="number" name="harga" class="form-control" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Tanggal Masuk</label>
                    <input type="date" name="tanggal" class="form-control" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Foto Barang</label>
                    <input type="file" name="foto" class="form-control" required>
                </div>

                <div class="col-md-12">
                    <button type="submit" name="simpan" class="btn btn-primary w-100 fw-bold">Simpan</button>
                </div>

            </form>

            <a href="list_barang.php" class="btn btn-secondary mt-3">Kembali</a>

        </div>
    </div>
</div>

<?php
if (isset($_POST['simpan'])) {

    $nama = $_POST['nama'];
    $kat = $_POST['kategori'];
    $stok = $_POST['stok'];
    $harga = $_POST['harga'];
    $tanggal = $_POST['tanggal'];

    $foto = $_FILES['foto']['name'];
    $tmp  = $_FILES['foto']['tmp_name'];

    move_uploaded_file($tmp, "uploads/" . $foto);

    mysqli_query($conn, "INSERT INTO barang 
        (nama_barang, id_kategori, jumlah_stok, harga_barang, tanggal_masuk, foto)
        VALUES ('$nama', '$kat', '$stok', '$harga', '$tanggal', '$foto')");

    echo "<script>alert('Barang berhasil ditambahkan!'); window.location='list_barang.php';</script>";
}
?>

</body>
</html>

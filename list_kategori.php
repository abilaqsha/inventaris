<?php
include "koneksi.php"; // path sudah disesuaikan
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Kategori</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background-color: #eef3ff;">

<div class="container py-5">

    <h2 class="text-center mb-4 fw-bold text-primary">
        Data Kategori
    </h2>

    <div class="card shadow-sm">
        <div class="card-body">

            <!-- Tombol tambah + pencarian -->
            <div class="row mb-3">
                <div class="col-md-4 mb-2">
                    <a href="tambah_kategori.php" class="btn btn-primary w-100">Tambah Kategori</a>
                </div>
                <div class="col-md-8">
                    <form method="GET" class="d-flex gap-2">
                        <input type="text" name="cari" class="form-control" placeholder="Cari kategori..."
                               value="<?= isset($_GET['cari']) ? htmlspecialchars($_GET['cari']) : ''; ?>">
                        <button class="btn btn-success">Cari</button>
                    </form>
                </div>
            </div>

            <!-- Tabel kategori -->
            <table class="table table-bordered text-center">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Kategori</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $where = "";
                if (!empty($_GET['cari'])) {
                    $cari = mysqli_real_escape_string($conn, $_GET['cari']);
                    $where = "WHERE nama_kategori LIKE '%$cari%'";
                }

                $data = mysqli_query($conn, "SELECT * FROM kategori $where ORDER BY id_kategori DESC");
                $no = 1;
                while ($row = mysqli_fetch_assoc($data)) { ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= htmlspecialchars($row['nama_kategori']); ?></td>
                        <td>
                            <a href="edit_kategori.php?id=<?= $row['id_kategori']; ?>" class="btn btn-warning btn-sm">Edit</a>
                            <a href="hapus_kategori.php?id=<?= $row['id_kategori']; ?>" onclick="return confirm('Yakin hapus?')"
                               class="btn btn-danger btn-sm">Hapus</a>
                        </td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>

            <a href="index.php" class="btn btn-secondary mt-3">Kembali</a>

        </div>
    </div>

</div>

</body>
</html>

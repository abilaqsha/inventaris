<?php
include "koneksi.php"; // path sudah disesuaikan
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Barang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background-color: #eef3ff;">

<div class="container py-5">

    <h2 class="text-center mb-4 fw-bold text-primary">Data Barang</h2>

    <div class="card shadow-sm">
        <div class="card-body">

            <!-- Tombol tambah + filter/pencarian -->
            <div class="row mb-3">
                <div class="col-md-3 mb-2">
                    <a href="tambah_barang.php" class="btn btn-primary w-100">Tambah Barang</a>
                </div>
                <div class="col-md-9">
                    <form method="GET" class="d-flex gap-2">
                        <input type="text" name="cari" class="form-control" placeholder="Cari barang..."
                               value="<?= isset($_GET['cari']) ? htmlspecialchars($_GET['cari']) : ''; ?>">

                        <select class="form-select" name="kategori">
                            <option value="">Semua Kategori</option>
                            <?php
                            $kategoriList = mysqli_query($conn, "SELECT * FROM kategori");
                            while ($k = mysqli_fetch_assoc($kategoriList)) {
                                $selected = (isset($_GET['kategori']) && $_GET['kategori'] == $k['id_kategori']) ? "selected" : "";
                                echo "<option value='{$k['id_kategori']}' $selected>{$k['nama_kategori']}</option>";
                            }
                            ?>
                        </select>

                        <button class="btn btn-success">Filter</button>
                    </form>
                </div>
            </div>

            <!-- Tabel Barang -->
            <?php
            $where = "WHERE 1=1";

            if (!empty($_GET['cari'])) {
                $cari = mysqli_real_escape_string($conn, $_GET['cari']);
                $where .= " AND barang.nama_barang LIKE '%$cari%'";
            }

            if (!empty($_GET['kategori'])) {
                $kategori = $_GET['kategori'];
                $where .= " AND barang.id_kategori='$kategori'";
            }

            $query = "
                SELECT barang.*, kategori.nama_kategori 
                FROM barang 
                JOIN kategori ON barang.id_kategori = kategori.id_kategori
                $where
                ORDER BY barang.id_barang DESC
            ";
            $data = mysqli_query($conn, $query);
            ?>

            <div class="table-responsive">
                <table class="table table-bordered text-center">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Barang</th>
                            <th>Kategori</th>
                            <th>Stok</th>
                            <th>Harga</th>
                            <th>Tanggal Masuk</th>
                            <th>Foto</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                    $no = 1;
                    while ($row = mysqli_fetch_assoc($data)) { ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= htmlspecialchars($row['nama_barang']); ?></td>
                            <td><?= htmlspecialchars($row['nama_kategori']); ?></td>
                            <td><?= $row['jumlah_stok']; ?></td>
                            <td>Rp <?= number_format($row['harga_barang']); ?></td>
                            <td><?= $row['tanggal_masuk']; ?></td>
                            <td>
                                <img src="uploads/<?= $row['foto']; ?>" width="60" class="rounded">
                            </td>
                            <td>
                                <a href="edit_barang.php?id=<?= $row['id_barang']; ?>" class="btn btn-warning btn-sm">Edit</a>
                                <a href="hapus_barang.php?id=<?= $row['id_barang']; ?>" onclick="return confirm('Yakin hapus?')"
                                   class="btn btn-danger btn-sm">Hapus</a>
                            </td>
                        </tr>
                    <?php } ?>
                    </tbody>
                </table>
            </div>

            <a href="index.php" class="btn btn-secondary mt-3">Kembali</a>

        </div>
    </div>

</div>

</body>
</html>

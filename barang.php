
<?php
session_start();
include "koneksi.php";

$query = mysqli_query($conn, "SELECT * FROM Inventory ORDER BY id_barang ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar Barang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">Inventori Toko Roti</a>
        <div class="navbar-nav ms-auto">
            <a class="nav-link" href="index.php">Beranda</a>
            <a class="nav-link active" href="barang.php">Daftar Barang</a>
        </div>
    </div>
</nav>

<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="page-title">Daftar Barang</h3>
        <a href="tambah.php" class="btn btn-dark">+ Tambah Barang</a>
    </div>

    <?php if (isset($_SESSION['pesan'])): ?>
        <div class="alert alert-info">
            <?= htmlspecialchars($_SESSION['pesan']) ?>
        </div>
        <?php unset($_SESSION['pesan']); ?>
    <?php endif; ?>

    <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Kode Barang</th>
                    <th>Nama Barang</th>
                    <th>Kategori</th>
                    <th>Harga Satuan</th>
                    <th>Stok</th>
                    <th>Edit</th>
                    <th>Hapus</th>
                </tr>
            </thead>

            <tbody>
<?php
$no = 1;

if (mysqli_num_rows($query) > 0):
    while ($data = mysqli_fetch_assoc($query)):
?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= htmlspecialchars($data['kode_barang']) ?></td>
                        <td><?= htmlspecialchars($data['nama_barang']) ?></td>
                        <td><?= htmlspecialchars($data['kategori']) ?></td>
                        <td>Rp <?= number_format($data['harga_satuan'], 0, ',', '.') ?></td>
                        <td><?= $data['stok'] ?></td>

                        <td>
                            <a href="edit.php?id=<?= $data['id_barang'] ?>"
                               class="btn btn-warning btn-sm">Edit</a>
                        </td>

                        <td>
                            <form action="hapus.php" method="POST"
                                onsubmit="return confirm('Yakin ingin menghapus barang ini?');">

                                <input type="hidden" name="id"
                                    value="<?= $data['id_barang'] ?>">

                                <button type="submit" class="btn btn-danger btn-sm">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endwhile; ?>

            <?php else: ?>
                <tr>
                    <td colspan="8" class="text-center text-muted">
                        Belum ada data barang.
                    </td>
                </tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<footer class="footer">
    © 2026 Inventori Toko Roti - Ujian Tengah Semester Application Development
</footer>
</body>
</html>

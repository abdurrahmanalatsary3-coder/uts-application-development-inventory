
<?php
session_start();
include "koneksi.php";

if (!isset($_GET['id']) || !ctype_digit($_GET['id']) || (int)$_GET['id'] < 1) {
    die("ID barang tidak valid.");
}

$id = (int)$_GET['id'];

$stmt = mysqli_prepare($conn, "SELECT * FROM inventory WHERE id_barang = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$data) {
    die("Data barang tidak ditemukan.");
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $kode = trim($_POST['kode_barang']);
    $nama = trim($_POST['nama_barang']);
    $kategori = trim($_POST['kategori']);
    $harga = $_POST['harga_satuan'];
    $stok = $_POST['stok'];

    if ($kode == "" || $nama == "" || $kategori == "" ||
        $harga === "" || $stok === "") {

        $error = "Semua kolom wajib diisi.";

    } elseif (!is_numeric($harga) || !is_numeric($stok) ||
        !is_finite((float)$harga) || !is_finite((float)$stok) ||
        $harga < 0 || $stok < 0 ||
        floor((float)$harga) != (float)$harga ||
        floor((float)$stok) != (float)$stok) {

        $error = "Harga dan stok harus berupa angka bulat dan tidak negatif.";

    } else {

        $harga = (int)$harga;
        $stok = (int)$stok;

        $update = mysqli_prepare($conn,
            "UPDATE inventory SET
            kode_barang = ?, nama_barang = ?, kategori = ?,
            harga_satuan = ?, stok = ?
            WHERE id_barang = ?");

        mysqli_stmt_bind_param($update, "sssiii",
            $kode, $nama, $kategori, $harga, $stok, $id);

        if (mysqli_stmt_execute($update)) {
            $_SESSION['pesan'] = "Data barang berhasil diperbarui.";
            mysqli_stmt_close($update);
            header("Location: barang.php");
            exit;
        } else {
            $error = "Gagal memperbarui data.";
        }

        mysqli_stmt_close($update);
    }

    $data['kode_barang'] = $kode;
    $data['nama_barang'] = $nama;
    $data['kategori'] = $kategori;
    $data['harga_satuan'] = $harga;
    $data['stok'] = $stok;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Barang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container mt-5">
    <div class="card shadow-sm mx-auto" style="max-width:600px">

        <div class="card-header bg-dark text-white">
            <h4 class="mb-0">Edit Data Barang</h4>
        </div>

        <div class="card-body">

            <?php if ($error != ""): ?>
                <div class="alert alert-danger">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <form method="POST" onsubmit="return validasiForm()">

                <div class="mb-3">
                    <label class="form-label">Kode Barang</label>
                    <input type="text" name="kode_barang"
                        class="form-control" required
                        value="<?= htmlspecialchars($data['kode_barang']) ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label">Nama Barang</label>
                    <input type="text" name="nama_barang"
                        class="form-control" required
                        value="<?= htmlspecialchars($data['nama_barang']) ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label">Kategori</label>
                    <input type="text" name="kategori"
                        class="form-control" required
                        value="<?= htmlspecialchars($data['kategori']) ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label">Harga Satuan</label>
                    <input type="number" name="harga_satuan"
                        class="form-control" min="0" step="1" required
                        value="<?= htmlspecialchars($data['harga_satuan']) ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label">Stok</label>
                    <input type="number" name="stok"
                        class="form-control" min="0" step="1" required
                        value="<?= htmlspecialchars($data['stok']) ?>">
                </div>

                <button type="submit" class="btn btn-dark">Simpan Perubahan</button>
                <a href="barang.php" class="btn btn-secondary">Kembali</a>

            </form>
        </div>
    </div>
</div>

<script>
function validasiForm() {
    const form = document.querySelector("form");
    const harga = form.elements["harga_satuan"].value;
    const stok = form.elements["stok"].value;

    if (form.elements["kode_barang"].value.trim() === "" ||
        form.elements["nama_barang"].value.trim() === "" ||
        form.elements["kategori"].value.trim() === "" ||
        harga === "" || stok === "") {
        alert("Semua kolom wajib diisi!");
        return false;
    }

    if (!Number.isSafeInteger(Number(harga)) ||
        !Number.isSafeInteger(Number(stok)) ||
        Number(harga) < 0 || Number(stok) < 0) {
        alert("Harga dan stok harus berupa angka bulat dan tidak negatif!");
        return false;
    }

    return true;
}
</script>
<footer class="footer">
    © 2026 Inventori Toko Roti - Ujian Tengah Semester Application Development
</footer>

</body>
</html>

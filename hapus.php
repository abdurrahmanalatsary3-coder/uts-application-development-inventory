
<?php
session_start();
include "koneksi.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: barang.php");
    exit;
}

if (!isset($_POST['id']) ||
    !ctype_digit($_POST['id']) ||
    (int)$_POST['id'] < 1) {

    $_SESSION['pesan'] = "ID barang tidak valid.";
    header("Location: barang.php");
    exit;
}

$id = (int)$_POST['id'];

$stmt = mysqli_prepare($conn,
    "DELETE FROM inventory WHERE id_barang = ?");

mysqli_stmt_bind_param($stmt, "i", $id);

if (mysqli_stmt_execute($stmt)) {

    if (mysqli_stmt_affected_rows($stmt) > 0) {
        $_SESSION['pesan'] = "Data barang berhasil dihapus.";
    } else {
        $_SESSION['pesan'] = "Data barang tidak ditemukan.";
    }

} else {
    $_SESSION['pesan'] = "Gagal menghapus data barang.";
}

mysqli_stmt_close($stmt);

header("Location: barang.php");
exit;
?>

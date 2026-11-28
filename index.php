<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Inventori Toko Roti</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">
            Inventori Toko Roti
        </a>

        <button class="navbar-toggler" type="button"
            data-bs-toggle="collapse" data-bs-target="#navbarMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link active" href="index.php">Beranda</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="barang.php">Daftar Barang</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="container">
    <div class="home-card">
        <h1 class="fw-bold">Manajemen Inventori</h1>

        <p class="text-secondary mt-3">
            Selamat datang di aplikasi Manajemen Inventori Toko Roti.
            Aplikasi ini digunakan untuk mengelola data barang,
            mulai dari menambahkan, melihat, mengubah, hingga
            menghapus data barang.
        </p>

        <a href="barang.php" class="btn btn-dark mt-3">
            Kelola Data Barang
        </a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<footer class="footer">
    © 2026 Inventori Toko Roti - Ujian Tengah Semester Application Development
</footer>
</body>
</html>

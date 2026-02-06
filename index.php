<?php

session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}


include 'koneksi.php';
$query = "SELECT * FROM produk ORDER BY id DESC LIMIT 3";
$result = mysqli_query($koneksi, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Home | Data Produk</title>
    <link href="bootstrap-5.3.8-dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-danger shadow">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="home.php">
            <img src="./gambar/logo.png" height="40" class="me-2 rounded">
            <strong>Data Produk</strong>
        </a>

        <ul class="navbar-nav ms-auto">
            <li class="nav-item"><a class="nav-link active" href="index.php">Home</a></li>
            <li class="nav-item"><a class="nav-link" href="data_produk.php">Data Produk</a></li>
            <li class="nav-item"><a class="nav-link" href="tambah_produk.php">Tambah Produk</a></li>
            <li class="nav-item"><a class="nav-link" href="cetak_laporan.php">Laporan</a></li>
            <li class="nav-item d-flex align-items-center ms-2">
                    <a href="logout.php"
                    class="btn btn-light btn-sm"
                    onclick="return confirm('Yakin ingin logout?')">
                    Logout
                </a>
            </li>
        </ul>
    </div>
</nav>

<!-- HERO -->
<div class="container text-center my-5">
    <h3 class="text-danger fw-bold">
        Selamat Datang, <?= $_SESSION['name']; ?>!
    </h3>
    <p class="text-muted">
        Kelola dan pantau seluruh produk Anda dengan mudah dan cepat.<br>
        Tambah, edit, dan hapus produk hanya dengan beberapa klik.
    </p>

    <a href="data_produk.php" class="btn btn-danger">
        Lihat Data Produk
    </a>
</div>

<!-- PRODUK POPULER -->
<div class="container mb-5">
    <h4 class="text-center text-danger mb-4">
        Produk Populer
    </h4>

    <div class="row justify-content-center">
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <div class="col-md-4 mb-3">
            <div class="card shadow-sm h-100">
                <img src="gambar/<?= $row['gambar_produk']; ?>"
                     class="card-img-top"
                     style="height:200px; object-fit:contain;">
                <div class="card-body text-center">
                    <h6><?= $row['nama_produk']; ?></h6>
                    <p class="text-muted small">
                        <?= substr($row['deskripsi'], 0, 40); ?>...
                    </p>
                    <p class="text-danger fw-bold">
                        Rp <?= number_format($row['harga_jual'], 0, ',', '.'); ?>
                    </p>
                </div>
            </div>
        </div>
        <?php } ?>
    </div>
</div>

<footer class="bg-danger text-white text-center py-3 fixed-bottom">
    &copy; <?= date('Y'); ?> Data Produk | Semua Hak Dilindungi
</footer>

</body>
</html>

<?php

session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

include 'koneksi.php';

$query = "SELECT * FROM produk ORDER BY id DESC";
$result = mysqli_query($koneksi, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Produk</title>
    <link href="bootstrap-5.3.8-dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f2f2f2;
        }
        @media print {
            .no-print {
                display: none;
            }
            body {
                background: white;
            }
        }
    </style>
</head>
<body>

<div class="container my-5">
    <div class="card shadow">
        <div class="card-body">

            <h4 class="text-center text-danger mb-3">
                Laporan Data Produk
            </h4>

            <div class="text-center mb-3 no-print">
                <button onclick="window.print()" class="btn btn-danger btn-sm">
                    🖨 Cetak / Simpan ke PDF
                </button>
            </div>

            <table class="table table-bordered table-striped table-hover align-middle">
                <thead class="table-danger text-center">
                    <tr>
                        <th>No</th>
                        <th>Produk</th>
                        <th>Deskripsi</th>
                        <th>Harga Beli</th>
                        <th>Harga Jual</th>
                        <th>Gambar</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    if (mysqli_num_rows($result) == 0) {
                        echo "<tr><td colspan='6' class='text-center'>Tidak ada data</td></tr>";
                    } else {
                        while ($row = mysqli_fetch_assoc($result)) {
                    ?>
                    <tr>
                        <td class="text-center"><?= $no++; ?></td>
                        <td><?= htmlspecialchars($row['nama_produk']); ?></td>
                        <td><?= htmlspecialchars($row['deskripsi']); ?></td>
                        <td>Rp <?= number_format($row['harga_beli'], 0, ',', '.'); ?></td>
                        <td>
                            <span class="badge bg-success">
                                Rp <?= number_format($row['harga_jual'], 0, ',', '.'); ?>
                            </span>
                        </td>
                        <td class="text-center">
                            <img src="gambar/<?= $row['gambar_produk']; ?>" width="60">
                        </td>
                    </tr>
                    <?php
                        }
                    }
                    ?>
                </tbody>
            </table>

            <div class="text-center no-print">
                <a href="index.php" class="btn btn-secondary btn-sm">
                    ← Kembali
                </a>
            </div>

        </div>
    </div>
</div>

</body>
</html>

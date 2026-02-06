<?php

    session_start();
    if (!isset($_SESSION['login'])) {
        header("Location: login.php");
        exit;
    }
    
  include('koneksi.php'); //agar index terhubung dengan database, maka koneksi sebagai penghubung harus di include
  
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Tambah Produk</title>

  <link href="bootstrap-5.3.8-dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container my-5">

  <div class="card shadow">
    <div class="card-body">

      <h4 class="text-center text-danger mb-4">
        Tambah Produk
      </h4>

      <form method="POST" action="proses_tambah.php" enctype="multipart/form-data">
<!--  name="nama_produk"  : parameter value : nama column tabel  -->
        <div class="mb-3">
          <label class="form-label">Nama Produk</label>
          <input type="text"
                 name="nama_produk"  
                 class="form-control"
                 required autofocus>
        </div>

        <div class="mb-3">
          <label class="form-label">Deskripsi</label>
          <input type="text"
                 name="deskripsi"
                 class="form-control">
        </div>

        <div class="mb-3">
          <label class="form-label">Harga Beli</label>
          <input type="number"
                 name="harga_beli"
                 class="form-control"
                 required>
        </div>

        <div class="mb-3">
          <label class="form-label">Harga Jual</label>
          <input type="number"
                 name="harga_jual"
                 class="form-control"
                 required>
        </div>

        <div class="mb-3">
          <label class="form-label">Gambar Produk</label>
          <input type="file"
                 name="gambar_produk"
                 class="form-control"
                 required>
        </div>

        <div class="d-flex justify-content-between mt-4">
          <a href="index.php" class="btn btn-secondary">
            Kembali
          </a>
          <button type="submit" class="btn btn-danger">
            Simpan Produk
          </button>
        </div>

      </form>

    </div>
  </div>

</div>

<script src="bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

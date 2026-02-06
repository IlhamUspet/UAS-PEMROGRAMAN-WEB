 <?php

session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

  // memanggil file koneksi.php untuk membuat koneksi
include 'koneksi.php';

  // mengecek apakah di url ada nilai GET id
  if (isset($_GET['id'])) {
    // ambil nilai id dari url dan disimpan dalam variabel $id
    $id = ($_GET["id"]);

    // menampilkan data dari database yang mempunyai id=$id
    $query = "SELECT * FROM produk WHERE id='$id'";
    $result = mysqli_query($koneksi, $query);
    // jika data gagal diambil maka akan tampil error berikut
    if(!$result){
      die ("Query Error: ".mysqli_errno($koneksi).
         " - ".mysqli_error($koneksi));
    }
    // mengambil data dari database
    $data = mysqli_fetch_assoc($result);
      // apabila data tidak ada pada database maka akan dijalankan perintah ini
       if (!count($data)) {
          echo "<script>alert('Data tidak ditemukan pada database');window.location='index.php';</script>";
       }
  } else {
    // apabila tidak ada data GET id pada akan di redirect ke index.php
    echo "<script>alert('Masukkan data id.');window.location='index.php';</script>";
  }         
  ?><!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Edit Produk</title>

  <link href="bootstrap-5.3.8-dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container my-5">

  <div class="card shadow">
    <div class="card-body">

      <h4 class="text-center text-warning mb-4">
        Edit Produk: <?= htmlspecialchars($data['nama_produk']); ?>
      </h4>

      <form method="POST" action="proses_edit.php" enctype="multipart/form-data">

        <!-- ID Produk -->
        <input type="hidden" name="id" value="<?= $data['id']; ?>">

        <div class="mb-3">
          <label class="form-label">Nama Produk</label>
          <input type="text"
                 name="nama_produk"
                 class="form-control"
                 value="<?= htmlspecialchars($data['nama_produk']); ?>"
                 required autofocus>
        </div>

        <div class="mb-3">
          <label class="form-label">Deskripsi</label>
          <input type="text"
                 name="deskripsi"
                 class="form-control"
                 value="<?= htmlspecialchars($data['deskripsi']); ?>">
        </div>

        <div class="mb-3">
          <label class="form-label">Harga Beli</label>
          <input type="number"
                 name="harga_beli"
                 class="form-control"
                 value="<?= $data['harga_beli']; ?>"
                 required>
        </div>

        <div class="mb-3">
          <label class="form-label">Harga Jual</label>
          <input type="number"
                 name="harga_jual"
                 class="form-control"
                 value="<?= $data['harga_jual']; ?>"
                 required>
        </div>

        <div class="mb-3">
          <label class="form-label">Gambar Produk</label>
          <div class="mb-2">
            <img src="gambar/<?= htmlspecialchars($data['gambar_produk']); ?>"
                 class="img-thumbnail"
                 width="120">
          </div>
          <input type="file" name="gambar_produk" class="form-control">
          <small class="text-danger">
            Abaikan jika tidak ingin mengubah gambar produk
          </small>
        </div>

        <div class="d-flex justify-content-between mt-4">
          <a href="index.php" class="btn btn-secondary">
            Kembali
          </a>
          <button type="submit" class="btn btn-warning">
            Simpan Perubahan
          </button>
        </div>

      </form>

    </div>
  </div>

</div>

<script src="bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

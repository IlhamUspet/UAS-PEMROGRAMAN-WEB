<?php
  $host = "localhost"; 
  $user = "root";
  $pass = "";
  $nama_db = "db_belajar"; 
  $koneksi = mysqli_connect($host,$user,$pass,$nama_db); 

//   if(!$koneksi){ 
//     die ("Koneksi dengan database gagal: " .mysqli_connect_error());
//   }else{
//     echo "Koneksi ke database ". $nama_db . " berhasil";
//   }

?>

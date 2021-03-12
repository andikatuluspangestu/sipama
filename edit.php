<?php

  // Memanggil file koneksi.php untuk melakukan koneksi database
  include 'koneksi.php';

	// Membuat variabel untuk menampung data dari FORMULIR PENGADUAN
  $id            = $_POST['id'];
  $tgl           = $_POST['tgl'];
  $pengaduan     = $_POST['pengaduan'];

  // Jalankan query UPDATE berdasarkan ID yang Datanya kita edit.
  $query  = "UPDATE laporan SET tgl = '$tgl', pengaduan = '$pengaduan' ";

  // Setelah MengUPDATE data yang ada di database seperti operasi di Variable $query, maka OPERASI akan dilanjutkan dengan menyuruh php, jadi kalimatnya seperti ini "PHP Masukan DATA yang telah diubah berdasarkan ID DATA nya"
  $query .= "WHERE id = '$id'";

  // Artinya.. php disuruh untuk melakukan operasi pada database yang ada di koneksi dan lakukan operasi seperti yang diperintahkan di VARIABLE QUERY yaitu "Masukan DATA yang telah  diubah berdasarkan ID Data nya"
  $result = mysqli_query($koneksi, $query);

  // Jika Variable $result bernilai benar maka PHP akan mengarahkan langsung ke halaman index.php
  if($result){
    echo "<script>window.location='index.php';</script>";
  }

?>

<!-- This Source Code under MIT License by Nafatul & Andika --- PLEASE DON'T REMOVE -->

<?php

  // Melakukan koneksi database ( copy saja dari halaman koneksi.php)
  include 'koneksi.php';

	// Membuat variabel untuk menampung data dari Formulir Tambah Pengaduan
  $tgl                 = $_POST['tgl'];
  $pengaduan           = $_POST['pengaduan'];
  
  // Membuat Variable untuke menampung Data Bukti dari Formulir Tambah Pengaduan
  $ft                  = $_FILES['bukti']['name'];
  $file                = $_FILES['bukti']['tmp_name'];

  // Menambahkan Pengaduan ke Database pada tabel LAPORAN
  $sql=mysqli_query($koneksi, "insert into laporan(tgl,pengaduan,bukti) values('$tgl','$pengaduan','$ft')");
  move_uploaded_file($file, "gambar/".$ft);

  if($sql){
     echo "<script>window.location='index.php';</script>";
  }

?>

<!-- This Source Code under MIT License by Nafatul & Andika --- PLEASE DON'T REMOVE --->




<?php
 session_start();

 include 'koneksi.php';

 if(isset($_SESSION['username'])){

  $username = $_SESSION['username'];
  } else{
  header("location:login.php");
  }

?>


<!DOCTYPE html>
<html>
  <head>
    <title>Daftar Pengaduan</title>

    <link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">

  </head>
  <body class="bg-primary">

    <div class="container card mt-5 ps-5 pe-5 pb-5 mb-5">

      <!-- Judul Halaman -->
      <h2 class="text-center m-5 text-primary">Data Pengaduan</h2>

      <div class="row">
        <table class="table table-striped table-hover">

          <thead>

            <tr>
              <td>
                <!-- Tombol Tambah Pengaduan -->
                <a class="btn btn-success mb-3 border-0" href="tambah.php">Tulis</a>
                <!-- Tombol Print -->
                <a class="btn btn-secondary mb-3 border-0" target="_blank" href="cetak.php">Cetak</a>
                <!-- Tombol Keluar -->
                <a class="btn btn-danger mb-3 border-0" href="logout.php">Keluar</a>
              </td>
            </tr>

            <!-- Baris Judul Kolom Tabel -->
            <tr>
              <th>No</th>
              <th>Tanggal Pengaduan</th>
              <th>Laporan</th>
              <th>Bukti</th>
              <th>Action</th>
            </tr>

          </thead>
          <tbody>
            <?php

              // Jalankan Query untuk menampilkan semua data diurutkan berdasarkan ID
              $query = "SELECT * FROM laporan ORDER BY id ASC";
              $result = mysqli_query($koneksi, $query);

              // Buat perulangan untuk element tabel dari DATA LAPORAN
              $no = 1; //variabel untuk membuat nomor urut
      
              // Hasil query akan disimpan dalam variabel $data dalam bentuk array
              // Kemudian dicetak dengan perulangan while

              while($row = mysqli_fetch_assoc($result)) {
              ?>
            <tr>

              <!-- Nomor Pengaduan -->
              <td><?php echo $no; ?></td>

              <!-- Tanggal Pengaduan -->
              <td><?php echo $row['tgl']; ?></td>

              <!-- Laporan Pengaduan -->
              <td><?php echo $row['pengaduan']; ?></td>

              <!-- Foto Bukti -->
              <td>
                <img class="rounded m-1" src="gambar/<?php echo $row['bukti']; ?>" width=100>
              </td>

              <!-- Tombol Aksi -->
              <td>
                <!-- Tombol Aksi Edit -->
                <a class="btn btn-warning mt-3" href="haledit.php?id=<?php echo $row['id']; ?>">
                 Edit
                </a> 

                <!-- Tombol Aksi Hapus -->
                <a class="btn btn-danger mt-3" href="hapus.php?id=<?php echo $row['id']; ?>">
                 Hapus
                </a>
              </td>
            </tr>
         
            <?php
              // Agar Nomor Pengaduan terus bertambah satu
              $no++; 
            } ?>

          </tbody>
        </table>
      </div>
    </div>
  </body>
</html>

<!-- This Source Code under MIT License by Nafatul & Andika --- PLEASE DON'T REMOVE -->

<?php 

// Koneksikan ke Database
include 'koneksi.php';

// Mulai Session
include 'session.php'; 

?>

<!DOCTYPE html>
<html>
  <head>
    <title>Daftar Pengaduan</title>
    <link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">
  </head>
  <body>

    <!-- Buat DIV dengan beri class margin m-4 -->
    <div class="m-4">

      <!-- Buat teks judul kalau kamu mau ngasih dengan h2 atau bebas, lalu posisi kan teks ketengah dengan class text-center dan kasih warna biru dengan class text-primary-->
      <h2 class="text-center text-primary">Data Pengaduan</h2>


      <!-- Buat div baris baru dengan class ROW -->
      <div class="row">

        <!-- Buat div kolom baru dengan class COL dan bari margin-bottom atau mb-3 -->
        <div class="col mb-3">

          <!-- Buat TIGA HYPRELINK untuk Tombol dengan class btn dan sesuaikan warna masing-masing seperti 

          btn-success => Hijau
          btn-secondary => Abu-abu
          btn-danfer => Merah

          -->
          <a class="btn btn-success" href="tambah.php">Tulis</a>
          <a class="btn btn-secondary" href="cetak.php">Cetak</a>
          <a class="btn btn-danger" href="logout.php">Keluar</a>

        </div>
       </div>


        <!-- Buat table dengan CLASS TABLE -->
        <table class="table">

            <!-- 
              Buat baris table atau TR dan kasih warna background biru dengan class BTN-PRIMARY (opsional) 
              lalu beri warna teks putih dengan class TEXT-WHITE
            -->
            <tr class="bg-primary text-white">

              <!-- Lalau buat 4 table heading atau TABEL JUDUL (th) -->
              <th>Tanggal Pengaduan</th>
              <th>Laporan</th>
              <th>Opsi</th>
            </tr>
          
            <!-- Buat kode PHP -->
            <?php

              // Buat VARIABLE QUERY untuk menampung data yang dipilih.

              // Artinya.. Pilih semua data yang ada di tabel laporan
              $query = "SELECT * FROM laporan";

              // Artinya.. php disuruh untuk melakukan operasi pada database yang ada di koneksi dan lakukan operasi seperti yang diperintahkan di VARIABLE QUERY yaitu "Pilih semua data yang ada di tabel laporan"
              $result = mysqli_query($koneksi, $query);

              // ARtinya hasil dari OPERASI yang dilakukan, yang ada di Variable $result akan diulang dengan while ( while merupakan fungsi perulangan data namun tidak diketahui berapa kali data itu akan diulang)
              while($row = mysqli_fetch_assoc($result)) {

              // Setelah itu data yang diulang akan dimasukan ke dalam tabel sesuai TABLE DATA (td) nya masing-masing
            ?>

            <!-- Sebelum kita menampilkan data yang diulang ke dalam TABLE DATA, maka kita harus membuat BARIS TABLE dulu (tr) dan didalam (tr) buat TABLE DATA (td) dan masukkan ID Data yang ada di Database -->
            <tr>

              <!-- $row itu artinya baris, jadi kalimatnya gini.. PHP TAMPILKAN ADA YANG DI BARIS TABLE ID 'tgl' ke dalam TABLE DATA (td) -->
              <td><?php echo $row['tgl']; ?></td>

              <!-- $row itu artinya baris, jadi kalimatnya gini.. PHP TAMPILKAN ADA YANG DI BARIS TABLE ID 'pengaduan' ke dalam TABLE DATA (td) -->
              <td><?php echo $row['pengaduan']; ?></td>

              <!-- Sttelah itu buat kembali DUA TABLE DATA (td) dan didalamnya buat DUA TOMBOL OPERASI ATAU AKSI SEPERTI HAPUS DAN EDIT -->
              <td>

                <!-- Artinya .. buat HYPERLINK Untuk TOMBOL dengan CLASS BTN dan beri warna KUNING dengan class BTN-WARNING, bila perlu kasih Margin Top (mt) sebesar 3-->
                <a class="btn btn-warning mt-3" href="haledit.php?id=<?php echo $row['id']; ?>"> Edit </a>

                <!-- Artinya .. buat HYPERLINK Untuk TOMBOL dengan CLASS BTN dan beri warna MERAH dengan class BTN-DANGER, bila perlu kasih Margin Top (mt) sebesar 3-->
                <a class="btn btn-danger mt-3" href="hapus.php?id=<?php echo $row['id']; ?>"> Hapus </a>
              </td>
            </tr>
         
            <!-- Lalu Tutup Semua KODE PHP -->
            <?php } ?>
          
        </table>
      </div>
    </div>
  </body>
</html>

<!-- This Source Code under MIT License by Nafatul & Andika --- PLEASE DON'T REMOVE -->

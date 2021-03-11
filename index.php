<?php include 'session.php'; ?>

<!DOCTYPE html>
<html>
  <head>
    <title>Daftar Pengaduan</title>
    <link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">
  </head>
  <body>

    <div class="m-4">
      <h2 class="text-center m-5 text-primary">Data Pengaduan</h2>
      <div class="row">
        <div class="col mb-3">
          <a class="btn btn-success" href="tambah.php">Tulis</a>
          <a class="btn btn-secondary" target="_blank" href="cetak.php">Cetak</a>
          <a class="btn btn-danger" href="logout.php">Keluar</a>
        </div>
       </div>

        <table class="table">
            <tr class="bg-primary text-white">
              <th>Tanggal Pengaduan</th>
              <th>Laporan</th>
              <th>Bukti</th>
              <th>Opsi</th>
            </tr>
          
            <?php
              $query = "SELECT * FROM laporan ORDER BY id";
              $result = mysqli_query($koneksi, $query);
              while($row = mysqli_fetch_assoc($result)) {
            ?>

            <tr>
              <td><?php echo $row['tgl']; ?></td>
              <td><?php echo $row['pengaduan']; ?></td>
              <td>
                <img class="m-1" src="gambar/<?php echo $row['bukti']; ?>" width=100>
              </td>
              <td>
              <a class="btn btn-warning mt-3" href="haledit.php?id=<?php echo $row['id']; ?>"> Edit </a> 
              <a class="btn btn-danger mt-3" href="hapus.php?id=<?php echo $row['id']; ?>"> Hapus </a>
              </td>
            </tr>
         
            <?php } ?>
          
        </table>
      </div>
    </div>
  </body>
</html>

<!-- This Source Code under MIT License by Nafatul & Andika --- PLEASE DON'T REMOVE -->

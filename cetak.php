<?php
 session_start(); 
 include 'koneksi.php'; 
?>

<!DOCTYPE html>
<html>
  <head>
    <title>Daftar Pengaduan</title>
    <link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">
  </head>
  <body>

    <div class="m-4">
      <h2 class="text-center m-5 text-primary">Data Pengaduan</h2>
       </div>

        <table class="table">
            <tr class="bg-primary text-white">
              <th>Tanggal Pengaduan</th>
              <th>Laporan</th>
              <th>Bukti</th>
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
            </tr>
         
            <?php } ?>
          
        </table>
      </div>
    </div>
  </body>
</html>

<!-- This Source Code under MIT License by Nafatul & Andika --- PLEASE DON'T REMOVE -->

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
      <h2 class="text-center m-5">Data Pengaduan</h2>
       </div>

        <table class="table">
            <tr>
              <th>Tanggal Pengaduan</th>
              <th>Laporan</th>
            </tr>
          
            <?php
              $query = "SELECT * FROM laporan ORDER BY id";
              $result = mysqli_query($koneksi, $query);
              while($row = mysqli_fetch_assoc($result)) {
            ?>

            <tr>
              <td><?php echo $row['tgl']; ?></td>
              <td><?php echo $row['pengaduan']; ?></td>
            </tr>
         
            <?php } ?>
          
        </table>
        <span style="font-size: 11px; font-style: italic;"><?php echo 'Di Cetak pada   : ' . date('d-m-Y H:i:s'); ?></span>
      </div>
    </div>

    <script type="text/javascript">
      window.print();
    </script>

  </body>
</html>

<!-- This Source Code under MIT License by Nafatul & Andika --- PLEASE DON'T REMOVE -->

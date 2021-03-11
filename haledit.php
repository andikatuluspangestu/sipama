 <?php

  include 'session.php';

  // Mengecek apakah di url ada nilai GET ID
  if (isset($_GET['id'])) {

    // Ambil nilai ID dari url dan disimpan dalam variabel $id
    $id = ($_GET["id"]);

    // Menampilkan data dari database yang mempunyai id=$id
    $query = "SELECT * FROM laporan WHERE id='$id'";
    $result = mysqli_query($koneksi, $query);

    // Mengambil data dari database
    $data = mysqli_fetch_assoc($result);
  }
?>

<!DOCTYPE html>
<html>
  <head>
    <title>Ubah Pengaduan</title>
    
    <link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">

  </head>
  <body>
        <!-- Buat Form dengan method POST -->
        <form class="p-5" method="POST" action="edit.php" enctype="multipart/form-data">

          <!-- Teks Judul Ubah Pengaduan -->
          <h3 class="text-center text-primary"> Ubah Pengaduan</h3>
        
          <!-- Menampung ID Data yang akan dihapus -->
          <input class="form-control" name="id" value="<?php echo $data['id']; ?>"  hidden />

          <!-- Form Tanggal Pengaduan -->
          <div>
            <br>
            Tanggal Pengaduan
            <input class="form-control" type="text" name="tgl" value="<?php echo $data['tgl']; ?>" readonly />
          </div>

          <!-- Form Pengaduan -->
          <div>
            <br>
            Pengaduan
            <textarea class="form-control" type="text" name="pengaduan">
            <?php echo $data['pengaduan']; ?>
            </textarea>
          </div>

          <!-- Buatlah div lalu isi dengan LABEL (OPSIONAL) dan Form input dengan class 'form-control' lalu beri margin 1 -->
          <div>
            <br>
            Bukti
            <input type="file" name="bukti" class="form-control" accept=".jpg, .jpeg, .png, .gif">
          </div>

          <!-- Review Bukti Sebelumnya -->
          <div>
            <br>
            Foto Bukti Sebelumnya
            <br>
            <img class="img-thumbnail" src="gambar/<?php echo $data['bukti']; ?>" width=200>
          </div>

          <!-- Tombol Simpan Perubahan -->
          <div>
            <br>
            <button class="btn btn-success" type="submit">Simpan</button>
            <a class="btn btn-primary m-1" href="index.php">Kembali</a>
          </div>

      </form>
  </body>
</html>

<!-- This Source Code under MIT License by Nafatul & Andika --- PLEASE DON'T REMOVE -->

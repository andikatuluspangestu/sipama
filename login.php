<!DOCTYPE html>
<html lang="en">
<head>

  <title>Login</title>

  <!-- Custom styles for this template-->
  <link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">

</head>

<!-- Background Warna Biru --->
<body class="bg-primary">

  <!-- Buat Sebuah Container -->
  <div class="container">

    <!-- Buat Form dengan method POST -->
    <form method="post" action="login_proses.php">

      <!-- Buat sebuah CARD dengan posisi absolute dengan top dan start 50% kemudian tengahkan objek -->
      <div class="card p-5 position-absolute top-50 start-50 translate-middle d-flex justify-content-center">

        <!-- Teks Judul Login -->
        <h2 class="m-2 text-center"> Login </h2>

        <br>

        <!-- Form Input Username -->
        <input type="text" name="username" class="form-control" placeholder="Username">

        <br>

        <!-- Form Input Username -->
        <input type="password" name="password" class="form-control" placeholder="Password">

        <br>

        <!-- Tombol Login -->
        <input type="submit" name="login" class="btn btn-primary " value="Masuk">
        
        <br>

        <!-- Tawaran jika beleum punya akun -->
        <span> Belum Punya Akun? 
          <a class="text-center text-decoration-none" href="register.php"> 
            Daftar
          </a> 
        </span>

      </div>
    </form>
  </div>
</body>
</html>

<!-- This Source Code under MIT License by Nafatul & Andika --- PLEASE DON'T REMOVE -->
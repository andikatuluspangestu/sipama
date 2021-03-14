<?php
include 'session.php';

// membuat koneksi 
include 'koneksi.php';

// Deklarasi variable
$username = $_POST['username'];
$password = md5($_POST['password']);
$login 	  = $_POST['login'];

// Cek Kondisi Input Form
// Jika Tombol Login telah di klik .
if(isset($login)){

	// Cek ke database, apakah username dan passowrd yang dimasukan ada
	$query = mysqli_query($koneksi,"select * from login where username = '$username' and password = '$password'");
		
	if (mysqli_num_rows($query) > 0){

		$cek = mysqli_fetch_array($query);
		$_SESSION['username'] = $cek['username'];
		header("location: index.php");

	} else {

		header("location:login.php");

	}
}

?>

<!-- This Source Code under MIT License by Nafatul & Andika --- PLEASE DON'T REMOVE -->

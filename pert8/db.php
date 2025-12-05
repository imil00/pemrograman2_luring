<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "db_latihan"; 

// Membuat koneksi
$con = mysqli_connect($host, $user, $pass);

// Cek koneksi
if (!$con) {
    die("Could not connect: " . mysqli_connect_error());
}

// Pilih database
mysqli_select_db($con, $db);
?>

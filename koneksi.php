<?php

$host = "localhost";
$user = "root";
$pass = "";
$db   = "perpustakaan";

// Membuat koneksi database
$koneksi = mysqli_connect($host, $user, $pass, $db);

// Mengecek koneksi
if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

?>

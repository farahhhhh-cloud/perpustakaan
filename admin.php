<?php
include 'koneksi.php';

$nama = "Administrator";
$username = "admin";
$password = password_hash("admin123", PASSWORD_DEFAULT);
$role = "admin";

$query = "INSERT INTO users
          (nama, username, password, role)
          VALUES
          ('$nama', '$username', '$password', '$role')";

if (mysqli_query($koneksi, $query)) {
    echo "Akun admin berhasil dibuat!";
} else {
    echo "Gagal membuat akun: " . mysqli_error($koneksi);
}
?>

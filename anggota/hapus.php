<?php
session_start();
include '../koneksi.php';

// Mengecek login dan role admin
if (!isset($_SESSION['id_user']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

// Mengambil ID anggota dari URL
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id <= 0) {
    die("ID anggota tidak valid!");
}

// Mengecek apakah anggota tersedia
$cek = mysqli_prepare(
    $koneksi,
    "SELECT id_user FROM users
     WHERE id_user = ? AND role = 'peminjam'"
);

mysqli_stmt_bind_param($cek, "i", $id);
mysqli_stmt_execute($cek);

$hasil = mysqli_stmt_get_result($cek);

if (mysqli_num_rows($hasil) == 0) {
    die("Data anggota tidak ditemukan!");
}

// Menghapus anggota
$query = mysqli_prepare(
    $koneksi,
    "DELETE FROM users
     WHERE id_user = ? AND role = 'peminjam'"
);

mysqli_stmt_bind_param($query, "i", $id);

if (mysqli_stmt_execute($query)) {

    echo "<script>
        alert('Data anggota berhasil dihapus!');
        window.location='index.php';
    </script>";

} else {

    echo "<script>
        alert('Anggota tidak dapat dihapus karena memiliki riwayat peminjaman!');
        window.location='index.php';
    </script>";

}
?>

<?php
session_start();
include '../koneksi.php';

// Mengecek login dan role admin
if (!isset($_SESSION['id_user']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

// Mengambil dan memvalidasi ID buku
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    echo "<script>
            alert('ID buku tidak valid!');
            window.location='index.php';
          </script>";
    exit;
}

// Mengecek apakah buku masih tercatat dalam riwayat peminjaman
$cek = mysqli_prepare($koneksi, 
    "SELECT id_detail FROM detail_peminjaman WHERE id_buku = ? LIMIT 1"
);

mysqli_stmt_bind_param($cek, "i", $id);
mysqli_stmt_execute($cek);
$result = mysqli_stmt_get_result($cek);

if (mysqli_num_rows($result) > 0) {
    mysqli_stmt_close($cek);

    echo "<script>
            alert('Buku tidak dapat dihapus karena sudah memiliki riwayat peminjaman!');
            window.location='index.php';
          </script>";
    exit;
}

mysqli_stmt_close($cek);

// Menghapus data buku
$query = mysqli_prepare($koneksi, 
    "DELETE FROM buku WHERE id_buku = ?"
);

mysqli_stmt_bind_param($query, "i", $id);

if (mysqli_stmt_execute($query)) {

    if (mysqli_stmt_affected_rows($query) > 0) {
        $pesan = "Data buku berhasil dihapus!";
    } else {
        $pesan = "Data buku tidak ditemukan!";
    }

} else {
    $pesan = "Data buku gagal dihapus!";
}

mysqli_stmt_close($query);

echo "<script>
        alert(" . json_encode($pesan) . ");
        window.location='index.php';
      </script>";

exit;
?>

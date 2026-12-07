<?php
session_start();
include '../koneksi.php';

// Hanya admin yang boleh memproses pengembalian
if (!isset($_SESSION['id_user']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    header("Location: index.php");
    exit;
}

$id_peminjaman = isset($_POST['id_peminjaman'])
    ? (int) $_POST['id_peminjaman']
    : 0;

if ($id_peminjaman <= 0) {
    die("ID peminjaman tidak valid!");
}

mysqli_begin_transaction($koneksi);

try {

    // Periksa transaksi peminjaman
    $cek = mysqli_prepare(
        $koneksi,
        "SELECT status FROM peminjaman
         WHERE id_peminjaman = ? FOR UPDATE"
    );

    mysqli_stmt_bind_param($cek, "i", $id_peminjaman);
    mysqli_stmt_execute($cek);

    $hasil = mysqli_stmt_get_result($cek);
    $data = mysqli_fetch_assoc($hasil);

    if (!$data) {
        throw new Exception("Data peminjaman tidak ditemukan!");
    }

    if ($data['status'] == 'Dikembalikan') {
        throw new Exception("Buku sudah dikembalikan sebelumnya!");
    }

    // Ambil semua buku dalam transaksi
    $detail = mysqli_prepare(
        $koneksi,
        "SELECT id_buku, jumlah
         FROM detail_peminjaman
         WHERE id_peminjaman = ?"
    );

    mysqli_stmt_bind_param($detail, "i", $id_peminjaman);
    mysqli_stmt_execute($detail);

    $hasil_detail = mysqli_stmt_get_result($detail);

    if (mysqli_num_rows($hasil_detail) == 0) {
        throw new Exception("Detail buku tidak ditemukan!");
    }

    // Kembalikan stok setiap buku
    while ($buku = mysqli_fetch_assoc($hasil_detail)) {

        $update_stok = mysqli_prepare(
            $koneksi,
            "UPDATE buku
             SET stok = stok + ?
             WHERE id_buku = ?"
        );

        mysqli_stmt_bind_param(
            $update_stok,
            "ii",
            $buku['jumlah'],
            $buku['id_buku']
        );

        if (!mysqli_stmt_execute($update_stok)) {
            throw new Exception("Gagal memperbarui stok buku!");
        }
    }

    // Ubah status peminjaman
    $update_status = mysqli_prepare(
        $koneksi,
        "UPDATE peminjaman
         SET status = 'Dikembalikan'
         WHERE id_peminjaman = ?"
    );

    mysqli_stmt_bind_param(
        $update_status,
        "i",
        $id_peminjaman
    );

    if (!mysqli_stmt_execute($update_status)) {
        throw new Exception("Gagal mengubah status peminjaman!");
    }

    mysqli_commit($koneksi);

    echo "<script>
        alert('Buku berhasil dikembalikan!');
        window.location='index.php';
    </script>";
    exit;

} catch (Exception $e) {

    mysqli_rollback($koneksi);

    echo "<script>
        alert(" . json_encode($e->getMessage()) . ");
        window.location='index.php';
    </script>";
    exit;
}
?>

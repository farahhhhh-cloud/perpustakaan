<?php
session_start();
include('../koneksi.php');

// Pastikan yang meminjam adalah anggota
if (!isset($_SESSION['id_user']) || $_SESSION['role'] != 'peminjam') {
    header("Location: ../login.php");
    exit;
}

// Pastikan data buku dikirim dari form
if (!isset($_POST['buku']) || !is_array($_POST['buku'])) {
    header("Location: katalog.php");
    exit;
}

// Ambil ID buku dan hilangkan data ganda
$id_buku = array_map('intval', $_POST['buku']);
$id_buku = array_filter($id_buku, function($id) {
    return $id > 0;
});
$id_buku = array_values(array_unique($id_buku));

if (count($id_buku) == 0) {
    echo "Belum ada buku yang dipilih.";
    exit;
}

$id_user = $_SESSION['id_user'];

try {

    // Mulai transaksi database
    mysqli_begin_transaction($koneksi);

    // Buat data peminjaman
    $queryPinjam = mysqli_prepare($koneksi, "
        INSERT INTO peminjaman
        (id_user, tanggal_pinjam, tanggal_kembali, status)
        VALUES (?, CURDATE(), DATE_ADD(CURDATE(), INTERVAL 7 DAY), 'Dipinjam')
    ");

    mysqli_stmt_bind_param($queryPinjam, "i", $id_user);

    if (!mysqli_stmt_execute($queryPinjam)) {
        throw new Exception("Gagal membuat data peminjaman.");
    }

    $id_peminjaman = mysqli_insert_id($koneksi);

    // Siapkan query untuk mengecek stok
    $queryStok = mysqli_prepare($koneksi, "
        SELECT stok FROM buku
        WHERE id_buku = ?
        FOR UPDATE
    ");

    // Siapkan query untuk detail peminjaman
    $queryDetail = mysqli_prepare($koneksi, "
        INSERT INTO detail_peminjaman
        (id_peminjaman, id_buku, jumlah)
        VALUES (?, ?, 1)
    ");

    // Siapkan query untuk mengurangi stok
    $queryUpdate = mysqli_prepare($koneksi, "
        UPDATE buku
        SET stok = stok - 1
        WHERE id_buku = ?
    ");

    foreach ($id_buku as $id) {

        // Cek stok buku
        mysqli_stmt_bind_param($queryStok, "i", $id);
        mysqli_stmt_execute($queryStok);
        mysqli_stmt_bind_result($queryStok, $stok);

        if (!mysqli_stmt_fetch($queryStok)) {
            mysqli_stmt_free_result($queryStok);
            throw new Exception("Buku tidak ditemukan.");
        }

        mysqli_stmt_free_result($queryStok);

        if ($stok < 1) {
            throw new Exception("Stok salah satu buku sudah habis.");
        }

        // Simpan detail peminjaman
        mysqli_stmt_bind_param(
            $queryDetail,
            "ii",
            $id_peminjaman,
            $id
        );

        if (!mysqli_stmt_execute($queryDetail)) {
            throw new Exception("Gagal menyimpan detail peminjaman.");
        }

        // Kurangi stok buku
        mysqli_stmt_bind_param($queryUpdate, "i", $id);

        if (!mysqli_stmt_execute($queryUpdate)) {
            throw new Exception("Gagal mengurangi stok buku.");
        }
    }

    // Jika semua berhasil, simpan transaksi
    mysqli_commit($koneksi);

    header("Location: riwayat.php?berhasil=1");
    exit;

} catch (Throwable $e) {

    // Jika gagal, batalkan semua perubahan
    mysqli_rollback($koneksi);

    echo "Peminjaman gagal: " . htmlspecialchars($e->getMessage());
    echo "<br><a href='katalog.php'>Kembali ke katalog</a>";
}
?>

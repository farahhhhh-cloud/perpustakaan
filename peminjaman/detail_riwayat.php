<?php
session_start();
include('../koneksi.php');

// Pastikan pengguna sudah login sebagai peminjam
if (!isset($_SESSION['id_user']) || $_SESSION['role'] != 'peminjam') {
    header("Location: ../login.php");
    exit;
}

// Ambil ID transaksi dari URL
$id_peminjaman = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$id_user = $_SESSION['id_user'];

// Ambil data transaksi milik pengguna yang sedang login
$query = mysqli_prepare($koneksi, "
    SELECT *
    FROM peminjaman
    WHERE id_peminjaman = ? AND id_user = ?
");

mysqli_stmt_bind_param($query, "ii", $id_peminjaman, $id_user);
mysqli_stmt_execute($query);

$hasil = mysqli_stmt_get_result($query);
$peminjaman = mysqli_fetch_assoc($hasil);

if (!$peminjaman) {
    die("Data peminjaman tidak ditemukan.");
}

// Ambil buku-buku dalam transaksi
$queryBuku = mysqli_prepare($koneksi, "
    SELECT buku.kode_buku, buku.judul, buku.penulis,
           detail_peminjaman.jumlah
    FROM detail_peminjaman
    JOIN buku ON detail_peminjaman.id_buku = buku.id_buku
    WHERE detail_peminjaman.id_peminjaman = ?
");

mysqli_stmt_bind_param($queryBuku, "i", $id_peminjaman);
mysqli_stmt_execute($queryBuku);

$daftarBuku = mysqli_stmt_get_result($queryBuku);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="../assets/css/style.css">

    <title>Detail Peminjaman - LIBRARIA</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #F3F0E7;
            margin: 0;
            padding: 30px;
            color: #263D32;
        }

        .container {
            max-width: 850px;
            margin: auto;
            background: #FFFFFF;
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 4px 15px rgba(38, 61, 50, 0.08);
        }

        h2 {
            color: #263D32;
            margin-top: 0;
            margin-bottom: 22px;
            font-size: 25px;
        }

        h3 {
            color: #263D32;
            margin-top: 25px;
        }

        .info {
            background: #F0F4ED;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 25px;
            line-height: 2;
            border-left: 5px solid #54745C;
            color: #394B3D;
        }

        .info strong {
            color: #263D32;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th, td {
            padding: 13px;
            border: 1px solid #E5E9E2;
            text-align: left;
        }

        th {
            background: #263D32;
            color: white;
            font-size: 14px;
        }

        td {
            color: #444;
            font-size: 14px;
        }

        tr:nth-child(even) {
            background: #F5F7F2;
        }

        tr:hover {
            background: #EEF2EA;
        }

        .tombol-kembali {
            display: inline-block;
            margin-top: 25px;
            padding: 12px 20px;
            background: #54745C;
            color: white !important;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
            font-size: 14px;
            transition: 0.2s;
        }

        .tombol-kembali:hover {
            background: #263D32;
        }

        .kosong {
            text-align: center;
            color: #777;
            padding: 25px;
        }

        @media (max-width: 600px) {
            body {
                padding: 15px;
            }

            .container {
                padding: 20px 15px;
                overflow-x: auto;
            }

            h2 {
                font-size: 21px;
            }

            table {
                min-width: 550px;
            }

            .info {
                font-size: 14px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Detail Peminjaman</h2>

    <div class="info">

        <strong>ID Peminjaman:</strong>
        <?= htmlspecialchars($peminjaman['id_peminjaman']); ?>
        <br>

        <strong>Tanggal Pinjam:</strong>
        <?= htmlspecialchars($peminjaman['tanggal_pinjam']); ?>
        <br>

        <strong>Batas Pengembalian:</strong>
        <?= htmlspecialchars($peminjaman['tanggal_kembali']); ?>
        <br>

        <strong>Status:</strong>
        <?= htmlspecialchars($peminjaman['status']); ?>

    </div>

    <h3>Daftar Buku yang Dipinjam</h3>

    <table>

        <tr>
            <th>No</th>
            <th>Kode Buku</th>
            <th>Judul Buku</th>
            <th>Penulis</th>
            <th>Jumlah</th>
        </tr>

        <?php
        $no = 1;

        if (mysqli_num_rows($daftarBuku) > 0) {

            while ($buku = mysqli_fetch_assoc($daftarBuku)) {
        ?>

        <tr>
            <td><?= $no++; ?></td>

            <td>
                <?= htmlspecialchars($buku['kode_buku']); ?>
            </td>

            <td>
                <?= htmlspecialchars($buku['judul']); ?>
            </td>

            <td>
                <?= htmlspecialchars($buku['penulis']); ?>
            </td>

            <td>
                <?= htmlspecialchars($buku['jumlah']); ?>
            </td>
        </tr>

        <?php
            }

        } else {
        ?>

        <tr>
            <td colspan="5" class="kosong">
                Tidak ada detail buku pada peminjaman ini.
            </td>
        </tr>

        <?php } ?>

    </table>

    <a href="riwayat.php" class="tombol-kembali">
        &larr; Kembali ke Riwayat
    </a>

</div>

<script src="../assets/js/app.js"></script>

</body>
</html>

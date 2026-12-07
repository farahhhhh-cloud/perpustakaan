<?php
session_start();
include '../koneksi.php';

// Hanya peminjam yang boleh membuka halaman ini
if (!isset($_SESSION['id_user']) || $_SESSION['role'] != 'peminjam') {
    header("Location: ../login.php");
    exit;
}

$id_user = $_SESSION['id_user'];

// Mengambil riwayat peminjaman milik anggota yang sedang login
$query = mysqli_prepare(
    $koneksi,
    "SELECT
        peminjaman.id_peminjaman,
        peminjaman.tanggal_pinjam,
        peminjaman.tanggal_kembali,
        peminjaman.status,
        GROUP_CONCAT(buku.judul SEPARATOR ', ') AS daftar_buku
    FROM peminjaman
    LEFT JOIN detail_peminjaman
        ON peminjaman.id_peminjaman = detail_peminjaman.id_peminjaman
    LEFT JOIN buku
        ON detail_peminjaman.id_buku = buku.id_buku
    WHERE peminjaman.id_user = ?
    GROUP BY peminjaman.id_peminjaman
    ORDER BY peminjaman.id_peminjaman DESC"
);

mysqli_stmt_bind_param($query, "i", $id_user);
mysqli_stmt_execute($query);

$hasil = mysqli_stmt_get_result($query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="../assets/css/style.css">

    <title>Riwayat Peminjaman - LIBRARIA</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #F3F0E7;
            padding: 30px;
            margin: 0;
            color: #263D32;
        }

        .container {
            max-width: 1200px;
            margin: auto;
            background: #FFFFFF;
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 4px 15px rgba(38, 61, 50, 0.08);
            overflow-x: auto;
        }

        .header {
            margin-bottom: 25px;
        }

        h2 {
            color: #263D32;
            margin-top: 0;
            margin-bottom: 10px;
            font-size: 25px;
        }

        .deskripsi {
            color: #777;
            margin-bottom: 20px;
            line-height: 1.6;
        }

        .kembali {
            display: inline-block;
            color: #54745C;
            text-decoration: none;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .kembali:hover {
            color: #263D32;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            min-width: 750px;
        }

        th, td {
            padding: 15px;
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

        .status {
            display: inline-block;
            font-weight: bold;
            padding: 7px 12px;
            border-radius: 20px;
            font-size: 12px;
        }

        .dipinjam {
            color: #946514;
            background: #FFF2D6;
        }

        .dikembalikan {
            color: #54745C;
            background: #E8EDE5;
        }

        .kosong {
            text-align: center;
            color: #777;
            padding: 30px;
        }

        .detail {
            display: inline-block;
            background: #54745C;
            color: white !important;
            padding: 9px 15px;
            border-radius: 7px;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
            transition: 0.2s;
            white-space: nowrap;
        }

        .detail:hover {
            background: #263D32;
            color: white !important;
        }

        @media (max-width: 600px) {
            body {
                padding: 15px;
            }

            .container {
                padding: 20px 15px;
            }

            h2 {
                font-size: 21px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">

        <h2>Riwayat Peminjaman Saya</h2>

        <p class="deskripsi">
            Berikut adalah daftar buku yang pernah kamu pinjam.
        </p>

        <a class="kembali" href="../dashboard.php">
            &larr; Kembali ke Dashboard
        </a>

    </div>

    <table>

        <tr>
            <th>No</th>
            <th>Buku yang Dipinjam</th>
            <th>Tanggal Pinjam</th>
            <th>Batas Pengembalian</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>

        <?php
        $no = 1;

        if ($hasil && mysqli_num_rows($hasil) > 0) {

            while ($data = mysqli_fetch_assoc($hasil)) {
        ?>

        <tr>

            <td><?= $no++; ?></td>

            <td>
                <?= htmlspecialchars($data['daftar_buku'] ?? '-'); ?>
            </td>

            <td>
                <?= htmlspecialchars($data['tanggal_pinjam']); ?>
            </td>

            <td>
                <?= htmlspecialchars($data['tanggal_kembali']); ?>
            </td>

            <td>

                <?php if ($data['status'] == 'Dipinjam') { ?>

                    <span class="status dipinjam">
                        Dipinjam
                    </span>

                <?php } else { ?>

                    <span class="status dikembalikan">
                        Dikembalikan
                    </span>

                <?php } ?>

            </td>

            <td>

                <a class="detail"
                   href="detail_riwayat.php?id=<?= (int)$data['id_peminjaman']; ?>">
                    Lihat Detail
                </a>

            </td>

        </tr>

        <?php
            }

        } else {
        ?>

        <tr>
            <td colspan="6" class="kosong">
                Kamu belum memiliki riwayat peminjaman.
            </td>
        </tr>

        <?php } ?>

    </table>

</div>

<script src="../assets/js/app.js"></script>

</body>
</html>

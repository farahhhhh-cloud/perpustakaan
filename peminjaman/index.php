<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['id_user']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

$query = mysqli_query($koneksi, "
    SELECT 
        peminjaman.id_peminjaman,
        users.nama,
        peminjaman.tanggal_pinjam,
        peminjaman.tanggal_kembali,
        peminjaman.status,
        GROUP_CONCAT(buku.judul SEPARATOR ', ') AS daftar_buku
    FROM peminjaman
    JOIN users 
        ON peminjaman.id_user = users.id_user
    LEFT JOIN detail_peminjaman 
        ON peminjaman.id_peminjaman = detail_peminjaman.id_peminjaman
    LEFT JOIN buku 
        ON detail_peminjaman.id_buku = buku.id_buku
    GROUP BY peminjaman.id_peminjaman
    ORDER BY peminjaman.id_peminjaman DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/css/style.css">
    <title>Data Peminjaman</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            padding: 25px;
        }

        h2 {
            color: #263b59;
        }

        .container {
            background: white;
            padding: 25px;
            border-radius: 10px;
        }

        .tambah {
            display: inline-block;
            background: #263b59;
            color: white;
            padding: 10px 15px;
            border-radius: 5px;
            text-decoration: none;
            margin-bottom: 15px;
        }

        .kembali {
            display: inline-block;
            margin-bottom: 15px;
            color: #263b59;
            text-decoration: none;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #263b59;
            color: white;
        }

        tr:nth-child(even) {
            background: #f8f9fb;
        }

        .btn-kembali {
            background: #23845b;
            color: white;
            border: none;
            padding: 8px 12px;
            border-radius: 5px;
            cursor: pointer;
        }

        .selesai {
            color: #23845b;
            font-weight: bold;
        }

        .kosong {
            text-align: center;
            color: #777;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Data Peminjaman Buku</h2>

    <a href="../dashboard.php" class="kembali">
        &larr; Kembali ke Dashboard
    </a>

    <br>

    <a href="tambah.php" class="tambah">
        + Tambah Peminjaman
    </a>

    <table>

        <tr>
            <th>No</th>
            <th>Nama Peminjam</th>
            <th>Buku yang Dipinjam</th>
            <th>Tanggal Pinjam</th>
            <th>Batas Pengembalian</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>

        <?php
        $no = 1;

        if (mysqli_num_rows($query) > 0) {

            while ($data = mysqli_fetch_assoc($query)) {
        ?>

        <tr>
            <td><?= $no++; ?></td>

            <td><?= htmlspecialchars($data['nama']); ?></td>

            <td>
                <?= htmlspecialchars($data['daftar_buku'] ?? '-'); ?>
            </td>

            <td><?= htmlspecialchars($data['tanggal_pinjam']); ?></td>

            <td><?= htmlspecialchars($data['tanggal_kembali']); ?></td>

            <td><?= htmlspecialchars($data['status']); ?></td>

            <td>
                <?php if ($data['status'] == 'Dipinjam') { ?>

                    <form method="POST" action="kembali.php">
                        <input
                            type="hidden"
                            name="id_peminjaman"
                            value="<?= $data['id_peminjaman']; ?>"
                        >

                        <button
                            type="submit"
                            class="btn-kembali"
                        >
                            Kembalikan
                        </button>
                    </form>

                <?php } else { ?>

                    <span class="selesai">
                        Sudah Dikembalikan
                    </span>

                <?php } ?>
            </td>
        </tr>

        <?php
            }

        } else {
        ?>

        <tr>
            <td colspan="7" class="kosong">
                Belum ada data peminjaman.
            </td>
        </tr>

        <?php } ?>

    </table>

</div>

    <script src="../assets/js/app.js"></script>
</body>
</html>

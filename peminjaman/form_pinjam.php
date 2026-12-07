<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
include '../koneksi.php';

// Memastikan pengguna sudah login sebagai peminjam
if (!isset($_SESSION['id_user']) || $_SESSION['role'] != 'peminjam') {
    header("Location: ../login.php");
    exit;
}

// Memastikan ada buku yang dipilih
if (!isset($_POST['buku']) || !is_array($_POST['buku']) || count($_POST['buku']) == 0) {
    echo "<script>
        alert('Pilih minimal satu buku terlebih dahulu!');
        window.location='katalog.php';
    </script>";
    exit;
}

// Mengambil ID buku dan menghindari ID yang sama
$id_buku = array_unique(
    array_filter($_POST['buku'], function ($id) {
        return filter_var($id, FILTER_VALIDATE_INT) !== false && $id > 0;
    })
);

if (count($id_buku) == 0) {
    echo "<script>
        alert('Pilihan buku tidak valid!');
        window.location='katalog.php';
    </script>";
    exit;
}

// Mengambil data buku dari database
$bukuDipilih = [];
$error = "";

foreach ($id_buku as $id) {
    $query = mysqli_prepare(
        $koneksi,
        "SELECT id_buku, kode_buku, judul, stok
         FROM buku
         WHERE id_buku = ?"
    );

    mysqli_stmt_bind_param($query, "i", $id);
    mysqli_stmt_execute($query);

    $hasil = mysqli_stmt_get_result($query);
    $data = mysqli_fetch_assoc($hasil);

    if (!$data) {
        $error = "Ada buku yang tidak ditemukan.";
        break;
    }

    if ($data['stok'] < 1) {
        $error = "Stok buku " . $data['judul'] . " sudah habis.";
        break;
    }

    $bukuDipilih[] = $data;
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/css/style.css">
    <title>Konfirmasi Peminjaman</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            padding: 25px;
        }

        .container {
            background: white;
            padding: 25px;
            border-radius: 10px;
            max-width: 900px;
            margin: auto;
        }

        h2 {
            color: #263b59;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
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

        .tombol {
            background: #263b59;
            color: white;
            border: none;
            padding: 11px 18px;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 20px;
        }

        .batal {
            color: #263b59;
            text-decoration: none;
            margin-left: 10px;
        }

        .error {
            color: #c62828;
            font-weight: bold;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Konfirmasi Peminjaman</h2>

    <p>
        Periksa kembali buku yang ingin kamu pinjam.
    </p>

    <?php if ($error != "") { ?>

        <p class="error">
            <?= htmlspecialchars($error); ?>
        </p>

        <a href="katalog.php">Kembali ke Katalog</a>

    <?php } else { ?>

        <table>
            <tr>
                <th>No</th>
                <th>Kode Buku</th>
                <th>Judul Buku</th>
                <th>Stok Tersedia</th>
            </tr>

            <?php
            $no = 1;
            foreach ($bukuDipilih as $buku) {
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
                        <?= htmlspecialchars($buku['stok']); ?>
                    </td>
                </tr>

            <?php } ?>

        </table>

        <p>
            Batas pengembalian direncanakan 7 hari setelah peminjaman disetujui.
        </p>

        <form action="proses_pinjam.php" method="POST">

            <?php foreach ($bukuDipilih as $buku) { ?>

                <input
                    type="hidden"
                    name="buku[]"
                    value="<?= $buku['id_buku']; ?>"
                >

            <?php } ?>

            <button type="submit" class="tombol">
                Ajukan Peminjaman
            </button>

            <a href="katalog.php" class="batal">
                Batal
            </a>

        </form>

    <?php } ?>

</div>

    <script src="../assets/js/app.js"></script>
</body>
</html>

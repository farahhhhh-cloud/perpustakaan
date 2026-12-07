<?php
session_start();
include '../koneksi.php';

// Cek login dan role admin
if (!isset($_SESSION['id_user']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

// Mengambil data buku
$query = mysqli_query($koneksi, "SELECT * FROM buku ORDER BY id_buku DESC");

if (!$query) {
    die("Gagal mengambil data buku: " . mysqli_error($koneksi));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Data Buku | LIBRARIA</title>

<link rel="stylesheet" href="../assets/css/style.css">

<style>
* {
    box-sizing: border-box;
}

body {
    margin: 0;
    padding: 30px;
    background: #F3F0E7;
    font-family: Arial, sans-serif;
    color: #263D32;
}

.container {
    max-width: 1250px;
    margin: auto;
}

.header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
    margin-bottom: 25px;
}

.header h1 {
    margin: 0 0 7px;
    color: #263D32;
}

.header p {
    color: #7C897C;
    margin: 0;
    font-size: 13px;
}

.btn-tambah {
    background: #54745C;
    color: white;
    padding: 12px 18px;
    text-decoration: none;
    border-radius: 9px;
    font-size: 13px;
    font-weight: bold;
}

.btn-tambah:hover {
    background: #263D32;
}

.table-card {
    background: white;
    padding: 20px;
    border-radius: 15px;
    box-shadow: 0 5px 20px rgba(38,61,50,.06);
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 900px;
}

th {
    background: #263D32;
    color: white;
    padding: 15px 12px;
    font-size: 12px;
    text-align: left;
    white-space: nowrap;
}

td {
    padding: 13px 12px;
    border-bottom: 1px solid #E9EDE6;
    font-size: 12px;
    color: #4C5C4E;
}

tr:hover td {
    background: #F8FAF6;
}

.cover {
    width: 65px;
    height: 85px;
    object-fit: cover;
    border-radius: 6px;
    border: 1px solid #E0E7DD;
    display: block;
    background: #F3F0E7;
}

.no-cover {
    width: 65px;
    height: 85px;
    background: #E8EEE5;
    border-radius: 6px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 25px;
}

.badge-stok {
    display: inline-block;
    padding: 6px 10px;
    border-radius: 20px;
    background: #E8EEE5;
    color: #54745C;
    font-weight: bold;
}

.aksi {
    display: flex;
    gap: 7px;
    align-items: center;
}

.btn-edit, .btn-hapus {
    text-decoration: none;
    padding: 7px 11px;
    border-radius: 6px;
    font-size: 11px;
    font-weight: bold;
}

.btn-edit {
    background: #E8EEE5;
    color: #54745C;
}

.btn-hapus {
    background: #FCE9E6;
    color: #B44F43;
}

.btn-kembali {
    display: inline-block;
    margin-top: 20px;
    color: #54745C;
    text-decoration: none;
    font-size: 13px;
    font-weight: bold;
}

.kosong {
    text-align: center;
    padding: 35px;
    color: #89948A;
}

@media(max-width: 600px) {
    body {
        padding: 15px;
    }

    .table-card {
        padding: 12px;
    }

    .header h1 {
        font-size: 23px;
    }
}
</style>
</head>

<body>

<div class="container">

    <div class="header">
        <div>
            <h1>Data Buku LIBRARIA</h1>
            <p>Kelola koleksi buku perpustakaan sekolah.</p>
        </div>

        <a href="tambah.php" class="btn-tambah">
            + Tambah Buku
        </a>
    </div>

    <div class="table-card">

        <table>

            <thead>
                <tr>
                    <th>No</th>
                    <th>Cover</th>
                    <th>Kode Buku</th>
                    <th>Judul</th>
                    <th>Penulis</th>
                    <th>Penerbit</th>
                    <th>Tahun</th>
                    <th>Kategori</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

            <?php
            $no = 1;

            if (mysqli_num_rows($query) > 0) {

                while ($data = mysqli_fetch_assoc($query)) {

                    $kode = $data['kode_buku'];
                    $nama_cover = $kode . ".jpg";
                    $lokasi_cover = "../assets/img/buku/" . rawurlencode($nama_cover);
                    $file_cover = "../assets/img/buku/" . $nama_cover;
            ?>

                <tr>

                    <td><?= $no++; ?></td>

                    <td>
                        <?php if (file_exists($file_cover)) { ?>

                            <img
                                src="<?= htmlspecialchars($lokasi_cover); ?>"
                                class="cover"
                                alt="Cover buku"
                            >

                        <?php } else { ?>

                            <div class="no-cover">📚</div>

                        <?php } ?>
                    </td>

                    <td><?= htmlspecialchars($kode); ?></td>

                    <td>
                        <strong><?= htmlspecialchars($data['judul']); ?></strong>
                    </td>

                    <td><?= htmlspecialchars($data['penulis']); ?></td>

                    <td><?= htmlspecialchars($data['penerbit'] ?? ''); ?></td>

                    <td><?= htmlspecialchars($data['tahun_terbit'] ?? '-'); ?></td>

                    <td><?= htmlspecialchars($data['kategori'] ?? '-'); ?></td>

                    <td>
                        <span class="badge-stok">
                            <?= htmlspecialchars($data['stok']); ?>
                        </span>
                    </td>

                    <td>
                        <div class="aksi">

                            <a class="btn-edit"
                               href="edit.php?id=<?= $data['id_buku']; ?>">
                               Edit
                            </a>

                            <a class="btn-hapus"
                               href="hapus.php?id=<?= $data['id_buku']; ?>"
                               onclick="return confirm('Yakin ingin menghapus buku ini?')">
                               Hapus
                            </a>

                        </div>
                    </td>

                </tr>

            <?php
                }

            } else {
            ?>

                <tr>
                    <td colspan="10" class="kosong">
                        Belum ada data buku.
                    </td>
                </tr>

            <?php } ?>

            </tbody>

        </table>

    </div>

    <a href="../dashboard.php" class="btn-kembali">
        ← Kembali ke Dashboard
    </a>

</div>

<script src="../assets/js/app.js"></script>

</body>
</html>

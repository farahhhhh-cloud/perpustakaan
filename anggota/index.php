<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['id_user']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

$query = mysqli_query($koneksi, "SELECT * FROM users WHERE role='peminjam'");
?>

<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/css/style.css">
    <title>Data Anggota</title>
</head>
<body>

<h1>Data Anggota Perpustakaan</h1>

<a href="tambah.php">+ Tambah Anggota</a>

<br><br>

<table border="1" cellpadding="10" cellspacing="0">

<tr>
    <th>No</th>
    <th>Nama</th>
    <th>Username</th>
    <th>Jenis Pengguna</th>
    <th>Nomor Identitas</th>
    <th>Kelas</th>
    <th>Aksi</th>
</tr>

<?php
$no = 1;

while ($data = mysqli_fetch_assoc($query)) {
?>

<tr>
    <td><?php echo $no++; ?></td>
    <td><?php echo htmlspecialchars($data['nama']); ?></td>
    <td><?php echo htmlspecialchars($data['username']); ?></td>
    <td><?php echo htmlspecialchars($data['jenis_pengguna']); ?></td>
    <td><?php echo htmlspecialchars($data['nomor_identitas']); ?></td>
    <td><?php echo htmlspecialchars($data['kelas'] ?? '-'); ?></td>

    <td>
        <a href="edit.php?id=<?php echo $data['id_user']; ?>">Edit</a> |
        <a href="hapus.php?id=<?php echo $data['id_user']; ?>"
        onclick="return confirm('Yakin ingin menghapus anggota ini?')">
        Hapus
        </a>
    </td>
</tr>

<?php } ?>

</table>

<br>

<a href="../dashboard.php">Kembali ke Dashboard</a>

    <script src="../assets/js/app.js"></script>
</body>
</html>

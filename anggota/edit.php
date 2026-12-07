<?php
session_start();
include '../koneksi.php';

// Mengecek login dan role admin
if (!isset($_SESSION['id_user']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

$pesan = "";

// Mengambil ID anggota dari URL
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

// Mengambil data anggota
$query = mysqli_prepare(
    $koneksi,
    "SELECT * FROM users WHERE id_user = ? AND role = 'peminjam'"
);

mysqli_stmt_bind_param($query, "i", $id);
mysqli_stmt_execute($query);

$hasil = mysqli_stmt_get_result($query);
$data = mysqli_fetch_assoc($hasil);

if (!$data) {
    die("Data anggota tidak ditemukan!");
}

// Proses update
if (isset($_POST['update'])) {

    $nama = trim($_POST['nama']);
    $username = trim($_POST['username']);
    $jenis = $_POST['jenis_pengguna'];
    $nomor = trim($_POST['nomor_identitas']);
    $kelas = ($jenis == 'siswa') ? trim($_POST['kelas']) : NULL;

    // Validasi jenis pengguna
    if (!in_array($jenis, ['siswa', 'guru', 'karyawan'])) {
        $pesan = "Jenis pengguna tidak valid!";
    }

    // Validasi NISN
    elseif ($jenis == 'siswa' && !preg_match('/^[0-9]{10}$/', $nomor)) {
        $pesan = "NISN harus terdiri dari 10 digit angka!";
    }

    // Validasi NIP
    elseif (
        in_array($jenis, ['guru', 'karyawan']) &&
        !preg_match('/^[0-9]{18}$/', $nomor)
    ) {
        $pesan = "NIP harus terdiri dari 18 digit angka!";
    }

    elseif ($jenis == 'siswa' && $kelas == '') {
        $pesan = "Kelas siswa wajib diisi!";
    }

    else {

        // Mengecek username dan nomor identitas duplikat
        $cek = mysqli_prepare(
            $koneksi,
            "SELECT id_user FROM users
             WHERE (username = ? OR nomor_identitas = ?)
             AND id_user != ?"
        );

        mysqli_stmt_bind_param(
            $cek,
            "ssi",
            $username,
            $nomor,
            $id
        );

        mysqli_stmt_execute($cek);
        $hasil_cek = mysqli_stmt_get_result($cek);

        if (mysqli_num_rows($hasil_cek) > 0) {

            $pesan = "Username atau nomor identitas sudah digunakan anggota lain!";

        } else {

            // Update data anggota
            $update = mysqli_prepare(
                $koneksi,
                "UPDATE users SET
                nama = ?,
                username = ?,
                jenis_pengguna = ?,
                nomor_identitas = ?,
                kelas = ?
                WHERE id_user = ? AND role = 'peminjam'"
            );

            mysqli_stmt_bind_param(
                $update,
                "sssssi",
                $nama,
                $username,
                $jenis,
                $nomor,
                $kelas,
                $id
            );

            if (mysqli_stmt_execute($update)) {

                echo "<script>
                    alert('Data anggota berhasil diperbarui!');
                    window.location='index.php';
                </script>";

                exit;

            } else {
                $pesan = "Gagal memperbarui data anggota!";
            }
        }
    }

    // Mempertahankan nilai form jika validasi gagal
    $data['nama'] = $nama;
    $data['username'] = $username;
    $data['jenis_pengguna'] = $jenis;
    $data['nomor_identitas'] = $nomor;
    $data['kelas'] = $kelas;
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/css/style.css">
    <title>Edit Anggota</title>
</head>
<body>

<h1>Edit Data Anggota</h1>

<?php
if ($pesan != "") {
    echo "<p style='color:red;'>" . htmlspecialchars($pesan) . "</p>";
}
?>

<form method="POST">

    <label>Nama Lengkap</label><br>
    <input type="text" name="nama"
    value="<?php echo htmlspecialchars($data['nama']); ?>"
    required>
    <br><br>

    <label>Username</label><br>
    <input type="text" name="username"
    value="<?php echo htmlspecialchars($data['username']); ?>"
    required>
    <br><br>

    <label>Jenis Pengguna</label><br>
    <select name="jenis_pengguna" required>

        <option value="siswa"
        <?php if ($data['jenis_pengguna'] == 'siswa') echo 'selected'; ?>>
            Siswa
        </option>

        <option value="guru"
        <?php if ($data['jenis_pengguna'] == 'guru') echo 'selected'; ?>>
            Guru
        </option>

        <option value="karyawan"
        <?php if ($data['jenis_pengguna'] == 'karyawan') echo 'selected'; ?>>
            Karyawan
        </option>

    </select>
    <br><br>

    <label>NISN / NIP</label><br>
    <input type="text" name="nomor_identitas"
    value="<?php echo htmlspecialchars($data['nomor_identitas']); ?>"
    required>
    <br><br>

    <label>Kelas (Khusus Siswa)</label><br>
    <input type="text" name="kelas"
    value="<?php echo htmlspecialchars($data['kelas'] ?? ''); ?>">
    <br><br>

    <button type="submit" name="update">
        Update Anggota
    </button>

    <a href="index.php">Kembali</a>

</form>

    <script src="../assets/js/app.js"></script>
</body>
</html>

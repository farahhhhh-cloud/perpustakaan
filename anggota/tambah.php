<?php
session_start();
include '../koneksi.php';

// Mengecek login dan role admin
if (!isset($_SESSION['id_user']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

$pesan = "";

// Proses ketika tombol simpan ditekan
if (isset($_POST['simpan'])) {

    // Mengambil data dari form
    $nama = trim($_POST['nama']);
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $jenis = $_POST['jenis_pengguna'];
    $nomor = trim($_POST['nomor_identitas']);
    $kelas = ($jenis == 'siswa') ? trim($_POST['kelas']) : NULL;

    // Validasi jenis pengguna
    if (!in_array($jenis, ['siswa', 'guru', 'karyawan'])) {
        $pesan = "Jenis pengguna tidak valid!";
    }

    // Validasi NISN siswa
    elseif ($jenis == 'siswa' && !preg_match('/^[0-9]{10}$/', $nomor)) {
        $pesan = "NISN harus terdiri dari 10 digit angka!";
    }

    // Validasi NIP guru dan karyawan
    elseif (
        in_array($jenis, ['guru', 'karyawan']) &&
        !preg_match('/^[0-9]{18}$/', $nomor)
    ) {
        $pesan = "NIP harus terdiri dari 18 digit angka!";
    }

    elseif ($jenis == 'siswa' && $kelas == '') {
        $pesan = "Kelas siswa wajib diisi!";
    }

    elseif (strlen($password) < 6) {
        $pesan = "Password minimal 6 karakter!";
    }

    else {

        // Mengecek username dan nomor identitas
        $cek = mysqli_prepare(
            $koneksi,
            "SELECT id_user FROM users
             WHERE username = ? OR nomor_identitas = ?"
        );

        mysqli_stmt_bind_param($cek, "ss", $username, $nomor);
        mysqli_stmt_execute($cek);

        $hasil = mysqli_stmt_get_result($cek);

        if (mysqli_num_rows($hasil) > 0) {

            $pesan = "Username atau nomor identitas sudah terdaftar!";

        } else {

            // Mengamankan password
            $password_hash = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            // Menyimpan anggota ke database
            $query = "INSERT INTO users
            (nama, username, password, role, jenis_pengguna,
             nomor_identitas, kelas)
            VALUES (?, ?, ?, 'peminjam', ?, ?, ?)";

            $stmt = mysqli_prepare($koneksi, $query);

            mysqli_stmt_bind_param(
                $stmt,
                "ssssss",
                $nama,
                $username,
                $password_hash,
                $jenis,
                $nomor,
                $kelas
            );

            if (mysqli_stmt_execute($stmt)) {

                echo "<script>
                    alert('Anggota berhasil ditambahkan!');
                    window.location='index.php';
                </script>";

                exit;

            } else {
                $pesan = "Gagal menyimpan anggota!";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/css/style.css">
    <title>Tambah Anggota</title>
</head>

<body>

<h1>Tambah Anggota Perpustakaan</h1>

<?php
if ($pesan != "") {
    echo "<p style='color:red;'>$pesan</p>";
}
?>

<form method="POST">

    <label>Nama Lengkap</label><br>
    <input type="text" name="nama" required>
    <br><br>

    <label>Username</label><br>
    <input type="text" name="username" required>
    <br><br>

    <label>Password</label><br>
    <input type="password" name="password" required>
    <br><br>

    <label>Jenis Pengguna</label><br>

    <select name="jenis_pengguna" required>
        <option value="">-- Pilih Jenis Pengguna --</option>
        <option value="siswa">Siswa</option>
        <option value="guru">Guru</option>
        <option value="karyawan">Karyawan</option>
    </select>

    <br><br>

    <label>NISN / NIP</label><br>
    <input type="text" name="nomor_identitas"
           placeholder="Masukkan NISN atau NIP"
           required>
    <br><br>

    <label>Kelas (Khusus Siswa)</label><br>
    <input type="text" name="kelas"
           placeholder="Contoh: XI PPLG 2">
    <br><br>

    <button type="submit" name="simpan">
        Simpan Anggota
    </button>

    <a href="index.php">Kembali</a>

</form>

    <script src="../assets/js/app.js"></script>
</body>
</html>

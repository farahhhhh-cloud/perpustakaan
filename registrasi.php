<?php
session_start();
include 'koneksi.php';

$pesan = "";

if (isset($_POST['daftar'])) {
    // lanjutkan kode proses registrasi kamu
}

if (isset($_POST['daftar'])) {

    $nama = trim($_POST['nama']);
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $jenis = $_POST['jenis_pengguna'];
    $nomor = trim($_POST['nomor_identitas']);
    $kelas = trim($_POST['kelas'] ?? '');

    if ($nama == "" || $username == "" || $password == "" || $nomor == "") {
        $pesan = "Semua data wajib diisi!";
    } elseif (!in_array($jenis, ['siswa', 'guru', 'karyawan'])) {
        $pesan = "Jenis pengguna tidak valid!";
    } elseif (strlen($password) < 6) {
        $pesan = "Password minimal 6 karakter!";
    } else {

        // Cek username sudah digunakan
        $cek = mysqli_prepare(
            $koneksi,
            "SELECT id_user FROM users WHERE username = ?"
        );

        mysqli_stmt_bind_param($cek, "s", $username);
        mysqli_stmt_execute($cek);
        $hasil = mysqli_stmt_get_result($cek);

        if (mysqli_num_rows($hasil) > 0) {
            $pesan = "Username sudah digunakan!";
        } else {

            // Cek nomor identitas
            $cekNomor = mysqli_prepare(
                $koneksi,
                "SELECT id_user FROM users WHERE nomor_identitas = ?"
            );

            mysqli_stmt_bind_param($cekNomor, "s", $nomor);
            mysqli_stmt_execute($cekNomor);
            $hasilNomor = mysqli_stmt_get_result($cekNomor);

            if (mysqli_num_rows($hasilNomor) > 0) {
                $pesan = "Nomor identitas sudah terdaftar!";
            } else {

                $passwordHash = password_hash(
                    $password,
                    PASSWORD_DEFAULT
                );

                $role = "peminjam";

                $query = mysqli_prepare(
                    $koneksi,
                    "INSERT INTO users
                    (nama, username, password, role, jenis_pengguna, nomor_identitas, kelas)
                    VALUES (?, ?, ?, ?, ?, ?, ?)"
                );

                mysqli_stmt_bind_param(
                    $query,
                    "sssssss",
                    $nama,
                    $username,
                    $passwordHash,
                    $role,
                    $jenis,
                    $nomor,
                    $kelas
                );

                if (mysqli_stmt_execute($query)) {

                    // Langsung membuat session setelah registrasi
                    $_SESSION['id_user'] = mysqli_insert_id($koneksi);
                    $_SESSION['nama'] = $nama;
                    $_SESSION['role'] = $role;

                    header("Location: dashboard.php");
                    exit;

                } else {
                    $pesan = "Registrasi gagal: " . mysqli_error($koneksi);
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Registrasi LIBRARIA</title>

    <link rel="stylesheet" href="assets/css/style.css">

    <style>
        body {
            background: #F3F0E7;
            font-family: Arial, sans-serif;
        }

        .register-container {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 30px 15px;
        }

        .register-card {
            width: 100%;
            max-width: 480px;
            background: #FFFFFF;
            padding: 35px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(38,61,50,0.12);
        }

        .register-card h2 {
            color: #263D32;
            text-align: center;
            margin-bottom: 10px;
        }

        .register-card p {
            text-align: center;
            color: #777;
            margin-bottom: 25px;
        }

        .register-card label {
            display: block;
            margin: 13px 0 7px;
            color: #263D32;
            font-weight: bold;
        }

        .register-card input,
        .register-card select {
            width: 100%;
            padding: 12px;
            border: 1px solid #A9BDA5;
            border-radius: 7px;
            box-sizing: border-box;
        }

        .register-card button {
            width: 100%;
            padding: 13px;
            margin-top: 22px;
            background: #54745C;
            color: white;
            border: none;
            border-radius: 7px;
            cursor: pointer;
            font-weight: bold;
        }

        .register-card button:hover {
            background: #263D32;
        }

        .pesan {
            background: #f8dddd;
            color: #8b2424;
            padding: 12px;
            border-radius: 7px;
            margin-bottom: 15px;
        }

        .login-link {
            margin-top: 20px;
            text-align: center;
        }

        .login-link a {
            color: #54745C;
            font-weight: bold;
            text-decoration: none;
        }
    </style>
</head>

<body>

<div class="register-container">

    <div class="register-card">

        <h2>LIBRARIA</h2>
        <p>Registrasi Anggota Perpustakaan</p>

        <?php if ($pesan != ""): ?>
            <div class="pesan">
                <?= htmlspecialchars($pesan) ?>
            </div>
        <?php endif; ?>

        <form method="POST">

            <label>Nama Lengkap</label>
            <input
                type="text"
                name="nama"
                required
                value="<?= htmlspecialchars($_POST['nama'] ?? '') ?>"
            >

            <label>Username</label>
            <input
                type="text"
                name="username"
                required
                value="<?= htmlspecialchars($_POST['username'] ?? '') ?>"
            >

            <label>Password</label>
            <input
                type="password"
                name="password"
                required
                minlength="6"
            >

            <label>Jenis Pengguna</label>
            <select name="jenis_pengguna" id="jenis_pengguna" required>
                <option value="">-- Pilih Jenis Pengguna --</option>
                <option value="siswa">Siswa</option>
                <option value="guru">Guru</option>
                <option value="karyawan">Karyawan</option>
            </select>

            <label>NISN / NIP</label>
            <input
                type="text"
                name="nomor_identitas"
                required
                placeholder="Masukkan NISN atau NIP"
            >

            <div id="kelas-container">
                <label>Kelas (Khusus Siswa)</label>
                <input
                    type="text"
                    name="kelas"
                    placeholder="Contoh: XI PPLG 2"
                >
            </div>

            <button type="submit" name="daftar">
                Daftar Sekarang
            </button>

        </form>

        <div class="login-link">
            Sudah punya akun?
            <a href="login.php">Login di sini</a>
        </div>

    </div>

</div>

<script>
const jenis = document.getElementById('jenis_pengguna');
const kelas = document.getElementById('kelas-container');

function aturKelas() {
    kelas.style.display = jenis.value === 'siswa' ? 'block' : 'none';
}

jenis.addEventListener('change', aturKelas);
aturKelas();
</script>

</body>
</html>

<?php
session_start();
include 'koneksi.php';

if (isset($_SESSION['id_user'])) {
    header("Location: dashboard.php");
    exit;
}

$pesan = "";

if (isset($_POST['daftar'])) {

    $nama = trim($_POST['nama'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $jenis_pengguna = $_POST['jenis_pengguna'] ?? '';
    $nomor_identitas = trim($_POST['nomor_identitas'] ?? '');
    $kelas = trim($_POST['kelas'] ?? '');
    $password = $_POST['password'] ?? '';

    if (
        $nama == '' ||
        $username == '' ||
        $jenis_pengguna == '' ||
        $nomor_identitas == '' ||
        $password == ''
    ) {
        $pesan = "Semua data wajib diisi.";

    } elseif (!in_array($jenis_pengguna, ['siswa', 'guru', 'karyawan'], true)) {
        $pesan = "Jenis pengguna tidak valid.";

    } elseif (
        $jenis_pengguna == 'siswa' &&
        !preg_match('/^[0-9]{10}$/', $nomor_identitas)
    ) {
        $pesan = "NISN harus terdiri dari 10 angka.";

    } elseif (
        ($jenis_pengguna == 'guru' || $jenis_pengguna == 'karyawan') &&
        !preg_match('/^[0-9]{18}$/', $nomor_identitas)
    ) {
        $pesan = "NIP harus terdiri dari 18 angka.";

    } elseif ($jenis_pengguna == 'siswa' && $kelas == '') {
        $pesan = "Kelas wajib diisi untuk siswa.";

    } elseif (strlen($password) < 6) {
        $pesan = "Password minimal 6 karakter.";

    } else {

        $cek = mysqli_prepare(
            $koneksi,
            "SELECT id_user FROM users
             WHERE username = ? OR nomor_identitas = ?
             LIMIT 1"
        );

        mysqli_stmt_bind_param($cek, "ss", $username, $nomor_identitas);
        mysqli_stmt_execute($cek);

        $hasil = mysqli_stmt_get_result($cek);
        $data = mysqli_fetch_assoc($hasil);

        mysqli_stmt_close($cek);

        if ($data) {
            $pesan = "Username atau nomor identitas sudah terdaftar.";

        } else {

            $hash = password_hash($password, PASSWORD_DEFAULT);
            $role = "peminjam";

            $stmt = mysqli_prepare(
                $koneksi,
                "INSERT INTO users
                (nama, username, password, role, jenis_pengguna, nomor_identitas, kelas)
                VALUES (?, ?, ?, ?, ?, ?, ?)"
            );

            mysqli_stmt_bind_param(
                $stmt,
                "sssssss",
                $nama,
                $username,
                $hash,
                $role,
                $jenis_pengguna,
                $nomor_identitas,
                $kelas
            );

            if (mysqli_stmt_execute($stmt)) {

                $id_baru = mysqli_insert_id($koneksi);

                session_regenerate_id(true);

                $_SESSION['id_user'] = $id_baru;
                $_SESSION['nama'] = $nama;
                $_SESSION['role'] = 'peminjam';

                header("Location: dashboard.php");
                exit;

            } else {
                $pesan = "Registrasi gagal. Silakan coba lagi.";
            }

            mysqli_stmt_close($stmt);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar | LIBRARIA</title>
    <link rel="stylesheet" href="assets/css/auth.css">
</head>
<body>

<div class="auth-shell register-shell">

    <section class="auth-visual">

        <div class="brand">
            <div class="brand-mark">📖</div>
            <div>
                <h1>LIBRARIA</h1>
                <p>Perpustakaan Digital</p>
            </div>
        </div>

        <div class="visual-image">
            <img src="assets/img2/ilustrasi-perpus.png"
                 alt="Ilustrasi orang sedang membaca buku">
        </div>

        <p class="visual-quote">
            Satu buku, sejuta pengetahuan.<br>
            Mulai perjalanan membacamu.
        </p>

    </section>

    <section class="auth-panel register-panel">

        <div class="auth-form-wrap">

            <p class="eyebrow">GABUNG BERSAMA KAMI</p>

            <h2>Daftar Akun</h2>

            <p class="form-subtitle">
                Buat akun untuk mulai meminjam buku
            </p>

            <?php if ($pesan != ''): ?>
                <div class="alert">
                    <?= htmlspecialchars($pesan); ?>
                </div>
            <?php endif; ?>

            <form method="POST">

                <label>Nama Lengkap</label>
                <div class="input-wrap">
                    <span>♙</span>
                    <input
                        type="text"
                        name="nama"
                        placeholder="Masukkan nama lengkap"
                        value="<?= htmlspecialchars($_POST['nama'] ?? ''); ?>"
                        required
                    >
                </div>

                <label>Username</label>
                <div class="input-wrap">
                    <span>@</span>
                    <input
                        type="text"
                        name="username"
                        placeholder="Buat username"
                        value="<?= htmlspecialchars($_POST['username'] ?? ''); ?>"
                        required
                    >
                </div>

                <label>Jenis Pengguna</label>
                <div class="input-wrap">
                    <span>▤</span>
                    <select
                        name="jenis_pengguna"
                        id="jenis_pengguna"
                        onchange="aturIdentitas()"
                        required
                    >
                        <option value="">Pilih jenis pengguna</option>
                        <option value="siswa">Siswa</option>
                        <option value="guru">Guru</option>
                        <option value="karyawan">Karyawan</option>
                    </select>
                </div>

                <label id="label-identitas">NISN / NIP</label>
                <div class="input-wrap">
                    <span>№</span>
                    <input
                        type="text"
                        name="nomor_identitas"
                        id="nomor_identitas"
                        placeholder="Masukkan NISN atau NIP"
                        required
                    >
                </div>

                <div id="kelas-group">
                    <label>Kelas</label>
                    <div class="input-wrap">
                        <span>⌂</span>
                        <input
                            type="text"
                            name="kelas"
                            id="kelas"
                            placeholder="Contoh: XI PPLG 2"
                        >
                    </div>
                </div>

                <label>Password</label>
                <div class="input-wrap">
                    <span>♙</span>
                    <input
                        type="password"
                        name="password"
                        id="password"
                        placeholder="Minimal 6 karakter"
                        required
                    >

                    <button
                        type="button"
                        class="show-password"
                        onclick="togglePassword()"
                    >◉</button>
                </div>

                <button type="submit" name="daftar" class="primary-btn">
                    Daftar Sekarang <span>→</span>
                </button>

            </form>

            <div class="auth-switch">
                <span>Sudah punya akun?</span>
                <a href="login.php">Login di sini →</a>
            </div>

        </div>

        <p class="copyright">LIBRARIA © 2026</p>

    </section>

</div>

<script>
function togglePassword() {
    const password = document.getElementById("password");

    password.type =
        password.type === "password" ? "text" : "password";
}

function aturIdentitas() {

    const jenis = document.getElementById("jenis_pengguna").value;
    const label = document.getElementById("label-identitas");
    const input = document.getElementById("nomor_identitas");
    const kelasGroup = document.getElementById("kelas-group");
    const kelas = document.getElementById("kelas");

    if (jenis === "siswa") {

        label.textContent = "NISN";
        input.placeholder = "Masukkan 10 digit NISN";

        kelasGroup.style.display = "block";
        kelas.required = true;

    } else if (jenis === "guru" || jenis === "karyawan") {

        label.textContent = "NIP";
        input.placeholder = "Masukkan 18 digit NIP";

        kelasGroup.style.display = "none";
        kelas.required = false;

    } else {

        label.textContent = "NISN / NIP";
        input.placeholder = "Masukkan NISN atau NIP";

        kelasGroup.style.display = "block";
        kelas.required = false;
    }
}
</script>

</body>
</html>
<?php
session_start();
include 'koneksi.php';

if (isset($_SESSION['id_user'])) {
    header("Location: dashboard.php");
    exit;
}

$pesan = "";

if (isset($_POST['login'])) {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? '';

    if ($username === '' || $password === '' || !in_array($role, ['admin', 'peminjam'], true)) {
        $pesan = "Lengkapi semua data login.";
    } else {
        $stmt = mysqli_prepare(
            $koneksi,
            "SELECT id_user, nama, password, role FROM users WHERE username = ? AND role = ? LIMIT 1"
        );

        mysqli_stmt_bind_param($stmt, "ss", $username, $role);
        mysqli_stmt_execute($stmt);

        $hasil = mysqli_stmt_get_result($stmt);
        $user = mysqli_fetch_assoc($hasil);
        mysqli_stmt_close($stmt);

        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true);

            $_SESSION['id_user'] = $user['id_user'];
            $_SESSION['nama'] = $user['nama'];
            $_SESSION['role'] = $user['role'];

            header("Location: dashboard.php");
            exit;
        } else {
            $pesan = "Username, password, atau jenis akun salah.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | LIBRARIA</title>
    <link rel="stylesheet" href="assets/css/auth.css">
</head>
<body>

<div class="auth-shell">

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
            Membaca hari ini,<br>
            untuk masa depan yang lebih baik.
        </p>

    </section>

    <section class="auth-panel">

        <div class="auth-form-wrap">

            <p class="eyebrow">SELAMAT DATANG KEMBALI</p>

            <h2>Login</h2>

            <p class="form-subtitle">
                Masuk ke akun LIBRARIA kamu
            </p>

            <?php if ($pesan != ''): ?>
                <div class="alert">
                    <?= htmlspecialchars($pesan); ?>
                </div>
            <?php endif; ?>

            <form method="POST">

                <label>Username</label>
                <div class="input-wrap">
                    <span>♙</span>
                    <input
                        type="text"
                        name="username"
                        placeholder="Masukkan username"
                        required
                    >
                </div>

                <label>Password</label>
                <div class="input-wrap">
                    <span>♙</span>
                    <input
                        type="password"
                        name="password"
                        id="password"
                        placeholder="Masukkan password"
                        required
                    >

                    <button
                        type="button"
                        class="show-password"
                        onclick="togglePassword()"
                    >◉</button>
                </div>

                <label>Masuk sebagai</label>
                <div class="input-wrap">
                    <span>▤</span>
                    <select name="role" required>
                        <option value="">Pilih jenis akun</option>
                        <option value="peminjam">Peminjam</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>

                <button type="submit" name="login" class="primary-btn">
                    Login <span>→</span>
                </button>

            </form>

            <div class="auth-switch">
                <span>Belum punya akun?</span>
                <a href="register.php">Daftar Sekarang →</a>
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
</script>

</body>
</html>
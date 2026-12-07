<?php
session_start();
include 'koneksi.php';

$pesan = "";

if (isset($_POST['login'])) {

    $username = $_POST['username'];
    $password = $_POST['password'];
    $role = $_POST['role'];

    $query = mysqli_query($koneksi,
        "SELECT * FROM users
         WHERE username='$username'
         AND role='$role'");

    $data = mysqli_fetch_assoc($query);

    if ($data && password_verify($password, $data['password'])) {

        $_SESSION['id_user'] = $data['id_user'];
        $_SESSION['nama'] = $data['nama'];
        $_SESSION['role'] = $data['role'];

        header("Location: dashboard.php");
        exit;

    } else {
        $pesan = "Username atau password salah!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/style.css">
    <title>Login LIBRARIA</title>
</head>
<body>

<h2>LOGIN LIBRARIA</h2>

<?php echo $pesan; ?>

<form method="POST">

    <label>Username</label><br>
    <input type="text" name="username" required><br><br>

    <label>Password</label><br>
    <input type="password" name="password" required><br><br>

    <label>Masuk sebagai</label><br>
    <select name="role" required>
        <option value="admin">Admin</option>
        <option value="peminjam">Peminjam</option>
    </select><br><br>

    <button type="submit" name="login">Login</button>

</form>

    <script src="assets/js/app.js"></script>
</body>
</html>

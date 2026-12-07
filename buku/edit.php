<?php
session_start();
include '../koneksi.php';

// Cek login dan role admin
if (!isset($_SESSION['id_user']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

// Validasi ID buku
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    die("ID buku tidak valid!");
}

// Ambil data buku
$stmt = mysqli_prepare($koneksi, "SELECT * FROM buku WHERE id_buku = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$data) {
    die("Data buku tidak ditemukan!");
}

$pesan = "";

// Folder penyimpanan cover
$folder = "../assets/img/buku/";

if (!is_dir($folder)) {
    mkdir($folder, 0775, true);
}

// Proses update
if (isset($_POST['update'])) {

    $kode_buku = trim($_POST['kode_buku']);
    $judul = trim($_POST['judul']);
    $penulis = trim($_POST['penulis']);
    $penerbit = trim($_POST['penerbit']);
    $tahun = $_POST['tahun_terbit'] !== ''
        ? $_POST['tahun_terbit'] : null;
    $kategori = trim($_POST['kategori']);
    $stok = $_POST['stok'];

    $kode_lama = $data['kode_buku'];

    // Validasi data
    if (!preg_match('/^[a-zA-Z0-9_-]+$/', $kode_buku)) {
        $pesan = "Kode buku hanya boleh berisi huruf, angka, garis bawah, dan strip.";
    } elseif (!filter_var($stok, FILTER_VALIDATE_INT) && $stok !== "0") {
        $pesan = "Stok harus berupa angka bulat.";
    } elseif ((int)$stok < 0) {
        $pesan = "Stok tidak boleh kurang dari 0.";
    } elseif ($tahun !== null && (
        !filter_var($tahun, FILTER_VALIDATE_INT) ||
        $tahun < 1901 || $tahun > 2155
    )) {
        $pesan = "Tahun terbit tidak valid.";
    } elseif ($kode_buku == "" || $judul == "" || $penulis == "") {
        $pesan = "Kode, judul, dan penulis wajib diisi.";
    }

    // Validasi cover baru jika dipilih
    $cover_baru = false;

    if ($pesan == "" && isset($_FILES['cover']) &&
        $_FILES['cover']['error'] != UPLOAD_ERR_NO_FILE) {

        if ($_FILES['cover']['error'] !== UPLOAD_ERR_OK) {
            $pesan = "Gagal mengunggah cover.";
        } elseif ($_FILES['cover']['size'] > 3 * 1024 * 1024) {
            $pesan = "Ukuran cover maksimal 3 MB.";
        } else {

            $info = getimagesize($_FILES['cover']['tmp_name']);

            if (!$info || $info['mime'] != 'image/jpeg') {
                $pesan = "Cover harus berupa gambar JPG atau JPEG.";
            } else {
                $cover_baru = true;
            }
        }
    }

    if ($pesan == "") {

        $nama_file = $kode_buku . ".jpg";
        $lokasi_baru = $folder . $nama_file;
        $lokasi_lama = $folder . $kode_lama . ".jpg";

        // Simpan cover baru terlebih dahulu
        if ($cover_baru) {

            if (!move_uploaded_file(
                $_FILES['cover']['tmp_name'],
                $lokasi_baru
            )) {
                $pesan = "Cover gagal disimpan. Periksa folder penyimpanan.";
            }
        }

        if ($pesan == "") {

            $query = "UPDATE buku SET
                kode_buku = ?,
                judul = ?,
                penulis = ?,
                penerbit = ?,
                tahun_terbit = ?,
                kategori = ?,
                stok = ?
                WHERE id_buku = ?";

            $stmt = mysqli_prepare($koneksi, $query);

            mysqli_stmt_bind_param(
                $stmt,
                "ssssssii",
                $kode_buku,
                $judul,
                $penulis,
                $penerbit,
                $tahun,
                $kategori,
                $stok,
                $id
            );

            if (mysqli_stmt_execute($stmt)) {

                mysqli_stmt_close($stmt);

                // Jika kode buku berubah, pindahkan nama file cover lama
                if (!$cover_baru && $kode_lama != $kode_buku &&
                    file_exists($lokasi_lama)) {

                    rename($lokasi_lama, $lokasi_baru);
                }

                echo "<script>
                    alert('Data buku berhasil diperbarui!');
                    window.location='index.php';
                </script>";
                exit;

            } else {

                if (mysqli_errno($koneksi) == 1062) {
                    $pesan = "Kode buku sudah digunakan. Gunakan kode lain.";
                } else {
                    $pesan = "Gagal mengubah data buku: " .
                        mysqli_error($koneksi);
                }

                mysqli_stmt_close($stmt);
            }
        }
    }

    // Perbarui data yang ditampilkan jika ada kesalahan
    $data['kode_buku'] = $kode_buku;
    $data['judul'] = $judul;
    $data['penulis'] = $penulis;
    $data['penerbit'] = $penerbit;
    $data['tahun_terbit'] = $tahun;
    $data['kategori'] = $kategori;
    $data['stok'] = $stok;
}

$cover_sekarang = "../assets/img/buku/" .
    rawurlencode($data['kode_buku']) . ".jpg";
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Edit Buku | LIBRARIA</title>

<link rel="stylesheet" href="../assets/css/style.css">

<style>
* {
    box-sizing: border-box;
}

body {
    margin: 0;
    padding: 30px 15px;
    background: #F3F0E7;
    font-family: Arial, sans-serif;
    color: #263D32;
}

.container {
    max-width: 700px;
    margin: 20px auto;
    background: white;
    padding: 35px;
    border-radius: 18px;
    box-shadow: 0 8px 25px rgba(38,61,50,.08);
}

h1 {
    color: #263D32;
    margin-top: 0;
    margin-bottom: 8px;
}

.subtitle {
    color: #849084;
    margin-bottom: 25px;
    font-size: 14px;
}

label {
    display: block;
    font-weight: bold;
    font-size: 13px;
    margin: 17px 0 8px;
}

input {
    width: 100%;
    padding: 12px;
    border: 1px solid #DCE4D9;
    border-radius: 9px;
    font-size: 14px;
    outline: none;
}

input:focus {
    border-color: #54745C;
}

.cover-area {
    background: #F3F0E7;
    border-radius: 13px;
    padding: 18px;
    margin-top: 10px;
}

.cover-preview {
    width: 140px;
    height: 180px;
    object-fit: cover;
    border-radius: 9px;
    border: 1px solid #DCE4D9;
    background: white;
    display: block;
    margin-bottom: 15px;
}

.cover-placeholder {
    width: 140px;
    height: 180px;
    background: #E1E9DE;
    border-radius: 9px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 45px;
    margin-bottom: 15px;
}

.note {
    color: #718071;
    font-size: 12px;
    line-height: 1.6;
    margin-top: 8px;
}

.error {
    background: #FCE8E5;
    color: #A33C30;
    padding: 12px;
    border-radius: 9px;
    font-size: 13px;
}

.actions {
    display: flex;
    gap: 12px;
    margin-top: 28px;
}

button {
    background: #54745C;
    color: white;
    border: none;
    padding: 13px 22px;
    border-radius: 9px;
    cursor: pointer;
    font-weight: bold;
}

button:hover {
    background: #263D32;
}

.back {
    display: inline-flex;
    align-items: center;
    padding: 13px 20px;
    border-radius: 9px;
    text-decoration: none;
    color: #263D32;
    background: #E9EFE6;
    font-weight: bold;
    font-size: 13px;
}

@media(max-width: 500px) {
    .container {
        padding: 22px;
    }

    .actions {
        flex-direction: column;
    }

    button, .back {
        justify-content: center;
        text-align: center;
    }
}
</style>
</head>

<body>

<div class="container">

    <h1>Edit Data Buku</h1>
    <p class="subtitle">Perbarui informasi dan cover koleksi buku LIBRARIA.</p>

    <?php if ($pesan != "") { ?>
        <div class="error">
            <?= htmlspecialchars($pesan); ?>
        </div>
    <?php } ?>

    <form method="POST" enctype="multipart/form-data">

        <label>Kode Buku</label>
        <input type="text" name="kode_buku"
        value="<?= htmlspecialchars($data['kode_buku']); ?>" required>

        <label>Judul Buku</label>
        <input type="text" name="judul"
        value="<?= htmlspecialchars($data['judul']); ?>" required>

        <label>Penulis</label>
        <input type="text" name="penulis"
        value="<?= htmlspecialchars($data['penulis']); ?>" required>

        <label>Penerbit</label>
        <input type="text" name="penerbit"
        value="<?= htmlspecialchars($data['penerbit'] ?? ''); ?>">

        <label>Tahun Terbit</label>
        <input type="number" name="tahun_terbit"
        value="<?= htmlspecialchars($data['tahun_terbit'] ?? ''); ?>"
        min="1901" max="2155">

        <label>Kategori</label>
        <input type="text" name="kategori"
        value="<?= htmlspecialchars($data['kategori'] ?? ''); ?>">

        <label>Stok</label>
        <input type="number" name="stok"
        value="<?= htmlspecialchars($data['stok']); ?>" min="0" required>

        <label>Cover Buku Saat Ini</label>

        <div class="cover-area">

            <img
                src="<?= htmlspecialchars($cover_sekarang); ?>"
                class="cover-preview"
                alt="Cover buku"
                onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
            >

            <div class="cover-placeholder" style="display:none;">
                📚
            </div>

            <label>Ganti Cover Buku</label>

            <input type="file" name="cover" accept=".jpg,.jpeg,image/jpeg">

            <p class="note">
                Pilih gambar JPG atau JPEG. Maksimal ukuran 3 MB.
                Kosongkan jika tidak ingin mengganti cover.
            </p>

        </div>

        <div class="actions">
            <button type="submit" name="update">
                Simpan Perubahan
            </button>

            <a href="index.php" class="back">
                Kembali
            </a>
        </div>

    </form>

</div>

<script src="../assets/js/app.js"></script>

</body>
</html>

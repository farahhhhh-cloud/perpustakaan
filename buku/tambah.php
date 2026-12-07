<?php
session_start();
include '../koneksi.php';

// Cek login dan role admin
if (!isset($_SESSION['id_user']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

$pesan = "";

if (isset($_POST['simpan'])) {

    $kode_buku = trim($_POST['kode_buku']);
    $judul = trim($_POST['judul']);
    $penulis = trim($_POST['penulis']);
    $penerbit = trim($_POST['penerbit']);
    $tahun = $_POST['tahun_terbit'] !== '' ? $_POST['tahun_terbit'] : null;
    $kategori = trim($_POST['kategori']);
    $stok = $_POST['stok'];

    // Validasi kode buku untuk nama file cover
    if (!preg_match('/^[a-zA-Z0-9_-]+$/', $kode_buku)) {
        $pesan = "Kode buku hanya boleh berisi huruf, angka, - dan _.";

    } elseif (!filter_var($stok, FILTER_VALIDATE_INT) && $stok !== "0") {
        $pesan = "Stok harus berupa angka bulat.";

    } elseif ((int)$stok < 0) {
        $pesan = "Stok tidak boleh kurang dari 0.";

    } elseif ($tahun !== null && (
        !filter_var($tahun, FILTER_VALIDATE_INT) ||
        $tahun < 1901 || $tahun > 2155
    )) {
        $pesan = "Tahun terbit tidak valid.";

    } else {

        $folder = '../assets/img/buku/';
        $nama_file = $kode_buku . '.jpg';
        $cover_siap = false;

        // Jika admin mengunggah cover
        if (isset($_FILES['cover']) && $_FILES['cover']['error'] != UPLOAD_ERR_NO_FILE) {

            if ($_FILES['cover']['error'] !== UPLOAD_ERR_OK) {
                $pesan = "Upload cover gagal.";

            } elseif ($_FILES['cover']['size'] > 3 * 1024 * 1024) {
                $pesan = "Ukuran cover maksimal 3 MB.";

            } else {
                $info = @getimagesize($_FILES['cover']['tmp_name']);

                if (
                    $info === false ||
                    $info['mime'] !== 'image/jpeg'
                ) {
                    $pesan = "Cover harus berupa gambar JPG/JPEG.";

                } else {
                    if (!is_dir($folder)) {
                        mkdir($folder, 0775, true);
                    }

                    $cover_siap = true;
                }
            }
        }

        if ($pesan == "") {

            $query = "INSERT INTO buku
            (kode_buku, judul, penulis, penerbit, tahun_terbit, kategori, stok)
            VALUES (?, ?, ?, ?, ?, ?, ?)";

            $stmt = mysqli_prepare($koneksi, $query);

            mysqli_stmt_bind_param(
                $stmt,
                "ssssssi",
                $kode_buku,
                $judul,
                $penulis,
                $penerbit,
                $tahun,
                $kategori,
                $stok
            );

            if (mysqli_stmt_execute($stmt)) {

                // Simpan cover setelah data buku berhasil masuk
                if ($cover_siap) {
                    if (!move_uploaded_file(
                        $_FILES['cover']['tmp_name'],
                        $folder . $nama_file
                    )) {
                        $pesan = "Buku berhasil ditambahkan, tetapi cover gagal disimpan.";
                    }
                }

                if ($pesan == "") {
                    echo "<script>
                        alert('Data buku berhasil ditambahkan!');
                        window.location='index.php';
                    </script>";
                    exit;
                }

            } else {
                $pesan = "Gagal menambahkan buku. Pastikan kode buku belum digunakan.";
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
    <title>Tambah Buku - LIBRARIA</title>
    <link rel="stylesheet" href="../assets/css/style.css">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 30px 15px;
            font-family: Arial, sans-serif;
            background: #F3F0E7;
            color: #263D32;
        }

        .container {
            max-width: 650px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(38,61,50,0.08);
        }

        h1 {
            color: #263D32;
            margin-top: 0;
        }

        .deskripsi {
            color: #777;
            margin-bottom: 25px;
        }

        label {
            display: block;
            margin-bottom: 7px;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #D9E1D7;
            border-radius: 8px;
            margin-bottom: 18px;
            font-size: 14px;
        }

        input:focus {
            outline: none;
            border-color: #54745C;
        }

        input[type="file"] {
            background: #F3F0E7;
        }

        .pesan {
            background: #FCE8E6;
            color: #B42318;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 18px;
        }

        .petunjuk {
            color: #777;
            font-size: 12px;
            margin-top: -12px;
            margin-bottom: 18px;
        }

        .tombol {
            display: inline-block;
            background: #54745C;
            color: white;
            border: none;
            padding: 13px 20px;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
            font-weight: bold;
        }

        .tombol:hover {
            background: #263D32;
        }

        .kembali {
            display: inline-block;
            margin-left: 10px;
            color: #54745C;
            text-decoration: none;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Tambah Buku</h1>
    <p class="deskripsi">Tambahkan koleksi buku baru ke LIBRARIA.</p>

    <?php if ($pesan != "") { ?>
        <div class="pesan">
            <?= htmlspecialchars($pesan); ?>
        </div>
    <?php } ?>

    <form method="POST" enctype="multipart/form-data">

        <label>Kode Buku</label>
        <input type="text" name="kode_buku"
            placeholder="Contoh: BK001" required>

        <label>Judul Buku</label>
        <input type="text" name="judul" required>

        <label>Penulis</label>
        <input type="text" name="penulis" required>

        <label>Penerbit</label>
        <input type="text" name="penerbit">

        <label>Tahun Terbit</label>
        <input type="number" name="tahun_terbit"
            min="1901" max="2155">

        <label>Kategori</label>
        <input type="text" name="kategori">

        <label>Stok</label>
        <input type="number" name="stok" min="0" required>

        <label>Cover Buku</label>
        <input type="file" name="cover"
            accept=".jpg,.jpeg,image/jpeg">

        <p class="petunjuk">
            Format JPG/JPEG, maksimal 3 MB. Boleh dikosongkan.
        </p>

        <button type="submit" name="simpan" class="tombol">
            Simpan Buku
        </button>

        <a href="index.php" class="kembali">Kembali</a>

    </form>

</div>

<script src="../assets/js/app.js"></script>
</body>
</html>

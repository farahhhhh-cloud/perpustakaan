<?php
session_start();
include '../koneksi.php';

// Cek login dan role peminjam
if (!isset($_SESSION['id_user']) || $_SESSION['role'] != 'peminjam') {
    header("Location: ../login.php");
    exit;
}

// Ambil semua data buku
$query = mysqli_query($koneksi, "
    SELECT * FROM buku
    ORDER BY judul ASC
");

// Fungsi mengambil cover berdasarkan kode buku
function ambilCover($data) {
    $kode = trim($data['kode_buku']);
    $namaFile = $kode . '.jpg';

    // Lokasi file sebenarnya
    $lokasiFile = __DIR__ . '/../assets/img/buku/' . $namaFile;

    // Alamat gambar untuk browser
    $urlFile = '../assets/img/buku/' . rawurlencode($namaFile);

    if (file_exists($lokasiFile)) {
        return $urlFile;
    }

    return '';
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Buku - LIBRARIA</title>

    <link rel="stylesheet" href="../assets/css/style.css">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 30px;
            font-family: Arial, sans-serif;
            background: #F3F0E7;
            color: #263D32;
        }

        .container {
            max-width: 1200px;
            margin: auto;
        }

        .header {
            background: #263D32;
            color: white;
            padding: 30px;
            border-radius: 16px;
            margin-bottom: 25px;
        }

        .header h1 {
            margin: 0 0 10px;
            font-size: 28px;
        }

        .header p {
            margin: 0;
            color: #E5EDE3;
            line-height: 1.6;
        }

        .kembali {
            display: inline-block;
            color: #54745C;
            text-decoration: none;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .kembali:hover {
            color: #263D32;
        }

        .judul-section {
            margin: 25px 0 8px;
        }

        .deskripsi {
            color: #777;
            margin-bottom: 22px;
        }

        .grid-buku {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 22px;
        }

        .card-buku {
            background: white;
            border-radius: 14px;
            overflow: hidden;
            border: 1px solid #E5E9E2;
            box-shadow: 0 4px 12px rgba(38, 61, 50, 0.07);
            transition: 0.2s;
        }

        .card-buku:hover {
            transform: translateY(-4px);
            box-shadow: 0 7px 18px rgba(38, 61, 50, 0.13);
        }

        .cover {
            height: 230px;
            background: #E8EDE5;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .cover img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            display: block;
        }

        .cover-placeholder {
            font-size: 65px;
            color: #54745C;
        }

        .isi-buku {
            padding: 17px;
        }

        .isi-buku h3 {
            margin: 0 0 9px;
            color: #263D32;
            font-size: 17px;
            min-height: 40px;
        }

        .penulis {
            color: #777;
            font-size: 14px;
            margin-bottom: 12px;
        }

        .kategori {
            display: inline-block;
            background: #E8EDE5;
            color: #54745C;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 12px;
            margin-bottom: 12px;
        }

        .stok {
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 15px;
        }

        .tersedia {
            color: #54745C;
        }

        .habis {
            color: #C0392B;
        }

        .pilih {
            display: flex;
            align-items: center;
            gap: 9px;
            padding-top: 12px;
            border-top: 1px solid #E5E9E2;
            cursor: pointer;
            font-weight: bold;
            font-size: 14px;
        }

        .pilih input {
            accent-color: #54745C;
            width: 17px;
            height: 17px;
            cursor: pointer;
        }

        .tombol {
            background: #54745C;
            color: white;
            border: none;
            padding: 14px 23px;
            border-radius: 9px;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 28px;
            transition: 0.2s;
        }

        .tombol:hover {
            background: #263D32;
        }

        .kosong {
            background: white;
            padding: 40px;
            text-align: center;
            border-radius: 12px;
            color: #777;
        }

        @media (max-width: 600px) {
            body {
                padding: 15px;
            }

            .header {
                padding: 22px;
            }

            .grid-buku {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 12px;
            }

            .cover {
                height: 170px;
            }

            .isi-buku {
                padding: 12px;
            }

            .isi-buku h3 {
                font-size: 15px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <a class="kembali" href="../dashboard.php">
        &larr; Kembali ke Dashboard
    </a>

    <div class="header">
        <h1>Katalog Buku LIBRARIA</h1>
        <p>
            Halo, <?= htmlspecialchars($_SESSION['nama']); ?>!
            Temukan buku favoritmu dan mulai membaca.
        </p>
    </div>

    <h2 class="judul-section">Jelajahi Koleksi Buku</h2>

    <p class="deskripsi">
        Pilih satu atau beberapa buku yang ingin kamu pinjam.
    </p>

    <form action="form_pinjam.php" method="POST">

        <?php if ($query && mysqli_num_rows($query) > 0) { ?>

            <div class="grid-buku">

                <?php while ($data = mysqli_fetch_assoc($query)) { ?>

                    <div class="card-buku">

                        <div class="cover">

                            <?php $cover = ambilCover($data); ?>

                            <?php if ($cover != '') { ?>

                                <img
                                    src="<?= htmlspecialchars($cover); ?>"
                                    alt="Cover <?= htmlspecialchars($data['judul']); ?>"
                                >

                            <?php } else { ?>

                                <div class="cover-placeholder">
                                    📚
                                </div>

                            <?php } ?>

                        </div>

                        <div class="isi-buku">

                            <h3>
                                <?= htmlspecialchars($data['judul']); ?>
                            </h3>

                            <div class="penulis">
                                Penulis:
                                <?= htmlspecialchars($data['penulis']); ?>
                            </div>

                            <div class="kategori">
                                <?= htmlspecialchars($data['kategori']); ?>
                            </div>

                            <div class="stok">

                                <?php if ($data['stok'] > 0) { ?>

                                    <span class="tersedia">
                                        <?= (int)$data['stok']; ?> buku tersedia
                                    </span>

                                <?php } else { ?>

                                    <span class="habis">
                                        Stok habis
                                    </span>

                                <?php } ?>

                            </div>

                            <?php if ($data['stok'] > 0) { ?>

                                <label class="pilih">

                                    <input
                                        type="checkbox"
                                        name="buku[]"
                                        value="<?= (int)$data['id_buku']; ?>"
                                    >

                                    Pilih Buku

                                </label>

                            <?php } else { ?>

                                <div class="pilih habis">
                                    Tidak tersedia
                                </div>

                            <?php } ?>

                        </div>

                    </div>

                <?php } ?>

            </div>

            <button type="submit" class="tombol">
                Lanjutkan Peminjaman &rarr;
            </button>

        <?php } else { ?>

            <div class="kosong">
                <h3>Belum Ada Buku</h3>
                <p>Koleksi buku perpustakaan belum tersedia.</p>
            </div>

        <?php } ?>

    </form>

</div>

<script src="../assets/js/app.js"></script>

</body>
</html>

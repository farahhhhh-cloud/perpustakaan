<?php
session_start();
include '../koneksi.php';

// Hanya admin yang boleh menambahkan peminjaman
if (!isset($_SESSION['id_user']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

$pesan = "";

if (isset($_POST['simpan'])) {

    $id_user = (int) $_POST['id_user'];
    $tanggal_pinjam = $_POST['tanggal_pinjam'];
    $tanggal_kembali = $_POST['tanggal_kembali'];

    $id_buku = $_POST['id_buku'] ?? [];
    $jumlah = $_POST['jumlah'] ?? [];

    // Periksa tanggal
    if ($tanggal_kembali < $tanggal_pinjam) {
        $pesan = "Tanggal pengembalian tidak boleh sebelum tanggal peminjaman!";
    } else {

        // Periksa anggota
        $cek_user = mysqli_prepare(
            $koneksi,
            "SELECT id_user FROM users
             WHERE id_user = ? AND role = 'peminjam'"
        );

        mysqli_stmt_bind_param($cek_user, "i", $id_user);
        mysqli_stmt_execute($cek_user);
        $hasil_user = mysqli_stmt_get_result($cek_user);

        if (mysqli_num_rows($hasil_user) == 0) {
            $pesan = "Anggota tidak ditemukan!";
        } else {

            // Kumpulkan buku yang dipilih
            $daftar_buku = [];
            $buku_terpilih = [];
            $valid = true;

            for ($i = 0; $i < count($id_buku); $i++) {

                $id = (int) $id_buku[$i];
                $qty = (int) $jumlah[$i];

                if ($id == 0) {
                    continue;
                }

                if ($qty <= 0) {
                    $pesan = "Jumlah buku harus lebih dari 0!";
                    $valid = false;
                    break;
                }

                if (in_array($id, $buku_terpilih)) {
                    $pesan = "Buku yang sama tidak boleh dipilih dua kali!";
                    $valid = false;
                    break;
                }

                $buku_terpilih[] = $id;
                $daftar_buku[] = [
                    "id_buku" => $id,
                    "jumlah" => $qty
                ];
            }

            if (count($daftar_buku) == 0) {
                $pesan = "Pilih minimal satu buku!";
                $valid = false;
            }

            if ($valid) {

                mysqli_begin_transaction($koneksi);

                try {

                    // Periksa stok setiap buku
                    foreach ($daftar_buku as $item) {

                        $cek_buku = mysqli_prepare(
                            $koneksi,
                            "SELECT judul, stok FROM buku
                             WHERE id_buku = ? FOR UPDATE"
                        );

                        mysqli_stmt_bind_param(
                            $cek_buku,
                            "i",
                            $item['id_buku']
                        );

                        mysqli_stmt_execute($cek_buku);
                        $hasil_buku = mysqli_stmt_get_result($cek_buku);
                        $data_buku = mysqli_fetch_assoc($hasil_buku);

                        if (!$data_buku) {
                            throw new Exception("Buku tidak ditemukan!");
                        }

                        if ($data_buku['stok'] < $item['jumlah']) {
                            throw new Exception(
                                "Stok buku " . $data_buku['judul'] .
                                " tidak mencukupi!"
                            );
                        }
                    }

                    // Simpan transaksi peminjaman
                    $simpan_pinjam = mysqli_prepare(
                        $koneksi,
                        "INSERT INTO peminjaman
                         (id_user, tanggal_pinjam, tanggal_kembali, status)
                         VALUES (?, ?, ?, 'Dipinjam')"
                    );

                    mysqli_stmt_bind_param(
                        $simpan_pinjam,
                        "iss",
                        $id_user,
                        $tanggal_pinjam,
                        $tanggal_kembali
                    );

                    if (!mysqli_stmt_execute($simpan_pinjam)) {
                        throw new Exception("Gagal menyimpan peminjaman!");
                    }

                    $id_peminjaman = mysqli_insert_id($koneksi);

                    // Simpan detail dan kurangi stok
                    foreach ($daftar_buku as $item) {

                        $simpan_detail = mysqli_prepare(
                            $koneksi,
                            "INSERT INTO detail_peminjaman
                             (id_peminjaman, id_buku, jumlah)
                             VALUES (?, ?, ?)"
                        );

                        mysqli_stmt_bind_param(
                            $simpan_detail,
                            "iii",
                            $id_peminjaman,
                            $item['id_buku'],
                            $item['jumlah']
                        );

                        if (!mysqli_stmt_execute($simpan_detail)) {
                            throw new Exception("Gagal menyimpan detail buku!");
                        }

                        $kurangi_stok = mysqli_prepare(
                            $koneksi,
                            "UPDATE buku
                             SET stok = stok - ?
                             WHERE id_buku = ?"
                        );

                        mysqli_stmt_bind_param(
                            $kurangi_stok,
                            "ii",
                            $item['jumlah'],
                            $item['id_buku']
                        );

                        if (!mysqli_stmt_execute($kurangi_stok)) {
                            throw new Exception("Gagal memperbarui stok!");
                        }
                    }

                    mysqli_commit($koneksi);

                    echo "<script>
                        alert('Peminjaman berhasil disimpan!');
                        window.location='index.php';
                    </script>";
                    exit;

                } catch (Exception $e) {

                    mysqli_rollback($koneksi);
                    $pesan = $e->getMessage();
                }
            }
        }
    }
}

// Ambil data anggota
$anggota = mysqli_query(
    $koneksi,
    "SELECT id_user, nama, jenis_pengguna, nomor_identitas
     FROM users
     WHERE role = 'peminjam'
     ORDER BY nama ASC"
);

// Ambil data buku
$buku = mysqli_query(
    $koneksi,
    "SELECT id_buku, judul, stok
     FROM buku
     WHERE stok > 0
     ORDER BY judul ASC"
);
?>

<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/css/style.css">
    <title>Tambah Peminjaman</title>

    <style>
        body {
            font-family: Arial;
            background: #f4f6f9;
            padding: 25px;
        }

        .container {
            background: white;
            max-width: 750px;
            margin: auto;
            padding: 25px;
            border-radius: 10px;
        }

        h2 {
            color: #263b59;
        }

        label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
        }

        select, input {
            width: 100%;
            padding: 10px;
            margin-top: 7px;
            box-sizing: border-box;
        }

        .buku {
            display: flex;
            gap: 10px;
            margin-top: 10px;
        }

        .buku select {
            flex: 3;
        }

        .buku input {
            flex: 1;
        }

        button {
            background: #263b59;
            color: white;
            border: none;
            padding: 12px 20px;
            margin-top: 20px;
            cursor: pointer;
            border-radius: 5px;
        }

        .pesan {
            color: red;
            margin-top: 15px;
        }

        a {
            color: #263b59;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Tambah Peminjaman Buku</h2>

    <p><a href="index.php">Kembali ke Data Peminjaman</a></p>

    <?php if ($pesan != "") { ?>
        <p class="pesan">
            <?= htmlspecialchars($pesan); ?>
        </p>
    <?php } ?>

    <form method="POST">

        <label>Nama Peminjam</label>

        <select name="id_user" required>
            <option value="">-- Pilih Anggota --</option>

            <?php while ($a = mysqli_fetch_assoc($anggota)) { ?>
                <option value="<?= $a['id_user']; ?>">
                    <?= htmlspecialchars($a['nama']); ?>
                    - <?= htmlspecialchars($a['jenis_pengguna']); ?>
                    (<?= htmlspecialchars($a['nomor_identitas']); ?>)
                </option>
            <?php } ?>

        </select>

        <label>Tanggal Pinjam</label>
        <input
            type="date"
            name="tanggal_pinjam"
            value="<?= date('Y-m-d'); ?>"
            required
        >

        <label>Tanggal Pengembalian</label>
        <input
            type="date"
            name="tanggal_kembali"
            value="<?= date('Y-m-d', strtotime('+7 days')); ?>"
            required
        >

        <hr>

        <h3>Pilih Buku</h3>
        <p>Silakan pilih beberapa judul buku sekaligus.</p>

        <?php for ($i = 0; $i < 5; $i++) { ?>

            <div class="buku">

                <select name="id_buku[]">
                    <option value="">-- Pilih Buku --</option>

                    <?php
                    mysqli_data_seek($buku, 0);

                    while ($b = mysqli_fetch_assoc($buku)) {
                    ?>
                        <option value="<?= $b['id_buku']; ?>">
                            <?= htmlspecialchars($b['judul']); ?>
                            (Stok: <?= $b['stok']; ?>)
                        </option>
                    <?php } ?>

                </select>

                <input
                    type="number"
                    name="jumlah[]"
                    min="1"
                    placeholder="Jumlah"
                >

            </div>

        <?php } ?>

        <button type="submit" name="simpan">
            Simpan Peminjaman
        </button>

    </form>

</div>

    <script src="../assets/js/app.js"></script>
</body>
</html>

<?php
session_start();

if (!isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit;
}

$role = $_SESSION['role'];
$nama = $_SESSION['nama'];

$inisial = strtoupper(substr($nama, 0, 1));

if ($role == 'admin') {
    $sapaan = 'Administrator';
} elseif ($role == 'peminjam') {
    $sapaan = 'Anggota Perpustakaan';
} else {
    $sapaan = 'Pengguna';
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard | LIBRARIA</title>

<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

:root {
    --dark: #263D32;
    --green: #54745C;
    --sage: #A9BDA5;
    --cream: #F3F0E7;
    --white: #FFFFFF;
    --text: #35483B;
    --muted: #89948A;
}

body {
    font-family: 'DM Sans', sans-serif;
    background: #F5F6F1;
    color: var(--text);
}

/* LAYOUT */

.layout {
    display: flex;
    min-height: 100vh;
}

/* SIDEBAR */

.sidebar {
    width: 250px;
    background: var(--dark);
    color: white;
    padding: 30px 20px;
    display: flex;
    flex-direction: column;
    flex-shrink: 0;
}

.brand {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 0 10px;
    margin-bottom: 48px;
}

.brand-icon {
    width: 43px;
    height: 43px;
    background: #54745C;
    border-radius: 13px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 23px;
}

.brand h2 {
    font-family: 'Playfair Display', serif;
    font-size: 23px;
    letter-spacing: 1px;
}

.brand small {
    display: block;
    color: #B8C8B5;
    font-size: 10px;
    letter-spacing: 2px;
    margin-top: 3px;
}

.menu-label {
    color: #A9BDA5;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 2px;
    padding: 0 12px;
    margin-bottom: 14px;
}

.nav-menu {
    display: flex;
    flex-direction: column;
    gap: 9px;
}

.nav-menu a {
    display: flex;
    align-items: center;
    gap: 13px;
    padding: 14px;
    border-radius: 11px;
    text-decoration: none;
    color: #D6E0D3;
    font-size: 13px;
    font-weight: 600;
    transition: .25s;
}

.nav-menu a:hover,
.nav-menu a.active {
    background: #54745C;
    color: white;
    transform: translateX(3px);
}

.nav-icon {
    font-size: 19px;
    width: 23px;
    text-align: center;
}

.sidebar-bottom {
    margin-top: auto;
}

.profile-mini {
    display: flex;
    align-items: center;
    gap: 11px;
    padding: 15px 8px;
    border-top: 1px solid #506557;
    margin-top: 30px;
}

.avatar {
    width: 39px;
    height: 39px;
    border-radius: 50%;
    background: #A9BDA5;
    color: #263D32;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 800;
}

.profile-mini strong {
    font-size: 12px;
    display: block;
}

.profile-mini small {
    color: #B8C8B5;
    font-size: 10px;
}

/* MAIN */

.main {
    flex: 1;
    min-width: 0;
    padding: 30px 40px;
}

.topbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 32px;
}

.breadcrumb {
    color: var(--muted);
    font-size: 12px;
}

.breadcrumb strong {
    color: var(--dark);
}

.top-right {
    display: flex;
    align-items: center;
    gap: 12px;
}

.date {
    background: white;
    padding: 10px 16px;
    border-radius: 10px;
    color: var(--green);
    font-size: 12px;
    font-weight: 600;
}

/* WELCOME */

.welcome {
    background: var(--dark);
    border-radius: 20px;
    padding: 38px 40px;
    color: white;
    position: relative;
    overflow: hidden;
    margin-bottom: 30px;
}

.welcome::before {
    content: "";
    position: absolute;
    width: 260px;
    height: 260px;
    border: 1px solid rgba(255,255,255,.10);
    border-radius: 50%;
    right: -50px;
    top: -130px;
}

.welcome::after {
    content: "";
    position: absolute;
    width: 180px;
    height: 180px;
    border: 1px solid rgba(255,255,255,.10);
    border-radius: 50%;
    right: 70px;
    bottom: -120px;
}

.welcome-content {
    position: relative;
    z-index: 1;
}

.welcome-label {
    color: #B9CBB5;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 2px;
    margin-bottom: 13px;
}

.welcome h1 {
    font-family: 'Playfair Display', serif;
    font-size: 32px;
    margin-bottom: 12px;
    line-height: 1.3;
}

.welcome p {
    color: #D3DED0;
    font-size: 13px;
    line-height: 1.8;
    max-width: 520px;
}

.welcome-tag {
    display: inline-block;
    background: #54745C;
    padding: 8px 14px;
    border-radius: 30px;
    font-size: 11px;
    margin-top: 20px;
}

/* SECTION */

.section-heading {
    display: flex;
    justify-content: space-between;
    align-items: end;
    margin-bottom: 18px;
}

.section-heading h2 {
    font-family: 'Playfair Display', serif;
    color: var(--dark);
    font-size: 23px;
}

.section-heading p {
    color: var(--muted);
    font-size: 12px;
    margin-top: 5px;
}

/* CARDS */

.card-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 17px;
}

.card {
    background: white;
    padding: 23px;
    border-radius: 16px;
    border: 1px solid #E9EDE6;
    text-decoration: none;
    color: var(--text);
    transition: .25s;
    display: block;
}

.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 25px rgba(38,61,50,.09);
    border-color: var(--sage);
}

.card-icon {
    width: 49px;
    height: 49px;
    background: #EAF0E7;
    border-radius: 13px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 23px;
    margin-bottom: 20px;
}

.card h3 {
    color: var(--dark);
    font-size: 15px;
    margin-bottom: 8px;
}

.card p {
    color: #929B91;
    font-size: 11px;
    line-height: 1.7;
    min-height: 38px;
}

.card-link {
    display: inline-block;
    color: var(--green);
    font-size: 11px;
    font-weight: 700;
    margin-top: 17px;
}

/* BOTTOM INFO */

.info-box {
    margin-top: 27px;
    background: #E8EEE5;
    border-radius: 16px;
    padding: 22px 25px;
    display: flex;
    align-items: center;
    gap: 17px;
}

.info-icon {
    width: 47px;
    height: 47px;
    background: white;
    border-radius: 13px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 23px;
    flex-shrink: 0;
}

.info-box h3 {
    color: var(--dark);
    font-size: 13px;
    margin-bottom: 5px;
}

.info-box p {
    color: #738174;
    font-size: 11px;
    line-height: 1.6;
}

/* LOGOUT */

.logout {
    display: flex;
    align-items: center;
    gap: 13px;
    padding: 13px 14px;
    margin-top: 12px;
    text-decoration: none;
    color: #F0C8BE;
    border-radius: 10px;
    font-size: 13px;
    font-weight: 600;
    transition: .2s;
}

.logout:hover {
    background: #493F3A;
    color: white;
}

/* FOOTER */

.footer {
    text-align: center;
    color: #A0A99E;
    font-size: 10px;
    margin-top: 35px;
}

/* RESPONSIVE */

@media(max-width: 1000px) {
    .main {
        padding: 25px;
    }

    .card-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media(max-width: 650px) {
    .layout {
        flex-direction: column;
    }

    .sidebar {
        width: 100%;
        padding: 18px;
    }

    .brand {
        margin-bottom: 20px;
    }

    .nav-menu {
        flex-direction: row;
        flex-wrap: wrap;
    }

    .nav-menu a {
        flex: 1 1 140px;
        padding: 11px;
    }

    .menu-label {
        margin-bottom: 10px;
    }

    .sidebar-bottom {
        margin-top: 10px;
    }

    .profile-mini {
        margin-top: 12px;
    }

    .main {
        padding: 20px 15px;
    }

    .topbar {
        margin-bottom: 20px;
    }

    .welcome {
        padding: 28px 23px;
    }

    .welcome h1 {
        font-size: 25px;
    }

    .card-grid {
        grid-template-columns: 1fr;
    }

    .section-heading h2 {
        font-size: 21px;
    }

    .date {
        font-size: 10px;
        padding: 9px;
    }
}
</style>
</head>

<body>

<div class="layout">

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <div class="brand">
            <div class="brand-icon">📚</div>
            <div>
                <h2>LIBRARIA</h2>
                <small>YOUR SCHOOL LIBRARY</small>
            </div>
        </div>

        <div class="menu-label">MENU UTAMA</div>

        <nav class="nav-menu">

            <a href="dashboard.php" class="active">
                <span class="nav-icon">⌂</span>
                Dashboard
            </a>

            <?php if ($role == 'admin') { ?>

                <a href="buku/index.php">
                    <span class="nav-icon">📖</span>
                    Data Buku
                </a>

                <a href="anggota/index.php">
                    <span class="nav-icon">👥</span>
                    Data Anggota
                </a>

                <a href="peminjaman/index.php">
                    <span class="nav-icon">📋</span>
                    Data Peminjaman
                </a>

            <?php } elseif ($role == 'peminjam') { ?>

                <a href="peminjaman/katalog.php">
                    <span class="nav-icon">📚</span>
                    Katalog Buku
                </a>

                <a href="peminjaman/riwayat.php">
                    <span class="nav-icon">🕘</span>
                    Riwayat Peminjaman
                </a>

            <?php } ?>

        </nav>

        <div class="sidebar-bottom">

            <a href="logout.php" class="logout">
                <span class="nav-icon">↪</span>
                Keluar dari akun
            </a>

            <div class="profile-mini">
                <div class="avatar">
                    <?= htmlspecialchars($inisial); ?>
                </div>

                <div>
                    <strong><?= htmlspecialchars($nama); ?></strong>
                    <small><?= htmlspecialchars($sapaan); ?></small>
                </div>
            </div>

        </div>

    </aside>


    <!-- MAIN CONTENT -->
    <main class="main">

        <div class="topbar">

            <div class="breadcrumb">
                LIBRARIA / <strong>Dashboard</strong>
            </div>

            <div class="top-right">
                <div class="date">
                    📅 <?= date('d F Y'); ?>
                </div>
            </div>

        </div>


        <!-- WELCOME -->
        <section class="welcome">

            <div class="welcome-content">

                <div class="welcome-label">
                    WELCOME TO LIBRARIA
                </div>

                <h1>
                    Halo, <?= htmlspecialchars($nama); ?>!
                </h1>

                <?php if ($role == 'admin') { ?>

                    <p>
                        Selamat datang di halaman administrator LIBRARIA.
                        Kelola koleksi buku, data anggota, dan aktivitas
                        peminjaman perpustakaan dengan mudah.
                    </p>

                    <span class="welcome-tag">
                        ✦ ADMINISTRATOR
                    </span>

                <?php } elseif ($role == 'peminjam') { ?>

                    <p>
                        Selamat datang di perpustakaan digital LIBRARIA.
                        Temukan berbagai koleksi bacaan menarik dan
                        nikmati pengalaman membaca yang menyenangkan.
                    </p>

                    <span class="welcome-tag">
                        ✦ ANGGOTA PERPUSTAKAAN
                    </span>

                <?php } else { ?>

                    <p>Role pengguna tidak dikenali.</p>

                <?php } ?>

            </div>

        </section>


        <!-- MENU CARDS -->
        <?php if ($role == 'admin') { ?>

            <div class="section-heading">
                <div>
                    <h2>Kelola Perpustakaan</h2>
                    <p>Pilih menu untuk mengelola sistem perpustakaan.</p>
                </div>
            </div>

            <div class="card-grid">

                <a href="buku/index.php" class="card">
                    <div class="card-icon">📚</div>
                    <h3>Data Buku</h3>
                    <p>Tambah, edit, hapus, dan kelola koleksi buku perpustakaan.</p>
                    <span class="card-link">Kelola Buku →</span>
                </a>

                <a href="anggota/index.php" class="card">
                    <div class="card-icon">👥</div>
                    <h3>Data Anggota</h3>
                    <p>Lihat dan kelola informasi anggota perpustakaan.</p>
                    <span class="card-link">Kelola Anggota →</span>
                </a>

                <a href="peminjaman/index.php" class="card">
                    <div class="card-icon">📋</div>
                    <h3>Data Peminjaman</h3>
                    <p>Pantau transaksi peminjaman dan pengembalian buku.</p>
                    <span class="card-link">Lihat Peminjaman →</span>
                </a>

            </div>

            <div class="info-box">
                <div class="info-icon">🌿</div>
                <div>
                    <h3>Ruang untuk Mengelola Pengetahuan</h3>
                    <p>
                        Pastikan data buku dan peminjaman selalu diperbarui
                        agar kegiatan perpustakaan berjalan dengan baik.
                    </p>
                </div>
            </div>

        <?php } elseif ($role == 'peminjam') { ?>

            <div class="section-heading">
                <div>
                    <h2>Jelajahi Perpustakaan</h2>
                    <p>Mulai pengalaman membaca dan kelola aktivitasmu.</p>
                </div>
            </div>

            <div class="card-grid">

                <a href="peminjaman/katalog.php" class="card">
                    <div class="card-icon">📖</div>
                    <h3>Katalog Buku</h3>
                    <p>Jelajahi berbagai koleksi buku dan temukan bacaan favoritmu.</p>
                    <span class="card-link">Jelajahi Buku →</span>
                </a>

                <a href="peminjaman/riwayat.php" class="card">
                    <div class="card-icon">🕘</div>
                    <h3>Riwayat Peminjaman</h3>
                    <p>Lihat daftar buku yang pernah dan sedang kamu pinjam.</p>
                    <span class="card-link">Lihat Riwayat →</span>
                </a>

            </div>

            <div class="info-box">
                <div class="info-icon">💡</div>
                <div>
                    <h3>Temukan Bacaan Baru Setiap Hari</h3>
                    <p>
                        Buku adalah jendela dunia. Jelajahi katalog LIBRARIA
                        dan temukan pengetahuan baru dari setiap halaman.
                    </p>
                </div>
            </div>

        <?php } else { ?>

            <div class="info-box">
                <div class="info-icon">⚠️</div>
                <div>
                    <h3>Role Tidak Dikenali</h3>
                    <p>Silakan hubungi administrator untuk memeriksa akunmu.</p>
                </div>
            </div>

        <?php } ?>


        <div class="footer">
            © <?= date('Y'); ?> LIBRARIA — Your School Library
        </div>

    </main>

</div>

<script src="assets/js/app.js"></script>

</body>
</html>

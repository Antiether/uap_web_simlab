<?php
session_start();
require 'koneksi.php';

// Proteksi halaman
if (!isset($_SESSION['nama'])) {
    header("Location: auth.php");
    exit();
}

// Ambil ringkasan total data dari database
$q_total = mysqli_query($koneksi, "SELECT COUNT(*) AS total_transaksi, COALESCE(SUM(jumlah), 0) AS total_unit FROM peminjaman");
$ringkasan = mysqli_fetch_assoc($q_total);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - <?= NAMA_APLIKASI; ?></title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header class="main-header">
        <div class="brand">
            <img src="assets/logo-lab.png" alt="Logo Lab" width="45" height="45" onerror="this.style.display='none'">
            <div>
                <h1><?= NAMA_APLIKASI; ?></h1>
                <p>Selamat bertugas, <strong><?= htmlspecialchars($_SESSION['nama']); ?></strong></p>
            </div>
        </div>
        <nav id="navbar">
            <a href="dashboard.php">Dashboard</a>
            <a href="index.php">Data Peminjaman</a>
            <a href="tambah.php">+ Pinjam Alat</a>
            <a href="#tata-tertib">Tata Tertib</a>
            <a href="https://www.unila.ac.id" target="_blank">Portal Unila</a>
            <a href="logout.php" class="btn-logout">Logout</a>
        </nav>
    </header>

    <main class="container">
        <!-- Ringkasan Statistik (Flex + Position Relative/Absolute Badge) -->
        <section class="stats-row">
            <article class="card stat-card">
                <span class="badge">Live DB</span>
                <h3>Total Transaksi Peminjaman</h3>
                <p class="stat-number"><?= $ringkasan['total_transaksi']; ?> Transaksi</p>
            </article>
            <article class="card stat-card">
                <span class="badge">Inventaris</span>
                <h3>Total Unit Dipinjam</h3>
                <p class="stat-number"><?= $ringkasan['total_unit']; ?> Unit</p>
            </article>
        </section>

        <!-- Tabel dengan Rowspan & Colspan (Materi Pertemuan 2) -->
        <section class="card">
            <h2>Jadwal Piket Asisten & Operasional Lab</h2>
            <table class="data-table">
                <thead>
                    <tr>
                        <th rowspan="2">Hari</th>
                        <th colspan="2">Sesi Operasional Laboratorium</th>
                        <th rowspan="2">Penanggung Jawab</th>
                    </tr>
                    <tr>
                        <th>Sesi Pagi</th>
                        <th>Sesi Siang</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Senin - Rabu</td>
                        <td>08:00 - 11:30 WIB</td>
                        <td>13:00 - 16:00 WIB</td>
                        <td>Asisten Divisi Jaringan</td>
                    </tr>
                    <tr>
                        <td>Kamis - Jumat</td>
                        <td>08:00 - 11:00 WIB</td>
                        <td>13:30 - 16:00 WIB</td>
                        <td>Asisten Divisi Pemrograman</td>
                    </tr>
                </tbody>
            </table>
        </section>

        <!-- Penerapan Float & Clear + Ordered/Unordered List -->
        <aside id="tata-tertib" class="card info-box">
            <div class="float-left-box">
                <h4>Kategori Alat</h4>
                <ul>
                    <?php foreach ($daftar_kategori as $kat): ?>
                        <li><?= htmlspecialchars($kat); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <div class="info-content">
                <h2>Tata Tertib Peminjaman Alat</h2>
                <ol>
                    <li>Asisten wajib memeriksa kelengkapan fisik alat sebelum dan sesudah peminjaman.</li>
                    <li>Input data peminjaman wajib dilakukan secara <em>real-time</em> pada menu <strong>Data Peminjaman</strong>.</li>
                    <li>Alat dengan status <em>Perlu Kalibrasi</em> harus segera dilaporkan kepada kepala laboratorium.</li>
                </ol>
            </div>
            <div class="clearfix"></div>
        </aside>
    </main>

    <footer>
        <p><?= getFooterInfo(); ?></p>
    </footer>
</body>
</html>
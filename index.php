<?php
session_start();
require 'koneksi.php';

if (!isset($_SESSION['nama'])) {
    header("Location: auth.php");
    exit();
}

// Pencarian menggunakan metode GET
$keyword = isset($_GET['cari']) ? trim($_GET['cari']) : "";

if ($keyword !== "") {
    $param = "%" . $keyword . "%";
    $stmt = $koneksi->prepare("SELECT * FROM peminjaman WHERE nama_alat LIKE ? OR kode_alat LIKE ? OR kategori LIKE ? ORDER BY id DESC");
    $stmt->bind_param("sss", $param, $param, $param);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = mysqli_query($koneksi, "SELECT * FROM peminjaman ORDER BY id DESC");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Peminjaman - <?= NAMA_APLIKASI; ?></title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header class="main-header">
        <div class="brand">
            <h1><?= NAMA_APLIKASI; ?></h1>
        </div>
        <nav id="navbar">
            <a href="dashboard.php">Dashboard</a>
            <a href="index.php">Data Peminjaman</a>
            <a href="tambah.php">+ Pinjam Alat</a>
            <a href="logout.php" class="btn-logout">Logout</a>
        </nav>
    </header>

    <main class="container">
        <section class="card">
            <div class="toolbar">
                <h2>Daftar Peminjaman Inventaris</h2>
                <a href="tambah.php" class="btn btn-primary">+ Tambah Peminjaman</a>
            </div>

            <!-- Form Pencarian GET (Input Type Search) -->
            <form method="GET" action="" class="search-form">
                <input type="search" name="cari" placeholder="Cari kode alat, nama alat, atau kategori..." value="<?= htmlspecialchars($keyword); ?>">
                <button type="submit" class="btn btn-secondary">Cari</button>
                <?php if ($keyword !== ""): ?>
                    <a href="index.php" class="btn btn-reset">Reset</a>
                <?php endif; ?>
            </form>

            <table class="data-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode</th>
                        <th>Nama Alat</th>
                        <th>Kategori</th>
                        <th>Jumlah</th>
                        <th>Kondisi</th>
                        <th>Perlengkapan</th>
                        <th>Waktu Pinjam</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result && mysqli_num_rows($result) > 0): ?>
                        <?php while ($row = mysqli_fetch_assoc($result)): ?>
                            <tr>
                                <td><?= nomorUrutOtomatis(); ?></td>
                                <td><strong><?= htmlspecialchars($row['kode_alat']); ?></strong></td>
                                <td><?= htmlspecialchars($row['nama_alat']); ?></td>
                                <td><?= htmlspecialchars($row['kategori']); ?></td>
                                <td><?= (int)$row['jumlah']; ?> unit</td>
                                <td><?= htmlspecialchars($row['kondisi']); ?></td>
                                <td><?= htmlspecialchars($row['perlengkapan']); ?></td>
                                <td><?= htmlspecialchars($row['tanggal_pinjam']) . " (" . substr($row['jam_pinjam'], 0, 5) . ")"; ?></td>
                                <td class="aksi-col">
                                    <a href="edit.php?id=<?= $row['id']; ?>" class="btn-edit">Edit</a>
                                    <a href="hapus.php?id=<?= $row['id']; ?>" class="btn-hapus" onclick="return confirm('Yakin ingin menghapus data peminjaman ini?')">Hapus</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="9" style="text-align: center;">Data peminjaman tidak ditemukan.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </section>
    </main>

    <footer>
        <p><?= getFooterInfo(); ?></p>
    </footer>
</body>
</html>
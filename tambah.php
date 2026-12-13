<?php
session_start();
require 'koneksi.php';

if (!isset($_SESSION['nama'])) {
    header("Location: auth.php");
    exit();
}

if (isset($_POST['simpan'])) {
    $kode_alat      = trim($_POST['kode_alat']);
    $nama_alat      = trim($_POST['nama_alat']);
    $kategori       = trim($_POST['kategori']);
    $jumlah         = (int)$_POST['jumlah'];
    $kondisi        = $_POST['kondisi'];
    $perlengkapan   = isset($_POST['perlengkapan']) ? implode(", ", $_POST['perlengkapan']) : "-";
    $tanggal_pinjam = $_POST['tanggal_pinjam'];
    $jam_pinjam     = $_POST['jam_pinjam'];

    $stmt = $koneksi->prepare("INSERT INTO peminjaman (kode_alat, nama_alat, kategori, jumlah, kondisi, perlengkapan, tanggal_pinjam, jam_pinjam) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssissss", $kode_alat, $nama_alat, $kategori, $jumlah, $kondisi, $perlengkapan, $tanggal_pinjam, $jam_pinjam);

    if ($stmt->execute()) {
        header("Location: index.php");
        exit();
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Peminjaman - <?= NAMA_APLIKASI; ?></title>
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
        </nav>
    </header>

    <main class="container">
        <section class="card form-card">
            <form method="POST" action="">
                <fieldset>
                    <legend>Form Input Peminjaman Alat Baru</legend>

                    <!-- Hidden input sebagai pencatat petugas -->
                    <input type="hidden" name="petugas" value="<?= htmlspecialchars($_SESSION['nama']); ?>">

                    <label for="kode_alat">Kode Alat (Datalist saran kode):</label>
                    <input list="list-kode" id="kode_alat" name="kode_alat" placeholder="Contoh: LAB-PRJ-01" required>
                    <datalist id="list-kode">
                        <option value="LAB-PRJ-01">
                        <option value="LAB-RTR-02">
                        <option value="LAB-MLT-03">
                        <option value="LAB-LAN-04">
                    </datalist>

                    <label for="nama_alat">Nama Alat:</label>
                    <input type="text" id="nama_alat" name="nama_alat" placeholder="Masukkan nama perangkat" required>

                    <label for="kategori">Kategori Perangkat:</label>
                    <select id="kategori" name="kategori" required>
                        <option value="">-- Pilih Kategori --</option>
                        <?php foreach ($daftar_kategori as $kat): ?>
                            <option value="<?= htmlspecialchars($kat); ?>"><?= htmlspecialchars($kat); ?></option>
                        <?php endforeach; ?>
                    </select>

                    <label for="jumlah">Jumlah Unit:</label>
                    <input type="number" id="jumlah" name="jumlah" min="1" max="50" value="1" required>

                    <label>Kondisi Alat Saat Dipinjam:</label>
                    <div class="inline-group">
                        <label><input type="radio" name="kondisi" value="Baik" checked required> Baik</label>
                        <label><input type="radio" name="kondisi" value="Perlu Kalibrasi"> Perlu Kalibrasi</label>
                    </div>

                    <label>Kelengkapan Tambahan:</label>
                    <div class="inline-group">
                        <label><input type="checkbox" name="perlengkapan[]" value="Kabel Power"> Kabel Power</label>
                        <label><input type="checkbox" name="perlengkapan[]" value="Tas/Case"> Tas/Case</label>
                        <label><input type="checkbox" name="perlengkapan[]" value="Manual Book"> Manual Book</label>
                    </div>

                    <label for="tanggal_pinjam">Tanggal Peminjaman:</label>
                    <input type="date" id="tanggal_pinjam" name="tanggal_pinjam" required>

                    <label for="jam_pinjam">Jam Peminjaman:</label>
                    <input type="time" id="jam_pinjam" name="jam_pinjam" required>

                    <div class="form-actions">
                        <button type="submit" name="simpan" class="btn btn-primary">Simpan Data</button>
                        <a href="index.php" class="btn btn-reset">Batal</a>
                    </div>
                </fieldset>
            </form>
        </section>
    </main>

    <footer>
        <p><?= getFooterInfo(); ?></p>
    </footer>
</body>
</html>
<?php
session_start();
require 'koneksi.php';

if (!isset($_SESSION['nama'])) {
    header("Location: auth.php");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = (int)$_GET['id'];
$stmt_get = $koneksi->prepare("SELECT * FROM peminjaman WHERE id = ?");
$stmt_get->bind_param("i", $id);
$stmt_get->execute();
$data = $stmt_get->get_result()->fetch_assoc();
$stmt_get->close();

if (!$data) {
    header("Location: index.php");
    exit();
}

// Pecah string perlengkapan menjadi array untuk checkbox
$perlengkapan_lama = explode(", ", $data['perlengkapan']);

if (isset($_POST['update'])) {
    $kode_alat      = trim($_POST['kode_alat']);
    $nama_alat      = trim($_POST['nama_alat']);
    $kategori       = trim($_POST['kategori']);
    $jumlah         = (int)$_POST['jumlah'];
    $kondisi        = $_POST['kondisi'];
    $perlengkapan   = isset($_POST['perlengkapan']) ? implode(", ", $_POST['perlengkapan']) : "-";
    $tanggal_pinjam = $_POST['tanggal_pinjam'];
    $jam_pinjam     = $_POST['jam_pinjam'];

    $stmt = $koneksi->prepare("UPDATE peminjaman SET kode_alat=?, nama_alat=?, kategori=?, jumlah=?, kondisi=?, perlengkapan=?, tanggal_pinjam=?, jam_pinjam=? WHERE id=?");
    $stmt->bind_param("sssissssi", $kode_alat, $nama_alat, $kategori, $jumlah, $kondisi, $perlengkapan, $tanggal_pinjam, $jam_pinjam, $id);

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
    <title>Edit Peminjaman - <?= NAMA_APLIKASI; ?></title>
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
                    <legend>Edit Data Peminjaman (#<?= $data['id']; ?>)</legend>

                    <label for="kode_alat">Kode Alat:</label>
                    <input type="text" id="kode_alat" name="kode_alat" value="<?= htmlspecialchars($data['kode_alat']); ?>" required>

                    <label for="nama_alat">Nama Alat:</label>
                    <input type="text" id="nama_alat" name="nama_alat" value="<?= htmlspecialchars($data['nama_alat']); ?>" required>

                    <label for="kategori">Kategori Perangkat:</label>
                    <select id="kategori" name="kategori" required>
                        <?php foreach ($daftar_kategori as $kat): ?>
                            <option value="<?= htmlspecialchars($kat); ?>" <?= ($data['kategori'] === $kat) ? 'selected' : ''; ?>>
                                <?= htmlspecialchars($kat); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>

                    <label for="jumlah">Jumlah Unit:</label>
                    <input type="number" id="jumlah" name="jumlah" min="1" max="50" value="<?= (int)$data['jumlah']; ?>" required>

                    <label>Kondisi Alat:</label>
                    <div class="inline-group">
                        <label><input type="radio" name="kondisi" value="Baik" <?= ($data['kondisi'] === 'Baik') ? 'checked' : ''; ?>> Baik</label>
                        <label><input type="radio" name="kondisi" value="Perlu Kalibrasi" <?= ($data['kondisi'] === 'Perlu Kalibrasi') ? 'checked' : ''; ?>> Perlu Kalibrasi</label>
                    </div>

                    <label>Kelengkapan Tambahan:</label>
                    <div class="inline-group">
                        <label><input type="checkbox" name="perlengkapan[]" value="Kabel Power" <?= in_array('Kabel Power', $perlengkapan_lama) ? 'checked' : ''; ?>> Kabel Power</label>
                        <label><input type="checkbox" name="perlengkapan[]" value="Tas/Case" <?= in_array('Tas/Case', $perlengkapan_lama) ? 'checked' : ''; ?>> Tas/Case</label>
                        <label><input type="checkbox" name="perlengkapan[]" value="Manual Book" <?= in_array('Manual Book', $perlengkapan_lama) ? 'checked' : ''; ?>> Manual Book</label>
                    </div>

                    <label for="tanggal_pinjam">Tanggal Peminjaman:</label>
                    <input type="date" id="tanggal_pinjam" name="tanggal_pinjam" value="<?= htmlspecialchars($data['tanggal_pinjam']); ?>" required>

                    <label for="jam_pinjam">Jam Peminjaman:</label>
                    <input type="time" id="jam_pinjam" name="jam_pinjam" value="<?= htmlspecialchars($data['jam_pinjam']); ?>" required>

                    <div class="form-actions">
                        <button type="submit" name="update" class="btn btn-primary">Simpan Perubahan</button>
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
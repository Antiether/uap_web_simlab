<?php
session_start();
require 'koneksi.php';

// Jika sudah login, langsung arahkan ke dashboard
if (isset($_SESSION['nama'])) {
    header("Location: dashboard.php");
    exit();
}

$pesan = "";
$tipe_pesan = "";

// Proses Registrasi
if (isset($_POST['register'])) {
    $nama     = trim($_POST['nama']);
    $email    = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($nama) || empty($email) || empty($password)) {
        $pesan = "Validasi Gagal: Semua kolom registrasi wajib diisi.";
        $tipe_pesan = "error";
    } elseif (strlen($password) < 6) {
        $pesan = "Validasi Gagal: Password minimal 6 karakter.";
        $tipe_pesan = "error";
    } else {
        $stmt_cek = $koneksi->prepare("SELECT id FROM users WHERE nama = ?");
        $stmt_cek->bind_param("s", $nama);
        $stmt_cek->execute();
        $stmt_cek->store_result();

        if ($stmt_cek->num_rows > 0) {
            $pesan = "Registrasi Gagal: Username sudah terdaftar.";
            $tipe_pesan = "error";
        } else {
            $hashed = password_hash($password, PASSWORD_BCRYPT);
            $stmt = $koneksi->prepare("INSERT INTO users (nama, email, password) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $nama, $email, $hashed);

            if ($stmt->execute()) {
                $pesan = "Registrasi berhasil! Silakan login menggunakan akun Anda.";
                $tipe_pesan = "sukses";
            } else {
                $pesan = "Terjadi kesalahan server: " . $stmt->error;
                $tipe_pesan = "error";
            }
            $stmt->close();
        }
        $stmt_cek->close();
    }
}

// Proses Login
if (isset($_POST['login'])) {
    $nama     = trim($_POST['nama']);
    $password = $_POST['password'];

    if (empty($nama) || empty($password)) {
        $pesan = "Validasi Gagal: Username dan password wajib diisi.";
        $tipe_pesan = "error";
    } else {
        $stmt = $koneksi->prepare("SELECT id, nama, password FROM users WHERE nama = ?");
        $stmt->bind_param("s", $nama);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $stmt->bind_result($id_user, $nama_user, $hashed_password);
            $stmt->fetch();

            if (password_verify($password, $hashed_password)) {
                $_SESSION['user_id'] = $id_user;
                $_SESSION['nama']    = $nama_user;
                header("Location: dashboard.php");
                exit();
            } else {
                $pesan = "Login Gagal: Password tidak sesuai.";
                $tipe_pesan = "error";
            }
        } else {
            $pesan = "Login Gagal: Akun tidak ditemukan.";
            $tipe_pesan = "error";
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login & Registrasi - <?= NAMA_APLIKASI; ?></title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header class="main-header">
        <div class="brand">
            <img src="assets/logo-lab.png" alt="Logo Lab" width="45" height="45" onerror="this.style.display='none'">
            <div>
                <h1><?= NAMA_APLIKASI; ?></h1>
                <p><?= NAMA_LAB; ?></p>
            </div>
        </div>
    </header>

    <main class="container">
        <?php if ($pesan != ""): ?>
            <div class="alert <?= $tipe_pesan; ?>"><?= htmlspecialchars($pesan); ?></div>
        <?php endif; ?>

        <div class="auth-grid">
            <!-- Form Login -->
            <section class="card">
                <form method="POST" action="">
                    <fieldset>
                        <legend>Masuk Sistem (Login Asisten)</legend>
                        <label for="login-nama">Username:</label>
                        <input type="text" id="login-nama" name="nama" placeholder="Masukkan username" required>

                        <label for="login-pass">Password:</label>
                        <input type="password" id="login-pass" name="password" placeholder="Masukkan password" required>

                        <button type="submit" name="login" class="btn btn-primary">Login</button>
                    </fieldset>
                </form>
            </section>

            <!-- Form Registrasi -->
            <section class="card">
                <form method="POST" action="">
                    <fieldset>
                        <legend>Daftar Akun Baru (Registrasi)</legend>
                        <label for="reg-nama">Username:</label>
                        <input type="text" id="reg-nama" name="nama" placeholder="Buat username unik" required>

                        <label for="reg-email">Email Aktif:</label>
                        <input type="email" id="reg-email" name="email" placeholder="nama@unila.ac.id" required>

                        <label for="reg-pass">Password:</label>
                        <input type="password" id="reg-pass" name="password" placeholder="Minimal 6 karakter" required>

                        <button type="submit" name="register" class="btn btn-secondary">Daftar Akun</button>
                    </fieldset>
                </form>
            </section>
        </div>
    </main>

    <footer>
        <p><?= getFooterInfo(); ?></p>
    </footer>
</body>
</html>
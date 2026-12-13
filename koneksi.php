<?php
// Konstanta Aplikasi (Materi PHP Dasar - Pertemuan 10)
const NAMA_APLIKASI = "SIM-LAB UNILA";
define("NAMA_LAB", "Laboratorium Rekayasa Perangkat Lunak & Jaringan");

// Array Kategori Default (Materi Tipe Data Array)
$daftar_kategori = ["Perangkat Jaringan", "Multimedia & Proyektor", "Alat Ukur Elektronika", "Perangkat Komputer"];

// Koneksi MySQL
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_uap_simlab";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// Fungsi dengan Variable Scope: global (Materi PHP Dasar - Pertemuan 10)
function getFooterInfo() {
    global $db;
    return NAMA_APLIKASI . " - " . NAMA_LAB . " | Terhubung ke: " . $db;
}

// Fungsi dengan Variable Scope: static (Materi PHP Dasar - Pertemuan 10)
function nomorUrutOtomatis() {
    static $nomor = 0;
    $nomor++;
    return $nomor;
}
?>
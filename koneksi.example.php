<?php
// Salin file ini menjadi koneksi.php, lalu sesuaikan dengan konfigurasi MySQL lokal.
$host = "localhost";
$user = "root";       // Default XAMPP lokal; jangan gunakan akun ini di hosting publik.
$pass = "";           // Isi sesuai password MySQL lokal jika ada.
$db   = "ujianaka_ujian";

$koneksi = mysqli_connect($host, $user, $pass, $db);
if (!$koneksi) {
    die("Koneksi database gagal. Periksa konfigurasi koneksi.php.");
}
$conn = $koneksi;
mysqli_set_charset($conn, "utf8mb4");
?>

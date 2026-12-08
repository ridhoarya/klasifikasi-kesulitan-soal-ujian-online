<?php
include __DIR__ . '/auth_admin.php';
include __DIR__ . '/../koneksi.php';

$id_peserta = mysqli_real_escape_string($conn, trim($_POST['id_peserta'] ?? ''));
$nama_lengkap = mysqli_real_escape_string($conn, trim($_POST['nama_lengkap'] ?? ''));
$kelas_id = (int)($_POST['kelas_id'] ?? 0);
$password = mysqli_real_escape_string($conn, trim($_POST['password'] ?? ''));

if ($id_peserta == '' || $nama_lengkap == '' || $kelas_id <= 0 || $password == '') {
    die("Data peserta belum lengkap.");
}

$qKelas = mysqli_query($conn, "SELECT jurusan_id FROM kelas WHERE id='$kelas_id' LIMIT 1");

if (!$qKelas || mysqli_num_rows($qKelas) == 0) {
    die("Kelas tidak ditemukan.");
}

$dKelas = mysqli_fetch_assoc($qKelas);
$jurusan_id = (int)($dKelas['jurusan_id'] ?? 0);

$cek = mysqli_query($conn, "SELECT id FROM users WHERE id_peserta='$id_peserta' LIMIT 1");

if ($cek && mysqli_num_rows($cek) > 0) {
    echo "<script>alert('ID Peserta sudah digunakan.'); window.location='/admin/tambah_peserta.php';</script>";
    exit;
}

$username = $id_peserta;

$q = mysqli_query($conn, "INSERT INTO users 
(id_peserta, username, password, nama_lengkap, kelas_id, jurusan_id)
VALUES 
('$id_peserta', '$username', '$password', '$nama_lengkap', '$kelas_id', '$jurusan_id')");

if (!$q) {
    die("Gagal tambah peserta: " . mysqli_error($conn));
}

header("Location: /admin/data_peserta.php");
exit;
?>
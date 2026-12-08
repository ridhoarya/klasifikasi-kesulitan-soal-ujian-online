<?php
include __DIR__ . '/auth_admin.php';
include __DIR__ . '/../koneksi.php';

$nama_paket = mysqli_real_escape_string($conn, trim($_POST['nama_paket'] ?? ''));
$mapel_id = (int)($_POST['mapel_id'] ?? 0);
$kelas_id = (int)($_POST['kelas_id'] ?? 0);
$guru_id = (int)($_POST['guru_id'] ?? 0);
$durasi_menit = (int)($_POST['durasi_menit'] ?? 60);
$jumlah_soal = (int)($_POST['jumlah_soal'] ?? 10);
$status = mysqli_real_escape_string($conn, trim($_POST['status'] ?? 'nonaktif'));

if ($admin_role == 'guru') {
    $mapel_id = $admin_mapel_id;
    $guru_id = $admin_id;
}

if ($nama_paket == '' || $mapel_id <= 0 || $kelas_id <= 0 || $guru_id <= 0) {
    die("Data paket ujian belum lengkap.");
}

$qKelas = mysqli_query($conn, "SELECT jurusan_id FROM kelas WHERE id='$kelas_id' LIMIT 1");
$dKelas = mysqli_fetch_assoc($qKelas);
$jurusan_id = (int)($dKelas['jurusan_id'] ?? 1);

if ($durasi_menit <= 0) $durasi_menit = 60;
if ($jumlah_soal <= 0) $jumlah_soal = 10;

$q = mysqli_query($conn, "
    INSERT INTO paket_ujian
    (nama_paket, mapel_id, kelas_id, jurusan_id, guru_id, durasi_menit, jumlah_soal, status)
    VALUES
    ('$nama_paket', '$mapel_id', '$kelas_id', '$jurusan_id', '$guru_id', '$durasi_menit', '$jumlah_soal', '$status')
");

if (!$q) {
    die("Gagal tambah paket ujian: " . mysqli_error($conn));
}

header("Location: /admin/data_paket_ujian.php");
exit;
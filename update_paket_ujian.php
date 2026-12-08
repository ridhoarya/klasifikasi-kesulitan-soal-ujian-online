<?php
include __DIR__ . '/auth_admin.php';
include __DIR__ . '/../koneksi.php';

$id = (int)($_POST['id'] ?? 0);
$nama_paket = mysqli_real_escape_string($conn, trim($_POST['nama_paket'] ?? ''));
$mapel_id = (int)($_POST['mapel_id'] ?? 0);
$kelas_id = (int)($_POST['kelas_id'] ?? 0);
$guru_id = (int)($_POST['guru_id'] ?? 0);
$durasi_menit = (int)($_POST['durasi_menit'] ?? 60);
$jumlah_soal = (int)($_POST['jumlah_soal'] ?? 10);
$status = mysqli_real_escape_string($conn, $_POST['status'] ?? 'nonaktif');

if ($id <= 0 || $nama_paket == '' || $mapel_id <= 0 || $kelas_id <= 0 || $guru_id <= 0) {
    die("Data paket ujian tidak lengkap.");
}

$qKelas = mysqli_query($conn, "SELECT jurusan_id FROM kelas WHERE id='$kelas_id' LIMIT 1");
$dKelas = mysqli_fetch_assoc($qKelas);
$jurusan_id = (int)($dKelas['jurusan_id'] ?? 1);

if ($durasi_menit <= 0) $durasi_menit = 60;
if ($jumlah_soal <= 0) $jumlah_soal = 10;

$q = mysqli_query($conn, "
    UPDATE paket_ujian SET
        nama_paket='$nama_paket',
        mapel_id='$mapel_id',
        kelas_id='$kelas_id',
        jurusan_id='$jurusan_id',
        guru_id='$guru_id',
        durasi_menit='$durasi_menit',
        jumlah_soal='$jumlah_soal',
        status='$status'
    WHERE id='$id'
");

if (!$q) {
    die("Gagal update paket ujian: " . mysqli_error($conn));
}

header("Location: /admin/data_paket_ujian.php");
exit;
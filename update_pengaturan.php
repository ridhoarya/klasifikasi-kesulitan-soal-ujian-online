<?php
include __DIR__ . '/auth_admin.php';
include __DIR__ . '/../koneksi.php';
?>
}

$durasi = (int)$_POST['durasi_menit'];
$jumlah = (int)$_POST['jumlah_soal'];
$status = $_POST['status_ujian'];

// validasi sederhana
$totalSoalData = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM soal"));
$totalSoal = (int)$totalSoalData['total'];

if ($jumlah > $totalSoal) {
    $jumlah = $totalSoal;
}

if ($durasi < 1) {
    $durasi = 1;
}

mysqli_query($conn, "UPDATE pengaturan_ujian 
SET durasi_menit='$durasi', jumlah_soal='$jumlah', status_ujian='$status'
ORDER BY id DESC LIMIT 1");

header("Location: pengaturan_ujian.php?sukses=1");
exit;
?>
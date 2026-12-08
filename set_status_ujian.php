<?php
include __DIR__ . '/auth_admin.php';
include __DIR__ . '/../koneksi.php';

$status = $_GET['status'] ?? 'nonaktif';

if ($status !== 'aktif' && $status !== 'nonaktif') {
    $status = 'nonaktif';
}

$q = mysqli_query($conn, "SELECT * FROM pengaturan_ujian ORDER BY id DESC LIMIT 1");
$data = mysqli_fetch_assoc($q);

if ($data) {
    mysqli_query($conn, "UPDATE pengaturan_ujian SET status_ujian='$status' WHERE id='" . (int)$data['id'] . "'");
} else {
    mysqli_query($conn, "INSERT INTO pengaturan_ujian (durasi_menit, jumlah_soal, status_ujian)
    VALUES (60, 10, '$status')");
}

header("Location: /admin/pengaturan_ujian.php?success=1");
exit;
?>
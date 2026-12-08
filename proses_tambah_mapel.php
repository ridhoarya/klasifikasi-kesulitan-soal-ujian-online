<?php
include __DIR__ . '/auth_admin.php';
include __DIR__ . '/../koneksi.php';

$nama_mapel = mysqli_real_escape_string($conn, trim($_POST['nama_mapel'] ?? ''));

if ($nama_mapel == '') {
    die("Nama mapel kosong.");
}

$q = mysqli_query($conn, "INSERT INTO mapel (nama_mapel) VALUES ('$nama_mapel')");

if (!$q) {
    die("Gagal tambah mapel: " . mysqli_error($conn));
}

header("Location: /admin/data_mapel.php");
exit;
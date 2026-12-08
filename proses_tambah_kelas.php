<?php
include __DIR__ . '/auth_admin.php';
include __DIR__ . '/../koneksi.php';

$nama_kelas = mysqli_real_escape_string($conn, trim($_POST['nama_kelas'] ?? ''));
$jurusan_id = (int)($_POST['jurusan_id'] ?? 0);

if ($nama_kelas == '' || $jurusan_id <= 0) {
    die("Data kelas belum lengkap.");
}

mysqli_query($conn, "INSERT INTO kelas (nama_kelas, jurusan_id) VALUES ('$nama_kelas', '$jurusan_id')");

header("Location: /admin/data_kelas.php");
exit;
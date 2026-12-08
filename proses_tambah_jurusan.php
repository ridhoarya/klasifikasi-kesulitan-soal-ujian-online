<?php
include __DIR__ . '/auth_admin.php';
include __DIR__ . '/../koneksi.php';

$nama_jurusan = mysqli_real_escape_string($conn, trim($_POST['nama_jurusan'] ?? ''));

if ($nama_jurusan == '') {
    die("Nama jurusan kosong.");
}

mysqli_query($conn, "INSERT INTO jurusan (nama_jurusan) VALUES ('$nama_jurusan')");

header("Location: /admin/data_jurusan.php");
exit;
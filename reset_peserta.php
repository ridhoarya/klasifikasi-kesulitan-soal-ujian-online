<?php
include __DIR__ . '/auth_admin.php';
include __DIR__ . '/../koneksi.php';

$id = (int)($_GET['id'] ?? 0);

if ($id <= 0) {
    die("ID peserta tidak valid.");
}

$qUser = mysqli_query($conn, "SELECT * FROM users WHERE id='$id' LIMIT 1");
$user = mysqli_fetch_assoc($qUser);

if (!$user) {
    die("Peserta tidak ditemukan.");
}

$user_id = (int)$user['id'];

mysqli_query($conn, "DELETE FROM hasil WHERE user_id='$user_id'");
mysqli_query($conn, "DELETE FROM jawaban_siswa WHERE user_id='$user_id'");
mysqli_query($conn, "DELETE FROM sesi_ujian WHERE user_id='$user_id'");

header("Location: /admin/data_peserta.php?reset=success");
exit;
?>
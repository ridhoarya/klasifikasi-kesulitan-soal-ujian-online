<?php
include __DIR__ . '/auth_admin.php';
include __DIR__ . '/../koneksi.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    mysqli_query($conn, "DELETE FROM hasil WHERE user_id = $id");
    mysqli_query($conn, "DELETE FROM sesi_ujian WHERE user_id = $id");
    mysqli_query($conn, "DELETE FROM users WHERE id = $id");
}

header("Location: /admin/data_peserta.php");
exit;
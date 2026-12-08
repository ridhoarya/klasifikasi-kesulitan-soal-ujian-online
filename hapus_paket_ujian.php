<?php
include __DIR__ . '/auth_admin.php';
include __DIR__ . '/../koneksi.php';

$id = (int)($_GET['id'] ?? 0);

if ($id > 0) {
    mysqli_query($conn, "DELETE FROM paket_ujian WHERE id='$id'");
}

header("Location: /admin/data_paket_ujian.php");
exit;
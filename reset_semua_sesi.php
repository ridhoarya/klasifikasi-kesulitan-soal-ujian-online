<?php
include __DIR__ . '/auth_admin.php';
include __DIR__ . '/../koneksi.php';

mysqli_query($conn, "DELETE FROM hasil");
mysqli_query($conn, "DELETE FROM jawaban_siswa");
mysqli_query($conn, "DELETE FROM sesi_ujian");

header("Location: /admin/pengaturan_ujian.php?reset=success");
exit;
?>
<?php
include __DIR__ . '/auth_admin.php';
include __DIR__ . '/../koneksi.php';
?>
}

mysqli_query($conn, "DELETE FROM jawaban_siswa WHERE sesi_id IN (
    SELECT id FROM sesi_ujian WHERE status='sedang_ujian'
)");

mysqli_query($conn, "DELETE FROM sesi_ujian WHERE status='sedang_ujian'");

header("Location: pengaturan_ujian.php?sukses=reset");
exit;
?>
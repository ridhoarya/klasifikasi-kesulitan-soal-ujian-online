<?php
include __DIR__ . '/auth_admin.php';
include __DIR__ . '/../koneksi.php';

$kelas_filter = $_GET['kelas'] ?? '';
$where = '';
if ($kelas_filter !== '') {
    $kelas_safe = mysqli_real_escape_string($conn, $kelas_filter);
    $where = "WHERE u.kelas = '$kelas_safe'";
}

$filename = $kelas_filter !== '' ? 'hasil_ujian_kelas_' . str_replace(' ', '_', $kelas_filter) . '.csv' : 'hasil_ujian_semua_kelas.csv';
header('Content-Type: text/csv; charset=utf-8');
header("Content-Disposition: attachment; filename=$filename");
$output = fopen('php://output', 'w');
fputcsv($output, ['No','ID Peserta','Username','Nama Lengkap','Kelas','Nilai Akhir','Nilai PG','Nilai Essay AI','Total PG','Total Essay','Benar','Salah','Kosong','Sesi'], ';');

$q = mysqli_query($conn, "
    SELECT h.*, u.id_peserta, u.username, u.nama_lengkap, u.kelas,
        bd.total_pg, bd.total_essay, bd.nilai_pg, bd.nilai_essay
    FROM hasil h
    JOIN users u ON h.user_id = u.id
    LEFT JOIN (
        SELECT j.user_id, j.sesi_id,
            SUM(CASE WHEN s.tipe_soal='pg' THEN 1 ELSE 0 END) AS total_pg,
            SUM(CASE WHEN s.tipe_soal='essay' THEN 1 ELSE 0 END) AS total_essay,
            AVG(CASE WHEN s.tipe_soal='pg' THEN CASE WHEN j.status='Benar' THEN 100 ELSE 0 END ELSE NULL END) AS nilai_pg,
            AVG(CASE WHEN s.tipe_soal='essay' THEN j.skor_essay ELSE NULL END) AS nilai_essay
        FROM jawaban_siswa j
        JOIN soal s ON j.soal_id = s.id
        GROUP BY j.user_id, j.sesi_id
    ) bd ON bd.user_id=h.user_id AND bd.sesi_id=h.sesi_id
    $where
    ORDER BY u.kelas ASC, h.nilai DESC
");

$no=1;
while($row=mysqli_fetch_assoc($q)){
    fputcsv($output, [$no++, $row['id_peserta'], $row['username'], $row['nama_lengkap'], $row['kelas'], $row['nilai'], $row['nilai_pg'], $row['nilai_essay'], $row['total_pg'], $row['total_essay'], $row['benar'], $row['salah'], $row['kosong'], $row['sesi_id'] ?? ''], ';');
}
fclose($output);
exit;
?>

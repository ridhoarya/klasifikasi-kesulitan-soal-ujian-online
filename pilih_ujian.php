<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include __DIR__ . '/../koneksi.php';

if (!isset($_SESSION['siswa_id'])) {
    header("Location: /siswa/login.html");
    exit;
}

$siswa_id = (int)$_SESSION['siswa_id'];
$kelas_id = (int)($_SESSION['siswa_kelas_id'] ?? 0);

if ($kelas_id <= 0) {
    die("Data kelas siswa belum lengkap.");
}

$q = mysqli_query($conn, "
    SELECT p.*, m.nama_mapel
    FROM paket_ujian p
    LEFT JOIN mapel m ON p.mapel_id = m.id
    WHERE p.kelas_id='$kelas_id'
    AND p.status='aktif'
    ORDER BY p.id DESC
");

if (!$q) {
    die("Query ujian gagal: " . mysqli_error($conn));
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pilih Ujian</title>
    <link rel="stylesheet" href="/assets/style.css?v=999">

    <style>

body {
    background:#eef4ff;
    font-family:Arial,sans-serif;
    margin:0;
    color:#0f172a;
}


/* container HP */

.pilih-wrapper {

    width:100%;
    max-width:600px;

    margin:0 auto;

    padding:15px;

}



/* header */

.pilih-header {

    background:#2563eb;

    color:white;

    padding:22px;

    border-radius:20px;

    margin-bottom:20px;

}



.pilih-header h1 {

    margin:0 0 8px;

    font-size:26px;

}



.pilih-header p {

    margin:0;

    font-size:14px;

    opacity:.9;

}




/* grid */

.ujian-grid-pilih {

    display:block;

}



/* card */

.ujian-card-pilih {

    background:white;

    border-radius:20px;

    padding:22px;

    margin-bottom:15px;

    box-shadow:
    0 8px 20px rgba(0,0,0,.08);

}



.ujian-card-pilih h2 {

    margin:0 0 15px;

    color:#1e40af;

    font-size:21px;

}



.ujian-card-pilih p {

    font-size:14px;

    margin:8px 0;

}



/* badge */

.badge-aktif {

    display:inline-block;

    background:#16a34a;

    color:white;

    padding:5px 10px;

    border-radius:20px;

    font-size:11px;

}




/* tombol */

.btn-mulai {

    display:block;

    text-align:center;

    margin-top:18px;

    background:#2563eb;

    color:white;

    padding:15px;

    border-radius:14px;

    text-decoration:none;

    font-weight:bold;

    font-size:16px;

}



.btn-mulai:hover {

    background:#1e40af;

}



.btn-disabled {

    display:block;

    text-align:center;

    margin-top:18px;

    background:#cbd5e1;

    color:#475569;

    padding:15px;

    border-radius:14px;

}




@media(min-width:768px){


.pilih-wrapper {

    max-width:1100px;

    margin:40px auto;

}


.ujian-grid-pilih {

    display:grid;

    grid-template-columns:
    repeat(auto-fit,minmax(300px,1fr));

    gap:20px;

}


.pilih-header h1 {

    font-size:36px;

}


}

</style>
</head>
<body>

<div class="pilih-wrapper">
    <div class="pilih-header">
        <h1>Pilih Ujian</h1>
        <p>Silakan pilih ujian yang tersedia untuk kelas kamu.</p>
    </div>

    <div class="ujian-grid-pilih">
        <?php if (mysqli_num_rows($q) > 0) { ?>
            <?php while ($row = mysqli_fetch_assoc($q)) { 
                $paket_id = (int)$row['id'];

                $cek = mysqli_query($conn, "
                    SELECT id FROM sesi_ujian
                    WHERE user_id='$siswa_id'
                    AND paket_ujian_id='$paket_id'
                    AND status='selesai'
                    LIMIT 1
                ");

                $sudah = ($cek && mysqli_num_rows($cek) > 0);
            ?>

                <div class="ujian-card-pilih">
                    <h2>
                        <?php echo htmlspecialchars($row['nama_paket']); ?>
                        <span class="badge-aktif">Aktif</span>
                    </h2>

                    <p><strong>Mapel:</strong> <?php echo htmlspecialchars($row['nama_mapel'] ?? '-'); ?></p>
                    <p><strong>Durasi:</strong> <?php echo (int)$row['durasi_menit']; ?> menit</p>

                    <?php if ($sudah) { ?>
                        <span class="btn-disabled">Sudah Dikerjakan</span>
                    <?php } else { ?>
                        <a class="btn-mulai" href="/siswa/ujian.php?paket_id=<?php echo $paket_id; ?>">
                            Mulai Ujian
                        </a>
                    <?php } ?>
                </div>

            <?php } ?>
        <?php } else { ?>
            <div class="ujian-card-pilih">
                <h2>Belum Ada Ujian</h2>
                <p>Saat ini belum ada ujian aktif untuk kelas kamu.</p>
            </div>
        <?php } ?>
    </div>
</div>

</body>
</html>
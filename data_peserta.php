<?php
include __DIR__ . '/auth_admin.php';
include __DIR__ . '/../koneksi.php';

$data = mysqli_query($conn, "
    SELECT 
        u.*,
        k.nama_kelas,
        j.nama_jurusan,
        (
            SELECT s.status 
            FROM sesi_ujian s 
            WHERE s.user_id = u.id 
            ORDER BY s.id DESC 
            LIMIT 1
        ) AS status_ujian
    FROM users u
    LEFT JOIN kelas k ON u.kelas_id = k.id
    LEFT JOIN jurusan j ON u.jurusan_id = j.id
    ORDER BY j.nama_jurusan ASC, k.nama_kelas ASC, u.nama_lengkap ASC
");

if (!$data) {
    die("Query data peserta gagal: " . mysqli_error($conn));
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Peserta</title>
    <link rel="stylesheet" href="/assets/style.css?v=101">
</head>
<body>

<div class="admin-layout">
    <aside class="sidebar">
        <div class="sidebar-brand">
            <img src="/assets/logo.png?v=101" alt="Logo">
            <h2>Admin Panel</h2>
        </div>

      <nav class="sidebar-menu">
    <a href="/admin/admin.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'admin.php' ? 'active' : ''; ?>">Dashboard</a>

    <?php if ($admin_role == 'super_admin') { ?>
        <a href="/admin/data_jurusan.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'data_jurusan.php' ? 'active' : ''; ?>">Data Jurusan</a>
        <a href="/admin/data_kelas.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'data_kelas.php' ? 'active' : ''; ?>">Data Kelas</a>
        <a href="/admin/data_mapel.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'data_mapel.php' ? 'active' : ''; ?>">Data Mapel</a>
        <a href="/admin/data_guru.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'data_guru.php' ? 'active' : ''; ?>">Data Guru</a>
    <?php } ?>

    <a href="/admin/data_paket_ujian.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'data_paket_ujian.php' ? 'active' : ''; ?>">Paket Ujian</a>
    <a href="/admin/data_peserta.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'data_peserta.php' ? 'active' : ''; ?>">Data Peserta</a>
    <a href="/admin/tambah_soal.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'tambah_soal.php' ? 'active' : ''; ?>">Tambah Soal</a>
    <a href="/admin/import_soal.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'import_soal.php' ? 'active' : ''; ?>">Import Soal</a>
    <a href="/admin/data_soal.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'data_soal.php' ? 'active' : ''; ?>">Data Soal</a>
    <a href="/admin/bank_soal.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'bank_soal.php' ? 'active' : ''; ?>">Bank Soal</a>
    <a href="/admin/hasil.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'hasil.php' ? 'active' : ''; ?>">Hasil Ujian</a>

    <?php if ($admin_role == 'super_admin') { ?>
        <a href="/admin/pengaturan_ujian.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'pengaturan_ujian.php' ? 'active' : ''; ?>">Pengaturan Ujian</a>
    <?php } ?>

    <a href="/logout.php">Logout</a>
</nav>
    </aside>

    <main class="admin-content">
        <div class="page-header">
            <h1>Data Peserta</h1>
            <p>Kelola akun peserta berdasarkan kelas dan jurusan.</p>
        </div>

        <div class="top-actions">
            <a href="/admin/admin.php" class="btn-back">← Dashboard</a>
            <a href="/admin/tambah_peserta.php">+ Tambah Peserta</a>
            <a href="/admin/generate_peserta.php">+ Generate Peserta</a>
        </div>

        <div class="table-wrap">
            <table class="mobile-card">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>ID Peserta</th>
                        <th>Nama Lengkap</th>
                        <th>Kelas</th>
                        <th>Jurusan</th>
                        <th>Username</th>
                        <th>Password</th>
                        <th>Status Ujian</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1; 
                    while ($row = mysqli_fetch_assoc($data)) { 
                        $kelas = $row['nama_kelas'] ?? '-';
                        $jurusan = $row['nama_jurusan'] ?? '-';
                        $status = $row['status_ujian'] ?? '-';
                    ?>
                    <tr>
                        <td data-label="No"><?php echo $no; ?></td>
                        <td data-label="ID Peserta"><?php echo htmlspecialchars($row['id_peserta'] ?? '-'); ?></td>
                        <td data-label="Nama Lengkap"><?php echo htmlspecialchars($row['nama_lengkap'] ?? '-'); ?></td>
                        <td data-label="Kelas"><?php echo htmlspecialchars($kelas); ?></td>
                        <td data-label="Jurusan"><?php echo htmlspecialchars($jurusan); ?></td>
                        <td data-label="Username"><?php echo htmlspecialchars($row['username'] ?? '-'); ?></td>
                        <td data-label="Password"><?php echo htmlspecialchars($row['password'] ?? '-'); ?></td>
                        <td data-label="Status Ujian">
                            <?php
                            if ($status == 'selesai') {
                                echo '<span class="badge-danger">Selesai</span>';
                            } elseif ($status == 'sedang_ujian') {
                                echo '<span class="badge-warning">Sedang Ujian</span>';
                            } else {
                                echo '<span class="badge-success">Belum Ujian</span>';
                            }
                            ?>
                        </td>
                        <td data-label="Aksi">
                            <div class="action-group">
                                <a href="/admin/edit_peserta.php?id=<?php echo (int)$row['id']; ?>" class="btn-edit">Edit</a>
                                <a href="/admin/reset_peserta.php?id=<?php echo (int)$row['id']; ?>" class="btn-detail" onclick="return confirm('Reset peserta ini agar bisa ujian lagi?')">Reset</a>
                                <a href="/admin/hapus_peserta.php?id=<?php echo (int)$row['id']; ?>" class="btn-hapus" onclick="return confirm('Yakin hapus peserta ini?')">Hapus</a>
                            </div>
                        </td>
                    </tr>
                    <?php $no++; } ?>

                    <?php if (mysqli_num_rows($data) == 0) { ?>
                    <tr>
                        <td colspan="9" style="text-align:center;">Belum ada data peserta.</td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </main>
</div>

<script>
setInterval(function () {
    if (!document.hidden) {
        location.reload();
    }
}, 15000);
</script>

</body>
</html>
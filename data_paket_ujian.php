<?php
include __DIR__ . '/auth_admin.php';
include __DIR__ . '/../koneksi.php';

$where = "";

if (($admin_role ?? '') == 'guru') {
    $where = "WHERE p.mapel_id = '$admin_mapel_id'";
}

$data = mysqli_query($conn, "
    SELECT 
        p.*,
        m.nama_mapel,
        k.nama_kelas,
        j.nama_jurusan,
        a.nama_lengkap AS nama_guru
    FROM paket_ujian p
    LEFT JOIN mapel m ON p.mapel_id = m.id
    LEFT JOIN kelas k ON p.kelas_id = k.id
    LEFT JOIN jurusan j ON p.jurusan_id = j.id
    LEFT JOIN admin_users a ON p.guru_id = a.id
    $where
    ORDER BY p.id DESC
");

if (!$data) {
    die("Query paket ujian gagal: " . mysqli_error($conn));
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Paket Ujian</title>
    <link rel="stylesheet" href="/assets/style.css?v=800">
</head>
<body>

<div class="admin-layout">
    <aside class="sidebar">
        <div class="sidebar-brand">
            <img src="/assets/logo.png?v=800" alt="Logo">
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
            <h1>Data Paket Ujian</h1>
            <p>
                <?php if (($admin_role ?? '') == 'guru') { ?>
                    Menampilkan paket ujian sesuai mapel guru yang sedang login.
                <?php } else { ?>
                    Kelola semua paket ujian berdasarkan kelas, mapel, dan guru.
                <?php } ?>
            </p>
        </div>

        <div class="top-actions">
            <a href="/admin/admin.php" class="btn-back">← Dashboard</a>
            <a href="/admin/tambah_paket_ujian.php">+ Tambah Paket</a>
        </div>

        <div class="table-wrap">
            <table class="mobile-card">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Paket</th>
                        <th>Mapel</th>
                        <th>Kelas</th>
                        <th>Jurusan</th>
                        <th>Guru</th>
                        <th>Durasi</th>
                        <th>Jumlah Soal</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; while ($row = mysqli_fetch_assoc($data)) { ?>
                    <tr>
                        <td data-label="No"><?php echo $no++; ?></td>
                        <td data-label="Nama Paket"><?php echo htmlspecialchars($row['nama_paket']); ?></td>
                        <td data-label="Mapel"><?php echo htmlspecialchars($row['nama_mapel'] ?? '-'); ?></td>
                        <td data-label="Kelas"><?php echo htmlspecialchars($row['nama_kelas'] ?? '-'); ?></td>
                        <td data-label="Jurusan"><?php echo htmlspecialchars($row['nama_jurusan'] ?? '-'); ?></td>
                        <td data-label="Guru"><?php echo htmlspecialchars($row['nama_guru'] ?? '-'); ?></td>
                        <td data-label="Durasi"><?php echo (int)$row['durasi_menit']; ?> menit</td>
                        <td data-label="Jumlah Soal"><?php echo (int)$row['jumlah_soal']; ?></td>
                        <td data-label="Status">
                            <?php if ($row['status'] == 'aktif') { ?>
                                <span class="badge-success">Aktif</span>
                            <?php } else { ?>
                                <span class="badge-danger">Nonaktif</span>
                            <?php } ?>
                        </td>
                        <td data-label="Aksi">
                            <div class="action-group">
                                <a href="/admin/edit_paket_ujian.php?id=<?php echo (int)$row['id']; ?>" class="btn-edit">Edit</a>
                                <a href="/admin/hapus_paket_ujian.php?id=<?php echo (int)$row['id']; ?>" class="btn-hapus" onclick="return confirm('Hapus paket ujian ini?')">Hapus</a>
                            </div>
                        </td>
                    </tr>
                    <?php } ?>

                    <?php if (mysqli_num_rows($data) == 0) { ?>
                    <tr>
                        <td colspan="10" style="text-align:center;">Belum ada paket ujian.</td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </main>
</div>

</body>
</html>
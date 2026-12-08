<?php
include __DIR__ . '/auth_admin.php';
include __DIR__ . '/../koneksi.php';

if ($admin_role == 'guru') {
    $q_mapel = mysqli_query($conn, "
        SELECT * FROM mapel 
        WHERE id='$admin_mapel_id'
        LIMIT 1
    ");
} else {
    $q_mapel = mysqli_query($conn, "
        SELECT * FROM mapel 
        ORDER BY nama_mapel ASC
    ");
}

$q_kelas = mysqli_query($conn, "
    SELECT k.id, k.nama_kelas, j.nama_jurusan
    FROM kelas k
    LEFT JOIN jurusan j ON k.jurusan_id = j.id
    ORDER BY k.nama_kelas ASC
");

if ($admin_role == 'guru') {
    $q_guru = mysqli_query($conn, "
        SELECT id, nama_lengkap 
        FROM admin_users 
        WHERE id='$admin_id'
        LIMIT 1
    ");
} else {
    $q_guru = mysqli_query($conn, "
        SELECT id, nama_lengkap 
        FROM admin_users 
        WHERE role='guru'
        ORDER BY nama_lengkap ASC
    ");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Paket Ujian</title>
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
            <h1>Tambah Paket Ujian</h1>
            <p>Buat paket ujian berdasarkan kelas, mapel, guru, durasi, dan jumlah soal.</p>
        </div>

        <div class="top-actions">
            <a href="/admin/data_paket_ujian.php" class="btn-back">← Data Paket</a>
        </div>

        <div class="card">
            <form method="POST" action="/admin/proses_tambah_paket.php">
                <div class="form-group">
                    <label class="label">Nama Paket</label>
                    <input type="text" name="nama_paket" class="input" placeholder="Contoh: Ujian Matematika XII-A" required>
                </div>

                <div class="form-group">
                    <label class="label">Mata Pelajaran</label>
                    <select name="mapel_id" class="input" required>
                        <option value="">Pilih Mapel</option>
                        <?php while ($m = mysqli_fetch_assoc($q_mapel)) { ?>
                            <option value="<?php echo (int)$m['id']; ?>">
                                <?php echo htmlspecialchars($m['nama_mapel']); ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>

                <div class="form-group">
                    <label class="label">Kelas</label>
                    <select name="kelas_id" class="input" required>
                        <option value="">Pilih Kelas</option>
                        <?php while ($k = mysqli_fetch_assoc($q_kelas)) { ?>
                            <option value="<?php echo (int)$k['id']; ?>">
                                <?php echo htmlspecialchars($k['nama_kelas'] . ' - ' . ($k['nama_jurusan'] ?? 'Umum')); ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>

                <div class="form-group">
                    <label class="label">Guru</label>
                    <select name="guru_id" class="input" required>
                        <option value="">Pilih Guru</option>
                        <?php while ($g = mysqli_fetch_assoc($q_guru)) { ?>
                            <option value="<?php echo (int)$g['id']; ?>">
                                <?php echo htmlspecialchars($g['nama_lengkap']); ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>

                <div class="form-group">
                    <label class="label">Durasi Menit</label>
                    <input type="number" name="durasi_menit" class="input" value="60" min="1" required>
                </div>

                <div class="form-group">
                    <label class="label">Jumlah Soal</label>
                    <input type="number" name="jumlah_soal" class="input" value="10" min="1" required>
                </div>

                <div class="form-group">
                    <label class="label">Status</label>
                    <select name="status" class="input" required>
                        <option value="nonaktif">Nonaktif</option>
                        <option value="aktif">Aktif</option>
                    </select>
                </div>

                <button class="btn-login" type="submit">Simpan Paket</button>
            </form>
        </div>
    </main>
</div>

</body>
</html>
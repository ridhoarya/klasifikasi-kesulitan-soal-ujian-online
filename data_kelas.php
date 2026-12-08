<?php
include __DIR__ . '/auth_admin.php';
include __DIR__ . '/../koneksi.php';

if ($admin_role != 'super_admin') {
    header("Location: /admin/admin.php");
    exit;
}

$q_jurusan = mysqli_query($conn, "SELECT * FROM jurusan ORDER BY nama_jurusan ASC");

$data = mysqli_query($conn, "
    SELECT k.*, j.nama_jurusan
    FROM kelas k
    LEFT JOIN jurusan j ON k.jurusan_id = j.id
    ORDER BY k.id DESC
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Kelas</title>
    <link rel="stylesheet" href="/assets/style.css?v=700">
</head>
<body>

<div class="admin-layout">
    <aside class="sidebar">
        <div class="sidebar-brand">
            <img src="/assets/logo.png?v=700" alt="Logo">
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
            <h1>Data Kelas</h1>
            <p>Kelola kelas peserta ujian.</p>
        </div>

        <div class="top-actions">
            <a href="/admin/admin.php" class="btn-back">← Dashboard</a>
        </div>

        <div class="master-card">
            <form method="POST" action="/admin/proses_tambah_kelas.php" class="master-form two-input">
                <input type="text" name="nama_kelas" class="input" placeholder="Contoh: XII-C" required>

                <select name="jurusan_id" class="input" required>
                    <option value="">Pilih Jurusan</option>
                    <?php while ($j = mysqli_fetch_assoc($q_jurusan)) { ?>
                        <option value="<?php echo (int)$j['id']; ?>">
                            <?php echo htmlspecialchars($j['nama_jurusan']); ?>
                        </option>
                    <?php } ?>
                </select>

                <button type="submit" class="btn-login">Tambah</button>
            </form>
        </div>

        <div class="master-card">
            <table class="master-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kelas</th>
                        <th>Jurusan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; while ($row = mysqli_fetch_assoc($data)) { ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td><?php echo htmlspecialchars($row['nama_kelas']); ?></td>
                        <td><?php echo htmlspecialchars($row['nama_jurusan'] ?? '-'); ?></td>
                        <td>
                            <a class="btn-delete-small" href="/admin/hapus_kelas.php?id=<?php echo (int)$row['id']; ?>" onclick="return confirm('Hapus kelas ini?')">Hapus</a>
                        </td>
                    </tr>
                    <?php } ?>

                    <?php if (mysqli_num_rows($data) == 0) { ?>
                    <tr>
                        <td colspan="4" style="text-align:center;">Belum ada data kelas.</td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </main>
</div>

</body>
</html>
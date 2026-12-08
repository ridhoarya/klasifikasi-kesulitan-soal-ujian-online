<?php
include __DIR__ . '/auth_admin.php';
if ($admin_role != 'super_admin') {
    die("Akses ditolak.");
}
include __DIR__ . '/../koneksi.php';

$data = mysqli_query($conn, "SELECT * FROM admin_users ORDER BY id DESC");

if (!$data) {
    die("Query guru gagal: " . mysqli_error($conn));
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Guru</title>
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
            <h1>Data Guru</h1>
            <p>Kelola akun guru dan admin.</p>
        </div>

        <div class="top-actions">
            <a href="/admin/admin.php" class="btn-back">← Dashboard</a>
        </div>

        <div class="master-card">
            <form method="POST" action="/admin/proses_tambah_guru.php" class="master-form two-input">
                <input type="text" name="nama_lengkap" class="input" placeholder="Nama Lengkap" required>
                <input type="text" name="username" class="input" placeholder="Username" required>
                <input type="password" name="password" class="input" placeholder="Password" required>

                <select name="role" class="input" required>
                    <option value="guru">Guru</option>
                    <option value="operator">Operator</option>
                    <option value="super_admin">Super Admin</option>
                </select>

                <button type="submit" class="btn-login">Tambah</button>
            </form>
        </div>

        <div class="master-card">
            <table class="master-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Lengkap</th>
                        <th>Username</th>
                        <th>Password</th>
                        <th>Role</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; while ($row = mysqli_fetch_assoc($data)) { ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td><?php echo htmlspecialchars($row['nama_lengkap']); ?></td>
                        <td><?php echo htmlspecialchars($row['username']); ?></td>
                        <td><?php echo htmlspecialchars($row['password']); ?></td>
                        <td><?php echo htmlspecialchars($row['role']); ?></td>
                        <td>
                            <a class="btn-delete-small" href="/admin/hapus_guru.php?id=<?php echo (int)$row['id']; ?>" onclick="return confirm('Hapus guru/admin ini?')">Hapus</a>
                        </td>
                    </tr>
                    <?php } ?>

                    <?php if (mysqli_num_rows($data) == 0) { ?>
                    <tr>
                        <td colspan="6" style="text-align:center;">Belum ada data guru.</td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </main>
</div>

</body>
</html>
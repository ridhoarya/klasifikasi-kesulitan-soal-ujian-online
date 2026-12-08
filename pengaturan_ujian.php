<?php
include __DIR__ . '/auth_admin.php';
include __DIR__ . '/../koneksi.php';

$q = mysqli_query($conn, "SELECT * FROM pengaturan_ujian ORDER BY id DESC LIMIT 1");
$data = mysqli_fetch_assoc($q);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $durasi_menit = (int)($_POST['durasi_menit'] ?? 60);
    $jumlah_soal = (int)($_POST['jumlah_soal'] ?? 10);
    $status_ujian = mysqli_real_escape_string($conn, $_POST['status_ujian'] ?? 'nonaktif');

    if ($durasi_menit <= 0) $durasi_menit = 60;
    if ($jumlah_soal <= 0) $jumlah_soal = 10;

    if ($data) {
        mysqli_query($conn, "UPDATE pengaturan_ujian SET 
            durasi_menit='$durasi_menit',
            jumlah_soal='$jumlah_soal',
            status_ujian='$status_ujian'
            WHERE id='" . (int)$data['id'] . "'");
    } else {
        mysqli_query($conn, "INSERT INTO pengaturan_ujian 
            (durasi_menit, jumlah_soal, status_ujian)
            VALUES ('$durasi_menit', '$jumlah_soal', '$status_ujian')");
    }

    header("Location: /admin/pengaturan_ujian.php?success=1");
    exit;
}

$durasi = $data['durasi_menit'] ?? 60;
$jumlah = $data['jumlah_soal'] ?? 10;
$status = $data['status_ujian'] ?? 'nonaktif';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan Ujian</title>
    <link rel="stylesheet" href="/assets/style.css?v=300">
</head>
<body>

<div class="admin-layout">
    <aside class="sidebar">
        <div class="sidebar-brand">
            <img src="/assets/logo.png?v=300" alt="Logo">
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
</nav>
    </aside>

    <main class="admin-content">
        <div class="page-header">
            <h1>Pengaturan Ujian</h1>
            <p>Atur durasi, jumlah soal, status ujian, dan reset sesi ujian.</p>
        </div>

        <div class="top-actions">
            <a href="/admin/admin.php" class="btn-back">← Dashboard</a>
            <a href="/admin/hasil.php">Lihat Hasil</a>
            <a href="/admin/data_peserta.php">Data Peserta</a>
            <a href="/admin/data_soal.php">Data Soal</a>
        </div>

        <?php if (isset($_GET['success'])) { ?>
            <div class="card alert-success">Pengaturan ujian berhasil disimpan.</div>
        <?php } ?>

        <?php if (isset($_GET['reset'])) { ?>
            <div class="card alert-success">Reset berhasil dilakukan.</div>
        <?php } ?>

        <div class="card">
            <h2>Pengaturan Utama</h2>

            <form method="POST">
                <div class="form-group">
                    <label class="label">Durasi Ujian Menit</label>
                    <input type="number" name="durasi_menit" class="input" min="1" value="<?php echo (int)$durasi; ?>" required>
                </div>

                <div class="form-group">
                    <label class="label">Jumlah Soal Ditampilkan</label>
                    <input type="number" name="jumlah_soal" class="input" min="1" value="<?php echo (int)$jumlah; ?>" required>
                </div>

                <div class="form-group">
                    <label class="label">Status Ujian</label>
                    <select name="status_ujian" class="input" required>
                        <option value="aktif" <?php echo ($status == 'aktif') ? 'selected' : ''; ?>>Aktif</option>
                        <option value="nonaktif" <?php echo ($status == 'nonaktif') ? 'selected' : ''; ?>>Nonaktif</option>
                    </select>
                </div>

                <button type="submit" class="btn-login">Simpan Pengaturan</button>
            </form>
        </div>

        <div class="card">
            <h2>Manajemen Ujian</h2>
            <p class="muted-text">Gunakan tombol ini untuk mengelola ujian dengan cepat.</p>

            <div class="manage-grid">
                <a href="/admin/set_status_ujian.php?status=aktif" class="manage-btn green"
                   onclick="return confirm('Aktifkan ujian sekarang?')">
                    Aktifkan Ujian
                </a>

                <a href="/admin/set_status_ujian.php?status=nonaktif" class="manage-btn gray"
                   onclick="return confirm('Nonaktifkan ujian sekarang?')">
                    Nonaktifkan Ujian
                </a>

                <a href="/admin/reset_semua_sesi.php" class="manage-btn orange"
                   onclick="return confirm('Reset semua sesi ujian? Peserta bisa mengerjakan ulang.')">
                    Reset Semua Sesi
                </a>

                <a href="/admin/reset_semua_hasil.php" class="manage-btn red"
                   onclick="return confirm('Hapus semua hasil ujian? Data nilai akan hilang.')">
                    Hapus Semua Hasil
                </a>
            </div>
        </div>
    </main>
</div>

</body>
</html>
<?php
include __DIR__ . '/auth_admin.php';
include __DIR__ . '/../koneksi.php';

$id = (int)($_GET['id'] ?? 0);

$q = mysqli_query($conn, "SELECT * FROM paket_ujian WHERE id='$id' LIMIT 1");
if (!$q || mysqli_num_rows($q) == 0) {
    die("Paket ujian tidak ditemukan.");
}

$data = mysqli_fetch_assoc($q);

$q_mapel = mysqli_query($conn, "SELECT * FROM mapel ORDER BY nama_mapel ASC");

$q_kelas = mysqli_query($conn, "
    SELECT k.id, k.nama_kelas, j.nama_jurusan
    FROM kelas k
    LEFT JOIN jurusan j ON k.jurusan_id = j.id
    ORDER BY k.nama_kelas ASC
");

$q_guru = mysqli_query($conn, "SELECT * FROM admin_users ORDER BY nama_lengkap ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Paket Ujian</title>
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
    <a href="/admin/admin.php">Dashboard</a>

    <?php if ($admin_role == 'super_admin') { ?>
        <a href="/admin/data_jurusan.php">Data Jurusan</a>
        <a href="/admin/data_kelas.php">Data Kelas</a>
        <a href="/admin/data_mapel.php">Data Mapel</a>
        <a href="/admin/data_guru.php">Data Guru</a>
    <?php } ?>

    <a href="/admin/data_paket_ujian.php">Paket Ujian</a>
    <a href="/admin/data_peserta.php">Data Peserta</a>
    <a href="/admin/tambah_soal.php">Tambah Soal</a>
    <a href="/admin/data_soal.php">Data Soal</a>
    <a href="/admin/bank_soal.php">Bank Soal</a>
    <a href="/admin/hasil.php">Hasil Ujian</a>

    <?php if ($admin_role == 'super_admin') { ?>
        <a href="/admin/pengaturan_ujian.php">Pengaturan Ujian</a>
    <?php } ?>

    <a href="/logout.php">Logout</a>
</nav>
    </aside>

    <main class="admin-content">
        <div class="page-header">
            <h1>Edit Paket Ujian</h1>
            <p>Ubah data paket ujian.</p>
        </div>

        <div class="top-actions">
            <a href="/admin/data_paket_ujian.php" class="btn-back">← Kembali</a>
        </div>

        <div class="card">
            <form method="POST" action="/admin/update_paket_ujian.php">
                <input type="hidden" name="id" value="<?php echo (int)$data['id']; ?>">

                <div class="form-group">
                    <label class="label">Nama Paket</label>
                    <input type="text" name="nama_paket" class="input" value="<?php echo htmlspecialchars($data['nama_paket']); ?>" required>
                </div>

                <div class="form-group">
                    <label class="label">Mata Pelajaran</label>
                    <select name="mapel_id" class="input" required>
                        <option value="">Pilih Mapel</option>
                        <?php while ($m = mysqli_fetch_assoc($q_mapel)) { ?>
                            <option value="<?php echo (int)$m['id']; ?>" <?php echo ((int)$data['mapel_id'] == (int)$m['id']) ? 'selected' : ''; ?>>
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
                            <option value="<?php echo (int)$k['id']; ?>" <?php echo ((int)$data['kelas_id'] == (int)$k['id']) ? 'selected' : ''; ?>>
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
                            <option value="<?php echo (int)$g['id']; ?>" <?php echo ((int)$data['guru_id'] == (int)$g['id']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($g['nama_lengkap']); ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>

                <div class="form-group">
                    <label class="label">Durasi Menit</label>
                    <input type="number" name="durasi_menit" class="input" value="<?php echo (int)$data['durasi_menit']; ?>" required>
                </div>

                <div class="form-group">
                    <label class="label">Jumlah Soal</label>
                    <input type="number" name="jumlah_soal" class="input" value="<?php echo (int)$data['jumlah_soal']; ?>" required>
                </div>

                <div class="form-group">
                    <label class="label">Status</label>
                    <select name="status" class="input" required>
                        <option value="aktif" <?php echo ($data['status'] == 'aktif') ? 'selected' : ''; ?>>Aktif</option>
                        <option value="nonaktif" <?php echo ($data['status'] == 'nonaktif') ? 'selected' : ''; ?>>Nonaktif</option>
                    </select>
                </div>

                <button type="submit" class="btn-login">Update Paket</button>
            </form>
        </div>
    </main>
</div>

</body>
</html>
<?php
include __DIR__ . '/auth_admin.php';
include __DIR__ . '/../koneksi.php';

$q_kelas = mysqli_query($conn, "
    SELECT k.id, k.nama_kelas, j.nama_jurusan
    FROM kelas k
    LEFT JOIN jurusan j ON k.jurusan_id = j.id
    ORDER BY k.nama_kelas ASC
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Generate Peserta</title>
    <link rel="stylesheet" href="/assets/style.css?v=211">
</head>
<body>

<div class="admin-layout">
    <aside class="sidebar">
        <div class="sidebar-brand">
            <img src="/assets/logo.png?v=211" alt="Logo">
            <h2>Admin Panel</h2>
        </div>

        <nav class="sidebar-menu">
            <a href="/admin/admin.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'admin.php' ? 'active' : ''; ?>">Dashboard</a>

            <?php if ($admin_role == 'super_admin') { ?>
                <a href="/admin/data_jurusan.php">Data Jurusan</a>
                <a href="/admin/data_kelas.php">Data Kelas</a>
                <a href="/admin/data_mapel.php">Data Mapel</a>
                <a href="/admin/data_guru.php">Data Guru</a>
            <?php } ?>

            <a href="/admin/data_paket_ujian.php">Paket Ujian</a>
            <a href="/admin/data_peserta.php" class="active">Data Peserta</a>
            <a href="/admin/tambah_soal.php">Tambah Soal</a>
            <a href="/admin/import_soal.php">Import Soal</a>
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
            <h1>Generate Peserta Massal</h1>
            <p>Buat banyak akun peserta sekaligus dengan ID dan password bebas.</p>
        </div>

        <div class="top-actions">
            <a href="/admin/data_peserta.php" class="btn-back">← Kembali</a>
        </div>

        <div class="card">
            <p>
                <strong>Contoh:</strong> Prefix <strong>X</strong>, mulai dari <strong>1</strong>, jumlah <strong>4</strong><br>
                Hasil: <strong>X1, X2, X3, X4</strong>
            </p>

            <form action="/admin/proses_generate_peserta.php" method="POST">
                <div class="form-group">
                    <label class="label">Prefix ID</label>
                    <input type="text" name="prefix" class="input" placeholder="Contoh: X" required>
                </div>

                <div class="form-group">
                    <label class="label">Mulai Dari Angka</label>
                    <input type="number" name="mulai" class="input" min="1" placeholder="Contoh: 1" required>
                </div>

                <div class="form-group">
                    <label class="label">Jumlah Peserta</label>
                    <input type="number" name="jumlah" class="input" min="1" placeholder="Contoh: 30" required>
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
                    <label class="label">Password Default</label>
                    <input type="text" name="password" class="input" placeholder="Contoh: 1234" required>
                </div>

                <button type="submit" class="btn-login" style="background: #16a34a;">Generate Peserta</button>
            </form>
        </div>
    </main>
</div>

</body>
</html>
<?php
include __DIR__ . '/auth_admin.php';
include __DIR__ . '/../koneksi.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
    <link rel="stylesheet" href="/assets/style.css?v=300">
</head>
<body>

<div class="admin-layout">
    <aside class="sidebar">
        <div class="sidebar-brand">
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
    <a href="/admin/dashboard_analisis.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'dashboard_analisis.php' ? 'active' : ''; ?>">Analisis Kesulitan Soal</a>
    <a href="/admin/dashboard_ml.php"class="<?php echo basename($_SERVER['PHP_SELF'])=='dashboard_ml.php'?'active':'';?>">Dashboard ML</a>
    <a href="/admin/import_evaluasi_ml.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'import_evaluasi_ml.php' ? 'active' : ''; ?>">Import Evaluasi ML</a>
    <a href="/admin/export_dataset_ml.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'export_dataset_ml.php' ? 'active' : ''; ?>">Export Dataset ML</a>
    <a href="/admin/export_dataset_siswa_ml.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'export_dataset_siswa_ml.php' ? 'active' : ''; ?>">Export Dataset Siswa</a>
    <a href="/admin/import_hasil_ml.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'import_hasil_ml.php' ? 'active' : ''; ?>">Import Hasil ML</a>
    <a href="/admin/hasil_ml.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'hasil_ml.php' ? 'active' : ''; ?>">Hasil Prediksi ML</a>
    <a href="/admin/evaluasi_ml.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'evaluasi_ml.php' ? 'active' : ''; ?>">Evaluasi Model ML</a>
    <a href="/admin/grafik_ml.php">Grafik Evaluasi ML</a>
    <a href="/admin/distribusi_ml.php">Distribusi Kesulitan Soal</a>
    <a href="detail_ml.php">Detail Analisis ML</a>
    <a href="confusion_matrix.php">Confusion Matrix ML</a>
    <a href="generate_dataset.php"onclick="return confirm('Generate ulang dataset ML?')">Generate Dataset ML</a>
    <a href="prediksi_ml.php"onclick="return confirm('Jalankan prediksi ulang ML?')">Training Random Forest</a>


    
    <?php if ($admin_role == 'super_admin') { ?>
        <a href="/admin/pengaturan_ujian.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'pengaturan_ujian.php' ? 'active' : ''; ?>">Pengaturan Ujian</a>
    <?php } ?>

    <a href="/logout.php">Logout</a>
</nav>
    </aside>

    <main class="admin-content">
        <div class="admin-topbar">
            <h1>Dashboard Admin</h1>
            <p>Halo. <?php echo htmlspecialchars($_SESSION['username']);?>Kelola ujian, bank soal, hasil peserta, dan analisis kualitas soal.</p>
        </div>

        <div class="dashboard-grid">

    <?php if ($admin_role == 'super_admin') { ?>
        <div class="dashboard-card">
            <h3>Data Jurusan</h3>
            <p>Kelola data jurusan sekolah.</p>
            <a href="/admin/data_jurusan.php">Buka Menu</a>
        </div>

        <div class="dashboard-card">
            <h3>Data Kelas</h3>
            <p>Kelola data kelas peserta ujian.</p>
            <a href="/admin/data_kelas.php">Buka Menu</a>
        </div>

        <div class="dashboard-card">
            <h3>Data Mapel</h3>
            <p>Kelola mata pelajaran.</p>
            <a href="/admin/data_mapel.php">Buka Menu</a>
        </div>

        <div class="dashboard-card">
            <h3>Data Guru</h3>
            <p>Kelola akun guru dan admin.</p>
            <a href="/admin/data_guru.php">Buka Menu</a>
        </div>
    <?php } ?>

    <div class="dashboard-card">
        <h3>Paket Ujian</h3>
        <p>Kelola paket ujian berdasarkan kelas dan mapel.</p>
        <a href="/admin/data_paket_ujian.php">Buka Menu</a>
    </div>

    <div class="dashboard-card">
        <h3>Data Peserta</h3>
        <p>Tambah, edit, reset, dan hapus akun peserta ujian.</p>
        <a href="/admin/data_peserta.php">Buka Menu</a>
    </div>

    <div class="dashboard-card">
        <h3>Tambah Soal</h3>
        <p>Masukkan soal pilihan ganda, termasuk soal bergambar.</p>
        <a href="/admin/tambah_soal.php">Buka Menu</a>
    </div>

    <div class="dashboard-card">
        <h3>Import Soal</h3>
        <p>Import soal massal dari format Word/copy paste.</p>
        <a href="/admin/import_soal.php">Buka Menu</a>
    </div>

    <div class="dashboard-card">
        <h3>Data Soal</h3>
        <p>Lihat, edit, dan hapus soal yang sudah dimasukkan.</p>
        <a href="/admin/data_soal.php">Buka Menu</a>
    </div>
    
    <div class="dashboard-card">
        <h3>Bank Soal</h3>
        <p>Gudang soal untuk pencarian, filter, dan preview soal.</p>
        <a href="/admin/bank_soal.php">Buka Menu</a>
    </div>

    <div class="dashboard-card">
        <h3>Hasil Ujian</h3>
        <p>Lihat nilai peserta dan export hasil ujian.</p>
        <a href="/admin/hasil.php">Buka Menu</a>
    </div>
  <div class="dashboard-card">

    <h3>
        Analisis Kesulitan Soal
    </h3>

    <p>
        Analisis tingkat kesulitan soal berdasarkan 
        persentase jawaban benar dan salah peserta.
    </p>

    <a href="/admin/analisis/dashboard_analisis.php">
        Buka Menu
    </a>

</div>



<div class="dashboard-card">

    <h3>
        Dataset Machine Learning
    </h3>

    <p>
        Export data kesulitan soal untuk proses klasifikasi machine learning.
    </p>

    <a href="/admin/export_dataset_ml.php">
        Download CSV
    </a>

</div>



<div class="dashboard-card">

    <h3>
        Hasil Prediksi ML
    </h3>

    <p>
        Klasifikasi tingkat kesulitan soal menggunakan Machine Learning.
    </p>

    <a href="/admin/hasil_ml.php">
        Buka Menu
    </a>

</div>

<div class="dashboard-card">

<h3>
Evaluasi Model ML
</h3>

<p>
Perbandingan performa algoritma klasifikasi.
</p>


<a href="/admin/evaluasi_ml.php">
Buka Menu
</a>

</div>

<div class="dashboard-card">

<h3>
Grafik Model ML
</h3>

<p>
Visualisasi perbandingan performa algoritma.
</p>


<a href="/admin/grafik_ml.php">
Buka Grafik
</a>

</div>

</div>

    <?php if ($admin_role == 'super_admin') { ?>
        <div class="dashboard-card">
            <h3>Pengaturan Ujian</h3>
            <p>Atur durasi, jumlah soal, dan status aktif ujian.</p>
            <a href="/admin/pengaturan_ujian.php">Buka Menu</a>
        </div>
    <?php } ?>

    <div class="dashboard-card">
        <h3>Logout</h3>
        <p>Keluar dari panel dengan aman.</p>
        <a href="/logout.php">Keluar</a>
    </div>

</div>

    </main>
</div>

</body>
</html>
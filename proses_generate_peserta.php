<?php
include __DIR__ . '/auth_admin.php';
include __DIR__ . '/../koneksi.php';

$prefix = strtoupper(trim($_POST['prefix'] ?? ''));
$mulai = (int)($_POST['mulai'] ?? 1);
$jumlah = (int)($_POST['jumlah'] ?? 0);
$kelas_id = (int)($_POST['kelas_id'] ?? 0);
$password = mysqli_real_escape_string($conn, trim($_POST['password'] ?? ''));

if ($prefix == '' || $mulai <= 0 || $jumlah <= 0 || $kelas_id <= 0 || $password == '') {
    die("Data generate tidak lengkap.");
}

$qKelas = mysqli_query($conn, "
    SELECT k.nama_kelas, k.jurusan_id
    FROM kelas k
    WHERE k.id='$kelas_id'
    LIMIT 1
");

if (!$qKelas || mysqli_num_rows($qKelas) == 0) {
    die("Kelas tidak ditemukan.");
}

$dKelas = mysqli_fetch_assoc($qKelas);

$kelas = mysqli_real_escape_string($conn, $dKelas['nama_kelas']);
$jurusan_id = (int)($dKelas['jurusan_id'] ?? 0);

$berhasil = 0;
$duplikat = 0;
$gagal = 0;

for ($i = $mulai; $i < ($mulai + $jumlah); $i++) {

    // ID TANPA 00
    $id_peserta = $prefix . $i;

    $id_peserta_sql = mysqli_real_escape_string($conn, $id_peserta);
    $username = $id_peserta_sql;
    $nama_lengkap = mysqli_real_escape_string($conn, 'Nama Peserta ' . $id_peserta);

    $cek = mysqli_query($conn, "
        SELECT id FROM users 
        WHERE id_peserta='$id_peserta_sql' 
        LIMIT 1
    ");

    if ($cek && mysqli_num_rows($cek) > 0) {
        $duplikat++;
        continue;
    }

    $q = mysqli_query($conn, "
        INSERT INTO users 
        (id_peserta, username, password, nama_lengkap, kelas, kelas_id, jurusan_id)
        VALUES 
        ('$id_peserta_sql', '$username', '$password', '$nama_lengkap', '$kelas', '$kelas_id', '$jurusan_id')
    ");

    if ($q) {
        $berhasil++;
    } else {
        $gagal++;
    }
}

echo "<script>
alert('Generate selesai. Berhasil: $berhasil, Duplikat dilewati: $duplikat, Gagal: $gagal');
window.location='/admin/data_peserta.php';
</script>";
exit;
?>
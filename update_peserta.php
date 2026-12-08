 <?php
include __DIR__ . '/auth_admin.php';
include __DIR__ . '/../koneksi.php';

$id = (int)($_POST['id'] ?? 0);
$id_peserta = mysqli_real_escape_string($conn, trim($_POST['id_peserta'] ?? ''));
$nama_lengkap = mysqli_real_escape_string($conn, trim($_POST['nama_lengkap'] ?? ''));
$kelas = mysqli_real_escape_string($conn, trim($_POST['kelas'] ?? ''));
$password = mysqli_real_escape_string($conn, trim($_POST['password'] ?? ''));

if ($id <= 0 || $id_peserta == '' || $nama_lengkap == '' || $kelas == '' || $password == '') {
    die("Data peserta tidak lengkap.");
}

$cek = mysqli_query($conn, "SELECT id FROM users WHERE id_peserta='$id_peserta' AND id!='$id' LIMIT 1");
if ($cek && mysqli_num_rows($cek) > 0) {
    echo "<script>alert('ID Peserta sudah digunakan peserta lain.'); window.location='/admin/edit_peserta.php?id=$id';</script>";
    exit;
}

$username = $id_peserta;

$q = mysqli_query($conn, "UPDATE users SET
    id_peserta='$id_peserta',
    username='$username',
    nama_lengkap='$nama_lengkap',
    kelas='$kelas',
    password='$password'
    WHERE id='$id'");

if (!$q) {
    die("Gagal update peserta: " . mysqli_error($conn));
}

header("Location: /admin/data_peserta.php");
exit;
?>
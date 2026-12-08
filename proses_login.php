<?php
session_start();
include __DIR__ . '/../koneksi.php';

$id_peserta = mysqli_real_escape_string($conn, trim($_POST['id_peserta'] ?? ''));
$password = mysqli_real_escape_string($conn, trim($_POST['password'] ?? ''));

if ($id_peserta == '' || $password == '') {
    die("ID peserta atau password kosong.");
}

$data = mysqli_query($conn, "SELECT * FROM users 
    WHERE id_peserta='$id_peserta' 
    AND password='$password' 
    LIMIT 1");

if (!$data) {
    die("Query siswa gagal: " . mysqli_error($conn));
}

if (mysqli_num_rows($data) > 0) {
    $user = mysqli_fetch_assoc($data);
    $user_id = (int)$user['id'];

    $cek_selesai = mysqli_query($conn, "SELECT id FROM sesi_ujian 
        WHERE user_id='$user_id' 
        AND status='selesai' 
        LIMIT 1");

    $_SESSION['siswa_id'] = $user_id;
    $_SESSION['siswa_nama'] = $user['nama_lengkap'];
    $_SESSION['siswa_id_peserta'] = $user['id_peserta'];
    $_SESSION['siswa_username'] = $user['username'];
    $_SESSION['siswa_kelas_id'] = $user['kelas_id'];
    $_SESSION['siswa_jurusan_id'] = $user['jurusan_id'];

    header("Location: /siswa/pilih_ujian.php");
    exit;
}

echo "<script>alert('ID Peserta atau Password salah!'); window.location='login.html';</script>";
exit;
?>
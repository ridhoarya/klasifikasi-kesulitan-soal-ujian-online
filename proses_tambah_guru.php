<?php
include __DIR__ . '/auth_admin.php';
include __DIR__ . '/../koneksi.php';

$nama_lengkap = mysqli_real_escape_string($conn, trim($_POST['nama_lengkap'] ?? ''));
$username = mysqli_real_escape_string($conn, trim($_POST['username'] ?? ''));
$password = mysqli_real_escape_string($conn, trim($_POST['password'] ?? ''));
$role = mysqli_real_escape_string($conn, trim($_POST['role'] ?? 'guru'));
$mapel_id = (int)($_POST['mapel_id'] ?? 0);

if ($nama_lengkap == '' || $username == '' || $password == '' || $role == '') {
    die("Data guru belum lengkap.");
}

if (!in_array($role, ['guru', 'super_admin'])) {
    die("Role tidak valid.");
}

$cek = mysqli_query($conn, "
    SELECT id FROM admin_users 
    WHERE username='$username' 
    LIMIT 1
");

if (!$cek) {
    die("Cek username gagal: " . mysqli_error($conn));
}

if (mysqli_num_rows($cek) > 0) {
    echo "<script>
        alert('Username sudah digunakan.');
        window.location='/admin/data_guru.php';
    </script>";
    exit;
}

$q = mysqli_query($conn, "
    INSERT INTO admin_users 
    (nama_lengkap, username, password, role, mapel_id)
    VALUES
    ('$nama_lengkap', '$username', '$password', '$role', '$mapel_id')
");

if (!$q) {
    die("Gagal tambah guru: " . mysqli_error($conn));
}

echo "<script>
    alert('Guru berhasil ditambahkan.');
    window.location='/admin/data_guru.php';
</script>";
exit;
?>
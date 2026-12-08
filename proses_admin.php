<?php
session_start();

ini_set('display_errors', 0);
error_reporting(0);
error_reporting(E_ALL);

include __DIR__ . '/../koneksi.php';

if (!isset($conn) && isset($koneksi)) {
    $conn = $koneksi;
}

if (!isset($conn) || !$conn) {
    die("Koneksi database tidak tersedia.");
}

$username = trim($_POST['username'] ?? '');
$password = trim($_POST['password'] ?? '');

if ($username === '' || $password === '') {
    die("Username atau password kosong.");
}

$stmt = mysqli_prepare($conn, "
    SELECT id, nama_lengkap, username, role, mapel_id
    FROM admin_users
    WHERE username = ?
    AND password = ?
    LIMIT 1
");

if (!$stmt) {
    die("Prepare query login gagal: " . mysqli_error($conn));
}

mysqli_stmt_bind_param($stmt, "ss", $username, $password);
mysqli_stmt_execute($stmt);
mysqli_stmt_store_result($stmt);

if (mysqli_stmt_num_rows($stmt) > 0) {
    mysqli_stmt_bind_result(
        $stmt,
        $id,
        $nama_lengkap,
        $db_username,
        $role,
        $mapel_id
    );

    mysqli_stmt_fetch($stmt);

    $_SESSION['login_admin'] = true;
    $_SESSION['admin_id'] = $id;
    $_SESSION['admin_nama'] = $nama_lengkap;
    $_SESSION['admin_username'] = $db_username;
    $_SESSION['admin_role'] = $role;
    $_SESSION['admin_mapel_id'] = $mapel_id ?? 0;

    header("Location: /admin/admin.php");
    exit;
}

echo "<script>
    alert('Username atau password salah!');
    window.location='/admin/login_admin.html';
</script>";
exit;
?>
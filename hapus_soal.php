<?php
include __DIR__ . '/auth_admin.php';
include __DIR__ . '/../koneksi.php';
?>
<?php
include 'koneksi.php';

$id = $_GET['id'];

mysqli_query($conn, "DELETE FROM soal WHERE id='$id'");

header("Location: admin.php");
?>
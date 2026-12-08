<?php
include __DIR__ . '/auth_admin.php';
include __DIR__ . '/../koneksi.php';
?>
}

$pertanyaan = $_POST['pertanyaan'];
$a = $_POST['a'];
$b = $_POST['b'];
$c = $_POST['c'];
$d = $_POST['d'];
$jawaban_benar = $_POST['jawaban_benar'];

mysqli_query($conn, "INSERT INTO soal (pertanyaan, opsi_a, opsi_b, opsi_c, opsi_d, jawaban_benar)
VALUES ('$pertanyaan', '$a', '$b', '$c', '$d', '$jawaban_benar')");

header("Location: data_soal.php");
exit;
?>
<?php

include __DIR__.'/auth_admin.php';
include __DIR__.'/../koneksi.php';


$paket=mysqli_query($conn,"
SELECT id,nama_paket
FROM paket_ujian
ORDER BY id DESC
");

?>


<!DOCTYPE html>
<html>

<head>

<title>Import Soal Word</title>

<link rel="stylesheet" href="/assets/style.css?v=701">

</head>


<body>


<div class="admin-layout">


<aside class="sidebar">

<div class="sidebar-brand">

<img src="/assets/logo.png">

<h2>Admin Panel</h2>

</div>

</aside>



<main class="admin-content">


<h1>Import Soal PG</h1>


<div class="card">


<form action="proses_import_soal.php"
method="POST"
enctype="multipart/form-data">


<label>Paket Ujian</label>

<select name="paket_ujian_id" required>

<option value="">
-- Pilih Paket Ujian --
</option>


<?php

$qpaket=mysqli_query($conn,"
SELECT 
p.id,
p.nama_paket,
k.nama_kelas
FROM paket_ujian p
LEFT JOIN kelas k 
ON p.kelas_id=k.id
WHERE p.status='aktif'
");


while($p=mysqli_fetch_assoc($qpaket)){

?>

<option value="<?= $p['id']; ?>">

<?= $p['nama_paket']; ?> -
<?= $p['nama_kelas']; ?>

</option>


<?php } ?>

</select>


<br>


<input type="file"
name="file_soal"
accept=".docx"
required>


<button>
Import Soal
</button>


</form>


</div>



<div class="card">


<h3>
Format Word
</h3>


<pre>

1. Nilai dari 25 + 37 adalah ....

A. 52
B. 62
C. 72
D. 82

Jawaban: B


2. Hasil dari 8 × 7 adalah ....

A. 48
B. 54
C. 56
D. 64

Jawaban: C

</pre>


</div>



</main>


</div>


</body>

</html>
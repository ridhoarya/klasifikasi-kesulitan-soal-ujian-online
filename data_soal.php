<?php

include __DIR__ . '/auth_admin.php';
include __DIR__ . '/../koneksi.php';


$data=mysqli_query($conn,"

SELECT 

soal.*,

paket_ujian.nama_paket,

kelas.nama_kelas,

jurusan.nama_jurusan


FROM soal


LEFT JOIN paket_ujian

ON soal.paket_ujian_id = paket_ujian.id


LEFT JOIN kelas

ON paket_ujian.kelas_id = kelas.id


LEFT JOIN jurusan

ON paket_ujian.jurusan_id = jurusan.id


ORDER BY soal.id DESC

");


if(!$data){

die(
"Query gagal : ".mysqli_error($conn)
);

}

?>


<!DOCTYPE html>

<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Data Soal</title>


<link rel="stylesheet" href="/assets/style.css?v=701">


<style>

.badge{

display:inline-block;

padding:5px 10px;

border-radius:20px;

background:#e0f2fe;

color:#0369a1;

font-size:12px;

font-weight:bold;

}


.level{

background:#dcfce7;

color:#166534;

}


.muted{

color:#64748b;

font-size:13px;

}

</style>


</head>



<body>


<div class="admin-layout">



<aside class="sidebar">


<div class="sidebar-brand">

<img src="/assets/logo.png">

<h2>Admin Panel</h2>

</div>



<nav class="sidebar-menu">


<a href="/admin/admin.php">
Dashboard
</a>


<a href="/admin/tambah_soal.php">
Tambah Soal
</a>


<a href="/admin/data_soal.php" class="active">
Data Soal
</a>


<a href="/admin/hasil.php">
Hasil Ujian
</a>


<a href="/admin/analisis/dashboard_analisis.php">
Analisis Kesulitan
</a>


<a href="/logout.php">
Logout
</a>


</nav>


</aside>





<main class="admin-content">



<div class="page-header">

<h1>
Data Soal
</h1>


<p>
Kelola bank soal pilihan ganda berdasarkan jenis dan tingkat kesulitan.
</p>


</div>




<div class="top-actions">

<a href="/admin/admin.php"
class="btn-back">

← Dashboard

</a>


<a href="/admin/tambah_soal.php">

+ Tambah Soal

</a>


</div>






<div class="table-wrap">


<table class="mobile-card">


<thead>

<tr>

<th>No</th>

<th>Paket</th>

<th>Kelas</th>

<th>Jenis</th>

<th>Kesulitan</th>

<th>Pertanyaan</th>

<th>Jawaban</th>

<th>Bobot</th>

<th>Aksi</th>

</tr>


</thead>



<tbody>



<?php

$no=1;


while($row=mysqli_fetch_assoc($data)){


?>

<tr>



<td data-label="No">

<?= $no++; ?>

</td>




<td data-label="Paket">

<?= htmlspecialchars(
$row['nama_paket'] ?? '-'
); ?>

</td>




<td data-label="Kelas">

<?= htmlspecialchars(
($row['nama_kelas'] ?? '-')
.' '
.($row['nama_jurusan'] ?? '')
); ?>

</td>





<td data-label="Jenis">


<span class="badge">

<?= htmlspecialchars(
$row['jenis_soal'] ?? '-'
); ?>

</span>


</td>





<td data-label="Kesulitan">


<span class="badge level">

<?= htmlspecialchars(
$row['tingkat_kesulitan'] ?? '-'
); ?>

</span>


</td>





<td data-label="Pertanyaan">


<?= nl2br(
htmlspecialchars(
$row['pertanyaan']
)
); ?>


<br>


<span class="muted">

A:
<?= htmlspecialchars($row['opsi_a']); ?>

<br>

B:
<?= htmlspecialchars($row['opsi_b']); ?>

<br>

C:
<?= htmlspecialchars($row['opsi_c']); ?>

<br>

D:
<?= htmlspecialchars($row['opsi_d']); ?>


</span>


</td>





<td data-label="Jawaban">


<b>

<?= htmlspecialchars(
$row['jawaban_benar']
); ?>

</b>


</td>





<td data-label="Bobot">

<?= (int)$row['bobot_nilai']; ?>

</td>





<td data-label="Aksi">


<a href="/admin/edit_soal.php?id=<?= $row['id']; ?>"
class="btn-edit">

Edit

</a>



<a href="/admin/hapus_soal.php?id=<?= $row['id']; ?>"
class="btn-hapus"

onclick="return confirm('Hapus soal ini?')">

Hapus

</a>


</td>



</tr>


<?php } ?>



</tbody>


</table>


</div>




</main>


</div>



</body>


</html>
<?php

include __DIR__ . '/auth_admin.php';
include __DIR__ . '/../koneksi.php';


$where=[];


if(isset($_GET['jenis']) && $_GET['jenis']!=''){

$jenis=mysqli_real_escape_string(
$conn,
$_GET['jenis']
);

$where[]="soal.jenis_soal='$jenis'";

}



if(isset($_GET['level']) && $_GET['level']!=''){

$level=mysqli_real_escape_string(
$conn,
$_GET['level']
);

$where[]="soal.tingkat_kesulitan='$level'";

}



if(isset($_GET['cari']) && $_GET['cari']!=''){

$cari=mysqli_real_escape_string(
$conn,
$_GET['cari']
);

$where[]="soal.pertanyaan LIKE '%$cari%'";

}



$where_sql="";


if(count($where)>0){

$where_sql="WHERE ".implode(" AND ",$where);

}



$data=mysqli_query($conn,"

SELECT

soal.*,

paket_ujian.nama_paket

FROM soal


LEFT JOIN paket_ujian

ON soal.paket_ujian_id=paket_ujian.id


$where_sql


ORDER BY soal.id DESC

");



?>


<!DOCTYPE html>

<html lang="id">

<head>

<meta charset="UTF-8">

<title>Bank Soal</title>

<link rel="stylesheet" href="/assets/style.css?v=701">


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


<a href="/admin/bank_soal.php"
class="active">

Bank Soal

</a>


<a href="/admin/tambah_soal.php">

Tambah Soal

</a>


<a href="/logout.php">

Logout

</a>


</nav>


</aside>





<main class="admin-content">



<h1>
Bank Soal
</h1>


<p>
Kelola dan filter seluruh soal pilihan ganda.
</p>




<div class="card">


<form method="GET">


<input

type="text"

name="cari"

class="input"

placeholder="Cari soal..."

value="<?= $_GET['cari'] ?? '' ?>">



<br>



<select name="jenis"
class="input">


<option value="">
Semua Jenis
</option>


<option value="PG_Biasa">

PG Biasa

</option>


<option value="PG_Konsep">

PG Konsep

</option>


<option value="PG_Perhitungan">

PG Perhitungan

</option>


<option value="PG_HOTS">

PG HOTS

</option>


</select>



<br>



<select name="level"
class="input">


<option value="">
Semua Kesulitan
</option>


<option value="Mudah">
Mudah
</option>


<option value="Sedang">
Sedang
</option>


<option value="Sulit">
Sulit
</option>


</select>



<br>


<button class="btn-login">

Filter

</button>


</form>


</div>






<div class="card">


<table class="mobile-card">


<thead>

<tr>

<th>No</th>

<th>Pertanyaan</th>

<th>Jenis</th>

<th>Kesulitan</th>

<th>Paket</th>

</tr>

</thead>



<tbody>


<?php


$no=1;


while($row=mysqli_fetch_assoc($data)){


?>


<tr>


<td>

<?= $no++; ?>

</td>



<td>


<?= nl2br(
htmlspecialchars($row['pertanyaan'])
); ?>


<br>


A.
<?= htmlspecialchars($row['opsi_a']); ?>

<br>

B.
<?= htmlspecialchars($row['opsi_b']); ?>

<br>

C.
<?= htmlspecialchars($row['opsi_c']); ?>

<br>

D.
<?= htmlspecialchars($row['opsi_d']); ?>


</td>




<td>

<?= htmlspecialchars(
$row['jenis_soal']
); ?>


</td>



<td>

<?= htmlspecialchars(
$row['tingkat_kesulitan']
); ?>


</td>



<td>

<?= htmlspecialchars(
$row['nama_paket'] ?? '-'
); ?>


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
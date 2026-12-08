<?php
require_once __DIR__ . '/auth_admin.php';
require_once __DIR__ . '/../koneksi.php';

function h($v){
    return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
}

function nf($v){
    return number_format((float)$v,2);
}


// FILTER KELAS
$kelas_filter = $_GET['kelas'] ?? '';

$where = "";

if($kelas_filter != ''){
    $kelas_safe = mysqli_real_escape_string($conn,$kelas_filter);
    $where = "WHERE u.kelas='$kelas_safe'";
}


// DATA KELAS
$q_kelas = mysqli_query($conn,"
    SELECT DISTINCT kelas 
    FROM users 
    WHERE kelas!=''
    ORDER BY kelas ASC
");


// DATA HASIL
$query = mysqli_query($conn,"
SELECT 
    h.*,
    u.id_peserta,
    u.username,
    u.nama_lengkap,
    u.kelas

FROM hasil h

JOIN users u 
ON h.user_id=u.id

$where

ORDER BY h.nilai DESC
");


if(!$query){
    die("Query hasil error : ".mysqli_error($conn));
}


// STATISTIK
$total_peserta = mysqli_num_rows($query);

mysqli_data_seek($query,0);

$nilai_tertinggi = 0;
$rata = 0;
$total_nilai = 0;


while($r=mysqli_fetch_assoc($query)){

    $nilai=$r['nilai'] ?? 0;

    if($nilai>$nilai_tertinggi){
        $nilai_tertinggi=$nilai;
    }

    $total_nilai += $nilai;
}


if($total_peserta>0){
    $rata=$total_nilai/$total_peserta;
}


mysqli_data_seek($query,0);

?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">

<title>Hasil Ujian</title>

<link rel="stylesheet" href="/assets/style.css?v=999">


<style>

.card{
background:white;
padding:20px;
border-radius:16px;
margin-bottom:20px;
}


.summary{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(200px,1fr));
gap:15px;
}


.box{
background:white;
padding:20px;
border-radius:15px;
}


.box span{
color:#64748b;
}


.box strong{
font-size:30px;
display:block;
}


table{
width:100%;
border-collapse:collapse;
}


th{
background:#2563eb;
color:white;
padding:12px;
}


td{
padding:12px;
border-bottom:1px solid #ddd;
}


.btn{
background:#2563eb;
color:white;
padding:10px 15px;
border-radius:8px;
text-decoration:none;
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

<a href="admin.php">
Dashboard
</a>


<a href="data_soal.php">
Data Soal
</a>


<a href="bank_soal.php">
Bank Soal
</a>


<a class="active" href="hasil.php">
Hasil Ujian
</a>


<a href="../logout.php">
Logout
</a>


</nav>

</aside>



<main class="admin-content">


<div class="page-header">

<h1>
Hasil Ujian
</h1>

<p>
Rekap nilai peserta ujian
</p>

</div>



<div class="card">


<form method="GET">


<label>
Filter Kelas
</label>


<select name="kelas">


<option value="">
Semua Kelas
</option>


<?php while($k=mysqli_fetch_assoc($q_kelas)){ ?>


<option 
value="<?=h($k['kelas'])?>"
<?=($kelas_filter==$k['kelas'])?'selected':''?>
>

<?=h($k['kelas'])?>

</option>


<?php } ?>


</select>


<button class="btn">
Tampilkan
</button>


<a class="btn" href="export_hasil.php">
Export
</a>


</form>


</div>




<div class="summary">


<div class="box">

<span>
Jumlah Peserta
</span>

<strong>
<?=$total_peserta?>
</strong>

</div>



<div class="box">

<span>
Nilai Tertinggi
</span>

<strong>
<?=nf($nilai_tertinggi)?>
</strong>

</div>



<div class="box">

<span>
Rata-rata Nilai
</span>

<strong>
<?=nf($rata)?>
</strong>

</div>


</div>





<div class="card">


<h2>
Daftar Nilai Peserta
</h2>


<div style="overflow:auto">


<table>


<thead>

<tr>

<th>No</th>

<th>ID Peserta</th>

<th>Nama</th>

<th>Kelas</th>

<th>Nilai Akhir</th>

<th>Benar</th>

<th>Salah</th>

<th>Kosong</th>

<th>Total Soal</th>

<th>Sesi</th>

</tr>


</thead>


<tbody>



<?php

$no=1;


while($row=mysqli_fetch_assoc($query)){


?>


<tr>


<td>
<?=$no++?>
</td>


<td>
<?=h($row['id_peserta'])?>
</td>


<td>
<?=h($row['nama_lengkap'])?>
</td>


<td>
<?=h($row['kelas'])?>
</td>


<td>

<strong>

<?=nf($row['nilai'])?>

</strong>

</td>



<td>

<?=$row['benar']?>

</td>



<td>

<?=$row['salah']?>

</td>



<td>

<?=$row['kosong']?>

</td>



<td>

<?=$row['total_soal']?>

</td>



<td>

<?=$row['sesi_id']?>

</td>



</tr>


<?php } ?>



</tbody>


</table>


</div>


</div>


</main>


</div>


</body>


</html>
<?php

error_reporting(E_ALL);
ini_set('display_errors',1);

session_start();

require_once "../koneksi.php";


// ==========================
// DATA STATISTIK
// ==========================


// total soal

$qSoal=mysqli_query($conn,"
SELECT COUNT(*) total
FROM soal
");

$total_soal=mysqli_fetch_assoc($qSoal)['total'];




// total peserta

$qPeserta=mysqli_query($conn,"
SELECT COUNT(*) total
FROM users
");

$total_peserta=mysqli_fetch_assoc($qPeserta)['total'];




// total jawaban

$qJawab=mysqli_query($conn,"
SELECT COUNT(*) total
FROM jawaban_siswa
");

$total_jawab=mysqli_fetch_assoc($qJawab)['total'];




// kategori kesulitan

$qKategori=mysqli_query($conn,"

SELECT 
LOWER(TRIM(prediksi_kesulitan)) kategori,
COUNT(*) jumlah

FROM hasil_ml

GROUP BY LOWER(TRIM(prediksi_kesulitan))

");



$sulit=0;
$sedang=0;
$mudah=0;



while($row=mysqli_fetch_assoc($qKategori)){

$kategori=$row['kategori'];

if($kategori=="sulit"){

$sulit=$row['jumlah'];

}

elseif($kategori=="sedang"){

$sedang=$row['jumlah'];

}

elseif($kategori=="mudah"){

$mudah=$row['jumlah'];

}

}



?>


<!DOCTYPE html>

<html lang="id">

<head>


<title>
Dashboard Analisis Kesulitan Soal
</title>



<style>


body{

font-family:Arial,sans-serif;

background:#f1f5f9;

}



.container{

width:90%;

margin:40px auto;

}



h1{

text-align:center;

color:#2563eb;

font-size:32px;

}



.wrapper{

display:grid;

grid-template-columns:
repeat(4,1fr);

gap:20px;

margin-top:40px;

}



.card{

background:white;

padding:25px;

border-radius:15px;

text-align:center;

box-shadow:0 5px 15px #ddd;

}



.number{

font-size:40px;

font-weight:bold;

color:#2563eb;

margin-bottom:10px;

}



.label{

font-size:18px;

}



.sulit{

color:#ef4444;

}



.sedang{

color:#eab308;

}



.mudah{

color:#22c55e;

}



.menu{

margin-top:40px;

text-align:center;

}



.btn{


background:#2563eb;

color:white;

padding:12px 25px;

border-radius:8px;

text-decoration:none;

font-size:18px;


}



.btn:hover{

background:#1d4ed8;

}



</style>



</head>


<body>



<div class="container">



<h1>

Dashboard Analisis Kesulitan Soal

</h1>



<div class="wrapper">



<div class="card">

<div class="number">

<?= $total_soal ?>

</div>

<div class="label">

Jumlah Soal

</div>

</div>




<div class="card">

<div class="number">

<?= $total_peserta ?>

</div>

<div class="label">

Jumlah Peserta

</div>

</div>




<div class="card">

<div class="number">

<?= $total_jawab ?>

</div>

<div class="label">

Total Jawaban

</div>

</div>




<div class="card">

<div class="number">

<?= $sulit+$sedang+$mudah ?>

</div>

<div class="label">

Soal Dianalisis

</div>

</div>



</div>





<br>



<div class="wrapper">



<div class="card">

<div class="number sulit">

<?= $sulit ?>

</div>

<div class="label">

Soal Sulit

</div>

</div>




<div class="card">

<div class="number sedang">

<?= $sedang ?>

</div>

<div class="label">

Soal Sedang

</div>

</div>




<div class="card">

<div class="number mudah">

<?= $mudah ?>

</div>

<div class="label">

Soal Mudah

</div>

</div>



</div>






<div class="menu">


<a class="btn" href="analisis_kesulitan.php">

Lihat Detail Analisis Soal

</a>


</div>




</div>



</body>

</html>
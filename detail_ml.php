<?php

error_reporting(E_ALL);
ini_set('display_errors',1);

session_start();

require_once "../koneksi.php";


// =============================
// DATA HASIL ML
// =============================

$query=mysqli_query($conn,"

SELECT

h.*,
s.pertanyaan,
s.jenis_soal

FROM hasil_ml h

LEFT JOIN soal s

ON h.soal_id=s.id

ORDER BY h.id ASC

");


if(!$query){

die(mysqli_error($conn));

}



// =============================
// EVALUASI MODEL
// =============================

$evaluasi=mysqli_fetch_assoc(mysqli_query($conn,"

SELECT *

FROM evaluasi_ml

ORDER BY id DESC

LIMIT 1

"));


if(!$evaluasi){

$evaluasi=[

"accuracy"=>0,
"precision_score"=>0,
"recall_score"=>0,
"f1_score"=>0,
"algoritma"=>"-"

];

}



// =============================
// FUNCTION
// =============================

function h($x){

return htmlspecialchars(
$x ?? '',
ENT_QUOTES,
'UTF-8'
);

}


$total=mysqli_num_rows($query);


?>


<!DOCTYPE html>

<html>


<head>


<title>
Detail Analisis ML
</title>


<style>


body{

font-family:Arial;
background:#f1f5f9;

}


.container{

width:95%;
margin:30px auto;
background:white;
padding:25px;
border-radius:20px;

}


h1{

text-align:center;
color:#2563eb;

}



.summary{

display:grid;
grid-template-columns:repeat(5,1fr);
gap:15px;
margin-bottom:25px;

}



.card{

background:#f8fafc;
padding:20px;
border-radius:15px;
text-align:center;

}


.card h2{

font-size:30px;
color:#2563eb;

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
border:1px solid #ddd;

}



.badge{

padding:6px 12px;
border-radius:20px;
font-weight:bold;
color:white;

}


.mudah{

background:#16a34a;

}


.sedang{

background:#eab308;

}


.sulit{

background:#dc2626;

}


.benar{

background:#16a34a;
color:white;
padding:6px 12px;
border-radius:20px;

}


.salah{

background:#dc2626;
color:white;
padding:6px 12px;
border-radius:20px;

}


.info{

margin-top:20px;
background:#eff6ff;
padding:20px;
border-radius:15px;
color:#1e3a8a;

}


</style>


</head>


<body>


<div class="container">


<h1>
Detail Analisis Klasifikasi Kesulitan Soal ML
</h1>



<div class="summary">


<div class="card">

<h2><?=$total;?></h2>

<p>Total Soal</p>

</div>



<div class="card">

<h2><?=$evaluasi['accuracy'];?>%</h2>

<p>Accuracy</p>

</div>



<div class="card">

<h2><?=$evaluasi['precision_score'];?>%</h2>

<p>Precision</p>

</div>



<div class="card">

<h2><?=$evaluasi['recall_score'];?>%</h2>

<p>Recall</p>

</div>



<div class="card">

<h2><?=$evaluasi['f1_score'];?>%</h2>

<p>F1 Score</p>

</div>



</div>





<table>


<tr>

<th>No</th>
<th>ID Soal</th>
<th>Soal</th>
<th>Jenis</th>
<th>Difficulty Index</th>
<th>Kategori Aktual</th>
<th>Prediksi Random Forest</th>
<th>Status</th>


</tr>



<?php


$no=1;


while($data=mysqli_fetch_assoc($query)){


?>


<tr>


<td>
<?=$no++;?>
</td>


<td>
<?=$data['soal_id'];?>
</td>


<td>
<?=h($data['pertanyaan']);?>
</td>


<td>
<?=h($data['jenis_soal']);?>
</td>


<td>
<?=$data['difficulty_index'];?>
</td>



<td>

<span class="badge <?=strtolower($data['tingkat_asli']);?>">

<?=$data['tingkat_asli'];?>

</span>

</td>



<td>

<span class="badge <?=strtolower($data['prediksi_kesulitan']);?>">

<?=$data['prediksi_kesulitan'];?>

</span>

</td>




<td>


<?php


if($data['status_prediksi']=="Benar"){

echo "<span class='benar'>Benar</span>";

}

else{

echo "<span class='salah'>Salah</span>";

}


?>


</td>


</tr>


<?php } ?>


</table>




<div class="info">


<h3>Keterangan Model</h3>


<p>
Algoritma:
<b><?=h($evaluasi['algoritma']);?></b>
</p>


<p>
Evaluasi menggunakan metode Cross Validation Random Forest.
</p>


<p>

Accuracy:
<?=$evaluasi['accuracy'];?>%

|
Precision:
<?=$evaluasi['precision_score'];?>%

|
Recall:
<?=$evaluasi['recall_score'];?>%

|
F1 Score:
<?=$evaluasi['f1_score'];?>%

</p>


</div>



</div>


</body>


</html>
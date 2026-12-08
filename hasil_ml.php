<?php

error_reporting(E_ALL);
ini_set('display_errors',1);

session_start();

require_once "../koneksi.php";



// =============================
// DATA HASIL PREDIKSI
// =============================


$query=mysqli_query($conn,"

SELECT

h.*,
s.pertanyaan

FROM hasil_ml h

LEFT JOIN soal s

ON h.soal_id=s.id

ORDER BY h.id ASC

");



if(!$query){

die(mysqli_error($conn));

}




// =============================
// EVALUASI MODEL TERBARU
// =============================


$evaluasi=mysqli_fetch_assoc(mysqli_query($conn,"

SELECT *

FROM evaluasi_ml

ORDER BY id DESC

LIMIT 1

"));



// jika kosong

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
// FUNGSI AMAN
// =============================


function h($x){

return htmlspecialchars(

$x ?? '',

ENT_QUOTES,

'UTF-8'

);

}



?>



<!DOCTYPE html>

<html lang="id">


<head>


<title>
Hasil Klasifikasi Kesulitan Soal ML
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

border-radius:15px;

}



h1{

color:#2563eb;

text-align:center;

}




/* SUMMARY */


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

margin:5px;

color:#2563eb;

}




table{

width:100%;

border-collapse:collapse;

}



th{

background:#2563eb;

color:white;

}



td,th{

border:1px solid #ddd;

padding:12px;

}





.sulit{

color:red;

font-weight:bold;

}



.sedang{

color:#ca8a04;

font-weight:bold;

}



.mudah{

color:green;

font-weight:bold;

}



.benar{

color:green;

font-weight:bold;

}



.salah{

color:red;

font-weight:bold;

}



</style>


</head>



<body>



<div class="container">



<h1>
Hasil Klasifikasi Kesulitan Soal ML
</h1>




<div class="summary">



<div class="card">

<h2>

<?=mysqli_num_rows($query);?>

</h2>

<p>
Total Soal
</p>

</div>





<div class="card">

<h2>

<?=$evaluasi['accuracy'];?>%

</h2>

<p>
Accuracy
</p>

</div>





<div class="card">

<h2>

<?=$evaluasi['precision_score'];?>%

</h2>

<p>
Precision
</p>

</div>





<div class="card">

<h2>

<?=$evaluasi['recall_score'];?>%

</h2>

<p>
Recall
</p>

</div>





<div class="card">

<h2>

<?=$evaluasi['f1_score'];?>%

</h2>

<p>
F1 Score
</p>

</div>



</div>





<table>



<tr>


<th>No</th>

<th>Soal</th>

<th>Difficulty Index</th>

<th>Kategori Aktual</th>

<th>Prediksi Random Forest</th>

<th>Algoritma</th>

<th>Akurasi Model</th>

<th>Status</th>


</tr>




<?php


$no=1;


while($data=mysqli_fetch_assoc($query)){



$prediksi=$data['prediksi_kesulitan'];

$class=strtolower($prediksi);



?>



<tr>



<td>

<?=$no++;?>

</td>




<td>

<?=h($data['pertanyaan']);?>

</td>




<td>

<?=$data['difficulty_index'];?>

</td>




<td class="<?=strtolower($data['tingkat_asli']);?>">

<?=$data['tingkat_asli'];?>

</td>




<td class="<?=$class;?>">

<?=$prediksi;?>

</td>




<td>

<?=h($data['algoritma']);?>

</td>




<td>

<?=$data['akurasi'];?> %

</td>




<td>


<?php


if($data['status_prediksi']=="Benar"){


echo "

<span class='benar'>

Benar

</span>

";


}

else{


echo "

<span class='salah'>

Salah

</span>

";


}



?>


</td>



</tr>



<?php } ?>



</table>




<div style="
margin-top:20px;
background:#eff6ff;
padding:15px;
border-radius:10px;
color:#1e3a8a;
">


<h3>Keterangan Model</h3>


<p>
Algoritma yang digunakan: 
<b><?=h($evaluasi['algoritma']);?></b>
</p>


<p>
Evaluasi model menggunakan hasil Cross Validation Random Forest.
</p>


<p>
Accuracy: <?=$evaluasi['accuracy'];?>% |
Precision: <?=$evaluasi['precision_score'];?>% |
Recall: <?=$evaluasi['recall_score'];?>% |
F1 Score: <?=$evaluasi['f1_score'];?>%
</p>


</div>



</div>



</body>


</html>
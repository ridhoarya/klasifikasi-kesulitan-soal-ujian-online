<?php

error_reporting(E_ALL);
ini_set('display_errors',1);

session_start();

require_once "../koneksi.php";


/*
=================================
ANALISIS KESULITAN SOAL + ML
=================================
*/


$query=mysqli_query($conn,"

SELECT

s.id,
s.pertanyaan,


COUNT(j.id) AS jumlah_jawab,


SUM(
CASE
WHEN j.is_correct=1 THEN 1
ELSE 0
END
) AS benar,


SUM(
CASE
WHEN j.is_correct=0 THEN 1
ELSE 0
END
) AS salah,


ml.prediksi_kesulitan,
ml.algoritma,
ml.akurasi


FROM soal s


LEFT JOIN jawaban_siswa j

ON s.id=j.soal_id


LEFT JOIN hasil_ml ml

ON s.id=ml.soal_id


GROUP BY s.id


ORDER BY s.id ASC


");



if(!$query){

die(mysqli_error($conn));

}




function h($x){

return htmlspecialchars(
$x ?? '',
ENT_QUOTES,
'UTF-8'
);

}



$total_mudah=0;
$total_sedang=0;
$total_sulit=0;



?>


<!DOCTYPE html>

<html lang="id">

<head>

<meta charset="UTF-8">

<title>
Analisis Kesulitan Soal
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

box-shadow:0 5px 15px #ddd;

}



h1{

color:#2563eb;

}



.box{

background:#f8fafc;

padding:20px;

border-radius:10px;

}



.mudah{

color:green;
font-weight:bold;

}


.sedang{

color:#ca8a04;
font-weight:bold;

}


.sulit{

color:red;
font-weight:bold;

}



table{

width:100%;

border-collapse:collapse;

margin-top:20px;

}



th,td{

border:1px solid #ddd;

padding:10px;

}



th{

background:#2563eb;

color:white;

}



.badge{

padding:5px 10px;

border-radius:8px;

background:#e2e8f0;

font-weight:bold;

}


a{

display:inline-block;

margin-top:20px;

padding:10px 15px;

background:#2563eb;

color:white;

text-decoration:none;

border-radius:8px;

}



</style>


</head>



<body>



<div class="container">


<h1>
Analisis Tingkat Kesulitan Soal
</h1>



<div class="box">


<b>Keterangan:</b>


<p class="mudah">
Mudah : ≥ 80% peserta menjawab benar
</p>


<p class="sedang">
Sedang : 40% - 79% peserta menjawab benar
</p>


<p class="sulit">
Sulit : < 40% peserta menjawab benar
</p>



</div>



<table>


<tr>

<th>No</th>

<th>Pertanyaan</th>

<th>Dikerjakan</th>

<th>Benar</th>

<th>Salah</th>

<th>Difficulty Index</th>

<th>Kategori Statistik</th>

<th>Prediksi ML</th>

<th>Algoritma</th>

<th>Akurasi ML</th>


</tr>



<?php


$no=1;


while($data=mysqli_fetch_assoc($query)){



$jumlah=(int)$data['jumlah_jawab'];

$benar=(int)$data['benar'];

$salah=(int)$data['salah'];




if($jumlah>0){

$index=$benar/$jumlah;

}else{

$index=0;

}



$persen=round($index*100,2);



if($index>=0.80){


$kategori="Mudah";

$class="mudah";

$total_mudah++;


}
elseif($index>=0.40){


$kategori="Sedang";

$class="sedang";

$total_sedang++;


}
else{


$kategori="Sulit";

$class="sulit";

$total_sulit++;


}



?>


<tr>


<td>

<?php echo $no++; ?>

</td>



<td>

<?php echo h($data['pertanyaan']); ?>

</td>



<td>

<?php echo $jumlah; ?>

</td>



<td>

<?php echo $benar; ?>

</td>



<td>

<?php echo $salah; ?>

</td>



<td>

<?php echo $persen;?> %

</td>



<td class="<?php echo $class;?>">

<?php echo $kategori; ?>

</td>




<td>


<?php 

echo h(
$data['prediksi_kesulitan'] 
?? '-'
);

?>


</td>




<td>


<?php

echo h(
$data['algoritma']
?? '-'
);

?>


</td>




<td>


<?php

echo h(
$data['akurasi']
?? '-'
);

?> %


</td>




</tr>



<?php } ?>



</table>



<br>



<div class="box">


<h3>
Ringkasan Analisis
</h3>


<p class="mudah">

Soal Mudah :
<?php echo $total_mudah;?> soal

</p>



<p class="sedang">

Soal Sedang :
<?php echo $total_sedang;?> soal

</p>



<p class="sulit">

Soal Sulit :
<?php echo $total_sulit;?> soal

</p>



</div>




<a href="dashboard_analisis.php">

← Kembali Dashboard

</a>



</div>



</body>

</html>
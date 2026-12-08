<?php

include "auth_admin.php";
include "../koneksi.php";

error_reporting(E_ALL);
ini_set('display_errors',1);


// =================================
// TOTAL HASIL ML
// =================================

$total=mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COUNT(*) jumlah
FROM hasil_ml
"));



// =================================
// DISTRIBUSI HASIL ML
// =================================

$sulit=mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COUNT(*) jumlah
FROM hasil_ml
WHERE tingkat_asli='Sulit'
"));


$sedang=mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COUNT(*) jumlah
FROM hasil_ml
WHERE tingkat_asli='Sedang'
"));


$mudah=mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COUNT(*) jumlah
FROM hasil_ml
WHERE tingkat_asli='Mudah'
"));




// =================================
// GRAFIK DISTRIBUSI
// =================================

$grafik=mysqli_query($conn,"
SELECT 
tingkat_asli,
COUNT(*) jumlah

FROM hasil_ml

GROUP BY tingkat_asli

ORDER BY FIELD(
tingkat_asli,
'Sulit',
'Sedang',
'Mudah'
)

");


$label=[];
$value=[];


while($g=mysqli_fetch_assoc($grafik)){

$label[]=$g['tingkat_asli'];
$value[]=$g['jumlah'];

}




// =================================
// EVALUASI MODEL
// =================================


$algoritma=mysqli_fetch_assoc(mysqli_query($conn,"

SELECT *

FROM evaluasi_ml

ORDER BY id DESC

LIMIT 1

"));



if(!$algoritma){

$algoritma=[

"algoritma"=>"-",
"accuracy"=>0,
"precision_score"=>0,
"recall_score"=>0,
"f1_score"=>0

];

}




// =================================
// CONFUSION MATRIX CSV
// =================================


$file="../machine_learning/hasil_confusion_matrix.csv";


$matrix=[

[0,0,0],
[0,0,0],
[0,0,0]

];



if(file_exists($file)){


$csv=array_map(
'str_getcsv',
file($file)
);



// skip header
// skip label kolom pertama


for($i=1;$i<=3;$i++){


for($j=1;$j<=3;$j++){


$matrix[$i-1][$j-1]=intval(
$csv[$i][$j]
);


}


}


}




$total_cm=0;

$benar=0;



for($i=0;$i<3;$i++){


for($j=0;$j<3;$j++){


$total_cm += $matrix[$i][$j];


if($i==$j){

$benar += $matrix[$i][$j];

}


}


}



$salah=$total_cm-$benar;


$akurasi_cm=0;


if($total_cm>0){


$akurasi_cm=round(

($benar/$total_cm)*100,

2

);


}



?>



<!DOCTYPE html>

<html>


<head>


<title>
Dashboard Machine Learning
</title>



<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels"></script>



<style>


body{

font-family:Arial;
background:#f1f5f9;

}



.container{

width:92%;
max-width:1200px;
margin:30px auto;

}



h1{

text-align:center;
color:#2563eb;
font-size:32px;

}



.card-wrapper{

display:grid;
grid-template-columns:repeat(4,1fr);
gap:15px;

}



.card{

background:white;
padding:20px;
border-radius:15px;
box-shadow:0 4px 15px #ddd;
text-align:center;

}



.card h2{

font-size:30px;

}



.model{

margin-top:20px;

}



.cm-grid{

display:grid;
grid-template-columns:repeat(4,1fr);
gap:20px;

}



.chart-box{

height:320px;
width:75%;
margin:auto;

}



.menu{

display:grid;
grid-template-columns:repeat(4,1fr);
gap:15px;
margin-top:25px;

}



.menu a{

background:#2563eb;
color:white;
padding:12px;
border-radius:10px;
text-decoration:none;
text-align:center;
font-weight:bold;

}



@media(max-width:900px){

.card-wrapper,
.cm-grid,
.menu{

grid-template-columns:repeat(2,1fr);

}

}


</style>


</head>



<body>


<div class="container">



<h1>
Dashboard Analisis Machine Learning
</h1>





<div class="card-wrapper">


<div class="card">

<h2 style="color:#2563eb">
<?=$total['jumlah'];?>
</h2>

<p>Total Dataset ML</p>

</div>



<div class="card">

<h2 style="color:red">
<?=$sulit['jumlah'];?>
</h2>

<p>Soal Sulit</p>

</div>



<div class="card">

<h2 style="color:#eab308">
<?=$sedang['jumlah'];?>
</h2>

<p>Soal Sedang</p>

</div>



<div class="card">

<h2 style="color:green">
<?=$mudah['jumlah'];?>
</h2>

<p>Soal Mudah</p>

</div>



</div>






<div class="card model">


<h2 style="color:#2563eb">

<?=$algoritma['algoritma'];?>

</h2>


<p>
Algoritma Terbaik
</p>


<h3>
Accuracy :
<?=$algoritma['accuracy'];?> %
</h3>


<p>
Precision :
<?=$algoritma['precision_score'];?> %
</p>


<p>
Recall :
<?=$algoritma['recall_score'];?> %
</p>


<p>
F1 Score :
<?=$algoritma['f1_score'];?> %
</p>


</div>






<div class="card">


<h2 style="color:#2563eb">
Evaluasi Confusion Matrix
</h2>



<div class="cm-grid">



<div>

<h2 style="color:#2563eb">
<?=$total_cm;?>
</h2>

<p>Total Data</p>

</div>



<div>

<h2 style="color:green">
<?=$benar;?>
</h2>

<p>Prediksi Benar</p>

</div>



<div>

<h2 style="color:red">
<?=$salah;?>
</h2>

<p>Prediksi Salah</p>

</div>



<div>

<h2 style="color:#eab308">
<?=$akurasi_cm;?>%
</h2>

<p>Akurasi Implementasi</p>

</div>



</div>


</div>






<div class="card">


<h2 style="color:#2563eb">
Distribusi Dataset ML
</h2>


<div class="chart-box">


<canvas id="datasetChart"></canvas>


</div>


</div>







<div class="menu">


<a href="grafik_ml.php">
📊 Grafik Algoritma
</a>


<a href="distribusi_ml.php">
📈 Distribusi Kesulitan
</a>


<a href="hasil_ml.php">
📋 Detail Analisis
</a>


<a href="confusion_matrix.php">
⬜ Confusion Matrix
</a>


</div>





</div>







<script>


new Chart(

document.getElementById('datasetChart'),

{


plugins:[ChartDataLabels],


type:'bar',


data:{


labels:
<?=json_encode($label);?>,


datasets:[{


label:'Jumlah Soal',


data:
<?=json_encode($value);?>,


backgroundColor:[

'#dc2626',
'#eab308',
'#16a34a'

],


borderRadius:8


}]


},



options:{


responsive:true,

maintainAspectRatio:false,


plugins:{


legend:{
display:false
},


datalabels:{


color:'#111',


font:{
weight:'bold'
},


anchor:'end',

align:'top'


}


},


scales:{


y:{


beginAtZero:true,


ticks:{
precision:0
}


}


}


}



}

);


</script>



</body>


</html>
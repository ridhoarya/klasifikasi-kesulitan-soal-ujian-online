<?php

include "auth_admin.php";
include "../koneksi.php";


$query=mysqli_query($conn,"
SELECT *
FROM evaluasi_ml
ORDER BY accuracy DESC
");


$nama=[];
$accuracy=[];
$precision=[];
$recall=[];
$f1=[];


while($data=mysqli_fetch_assoc($query)){


$nama[]=$data['algoritma'];

$accuracy[]=$data['accuracy'];

$precision[]=$data['precision_score'];

$recall[]=$data['recall_score'];

$f1[]=$data['f1_score'];


}


?>


<!DOCTYPE html>
<html>

<head>

<title>
Evaluasi Model Machine Learning
</title>


<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels"></script>


<style>


body{

font-family:Arial, sans-serif;

background:#f1f5f9;

}



.container{

width:95%;

margin:40px auto;

background:white;

padding:35px;

border-radius:20px;

box-shadow:0 5px 20px rgba(0,0,0,.15);

}



h1{

text-align:center;

color:#2563eb;

font-size:32px;

margin-bottom:30px;

}



canvas{

padding:20px;

}


</style>


</head>



<body>


<div class="container">


<h1>
Perbandingan Kinerja Algoritma Machine Learning
</h1>


<canvas id="chartML"></canvas>


</div>




<script>


const ctx=document
.getElementById('chartML');



new Chart(ctx,{


plugins:[ChartDataLabels],


type:'bar',



data:{



labels:

<?=json_encode($nama);?>,



datasets:[



{


label:'Accuracy (%)',

data:

<?=json_encode($accuracy);?>,


backgroundColor:'#2563eb',

borderRadius:10


},



{


label:'Precision (%)',

data:

<?=json_encode($precision);?>,


backgroundColor:'#16a34a',

borderRadius:10


},



{


label:'Recall (%)',

data:

<?=json_encode($recall);?>,


backgroundColor:'#eab308',

borderRadius:10


},



{


label:'F1 Score (%)',

data:

<?=json_encode($f1);?>,


backgroundColor:'#dc2626',

borderRadius:10


}



]


},




options:{



responsive:true,



animation:{


duration:1500


},



interaction:{


mode:'index',

intersect:false


},



plugins:{



tooltip:{


enabled:false


},



legend:{


position:'top',


labels:{


font:{


size:14


}


}


},



title:{


display:true,


text:'Evaluasi Performa Model Klasifikasi Kesulitan Soal',


font:{


size:18,


weight:'bold'


}


},



datalabels:{


color:'#111',


anchor:'end',


align:'top',


font:{


weight:'bold'


},


formatter:function(value){


return value+"%";


}


}



},




scales:{



y:{


beginAtZero:true,


max:100,



ticks:{


callback:function(value){


return value+"%";


}


},



title:{


display:true,


text:'Nilai Evaluasi (%)'


}



},



x:{


title:{


display:true,


text:'Algoritma'


}


}



}



}


});



</script>



</body>

</html>
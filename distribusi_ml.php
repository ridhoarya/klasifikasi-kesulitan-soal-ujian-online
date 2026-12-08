<?php

include "auth_admin.php";
include "../koneksi.php";


// mengambil jumlah kategori

$sulit=mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COUNT(*) jumlah
FROM hasil_ml
WHERE prediksi_kesulitan='Sulit'
"));


$sedang=mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COUNT(*) jumlah
FROM hasil_ml
WHERE prediksi_kesulitan='Sedang'
"));


$mudah=mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COUNT(*) jumlah
FROM hasil_ml
WHERE prediksi_kesulitan='Mudah'
"));

?>


<!DOCTYPE html>

<html>

<head>

<title>
Distribusi Kesulitan Soal
</title>


<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels"></script>


<style>


body{

font-family:Arial;

background:#f1f5f9;

}



.container{

width:90%;

max-width:900px;

margin:40px auto;

background:white;

padding:35px;

border-radius:20px;

box-shadow:0 5px 20px #ddd;

}



h1{

text-align:center;

color:#2563eb;

font-size:32px;

}



.info{

display:flex;

justify-content:center;

gap:25px;

margin-bottom:30px;

flex-wrap:wrap;

}



.box{

background:#f8fafc;

padding:20px;

border-radius:15px;

text-align:center;

width:150px;

}



.box h2{

font-size:35px;

margin:0;

}



.chart-box{

width:380px;

height:380px;

margin:20px auto;

}



@media(max-width:600px){


.chart-box{

width:300px;

height:300px;

}


}



</style>


</head>



<body>


<div class="container">



<h1>
Distribusi Tingkat Kesulitan Soal
</h1>




<div class="info">



<div class="box">

<h2 style="color:red">

<?=$sulit['jumlah'];?>

</h2>

<p>
Soal Sulit
</p>

</div>




<div class="box">

<h2 style="color:#eab308">

<?=$sedang['jumlah'];?>

</h2>

<p>
Soal Sedang
</p>

</div>




<div class="box">

<h2 style="color:green">

<?=$mudah['jumlah'];?>

</h2>

<p>
Soal Mudah
</p>

</div>



</div>




<div class="chart-box">

<canvas id="chartDistribusi"></canvas>

</div>



</div>




<script>


const ctx=document
.getElementById('chartDistribusi');



new Chart(ctx,{

plugins:[ChartDataLabels],


type:'doughnut',



data:{


labels:[

'Sulit',

'Sedang',

'Mudah'

],



datasets:[{


data:[


<?=$sulit['jumlah'];?>,

<?=$sedang['jumlah'];?>,

<?=$mudah['jumlah'];?>

],



backgroundColor:[


'#dc2626',

'#eab308',

'#16a34a'


],



borderWidth:3,


borderColor:'#ffffff'


}]

},



options:{


responsive:true,


maintainAspectRatio:false,



plugins:{



legend:{

position:'bottom',

labels:{

padding:20,

font:{

size:14

}


}


},




title:{


display:true,


text:'Persentase Distribusi Kesulitan Soal',


font:{


size:18,

weight:'bold'


}


},




datalabels:{


color:'#ffffff',


font:{


weight:'bold',

size:16


},



formatter:function(value,context){


if(value===0){

return '';

}


let total=context.chart.data.datasets[0]
.data
.reduce((a,b)=>a+b,0);



let persen=(value/total*100)
.toFixed(1);



return persen+"%";


}

}



}



}


});


</script>



</body>


</html>
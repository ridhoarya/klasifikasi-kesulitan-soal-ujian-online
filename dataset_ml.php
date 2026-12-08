<?php

include "auth_admin.php";
include "../koneksi.php";


// total dataset

$total=mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COUNT(*) jumlah 
FROM dataset_ml
"));


// distribusi

$sulit=mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COUNT(*) jumlah
FROM dataset_ml
WHERE tingkat_asli='Sulit'
"));


$sedang=mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COUNT(*) jumlah
FROM dataset_ml
WHERE tingkat_asli='Sedang'
"));


$mudah=mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COUNT(*) jumlah
FROM dataset_ml
WHERE tingkat_asli='Mudah'
"));



// data tabel

$data=mysqli_query($conn,"
SELECT *
FROM dataset_ml
ORDER BY id DESC
");


?>


<!DOCTYPE html>
<html>

<head>

<title>
Dataset Machine Learning
</title>


<style>

body{

font-family:Arial;
background:#f1f5f9;

}


.container{

width:95%;
margin:40px auto;
background:white;
padding:30px;
border-radius:20px;
box-shadow:0 5px 20px #ddd;

}


h1{

text-align:center;
color:#2563eb;

}


.card-wrapper{

display:grid;
grid-template-columns:repeat(4,1fr);
gap:20px;

}


.card{

background:#f8fafc;
padding:20px;
text-align:center;
border-radius:15px;

}


.card h2{

font-size:35px;
color:#2563eb;

}



table{

width:100%;
border-collapse:collapse;
margin-top:30px;

}


th{

background:#2563eb;
color:white;
padding:12px;

}


td{

padding:10px;
border-bottom:1px solid #ddd;

}


</style>


</head>


<body>


<div class="container">


<h1>
Dataset Machine Learning
</h1>



<div class="card-wrapper">


<div class="card">

<h2>
<?=$total['jumlah'];?>
</h2>

<p>
Total Dataset
</p>

</div>



<div class="card">

<h2 style="color:red">
<?=$sulit['jumlah'];?>
</h2>

<p>
Soal Sulit
</p>

</div>



<div class="card">

<h2 style="color:#eab308">
<?=$sedang['jumlah'];?>
</h2>

<p>
Soal Sedang
</p>

</div>



<div class="card">

<h2 style="color:green">
<?=$mudah['jumlah'];?>
</h2>

<p>
Soal Mudah
</p>

</div>


</div>





<table>


<tr>

<th>No</th>
<th>Pertanyaan</th>
<th>Jenis Soal</th>
<th>Jumlah Kata</th>
<th>Jumlah Angka</th>
<th>Difficulty Index</th>
<th>Label</th>

</tr>


<?php

$no=1;

while($d=mysqli_fetch_assoc($data)){

?>


<tr>

<td>
<?=$no++;?>
</td>


<td>
<?=$d['pertanyaan'];?>
</td>


<td>
<?=$d['jenis_soal'];?>
</td>


<td>
<?=$d['jumlah_kata'];?>
</td>


<td>
<?=$d['jumlah_angka'];?>
</td>


<td>
<?=$d['difficulty_index'];?>
</td>


<td>

<?=$d['tingkat_asli'];?>

</td>


</tr>


<?php } ?>


</table>



</div>


</body>

</html>
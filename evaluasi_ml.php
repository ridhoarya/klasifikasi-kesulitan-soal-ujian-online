<?php

error_reporting(E_ALL);
ini_set('display_errors',1);

include "auth_admin.php";
include "../koneksi.php";


$query=mysqli_query($conn,"

SELECT *

FROM evaluasi_ml

ORDER BY accuracy DESC

");


if(!$query){

die(mysqli_error($conn));

}


?>


<!DOCTYPE html>
<html>

<head>

<title>
Evaluasi Model ML
</title>


<style>

body{

font-family:Arial;
background:#f1f5f9;

}


.container{

width:90%;
margin:40px auto;
background:white;
padding:30px;
border-radius:15px;

}


h1{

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
text-align:center;

}


.best{

background:#dcfce7;
font-weight:bold;

}


</style>


</head>


<body>


<div class="container">


<h1>
Evaluasi Performa Model Machine Learning
</h1>


<table>


<tr>

<th>No</th>

<th>Algoritma</th>

<th>Accuracy</th>

<th>Precision</th>

<th>Recall</th>

<th>F1 Score</th>

</tr>


<?php

$no=1;

while($data=mysqli_fetch_assoc($query)){


?>


<tr>


<td>
<?= $no++; ?>
</td>


<td>
<?= $data['algoritma']; ?>
</td>


<td>
<?= $data['accuracy']; ?> %
</td>


<td>
<?= $data['precision_score']; ?> %
</td>


<td>
<?= $data['recall_score']; ?> %
</td>


<td>
<?= $data['f1_score']; ?> %
</td>


</tr>


<?php } ?>


</table>


<br>


<a href="admin.php">
← Dashboard
</a>


</div>


</body>

</html>
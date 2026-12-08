<?php

include "auth_admin.php";
include "../koneksi.php";

error_reporting(E_ALL);
ini_set('display_errors',1);


// =================================
// BACA FILE CONFUSION MATRIX
// =================================

$file="../machine_learning/hasil_confusion_matrix.csv";


if(!file_exists($file)){

    die("File confusion matrix tidak ditemukan");

}



$csv=file($file);


// buang header
array_shift($csv);



$matrix=[];


// =================================
// PARSE DATA
// =================================

foreach($csv as $row){


    $data=str_getcsv($row);


    // hapus kolom label aktual
    array_shift($data);


    $matrix[]=$data;


}



// =================================
// LABEL
// =================================


$kategori=[

"Sulit",
"Sedang",
"Mudah"

];




// =================================
// HITUNG METRIK
// =================================


$total=0;

$benar=0;


for($i=0;$i<3;$i++){


    for($j=0;$j<3;$j++){


        $nilai=(int)$matrix[$i][$j];


        $total += $nilai;



        if($i==$j){

            $benar += $nilai;

        }


    }


}



$salah=$total-$benar;


$akurasi=0;


if($total>0){

    $akurasi=round(
        ($benar/$total)*100,
        2
    );

}



?>



<!DOCTYPE html>

<html>


<head>


<title>
Confusion Matrix Random Forest
</title>


<style>


body{

font-family:Arial;
background:#f1f5f9;

}



.container{

width:850px;
margin:40px auto;
background:white;
padding:30px;
border-radius:20px;

}



h1{

text-align:center;
color:#2563eb;

}



.summary{

display:grid;
grid-template-columns:repeat(4,1fr);
gap:15px;
margin-bottom:30px;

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
padding:15px;

}



td{

padding:25px;
text-align:center;
font-size:22px;
border:1px solid #ddd;

}



.benar{

background:#dcfce7;
color:#166534;
font-weight:bold;

}



.salah{

background:#fee2e2;
color:#991b1b;

}


.note{

margin-top:20px;
background:#eff6ff;
padding:15px;
border-radius:10px;
color:#1e40af;

}


</style>


</head>


<body>


<div class="container">



<h1>
Confusion Matrix Random Forest
</h1>



<div class="summary">


<div class="card">

<h2>
<?=$total;?>
</h2>

<p>
Total Data
</p>

</div>



<div class="card">

<h2>
<?=$benar;?>
</h2>

<p>
Prediksi Benar
</p>

</div>



<div class="card">

<h2>
<?=$salah;?>
</h2>

<p>
Prediksi Salah
</p>

</div>



<div class="card">

<h2>
<?=$akurasi;?>%
</h2>

<p>
Akurasi
</p>

</div>


</div>





<table>


<tr>

<th>
Aktual \ Prediksi
</th>

<th>
Sulit
</th>

<th>
Sedang
</th>

<th>
Mudah
</th>


</tr>



<?php


for($i=0;$i<3;$i++){


echo "<tr>";

echo "<th>".$kategori[$i]."</th>";



for($j=0;$j<3;$j++){



$class=
($i==$j)
?
"benar"
:
"salah";



echo "

<td class='$class'>

".$matrix[$i][$j]."

</td>

";


}


echo "</tr>";

}



?>



</table>



<div class="note">

<b>Keterangan:</b><br>

Hijau menunjukkan prediksi benar (True Positive).<br>

Merah menunjukkan kesalahan klasifikasi model.<br><br>

Model Random Forest menghasilkan akurasi implementasi:

<b><?=$akurasi;?>%</b>

</div>



</div>


</body>

</html>
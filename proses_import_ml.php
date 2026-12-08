<?php

error_reporting(E_ALL);
ini_set('display_errors',1);

include "auth_admin.php";
include "../koneksi.php";


/*
=========================
CEK FILE
=========================
*/

if(!isset($_FILES['file'])){

    die("File CSV tidak ditemukan");

}


if($_FILES['file']['error'] != 0){

    die("Upload gagal");

}



$file=$_FILES['file']['tmp_name'];



$handle=fopen($file,"r");


if(!$handle){

    die("File tidak bisa dibaca");

}



/*
=========================
KOSONGKAN DATA LAMA
=========================
*/


mysqli_query($conn,"
TRUNCATE TABLE hasil_ml
");



/*
=========================
DETEKSI PEMISAH CSV
=========================
*/


$firstLine=fgets($handle);

rewind($handle);


if(strpos($firstLine,";")!==false){

    $separator=";";

}else{

    $separator=",";

}



/*
=========================
LEWATI HEADER
=========================
*/


$header=fgetcsv(
    $handle,
    10000,
    $separator
);



$jumlah=0;



/*
=========================
IMPORT DATA
=========================
*/


while(($row=fgetcsv(
    $handle,
    10000,
    $separator
))!==false){



    if(count($row)<5){

        continue;

    }



    $soal_id=(int)trim($row[0]);



    $difficulty=floatval(
        trim($row[1])
    );



    $prediksi=mysqli_real_escape_string(
        $conn,
        trim($row[2])
    );



    $algoritma=mysqli_real_escape_string(
        $conn,
        trim($row[3])
    );



    $akurasi=floatval(
        trim($row[4])
    );



    /*
    CEK DATA VALID
    */

    if($soal_id<=0){

        continue;

    }



    mysqli_query($conn,"

    INSERT INTO hasil_ml
    (
        soal_id,
        difficulty_index,
        prediksi_kesulitan,
        algoritma,
        akurasi
    )

    VALUES

    (
        '$soal_id',
        '$difficulty',
        '$prediksi',
        '$algoritma',
        '$akurasi'
    )

    ")
    or die(mysqli_error($conn));



    $jumlah++;

}



fclose($handle);



echo "

<!DOCTYPE html>

<html>

<head>

<title>Import ML</title>

<style>

body{
font-family:Arial;
background:#f1f5f9;
}

.box{

background:white;
width:500px;
margin:80px auto;
padding:30px;
border-radius:15px;
text-align:center;

}

a{

display:inline-block;
margin-top:20px;
padding:10px 20px;
background:#2563eb;
color:white;
text-decoration:none;
border-radius:8px;

}

</style>

</head>


<body>


<div class='box'>


<h2>
Import Berhasil
</h2>


<p>
Jumlah data masuk :
<b>$jumlah</b>
</p>


<a href='hasil_ml.php'>
Lihat Hasil ML
</a>


</div>


</body>

</html>


";

?>
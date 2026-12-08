<?php

error_reporting(E_ALL);
ini_set('display_errors',1);


include "auth_admin.php";
include "../koneksi.php";



if(!isset($_FILES['file'])){

    die("File tidak ditemukan");

}



$file=$_FILES['file']['tmp_name'];



$handle=fopen($file,"r");


if(!$handle){

    die("CSV gagal dibaca");

}



/*
hapus hasil evaluasi lama
*/

mysqli_query($conn,"
TRUNCATE TABLE evaluasi_ml
");



/*
deteksi separator
*/

$first=fgets($handle);

rewind($handle);


if(strpos($first,";")!==false){

    $separator=";";

}else{

    $separator=",";

}



/*
lewati header
*/

fgetcsv(
    $handle,
    10000,
    $separator
);



$total=0;



while(($row=fgetcsv(
    $handle,
    10000,
    $separator
))!==false){



    if(count($row)<5){

        continue;

    }



    $algoritma=mysqli_real_escape_string(
        $conn,
        trim($row[0])
    );


    $accuracy=floatval($row[1]);


    $precision=floatval($row[2]);


    $recall=floatval($row[3]);


    $f1=floatval($row[4]);



    mysqli_query($conn,"


    INSERT INTO evaluasi_ml

    (
    algoritma,
    accuracy,
    precision_score,
    recall_score,
    f1_score
    )


    VALUES

    (
    '$algoritma',
    '$accuracy',
    '$precision',
    '$recall',
    '$f1'
    )


    ")
    or die(mysqli_error($conn));



    $total++;


}



fclose($handle);



echo "

<h2>
Import Evaluasi Berhasil
</h2>

Jumlah data:
$total

<br><br>

<a href='evaluasi_ml.php'>
Lihat Evaluasi
</a>

";

?>
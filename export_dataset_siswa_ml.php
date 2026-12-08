<?php

error_reporting(E_ALL);
ini_set('display_errors',1);

require_once "../koneksi.php";


header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename=dataset_siswa_ml.csv');


$output=fopen("php://output","w");


fputcsv($output,[

"user_id",
"jumlah_soal",
"jumlah_benar",
"jumlah_salah",
"nilai",
"label_kesulitan"

],";");



$query=mysqli_query($conn,"

SELECT

user_id,

COUNT(soal_id) jumlah_soal,

SUM(is_correct) jumlah_benar,

COUNT(soal_id)-SUM(is_correct) jumlah_salah


FROM jawaban_siswa


GROUP BY user_id


ORDER BY user_id


");



while($row=mysqli_fetch_assoc($query)){


$jumlah=$row['jumlah_soal'];

$benar=$row['jumlah_benar'];


if($jumlah>0){

$nilai=round(($benar/$jumlah)*100,2);

}else{

$nilai=0;

}



if($nilai>=80){

$label=2;

}elseif($nilai>=40){

$label=1;

}else{

$label=0;

}




fputcsv($output,[


$row['user_id'],

$jumlah,

$benar,

$row['jumlah_salah'],

$nilai,

$label


],";");


}



fclose($output);

exit;


?>
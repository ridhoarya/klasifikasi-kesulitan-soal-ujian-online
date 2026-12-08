<?php

include "auth_admin.php";
include "../koneksi.php";

error_reporting(E_ALL);
ini_set('display_errors',1);


// =================================
// RESET DATA LAMA
// =================================

mysqli_query($conn,"
DELETE FROM hasil_ml
");


mysqli_query($conn,"
DELETE FROM evaluasi_ml
");




// =================================
// BACA HASIL PYTHON CSV
// =================================

$file="../machine_learning/hasil_prediksi_ml.csv";


if(!file_exists($file)){


die("
File hasil_prediksi_ml.csv tidak ditemukan.
Jalankan predict_model.py terlebih dahulu.
");


}




$handle=fopen($file,"r");


// skip header

fgetcsv($handle);



$total=0;



$temp=[];




// =================================
// IMPORT CSV
// =================================


while(($row=fgetcsv($handle))!==FALSE){


$total++;


// Format CSV:
//
// 0 soal_id
// 1 difficulty_index
// 2 label_asli
// 3 kategori_asli
// 4 prediksi_label
// 5 kategori_prediksi
// 6 status_prediksi



$soal_id=$row[0];

$difficulty=$row[1];

$tingkat_asli=$row[3];

$prediksi=$row[5];

$status=$row[6];




// confidence sementara

$confidence=100;



$temp[]=[


"soal_id"=>$soal_id,

"difficulty_index"=>$difficulty,

"tingkat_asli"=>$tingkat_asli,

"prediksi"=>$prediksi,

"status"=>$status,

"confidence"=>$confidence


];



}


fclose($handle);






// =================================
// EVALUASI RANDOM FOREST
// HASIL CROSS VALIDATION PYTHON
// =================================


$accuracy = 80;

$precision = 75.56;

$recall = 80;

$f1 = 77.33;





// =================================
// INSERT HASIL ML
// =================================


foreach($temp as $hasil){



$sql="
INSERT INTO hasil_ml

(

soal_id,

difficulty_index,

tingkat_asli,

prediksi_kesulitan,

algoritma,

akurasi,

status_prediksi,

confidence

)

VALUES

(

'".$hasil['soal_id']."',

'".$hasil['difficulty_index']."',

'".$hasil['tingkat_asli']."',

'".$hasil['prediksi']."',

'Random Forest',

'$accuracy',

'".$hasil['status']."',

'".$hasil['confidence']."'

)

";



mysqli_query($conn,$sql);



}





// =================================
// SIMPAN EVALUASI MODEL
// =================================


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

'Random Forest',

'$accuracy',

'$precision',

'$recall',

'$f1'

)

");






// =================================
// SELESAI
// =================================


echo "

<script>

alert('Hasil Random Forest berhasil diimport');

window.location='dashboard_ml.php';

</script>

";


?>
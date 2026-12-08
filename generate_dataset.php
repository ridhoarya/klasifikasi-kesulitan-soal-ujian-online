<?php

include "auth_admin.php";
include "../koneksi.php";


error_reporting(E_ALL);
ini_set('display_errors',1);


// hapus dataset lama

mysqli_query($conn,"
DELETE FROM dataset_ml
");



// ambil data soal + jawaban

$query=mysqli_query($conn,"

SELECT

soal.id AS soal_id,

soal.pertanyaan,

soal.jenis_soal,


COUNT(jawaban_siswa.id) AS total_jawab,


SUM(
CASE
WHEN jawaban_siswa.is_correct=1
THEN 1
ELSE 0
END
) AS jumlah_benar


FROM soal


LEFT JOIN jawaban_siswa

ON soal.id = jawaban_siswa.soal_id


GROUP BY soal.id


");



if(!$query){

die(mysqli_error($conn));

}



$jumlah=0;



while($row=mysqli_fetch_assoc($query)){


$total=$row['total_jawab'];

$benar=$row['jumlah_benar'];



if($total>0){

$difficulty=round($benar/$total,3);

}
else{

$difficulty=0;

}



// kategori

if($difficulty <=0.30){

$kategori="Sulit";

}
elseif($difficulty <=0.70){

$kategori="Sedang";

}
else{

$kategori="Mudah";

}



$pertanyaan=mysqli_real_escape_string(
$conn,
$row['pertanyaan']
);



$sql=mysqli_query($conn,"

INSERT INTO dataset_ml

(

soal_id,
pertanyaan,
jenis_soal,
difficulty_index,
tingkat_asli,
split_data

)

VALUES

(

'".$row['soal_id']."',
'$pertanyaan',
'".$row['jenis_soal']."',
'$difficulty',
'$kategori',
'Training'

)

");



if(!$sql){

die(mysqli_error($conn));

}


$jumlah++;


}



echo "

<script>

alert('Dataset berhasil dibuat : $jumlah data');

window.location='dashboard_ml.php';

</script>

";

?>
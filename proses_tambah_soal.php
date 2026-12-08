<?php

require_once __DIR__.'/auth_admin.php';
require_once __DIR__.'/../koneksi.php';



$paket=(int)$_POST['paket_ujian_id'];

$tipe=$_POST['tipe_soal'];

$pertanyaan=mysqli_real_escape_string(
$conn,
$_POST['pertanyaan']
);


$opsi_a=$_POST['opsi_a'] ?? '';
$opsi_b=$_POST['opsi_b'] ?? '';
$opsi_c=$_POST['opsi_c'] ?? '';
$opsi_d=$_POST['opsi_d'] ?? '';

$jawaban=$_POST['jawaban_benar'] ?? '';




/*
UPLOAD GAMBAR
*/


$gambar='';



if(!empty($_FILES['gambar']['name'])){


$folder="../assets/uploads/";


if(!is_dir($folder)){

mkdir($folder,0777,true);

}



$nama=time().'_'.basename(
$_FILES['gambar']['name']
);



$target=$folder.$nama;



move_uploaded_file(
$_FILES['gambar']['tmp_name'],
$target
);



$gambar=$nama;


}





$query=mysqli_query($conn,"

INSERT INTO soal

(

paket_ujian_id,

pertanyaan,

opsi_a,

opsi_b,

opsi_c,

opsi_d,

jawaban_benar,

gambar,

tipe_soal

)

VALUES

(

'$paket',

'$pertanyaan',

'$opsi_a',

'$opsi_b',

'$opsi_c',

'$opsi_d',

'$jawaban',

'$gambar',

'$tipe'

)

");




if(!$query){

die(mysqli_error($conn));

}



header(
"Location:data_soal.php"
);

exit;


?>
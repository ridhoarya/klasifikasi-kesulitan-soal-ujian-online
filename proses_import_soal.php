<?php

include __DIR__.'/auth_admin.php';
include __DIR__.'/../koneksi.php';


// DOCX READER
include __DIR__.'/docx_reader.php';


error_reporting(E_ALL);
ini_set('display_errors',1);



if($_SERVER['REQUEST_METHOD']!='POST'){

    header("Location: import_soal.php");
    exit;

}


if(!isset($_POST['paket_ujian_id']) || $_POST['paket_ujian_id']==""){

die("Paket ujian belum dipilih");

}


$paket_ujian_id=(int)$_POST['paket_ujian_id'];



if(!isset($_FILES['file_soal'])){

    die("File tidak ditemukan");

}



$file=$_FILES['file_soal']['tmp_name'];



$ext=strtolower(
    pathinfo($_FILES['file_soal']['name'],PATHINFO_EXTENSION)
);



if($ext!='docx'){

    die("File harus DOCX");

}



// =======================
// BACA DOCX
// =======================


$hasil_docx=bacaDocx($file);


$text=$hasil_docx['text'];



if(empty(trim($text))){

    die("Isi dokumen Word kosong");

}




// =======================
// NORMALISASI TEXT
// =======================


$text=str_replace(
    ["\r\n","\r"],
    "\n",
    $text
);


// rapikan spasi

$text=preg_replace(
    '/[ ]+/',
    ' ',
    $text
);




// =======================
// PECAH SOAL
// =======================


$soal_array=preg_split(
'/\n(?=\d+\.)/',
$text
);



$berhasil=0;
$gagal=0;




foreach($soal_array as $item){



$item=trim($item);



if($item==""){

continue;

}




// hapus nomor soal

$item=preg_replace(
'/^\d+\.\s*/',
'',
$item
);





// =======================
// AMBIL JAWABAN
// =======================


preg_match(
'/Jawaban\s*[:\-]?\s*([A-D])/i',
$item,
$jawab
);



if(!isset($jawab[1])){

$gagal++;

continue;

}



$jawaban=strtoupper($jawab[1]);





// hapus jawaban

$item=preg_replace(
'/Jawaban\s*[:\-]?\s*[A-D]/i',
'',
$item
);





// =======================
// AMBIL OPSI
// =======================


preg_match(
'/A[\.\)]\s*(.*?)\s+B[\.\)]/s',
$item,
$a
);


preg_match(
'/B[\.\)]\s*(.*?)\s+C[\.\)]/s',
$item,
$b
);


preg_match(
'/C[\.\)]\s*(.*?)\s+D[\.\)]/s',
$item,
$c
);


preg_match(
'/D[\.\)]\s*(.*)/s',
$item,
$d
);





if(
!isset($a[1]) ||
!isset($b[1]) ||
!isset($c[1]) ||
!isset($d[1])
){

$gagal++;

continue;

}






$opsi_a=trim($a[1]);
$opsi_b=trim($b[1]);
$opsi_c=trim($c[1]);
$opsi_d=trim($d[1]);





// =======================
// AMBIL PERTANYAAN
// =======================


$pecah=preg_split(
'/A[\.\)]/',
$item
);



$pertanyaan=trim($pecah[0]);





// =======================
// RAPIKAN FORMAT WORD
// =======================


$pertanyaan=preg_replace(
'/\s+/',
' ',
$pertanyaan
);



$opsi_a=preg_replace('/\s+/',' ',$opsi_a);
$opsi_b=preg_replace('/\s+/',' ',$opsi_b);
$opsi_c=preg_replace('/\s+/',' ',$opsi_c);
$opsi_d=preg_replace('/\s+/',' ',$opsi_d);





// =======================
// ESCAPE DATABASE
// =======================


$pertanyaan=mysqli_real_escape_string(
$conn,
$pertanyaan
);


$opsi_a=mysqli_real_escape_string(
$conn,
$opsi_a
);


$opsi_b=mysqli_real_escape_string(
$conn,
$opsi_b
);


$opsi_c=mysqli_real_escape_string(
$conn,
$opsi_c
);


$opsi_d=mysqli_real_escape_string(
$conn,
$opsi_d
);





// =======================
// INSERT
// =======================


$sql=mysqli_query($conn,"


INSERT INTO soal

(

paket_ujian_id,
pertanyaan,
opsi_a,
opsi_b,
opsi_c,
opsi_d,
jawaban_benar,
jenis_soal,
tingkat_kesulitan,
bobot_nilai

)


VALUES

(

'$paket_ujian_id',
'$pertanyaan',
'$opsi_a',
'$opsi_b',
'$opsi_c',
'$opsi_d',
'$jawaban',
'PG_Biasa',
'Sedang',
1

)


");





if($sql){

$berhasil++;

}else{

$gagal++;

}



}




echo "

<script>

alert(
'Import selesai. Berhasil: $berhasil soal. Gagal: $gagal soal'
);


window.location='data_soal.php';


</script>

";



?>
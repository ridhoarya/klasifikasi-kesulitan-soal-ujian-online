<?php

error_reporting(E_ALL);
ini_set('display_errors',1);

if(session_status()===PHP_SESSION_NONE){
    session_start();
}

date_default_timezone_set('Asia/Jakarta');

require_once "../koneksi.php";


if(!isset($_SESSION['siswa_id'])){

    header("Location: login.html");
    exit;

}


$user_id=(int)$_SESSION['siswa_id'];

$sesi_id=(int)($_GET['sesi_id'] ?? 0);



if($sesi_id<=0){

    die("Sesi ujian tidak valid");

}



/*
=========================
DATA USER
=========================
*/


$qUser=mysqli_query($conn,"
SELECT *
FROM users
WHERE id='$user_id'
LIMIT 1
");


$user=mysqli_fetch_assoc($qUser);


if(!$user){

    die("User tidak ditemukan");

}





/*
=========================
DATA SESI
=========================
*/


$qSesi=mysqli_query($conn,"
SELECT 
s.*,
p.nama_paket

FROM sesi_ujian s

LEFT JOIN paket_ujian p

ON s.paket_ujian_id=p.id


WHERE s.id='$sesi_id'

AND s.user_id='$user_id'

LIMIT 1
");



$sesi=mysqli_fetch_assoc($qSesi);



if(!$sesi){

    die("Sesi tidak ditemukan");

}





/*
=========================
HITUNG NILAI
=========================
*/


$qHitung=mysqli_query($conn,"

SELECT

COUNT(*) total,

SUM(
CASE 
WHEN is_correct=1 THEN 1
ELSE 0
END
) benar,


SUM(
CASE 
WHEN is_correct=0 THEN 1
ELSE 0
END
) salah


FROM jawaban_siswa

WHERE sesi_id='$sesi_id'

AND user_id='$user_id'

");



$hasil=mysqli_fetch_assoc($qHitung);



$total=(int)($hasil['total'] ?? 0);

$benar=(int)($hasil['benar'] ?? 0);

$salah=(int)($hasil['salah'] ?? 0);



$nilai=0;


if($total>0){

    $nilai=($benar/$total)*100;

}



$status=$nilai>=75 ? "LULUS":"TIDAK LULUS";

$warna=$nilai>=75 ? "#16a34a":"#dc2626";





/*
=========================
DETAIL
=========================
*/


$qDetail=mysqli_query($conn,"

SELECT

j.id,
j.nomor_urut,
j.soal_id,
j.jawaban_pilih,
j.is_correct,
j.tipe_soal,


s.pertanyaan,
s.jawaban_benar,
s.gambar


FROM jawaban_siswa j


JOIN soal s

ON j.soal_id=s.id



WHERE 

j.sesi_id='$sesi_id'

AND j.user_id='$user_id'


ORDER BY j.nomor_urut ASC


");




function h($text){

return htmlspecialchars(
$text ?? '',
ENT_QUOTES,
'UTF-8'
);

}


?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width,initial-scale=1">

<title>Hasil Ujian</title>


<style>


body{

font-family:Arial,sans-serif;

background:#f1f5f9;

}



.container{

max-width:1100px;

margin:30px auto;

background:white;

padding:25px;

border-radius:15px;

}



.nilai{

text-align:center;

font-size:70px;

font-weight:bold;

color:<?php echo $warna;?>;

}



.status{

background:<?php echo $warna;?>;

color:white;

padding:12px 25px;

border-radius:10px;

display:inline-block;

}



.card{

background:#f8fafc;

padding:20px;

margin-top:20px;

border-radius:10px;

}



table{

width:100%;

border-collapse:collapse;

margin-top:20px;

table-layout:fixed;

}



th,td{

border:1px solid #ddd;

padding:10px;

word-wrap:break-word;

vertical-align:top;

}



th{

background:#e2e8f0;

}



td:nth-child(2){

width:35%;

}



td:nth-child(3){

width:20%;

}



img{

max-width:350px;

max-height:300px;

object-fit:contain;

border-radius:10px;

}



.benar{

color:green;

font-weight:bold;

}



.salah{

color:red;

font-weight:bold;

}


a{

display:inline-block;

margin-top:20px;

background:#2563eb;

color:white;

padding:10px 20px;

border-radius:8px;

text-decoration:none;

}


</style>


</head>



<body>


<div class="container">


<h1>Hasil Ujian</h1>



<div class="nilai">

<?php echo number_format($nilai,2); ?>

</div>



<center>

<div class="status">

<?php echo $status; ?>

</div>

</center>




<div class="card">


<b>Nama :</b>

<?php echo h($user['nama_lengkap']); ?>


<br>


<b>Paket :</b>

<?php echo h($sesi['nama_paket']); ?>


<br>


<b>Total Soal :</b>

<?php echo $total; ?>


<br>


<b>Benar :</b>

<?php echo $benar; ?>


<br>


<b>Salah :</b>

<?php echo $salah; ?>


</div>





<h2>Detail Jawaban</h2>



<table>


<tr>

<th>No</th>

<th>Pertanyaan</th>

<th>Gambar</th>

<th>Jawaban</th>

<th>Kunci</th>

<th>Status</th>

</tr>



<?php


while($d=mysqli_fetch_assoc($qDetail)){


?>

<tr>


<td>

<?php echo $d['nomor_urut']; ?>

</td>



<td>

<?php echo h($d['pertanyaan']); ?>

</td>



<td>


<?php if(!empty($d['gambar'])){ ?>


<img 

src="/assets/uploads/<?php echo h($d['gambar']); ?>"


>


<?php }else{ ?>

-

<?php } ?>


</td>




<td>

<?php echo h($d['jawaban_pilih']); ?>

</td>




<td>

<?php echo !empty($d['jawaban_benar']) 
? h($d['jawaban_benar']) 
: "-"; ?>

</td>




<td>


<?php


if(strtolower($d['tipe_soal'] ?? 'pg')=="pg"){


    if($d['is_correct']==1){

        echo "<span class='benar'>Benar</span>";

    }else{

        echo "<span class='salah'>Salah</span>";

    }


}else{


echo "<span style='color:#2563eb'>
Menunggu Penilaian
</span>";


}


?>


</td>


</tr>


<?php } ?>


</table>



<a href="pilih_ujian.php">

Kembali ke daftar ujian

</a>



</div>


</body>

</html>
<?php

error_reporting(E_ALL);
ini_set('display_errors',1);

if(session_status() === PHP_SESSION_NONE){
    session_start();
}

require_once __DIR__.'/../koneksi.php';


if(!isset($_SESSION['siswa_id'])){
    header("Location: login.html");
    exit;
}


$siswa_id=(int)$_SESSION['siswa_id'];



/* =====================
DATA SISWA
===================== */

$qSiswa=mysqli_query($conn,"
SELECT *
FROM users
WHERE id='$siswa_id'
LIMIT 1
");

if(!$qSiswa){
    die(mysqli_error($conn));
}

$siswa=mysqli_fetch_assoc($qSiswa);

if(!$siswa){
    die("Siswa tidak ditemukan");
}



/* =====================
PAKET
===================== */


$paket_id=(int)($_GET['paket_id'] ?? 0);

if($paket_id<=0){
    die("Paket tidak valid");
}


$qPaket=mysqli_query($conn,"
SELECT *
FROM paket_ujian
WHERE id='$paket_id'
LIMIT 1
");


if(!$qPaket){
    die(mysqli_error($conn));
}


$paket=mysqli_fetch_assoc($qPaket);


if(!$paket){
    die("Paket tidak ditemukan");
}


$nama_paket=$paket['nama_paket'];

$jumlah_soal=(int)($paket['jumlah_soal'] ?? 10);

if($jumlah_soal<=0){
    $jumlah_soal=10;
}



$durasi_menit=60;




/* =====================
CEK SESI
===================== */


$qSesi=mysqli_query($conn,"
SELECT *
FROM sesi_ujian
WHERE user_id='$siswa_id'
AND paket_ujian_id='$paket_id'
AND status='aktif'
ORDER BY id DESC
LIMIT 1
");


$sesi=mysqli_fetch_assoc($qSesi);



if($sesi){

    $sesi_id=(int)$sesi['id'];


    // cek apakah soal sudah masuk

    $cekSoal=mysqli_query($conn,"
    SELECT COUNT(*) jumlah
    FROM jawaban_siswa
    WHERE sesi_id='$sesi_id'
    ");


    $cek=mysqli_fetch_assoc($cekSoal);


    if($cek['jumlah']==0){

        buatSoal($conn,$paket_id,$sesi_id,$siswa_id,$jumlah_soal);

    }



}else{


    $mulai=date('Y-m-d H:i:s');


    mysqli_query($conn,"
    INSERT INTO sesi_ujian
    (
    user_id,
    paket_ujian_id,
    waktu_mulai,
    status
    )

    VALUES

    (
    '$siswa_id',
    '$paket_id',
    '$mulai',
    'aktif'
    )
    ") or die(mysqli_error($conn));


    $sesi_id=mysqli_insert_id($conn);



    buatSoal(
        $conn,
        $paket_id,
        $sesi_id,
        $siswa_id,
        $jumlah_soal
    );

}

function buatSoal($conn,$paket_id,$sesi_id,$siswa_id,$jumlah_soal){


$qSoal=mysqli_query($conn,"
SELECT *
FROM soal
WHERE paket_ujian_id='$paket_id'
ORDER BY RAND()
LIMIT $jumlah_soal
");


if(!$qSoal){
    die(mysqli_error($conn));
}


$no=1;


while($soal=mysqli_fetch_assoc($qSoal)){


$soal_id=(int)$soal['id'];

$tipe='pg';

if(isset($soal['tipe_soal'])){
    $tipe=mysqli_real_escape_string(
        $conn,
        $soal['tipe_soal']
    );
}



mysqli_query($conn,"
INSERT INTO jawaban_siswa
(
sesi_id,
user_id,
soal_id,
nomor_urut,
tipe_soal,
jawaban_pilih
)

VALUES

(
'$sesi_id',
'$siswa_id',
'$soal_id',
'$no',
'$tipe',
''
)

") or die(mysqli_error($conn));


$no++;

}


}


/* =====================
AMBIL SOAL
===================== */


$qJawaban=mysqli_query($conn,"
SELECT

js.soal_id,
js.tipe_soal,

s.pertanyaan,
s.opsi_a,
s.opsi_b,
s.opsi_c,
s.opsi_d,
s.gambar


FROM jawaban_siswa js

JOIN soal s

ON js.soal_id=s.id


WHERE js.sesi_id='$sesi_id'

AND js.user_id='$siswa_id'


ORDER BY js.nomor_urut ASC

");

if(!$qJawaban){

die(mysqli_error($conn));

}




$sisa=3600;


?>

<!DOCTYPE html>
<html>
<head>

<title><?php echo htmlspecialchars($nama_paket); ?></title>

<style>

*{
    box-sizing:border-box;
}


body{

    background:#eef4ff;

    font-family:Arial, sans-serif;

    margin:0;

    color:#0f172a;

}


.container{

    max-width:1000px;

    margin:auto;

    padding:20px;

}



.header{

    background:#2563eb;

    color:white;

    padding:25px;

    border-radius:20px;

    box-shadow:0 8px 20px rgba(0,0,0,.15);

}



.header h1{

    margin:0 0 10px;

    font-size:32px;

}



.header h3{

    margin:0;

    font-size:20px;

}




.timer{

    background:#1d4ed8; /* biru */

    color:white;

    margin-top:20px;

    padding:14px;

    border-radius:15px;

    text-align:center;

    font-size:24px;

    font-weight:bold;

    position:sticky;

    top:10px;

    z-index:10;

    box-shadow:0 5px 15px rgba(0,0,0,.2);

}




.card{

    background:white;

    padding:25px;

    margin-top:20px;

    border-radius:18px;

    box-shadow:0 5px 15px rgba(0,0,0,.08);

}



.card h3{

    color:#2563eb;

}



.card p{

    font-size:18px;

    line-height:1.6;

}




.opsi label{

    display:block;

    padding:15px;

    margin:12px 0;

    border:1px solid #d1d5db;

    border-radius:14px;

    cursor:pointer;

    font-size:17px;

    transition:.2s;

}



.opsi label:hover{

    background:#eff6ff;

    border-color:#2563eb;

}



.opsi input{

    margin-right:10px;

    transform:scale(1.2);

}



textarea{

    width:100%;

    padding:15px;

    border-radius:12px;

    border:1px solid #ddd;

    font-size:16px;

}



button{

    width:100%;

    background:#2563eb;

    color:white;

    padding:16px;

    border:none;

    border-radius:14px;

    font-size:18px;

    font-weight:bold;

}



button:hover{

    background:#1d4ed8;

}



@keyframes pulse{

    50%{

        opacity:.5;

    }

}





/* KHUSUS HP */

@media(max-width:600px){



.container{

    padding:12px;

}



.header{

    padding:20px;

    border-radius:18px;

}



.header h1{

    font-size:24px;

}



.header h3{

    font-size:17px;

}



.timer{

    font-size:20px;

    padding:12px;

}



.card{

    padding:18px;

}



.card p{

    font-size:16px;

}



.opsi label{

    font-size:15px;

    padding:14px;

}



}

</style>

</head>


<body>


<div class="container">


<div class="header">

<h1>
<?php echo htmlspecialchars($nama_paket);?>
</h1>


<h3>
Peserta :
<?php echo htmlspecialchars($siswa['nama_lengkap']);?>
</h3>


<div class="timer">

⏱ Sisa waktu :
<span id="timer"></span>

</div>


</div>



<form action="submit.php" method="POST">


<input type="hidden" name="sesi_id" value="<?php echo $sesi_id;?>">


<?php


$no=1;


while($row=mysqli_fetch_assoc($qJawaban)){


?>


<div class="card">


<h3>
Soal <?php echo $no++;?>
</h3>


<p>
<?php echo nl2br(htmlspecialchars($row['pertanyaan']));?>
</p>

<?php if(!empty($row['gambar'])){ ?>

<img 
src="/assets/uploads/<?php echo htmlspecialchars($row['gambar']); ?>"
style="
max-width:400px;
margin:15px 0;
border-radius:10px;
display:block;
">

<?php } ?>

<?php if(strtolower($row['tipe_soal'])=="pg"){ ?>


<div class="opsi">


<label>
<input type="radio" name="jawaban[<?php echo $row['soal_id'];?>]" value="A">
A. <?php echo htmlspecialchars($row['opsi_a']);?>
</label>


<label>
<input type="radio" name="jawaban[<?php echo $row['soal_id'];?>]" value="B">
B. <?php echo htmlspecialchars($row['opsi_b']);?>
</label>


<label>
<input type="radio" name="jawaban[<?php echo $row['soal_id'];?>]" value="C">
C. <?php echo htmlspecialchars($row['opsi_c']);?>
</label>


<label>
<input type="radio" name="jawaban[<?php echo $row['soal_id'];?>]" value="D">
D. <?php echo htmlspecialchars($row['opsi_d']);?>
</label>


</div>


<?php }else{ ?>


<textarea 
name="jawaban[<?php echo $row['soal_id'];?>]"
rows="5"></textarea>


<?php } ?>


</div>



<?php } ?>



<div class="card">

<button type="submit">
Selesaikan Ujian
</button>


</div>



</form>


</div>



<script>

let waktu=<?php echo $sisa;?>;


function timer(){


let menit=Math.floor(waktu/60);

let detik=waktu%60;


let tampil=

menit.toString().padStart(2,'0')

+

":"

+

detik.toString().padStart(2,'0');



document.getElementById("timer").innerHTML=tampil;



let box=document.querySelector(".timer");


// 10 menit terakhir

if(waktu<=300){

box.style.background="#7c3aed"; // ungu saat 5 menit terakhir

box.style.animation="pulse .8s infinite";

}
else{

box.style.background="#1d4ed8";

}



if(waktu<=0){

alert("Waktu ujian habis!");

document.forms[0].submit();

return;

}



waktu--;


}



setInterval(timer,1000);

timer();


</script>



</body>
</html>
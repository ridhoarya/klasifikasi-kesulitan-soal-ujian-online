<?php

error_reporting(E_ALL);
ini_set('display_errors',1);

if(session_status()===PHP_SESSION_NONE){
    session_start();
}

require_once __DIR__.'/../koneksi.php';



/*
========================
CEK LOGIN
========================
*/

if(!isset($_SESSION['siswa_id'])){

    header("Location: login.html");
    exit;

}



$siswa_id=(int)$_SESSION['siswa_id'];

$sesi_id=(int)($_POST['sesi_id'] ?? 0);

$jawaban=$_POST['jawaban'] ?? [];



if($sesi_id<=0){

    die("Sesi ujian tidak ditemukan");

}




/*
========================
VALIDASI SESI
========================
*/


$qSesi=mysqli_query($conn,"

SELECT *

FROM sesi_ujian

WHERE id='$sesi_id'

AND user_id='$siswa_id'

LIMIT 1

");


$sesi=mysqli_fetch_assoc($qSesi);



if(!$sesi){

    die("Sesi ujian tidak valid");

}




/*
========================
AMBIL SOAL
========================
*/


$qSoal=mysqli_query($conn,"

SELECT

js.soal_id,

s.jawaban_benar

FROM jawaban_siswa js


JOIN soal s

ON js.soal_id=s.id


WHERE js.sesi_id='$sesi_id'

AND js.user_id='$siswa_id'


ORDER BY js.nomor_urut ASC

");



if(!$qSoal){

    die(mysqli_error($conn));

}




$benar=0;
$salah=0;
$kosong=0;
$total=0;



/*
========================
PROSES JAWABAN
========================
*/


while($row=mysqli_fetch_assoc($qSoal)){


    $soal_id=(int)$row['soal_id'];


    $jawaban_user="";


    if(isset($jawaban[$soal_id])){

        $jawaban_user=strtoupper(
            trim($jawaban[$soal_id])
        );

    }



    $kunci=strtoupper(
        trim($row['jawaban_benar'])
    );



    $is_correct=0;



    if($jawaban_user==""){


        $status="Kosong";

        $kosong++;


    }
    elseif($jawaban_user==$kunci){


        $status="Benar";

        $benar++;

        $is_correct=1;


    }
    else{


        $status="Salah";

        $salah++;


    }




    $jawaban_user=mysqli_real_escape_string(
        $conn,
        $jawaban_user
    );


    mysqli_query($conn,"

    UPDATE jawaban_siswa

    SET

    jawaban_pilih='$jawaban_user',

    is_correct='$is_correct',

    status='$status'


    WHERE

    sesi_id='$sesi_id'

    AND user_id='$siswa_id'

    AND soal_id='$soal_id'

    ");



    $total++;


}






/*
========================
HITUNG NILAI
========================
*/


$nilai=0;


if($total>0){

    $nilai=round(
        ($benar/$total)*100,
        2
    );

}





/*
========================
SIMPAN HASIL
========================
*/


mysqli_begin_transaction($conn);



try{


    // hapus hasil lama jika ada

    mysqli_query($conn,"

    DELETE FROM hasil

    WHERE sesi_id='$sesi_id'

    AND user_id='$siswa_id'

    ");




    mysqli_query($conn,"

    INSERT INTO hasil

    (

    user_id,

    sesi_id,

    nilai,

    benar,

    salah,

    kosong,

    total_soal

    )


    VALUES


    (

    '$siswa_id',

    '$sesi_id',

    '$nilai',

    '$benar',

    '$salah',

    '$kosong',

    '$total'

    )


    ");




    mysqli_query($conn,"

    UPDATE sesi_ujian

    SET

    status='selesai',

    waktu_selesai=NOW()

    WHERE id='$sesi_id'

    ");




    mysqli_commit($conn);



}
catch(Exception $e){


    mysqli_rollback($conn);

    die($e->getMessage());


}





header(

"Location: review_hasil.php?sesi_id=".$sesi_id

);


exit;


?>
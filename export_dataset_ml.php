<?php

error_reporting(E_ALL);
ini_set('display_errors',1);

session_start();

require_once "../koneksi.php";


/*
=========================
EXPORT DATASET ML
=========================
*/


header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=dataset_kesulitan_soal.csv');


$output = fopen("php://output", "w");


// Header CSV

fputcsv($output, [

    'soal_id',
    'pertanyaan',
    'jumlah_jawab',
    'jumlah_benar',
    'jumlah_salah',
    'difficulty_index',
    'label_kesulitan'

], ";");




/*
=========================
AMBIL DATA ANALISIS SOAL
=========================
*/


$query=mysqli_query($conn,"


SELECT

s.id,
s.pertanyaan,


COUNT(j.id) AS jumlah_jawab,


SUM(
CASE
WHEN j.is_correct=1 THEN 1
ELSE 0
END
) AS jumlah_benar,


SUM(
CASE
WHEN j.is_correct=0 THEN 1
ELSE 0
END
) AS jumlah_salah


FROM soal s


LEFT JOIN jawaban_siswa j

ON s.id=j.soal_id


GROUP BY s.id


ORDER BY s.id ASC



");




while($data=mysqli_fetch_assoc($query)){



    $jumlah=(int)$data['jumlah_jawab'];

    $benar=(int)$data['jumlah_benar'];

    $salah=(int)$data['jumlah_salah'];



    /*
    =========================
    DIFFICULTY INDEX
    =========================

    Rumus:
    jumlah benar / jumlah jawaban

    */

    if($jumlah>0){

        $difficulty=$benar/$jumlah;

    }else{

        $difficulty=0;

    }





    /*
    =========================
    LABEL ML

    0 = Sulit
    1 = Sedang
    2 = Mudah

    =========================
    */


    if($difficulty>=0.80){

        $label=2;


    }elseif($difficulty>=0.40){


        $label=1;


    }else{


        $label=0;


    }





    fputcsv($output,[


        $data['id'],

        $data['pertanyaan'],

        $jumlah,

        $benar,

        $salah,

        round($difficulty,3),

        $label


    ], ";");



}



fclose($output);

exit;


?>
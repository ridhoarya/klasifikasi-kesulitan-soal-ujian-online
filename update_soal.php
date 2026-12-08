<?php

include __DIR__ . '/auth_admin.php';
include __DIR__ . '/../koneksi.php';



if($_SERVER['REQUEST_METHOD'] != 'POST'){

    header("Location: data_soal.php");
    exit;

}



$id = (int)$_POST['id'];



$jenis_soal = mysqli_real_escape_string(
    $conn,
    $_POST['jenis_soal']
);



$tingkat_kesulitan = mysqli_real_escape_string(
    $conn,
    $_POST['tingkat_kesulitan']
);



$pertanyaan = mysqli_real_escape_string(
    $conn,
    $_POST['pertanyaan']
);



$opsi_a = mysqli_real_escape_string(
    $conn,
    $_POST['opsi_a']
);



$opsi_b = mysqli_real_escape_string(
    $conn,
    $_POST['opsi_b']
);



$opsi_c = mysqli_real_escape_string(
    $conn,
    $_POST['opsi_c']
);



$opsi_d = mysqli_real_escape_string(
    $conn,
    $_POST['opsi_d']
);



$jawaban_benar = mysqli_real_escape_string(
    $conn,
    $_POST['jawaban_benar']
);




$query = mysqli_query($conn,"

UPDATE soal SET


jenis_soal='$jenis_soal',


tingkat_kesulitan='$tingkat_kesulitan',


pertanyaan='$pertanyaan',


opsi_a='$opsi_a',


opsi_b='$opsi_b',


opsi_c='$opsi_c',


opsi_d='$opsi_d',


jawaban_benar='$jawaban_benar'


WHERE id='$id'


");




if($query){


    header(
        "Location: data_soal.php?success=update"
    );

    exit;


}else{


    die(
        "Gagal update soal : "
        .mysqli_error($conn)
    );


}


?>
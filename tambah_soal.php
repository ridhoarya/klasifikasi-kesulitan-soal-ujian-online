<?php

require_once __DIR__.'/auth_admin.php';
require_once __DIR__.'/../koneksi.php';


$qPaket=mysqli_query($conn,"

SELECT 
p.id,
p.nama_paket,
k.nama_kelas

FROM paket_ujian p

LEFT JOIN kelas k

ON p.kelas_id=k.id

ORDER BY p.id DESC

");


?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<title>Tambah Soal</title>

<link rel="stylesheet" href="../assets/style.css">

<style>

.container{
max-width:900px;
margin:30px auto;
background:white;
padding:30px;
border-radius:15px;
}


input,textarea,select{

width:100%;
padding:10px;
margin-bottom:15px;
border-radius:8px;
border:1px solid #ddd;

}


button{

background:#2563eb;
color:white;
padding:12px 25px;
border:0;
border-radius:10px;
cursor:pointer;

}


</style>

</head>


<body>


<div class="container">


<h1>Tambah Soal</h1>


<form action="proses_tambah_soal.php" method="POST" enctype="multipart/form-data">



<label>Paket Ujian</label>

<select name="paket_ujian_id" required>


<option value="">-- Pilih Paket --</option>


<?php while($p=mysqli_fetch_assoc($qPaket)){ ?>


<option value="<?= $p['id']; ?>">

<?= htmlspecialchars(
$p['nama_paket']." - ".$p['nama_kelas']
); ?>

</option>


<?php } ?>


</select>




<label>Tipe Soal</label>


<select name="tipe_soal" id="tipe">

<option value="pg">
Pilihan Ganda
</option>

<option value="essay">
Essay
</option>

</select>




<label>Pertanyaan</label>

<textarea 
name="pertanyaan"
rows="5"
required></textarea>




<label>Gambar Soal</label>

<input 
type="file"
name="gambar"
accept="image/*">





<div id="pg">


<label>Opsi A</label>
<input name="opsi_a">


<label>Opsi B</label>
<input name="opsi_b">


<label>Opsi C</label>
<input name="opsi_c">


<label>Opsi D</label>
<input name="opsi_d">


<label>Kunci Jawaban</label>


<select name="jawaban_benar">

<option value="A">A</option>

<option value="B">B</option>

<option value="C">C</option>

<option value="D">D</option>

</select>


</div>




<div id="essay" style="display:none">


<label>Jawaban Ideal</label>


<textarea 
name="jawaban_essay_ideal"
rows="5"></textarea>


</div>





<button type="submit">

Simpan Soal

</button>



</form>



</div>



<script>


let tipe=document.getElementById('tipe');

let pg=document.getElementById('pg');

let essay=document.getElementById('essay');



tipe.onchange=function(){


if(this.value=="essay"){

pg.style.display="none";

essay.style.display="block";


}else{


pg.style.display="block";

essay.style.display="none";


}


}



</script>


</body>

</html>
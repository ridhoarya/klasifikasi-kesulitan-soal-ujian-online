<?php

include __DIR__ . '/auth_admin.php';
include __DIR__ . '/../koneksi.php';


$id=(int)$_GET['id'];


$q=mysqli_query($conn,"
SELECT *
FROM soal
WHERE id='$id'
");


$soal=mysqli_fetch_assoc($q);


if(!$soal){

die("Soal tidak ditemukan");

}

?>


<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<title>Edit Soal</title>

<link rel="stylesheet" href="/assets/style.css?v=701">

</head>


<body>


<div class="admin-layout">


<aside class="sidebar">

<div class="sidebar-brand">

<img src="/assets/logo.png">

<h2>Admin Panel</h2>

</div>

</aside>



<main class="admin-content">


<h1>Edit Soal</h1>


<div class="card">


<form action="/admin/update_soal.php"
method="POST"
enctype="multipart/form-data">


<input type="hidden"
name="id"
value="<?= $soal['id']; ?>">



<label>
Jenis Soal
</label>


<select name="jenis_soal"
class="input">


<option value="PG_Biasa"
<?= $soal['jenis_soal']=="PG_Biasa"?'selected':''; ?>>

PG Biasa

</option>


<option value="PG_Konsep"
<?= $soal['jenis_soal']=="PG_Konsep"?'selected':''; ?>>

PG Konsep

</option>


<option value="PG_Perhitungan"
<?= $soal['jenis_soal']=="PG_Perhitungan"?'selected':''; ?>>

PG Perhitungan

</option>


<option value="PG_HOTS"
<?= $soal['jenis_soal']=="PG_HOTS"?'selected':''; ?>>

PG HOTS

</option>


</select>



<br>



<label>
Tingkat Kesulitan
</label>


<select name="tingkat_kesulitan"
class="input">


<option value="Mudah"
<?= $soal['tingkat_kesulitan']=="Mudah"?'selected':''; ?>>

Mudah

</option>


<option value="Sedang"
<?= $soal['tingkat_kesulitan']=="Sedang"?'selected':''; ?>>

Sedang

</option>


<option value="Sulit"
<?= $soal['tingkat_kesulitan']=="Sulit"?'selected':''; ?>>

Sulit

</option>


</select>




<br>


<label>Pertanyaan</label>

<textarea name="pertanyaan"
class="input"
rows="5"><?= htmlspecialchars($soal['pertanyaan']); ?></textarea>




<label>Opsi A</label>

<input class="input"
name="opsi_a"
value="<?= htmlspecialchars($soal['opsi_a']); ?>">



<label>Opsi B</label>

<input class="input"
name="opsi_b"
value="<?= htmlspecialchars($soal['opsi_b']); ?>">



<label>Opsi C</label>

<input class="input"
name="opsi_c"
value="<?= htmlspecialchars($soal['opsi_c']); ?>">



<label>Opsi D</label>

<input class="input"
name="opsi_d"
value="<?= htmlspecialchars($soal['opsi_d']); ?>">



<label>
Jawaban Benar
</label>


<select name="jawaban_benar"
class="input">


<?php foreach(['A','B','C','D'] as $x){ ?>

<option value="<?= $x; ?>"
<?= $soal['jawaban_benar']==$x?'selected':''; ?>>

<?= $x; ?>

</option>


<?php } ?>


</select>



<br>


<button class="btn-login">

Simpan Perubahan

</button>


</form>


</div>


</main>


</div>


</body>

</html>
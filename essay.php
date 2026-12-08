<?php
include "../koneksi.php";

// ambil soal essay
$soal = mysqli_query($koneksi, "SELECT * FROM soal WHERE tipe_soal='essay'");
?>

<h2>Ujian Essay</h2>

<form action="submit.php" method="POST">

<?php while($row = mysqli_fetch_assoc($soal)) { ?>

    <div style="margin-bottom:20px;">
        <h4><?php echo $row['pertanyaan']; ?></h4>

        <input type="hidden" name="soal_id[]" value="<?php echo $row['id']; ?>">

        <textarea name="jawaban[]" rows="5" cols="60" placeholder="Jawaban kamu..."></textarea>
    </div>

<?php } ?>

<button type="submit">Kirim Jawaban</button>

</form>
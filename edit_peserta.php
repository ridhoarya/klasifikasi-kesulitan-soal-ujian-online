<?php

include __DIR__.'/auth_admin.php';
include __DIR__.'/../koneksi.php';


$id = (int)($_GET['id'] ?? 0);


if($id<=0){
    die("ID peserta tidak valid");
}


// ambil data peserta

$data=mysqli_query($conn,"
SELECT *
FROM users
WHERE id='$id'
LIMIT 1
");


if(!$data || mysqli_num_rows($data)==0){

    die("Data peserta tidak ditemukan.");

}


$peserta=mysqli_fetch_assoc($data);




// update data

if(isset($_POST['update'])){


    $nama=mysqli_real_escape_string(
        $conn,
        $_POST['nama_lengkap']
    );


    $username=mysqli_real_escape_string(
        $conn,
        $_POST['username']
    );


    $password=mysqli_real_escape_string(
        $conn,
        $_POST['password']
    );



    mysqli_query($conn,"
    UPDATE users SET

    nama_lengkap='$nama',
    username='$username',
    password='$password'

    WHERE id='$id'
    ");



    echo "
    <script>
    alert('Data peserta berhasil diperbarui');
    window.location='data_peserta.php';
    </script>
    ";

    exit;

}



?>

<!DOCTYPE html>
<html>

<head>

<title>Edit Peserta</title>

<link rel="stylesheet" href="/assets/style.css">

</head>


<body>


<div class="admin-content">


<h1>Edit Peserta</h1>


<div class="card">


<form method="POST">


<label>ID Peserta</label>

<input class="input"
value="<?=htmlspecialchars($peserta['id_peserta']);?>"
readonly>


<br>


<label>Nama Lengkap</label>

<input 
class="input"
type="text"
name="nama_lengkap"
value="<?=htmlspecialchars($peserta['nama_lengkap']);?>"
required>


<br>


<label>Username</label>

<input 
class="input"
type="text"
name="username"
value="<?=htmlspecialchars($peserta['username']);?>"
required>



<br>


<label>Password</label>

<input 
class="input"
type="text"
name="password"
value="<?=htmlspecialchars($peserta['password']);?>"
required>



<br>


<button 
class="btn-login"
name="update">

Simpan Perubahan

</button>


<a href="data_peserta.php">
Kembali
</a>


</form>


</div>


</div>


</body>

</html>
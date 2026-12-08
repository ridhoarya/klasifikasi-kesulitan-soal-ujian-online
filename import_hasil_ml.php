<?php

include "auth_admin.php";
include "../koneksi.php";

?>


<!DOCTYPE html>
<html>

<head>

<title>
Import Hasil ML
</title>

</head>


<body>


<h2>
Import Hasil Prediksi Machine Learning
</h2>


<form action="proses_import_ml.php"
method="POST"
enctype="multipart/form-data">


<input type="file"
name="file"
accept=".csv"
required>


<br><br>


<button type="submit">
Upload Dataset
</button>


</form>
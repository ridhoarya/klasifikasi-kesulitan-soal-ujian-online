<?php

include "auth_admin.php";
include "../koneksi.php";

?>

<h2>
Import Evaluasi Model ML
</h2>


<form action="proses_import_evaluasi.php"
method="POST"
enctype="multipart/form-data">

<input type="file"
name="file"
accept=".csv"
required>

<br><br>

<button>
Upload
</button>

</form>
<?php
session_start();
session_unset();
session_destroy();

header("Location: /siswa/login.html");
exit;
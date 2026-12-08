<?php
session_start();

if (!isset($_SESSION['login_admin'])) {
    header("Location: /admin/login_admin.html");
    exit;
}

$admin_id = $_SESSION['admin_id'];
$admin_nama = $_SESSION['admin_nama'];
$admin_username = $_SESSION['admin_username'];
$admin_role = $_SESSION['admin_role'];
$admin_mapel_id = $_SESSION['admin_mapel_id'] ?? 0;
?>
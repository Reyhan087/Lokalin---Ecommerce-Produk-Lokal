<?php
// Konfigurasi Database
$db_host = "dbserver";
$db_user = "root";
$db_pass = "rootpass123";
$db_name = "appdb";

// Koneksi ke database
$sql = mysqli_connect($db_host, $db_user, $db_pass, $db_name);

// Cek koneksi
if (!$sql) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// Set charset UTF-8
mysqli_set_charset($sql, "utf8");
?>
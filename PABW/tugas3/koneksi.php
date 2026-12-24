<?php
// Pengaturan koneksi database (XAMPP)
$server        = "127.0.0.1";
$user          = "root";
$password      = "";
$nama_database = "ppdb_online";
$port          = 3306;

// Nonaktifkan error otomatis supaya pesan error bisa kita tulis sendiri
mysqli_report(MYSQLI_REPORT_OFF);

$db = mysqli_connect($server, $user, $password, $nama_database, $port);

if (!$db) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

mysqli_set_charset($db, "utf8mb4");
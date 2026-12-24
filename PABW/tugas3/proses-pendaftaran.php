<?php
include "koneksi.php";

// Halaman ini hanya boleh dibuka lewat formulir
if (!isset($_POST['daftar'])) {
    header("Location: form-daftar.php");
    exit;
}

// Mengambil dan merapikan data formulir
$nama          = trim($_POST['nama'] ?? '');
$alamat        = trim($_POST['alamat'] ?? '');
$no_hp         = trim($_POST['no_hp'] ?? '');
$jenis_kelamin = $_POST['jenis_kelamin'] ?? '';
$agama         = $_POST['agama'] ?? '';
$sekolah_asal  = trim($_POST['sekolah_asal'] ?? '');

// Daftar pilihan yang diperbolehkan
$daftarJk    = ["Laki-laki", "Perempuan"];
$daftarAgama = ["Islam", "Kristen", "Katolik", "Hindu", "Buddha", "Konghucu"];

// Validasi di sisi server (validasi browser bisa dilewati)
if (mb_strlen($nama) < 3 || mb_strlen($nama) > 64
    || $alamat === '' || mb_strlen($alamat) > 255
    || !preg_match('/^[0-9]{9,14}$/', $no_hp)
    || !in_array($jenis_kelamin, $daftarJk)
    || !in_array($agama, $daftarAgama)
    || $sekolah_asal === '' || mb_strlen($sekolah_asal) > 64) {
    header("Location: index.php?status=tidak-valid");
    exit;
}

// Menyimpan dengan prepared statement (mencegah SQL injection)
$query = "INSERT INTO calon_siswa (nama, alamat, jenis_kelamin, agama, sekolah_asal, no_hp)
          VALUES (?, ?, ?, ?, ?, ?)";
$stmt = mysqli_prepare($db, $query);

if (!$stmt) {
    die("Query gagal disiapkan: " . mysqli_error($db));
}

mysqli_stmt_bind_param($stmt, "ssssss", $nama, $alamat, $jenis_kelamin, $agama, $sekolah_asal, $no_hp);

if (mysqli_stmt_execute($stmt)) {
    header("Location: index.php?status=sukses");
} else {
    header("Location: index.php?status=gagal");
}
exit;
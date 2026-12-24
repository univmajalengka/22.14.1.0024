<?php
// Mengambil status dari alamat (?status=...) untuk menampilkan notifikasi
$status = $_GET['status'] ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PPDB Online</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header><h2>PPDB Online</h2></header>

<main class="container">
    <h1 style="margin-bottom:8px;">Selamat Datang!</h1>
    <p class="deskripsi">Sistem Pendaftaran Peserta Didik Baru. Silakan isi formulir pendaftaran, atau lihat data siswa yang sudah terdaftar.</p>

    <?php if ($status === 'sukses'): ?>
        <div class="alert success">Pendaftaran berhasil! Data kamu sudah tersimpan.</div>
    <?php elseif ($status === 'gagal'): ?>
        <div class="alert error">Pendaftaran gagal disimpan. Silakan coba kembali.</div>
    <?php elseif ($status === 'tidak-valid'): ?>
        <div class="alert error">Data tidak valid. Periksa kembali isian formulir.</div>
    <?php endif; ?>

    <section class="card">
        <h3>Pendaftaran Siswa Baru</h3>
        <p class="deskripsi">Klik tombol di bawah untuk mulai mengisi formulir.</p>
        <a href="form-daftar.php" class="button">Mulai Pendaftaran</a>
        <a href="data-siswa.php" class="button">Lihat Data Siswa</a>
    </section>
</main>

<footer>&copy; 2026 PPDB Online</footer>
</body>
</html>
<?php
include "koneksi.php";

// ===== HAPUS DATA (dikirim lewat tombol Hapus) =====
if (isset($_POST['hapus'])) {
    $id = (int) ($_POST['id'] ?? 0);
    $stmt = mysqli_prepare($db, "DELETE FROM calon_siswa WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    header("Location: data-siswa.php?status=dihapus");
    exit;
}

// ===== AMBIL DATA (dengan pencarian opsional) =====
$q = trim($_GET['q'] ?? '');

if ($q !== '') {
    $cari = "%" . $q . "%";
    $stmt = mysqli_prepare($db, "SELECT * FROM calon_siswa
                                 WHERE nama LIKE ? OR sekolah_asal LIKE ?
                                 ORDER BY id DESC");
    mysqli_stmt_bind_param($stmt, "ss", $cari, $cari);
} else {
    $stmt = mysqli_prepare($db, "SELECT * FROM calon_siswa ORDER BY id DESC");
}

if (!$stmt) {
    die("Query gagal disiapkan: " . mysqli_error($db));
}

mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$jumlah = $result ? mysqli_num_rows($result) : 0;
$status = $_GET['status'] ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Siswa - PPDB Online</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header><h2>PPDB Online</h2></header>

<main class="container lebar">
    <a href="index.php" class="back">&larr; Kembali ke Beranda</a>

    <?php if ($status === 'dihapus'): ?>
        <div class="alert success">Data berhasil dihapus.</div>
    <?php endif; ?>

    <section class="card">
        <h1>Data Siswa Terdaftar</h1>
        <p class="deskripsi">Menampilkan <strong><?= $jumlah ?></strong> data siswa.</p>

        <form method="get" class="cari">
            <input type="text" name="q" placeholder="Cari nama atau sekolah asal..."
                   value="<?= htmlspecialchars($q) ?>">
            <button type="submit">Cari</button>
        </form>

        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nama Lengkap</th>
                    <th>Alamat</th>
                    <th>No. HP</th>
                    <th>Jenis Kelamin</th>
                    <th>Agama</th>
                    <th>Sekolah Asal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($jumlah > 0): $no = 1; ?>
                    <?php while ($siswa = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= htmlspecialchars($siswa['nama']) ?></td>
                        <td><?= htmlspecialchars($siswa['alamat']) ?></td>
                        <td><?= htmlspecialchars($siswa['no_hp']) ?></td>
                        <td><?= htmlspecialchars($siswa['jenis_kelamin']) ?></td>
                        <td><?= htmlspecialchars($siswa['agama']) ?></td>
                        <td><?= htmlspecialchars($siswa['sekolah_asal']) ?></td>
                        <td>
                            <form method="post" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                <input type="hidden" name="id" value="<?= (int) $siswa['id'] ?>">
                                <button type="submit" name="hapus" class="button merah">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="8" class="empty">Belum ada data siswa yang cocok.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </section>
</main>

</body>
</html>
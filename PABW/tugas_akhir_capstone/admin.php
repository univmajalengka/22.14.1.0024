<?php
// Halaman admin: lihat, edit, hapus data pemesanan
session_start();
require "koneksi.php";
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

function aman($teks) { return htmlspecialchars((string) $teks, ENT_QUOTES, "UTF-8"); }

// Samakan dengan harga di simpan.php dan script.js
$daftar = ["Semarang City Stay" => 637000, "Jogja Sea View Trip" => 30000, "Jakarta City Stay" => 1694208];

$_SESSION["token"] ??= bin2hex(random_bytes(16)); // pelindung formulir palsu (CSRF)
$token = $_SESSION["token"];
$pesan = "";
$post = $_SERVER["REQUEST_METHOD"] === "POST";
if ($post && !hash_equals($token, $_POST["token"] ?? "")) exit("Sesi tidak valid. Muat ulang halaman.");
$aksi = $post ? ($_POST["aksi"] ?? "") : "";

$data = [];
$edit = null;
  $konek = new mysqli($host, $user, $pass, $db);

  if ($aksi === "hapus") {
    $id = (int) $_POST["id"];
    $q = $konek->prepare("DELETE FROM pemesanan WHERE id = ?");
    $q->bind_param("i", $id);
    $q->execute();
    $pesan = "Data dihapus.";
  }

  if ($aksi === "ubah") {
    $id = (int) $_POST["id"];
    $nama = trim($_POST["nama"] ?? "");
    $kontak = trim($_POST["kontak"] ?? "");
    $jumlah = (int) ($_POST["jumlah"] ?? 0);
    $tanggal = $_POST["tanggal"] ?? "";
    $paket = $_POST["paket"] ?? "";
    $cek = DateTime::createFromFormat("Y-m-d", $tanggal);
    if ($nama === "" || strlen($nama) > 100 || !preg_match('/^(\+62|0)[0-9]{8,13}$/', $kontak)
        || $jumlah < 1 || $jumlah > 50 || !$cek || $cek->format("Y-m-d") !== $tanggal || !isset($daftar[$paket])) {
      $pesan = "Data belum valid, perubahan tidak disimpan.";
    } else {
      $harga = $daftar[$paket];
      if ($paket === "Jogja Sea View Trip" && $cek->format("N") >= 5) $harga = 50000; // Jumat-Minggu
      $total = $harga * $jumlah;
      $q = $konek->prepare("UPDATE pemesanan SET nama=?, kontak=?, jumlah=?, tanggal=?, paket=?, total=? WHERE id=?");
      $q->bind_param("ssissii", $nama, $kontak, $jumlah, $tanggal, $paket, $total, $id);
      $q->execute();
      $pesan = "Data diperbarui.";
    }
  }

  $data = $konek->query("SELECT * FROM pemesanan ORDER BY id DESC")->fetch_all(MYSQLI_ASSOC);
  foreach ($data as $d) if ($d["id"] == ($_GET["edit"] ?? 0) && $aksi !== "ubah") $edit = $d;
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin Pemesanan | Jelajah Kota</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="style.css" rel="stylesheet">
</head>
<body>
<div class="container py-4">
  <h1 class="h3">Admin Pemesanan</h1>
  <p><a href="index.html">Kembali ke website</a></p>
  <?php if ($pesan): ?><div class="alert alert-info"><?= aman($pesan) ?></div><?php endif; ?>

  <?php if ($edit): ?>
  <form method="post" action="admin.php" class="row g-2 bg-white p-3 rounded mb-4">
    <h2 class="h5">Edit data #<?= (int) $edit["id"] ?></h2>
    <input type="hidden" name="token" value="<?= $token ?>">
    <input type="hidden" name="id" value="<?= (int) $edit["id"] ?>">
    <div class="col-md-4"><label>Nama</label><input class="form-control" name="nama" value="<?= aman($edit["nama"]) ?>" required></div>
    <div class="col-md-4"><label>Kontak</label><input class="form-control" name="kontak" value="<?= aman($edit["kontak"]) ?>" required></div>
    <div class="col-md-4"><label>Jumlah</label><input class="form-control" type="number" min="1" max="50" name="jumlah" value="<?= (int) $edit["jumlah"] ?>" required></div>
    <div class="col-md-4"><label>Tanggal</label><input class="form-control" type="date" name="tanggal" value="<?= aman($edit["tanggal"]) ?>" required></div>
    <div class="col-md-4"><label>Paket</label><select class="form-select" name="paket">
      <?php foreach ($daftar as $nama => $harga): ?>
        <option <?= $nama === $edit["paket"] ? "selected" : "" ?>><?= $nama ?></option>
      <?php endforeach; ?>
    </select></div>
    <div class="col-12"><button class="btn btn-utama" name="aksi" value="ubah">Simpan perubahan</button> <a href="admin.php" class="btn btn-light">Batal</a></div>
  </form>
  <?php endif; ?>

  <div class="table-responsive">
    <table class="table table-striped bg-white align-middle">
      <tr><th>Nama</th><th>Kontak</th><th>Paket</th><th>Jumlah</th><th>Tanggal</th><th>Total</th><th>Aksi</th></tr>
      <?php foreach ($data as $d): ?>
      <tr>
        <td><?= aman($d["nama"]) ?></td><td><?= aman($d["kontak"]) ?></td><td><?= aman($d["paket"]) ?></td>
        <td><?= (int) $d["jumlah"] ?></td><td><?= aman($d["tanggal"]) ?></td><td>Rp<?= number_format($d["total"], 0, ",", ".") ?></td>
        <td class="text-nowrap">
          <a class="btn btn-sm btn-warning" href="admin.php?edit=<?= (int) $d["id"] ?>">Edit</a>
          <form method="post" action="admin.php" class="d-inline" onsubmit="return confirm('Hapus data ini?')">
            <input type="hidden" name="token" value="<?= $token ?>">
            <input type="hidden" name="id" value="<?= (int) $d["id"] ?>">
            <button class="btn btn-sm btn-danger" name="aksi" value="hapus">Hapus</button>
          </form>
        </td>
      </tr>
      <?php endforeach; ?>
      <?php if (!$data): ?><tr><td colspan="7">Belum ada data.</td></tr><?php endif; ?>
    </table>
  </div>
</div>
</body>
</html>

<?php
// Menerima data formulir lalu menyimpannya ke database
header("Content-Type: application/json");

function balas($kode, $pesan) {
  http_response_code($kode);
  echo json_encode(["pesan" => $pesan]);
  exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") balas(405, "Metode tidak diizinkan.");

// Harga dihitung di server. Samakan dengan data di script.js
$daftar = [
  ["Semarang City Stay", 637000],
  ["Jogja Sea View Trip", 30000],
  ["Jakarta City Stay", 1694208],
];

$nama    = trim($_POST["nama"] ?? "");
$kontak  = trim($_POST["kontak"] ?? "");
$jumlah  = (int) ($_POST["jumlah"] ?? 0);
$tanggal = $_POST["tanggal"] ?? "";
$id      = $_POST["pilihan"] ?? "";

// Validasi ulang di server
$cek = DateTime::createFromFormat("Y-m-d", $tanggal);
if ($nama === "" || strlen($nama) > 100
    || !preg_match('/^(\+62|0)[0-9]{8,13}$/', $kontak)
    || $jumlah < 1 || $jumlah > 50
    || !$cek || $cek->format("Y-m-d") !== $tanggal
    || !isset($daftar[$id])) {
  balas(422, "Data belum valid.");
}
[$paket, $harga] = $daftar[$id];
// Obelix: Jumat-Minggu Rp50.000 (libur nasional belum dihitung)
if ($paket === "Jogja Sea View Trip" && $cek->format("N") >= 5) $harga = 50000;
$total = $harga * $jumlah;

try {
  mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
  require "koneksi.php";
  $konek = new mysqli($host, $user, $pass, $db);
  // Prepared statement mencegah SQL injection
  $q = $konek->prepare("INSERT INTO pemesanan (nama, kontak, jumlah, tanggal, paket, total) VALUES (?, ?, ?, ?, ?, ?)");
  $q->bind_param("ssissi", $nama, $kontak, $jumlah, $tanggal, $paket, $total);
  $q->execute();
} catch (Exception $e) {
  balas(500, "Gagal menyimpan. Cek koneksi database.");
}
balas(200, "Pemesanan tersimpan! $paket, jumlah $jumlah, total Rp" . number_format($total, 0, ",", ".") . ". (Simulasi tugas kuliah)");

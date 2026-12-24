<?php
// ===== FUNGSI =====

// Menentukan persentase diskon berdasarkan total belanja
function persenDiskon($total) {
    if ($total >= 200000) return 15;
    if ($total >= 100000) return 10;
    if ($total >= 50000)  return 5;
    return 0;
}

// Prosedur (fungsi) utama: menghitung nilai diskon dalam rupiah
function hitungDiskon($total) {
    return $total * persenDiskon($total) / 100;
}

// Mengubah angka menjadi format rupiah
function rupiah($angka) {
    return "Rp " . number_format($angka, 0, ",", ".");
}

// Petunjuk: kurang berapa lagi untuk naik ke tingkat diskon berikutnya
function petunjukDiskon($total) {
    $tingkat = [50000 => 5, 100000 => 10, 200000 => 15];
    foreach ($tingkat as $batas => $persen) {
        if ($total < $batas) {
            return "Tambah belanja " . rupiah($batas - $total) . " lagi untuk mendapat diskon $persen%.";
        }
    }
    return "Kamu sudah mendapat diskon tertinggi.";
}

// ===== PROSES FORMULIR =====
$hasil = null;
$pesanError = "";
$input = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $input = trim($_POST["total_belanja"] ?? "");

    if ($input === "" || !is_numeric($input) || $input < 0) {
        $pesanError = "Masukkan total belanja berupa angka 0 atau lebih.";
    } else {
        $total  = (float) $input;
        $diskon = hitungDiskon($total);
        $hasil  = [
            "total"   => $total,
            "persen"  => persenDiskon($total),
            "diskon"  => $diskon,
            "bayar"   => $total - $diskon,
            "petunjuk" => petunjukDiskon($total),
        ];
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kalkulator Diskon Belanja</title>
    <style>
        * { box-sizing: border-box; font-family: Arial, sans-serif; }
        body { background: #f0fdf4; color: #14532d; margin: 0; padding: 30px 16px; }
        .kotak { max-width: 460px; margin: 0 auto; background: #fff; padding: 26px;
                 border-radius: 14px; box-shadow: 0 4px 18px rgba(0,0,0,.08); }
        h2 { margin-top: 0; }
        label { font-weight: bold; font-size: 14px; }
        input { width: 100%; padding: 11px; margin: 8px 0 14px; font-size: 16px;
                border: 1px solid #86efac; border-radius: 8px; }
        button { width: 100%; padding: 12px; font-size: 16px; border: 0; border-radius: 8px;
                 background: #16a34a; color: #fff; cursor: pointer; }
        button:hover { background: #15803d; }
        .error { background: #fee2e2; color: #991b1b; padding: 10px; border-radius: 8px; margin-bottom: 14px; }
        .hasil { margin-top: 20px; padding: 14px; background: #f0fdf4; border: 1px solid #86efac; border-radius: 8px; }
        .hasil p { margin: 6px 0; }
        .bayar { font-size: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 22px; font-size: 14px; }
        th, td { padding: 8px; border-bottom: 1px solid #dcfce7; text-align: left; }
        th { background: #dcfce7; }
        tr.aktif td { background: #fef9c3; font-weight: bold; }
    </style>
</head>
<body>
<div class="kotak">
    <h2>Kalkulator Diskon Belanja</h2>

    <?php if ($pesanError): ?>
        <div class="error"><?= htmlspecialchars($pesanError) ?></div>
    <?php endif; ?>

    <form method="post">
        <label for="total_belanja">Total belanja (Rp)</label>
        <input type="number" id="total_belanja" name="total_belanja" min="0" step="1" required
               value="<?= htmlspecialchars($input) ?>">
        <button type="submit">Hitung Diskon</button>
    </form>

    <?php if ($hasil): ?>
    <div class="hasil">
        <p>Total belanja: <strong><?= rupiah($hasil["total"]) ?></strong></p>
        <p>Diskon (<?= $hasil["persen"] ?>%): <strong><?= rupiah($hasil["diskon"]) ?></strong></p>
        <p class="bayar">Total bayar: <strong><?= rupiah($hasil["bayar"]) ?></strong></p>
        <p><small><?= htmlspecialchars($hasil["petunjuk"]) ?></small></p>
    </div>
    <?php endif; ?>

    <table>
        <tr><th>Total belanja</th><th>Diskon</th></tr>
        <tr class="<?= ($hasil && $hasil["persen"] == 15) ? "aktif" : "" ?>"><td>&ge; Rp 200.000</td><td>15%</td></tr>
        <tr class="<?= ($hasil && $hasil["persen"] == 10) ? "aktif" : "" ?>"><td>Rp 100.000 - 199.999</td><td>10%</td></tr>
        <tr class="<?= ($hasil && $hasil["persen"] == 5)  ? "aktif" : "" ?>"><td>Rp 50.000 - 99.999</td><td>5%</td></tr>
        <tr class="<?= ($hasil && $hasil["persen"] == 0)  ? "aktif" : "" ?>"><td>&lt; Rp 50.000</td><td>0%</td></tr>
    </table>
</div>
</body>
</html>
# Jelajah Kota — Temukan Cerita di Setiap Perjalanan

Tugas Akhir Capstone mata kuliah Pengembangan Aplikasi Berbasis Web (PABW): UI website promosi wisata satu halaman.

## Destinasi
- Hotel Ciputra Semarang
- Obelix Sea View, Gunungkidul
- AYANA Midplaza Jakarta

## Fitur
- Navbar sticky dengan menu hamburger di HP
- Hero banner, kartu destinasi, dan galeri foto yang bisa diperbesar
- Tiga paket wisata dengan modal detail dan itinerary
- Formulir pemilihan paket dengan validasi JavaScript (simulasi), tersimpan di MySQL
- Halaman admin untuk melihat, mengedit, dan menghapus pemesanan
- Tautan pencarian video wisata di YouTube

## Teknologi
HTML5, CSS3, JavaScript, Bootstrap 5 (CDN), PHP, dan MySQL.

## Struktur
```text
capstone_final/
├── index.html
├── style.css
├── script.js
├── README.md
├── koneksi.php
├── simpan.php
├── admin.php
├── database.sql
└── assets/images/
```

## Cara menjalankan
Buka folder `capstone_final` di VS Code, lalu jalankan lewat Apache XAMPP (salin ke `htdocs`), import `database.sql` ke database `jelajah_kota`. Internet diperlukan untuk Bootstrap, font, dan foto online.

## Catatan
- Harga, jadwal, dan fasilitas paket hanya simulasi tugas kuliah, bukan informasi resmi pengelola.
- Foto adalah dokumentasi pribadi. Tarif hotel berupa kisaran dan dapat berubah.

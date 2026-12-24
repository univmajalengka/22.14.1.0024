// ===== 1. FOTO: ganti di sini, mis. lawang: "assets/images/lawang.jpg" =====
const wiki = nama => "https://en.wikipedia.org/wiki/Special:FilePath/" + encodeURIComponent(nama) + "?width=1280";
const FOTO = {
  // Foto pribadi (lokal)
  semarang: "assets/images/semarang.jpg",
  yogyakarta: "assets/images/yogyakarta.jpg",
  jakarta: "assets/images/jakarta.jpg",
  lawang: wiki("Lawang Sewu Semarang.jpg"),
  lonceng: wiki("The Bell of Locomotif within the Lawang Sewu Area, Semarang, Central Java, Indonesia.jpg"),
  taman: wiki("Tower in Taman Sari, 2014-05-19.jpg"),
  gerbang: wiki("Eastern face of Eastern Gate, Taman Sari, Yogyakarta, 2014-05-07.jpg"),
  monas: wiki("Jakarta Indonesia National-Monument-02.jpg"),
  relief: wiki("Relief of Indonesian History, Monas.JPG")
};

// ===== 2. DATA: ubah nama, teks, harga, dan video di sini =====
const data = [
  { foto:"lawang", tempat:"Lawang Sewu", kota:"Kota Semarang, Jawa Tengah",
    desk:"Bekas kantor pusat perusahaan kereta api Hindia Belanda (NIS), terkenal dengan deretan pintu dan jendelanya.",
    aktivitas:["Menikmati arsitektur","Mengenal sejarah perkeretaapian","Berfoto di lorong"],
    paket:"Semarang Heritage Walk", harga:125000,
    jadwal:["08.30 Berkumpul di Lawang Sewu","09.00 Tur sejarah gedung","10.30 Sesi foto arsitektur","12.00 Istirahat makan siang","13.00 Jalan santai sekitar Tugu Muda","15.00 Selesai"] },
  { foto:"taman", tempat:"Taman Sari", kota:"Kota Yogyakarta, DI Yogyakarta",
    desk:"Bekas taman kerajaan Kesultanan Yogyakarta yang dibangun pada pertengahan abad ke-18.",
    aktivitas:["Menyusuri kompleks bersejarah","Menikmati kolam pemandian","Berfoto di gerbang"],
    paket:"Jogja Heritage Experience", harga:150000,
    jadwal:["08.30 Berkumpul di Taman Sari","09.00 Tur kolam dan gerbang","10.30 Menyusuri kampung sekitar","12.00 Istirahat makan siang","13.00 Waktu bebas dan berfoto","14.00 Selesai"] },
  { foto:"monas", tempat:"Monumen Nasional (Monas)", kota:"Jakarta Pusat, DKI Jakarta",
    desk:"Tugu setinggi 132 meter di Lapangan Merdeka yang mengenang perjuangan kemerdekaan Indonesia.",
    aktivitas:["Berjalan di kawasan Merdeka","Melihat relief sejarah","Berfoto dengan latar tugu"],
    paket:"Jakarta Landmark Trip", harga:175000,
    jadwal:["08.00 Berkumpul di kawasan Monas","08.30 Jalan santai dan foto","09.30 Melihat relief sejarah","10.30 Kunjungan museum (jika buka)","12.00 Istirahat makan siang","13.00 Selesai"] }
];

const $ = id => document.getElementById(id);
const rupiah = n => "Rp" + n.toLocaleString("id-ID");
const daftar = arr => "<ul>" + arr.map(x => `<li>${x}</li>`).join("") + "</ul>";
const gambar = (kunci, alt) => `<img src="${FOTO[kunci]}" alt="${alt}">`;
const kartu = isi => `<div class="col-md-6 col-lg-4"><article class="kartu">${isi}</article></div>`;

// ===== 3. TAMPILKAN KARTU =====
document.querySelectorAll("[data-foto]").forEach(img => img.src = FOTO[img.dataset.foto]);

$("daftarDestinasi").innerHTML = data.map((d,i) => kartu(`${gambar(["semarang","yogyakarta","jakarta"][i], "Foto pribadi perjalanan, " + d.kota)}
  <div class="teks"><h3 class="h4">${d.tempat}</h3><strong>${d.kota}</strong><p>${d.desk}</p>${daftar(d.aktivitas)}
  <button class="btn btn-utama" onclick="detail(${i}, false)">Lihat Detail</button></div>`)).join("");

$("daftarPaket").innerHTML = data.map((d,i) => kartu(`${gambar(d.foto, d.paket)}
  <div class="teks"><h3 class="h4">${d.paket}</h3><div class="harga">${rupiah(d.harga)}/orang</div>
  <p>Durasi 1 hari. Jelajah santai ${d.tempat} bersama rombongan.</p>
  <button class="btn btn-utama" onclick="detail(${i}, true)">Lihat Detail</button></div>`)).join("");

$("daftarVideo").innerHTML = data.map(d => kartu(`${gambar(d.foto, "Thumbnail video " + d.tempat)}
  <div class="teks"><h3 class="h5">Menjelajahi ${d.tempat}</h3><p>Cari video suasana dan cerita ${d.tempat}.</p>
  <a class="btn btn-utama" target="_blank" rel="noopener" href="https://www.youtube.com/results?search_query=${encodeURIComponent("wisata " + d.tempat)}">Cari video di YouTube</a></div>`)).join("");

// [foto, keterangan]
const galeri = [["semarang","Cerita perjalanan di Semarang"],["yogyakarta","Menikmati pemandangan di Yogyakarta"],["jakarta","Cerita perjalanan di Jakarta"],
  ["lawang","Menikmati arsitektur Lawang Sewu"],["gerbang","Berfoto di gerbang Taman Sari"],["monas","Menikmati suasana kota di Monas"],
  ["lonceng","Mengamati koleksi di Lawang Sewu"],["relief","Membaca sejarah lewat relief Monas"],["taman","Berjalan di kawasan Taman Sari"]];
$("daftarGaleri").innerHTML = galeri.map(([f,t]) => `<button onclick="bukaFoto('${f}','${t}')" aria-label="Perbesar: ${t}">${gambar(f,t)}</button>`).join("");

$("kredit").innerHTML = Object.values(FOTO).filter(u => u.startsWith("http")).map((u,i) =>
  `<a href="${u.split("?")[0].replace("Special:FilePath/", "File:")}" target="_blank" rel="noopener">${i+1}</a>`).join("");

// ===== 4. MODAL =====
const modal = id => bootstrap.Modal.getOrCreateInstance($(id));
let terpilih = 0;

function bukaFoto(f, teks) {
  $("fotoBesar").src = FOTO[f];
  $("fotoBesar").alt = $("teksFoto").textContent = teks;
  modal("modalFoto").show();
}

function detail(i, isPaket) {
  const d = data[i];
  terpilih = i;
  $("judulDetail").textContent = isPaket ? d.paket : d.tempat;
  $("tombolPilih").parentElement.classList.toggle("d-none", !isPaket);
  $("isiDetail").innerHTML = isPaket ? `
    <p class="harga">${rupiah(d.harga)}/orang (simulasi)</p><p>Tujuan: ${d.tempat}, ${d.kota}. Durasi: 1 hari.</p>
    <h4 class="h6">Perkiraan itinerary</h4>${daftar(d.jadwal)}
    <h4 class="h6">Aktivitas</h4>${daftar(d.aktivitas)}
    <h4 class="h6">Termasuk</h4>${daftar(["Pendamping perjalanan","Air mineral","Dokumentasi sederhana"])}
    <h4 class="h6">Tidak termasuk</h4>${daftar(["Tiket masuk","Transportasi ke titik kumpul","Makan siang dan belanja pribadi"])}
    <h4 class="h6">Catatan dan ketentuan</h4>${daftar(["Paket dan fasilitas hanya simulasi","Jadwal dapat berubah mengikuti kondisi lokasi","Cek jam buka dan tiket ke pengelola","Pakai alas kaki nyaman"])}`
    : `<p>${d.kota}</p><p>${d.desk}</p><h4 class="h6">Aktivitas</h4>${daftar(d.aktivitas)}`;
  modal("modalDetail").show();
}

// Tutup detail dulu, baru buka formulir (agar modal tidak bertumpuk)
$("tombolPilih").addEventListener("click", () => {
  $("modalDetail").addEventListener("hidden.bs.modal", () => {
    const form = $("formPesan");
    form.reset();
    form.classList.remove("was-validated");
    $("hasil").classList.add("d-none");
    $("pilihan").value = terpilih;
    const t = new Date();
    $("tanggal").min = new Date(t - t.getTimezoneOffset() * 60000).toISOString().slice(0,10);
    modal("modalForm").show();
  }, { once:true });
  modal("modalDetail").hide();
});

// ===== 5. FORMULIR =====
$("pilihan").innerHTML = data.map((d,i) => `<option value="${i}">${d.paket}</option>`).join("");
$("formPesan").addEventListener("input", () => $("hasil").classList.add("d-none"));
$("formPesan").addEventListener("submit", e => {
  e.preventDefault(); // halaman tidak dimuat ulang
  const form = e.target;
  form.classList.add("was-validated");
  if (!form.checkValidity()) return;
  const d = data[$("pilihan").value], n = Number($("jumlah").value);
  // textContent aman dari input berisi kode HTML
  $("hasil").textContent = `Simulasi berhasil, ${$("nama").value.trim()}! ${d.paket}, ${n} peserta, tanggal ${$("tanggal").value}. Total ${rupiah(d.harga * n)}. Kontak: ${$("kontak").value}. Tidak ada pesanan sungguhan.`;
  $("hasil").classList.remove("d-none");
});

// Menu HP menutup setelah diklik
document.querySelectorAll("#menu a").forEach(a => a.addEventListener("click", () => {
  if ($("menu").classList.contains("show")) bootstrap.Collapse.getOrCreateInstance($("menu")).hide();
}));

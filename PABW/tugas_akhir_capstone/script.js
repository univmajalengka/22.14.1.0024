// ===== 1. FOTO =====
const FOTO = {
  semarang: "assets/images/semarang.jpg",
  yogyakarta: "assets/images/yogyakarta.jpg",
  jakarta: "assets/images/jakarta.jpg"
};

// ===== 2. DATA (harga juga ada di simpan.php dan admin.php) =====
const data = [
  { foto:"semarang", tempat:"Hotel Ciputra Semarang", kota:"Jl. Simpang Lima No.1, Semarang",
    desk:"Hotel di kawasan Simpang Lima, pusat Kota Semarang. Kisaran tarif sekitar Rp637.000 - Rp1.290.000 per malam.",
    aktivitas:["Menginap di pusat kota","Jalan santai di Simpang Lima","Berfoto"],
    paket:"Semarang City Stay", harga:637000, satuan:"kamar/malam", durasi:"2 hari 1 malam",
    jadwal:["Hari 1, 14.00 Check-in","16.00 Jalan santai di Simpang Lima","19.00 Makan malam bebas","Hari 2, 07.00 Waktu bebas","12.00 Check-out"] },
  { foto:"yogyakarta", tempat:"Obelix Sea View", kota:"Purwosari, Gunungkidul, DI Yogyakarta",
    desk:"Wisata perbukitan dengan panorama Samudra Hindia, pemandangan sunset, spot foto, dan pertunjukan seni.",
    aktivitas:["Menikmati sunset","Berfoto di sky deck","Menonton pertunjukan sesuai jadwal"],
    paket:"Jogja Sea View Trip", harga:30000, teksHarga:"Rp30.000 (Sen-Kam) / Rp50.000 (Jum-Min)", satuan:"orang", durasi:"1 hari",
    jadwal:["13.00 Berkumpul di lokasi","13.30 Berkeliling spot foto","15.00 Istirahat dan makan","17.00 Menikmati sunset","18.30 Selesai"] },
  { foto:"jakarta", tempat:"AYANA Midplaza Jakarta", kota:"Jl. Jend. Sudirman, Jakarta Pusat",
    desk:"Hotel di kawasan Sudirman. Kisaran tarif sekitar Rp1.694.208 - Rp3.448.244 per malam.",
    aktivitas:["Menginap di pusat bisnis Jakarta","Bersantai di hotel","Berfoto"],
    paket:"Jakarta City Stay", harga:1694208, satuan:"kamar/malam", durasi:"2 hari 1 malam",
    jadwal:["Hari 1, 14.00 Check-in","16.00 Bersantai di hotel","19.00 Makan malam bebas","Hari 2, 07.00 Waktu bebas","12.00 Check-out"] }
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
  <div class="teks"><h3 class="h4">${d.paket}</h3><div class="harga">${d.teksHarga || rupiah(d.harga)}/${d.satuan}</div>
  <p>Durasi ${d.durasi} di ${d.tempat}.</p>
  <button class="btn btn-utama" onclick="detail(${i}, true)">Lihat Detail</button></div>`)).join("");

$("daftarVideo").innerHTML = data.map(d => kartu(`${gambar(d.foto, "Thumbnail video " + d.tempat)}
  <div class="teks"><h3 class="h5">Menjelajahi ${d.tempat}</h3><p>Cari video suasana dan cerita ${d.tempat}.</p>
  <a class="btn btn-utama" target="_blank" rel="noopener" href="https://www.youtube.com/results?search_query=${encodeURIComponent("wisata " + d.tempat)}">Cari video di YouTube</a></div>`)).join("");

// [foto, keterangan]
const galeri = [["semarang","Hotel Ciputra Semarang"],["yogyakarta","Obelix Sea View, Gunungkidul"],["jakarta","AYANA Midplaza Jakarta"]];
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
    <p class="harga">${d.teksHarga || rupiah(d.harga)}/${d.satuan} (simulasi)</p><p>Tujuan: ${d.tempat}, ${d.kota}. Durasi: ${d.durasi}.</p>
    <h4 class="h6">Perkiraan itinerary</h4>${daftar(d.jadwal)}
    <h4 class="h6">Aktivitas</h4>${daftar(d.aktivitas)}
    <h4 class="h6">Termasuk</h4>${daftar(d.satuan === "orang" ? ["Tiket masuk"] : ["Kamar untuk 1 malam"])}
    <h4 class="h6">Tidak termasuk</h4>${daftar(d.satuan === "orang" ? ["Wahana dan kursi VIP pertunjukan","Transportasi","Makan"] : ["Transportasi","Makan dan belanja pribadi","Layanan tambahan hotel"])}
    <h4 class="h6">Catatan dan ketentuan</h4>${daftar(["Paket dan fasilitas hanya simulasi","Jadwal dapat berubah mengikuti kondisi lokasi","Cek jam buka dan tiket ke pengelola","Pakai alas kaki nyaman"])}`
    : `<p>${d.kota}</p><p>${d.desk}</p><h4 class="h6">Aktivitas</h4>${daftar(d.aktivitas)}`;
  modal("modalDetail").show();
}

// Tombol Pilih Paket: tutup detail, lalu pindah ke form pemesanan
$("tombolPilih").addEventListener("click", () => {
  $("modalDetail").addEventListener("hidden.bs.modal", () => {
    $("pilihan").value = terpilih;
    $("hasil").classList.add("d-none");
    $("pemesanan").scrollIntoView();
    $("nama").focus({ preventScroll:true });
  }, { once:true });
  modal("modalDetail").hide();
});

// Tanggal paling awal = hari ini
const t = new Date();
$("tanggal").min = new Date(t - t.getTimezoneOffset() * 60000).toISOString().slice(0,10);

// ===== 5. FORMULIR =====
$("pilihan").innerHTML = data.map((d,i) => `<option value="${i}">${d.paket}</option>`).join("");
$("formPesan").addEventListener("input", () => $("hasil").classList.add("d-none"));
$("formPesan").addEventListener("submit", async e => {
  e.preventDefault(); // halaman tidak dimuat ulang
  const form = e.target;
  form.classList.add("was-validated");
  if (!form.checkValidity()) return;

  const tombol = form.querySelector("button");
  const hasil = $("hasil");
  tombol.disabled = true; // cegah klik ganda
  let berhasil = false, pesan = "Gagal terhubung. Jalankan lewat XAMPP atau hosting, bukan Live Server.";
  try {
    const res = await fetch("simpan.php", { method: "POST", body: new FormData(form) });
    pesan = (await res.json()).pesan;
    berhasil = res.ok;
  } catch (err) { console.error(err); }

  hasil.textContent = pesan;
  hasil.className = "alert mt-3 " + (berhasil ? "alert-success" : "alert-danger");
  tombol.disabled = false;
});

// Menu HP menutup setelah diklik
document.querySelectorAll("#menu a").forEach(a => a.addEventListener("click", () => {
  if ($("menu").classList.contains("show")) bootstrap.Collapse.getOrCreateInstance($("menu")).hide();
}));

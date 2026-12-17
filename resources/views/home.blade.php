
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Veloura - Salon Kecantikan</title>

<style>
*{margin:0;padding:0;box-sizing:border-box}
:root{--krem:#faf6f0;--merah:#bd7887;--gelap:#392c29;--abu:#82736e;--putih:#fff}
html{scroll-behavior:smooth}
body{font-family:Arial,sans-serif;background:var(--krem);color:var(--gelap)}
a{text-decoration:none;color:inherit}
.pengumuman{background:var(--gelap);color:white;text-align:center;padding:10px;font-size:10px;letter-spacing:2px}
nav{min-height:85px;background:white;display:flex;align-items:center;justify-content:space-between;padding:18px 7%;gap:20px}
.logo{font:30px Georgia,serif;letter-spacing:3px}
.logo small{display:block;text-align:center;font:10px Arial;letter-spacing:4px;margin-top:5px;color:var(--merah)}
.menu{display:flex;gap:25px;font-size:13px;flex-wrap:wrap}
.menu a:hover{color:var(--merah)}
.tombol{display:inline-block;background:var(--merah);color:white;padding:15px 22px;font-size:11px;letter-spacing:1px;border:1px solid var(--merah);cursor:pointer;transition:.3s}
.tombol:hover{background:var(--gelap);border-color:var(--gelap)}
.tombol-garis{background:transparent;color:var(--gelap);border-color:#cbbcb4}
.pembuka{display:grid;grid-template-columns:1fr 1fr;background:#eee1d6;min-height:510px}
.teks-pembuka{padding:65px 12%;display:flex;flex-direction:column;justify-content:center;align-items:flex-start}
.label{font-size:10px;letter-spacing:3px;color:var(--merah);font-weight:bold;margin-bottom:20px}
h1{font:clamp(40px,5vw,65px)/1.12 Georgia,serif;font-weight:normal;margin-bottom:22px}
.teks-pembuka p{font-size:14px;color:var(--abu);line-height:1.9;margin-bottom:28px}
.tombol-baris{display:flex;gap:12px;flex-wrap:wrap}
.foto-pembuka{min-height:510px;background:#e2cfc1}
.foto-pembuka img{width:100%;height:100%;min-height:510px;object-fit:cover;display:block}
.bagian{padding:75px 7%}
.judul-bagian{text-align:center;margin:0 auto 40px}
.judul-bagian .label{margin-bottom:12px}
h2{font:40px Georgia,serif;font-weight:normal;margin-bottom:13px}
.judul-bagian p{font-size:13px;color:var(--abu);line-height:1.9}
.daftar-layanan{display:grid;grid-template-columns:repeat(4,1fr);gap:20px}
.kartu-layanan{background:white;padding:12px 12px 25px;transition:.3s}
.kartu-layanan:hover{transform:translateY(-5px);box-shadow:0 12px 30px #4a302010}
.foto-layanan{height:220px;background:#eee0d7;overflow:hidden;margin-bottom:20px}
.foto-layanan img{width:100%;height:100%;object-fit:cover;transition:.4s}
.kartu-layanan:hover img{transform:scale(1.05)}
.kartu-layanan h3{font:22px Georgia,serif;font-weight:normal;margin:0 8px 10px}
.kartu-layanan p{font-size:12px;color:var(--abu);line-height:1.8;margin:0 8px 18px}
.kartu-layanan a{font-size:10px;color:var(--merah);margin:0 8px}
.tentang{display:grid;grid-template-columns:1fr 1fr;gap:60px;align-items:center;background:#f0e5db}
.foto-tentang{height:430px;background:#e3d0c3;overflow:hidden}
.foto-tentang img{width:100%;height:100%;object-fit:cover}
.teks-tentang p{font-size:13px;color:var(--abu);line-height:2;margin:20px 0 28px}
.galeri{display:grid;grid-template-columns:repeat(4,1fr);gap:15px}
.galeri img{width:100%;height:250px;object-fit:cover;background:#e8d9cf}
.promo{margin:0 7%;padding:45px 6%;background:#e8d5ca;display:flex;justify-content:space-between;align-items:center;gap:20px}
.promo h2{font-size:36px;margin:12px 0}
.promo p{font-size:13px;color:var(--abu);margin-bottom:22px;line-height:1.8}
.huruf-hias{font:75px Georgia,serif;color:#b47c80}
.daftar-ulasan{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:22px;align-items:stretch}
.ulasan{background:white;padding:20px;border-radius:16px;border:1px solid #efd8dc;overflow:hidden;line-height:1.8;font-size:13px;color:var(--abu);box-shadow:0 5px 18px #392c2910;transition:.3s}
.ulasan:hover{transform:translateY(-5px);box-shadow:0 12px 28px #392c2918}
.foto-ulasan{width:100%;max-width:220px;height:180px;object-fit:cover;display:block;border-radius:12px;margin:0 auto 15px;background:#eee0d7}
.ulasan .bintang{color:#d5a044;font-size:20px;letter-spacing:2px;margin-bottom:10px}
.ulasan p{line-height:1.8;color:var(--abu);min-height:48px}
.ulasan strong{display:block;color:var(--gelap);margin-top:16px;font-size:14px}
.pemesanan{background:var(--gelap);color:white;text-align:center;padding:75px 20px}
.pemesanan .label{color:#e5b2bd}
.pemesanan p{font-size:13px;line-height:1.9;color:#e1d5d0;margin:15px 0 28px}
footer{background:#2b211f;color:#d8c9c2;padding:35px 7%;display:flex;justify-content:space-between;gap:20px;font-size:11px;line-height:1.9}

@media(max-width:850px){
nav{padding:20px 5%;flex-wrap:wrap}
.menu{order:3;width:100%;justify-content:center;gap:15px}
.pembuka,.tentang{grid-template-columns:1fr}
.teks-pembuka{padding:48px 8%}
.foto-pembuka,.foto-pembuka img{height:330px;min-height:330px}
.bagian{padding:50px 5%}
.daftar-layanan{grid-template-columns:repeat(2,minmax(0,1fr));gap:12px}
.foto-layanan{height:175px}
.tentang{padding:50px 7%;gap:28px}
.foto-tentang{height:300px}
.galeri{grid-template-columns:repeat(2,1fr)}
.galeri img{height:190px}
.promo{margin:0 5%;padding:30px 6%;flex-wrap:wrap}
.daftar-ulasan{grid-template-columns:1fr}
footer{flex-direction:column}
h2{font-size:33px}
}
</style>
</head>

<body>

<div class="pengumuman">
SELAMAT DATANG DI VELOURA — WAKTUNYA MEMANJAKAN DIRI
</div>

<nav>
<a href="/" class="logo">VELOURA<small>SALON KECANTIKAN</small></a>
<div class="menu">
<a href="/">Beranda</a>
<a href="/layanan">Layanan</a>
<a href="#tentang">Tentang Kami</a>
<a href="#galeri">Galeri</a>
<a href="#ulasan">Ulasan</a>
<a href="/admin/login">Dashboard Admin</a>
<a href="/admin/login">Pendapatan</a>
</div>
<a href="/booking" class="tombol">BUAT JANJI</a>
</nav>

<section class="pembuka" id="beranda">
<div class="teks-pembuka">
<div class="label">SELAMAT DATANG DI VELOURA</div>
<h1>Pancarkan<br>Kecantikan Alami.</h1>
<p>Nikmati pengalaman perawatan kecantikan yang nyaman dengan sentuhan profesional. Saatnya tampil percaya diri dan merawat diri dengan istimewa.</p>
<div class="tombol-baris">
<a href="#layanan" class="tombol">LIHAT LAYANAN</a>
<a href="#tentang" class="tombol tombol-garis">TENTANG SALON</a>
</div>
</div>
<div class="foto-pembuka">
<img src="https://images.unsplash.com/photo-1560869713-7d0a29430803?auto=format&fit=crop&w=1200&q=85" alt="Penataan rambut di salon">
</div>
</section>

<section class="bagian" id="layanan">
<div class="judul-bagian">
<div class="label">PILIHAN PERAWATAN</div>
<h2>Layanan Salon Kami</h2>
<p>Temukan perawatan yang sesuai dengan kebutuhan dan gaya favoritmu.</p>
</div>
<div class="daftar-layanan">
<div class="kartu-layanan">
<div class="foto-layanan"><img src="https://images.unsplash.com/photo-1562322140-8baeececf3df?auto=format&fit=crop&w=700&q=80" alt="Potong rambut"></div>
<h3>Potong dan Tata Rambut</h3>
<p>Gaya rambut yang disesuaikan dengan bentuk wajah dan keinginanmu.</p>
<a href="/layanan">PILIH LAYANAN ↗</a>
</div>
<div class="kartu-layanan">
<div class="foto-layanan"><img src="https://images.unsplash.com/photo-1522337360788-8b13dee7a37e?auto=format&fit=crop&w=700&q=80" alt="Pewarnaan rambut"></div>
<h3>Pewarnaan Rambut</h3>
<p>Pilihan warna menarik untuk menyempurnakan penampilanmu.</p>
<a href="/layanan">PILIH LAYANAN ↗</a>
</div>
<div class="kartu-layanan">
<div class="foto-layanan"><img src="https://images.unsplash.com/photo-1560869713-7d0a29430803?auto=format&fit=crop&w=700&q=80" alt="Perawatan rambut"></div>
<h3>Perawatan Rambut</h3>
<p>Perawatan untuk membantu rambut terasa lembut dan terawat.</p>
<a href="/layanan">PILIH LAYANAN ↗</a>
</div>
<div class="kartu-layanan">
<div class="foto-layanan"><img src="https://images.unsplash.com/photo-1487412947147-5cebf100ffc2?auto=format&fit=crop&w=700&q=80" alt="Perawatan wajah"></div>
<h3>Perawatan Wajah</h3>
<p>Luangkan waktu untuk merawat dan menyegarkan kulit wajah.</p>
<a href="/layanan">PILIH LAYANAN ↗</a>
</div>
</div>
</section>

<section class="bagian tentang" id="tentang">
<div class="foto-tentang">
<img src="https://images.unsplash.com/photo-1521590832167-7bcbfaa6381f?auto=format&fit=crop&w=1000&q=85" alt="Suasana interior salon">
</div>
<div class="teks-tentang">
<div class="label">KENALI VELOURA</div>
<h2>Kecantikanmu,<br>Kebanggaan Kami.</h2>
<p>Veloura hadir sebagai tempat untuk merawat diri dengan nyaman. Kami ingin setiap pelanggan mendapatkan pelayanan yang ramah, suasana yang menenangkan, dan perawatan sesuai kebutuhannya.</p>
<a href="#pemesanan" class="tombol">JADWALKAN PERAWATAN</a>
</div>
</section>

<section class="bagian" id="galeri">
<div class="judul-bagian">
<div class="label">INSPIRASI PENAMPILAN</div>
<h2>Galeri Salon Kami</h2>
<p>Temukan inspirasi gaya rambut dan suasana perawatan yang menenangkan.</p>
</div>
<div class="galeri">
<img src="https://images.unsplash.com/photo-1522337360788-8b13dee7a37e?auto=format&fit=crop&w=600&q=80" alt="Inspirasi gaya rambut">
<img src="https://images.unsplash.com/photo-1560869713-7d0a29430803?auto=format&fit=crop&w=600&q=80" alt="Hasil penataan rambut">
<img src="https://images.unsplash.com/photo-1521590832167-7bcbfaa6381f?auto=format&fit=crop&w=600&q=80" alt="Interior salon">
<img src="https://images.unsplash.com/photo-1562322140-8baeececf3df?auto=format&fit=crop&w=600&q=80" alt="Perawatan rambut">
</div>
</section>

<section class="promo">
<div>
<div class="label">WAKTUNYA MERAWAT DIRI</div>
<h2>Saatnya Kamu Bersinar.</h2>
<p>Jadikan waktu perawatan sebagai momen istimewa untuk dirimu sendiri.</p>
<a href="#pemesanan" class="tombol">BUAT JANJI SEKARANG</a>
</div>
<div class="huruf-hias">V.</div>
</section>

<section class="bagian" id="ulasan">
<div class="judul-bagian">
<div class="label">CERITA PELANGGAN</div>
<h2>Kesan dari Pelanggan</h2>
<p>Kenyamanan dan kepuasan pelanggan menjadi hal yang berarti bagi kami.</p>
</div>

<div style="text-align:center;margin-bottom:30px;">
<a href="/booking" class="tombol">BUAT BOOKING</a>
</div>

<div class="daftar-ulasan">
@forelse (($ulasan ?? collect()) as $item)
<div class="ulasan">

@if (!empty($item->foto))
<img src="{{ asset('storage/' . $item->foto) }}"
class="foto-ulasan"
alt="Foto pengalaman pelanggan Veloura"
loading="lazy">
@endif

<div class="bintang" aria-label="Rating {{ $item->rating }} dari 5">
@for ($i = 1; $i <= 5; $i++)
{{ $i <= $item->rating ? '★' : '☆' }}
@endfor
</div>

<p>"{{ $item->komentar ?: 'Terima kasih telah memilih Veloura.' }}"</p>
<strong>— {{ $item->nama }}</strong>
</div>
@empty
<div class="ulasan" style="grid-column:1/-1;text-align:center;">
Belum ada ulasan pelanggan.
</div>
@endforelse
</div>
</section>

<section class="pemesanan" id="pemesanan">
<div class="label">VELOURA SALON KECANTIKAN</div>
<h2>Waktunya Memanjakan Diri.</h2>
<p>Jadwalkan perawatan kecantikanmu bersama kami.</p>
<a href="/booking" class="tombol">BUAT BOOKING</a>
</section>

<footer>
<div>VELOURA — SALON KECANTIKAN</div>
<div>Terima kasih telah mempercayakan perawatanmu kepada kami.</div>
</footer>

</body>
</html>

<?php
// ===== KONFIGURASI (edit di sini) =====
$wa_number = '628xxxxxxxxxx'; // GANTI: nomor WhatsApp format 62, tanpa + dan 0 depan
$ig_url    = 'https://instagram.com/mafiabarbershop_';
$maps_url  = 'https://www.google.com/maps/search/?api=1&query=' . urlencode('Mafia Barbershop Jl. Danau Sentarum 33 Pontianak');
$alamat    = 'Jl. Danau Sentarum 33, Samping Gg. H. Ngadio, Pontianak';
$jam_buka  = '10.00 – 00.00 WIB, Setiap Hari';

$prices = array(
  'Potong Rambut' => array('Anak' => '30K', 'Dewasa' => '40K', 'Paket Komplit' => '50K', 'Rapih Kepala Saja' => '25K'),
  'Grooming & Styling' => array('Cukur Jenggot/Kumis' => '20K', 'Clean Shave' => '40K', 'Styling Pomade' => '30K', 'Hair Wash' => '20K'),
  'Perawatan' => array('Keramas Relax' => '30K', 'Tonic Hair Booster' => '25K', 'Creambath' => '50K', 'Scrub Wajah' => '50K'),
  'Color & Bleach' => array('Warna Rambut' => '250K', 'Highlight/Bleach' => '300K', 'Semir Hitam' => '100K', 'Treatment Ketombe' => '150K'),
);

// SESUAIKAN isi layanan tiap paket dengan data asli barbershop
$packages = array(
  array('name' => 'MANLY',    'price' => '50K', 'popular' => false, 'items' => array('Potong Rambut Dewasa', 'Hair Wash', 'Styling Pomade')),
  array('name' => 'LEGEND',   'price' => '60K', 'popular' => false, 'items' => array('Potong Rambut Dewasa', 'Cukur Jenggot/Kumis', 'Hair Wash', 'Styling Pomade')),
  array('name' => 'ULTIMATE', 'price' => '75K', 'popular' => true,  'items' => array('Paket Komplit', 'Keramas Relax', 'Cukur Jenggot/Kumis', 'Styling Pomade')),
  array('name' => 'MAFIA',    'price' => '90K', 'popular' => false, 'items' => array('Paket Komplit', 'Clean Shave', 'Creambath', 'Styling Pomade')),
);

// Taruh foto di folder images/ (rasio 3:4). Jika belum ada, tampil placeholder gelap.
$gallery = array(
  array('Low Fade', 'images/low-fade.jpg'),
  array('French Crop', 'images/french-crop.jpg'),
  array('Slick Back', 'images/slick-back.jpg'),
  array('Comma Hair', 'images/comma-hair.jpg'),
);

function e($s) { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Mafia Barbershop Pontianak – Cuts • Shaves • Confidence</title>
<meta name="description" content="Mafia Barbershop Pontianak: potong rambut, cukur, grooming, perawatan, dan color. Buka 10.00–00.00 WIB setiap hari. Booking kursi via WhatsApp.">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
<style>
:root{--bg:#0B0B0D;--bg2:#141418;--gold:#D4AF37;--tx:#F4F4F5;--tx2:#A1A1AA;--line:rgba(212,175,55,.25)}
*{box-sizing:border-box;margin:0;padding:0}
html{scroll-behavior:smooth;scroll-padding-top:72px}
body{background:var(--bg);color:var(--tx);font-family:Inter,system-ui,sans-serif;line-height:1.6}
h1,h2,h3,.brand{font-family:Cinzel,Georgia,serif;letter-spacing:.04em}
a{color:inherit;text-decoration:none}
.wrap{max-width:1140px;margin:0 auto;padding:0 20px}
section{padding:72px 0}
.alt{background:var(--bg2)}
.sec-title{font-size:clamp(1.6rem,4vw,2.2rem);text-align:center;margin-bottom:8px}
.sec-sub{text-align:center;color:var(--tx2);margin-bottom:36px}
.btn{display:inline-block;padding:12px 24px;border-radius:4px;font-weight:600;border:1px solid var(--gold);cursor:pointer;font:600 .95rem Inter,sans-serif;transition:.2s}
.btn-gold{background:var(--gold);color:#0B0B0D}
.btn-gold:hover{background:#e6c457}
.btn-line{background:transparent;color:var(--gold)}
.btn-line:hover{background:rgba(212,175,55,.12)}
:focus-visible{outline:2px solid var(--gold);outline-offset:2px}
/* navbar */
header{position:sticky;top:0;z-index:50;background:rgba(11,11,13,.92);backdrop-filter:blur(8px);border-bottom:1px solid var(--line)}
.nav{display:flex;align-items:center;justify-content:space-between;height:64px;gap:16px}
.brand{font-weight:700;color:var(--gold);font-size:1.05rem;white-space:nowrap}
.brand span{color:var(--tx)}
.menu{display:flex;gap:28px;font-size:.9rem;color:var(--tx2)}
.menu a:hover{color:var(--gold)}
.nav .btn{padding:8px 16px;font-size:.85rem}
/* hero */
.hero{padding:96px 0 84px;text-align:center;background:radial-gradient(ellipse at top,#1c1c22 0,var(--bg) 70%)}
.tag{color:var(--gold);letter-spacing:.3em;font-size:.8rem;text-transform:uppercase;margin-bottom:18px}
.hero h1{font-size:clamp(2.2rem,7vw,4.2rem);line-height:1.1;margin-bottom:20px}
.info{color:var(--tx2);margin-bottom:30px}
.info b{color:var(--tx);font-weight:500}
.cta{display:flex;gap:12px;justify-content:center;flex-wrap:wrap}
/* tabs */
.tabs{display:flex;gap:8px;justify-content:center;flex-wrap:wrap;margin-bottom:28px}
.tab{background:transparent;color:var(--tx2);border:1px solid #2c2c33;padding:10px 18px;border-radius:999px;cursor:pointer;font:500 .9rem Inter,sans-serif}
.tab[aria-selected="true"]{background:var(--gold);color:#0B0B0D;border-color:var(--gold)}
.panel{display:none;max-width:640px;margin:0 auto;background:var(--bg);border:1px solid var(--line);border-radius:8px;padding:8px 24px}
.panel.on{display:block}
.row{display:flex;justify-content:space-between;gap:12px;padding:16px 0;border-bottom:1px dashed #2c2c33}
.row:last-child{border:0}
.row .p{color:var(--gold);font-weight:600}
/* paket */
.grid4{display:grid;grid-template-columns:repeat(4,1fr);gap:20px}
.card{background:var(--bg2);border:1px solid #26262d;border-radius:8px;padding:28px 22px;display:flex;flex-direction:column;position:relative}
.alt .card{background:var(--bg)}
.card.pop{border:2px solid var(--gold)}
.badge{position:absolute;top:-12px;left:50%;transform:translateX(-50%);background:var(--gold);color:#0B0B0D;font-size:.72rem;font-weight:700;padding:3px 14px;border-radius:999px;letter-spacing:.1em;text-transform:uppercase}
.card h3{font-size:1.3rem}
.price{color:var(--gold);font-size:2rem;font-family:Cinzel,serif;font-weight:700;margin:6px 0 14px}
.card ul{list-style:none;color:var(--tx2);font-size:.92rem;margin-bottom:22px;flex:1}
.card li{padding:5px 0 5px 20px;position:relative}
.card li:before{content:"✓";color:var(--gold);position:absolute;left:0}
.card .btn{text-align:center}
/* galeri */
.gal-head{display:flex;justify-content:space-between;align-items:flex-end;margin-bottom:28px;gap:12px;flex-wrap:wrap}
.gal-head h2{font-size:clamp(1.6rem,4vw,2.2rem)}
.gal-head a{color:var(--gold);font-size:.9rem;border-bottom:1px solid var(--gold)}
.photo{aspect-ratio:3/4;border-radius:8px;background:linear-gradient(160deg,#22222a,#0f0f12);background-size:cover;background-position:center;position:relative;overflow:hidden;border:1px solid #26262d}
.photo span{position:absolute;left:0;right:0;bottom:0;padding:36px 14px 12px;background:linear-gradient(transparent,rgba(0,0,0,.85));font-family:Cinzel,serif;font-weight:600}
/* form */
.form{max-width:520px;margin:0 auto;background:var(--bg2);border:1px solid var(--line);border-radius:10px;padding:30px}
label{display:block;font-size:.85rem;color:var(--tx2);margin:14px 0 6px}
input,select{width:100%;background:var(--bg);color:var(--tx);border:1px solid #33333b;border-radius:4px;padding:12px;font:400 1rem Inter,sans-serif;color-scheme:dark}
.two{display:grid;grid-template-columns:1fr 1fr;gap:12px}
.form .btn{width:100%;margin-top:22px}
.err{color:#f87171;font-size:.85rem;margin-top:10px;min-height:1.2em}
/* footer */
footer{background:#08080a;border-top:1px solid var(--line);padding:56px 0 24px}
.cols{display:grid;grid-template-columns:repeat(3,1fr);gap:32px}
footer h4{font-family:Cinzel,serif;color:var(--gold);margin-bottom:12px}
footer p{color:var(--tx2);font-size:.92rem;margin-bottom:12px}
.copy{text-align:center;color:#6b6b73;font-size:.8rem;margin-top:36px;padding-top:20px;border-top:1px solid #1d1d22}
@media(max-width:900px){.grid4{grid-template-columns:repeat(2,1fr)}.menu{display:none}}
@media(max-width:600px){section{padding:56px 0}.grid4,.cols{grid-template-columns:1fr}.two{grid-template-columns:1fr}.brand{font-size:.9rem}}
@media(prefers-reduced-motion:reduce){html{scroll-behavior:auto}}
</style>
</head>
<body>

<header>
  <div class="wrap nav">
    <a href="#top" class="brand">MAFIA <span>BARBERSHOP</span></a>
    <nav class="menu" aria-label="Menu utama">
      <a href="#harga">Daftar Harga</a><a href="#paket">Paket Spesial</a><a href="#galeri">Galeri</a><a href="#lokasi">Lokasi</a>
    </nav>
    <a href="#booking" class="btn btn-gold">Booking Sekarang</a>
  </div>
</header>

<main id="top">
<section class="hero">
  <div class="wrap">
    <p class="tag">Cuts • Shaves • Confidence</p>
    <h1>TAMPIL RAPI,<br>PENUH KARISMA.</h1>
    <p class="info"><b>Buka <?php echo e($jam_buka); ?></b><br><?php echo e($alamat); ?></p>
    <div class="cta">
      <a href="#booking" class="btn btn-gold">Reservasi Kursi</a>
      <a href="#harga" class="btn btn-line">Lihat Daftar Harga</a>
    </div>
  </div>
</section>

<section id="harga" class="alt">
  <div class="wrap">
    <h2 class="sec-title">DAFTAR HARGA</h2>
    <p class="sec-sub">Pilih kategori layanan</p>
    <div class="tabs" role="tablist">
      <?php $i = 0; foreach ($prices as $cat => $list): ?>
        <button class="tab" role="tab" id="tab<?php echo $i; ?>" aria-controls="panel<?php echo $i; ?>" aria-selected="<?php echo $i === 0 ? 'true' : 'false'; ?>"><?php echo e($cat); ?></button>
      <?php $i++; endforeach; ?>
    </div>
    <?php $i = 0; foreach ($prices as $cat => $list): ?>
      <div class="panel<?php echo $i === 0 ? ' on' : ''; ?>" role="tabpanel" id="panel<?php echo $i; ?>" aria-labelledby="tab<?php echo $i; ?>">
        <?php foreach ($list as $name => $price): ?>
          <div class="row"><span><?php echo e($name); ?></span><span class="p"><?php echo e($price); ?></span></div>
        <?php endforeach; ?>
      </div>
    <?php $i++; endforeach; ?>
  </div>
</section>

<section id="paket">
  <div class="wrap">
    <h2 class="sec-title">PAKET SPESIAL</h2>
    <p class="sec-sub">Bundling hemat untuk tampil maksimal</p>
    <div class="grid4">
      <?php foreach ($packages as $pk): ?>
        <article class="card<?php echo $pk['popular'] ? ' pop' : ''; ?>">
          <?php if ($pk['popular']): ?><span class="badge">Populer</span><?php endif; ?>
          <h3><?php echo e($pk['name']); ?></h3>
          <div class="price"><?php echo e($pk['price']); ?></div>
          <ul><?php foreach ($pk['items'] as $it): ?><li><?php echo e($it); ?></li><?php endforeach; ?></ul>
          <a href="#booking" class="btn <?php echo $pk['popular'] ? 'btn-gold' : 'btn-line'; ?> pick" data-layanan="Paket <?php echo e($pk['name']); ?> (<?php echo e($pk['price']); ?>)">Pilih Paket</a>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section id="galeri" class="alt">
  <div class="wrap">
    <div class="gal-head">
      <h2>GALERI GAYA RAMBUT</h2>
      <a href="<?php echo e($ig_url); ?>" target="_blank" rel="noopener">@mafiabarbershop_ di Instagram →</a>
    </div>
    <div class="grid4">
      <?php foreach ($gallery as $g): ?>
        <div class="photo" role="img" aria-label="Gaya rambut <?php echo e($g[0]); ?>" style="background-image:url('<?php echo e($g[1]); ?>')"><span><?php echo e($g[0]); ?></span></div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section id="booking">
  <div class="wrap">
    <h2 class="sec-title">BOOKING KURSI</h2>
    <p class="sec-sub">Isi data, pesan reservasi otomatis terkirim ke WhatsApp</p>
    <div class="form">
      <label for="nama">Nama</label>
      <input id="nama" type="text" placeholder="Nama kamu" autocomplete="name">
      <label for="layanan">Layanan / Paket</label>
      <select id="layanan">
        <option value="">— Pilih —</option>
        <optgroup label="Paket Spesial">
          <?php foreach ($packages as $pk): ?><option>Paket <?php echo e($pk['name']); ?> (<?php echo e($pk['price']); ?>)</option><?php endforeach; ?>
        </optgroup>
        <?php foreach ($prices as $cat => $list): ?>
          <optgroup label="<?php echo e($cat); ?>">
            <?php foreach ($list as $name => $price): ?><option><?php echo e($name); ?> (<?php echo e($price); ?>)</option><?php endforeach; ?>
          </optgroup>
        <?php endforeach; ?>
      </select>
      <div class="two">
        <div><label for="tgl">Tanggal</label><input id="tgl" type="date"></div>
        <div><label for="jam">Jam Kedatangan</label><input id="jam" type="time" min="10:00" step="900"></div>
      </div>
      <p class="err" id="err" role="alert"></p>
      <button type="button" class="btn btn-gold" id="kirim">Kirim ke WhatsApp</button>
    </div>
  </div>
</section>
</main>

<footer id="lokasi">
  <div class="wrap">
    <div class="cols">
      <div>
        <h4>MAFIA BARBERSHOP</h4>
        <p>Cuts • Shaves • Confidence. Barbershop dengan nuansa klasik untuk tampil rapi dan penuh karisma.</p>
        <p><a href="<?php echo e($ig_url); ?>" target="_blank" rel="noopener" style="color:var(--gold)">@mafiabarbershop_</a></p>
      </div>
      <div>
        <h4>ALAMAT</h4>
        <p><?php echo e($alamat); ?></p>
        <a href="<?php echo e($maps_url); ?>" target="_blank" rel="noopener" class="btn btn-line" style="padding:9px 18px;font-size:.85rem">Buka Google Maps</a>
      </div>
      <div>
        <h4>JAM OPERASIONAL</h4>
        <p>Setiap Hari<br>10.00 – 00.00 WIB</p>
      </div>
    </div>
    <p class="copy">&copy; <?php echo date('Y'); ?> Mafia Barbershop. All rights reserved.</p>
  </div>
</footer>

<script>
(function(){
  // Tabs
  var tabs = document.querySelectorAll('.tab'), panels = document.querySelectorAll('.panel');
  for (var i = 0; i < tabs.length; i++) {
    tabs[i].addEventListener('click', (function(idx){ return function(){
      for (var j = 0; j < tabs.length; j++) {
        tabs[j].setAttribute('aria-selected', j === idx ? 'true' : 'false');
        panels[j].className = 'panel' + (j === idx ? ' on' : '');
      }
    };})(i));
  }
  // Pilih paket -> isi form
  var sel = document.getElementById('layanan'), picks = document.querySelectorAll('.pick');
  for (var k = 0; k < picks.length; k++) {
    picks[k].addEventListener('click', function(){ sel.value = this.getAttribute('data-layanan'); });
  }
  // Tanggal minimal hari ini
  var tgl = document.getElementById('tgl'), d = new Date();
  tgl.min = d.getFullYear() + '-' + ('0' + (d.getMonth() + 1)).slice(-2) + '-' + ('0' + d.getDate()).slice(-2);
  // Kirim ke WhatsApp
  document.getElementById('kirim').addEventListener('click', function(){
    var nama = document.getElementById('nama').value.trim(), lay = sel.value,
        t = tgl.value, jam = document.getElementById('jam').value, err = document.getElementById('err');
    if (!nama || !lay || !t || !jam) { err.textContent = 'Mohon lengkapi semua data booking.'; return; }
    err.textContent = '';
    var p = t.split('-'), tglFmt = p[2] + '-' + p[1] + '-' + p[0];
    var msg = 'Halo Mafia Barbershop, saya ingin reservasi kursi.\n\n' +
              'Nama: ' + nama + '\nLayanan: ' + lay + '\nTanggal: ' + tglFmt + '\nJam: ' + jam + ' WIB\n\nTerima kasih.';
    window.open('https://wa.me/<?php echo e($wa_number); ?>?text=' + encodeURIComponent(msg), '_blank');
  });
})();
</script>
</body>
</html>
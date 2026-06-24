<?php
require_once __DIR__ . '/includes/functions.php';

$berita    = db()->query('SELECT * FROM berita ORDER BY urutan ASC, tanggal DESC LIMIT 3')->fetchAll();
$galeri    = db()->query('SELECT * FROM galeri ORDER BY urutan ASC LIMIT 5')->fetchAll();
$guru      = db()->query('SELECT * FROM guru ORDER BY urutan ASC')->fetchAll();
$fasilitas = list_items('fasilitas');
$prestasi  = list_items('prestasi');
$ekskul    = list_items('ekskul');
$alumni    = list_items('alumni');
$mitra     = list_items('mitra');
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars(content('site_title')) ?> - <?= htmlspecialchars(content('site_tagline')) ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,400;9..144,500;9..144,600;9..144,700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/tabler-icons/2.44.0/iconfont/tabler-icons.min.css">
<style>
  :root{
    --green-900:#0B3D27; --green-800:#0F5132; --green-700:#15663F; --green-600:#1C7A4C;
    --cream:#FAF7F0; --cream-deep:#F1EADA; --gold:#C9972C; --gold-light:#E6BE6B;
    --ink:#1B2420; --ink-soft:#56625B; --white:#FFFFFF;
    --line:rgba(15,81,50,0.14); --radius:14px; --shadow:0 8px 30px rgba(15,61,39,0.08);
  }
  *{margin:0;padding:0;box-sizing:border-box;}
  html{scroll-behavior:smooth;}
  body{font-family:'Plus Jakarta Sans',sans-serif;color:var(--ink);background:var(--cream);line-height:1.6;overflow-x:hidden;}
  h1,h2,h3,h4{font-family:'Fraunces',serif;font-weight:600;letter-spacing:-0.01em;color:var(--green-900);}
  a{text-decoration:none;color:inherit;}
  img{display:block;max-width:100%;}
  .wrap{max-width:1140px;margin:0 auto;padding:0 24px;}
  .eyebrow{display:inline-flex;align-items:center;gap:8px;font-size:13px;font-weight:600;letter-spacing:0.08em;text-transform:uppercase;color:var(--gold);margin-bottom:14px;}
  .eyebrow::before{content:'';width:18px;height:2px;background:var(--gold);display:inline-block;}
  .btn{display:inline-flex;align-items:center;gap:8px;padding:13px 26px;border-radius:999px;font-weight:600;font-size:15px;transition:transform .2s ease, box-shadow .2s ease;border:1.5px solid transparent;cursor:pointer;}
  .btn-gold{background:var(--gold);color:var(--green-900);}
  .btn-gold:hover{transform:translateY(-2px);box-shadow:0 10px 24px rgba(201,151,44,0.35);}
  .btn-outline{border-color:rgba(255,255,255,0.5);color:var(--white);}
  .btn-outline:hover{background:rgba(255,255,255,0.12);}
  .btn-outline-dark{border-color:var(--green-800);color:var(--green-800);}
  .btn-outline-dark:hover{background:var(--green-800);color:var(--white);}

  header{position:sticky;top:0;z-index:100;background:rgba(250,247,240,0.88);backdrop-filter:blur(10px);border-bottom:1px solid var(--line);}
  nav{display:flex;align-items:center;justify-content:space-between;padding:14px 24px;max-width:1140px;margin:0 auto;}
  .brand{display:flex;align-items:center;gap:12px;}
  .brand-mark{width:42px;height:42px;border-radius:10px;background:var(--green-800);display:flex;align-items:center;justify-content:center;color:var(--gold-light);font-size:19px;font-family:'Fraunces',serif;font-weight:700;}
  .brand-text p{font-size:14px;font-weight:700;color:var(--green-900);line-height:1.2;}
  .brand-text span{font-size:11.5px;color:var(--ink-soft);}
  .navlinks{display:flex;gap:30px;font-size:14.5px;font-weight:500;}
  .navlinks a{color:var(--ink);position:relative;padding:4px 0;}
  .navlinks a:hover{color:var(--green-800);}
  .navcta{display:flex;align-items:center;gap:14px;}
  .menu-toggle{display:none;background:none;border:none;font-size:24px;color:var(--green-900);cursor:pointer;}

  .hero{position:relative;background:linear-gradient(160deg,var(--green-900) 0%,var(--green-800) 55%,var(--green-700) 100%);color:var(--white);overflow:hidden;}
  .hero-pattern{position:absolute;inset:0;opacity:0.10;background-image:radial-gradient(circle at 0 0, transparent 9px, var(--gold-light) 9.5px, var(--gold-light) 10px, transparent 10.5px),radial-gradient(circle at 40px 40px, transparent 9px, var(--gold-light) 9.5px, var(--gold-light) 10px, transparent 10.5px);background-size:40px 40px;pointer-events:none;}
  .hero-inner{position:relative;display:grid;grid-template-columns:1.1fr 0.9fr;gap:50px;padding:90px 24px 100px;max-width:1140px;margin:0 auto;align-items:center;}
  .hero h1{font-size:46px;color:var(--white);line-height:1.12;margin-bottom:20px;}
  .hero h1 em{color:var(--gold-light);font-style:normal;}
  .hero p.lede{font-size:17px;color:rgba(255,255,255,0.82);max-width:480px;margin-bottom:32px;}
  .hero-actions{display:flex;gap:14px;flex-wrap:wrap;margin-bottom:46px;}
  .hero-stats{display:flex;gap:36px;flex-wrap:wrap;}
  .hero-stats div p:first-child{font-family:'Fraunces',serif;font-size:30px;font-weight:600;color:var(--gold-light);}
  .hero-stats div p:last-child{font-size:13px;color:rgba(255,255,255,0.7);}
  .hero-visual{position:relative;border-radius:20px;overflow:hidden;box-shadow:0 30px 60px rgba(0,0,0,0.35);aspect-ratio:4/5;background:var(--green-700);}
  .hero-visual img{width:100%;height:100%;object-fit:cover;}
  .hero-visual .tag{position:absolute;bottom:18px;left:18px;right:18px;background:rgba(11,61,39,0.85);backdrop-filter:blur(6px);border-radius:12px;padding:14px 18px;color:var(--white);font-size:13.5px;display:flex;align-items:center;gap:10px;}
  .hero-visual .tag i{color:var(--gold-light);font-size:18px;}

  .ribbon{background:var(--gold);color:var(--green-900);font-size:14px;font-weight:600;}
  .ribbon-inner{max-width:1140px;margin:0 auto;padding:13px 24px;display:flex;justify-content:space-between;flex-wrap:wrap;gap:10px;}
  .ribbon-inner span{display:flex;align-items:center;gap:8px;}

  section{padding:90px 0;}
  .section-head{max-width:620px;margin-bottom:50px;}
  .section-head.center{margin-left:auto;margin-right:auto;text-align:center;}
  .section-head h2{font-size:32px;margin-bottom:14px;}
  .section-head p{color:var(--ink-soft);font-size:15.5px;}

  .sambutan{background:var(--white);}
  .sambutan-grid{display:grid;grid-template-columns:0.85fr 1.15fr;gap:60px;align-items:center;}
  .sambutan-photo{border-radius:18px;aspect-ratio:3/4;background:var(--cream-deep);overflow:hidden;position:relative;}
  .sambutan-photo img{width:100%;height:100%;object-fit:cover;}
  .sambutan-quote{position:relative;padding-left:28px;border-left:3px solid var(--gold);}
  .sambutan-quote p{font-family:'Fraunces',serif;font-size:21px;line-height:1.55;color:var(--green-900);font-weight:400;margin-bottom:24px;}
  .sambutan-name p:first-child{font-weight:700;font-size:15.5px;}
  .sambutan-name p:last-child{font-size:13.5px;color:var(--ink-soft);}

  .program{background:var(--cream-deep);}
  .grid-3{display:grid;grid-template-columns:repeat(3,1fr);gap:24px;}
  .card{background:var(--white);border-radius:var(--radius);padding:30px 26px;border:1px solid var(--line);transition:transform .25s ease, box-shadow .25s ease;}
  .card:hover{transform:translateY(-4px);box-shadow:var(--shadow);}
  .card .icon{width:48px;height:48px;border-radius:12px;background:var(--cream-deep);display:flex;align-items:center;justify-content:center;color:var(--green-800);font-size:22px;margin-bottom:18px;}
  .card h3{font-size:17px;margin-bottom:8px;}
  .card p{font-size:14px;color:var(--ink-soft);}

  .berita{background:var(--white);}
  .berita-head{display:flex;justify-content:space-between;align-items:flex-end;margin-bottom:46px;flex-wrap:wrap;gap:20px;}
  .berita-grid{display:grid;grid-template-columns:1.3fr 1fr 1fr;gap:24px;}
  .berita-card{border-radius:var(--radius);overflow:hidden;background:var(--cream);border:1px solid var(--line);}
  .berita-card .thumb{aspect-ratio:16/10;background:var(--cream-deep);overflow:hidden;}
  .berita-card.feature .thumb{aspect-ratio:16/13;}
  .berita-card img{width:100%;height:100%;object-fit:cover;}
  .berita-body{padding:20px;}
  .berita-cat{font-size:11.5px;font-weight:700;letter-spacing:0.05em;text-transform:uppercase;color:var(--gold);margin-bottom:10px;display:block;}
  .berita-body h3{font-size:16.5px;margin-bottom:8px;line-height:1.4;}
  .berita-card.feature h3{font-size:21px;}
  .berita-body .date{font-size:12.5px;color:var(--ink-soft);}

  .galeri{background:var(--green-900);color:var(--white);}
  .galeri .section-head h2{color:var(--white);}
  .galeri .section-head p{color:rgba(255,255,255,0.65);}
  .galeri-grid{display:grid;grid-template-columns:repeat(4,1fr);grid-template-rows:repeat(2,160px);gap:14px;}
  .galeri-grid .g1{grid-column:span 2;grid-row:span 2;}
  .galeri-item{border-radius:12px;overflow:hidden;background:rgba(255,255,255,0.06);position:relative;}
  .galeri-item img{width:100%;height:100%;object-fit:cover;transition:transform .4s ease;}
  .galeri-item:hover img{transform:scale(1.06);}

  .guru{background:var(--cream);}
  .grid-4{display:grid;grid-template-columns:repeat(4,1fr);gap:22px;}
  .guru-card{text-align:center;}
  .guru-photo{aspect-ratio:1;border-radius:16px;background:var(--cream-deep);overflow:hidden;margin-bottom:14px;}
  .guru-photo img{width:100%;height:100%;object-fit:cover;}
  .guru-card h4{font-size:15px;margin-bottom:3px;}
  .guru-card p{font-size:12.5px;color:var(--ink-soft);}

  .prestasi{background:var(--white);}
  .prestasi-grid{display:grid;grid-template-columns:1fr 1fr;gap:60px;}
  .prestasi-list{display:flex;flex-direction:column;gap:0;}
  .prestasi-item{display:flex;gap:18px;padding:20px 0;border-bottom:1px solid var(--line);}
  .prestasi-item:first-child{padding-top:0;}
  .prestasi-badge{width:46px;height:46px;border-radius:50%;background:var(--cream-deep);color:var(--gold);display:flex;align-items:center;justify-content:center;font-size:20px;flex-shrink:0;}
  .prestasi-item h4{font-size:15.5px;margin-bottom:4px;}
  .prestasi-item p{font-size:13px;color:var(--ink-soft);}
  .alumni-card{background:var(--cream-deep);border-radius:var(--radius);padding:26px;margin-bottom:18px;}
  .alumni-card p.txt{font-family:'Fraunces',serif;font-size:15.5px;font-style:italic;color:var(--green-900);margin-bottom:16px;line-height:1.55;}
  .alumni-who{display:flex;align-items:center;gap:12px;}
  .alumni-avatar{width:38px;height:38px;border-radius:50%;background:var(--green-800);color:var(--gold-light);display:flex;align-items:center;justify-content:center;font-size:13px;font-weight:700;}
  .alumni-who p:first-child{font-size:13.5px;font-weight:700;}
  .alumni-who p:last-child{font-size:12px;color:var(--ink-soft);}

  .ekskul{background:var(--cream-deep);}
  .ekskul-row{display:flex;gap:16px;overflow-x:auto;padding-bottom:8px;}
  .ekskul-card{flex:0 0 230px;background:var(--white);border-radius:var(--radius);overflow:hidden;border:1px solid var(--line);}
  .ekskul-card .thumb{aspect-ratio:4/3;background:var(--green-800);position:relative;overflow:hidden;}
  .ekskul-card .thumb img{width:100%;height:100%;object-fit:cover;}
  .ekskul-card .thumb i{position:absolute;inset:0;display:flex;align-items:center;justify-content:center;font-size:34px;color:var(--gold-light);}
  .ekskul-card .body{padding:16px;}
  .ekskul-card h4{font-size:14.5px;margin-bottom:4px;}
  .ekskul-card p{font-size:12.5px;color:var(--ink-soft);}

  .ppdb{background:linear-gradient(135deg,var(--green-800),var(--green-900));color:var(--white);position:relative;overflow:hidden;}
  .ppdb-inner{display:flex;justify-content:space-between;align-items:center;gap:40px;flex-wrap:wrap;position:relative;z-index:1;}
  .ppdb h2{color:var(--white);font-size:30px;margin-bottom:12px;max-width:480px;}
  .ppdb p{color:rgba(255,255,255,0.75);max-width:440px;font-size:15px;}
  .ppdb-box{background:rgba(255,255,255,0.08);border:1px solid rgba(255,255,255,0.15);border-radius:var(--radius);padding:30px;min-width:300px;}
  .ppdb-box .row{display:flex;justify-content:space-between;padding:10px 0;border-bottom:1px solid rgba(255,255,255,0.12);font-size:14px;}
  .ppdb-box .row:last-of-type{border-bottom:none;}
  .ppdb-box .row span:first-child{color:rgba(255,255,255,0.65);}
  .ppdb-box .row span:last-child{font-weight:600;color:var(--gold-light);}
  .ppdb-box .btn{width:100%;justify-content:center;margin-top:18px;}

  .mitra{background:var(--white);padding:60px 0;}
  .mitra-row{display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:30px;opacity:0.7;}
  .mitra-row .item{font-family:'Fraunces',serif;font-weight:600;font-size:17px;color:var(--ink-soft);}

  .kontak{background:var(--cream-deep);}
  .kontak-grid{display:grid;grid-template-columns:1fr 1fr;gap:50px;}
  .kontak-info{display:flex;flex-direction:column;gap:22px;}
  .kontak-item{display:flex;gap:16px;align-items:flex-start;}
  .kontak-item .icon{width:42px;height:42px;border-radius:10px;background:var(--green-800);color:var(--gold-light);display:flex;align-items:center;justify-content:center;font-size:18px;flex-shrink:0;}
  .kontak-item h4{font-size:14.5px;margin-bottom:3px;}
  .kontak-item p{font-size:13.5px;color:var(--ink-soft);}
  .kontak-map{border-radius:var(--radius);overflow:hidden;min-height:340px;border:1px solid var(--line);}
  .kontak-map iframe{width:100%;height:100%;min-height:340px;border:0;display:block;}

  footer{background:var(--green-900);color:rgba(255,255,255,0.7);padding:60px 0 26px;}
  .footer-grid{display:grid;grid-template-columns:1.4fr 1fr 1fr 1fr;gap:40px;margin-bottom:46px;}
  .footer-brand p.desc{font-size:13.5px;margin-top:14px;max-width:260px;color:rgba(255,255,255,0.55);}
  .footer-col h4{color:var(--white);font-family:'Plus Jakarta Sans',sans-serif;font-size:14px;font-weight:700;margin-bottom:16px;}
  .footer-col a{display:block;font-size:13.5px;margin-bottom:11px;color:rgba(255,255,255,0.6);}
  .footer-col a:hover{color:var(--gold-light);}
  .footer-bottom{border-top:1px solid rgba(255,255,255,0.12);padding-top:24px;display:flex;justify-content:space-between;font-size:12.5px;color:rgba(255,255,255,0.45);flex-wrap:wrap;gap:10px;}

  .popup-overlay{position:fixed;inset:0;background:rgba(11,61,39,0.55);display:flex;align-items:center;justify-content:center;z-index:1000;padding:20px;opacity:0;visibility:hidden;transition:opacity .25s ease;}
  .popup-overlay.show{opacity:1;visibility:visible;}
  .popup-box{background:var(--cream);border-radius:18px;max-width:420px;width:100%;padding:34px;position:relative;transform:translateY(10px);transition:transform .25s ease;text-align:center;}
  .popup-overlay.show .popup-box{transform:translateY(0);}
  .popup-close{position:absolute;top:16px;right:16px;background:none;border:none;font-size:20px;color:var(--ink-soft);cursor:pointer;}
  .popup-box .icon{width:58px;height:58px;border-radius:50%;background:var(--green-800);color:var(--gold-light);display:flex;align-items:center;justify-content:center;font-size:26px;margin:0 auto 18px;}
  .popup-box h3{font-size:19px;margin-bottom:10px;}
  .popup-box p{font-size:14px;color:var(--ink-soft);margin-bottom:22px;}

  @media (max-width:900px){
    .hero-inner{grid-template-columns:1fr;}
    .hero-visual{max-width:380px;margin:0 auto;}
    .sambutan-grid,.prestasi-grid,.kontak-grid{grid-template-columns:1fr;gap:36px;}
    .grid-3{grid-template-columns:1fr 1fr;}
    .grid-4{grid-template-columns:1fr 1fr;}
    .berita-grid{grid-template-columns:1fr;}
    .galeri-grid{grid-template-columns:repeat(2,1fr);grid-template-rows:repeat(3,140px);}
    .galeri-grid .g1{grid-column:span 2;grid-row:span 1;}
    .footer-grid{grid-template-columns:1fr 1fr;}
    .navlinks{display:none;}
    .menu-toggle{display:block;}
  }
  @media (max-width:560px){
    .hero h1{font-size:32px;}
    .grid-3,.grid-4{grid-template-columns:1fr;}
    .hero-stats{gap:24px;}
    .footer-grid{grid-template-columns:1fr;}
    .ppdb-inner{flex-direction:column;align-items:flex-start;}
    section{padding:60px 0;}
  }
</style>
</head>
<body>

<div class="ribbon">
  <div class="ribbon-inner">
    <span><i class="ti ti-phone"></i> <?= htmlspecialchars(content('site_phone')) ?></span>
    <span><i class="ti ti-mail"></i> <?= htmlspecialchars(content('site_email')) ?></span>
    <span><i class="ti ti-map-pin"></i> <?= htmlspecialchars(content('site_address')) ?></span>
  </div>
</div>

<header>
  <nav>
    <div class="brand">
      <div class="brand-mark"><?= htmlspecialchars(substr(content('site_title'), 0, 1)) ?></div>
      <div class="brand-text">
        <p><?= htmlspecialchars(content('site_title')) ?></p>
        <span><?= htmlspecialchars(content('site_tagline')) ?></span>
      </div>
    </div>
    <div class="navlinks">
      <a href="#profil">Profil</a>
      <a href="#berita">Berita</a>
      <a href="#galeri">Galeri</a>
      <a href="#guru">Guru &amp; Staf</a>
      <a href="#prestasi">Prestasi</a>
      <a href="#kontak">Kontak</a>
    </div>
    <div class="navcta">
      <a href="#ppdb" class="btn btn-outline-dark">Daftar PPDB</a>
    </div>
    <button class="menu-toggle"><i class="ti ti-menu-2"></i></button>
  </nav>
</header>

<section class="hero" id="profil">
  <div class="hero-pattern"></div>
  <div class="hero-inner">
    <div>
      <span class="eyebrow"><?= content('hero_eyebrow') ?></span>
      <h1><?= htmlspecialchars(content('hero_title_pre')) ?> <em><?= htmlspecialchars(content('hero_title_em')) ?></em><?= htmlspecialchars(content('hero_title_post')) ?></h1>
      <p class="lede"><?= htmlspecialchars(content('hero_lede')) ?></p>
      <div class="hero-actions">
        <a href="#ppdb" class="btn btn-gold">Daftar Siswa Baru <i class="ti ti-arrow-right"></i></a>
        <a href="#sambutan" class="btn btn-outline">Sambutan Kepala Sekolah</a>
      </div>
      <div class="hero-stats">
        <?php for ($i = 1; $i <= 4; $i++): ?>
          <div><p><?= htmlspecialchars(content("hero_stat{$i}_num")) ?></p><p><?= htmlspecialchars(content("hero_stat{$i}_label")) ?></p></div>
        <?php endfor; ?>
      </div>
    </div>
    <div class="hero-visual">
      <img src="<?= htmlspecialchars(content('hero_image')) ?>" alt="<?= htmlspecialchars(content('site_title')) ?>">
      <div class="tag"><i class="ti ti-shield-check"></i> <?= content('hero_image_tag') ?></div>
    </div>
  </div>
</section>

<section class="sambutan" id="sambutan">
  <div class="wrap sambutan-grid">
    <div class="sambutan-photo">
      <img src="<?= htmlspecialchars(content('sambutan_photo')) ?>" alt="Kepala Sekolah">
    </div>
    <div>
      <span class="eyebrow">Sambutan Kepala Sekolah</span>
      <div class="sambutan-quote">
        <p><?= htmlspecialchars(content('sambutan_quote')) ?></p>
      </div>
      <div class="sambutan-name">
        <p><?= htmlspecialchars(content('sambutan_nama')) ?></p>
        <p><?= htmlspecialchars(content('sambutan_jabatan')) ?></p>
      </div>
    </div>
  </div>
</section>

<section class="program" id="fasilitas">
  <div class="wrap">
    <div class="section-head center">
      <span class="eyebrow" style="justify-content:center;">Fasilitas &amp; Program</span>
      <h2>Lingkungan belajar yang lengkap dan terarah</h2>
      <p>Setiap fasilitas kami rancang untuk mendukung tumbuh kembang akademik dan karakter siswa.</p>
    </div>
    <div class="grid-3">
      <?php foreach ($fasilitas as $f): ?>
        <div class="card">
          <div class="icon"><i class="ti <?= htmlspecialchars($f['icon'] ?: 'ti-star') ?>"></i></div>
          <h3><?= htmlspecialchars($f['judul']) ?></h3>
          <p><?= htmlspecialchars($f['deskripsi']) ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="berita" id="berita">
  <div class="wrap">
    <div class="berita-head">
      <div class="section-head" style="margin-bottom:0;">
        <span class="eyebrow">Berita &amp; Artikel</span>
        <h2>Kabar terbaru dari sekolah</h2>
      </div>
      <a href="#" class="btn btn-outline-dark">Lihat semua berita</a>
    </div>
    <div class="berita-grid">
      <?php foreach ($berita as $b): ?>
        <div class="berita-card <?= $b['featured'] ? 'feature' : '' ?>">
          <div class="thumb"><img src="<?= htmlspecialchars($b['gambar'] ?: 'https://images.unsplash.com/photo-1546410531-bb4caa6b424d?q=80&w=800&auto=format&fit=crop') ?>" alt="<?= htmlspecialchars($b['judul']) ?>"></div>
          <div class="berita-body">
            <span class="berita-cat"><?= htmlspecialchars($b['kategori']) ?></span>
            <h3><?= htmlspecialchars($b['judul']) ?></h3>
            <p class="date"><?= tanggal_id($b['tanggal']) ?></p>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="galeri" id="galeri">
  <div class="wrap">
    <div class="section-head">
      <span class="eyebrow">Galeri</span>
      <h2>Dokumentasi kegiatan sekolah</h2>
      <p>Sekilas momen pembelajaran, kegiatan keagamaan, dan acara sekolah.</p>
    </div>
    <div class="galeri-grid">
      <?php foreach ($galeri as $g): ?>
        <div class="galeri-item <?= $g['besar'] ? 'g1' : '' ?>"><img src="<?= htmlspecialchars($g['gambar']) ?>" alt="<?= htmlspecialchars($g['keterangan']) ?>"></div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="guru" id="guru">
  <div class="wrap">
    <div class="section-head center">
      <span class="eyebrow" style="justify-content:center;">Guru &amp; Tenaga Kependidikan</span>
      <h2>Dibimbing oleh pendidik berdedikasi</h2>
    </div>
    <div class="grid-3">
      <?php foreach ($guru as $g): ?>
        <div class="guru-card">
          <div class="guru-photo"><img src="<?= htmlspecialchars($g['foto']) ?>" alt="<?= htmlspecialchars($g['nama']) ?>"></div>
          <h4><?= htmlspecialchars($g['nama']) ?></h4>
          <p><?= htmlspecialchars($g['jabatan']) ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="prestasi" id="prestasi">
  <div class="wrap prestasi-grid">
    <div>
      <span class="eyebrow">Prestasi Sekolah</span>
      <h2 style="font-size:28px;margin-bottom:30px;">Pencapaian yang membanggakan</h2>
      <div class="prestasi-list">
        <?php foreach ($prestasi as $p): ?>
          <div class="prestasi-item">
            <div class="prestasi-badge"><i class="ti <?= htmlspecialchars($p['icon'] ?: 'ti-trophy') ?>"></i></div>
            <div><h4><?= htmlspecialchars($p['judul']) ?></h4><p><?= htmlspecialchars($p['subjudul']) ?></p></div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
    <div>
      <span class="eyebrow">Alumni Success</span>
      <h2 style="font-size:28px;margin-bottom:30px;">Jejak langkah para alumni</h2>
      <?php foreach ($alumni as $a): ?>
        <div class="alumni-card">
          <p class="txt">"<?= htmlspecialchars($a['deskripsi']) ?>"</p>
          <div class="alumni-who">
            <div class="alumni-avatar"><?= htmlspecialchars($a['icon']) ?></div>
            <div><p><?= htmlspecialchars($a['judul']) ?></p><p><?= htmlspecialchars($a['subjudul']) ?></p></div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="ekskul" id="ekskul">
  <div class="wrap">
    <div class="section-head">
      <span class="eyebrow">Ekstrakurikuler &amp; Program Unggulan</span>
      <h2>Mengembangkan minat dan bakat siswa</h2>
    </div>
    <div class="ekskul-row">
      <?php foreach ($ekskul as $e): ?>
        <div class="ekskul-card">
          <div class="thumb"><i class="ti <?= htmlspecialchars($e['icon'] ?: 'ti-star') ?>"></i></div>
          <div class="body"><h4><?= $e['judul'] ?></h4><p><?= htmlspecialchars($e['subjudul']) ?></p></div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="ppdb" id="ppdb">
  <div class="wrap ppdb-inner">
    <div>
      <span class="eyebrow" style="color:var(--gold-light);">PPDB <?= date('Y') ?>/<?= date('Y')+1 ?></span>
      <h2>Bergabunglah bersama kami tahun ajaran ini</h2>
      <p>Pendaftaran peserta didik baru telah dibuka. Daftarkan putra-putri Anda untuk mendapatkan pendidikan berkualitas yang berlandaskan iman dan ilmu.</p>
    </div>
    <div class="ppdb-box">
      <div class="row"><span>Gelombang</span><span><?= htmlspecialchars(content('ppdb_periode_label')) ?></span></div>
      <div class="row"><span>Periode</span><span><?= content('ppdb_periode_tanggal') ?></span></div>
      <div class="row"><span>Kuota</span><span><?= htmlspecialchars(content('ppdb_kuota')) ?></span></div>
      <div class="row"><span>Biaya formulir</span><span><?= htmlspecialchars(content('ppdb_biaya')) ?></span></div>
      <a href="#kontak" class="btn btn-gold">Daftar Sekarang <i class="ti ti-arrow-right"></i></a>
    </div>
  </div>
</section>

<?php if ($mitra): ?>
<section class="mitra">
  <div class="wrap">
    <p style="text-align:center;font-size:12.5px;letter-spacing:0.08em;text-transform:uppercase;color:var(--ink-soft);margin-bottom:24px;">Bekerja sama dengan</p>
    <div class="mitra-row">
      <?php foreach ($mitra as $m): ?>
        <span class="item"><?= htmlspecialchars($m['judul']) ?></span>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<section class="kontak" id="kontak">
  <div class="wrap kontak-grid">
    <div>
      <span class="eyebrow">Hubungi Kami</span>
      <h2 style="font-size:28px;margin-bottom:26px;">Informasi kontak</h2>
      <div class="kontak-info">
        <div class="kontak-item">
          <div class="icon"><i class="ti ti-map-pin"></i></div>
          <div><h4>Alamat</h4><p><?= htmlspecialchars(content('site_address')) ?></p></div>
        </div>
        <div class="kontak-item">
          <div class="icon"><i class="ti ti-phone"></i></div>
          <div><h4>Telepon</h4><p><?= htmlspecialchars(content('site_phone')) ?></p></div>
        </div>
        <div class="kontak-item">
          <div class="icon"><i class="ti ti-mail"></i></div>
          <div><h4>Email</h4><p><?= htmlspecialchars(content('site_email')) ?></p></div>
        </div>
        <div class="kontak-item">
          <div class="icon"><i class="ti ti-clock"></i></div>
          <div><h4>Jam Operasional</h4><p><?= content('kontak_jam') ?></p></div>
        </div>
      </div>
    </div>
    <div class="kontak-map">
      <iframe src="<?= htmlspecialchars(content('kontak_map_embed')) ?>" allowfullscreen loading="lazy"></iframe>
    </div>
  </div>
</section>

<footer>
  <div class="wrap">
    <div class="footer-grid">
      <div class="footer-brand">
        <div class="brand" style="margin-bottom:0;">
          <div class="brand-mark" style="background:var(--gold);color:var(--green-900);"><?= htmlspecialchars(substr(content('site_title'), 0, 1)) ?></div>
          <div class="brand-text"><p style="color:var(--white);"><?= htmlspecialchars(content('site_title')) ?></p><span style="color:rgba(255,255,255,0.5);"><?= htmlspecialchars(content('site_tagline')) ?></span></div>
        </div>
        <p class="desc"><?= htmlspecialchars(content('footer_desc')) ?></p>
      </div>
      <div class="footer-col">
        <h4>Tautan</h4>
        <a href="#profil">Profil Sekolah</a>
        <a href="#berita">Berita</a>
        <a href="#galeri">Galeri</a>
        <a href="#ppdb">PPDB</a>
      </div>
      <div class="footer-col">
        <h4>Akademik</h4>
        <a href="#guru">Guru &amp; Staf</a>
        <a href="#prestasi">Prestasi</a>
        <a href="#ekskul">Ekstrakurikuler</a>
        <a href="unduhan.php">Pusat Unduhan</a>
      </div>
      <div class="footer-col">
        <h4>Kontak</h4>
        <a href="tel:<?= htmlspecialchars(preg_replace('/[^0-9+]/', '', content('site_phone'))) ?>"><?= htmlspecialchars(content('site_phone')) ?></a>
        <a href="mailto:<?= htmlspecialchars(content('site_email')) ?>"><?= htmlspecialchars(content('site_email')) ?></a>
        <a href="#kontak">Lihat lokasi</a>
      </div>
    </div>
    <div class="footer-bottom">
      <p>&copy; <?= date('Y') ?> <?= htmlspecialchars(content('site_title')) ?>. Seluruh hak cipta dilindungi.</p>
      <p>Dibangun dengan &hearts; untuk pendidikan Lombok Timur</p>
    </div>
  </div>
</footer>

<div class="popup-overlay" id="popup">
  <div class="popup-box">
    <button class="popup-close" id="popupClose"><i class="ti ti-x"></i></button>
    <div class="icon"><i class="ti ti-speakerphone"></i></div>
    <h3><?= htmlspecialchars(content('popup_title')) ?></h3>
    <p><?= htmlspecialchars(content('popup_text')) ?></p>
    <a href="#ppdb" class="btn btn-gold" id="popupCta" style="width:100%;justify-content:center;">Lihat Informasi PPDB</a>
  </div>
</div>

<script>
  window.addEventListener('load', function(){
    setTimeout(function(){ document.getElementById('popup').classList.add('show'); }, 900);
  });
  function closePopup(){ document.getElementById('popup').classList.remove('show'); }
  document.getElementById('popupClose').addEventListener('click', closePopup);
  document.getElementById('popupCta').addEventListener('click', closePopup);
  document.getElementById('popup').addEventListener('click', function(e){
    if(e.target.id === 'popup') closePopup();
  });
</script>

</body>
</html>

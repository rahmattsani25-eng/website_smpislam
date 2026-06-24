<?php
require_once __DIR__ . '/includes/functions.php';
$list = db()->query('SELECT * FROM unduhan ORDER BY urutan ASC, tanggal_upload DESC')->fetchAll();

$grouped = [];
foreach ($list as $item) {
    $cat = $item['kategori'] ?: 'Lainnya';
    $grouped[$cat][] = $item;
}

$iconFor = function ($path) {
    $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
    return match (true) {
        $ext === 'pdf' => 'ti-file-type-pdf',
        in_array($ext, ['doc','docx']) => 'ti-file-type-doc',
        in_array($ext, ['xls','xlsx']) => 'ti-file-type-xls',
        in_array($ext, ['ppt','pptx']) => 'ti-file-type-ppt',
        in_array($ext, ['zip','rar']) => 'ti-file-zip',
        default => 'ti-file',
    };
};
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Pusat Unduhan - <?= htmlspecialchars(content('site_title')) ?></title>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/tabler-icons/2.44.0/iconfont/tabler-icons.min.css">
<style>
  :root{--green-900:#0B3D27;--green-800:#0F5132;--cream:#FAF7F0;--cream-deep:#F1EADA;--gold:#C9972C;--ink:#1B2420;--ink-soft:#56625B;--line:rgba(15,81,50,0.14);}
  *{margin:0;padding:0;box-sizing:border-box;}
  body{font-family:'Plus Jakarta Sans',sans-serif;background:var(--cream);color:var(--ink);}
  a{text-decoration:none;color:inherit;}
  .topbar{background:var(--green-900);color:#fff;padding:18px 24px;display:flex;align-items:center;justify-content:space-between;}
  .topbar a.back{font-size:13.5px;color:rgba(255,255,255,0.8);display:flex;align-items:center;gap:6px;}
  .wrap{max-width:760px;margin:0 auto;padding:50px 24px 80px;}
  h1{font-family:'Fraunces',serif;color:var(--green-900);font-size:28px;margin-bottom:8px;}
  .sub{color:var(--ink-soft);font-size:14.5px;margin-bottom:36px;}
  .cat-title{font-size:13px;font-weight:700;text-transform:uppercase;letter-spacing:0.06em;color:var(--gold);margin:30px 0 12px;}
  .file-row{display:flex;align-items:center;gap:14px;background:#fff;border:1px solid var(--line);border-radius:12px;padding:16px 18px;margin-bottom:10px;}
  .file-row i{font-size:24px;color:var(--green-800);}
  .file-row .name{font-weight:600;font-size:14.5px;flex:1;}
  .file-row .meta{font-size:12.5px;color:var(--ink-soft);}
  .file-row .dl{background:var(--gold);color:var(--green-900);padding:8px 16px;border-radius:999px;font-size:13px;font-weight:700;}
  .empty{text-align:center;color:var(--ink-soft);padding:40px;}
</style>
</head>
<body>
<div class="topbar">
  <strong><?= htmlspecialchars(content('site_title')) ?></strong>
  <a href="index.php" class="back"><i class="ti ti-arrow-left"></i> Kembali ke Beranda</a>
</div>
<div class="wrap">
  <h1>Pusat Unduhan</h1>
  <p class="sub">Unduh formulir, pengumuman, dan dokumen resmi dari <?= htmlspecialchars(content('site_title')) ?>.</p>

  <?php if (!$grouped): ?>
    <p class="empty">Belum ada file yang tersedia untuk diunduh.</p>
  <?php endif; ?>

  <?php foreach ($grouped as $kategori => $items): ?>
    <p class="cat-title"><?= htmlspecialchars($kategori) ?></p>
    <?php foreach ($items as $f): ?>
      <div class="file-row">
        <i class="ti <?= $iconFor($f['file_path']) ?>"></i>
        <div>
          <div class="name"><?= htmlspecialchars($f['judul']) ?></div>
          <div class="meta"><?= htmlspecialchars($f['ukuran_file']) ?> &middot; <?= tanggal_id($f['tanggal_upload']) ?></div>
        </div>
        <a class="dl" href="<?= htmlspecialchars($f['file_path']) ?>" target="_blank">Unduh</a>
      </div>
    <?php endforeach; ?>
  <?php endforeach; ?>
</div>
</body>
</html>

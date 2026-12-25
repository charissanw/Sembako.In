<?php

require_once __DIR__ . '/../helpers/view.php';
require_once __DIR__ . '/../controllers/barangcontroller.php';

Auth::requireRole('pembeli');

$barangCtrl = new barangcontroller();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_ok()) {
        flash('err', 'Sesi tidak valid, silakan coba lagi.');
        redirect('index.php');
    }

    $id_barang = (int) ($_POST['id_barang'] ?? 0);
    $jumlah    = (int) ($_POST['jumlah'] ?? 0);
    $barang    = $barangCtrl->show($id_barang);

    if (!$barang || $jumlah <= 0) {
        flash('err', 'Barang atau jumlah tidak valid.');
        redirect('index.php');
    }

    $sudah = keranjang_jumlah($id_barang);
    if ($sudah + $jumlah > (int) $barang['stok']) {
        flash('err', 'Total di keranjang melebihi stok ' . $barang['nama_barang'] . ' (sisa ' . $barang['stok'] . ').');
        redirect('index.php');
    }

    keranjang_tambah($id_barang, $jumlah);
    flash('ok', $barang['nama_barang'] . ' ditambahkan ke keranjang.');
    redirect('keranjang.php');
}

$items = $barangCtrl->index();

// Kategori + foto contoh pertama dari tiap kategori
$kategori = [];
$fotoHero = [];
foreach ($items as $b) {
    $k = $b['nama_kategori'] ?? '';
    $u = foto_url($b['foto'] ?? '');
    if ($k !== '') {
        if (!isset($kategori[$k])) {
            $kategori[$k] = null;
        }
        if ($kategori[$k] === null && $u) {
            $kategori[$k] = $u;
        }
    }
    if ($u && count($fotoHero) < 3) {
        $fotoHero[] = $u;
    }
}

layout_start('Katalog Barang');
echo flash_html();
?>
<section class="fhero">
  <div>
    <span class="eyebrow">Halo, <?= e($_SESSION['nama'] ?? '') ?></span>
    <h1>Sembako Segar,<br>Diantar ke Rumah</h1>
    <p class="lead">Belanja kebutuhan dapur dengan stok real-time dan harga yang jelas.</p>
    <div class="fsearch">
      <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg>
      <input type="search" id="q" placeholder="Cari sembako..." oninput="setQ(this.value)">
      <a class="btn primary" href="#produk">Belanja</a>
    </div>
  </div>
  <div class="fvis">
    <span class="blob"></span>
<?php if ($fotoHero): foreach ($fotoHero as $u): ?>
    <img class="ph" src="<?= e($u) ?>" alt="">
<?php endforeach; else: echo leaf_art(); endif; ?>
  </div>
  <div class="perks">
    <div class="perk"><svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 6h11v10H2z"/><path d="M13 9h4l3 3v4h-7z"/><circle cx="6.5" cy="17.5" r="1.8"/><circle cx="16.5" cy="17.5" r="1.8"/></svg><div><b>Pengiriman Kurir</b><small>Diantar sampai ke rumah</small></div></div>
    <div class="perk"><svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 19C5 11 10 5 20 5c0 9-5 14-13 14z"/><path d="M5 19l8-8"/></svg><div><b>Stok Real-time</b><small>Selalu sesuai gudang</small></div></div>
    <div class="perk"><svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3l8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6z"/><path d="M9 12l2 2 4-4"/></svg><div><b>Harga Jelas</b><small>Tanpa biaya tersembunyi</small></div></div>
  </div>
</section>

<?php if ($kategori): ?>
<div class="sechead"><h2>Kategori</h2></div>
<div class="cats">
  <button type="button" class="cat on" onclick="setChip(this, '')"><span class="ci"><svg viewBox="0 0 24 24" width="30" height="30" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="4" width="6.5" height="6.5" rx="1.5"/><rect x="13.5" y="4" width="6.5" height="6.5" rx="1.5"/><rect x="4" y="13.5" width="6.5" height="6.5" rx="1.5"/><rect x="13.5" y="13.5" width="6.5" height="6.5" rx="1.5"/></svg></span>Semua</button>
<?php foreach ($kategori as $k => $u):
    $in = preg_match('/./u', $k, $m) ? strtoupper($m[0]) : '?'; ?>
  <button type="button" class="cat" data-k="<?= e($k) ?>" onclick="setChip(this, this.getAttribute('data-k'))"><span class="ci"><?php if ($u): ?><img src="<?= e($u) ?>" alt=""><?php else: echo e($in); endif; ?></span><?= e($k) ?></button>
<?php endforeach; ?>
</div>
<?php endif; ?>

<div class="sechead" id="produk"><h2>Pilihan Produk</h2></div>
<div class="shop">
<?php foreach ($items as $b):
    $stok  = (int) $b['stok'];
    $tag   = $stok <= 0 ? 'HABIS' : ($stok <= 10 ? 'SISA ' . $stok : '');
    $huruf = preg_match('/./u', (string) $b['nama_barang'], $m) ? strtoupper($m[0]) : '?';
    $foto  = foto_url($b['foto'] ?? '');
?>
  <div class="item" data-kat="<?= e($b['nama_kategori']) ?>">
    <div class="thumb">
<?php if ($foto): ?>
      <img src="<?= e($foto) ?>" alt="<?= e($b['nama_barang']) ?>" loading="lazy">
<?php else: ?>
      <?= e($huruf) ?>
<?php endif; ?>
<?php if ($tag !== ''): ?>
      <span class="tag"><?= e($tag) ?></span>
<?php endif; ?>
    </div>
    <div class="ibody">
      <h3><?= e($b['nama_barang']) ?></h3>
      <small><?= e($b['nama_kategori']) ?> &middot; stok <?= e($stok) ?> <?= e($b['satuan']) ?></small>
      <span class="price"><?= e(rupiah($b['harga_jual'])) ?> <small>/ <?= e($b['satuan']) ?></small></span>
<?php if ($stok > 0): ?>
      <form method="post" class="buy">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="tambah">
        <input type="hidden" name="id_barang" value="<?= e($b['id_barang']) ?>">
        <span class="stepper">
          <button type="button" onclick="qty(this,-1)" aria-label="Kurangi">&minus;</button>
          <input type="number" name="jumlah" value="1" min="1" max="<?= e($stok) ?>" required>
          <button type="button" onclick="qty(this,1)" aria-label="Tambah">+</button>
        </span>
        <button class="cartbtn" aria-label="Tambah <?= e($b['nama_barang']) ?> ke keranjang" title="Tambah ke keranjang">
          <svg viewBox="0 0 24 24" width="19" height="19" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 4h2l2.4 11h10.2L20 7H6.2"/><circle cx="9" cy="19.5" r="1.4"/><circle cx="17" cy="19.5" r="1.4"/></svg>
        </button>
      </form>
<?php else: ?>
      <small style="margin-top:auto;padding-top:.7rem">Stok habis</small>
<?php endif; ?>
    </div>
  </div>
<?php endforeach; ?>
</div>
<?php if (!$items): ?>
<p>Belum ada barang.</p>
<?php endif; ?>
<script>
var curChip = '', curQ = '';
function applyFilter() {
  var c = document.querySelectorAll('.item');
  for (var i = 0; i < c.length; i++) {
    var ok = (!curChip || c[i].getAttribute('data-kat') === curChip)
          && c[i].textContent.toLowerCase().indexOf(curQ) > -1;
    c[i].style.display = ok ? '' : 'none';
  }
}
function setQ(v) { curQ = v.toLowerCase(); applyFilter(); }
function setChip(el, k) {
  curChip = k;
  var all = document.querySelectorAll('.cat');
  for (var i = 0; i < all.length; i++) { all[i].classList.remove('on'); }
  el.classList.add('on');
  applyFilter();
}
</script>
<?php
layout_end();

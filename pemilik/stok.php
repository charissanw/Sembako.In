<?php

require_once __DIR__ . '/../helpers/view.php';
require_once __DIR__ . '/../controllers/laporancontroller.php';
require_once __DIR__ . '/../controllers/kategoricontroller.php';
require_once __DIR__ . '/../helpers/daa.php';

Auth::requireRole('pemilik');

$id_kategori = (int) ($_GET['kategori'] ?? 0);
$menipis     = !empty($_GET['menipis']);

$rows = (new laporancontroller())->stok($id_kategori ?: null, $menipis);

// --- DAA: pengurutan (Merge/Quick Sort) & pencarian (Binary Search) ---
$kolomUrut = ['nama_barang' => 'Nama barang', 'stok' => 'Stok', 'harga_jual' => 'Harga jual', 'total_nilai_aset' => 'Nilai aset'];
$urutParam = $_GET['urut'] ?? '';
$urut  = (is_string($urutParam) && array_key_exists($urutParam, $kolomUrut)) ? $urutParam : 'nama_barang';
$desc  = ($_GET['arah'] ?? 'asc') === 'desc';
$algo  = ($_GET['algo'] ?? 'merge') === 'quick' ? 'quick' : 'merge';
$cariParam = $_GET['cari'] ?? '';
$cari  = is_string($cariParam) ? trim($cariParam) : '';

$asli = $rows; // data apa adanya dari database (belum diurutkan), dipakai untuk perbandingan adil
[$rows, $statUrut] = daa_run($algo, $asli, $urut, $desc);

// Perbandingan algoritma pada data yang sama (polymorphism: semua objek dipanggil dengan cara yang sama)
$banding = [];
foreach ([new MergeSort(), new QuickSort()] as $p) {
    [, $m] = $p->jalankan($asli, $urut, $desc);
    $banding[] = ['algo' => $p, 'cmp' => $m['cmp'], 'ms' => $m['ms']];
}

// Binary Search butuh data terurut naik menurut nama
$hasilCari = null;
if ($cari !== '') {
    [$byNama] = daa_run('merge', $rows, 'nama_barang');
    $sb = ['cmp' => 0];
    $sl = ['cmp' => 0];
    $idx = binary_search($byNama, 'nama_barang', $cari, $sb);
    linear_search($byNama, 'nama_barang', $cari, $sl);
    $hasilCari = ['row' => $idx >= 0 ? $byNama[$idx] : null, 'bin' => $sb['cmp'], 'lin' => $sl['cmp']];
}
$n = count($rows);
$kat  = ['' => 'Semua kategori'] + array_column((new kategoricontroller())->index(), 'nama_kategori', 'id_kategori');

$totalAset = 0;
foreach ($rows as $r) {
    $totalAset += (float) $r['total_nilai_aset'];
}

layout_start('Laporan Stok');
?>
<form method="get" class="card filter">
  <label><span>Kategori</span>
    <select name="kategori">
<?php foreach ($kat as $k => $label): ?>
      <option value="<?= e($k) ?>"<?= (string) $k === (string) ($id_kategori ?: '') ? ' selected' : '' ?>><?= e($label) ?></option>
<?php endforeach; ?>
    </select></label>
  <label><span>Urutkan</span>
    <select name="urut">
<?php foreach ($kolomUrut as $k => $label): ?>
      <option value="<?= e($k) ?>"<?= $k === $urut ? ' selected' : '' ?>><?= e($label) ?></option>
<?php endforeach; ?>
    </select></label>
  <label><span>Arah</span>
    <select name="arah">
      <option value="asc"<?= !$desc ? ' selected' : '' ?>>Naik (A-Z / kecil-besar)</option>
      <option value="desc"<?= $desc ? ' selected' : '' ?>>Turun (Z-A / besar-kecil)</option>
    </select></label>
  <label><span>Algoritma</span>
    <select name="algo">
      <option value="merge"<?= $algo === 'merge' ? ' selected' : '' ?>>Merge Sort</option>
      <option value="quick"<?= $algo === 'quick' ? ' selected' : '' ?>>Quick Sort</option>
    </select></label>
  <label><span>Cari nama persis (Binary Search)</span>
    <input type="text" name="cari" value="<?= e($cari) ?>" placeholder="mis. Beras 5kg"></label>
  <label><span>&nbsp;</span>
    <span><input type="checkbox" name="menipis" value="1" style="width:auto"<?= $menipis ? ' checked' : '' ?>> Hanya stok menipis (10 ke bawah)</span></label>
  <div>
    <button class="btn primary">Tampilkan</button>
    <button type="button" class="btn" onclick="window.print()">Cetak</button>
  </div>
</form>
<p class="sum">Total nilai aset: <?= e(rupiah($totalAset)) ?></p>
<?php if ($hasilCari !== null): ?>
<div class="card">
  <b>Binary Search "<?= e($cari) ?>":</b>
<?php if ($hasilCari['row']): ?>
  ditemukan (stok <?= e($hasilCari['row']['stok']) ?> <?= e($hasilCari['row']['satuan']) ?>, <?= e(rupiah($hasilCari['row']['harga_jual'])) ?>).
<?php else: ?>
  tidak ditemukan.
<?php endif; ?>
  Perbandingan: <b><?= (int) $hasilCari['bin'] ?></b> (Binary Search) vs <b><?= (int) $hasilCari['lin'] ?></b> (Linear Search) dari <?= $n ?> barang.
</div>
<?php endif; ?>
<div class="card">
  <b>Analisis algoritma</b> &mdash; mengurutkan <?= $n ?> barang menurut <?= e($kolomUrut[$urut]) ?>
  (<?= $desc ? 'turun' : 'naik' ?>), dipakai: <b><?= $algo === 'quick' ? 'Quick Sort' : 'Merge Sort' ?></b>
  (<?= (int) $statUrut['cmp'] ?> perbandingan).
  <div class="tablewrap"><table>
    <thead><tr><th>Algoritma</th><th>Perbandingan</th><th>Waktu (ms)</th><th>Kompleksitas waktu</th><th>Memori</th></tr></thead>
    <tbody>
<?php foreach ($banding as $r): ?>
      <tr><td><?= e($r['algo']->nama()) ?></td><td class="num"><?= (int) $r['cmp'] ?></td><td class="num"><?= number_format($r['ms'], 3) ?></td><td><?= e($r['algo']->kompleksitasWaktu()) ?></td><td><?= e($r['algo']->kompleksitasMemori()) ?></td></tr>
<?php endforeach; ?>
      <?php $bs = new BinarySearch(); ?>
      <tr><td><?= e($bs->nama()) ?></td><td class="num">&le; <?= $n > 0 ? (int) floor(log($n, 2)) + 1 : 0 ?></td><td class="num">-</td><td><?= e($bs->kompleksitasWaktu()) ?></td><td><?= e($bs->kompleksitasMemori()) ?></td></tr>
    </tbody>
  </table></div>
  <small>Merge Sort memakai pola Divide &amp; Conquer (bagi dua, urutkan, gabung). Binary Search mensyaratkan data terurut.</small>
</div>
<?php
render_table([
    ['nama_barang', 'Barang'],
    ['nama_kategori', 'Kategori'],
    ['nama_supplier', 'Supplier'],
    ['satuan', 'Satuan'],
    ['stok', 'Stok', 'num'],
    ['harga_beli', 'Harga Beli', 'rp'],
    ['harga_jual', 'Harga Jual', 'rp'],
    ['total_nilai_aset', 'Nilai Aset', 'rp'],
], $rows);
layout_end();

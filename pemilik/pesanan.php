<?php

require_once __DIR__ . '/../helpers/view.php';
require_once __DIR__ . '/../controllers/laporancontroller.php';

Auth::requireRole('pemilik');

$awal   = is_string($_GET['awal'] ?? null)   ? $_GET['awal']   : date('Y-m-01');
$akhir  = is_string($_GET['akhir'] ?? null)  ? $_GET['akhir']  : date('Y-m-t');
$status = is_string($_GET['status'] ?? null) ? $_GET['status'] : '';

$rows = (new laporancontroller())->pesanan($awal, $akhir, $status);

$pendapatan = 0;
foreach ($rows as $r) {
    if ($r['status'] === 'Selesai') {
        $pendapatan += (float) $r['total_harga'];
    }
}

$opsiStatus = ['' => 'Semua status', 'Pending' => 'Pending', 'Diproses' => 'Diproses', 'Selesai' => 'Selesai', 'Dibatalkan' => 'Dibatalkan'];

layout_start('Laporan Pesanan');
?>
<form method="get" class="card filter">
  <label><span>Dari tanggal</span><input type="date" name="awal" value="<?= e($awal) ?>"></label>
  <label><span>Sampai tanggal</span><input type="date" name="akhir" value="<?= e($akhir) ?>"></label>
  <label><span>Status</span>
    <select name="status">
<?php foreach ($opsiStatus as $k => $label): ?>
      <option value="<?= e($k) ?>"<?= (string) $k === (string) $status ? ' selected' : '' ?>><?= e($label) ?></option>
<?php endforeach; ?>
    </select></label>
  <div>
    <button class="btn primary">Tampilkan</button>
    <button type="button" class="btn" onclick="window.print()">Cetak</button>
  </div>
</form>
<p class="sum"><?= count($rows) ?> pesanan &middot; Pendapatan (Selesai): <?= e(rupiah($pendapatan)) ?></p>
<?php
render_table([
    ['id_pesanan', '#'],
    ['tanggal_pesanan', 'Tanggal'],
    ['nama_pelanggan', 'Pelanggan'],
    ['nama_barang', 'Barang'],
    ['jumlah', 'Jumlah', 'num'],
    ['satuan', 'Satuan'],
    ['total_harga', 'Total', 'rp'],
    ['status', 'Status', 'badge'],
], $rows);
layout_end();

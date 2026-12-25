<?php

require_once __DIR__ . '/../helpers/view.php';
require_once __DIR__ . '/../controllers/transaksicontroller.php';
require_once __DIR__ . '/../controllers/pesanancontroller.php';
require_once __DIR__ . '/../controllers/barangcontroller.php';
require_once __DIR__ . '/../controllers/pelanggancontroller.php';

Auth::requireRole('admin');

$c = new transaksicontroller();

$brg = ['' => '- pilih barang -'];
foreach ((new barangcontroller())->index() as $b) {
    $brg[$b['id_barang']] = $b['nama_barang'] . ' (stok ' . $b['stok'] . ' ' . $b['satuan'] . ')';
}
$pel = ['' => '- tanpa pelanggan -'] + array_column((new pelanggancontroller())->index(), 'nama_pelanggan', 'id_pelanggan');

// Riwayat barang keluar dari pesanan pelanggan (hanya-baca, stok sudah berkurang saat pesanan dibuat)
$statusRiwayat = is_string($_GET['status'] ?? null) ? $_GET['status'] : '';
$riwayat = (new pesanancontroller())->riwayatKeluar($statusRiwayat);

$totalQty    = 0;
$pendapatan  = 0;
foreach ($riwayat as $r) {
    $totalQty += (int) $r['jumlah'];
    if ($r['status'] === 'Selesai') {
        $pendapatan += (float) $r['total_harga'];
    }
}

$opsiStatus = ['' => 'Semua (kecuali dibatalkan)', 'Pending' => 'Pending', 'Diproses' => 'Diproses',
               'Selesai' => 'Selesai', 'Dibatalkan' => 'Dibatalkan'];

// Stok berkurang otomatis; ditolak jika stok tidak cukup
render_crud([
    'title'   => 'Barang Keluar',
    'id'      => 'id_keluar',
    'fields'  => [
        ['id_barang', 'Barang', 'select', $brg],
        ['id_pelanggan', 'Pelanggan', 'select', $pel, 'opt' => true],
        ['jumlah', 'Jumlah', 'number'],
        ['tanggal_keluar', 'Tanggal', 'date'],
        ['keterangan', 'Keterangan', 'text', [], 'opt' => true],
    ],
    'columns' => [
        ['tanggal_keluar', 'Tanggal'],
        ['nama_barang', 'Barang'],
        ['nama_pelanggan', 'Pelanggan'],
        ['jumlah', 'Jumlah', 'num'],
        ['satuan', 'Satuan'],
        ['keterangan', 'Keterangan'],
    ],
    'rows'    => $c->indexKeluar(),
    'create'  => [$c, 'createKeluar'],
    'update'  => null,
    'delete'  => [$c, 'destroyKeluar'],
    'after'   => function () use ($riwayat, $statusRiwayat, $totalQty, $pendapatan, $opsiStatus) {
        $self = $_SERVER['SCRIPT_NAME'];
        ?>
<h2>Riwayat Barang Keluar dari Pesanan Pelanggan</h2>
<form method="get" class="card filter">
  <label><span>Status pesanan</span>
    <select name="status">
<?php foreach ($opsiStatus as $k => $label): ?>
      <option value="<?= e($k) ?>"<?= (string) $k === (string) $statusRiwayat ? ' selected' : '' ?>><?= e($label) ?></option>
<?php endforeach; ?>
    </select></label>
  <div><button class="btn primary">Tampilkan</button></div>
</form>
<p class="sum"><?= count($riwayat) ?> pesanan &middot; <?= e(number_format($totalQty, 0, ',', '.')) ?> barang keluar
&middot; Pendapatan (Selesai): <?= e(rupiah($pendapatan)) ?></p>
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
            ['status_kirim', 'Status Kirim', 'badge'],
            ['nama_kurir', 'Kurir'],
        ], $riwayat);
    },
]);

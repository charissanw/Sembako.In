<?php

require_once __DIR__ . '/../helpers/view.php';
require_once __DIR__ . '/../controllers/transaksicontroller.php';
require_once __DIR__ . '/../controllers/barangcontroller.php';
require_once __DIR__ . '/../controllers/suppliercontroller.php';

Auth::requireRole('admin');

$c = new transaksicontroller();

$brg = ['' => '- pilih barang -'];
foreach ((new barangcontroller())->index() as $b) {
    $brg[$b['id_barang']] = $b['nama_barang'] . ' (stok ' . $b['stok'] . ' ' . $b['satuan'] . ')';
}
$sup = ['' => '- pilih supplier -'] + array_column((new suppliercontroller())->index(), 'nama_supplier', 'id_supplier');

// Stok barang otomatis bertambah saat dicatat, dan berkurang lagi saat dihapus
render_crud([
    'title'   => 'Barang Masuk',
    'id'      => 'id_masuk',
    'fields'  => [
        ['id_barang', 'Barang', 'select', $brg],
        ['id_supplier', 'Supplier', 'select', $sup],
        ['jumlah', 'Jumlah', 'number'],
        ['tanggal_masuk', 'Tanggal', 'date'],
        ['keterangan', 'Keterangan', 'text', [], 'opt' => true],
    ],
    'columns' => [
        ['tanggal_masuk', 'Tanggal'],
        ['nama_barang', 'Barang'],
        ['nama_supplier', 'Supplier'],
        ['jumlah', 'Jumlah', 'num'],
        ['satuan', 'Satuan'],
        ['keterangan', 'Keterangan'],
    ],
    'rows'    => $c->indexMasuk(),
    'create'  => [$c, 'createMasuk'],
    'update'  => null,
    'delete'  => [$c, 'destroyMasuk'],
]);

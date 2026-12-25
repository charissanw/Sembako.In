<?php

require_once __DIR__ . '/../helpers/view.php';
require_once __DIR__ . '/../controllers/pesanancontroller.php';
require_once __DIR__ . '/../controllers/pelanggancontroller.php';
require_once __DIR__ . '/../controllers/barangcontroller.php';
require_once __DIR__ . '/../controllers/kurircontroller.php';

Auth::requireRole('admin');

$c = new pesanancontroller();

$pel = ['' => '- pilih pelanggan -'] + array_column((new pelanggancontroller())->index(), 'nama_pelanggan', 'id_pelanggan');

$brg = ['' => '- pilih barang -'];
foreach ((new barangcontroller())->index() as $b) {
    $brg[$b['id_barang']] = $b['nama_barang'] . ' (' . $b['satuan'] . ') - ' . rupiah($b['harga_jual']) . ' - stok ' . $b['stok'];
}

$kurir = ['' => '- pilih kurir -'] + array_column((new kurircontroller())->index(), 'nama_kurir', 'id_kurir');

$statusKirim = [
    'Menunggu' => 'Menunggu',
    'Diproses' => 'Diproses',
    'Diantar'  => 'Diantar',
    'Selesai'  => 'Selesai',
];

$status = [
    'Pending'    => 'Pending',
    'Diproses'   => 'Diproses',
    'Selesai'    => 'Selesai',
    'Dibatalkan' => 'Dibatalkan',
];

// Total harga dihitung otomatis dari harga jual x jumlah
render_crud([
    'title'   => 'Pesanan',
    'id'      => 'id_pesanan',
    'fields'  => [
        ['id_pelanggan', 'Pelanggan', 'select', $pel],
        ['id_barang', 'Barang', 'select', $brg],
        ['jumlah', 'Jumlah', 'number'],
        ['tanggal_pesanan', 'Tanggal', 'date'],
        ['status', 'Status', 'select', $status],
        ['id_kurir', 'Kurir', 'select', $kurir, 'opt' => true],
        ['status_kirim', 'Status Kirim', 'select', $statusKirim],
        ['notifikasi_pengantaran', 'Notifikasi Pengantaran', 'text', [], 'opt' => true],
    ],
    'columns' => [
        ['id_pesanan', '#'],
        ['tanggal_pesanan', 'Tanggal'],
        ['nama_pelanggan', 'Pelanggan'],
        ['nama_barang', 'Barang'],
        ['jumlah', 'Jumlah', 'num'],
        ['total_harga', 'Total', 'rp'],
        ['status', 'Status', 'badge'],
        ['nama_kurir', 'Kurir'],
        ['status_kirim', 'Status Kirim', 'badge'],
        ['notifikasi_pengantaran', 'Notifikasi'],
    ],
    'rows'    => $c->index(),
    'create'  => [$c, 'create'],
    'update'  => [$c, 'edit'],
    'delete'  => [$c, 'destroy'],
]);

<?php

require_once __DIR__ . '/../helpers/view.php';
require_once __DIR__ . '/../controllers/barangcontroller.php';
require_once __DIR__ . '/../controllers/kategoricontroller.php';
require_once __DIR__ . '/../controllers/suppliercontroller.php';

Auth::requireRole('admin');

$c   = new barangcontroller();
$kat = ['' => '- pilih kategori -'] + array_column((new kategoricontroller())->index(), 'nama_kategori', 'id_kategori');
$sup = ['' => '- pilih supplier -'] + array_column((new suppliercontroller())->index(), 'nama_supplier', 'id_supplier');

render_crud([
    'title'   => 'Barang',
    'id'      => 'id_barang',
    'fields'  => [
        ['nama_barang', 'Nama Barang', 'text'],
        ['foto', 'Foto Produk', 'file', [], 'opt' => true],
        ['id_kategori', 'Kategori', 'select', $kat],
        ['id_supplier', 'Supplier', 'select', $sup],
        ['satuan', 'Satuan (kg, liter, pcs...)', 'text'],
        ['stok', 'Stok', 'number', [], 'default' => 0],
        ['harga_beli', 'Harga Beli', 'number'],
        ['harga_jual', 'Harga Jual', 'number'],
    ],
    'columns' => [
        ['foto', 'Foto', 'img'],
        ['nama_barang', 'Barang'],
        ['nama_kategori', 'Kategori'],
        ['nama_supplier', 'Supplier'],
        ['satuan', 'Satuan'],
        ['stok', 'Stok', 'num'],
        ['harga_beli', 'Harga Beli', 'rp'],
        ['harga_jual', 'Harga Jual', 'rp'],
    ],
    'rows'    => $c->index(),
    'create'  => [$c, 'create'],
    'update'  => [$c, 'edit'],
    'delete'  => [$c, 'destroy'],
]);

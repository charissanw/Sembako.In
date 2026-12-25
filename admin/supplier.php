<?php

require_once __DIR__ . '/../helpers/view.php';
require_once __DIR__ . '/../controllers/suppliercontroller.php';

Auth::requireRole('admin');

$c = new suppliercontroller();

render_crud([
    'title'   => 'Supplier',
    'id'      => 'id_supplier',
    'fields'  => [
        ['nama_supplier', 'Nama Supplier', 'text'],
        ['no_telp', 'No. Telepon', 'text', [], 'opt' => true],
        ['alamat', 'Alamat', 'textarea', [], 'opt' => true],
    ],
    'columns' => [
        ['nama_supplier', 'Nama Supplier'],
        ['no_telp', 'No. Telepon'],
        ['alamat', 'Alamat'],
    ],
    'rows'    => $c->index(),
    'create'  => [$c, 'create'],
    'update'  => [$c, 'edit'],
    'delete'  => [$c, 'destroy'],
]);

<?php

require_once __DIR__ . '/../helpers/view.php';
require_once __DIR__ . '/../controllers/pelanggancontroller.php';

Auth::requireRole('admin');

$c = new pelanggancontroller();

render_crud([
    'title'   => 'Pelanggan',
    'id'      => 'id_pelanggan',
    'fields'  => [
        ['nama_pelanggan', 'Nama Pelanggan', 'text'],
        ['no_telp', 'No. Telepon', 'text', [], 'opt' => true],
        ['alamat', 'Alamat', 'textarea', [], 'opt' => true],
    ],
    'columns' => [
        ['nama_pelanggan', 'Nama Pelanggan'],
        ['no_telp', 'No. Telepon'],
        ['alamat', 'Alamat'],
    ],
    'rows'    => $c->index(),
    'create'  => [$c, 'create'],
    'update'  => [$c, 'edit'],
    'delete'  => [$c, 'destroy'],
]);

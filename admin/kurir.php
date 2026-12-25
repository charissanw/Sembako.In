<?php

require_once __DIR__ . '/../helpers/view.php';
require_once __DIR__ . '/../controllers/kurircontroller.php';

Auth::requireRole('admin');

$c = new kurircontroller();

render_crud([
    'title'   => 'Kurir',
    'id'      => 'id_kurir',
    'fields'  => [
        ['nama_kurir', 'Nama Kurir', 'text'],
        ['username', 'Username (login)', 'text'],
        ['email', 'Email', 'text'],
        ['no_telp', 'No. Telepon', 'text', [], 'opt' => true],
        ['password', 'Password', 'password', [], 'opt' => true],
        ['status', 'Status', 'select', ['Aktif' => 'Aktif', 'Nonaktif' => 'Nonaktif']],
    ],
    'columns' => [
        ['nama_kurir', 'Nama Kurir'],
        ['username', 'Username'],
        ['email', 'Email'],
        ['no_telp', 'No. Telepon'],
        ['status', 'Status', 'badge'],
    ],
    'rows'    => $c->index(),
    'create'  => [$c, 'create'],
    'update'  => [$c, 'edit'],
    'delete'  => [$c, 'destroy'],
]);

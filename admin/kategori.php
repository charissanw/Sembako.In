<?php

require_once __DIR__ . '/../helpers/view.php';
require_once __DIR__ . '/../controllers/kategoricontroller.php';

Auth::requireRole('admin');

$c = new kategoricontroller();

render_crud([
    'title'   => 'Kategori',
    'id'      => 'id_kategori',
    'fields'  => [['nama_kategori', 'Nama Kategori', 'text']],
    'columns' => [['nama_kategori', 'Nama Kategori']],
    'rows'    => $c->index(),
    'create'  => [$c, 'create'],
    'update'  => [$c, 'edit'],
    'delete'  => [$c, 'destroy'],
]);

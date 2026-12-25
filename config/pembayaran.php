<?php

function metode_pembayaran() {
    return [
        'bri' => [
            'label' => 'Transfer BRI',
            'metode' => 'transfer',
            'nama_bank' => 'BRI',
            'no_rekening' => '123456789012345',
            'atas_nama' => 'CV Gudang Sembako',
        ],
        'mandiri' => [
            'label' => 'Transfer Mandiri',
            'metode' => 'transfer',
            'nama_bank' => 'Mandiri',
            'no_rekening' => '9876543210',
            'atas_nama' => 'CV Gudang Sembako',
        ],
    ];
}

function rekening_tujuan() {
    $m = metode_pembayaran();
    return $m['bri'];
}

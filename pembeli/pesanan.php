<?php

require_once __DIR__ . '/../helpers/view.php';
require_once __DIR__ . '/../controllers/pesanancontroller.php';
require_once __DIR__ . '/../controllers/pembayarancontroller.php';

Auth::requireRole('pembeli');

$c   = new pesanancontroller();
$pc  = new pembayarancontroller();
$aku = (int) ($_SESSION['id_pelanggan'] ?? 0);

// Pembeli hanya boleh membatalkan pesanannya sendiri yang masih Pending
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_ok()) {
        flash('err', 'Sesi tidak valid, silakan coba lagi.');
        redirect('pesanan.php');
    }

    $p = $c->show((int) ($_POST['id_pesanan'] ?? 0));

    if (!$p || (int) $p['id_pelanggan'] !== $aku || $p['status'] !== 'Pending') {
        flash('err', 'Pesanan tidak bisa dibatalkan.');
    } else {
        $res = $c->ubahStatus($p['id_pesanan'], 'Dibatalkan');
        flash($res['success'] ? 'ok' : 'err', $res['message']);
    }
    redirect('pesanan.php');
}

$rows = $c->milik($aku);

layout_start('Pesanan Saya');
echo flash_html();

render_table([
    ['kode_pesanan', 'Kode'],
    ['tanggal_pesanan', 'Tanggal'],
    ['nama_barang', 'Barang'],
    ['jumlah', 'Jumlah', 'num'],
    ['total_harga', 'Total', 'rp'],
    ['status', 'Status', 'badge'],
    ['notifikasi_pengantaran', 'Notifikasi Pengantaran'],
], $rows, function ($r) use ($pc, $aku) {
    $kode = (string) ($r['kode_pesanan'] ?? '');
    $h = '';
    if ($kode !== '' && $pc->milik($kode, $aku)) {
        $h .= '<a class="btn sm primary" href="pembayaran.php?kode=' . e(rawurlencode($kode)) . '">Pembayaran</a> ';
    }
    if ($r['status'] === 'Pending') {
        $h .= '<form method="post" class="inline" onsubmit="return confirmAction(this, \'Batalkan pesanan ini?\')">'
            . csrf_field()
            . '<input type="hidden" name="id_pesanan" value="' . e($r['id_pesanan']) . '">'
            . '<button class="btn sm danger">Batalkan</button></form>';
    }
    return $h;
}, false);

layout_end();

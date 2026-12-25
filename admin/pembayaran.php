<?php

require_once __DIR__ . '/../helpers/view.php';
require_once __DIR__ . '/../controllers/pembayarancontroller.php';

Auth::requireRole('admin');

$c = new pembayarancontroller();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_ok()) {
        flash('err', 'Sesi tidak valid, silakan coba lagi.');
        redirect('pembayaran.php');
    }
    $res = $c->verifikasi(
        (int) ($_POST['id_pembayaran'] ?? 0),
        (string) ($_POST['status'] ?? ''),
        (string) ($_POST['catatan_admin'] ?? '')
    );
    flash($res['success'] ? 'ok' : 'err', $res['message']);
    redirect('pembayaran.php');
}

$rows = $c->index();

layout_start('Pembayaran', 'Verifikasi bukti transfer pembeli.');
echo flash_html();
?>
<div class="card">
  <div class="tablewrap"><table>
    <thead><tr>
      <th>Kode Pesanan</th><th>Pembeli</th><th>Total</th><th>Metode</th><th>Rekening</th><th>Bukti</th><th>Status</th><th>Waktu Kirim</th><th>Verifikasi</th>
    </tr></thead>
    <tbody>
<?php if (!$rows): ?>
      <tr><td colspan="9" class="empty">Belum ada pembayaran masuk.</td></tr>
<?php endif; ?>
<?php foreach ($rows as $r):
    $foto = bukti_url($r['foto_bukti'] ?? '');
?>
      <tr>
        <td><strong><?= e($r['kode_pesanan']) ?></strong><br><small><?= e($r['barang'] ?? '') ?></small></td>
        <td><?= e($r['nama_pelanggan']) ?><br><small><?= e($r['no_telp']) ?></small></td>
        <td class="num"><?= e(rupiah($r['total_transfer'])) ?></td>
        <td><span class="badge">Transfer</span></td>
        <td><?= e($r['nama_bank']) ?> &middot; <?= e($r['no_rekening']) ?><br><small>a.n. <?= e($r['atas_nama']) ?></small></td>
        <td><?php if ($foto): ?><a href="<?= e($foto) ?>" target="_blank" rel="noopener"><img class="tthumb" src="<?= e($foto) ?>" alt="Bukti transfer"></a><?php else: ?><span class="badge b-menunggu">Belum ada</span><?php endif; ?></td>
        <td><span class="badge b-<?= e(strtolower($r['status'])) ?>"><?= e($r['status']) ?></span></td>
        <td><?= e($r['tanggal_bayar'] ?? '-') ?></td>
        <td>
          <form method="post" class="verifikasiform">
            <?= csrf_field() ?>
            <input type="hidden" name="id_pembayaran" value="<?= e($r['id_pembayaran']) ?>">
            <select name="status">
              <option value="Diverifikasi"<?= $r['status'] === 'Diverifikasi' ? ' selected' : '' ?>>Diverifikasi</option>
              <option value="Menunggu"<?= $r['status'] === 'Menunggu' ? ' selected' : '' ?>>Menunggu</option>
              <option value="Ditolak"<?= $r['status'] === 'Ditolak' ? ' selected' : '' ?>>Ditolak</option>
            </select>
            <input type="text" name="catatan_admin" value="<?= e($r['catatan_admin'] ?? '') ?>" placeholder="Catatan (opsional)" maxlength="255">
            <button class="btn sm primary">Simpan</button>
          </form>
        </td>
      </tr>
<?php endforeach; ?>
    </tbody>
  </table></div>
</div>
<?php
layout_end();

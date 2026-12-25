<?php

require_once __DIR__ . '/../helpers/view.php';
require_once __DIR__ . '/../controllers/pembayarancontroller.php';

Auth::requireRole('pembeli');

$id_pelanggan = (int) ($_SESSION['id_pelanggan'] ?? 0);
$kode = trim((string) ($_GET['kode'] ?? ($_POST['kode'] ?? '')));
$c = new pembayarancontroller();

if ($kode === '') {
    $terakhir = $c->terakhir($id_pelanggan);
    $kode = (string) ($terakhir['kode_pesanan'] ?? '');
    if ($kode !== '') {
        redirect('pembayaran.php?kode=' . rawurlencode($kode));
    }
    flash('err', 'Kode pembayaran tidak ditemukan. Silakan checkout pesanan terlebih dahulu.');
    redirect('keranjang.php');
}

$row = $c->milik($kode, $id_pelanggan);
if (!$row) {
    flash('err', 'Pembayaran tidak ditemukan atau bukan milik Anda.');
    redirect('pesanan.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_ok()) {
        flash('err', 'Sesi tidak valid, silakan coba lagi.');
        redirect('pembayaran.php?kode=' . rawurlencode($kode));
    }

    $upload = bukti_simpan($_FILES['foto_bukti'] ?? null);
    if (!$upload['ok']) {
        flash('err', $upload['message']);
        redirect('pembayaran.php?kode=' . rawurlencode($kode));
    }

    $res = $c->kirimBukti($kode, $id_pelanggan, $upload['nama']);
    if (!$res['success']) {
        bukti_hapus($upload['nama']);
        flash('err', $res['message']);
    } else {
        flash('ok', $res['message']);
    }
    redirect('pembayaran.php?kode=' . rawurlencode($kode));
}

$bukti = bukti_url($row['foto_bukti'] ?? '');
$statusBayar = (string) ($row['status'] ?? 'Menunggu');
$statusPesanan = (string) ($row['status_pesanan'] ?? 'Pending');
$notif = trim((string) ($row['notifikasi_pengantaran'] ?? ''));

layout_start('Pembayaran', 'Bayar sesuai metode yang dipilih lalu kirim bukti pembayaran.');
echo flash_html();
?>
<div class="paylayout">
  <section class="card paycard">
    <div class="payhead">
      <div><span class="hint">Kode pesanan</span><h2><?= e($row['kode_pesanan']) ?></h2></div>
      <div class="paybadges">
        <span class="badge"><?= 'Transfer ' . e($row['nama_bank']) ?></span>
        <span class="badge b-<?= e(strtolower($statusBayar)) ?>"><?= e($statusBayar) ?></span>
      </div>
    </div>

    <div class="rekening">
      <span>Bank</span><strong><?= e($row['nama_bank']) ?></strong>
      <span>No. Rekening</span>
      <strong class="norek" id="no-rekening"><?= e($row['no_rekening']) ?></strong>
      <button type="button" class="btn sm" onclick="salinRekening()">Salin</button>
      <span>Atas Nama</span><strong><?= e($row['atas_nama']) ?></strong>
    </div>

    <div class="sumrow sumtotal">
      <span>Jumlah Pembayaran</span>
      <strong><?= e(rupiah($row['total_transfer'])) ?></strong>
    </div>
    <p class="hint">Transfer tepat sampai angka di atas agar pembayaran mudah diverifikasi. Setelah bayar, unggah foto bukti di form ini.</p>

    <div class="notifbox">
      <strong>Notifikasi Pengantaran</strong>
      <p><?= $notif !== '' ? e($notif) : 'Menunggu verifikasi pembayaran. Status pengantaran akan muncul di sini.' ?></p>
      <small>Status pesanan: <?= e($statusPesanan) ?> &middot; Pengiriman: <?= e($row['status_kirim'] ?? 'Menunggu') ?></small>
    </div>
  </section>

  <section class="card">
    <h2>Kirim Bukti Pembayaran</h2>
<?php if ($bukti): ?>
    <img class="buktifoto" src="<?= e($bukti) ?>" alt="Bukti transfer yang sudah dikirim">
<?php endif; ?>
    <form method="post" enctype="multipart/form-data" class="form" onsubmit="return cekBukti()">
      <?= csrf_field() ?>
      <input type="hidden" name="kode" value="<?= e($kode) ?>">
      <label><span>Foto Bukti Transfer</span>
        <input type="file" name="foto_bukti" accept="image/jpeg,image/png,image/webp" onchange="previewBukti(this)" required>
        <small class="hint">JPG, PNG, atau WEBP, maksimal 2 MB. <?= $bukti ? 'Kirim ulang untuk mengganti bukti.' : '' ?></small>
      </label>
      <img class="buktifoto buktibar" alt="Pratinjau bukti" hidden>
      <div class="formbtn">
        <button class="btn primary" type="submit"><?= $bukti ? 'Perbarui Bukti' : 'Kirim Bukti Transfer' ?></button>
        <a class="btn" href="pesanan.php">Lihat pesanan</a>
      </div>
    </form>
<?php if (!empty($row['catatan_admin'])): ?>
    <p class="hint">Catatan admin: <?= e($row['catatan_admin']) ?></p>
<?php endif; ?>
  </section>
</div>
<script>
function salinRekening() {
  var el = document.getElementById('no-rekening');
  if (!el) { return; }
  var teks = el.textContent.trim();
  function fallbackSalin() {
    var ta = document.createElement('textarea');
    ta.value = teks;
    ta.setAttribute('readonly', 'readonly');
    ta.style.position = 'absolute';
    ta.style.left = '-9999px';
    document.body.appendChild(ta);
    ta.select();
    try {
      document.execCommand('copy');
      showToast('Nomor rekening disalin.', 'ok');
    } catch (e) {
      showToast('Gagal menyalin nomor rekening. Silakan salin manual.', 'err');
    }
    document.body.removeChild(ta);
  }
  if (navigator.clipboard && navigator.clipboard.writeText) {
    navigator.clipboard.writeText(teks).then(function () {
      showToast('Nomor rekening disalin.', 'ok');
    }).catch(fallbackSalin);
  } else {
    fallbackSalin();
  }
}
function previewBukti(input) {
  var img = document.querySelector('.buktibar');
  if (!img) { return; }
  if (input.files && input.files[0]) {
    if (input.files[0].size > 2097152) {
      showToast('Ukuran foto maksimal 2 MB.', 'err');
      input.value = '';
      img.hidden = true;
      return;
    }
    img.src = URL.createObjectURL(input.files[0]);
    img.hidden = false;
  } else {
    img.hidden = true;
  }
}
function cekBukti() {
  var f = document.querySelector('form[enctype]');
  var file = f.querySelector('input[type="file"]');
  if (!file.files || !file.files.length) {
    showToast('Pilih foto bukti transfer terlebih dahulu.', 'err');
    return false;
  }
  return true;
}
</script>
<?php
layout_end();

<?php

require_once __DIR__ . '/../helpers/view.php';
require_once __DIR__ . '/../controllers/barangcontroller.php';
require_once __DIR__ . '/../controllers/pesanancontroller.php';
require_once __DIR__ . '/../controllers/pembayarancontroller.php';
require_once __DIR__ . '/../controllers/pelanggancontroller.php';
require_once __DIR__ . '/../config/pembayaran.php';

Auth::requireRole('pembeli');

$barangCtrl = new barangcontroller();
$pesananCtrl = new pesanancontroller();
$pembayaranCtrl = new pembayarancontroller();
$pelangganCtrl = new pelanggancontroller();

$id_pelanggan = (int) ($_SESSION['id_pelanggan'] ?? 0);
$items = keranjang_get();
$ringkasan = keranjang_ringkasan($barangCtrl);

if (!$items) {
    flash('err', 'Keranjang masih kosong. Tambahkan produk terlebih dahulu.');
    redirect('keranjang.php');
}
if ($id_pelanggan <= 0) {
    flash('err', 'Akun pembeli belum terhubung. Silakan keluar lalu masuk lagi.');
    redirect('keranjang.php');
}

$p = $pelangganCtrl->show($id_pelanggan) ?: [];
$metodes = metode_pembayaran();
$metodeKeys = array_keys($metodes);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_ok()) {
        flash('err', 'Sesi tidak valid, silakan coba lagi.');
        redirect('checkout.php');
    }

    $nama = trim((string) ($_POST['nama_penerima'] ?? ''));
    $telp = trim((string) ($_POST['no_telp_penerima'] ?? ''));
    $alamat = trim((string) ($_POST['alamat_pengiriman'] ?? ''));
    $digitTelp = preg_replace('/\D+/', '', $telp);

    if ($nama === '' || mb_strlen($nama) < 3) {
        flash('err', 'Nama lengkap wajib diisi (minimal 3 karakter).');
        redirect('checkout.php');
    }
    if (strlen($digitTelp) < 9 || strlen($digitTelp) > 15) {
        flash('err', 'Nomor HP tidak valid.');
        redirect('checkout.php');
    }
    if ($alamat === '' || mb_strlen($alamat) < 10) {
        flash('err', 'Alamat lengkap wajib diisi (minimal 10 karakter).');
        redirect('checkout.php');
    }

    $pilihan = (string) ($_POST['metode_pembayaran'] ?? '');
    if (!isset($metodes[$pilihan])) {
        flash('err', 'Metode pembayaran tidak valid.');
        redirect('checkout.php');
    }
    $pilihanMetode = $metodes[$pilihan];

    $res = $pesananCtrl->createMany($id_pelanggan, $items);
    if (!$res['success']) {
        flash('err', $res['message']);
        redirect('checkout.php');
    }

    $kode = (string) $res['kode_pesanan'];
    $pesananCtrl->simpanPenerima($kode, $nama, $telp, $alamat);

    $bayar = $pembayaranCtrl->buat([
        'id_pesanan' => $res['id_pesanan'],
        'kode_pesanan' => $kode,
        'id_pelanggan' => $id_pelanggan,
        'nama_pelanggan' => $nama,
        'no_telp' => $telp,
        'alamat' => $alamat,
        'total_transfer' => $ringkasan['total'],
        'nama_bank' => $pilihanMetode['nama_bank'],
        'no_rekening' => $pilihanMetode['no_rekening'],
        'atas_nama' => $pilihanMetode['atas_nama'],
        'metode' => $pilihanMetode['metode'],
    ]);

    if (!$bayar['success']) {
        flash('err', 'Pesanan dibuat, tetapi data pembayaran gagal dibuat. Hubungi admin dengan kode ' . $kode . '.');
        redirect('pesanan.php');
    }

    keranjang_kosongkan();
    flash('ok', 'Pesanan dibuat. Silakan bayar sesuai metode yang dipilih, lalu upload bukti pembayaran.');
    redirect('pembayaran.php?kode=' . rawurlencode($kode));
}

layout_start('Checkout', 'Isi data penerima sebelum pembayaran.');
echo flash_html();
?>
<div class="checkoutlayout">
  <section class="card">
    <h2>Data Penerima</h2>
    <p class="hint">Data ini dipakai kurir untuk mengantar pesanan Anda.</p>
    <form method="post" class="form" id="form-checkout" onsubmit="return cekCheckout(this)">
      <?= csrf_field() ?>
      <label><span>Nama Lengkap</span>
        <input type="text" name="nama_penerima" value="<?= e($p['nama_pelanggan'] ?? '') ?>" minlength="3" maxlength="100" autocomplete="name" required></label>
      <label><span>No. HP / WhatsApp</span>
        <input type="tel" name="no_telp_penerima" value="<?= e($p['no_telp'] ?? '') ?>" inputmode="numeric" pattern="[0-9+\s-]{9,20}" autocomplete="tel" placeholder="08xxxxxxxxxx" required></label>
      <label><span>Alamat Lengkap</span>
        <textarea name="alamat_pengiriman" rows="4" minlength="10" autocomplete="street-address" placeholder="Nama jalan, nomor rumah, RT/RW, kelurahan, kecamatan, kota, kode pos" required><?= e($p['alamat'] ?? '') ?></textarea></label>
      <fieldset class="metode">
        <legend>Metode Pembayaran</legend>
<?php foreach ($metodes as $key => $m):
    $infoTeks = $m['nama_bank'] . ' - ' . $m['no_rekening'] . ' - a.n. ' . $m['atas_nama'];
?>
        <label class="metodeopt">
          <input type="radio" name="metode_pembayaran" value="<?= e($key) ?>" data-info="<?= e($infoTeks) ?>"<?= $key === $metodeKeys[0] ? ' checked' : '' ?> onchange="tampilMetode()">
          <span><?= e($m['label']) ?></span>
          <small><?= e($infoTeks) ?></small>
        </label>
<?php endforeach; ?>
      </fieldset>
      <p class="hint" id="metode-info"></p>
      <div class="formbtn">
        <button class="btn primary" type="submit">Buat Pesanan &amp; Lihat Rekening</button>
        <a class="btn" href="keranjang.php">Kembali ke keranjang</a>
      </div>
    </form>
  </section>

  <aside class="card">
    <h2>Ringkasan Pesanan</h2>
<?php foreach ($ringkasan['rows'] as $row):
    $b = $row['barang'];
?>
    <div class="checkitem">
      <span><?= e($b['nama_barang']) ?> <small>&times; <?= e($row['jumlah']) ?> <?= e($b['satuan']) ?></small></span>
      <b><?= e(rupiah($row['subtotal'])) ?></b>
    </div>
<?php endforeach; ?>
    <div class="sumdivider"></div>
    <div class="sumrow sumtotal"><span>Total Transfer</span><strong id="checkout-total"><?= e(rupiah($ringkasan['total'])) ?></strong></div>
    <p class="hint">Setelah pesanan dibuat, sistem menampilkan rekening sesuai metode pilihan. Bukti pembayaran diunggah pada halaman berikutnya.</p>
  </aside>
</div>
<script>
function tampilMetode() {
  var f = document.getElementById('form-checkout');
  var radio = f.querySelector('[name="metode_pembayaran"]:checked');
  var info = document.getElementById('metode-info');
  if (radio && info) { info.textContent = radio.getAttribute('data-info') || ''; }
}
function cekCheckout(form) {
  if (form.dataset.confirmed === '1') { form.dataset.confirmed = ''; return true; }
  var f = form || document.getElementById('form-checkout');
  var telp = f.querySelector('[name="no_telp_penerima"]').value.replace(/\D+/g, '');
  if (telp.length < 9 || telp.length > 15) {
    showToast('Nomor HP harus terdiri dari 9 sampai 15 angka.', 'err');
    return false;
  }
  var alamat = f.querySelector('[name="alamat_pengiriman"]').value.trim();
  if (alamat.length < 10) {
    showToast('Alamat pengiriman terlalu singkat. Isi alamat lengkap.', 'err');
    return false;
  }
  _confirmForm = f;
  openConfirm('Buat pesanan dengan total ' + document.getElementById('checkout-total').textContent + '?');
  return false;
}
tampilMetode();
</script>
<?php
layout_end();

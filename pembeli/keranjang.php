<?php

require_once __DIR__ . '/../helpers/view.php';
require_once __DIR__ . '/../controllers/barangcontroller.php';

Auth::requireRole('pembeli');

$barangCtrl = new barangcontroller();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ajax = (($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'XMLHttpRequest')
         || (($_POST['ajax'] ?? '') === '1');

    $gagal = function ($pesan) use ($ajax) {
        if ($ajax) {
            http_response_code(422);
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['success' => false, 'message' => $pesan]);
            exit;
        }
        flash('err', $pesan);
        redirect('keranjang.php');
    };

    if (!csrf_ok()) {
        $gagal('Sesi tidak valid, silakan coba lagi.');
    }

    $aksi      = $_POST['action'] ?? '';
    $id_barang = (int) ($_POST['id_barang'] ?? 0);

    if ($aksi === 'tambah' || $aksi === 'ubah') {
        $jumlah = (int) ($_POST['jumlah'] ?? 0);
        $barang = $id_barang > 0 ? $barangCtrl->show($id_barang) : null;

        if (!$barang || $jumlah <= 0) {
            $gagal('Barang atau jumlah tidak valid.');
        } elseif ($jumlah > (int) $barang['stok']) {
            $gagal('Stok ' . $barang['nama_barang'] . ' tidak mencukupi (sisa ' . $barang['stok'] . ').');
        }

        if ($aksi === 'tambah') {
            $sudah = keranjang_jumlah($id_barang);
            if ($sudah + $jumlah > (int) $barang['stok']) {
                $gagal('Total di keranjang melebihi stok ' . $barang['nama_barang'] . ' (sisa ' . $barang['stok'] . ').');
            }
            keranjang_tambah($id_barang, $jumlah);
            $pesan = $barang['nama_barang'] . ' ditambahkan ke keranjang.';
        } else {
            keranjang_ubah($id_barang, $jumlah);
            $pesan = 'Jumlah ' . $barang['nama_barang'] . ' diperbarui.';
        }

        if ($ajax) {
            $ringkasan = keranjang_ringkasan($barangCtrl);
            $subtotal  = (float) $barang['harga_jual'] * $jumlah;

            header('Content-Type: application/json; charset=utf-8');
            echo json_encode([
                'success'       => true,
                'message'       => $pesan,
                'id_barang'     => $id_barang,
                'jumlah'        => $jumlah,
                'subtotal'      => $subtotal,
                'subtotal_text' => rupiah($subtotal),
                'total'         => $ringkasan['total'],
                'total_text'    => rupiah($ringkasan['total']),
                'jumlah_item'   => $ringkasan['jumlah_item'],
                'jumlah_produk' => $ringkasan['jumlah_produk'],
            ]);
            exit;
        }

        flash('ok', $pesan);
    } elseif ($aksi === 'hapus') {
        keranjang_hapus($id_barang);
        flash('ok', 'Produk dihapus dari keranjang.');
    } elseif ($aksi === 'kosongkan') {
        keranjang_kosongkan();
        flash('ok', 'Keranjang dikosongkan.');
    }

    redirect('keranjang.php');
}

$ringkasan = keranjang_ringkasan($barangCtrl);
$rows = $ringkasan['rows'];
$total = $ringkasan['total'];
$jumlah_item = $ringkasan['jumlah_item'];
$jumlah_produk = $ringkasan['jumlah_produk'];

layout_start('Keranjang', 'Periksa produk sebelum checkout.');
echo flash_html();
?>
<?php if (!$rows): ?>
<div class="card">
  <p>Belum ada produk di keranjang. <a href="index.php">Kembali ke katalog</a>.</p>
</div>
<?php else: ?>
<div class="cartlayout">
  <div class="card cartitems">
    <div class="cartbar">
      <strong><span id="cart-jumlah-produk"><?= e($jumlah_produk) ?></span> produk</strong>
      <span><span id="cart-jumlah-item"><?= e($jumlah_item) ?></span> barang</span>
    </div>
    <div class="tablewrap"><table>
      <thead><tr><th>Foto</th><th>Produk</th><th>Harga</th><th>Jumlah</th><th>Subtotal</th><th></th></tr></thead>
      <tbody>
<?php foreach ($rows as $row):
    $b    = $row['barang'];
    $foto = foto_url($b['foto'] ?? '');
    $ini  = preg_match('/./u', (string) $b['nama_barang'], $m) ? strtoupper($m[0]) : '?';
?>
        <tr>
          <td><?php if ($foto): ?><img class="tthumb" src="<?= e($foto) ?>" alt=""><?php else: ?><span class="tthumb none"><?= e($ini) ?></span><?php endif; ?></td>
          <td><b><?= e($b['nama_barang']) ?></b><br><small>stok <?= e($b['stok']) ?> <?= e($b['satuan']) ?></small></td>
          <td class="num"><?= e(rupiah($b['harga_jual'])) ?></td>
          <td>
            <form method="post" class="inline cartqty">
              <?= csrf_field() ?>
              <input type="hidden" name="action" value="ubah">
              <input type="hidden" name="id_barang" value="<?= e($b['id_barang']) ?>">
              <span class="stepper">
                <button type="button" onclick="cartStep(this,-1)" aria-label="Kurangi">&minus;</button>
                <input type="number" name="jumlah" value="<?= e($row['jumlah']) ?>" data-saved="<?= e($row['jumlah']) ?>" min="1" max="<?= e($b['stok']) ?>" onchange="cartQty(this.closest('form'))" required>
                <button type="button" onclick="cartStep(this,1)" aria-label="Tambah">+</button>
              </span>
            </form>
          </td>
          <td class="num" data-subtotal="<?= e($b['id_barang']) ?>"><b><?= e(rupiah($row['subtotal'])) ?></b></td>
          <td>
            <form method="post" class="inline">
              <?= csrf_field() ?>
              <input type="hidden" name="action" value="hapus">
              <input type="hidden" name="id_barang" value="<?= e($b['id_barang']) ?>">
              <button class="btn sm danger">Hapus</button>
            </form>
          </td>
        </tr>
<?php endforeach; ?>
      </tbody>
    </table></div>
    <div class="cartactions">
      <a class="btn" href="index.php">Belanja lagi</a>
      <form method="post" class="inline" onsubmit="return confirmAction(this, 'Kosongkan semua isi keranjang?')">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="kosongkan">
        <button class="btn sm danger">Kosongkan</button>
      </form>
    </div>
  </div>

  <div class="card cartsum">
    <h2>Ringkasan Belanja</h2>
    <div class="sumrow">
      <span>Total Harga (<span id="sum-jumlah-item"><?= e($jumlah_item) ?></span> barang)</span>
      <b id="cart-total"><?= e(rupiah($total)) ?></b>
    </div>
    <div class="sumrow">
      <span>Total Ongkos Kirim</span>
      <b class="muted">-</b>
    </div>
    <div class="sumdivider"></div>
    <div class="sumrow sumtotal">
      <span>Total Belanja</span>
      <strong id="cart-total-belanja"><?= e(rupiah($total)) ?></strong>
    </div>
    <p class="hint">Isi data penerima, lalu transfer ke rekening yang ditampilkan dan upload bukti pembayaran.</p>
    <a class="btn primary btnblock" id="cart-checkout" href="checkout.php">Lanjut Checkout (<?= e(rupiah($total)) ?>)</a>
  </div>
</div>
<?php endif; ?>
<?php if ($rows): ?>
<script>
function cartSetText(id, text) {
  var el = document.getElementById(id);
  if (el) { el.textContent = text; }
}
function cartQty(form) {
  var input = form.querySelector('input[name="jumlah"]');
  var max = parseInt(input.max, 10) || 9999;
  var val = parseInt(input.value, 10);
  if (isNaN(val) || val < 1) { val = 1; }
  if (val > max) { val = max; }
  input.value = val;

  var saved = parseInt(input.getAttribute('data-saved'), 10) || 1;
  if (form.getAttribute('data-busy') === '1') {
    form.setAttribute('data-queued', '1');
    return;
  }
  if (val === saved) { return; }
  if (typeof fetch !== 'function' || typeof FormData !== 'function') {
    form.submit();
    return;
  }

  var data = new FormData(form);
  data.set('jumlah', val);
  data.set('ajax', '1');

  var btns = form.querySelectorAll('.stepper button');
  form.setAttribute('data-busy', '1');
  form.setAttribute('data-queued', '0');
  input.readOnly = true;
  for (var i = 0; i < btns.length; i++) { btns[i].disabled = true; }

  fetch('keranjang.php', {
    method: 'POST',
    headers: { 'X-Requested-With': 'XMLHttpRequest' },
    body: data,
    credentials: 'same-origin'
  }).then(function (r) {
    return r.json().then(function (j) { return { ok: r.ok, data: j }; });
  }).then(function (res) {
    if (!res.ok || !res.data.success) {
      input.value = saved;
      showToast(res.data.message || 'Gagal memperbarui jumlah.', 'err');
      return;
    }
    var j = res.data;
    input.value = j.jumlah;
    input.setAttribute('data-saved', String(j.jumlah));

    var sub = document.querySelector('[data-subtotal="' + j.id_barang + '"] b');
    if (sub) { sub.textContent = j.subtotal_text; }

    cartSetText('cart-jumlah-item', j.jumlah_item);
    cartSetText('cart-jumlah-produk', j.jumlah_produk);
    cartSetText('sum-jumlah-item', j.jumlah_item);
    cartSetText('cart-count-nav', j.jumlah_item);
    cartSetText('cart-total', j.total_text);
    cartSetText('cart-total-belanja', j.total_text);
    cartSetText('cart-checkout', 'Buat Pesanan (' + j.total_text + ')');
  }).catch(function () {
    input.value = saved;
    showToast('Gagal memperbarui jumlah. Periksa koneksi Anda.', 'err');
  }).then(function () {
    form.setAttribute('data-busy', '0');
    input.readOnly = false;
    for (var i = 0; i < btns.length; i++) { btns[i].disabled = false; }
    if (form.getAttribute('data-queued') === '1') {
      form.setAttribute('data-queued', '0');
      cartQty(form);
    }
  });
}
function cartStep(btn, d) {
  var form = btn.closest('form');
  var input = form.querySelector('input[name="jumlah"]');
  var before = input.value;
  qty(btn, d);
  if (input.value !== before) { cartQty(form); }
}
</script>
<?php endif; ?>
<?php
layout_end();

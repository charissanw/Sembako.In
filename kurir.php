<?php

require_once __DIR__ . '/helpers/view.php';
require_once __DIR__ . '/controllers/pesanancontroller.php';
require_once __DIR__ . '/controllers/kurircontroller.php';

Auth::requireRole('kurir');

$id_user  = (int) ($_SESSION['id_user'] ?? 0);
$id_kurir = (int) ($_SESSION['id_kurir'] ?? 0);
$kc       = new kurircontroller();

if ($id_kurir <= 0) {
    $data = $kc->byUser($id_user);
    $id_kurir = (int) ($data['id_kurir'] ?? 0);
    if ($id_kurir > 0) {
        $_SESSION['id_kurir'] = $id_kurir;
    }
}

$c = new pesanancontroller();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_ok()) {
        flash('err', 'Sesi tidak valid, silakan coba lagi.');
        redirect('kurir.php');
    }

    $res = $c->selesaikanKurir((int) ($_POST['id_pesanan'] ?? 0), $id_kurir);
    flash($res['success'] ? 'ok' : 'err', $res['message']);
    redirect('kurir.php');
}

$rows   = $id_kurir > 0 ? $c->milikKurir($id_kurir) : [];
$profil = $id_kurir > 0 ? ($kc->show($id_kurir) ?: []) : [];
$nama   = (string) ($_SESSION['nama'] ?? ($profil['nama_kurir'] ?? 'Kurir'));
$ini    = preg_match('/./u', $nama, $m) ? strtoupper($m[0]) : 'K';

page_head('Pengantaran', 'assets/style.css', 'kurirbody');
?>
<header class="top">
  <div class="wrap topin">
    <a class="brandlink" href="kurir.php"><?= brand_icon() ?><span>Sembako.in</span></a>
    <div class="topright">
      <?= theme_button() ?>
      <div class="me">
        <span class="av"><?= e($ini) ?></span>
        <span class="mename"><?= e($nama) ?><small>Kurir</small></span>
      </div>
      <a class="btn sm" href="controllers/logoutcontroller.php">Keluar</a>
    </div>
  </div>
</header>
<main class="wrap main">
  <div class="pagehead">
    <h1>Pengantaran</h1>
    <p>Daftar pesanan yang ditugaskan kepada Anda.</p>
  </div>
  <?= flash_html() ?>

  <div class="kurirgrid">
<?php if (!$rows): ?>
    <div class="card">
      <p class="sum">Belum ada pesanan yang ditugaskan kepada Anda.</p>
    </div>
<?php endif; ?>
<?php foreach ($rows as $r):
    $alamat  = trim((string) ($r['alamat'] ?? ''));
    $telp    = trim((string) ($r['no_telp'] ?? ''));
    $status  = (string) ($r['status_kirim'] ?? 'Menunggu');
    $notif   = trim((string) ($r['notifikasi_pengantaran'] ?? ''));
?>
    <section class="card ordercard">
      <div class="orderhead">
        <div>
          <span class="orderid">Pesanan #<?= e($r['id_pesanan']) ?></span>
          <h2><?= e($r['nama_pelanggan'] ?? '-') ?></h2>
        </div>
        <span class="badge b-<?= e(strtolower($status)) ?>"><?= e($status) ?></span>
      </div>

      <div class="orderline">
        <span>Barang</span>
        <strong><?= e($r['nama_barang'] ?? '') ?> &middot; <?= e($r['jumlah']) ?> <?= e($r['satuan'] ?? '') ?></strong>
      </div>
      <div class="orderline">
        <span>Alamat</span>
        <strong><?= $alamat !== '' ? e($alamat) : 'Alamat belum diisi' ?></strong>
      </div>
      <div class="orderline">
        <span>No. HP</span>
        <strong><?= $telp !== '' ? e($telp) : '-' ?></strong>
      </div>
      <div class="orderline">
        <span>Total</span>
        <strong><?= e(rupiah($r['total_harga'] ?? 0)) ?></strong>
      </div>
      <div class="orderline">
        <span>Notifikasi</span>
        <strong><?= $notif !== '' ? e($notif) : 'Belum ada notifikasi pengantaran.' ?></strong>
      </div>

      <div class="orderactions">
<?php if ($status === 'Diantar'): ?>
        <form method="post" class="inline" onsubmit="return confirmAction(this, 'Tandai pesanan ini selesai diantar?')">
          <?= csrf_field() ?>
          <input type="hidden" name="id_pesanan" value="<?= e($r['id_pesanan']) ?>">
          <button class="btn sm primary">Selesai</button>
        </form>
<?php endif; ?>
      </div>
    </section>
<?php endforeach; ?>
  </div>
</main>
<?php page_scripts(); ?>
</body>
</html>

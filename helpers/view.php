<?php

require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/upload.php';
require_once __DIR__ . '/cart.php';

/* ---------- Utilitas dasar ---------- */

function e($v) {
    return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
}

function rupiah($n) {
    return 'Rp' . number_format((float) $n, 0, ',', '.');
}

function redirect($url) {
    header('Location: ' . $url);
    exit;
}

function home_for($role) {
    $map = ['admin' => 'admin/', 'pemilik' => 'pemilik/', 'pembeli' => 'pembeli/', 'kurir' => 'kurir.php'];
    return $map[$role] ?? null;
}

/* ---------- CSRF & flash message ---------- */

function csrf_token() {
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_field() {
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}

function csrf_ok() {
    return isset($_POST['csrf'], $_SESSION['csrf'])
        && hash_equals($_SESSION['csrf'], (string) $_POST['csrf']);
}

function flash($type = null, $msg = null) {
    if ($msg !== null) {
        $_SESSION['flash'] = [$type, $msg];
        return null;
    }
    $f = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $f;
}

function flash_html() {
    $f = flash();
    if (!$f) {
        return '';
    }
    return '<div class="alert ' . ($f[0] === 'ok' ? 'ok' : 'err') . '">' . e($f[1]) . '</div>';
}

/* ---------- Layout ---------- */

function menu_for($role) {
    if ($role === 'admin') {
        return [
            'index.php'     => 'Dashboard',
            'barang.php'    => 'Barang',
            'kategori.php'  => 'Kategori',
            'supplier.php'  => 'Supplier',
            'pelanggan.php' => 'Pelanggan',
            'kurir.php'     => 'Kurir',
            'pesanan.php'   => 'Pesanan',
            'pembayaran.php' => 'Pembayaran',
            'masuk.php'     => 'Barang Masuk',
            'keluar.php'   => 'Barang Keluar',
        ];
    }
    if ($role === 'pemilik') {
        return [
            'index.php'   => 'Dashboard',
            'stok.php'    => 'Laporan Stok',
            'pesanan.php' => 'Laporan Pesanan',
        ];
    }
    return [
        'index.php'     => 'Katalog',
        'keranjang.php' => 'Keranjang',
        'pesanan.php'   => 'Pesanan Saya',
    ];
}

function nav_icon($label) {
    $p = [
        'Dashboard'       => '<path d="M3 11l9-8 9 8"/><path d="M5 10v10h14V10"/><path d="M10 20v-6h4v6"/>',
        'Barang'          => '<path d="M12 3l8 4.5v9L12 21l-8-4.5v-9z"/><path d="M4 7.5l8 4.5 8-4.5M12 12v9"/>',
        'Kategori'        => '<path d="M20.6 13.4l-7.2 7.2a2 2 0 0 1-2.8 0L3 13V4a1 1 0 0 1 1-1h9l7.6 7.6a2 2 0 0 1 0 2.8z"/><circle cx="7.5" cy="7.5" r="1.2"/>',
        'Supplier'        => '<path d="M2 6h11v10H2z"/><path d="M13 9h4l3 3v4h-7z"/><circle cx="6.5" cy="17.5" r="1.8"/><circle cx="16.5" cy="17.5" r="1.8"/>',
        'Pelanggan'       => '<circle cx="9" cy="8" r="3.5"/><path d="M2.5 20c0-3.6 2.9-6 6.5-6s6.5 2.4 6.5 6"/><path d="M16 4.6a3.5 3.5 0 0 1 0 6.8M18 14.3c2 .8 3.5 2.7 3.5 5.7"/>',
        'Kurir'           => '<path d="M2 6h11v10H2z"/><path d="M13 9h4l3 3v4h-7z"/><circle cx="6.5" cy="17.5" r="1.8"/><circle cx="16.5" cy="17.5" r="1.8"/>',
        'Pesanan'         => '<rect x="5" y="4" width="14" height="17" rx="2"/><path d="M9 4h6v3H9zM9 12h6M9 16h4"/>',
        'Pembayaran'      => '<rect x="2.5" y="5" width="19" height="14" rx="2"/><path d="M2.5 9.5h19M6 15h4"/>',
        'Barang Masuk'    => '<path d="M12 4v11M7 11l5 5 5-5"/><path d="M4 20h16"/>',
        'Barang Keluar'   => '<path d="M12 16V5M7 9l5-5 5 5"/><path d="M4 20h16"/>',
        'Laporan Stok'    => '<path d="M4 20V4M4 20h16"/><path d="M8 16v-5M12 16V8M16 16v-3"/>',
        'Laporan Pesanan' => '<path d="M6 3h8l4 4v14H6z"/><path d="M14 3v4h4M9 12h6M9 16h6"/>',
        'Keranjang'       => '<path d="M3 4h2l2.4 11h10.2L20 7H6.2"/><circle cx="9" cy="19.5" r="1.4"/><circle cx="17" cy="19.5" r="1.4"/>',
        'Katalog'         => '<path d="M4 9l1-5h14l1 5"/><path d="M4 9a2.7 2.7 0 0 0 5.3 0 2.7 2.7 0 0 0 5.4 0A2.7 2.7 0 0 0 20 9"/><path d="M5 12v8h14v-8"/>',
        'Pesanan Saya'    => '<rect x="5" y="4" width="14" height="17" rx="2"/><path d="M9 4h6v3H9zM9 12h6M9 16h4"/>',
        'Profil'          => '<circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 3.6-7 8-7s8 3 8 7"/>',
        'Lainnya'         => '<circle cx="5" cy="12" r="1.6"/><circle cx="12" cy="12" r="1.6"/><circle cx="19" cy="12" r="1.6"/>',
    ];
    $inner = $p[$label] ?? '<circle cx="12" cy="12" r="3"/>';
    return '<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" '
         . 'stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $inner . '</svg>';
}

function favicon_tag() {
    $svg = "<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'><rect width='32' height='32' rx='8' fill='#2f7d4f'/>"
         . "<g fill='none' stroke='#fff' stroke-width='2' stroke-linejoin='round' stroke-linecap='round'>"
         . "<path d='M8 24C8 14 14 8 24 8c0 10-6 16-16 16z'/><path d='M8 24l9-9'/></g></svg>";
    return '<link rel="icon" type="image/svg+xml" href="data:image/svg+xml,' . rawurlencode($svg) . '">';
}

function brand_icon() {
    return '<span class="logo"><svg viewBox="0 0 32 32" width="22" height="22" fill="none" stroke="#fff" '
         . 'stroke-width="2.2" stroke-linejoin="round" stroke-linecap="round">'
         . '<path d="M7 25C7 14 13 7 25 7c0 12-7 18-18 18z"/><path d="M7 25l10-10"/></svg></span>';
}

// Ilustrasi daun besar untuk hero bila belum ada foto produk
function leaf_art() {
    return '<svg class="leaf" viewBox="0 0 200 200" fill="none" aria-hidden="true">'
         . '<path d="M30 170C30 80 80 30 175 30c0 95-50 145-145 140z" fill="currentColor" opacity=".18"/>'
         . '<path d="M30 170C30 80 80 30 175 30c0 95-50 145-145 140z" stroke="currentColor" stroke-width="5" stroke-linejoin="round"/>'
         . '<path d="M30 170L120 80M80 120h40M100 100V60" stroke="currentColor" stroke-width="5" stroke-linecap="round"/></svg>';
}

function theme_button($class = 'iconbtn') {
    return '<button type="button" class="' . $class . '" onclick="toggleTheme()" aria-label="Ganti tema">'
         . '<svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" '
         . 'stroke-linecap="round" stroke-linejoin="round"><path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8z"/></svg></button>';
}

function page_head($title, $cssPath, $bodyClass = '') {
    $cssFile = dirname($_SERVER['SCRIPT_FILENAME'] ?? __FILE__) . DIRECTORY_SEPARATOR . $cssPath;
    $cssVer  = is_file($cssFile) ? filemtime($cssFile) : 0;
    ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="theme-color" content="#2f7d4f">
<title><?= e($title) ?> - Sembako.in</title>
<?= favicon_tag() ?>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<script>try{if(localStorage.getItem('theme')==='dark'){document.documentElement.setAttribute('data-theme','dark');}}catch(e){}</script>
<link rel="stylesheet" href="<?= e($cssPath) ?>?v=<?= (int) $cssVer ?>">
</head>
<body class="<?= e($bodyClass) ?>">
<?php
}

function page_scripts() {
    ?>
<div id="toast-stack" class="toast-stack" aria-live="polite" aria-atomic="true"></div>
<div id="confirm-modal" class="modal" hidden>
  <div class="modal-backdrop" onclick="closeConfirm(false)"></div>
  <div class="modal-card" role="dialog" aria-modal="true" aria-labelledby="confirm-title">
    <div class="modal-head">
      <span class="modal-icon" aria-hidden="true">!</span>
      <div>
        <h3 id="confirm-title">Konfirmasi</h3>
        <p id="confirm-message" class="modal-msg"></p>
      </div>
    </div>
    <div class="modal-actions">
      <button type="button" class="btn" id="confirm-cancel">Batal</button>
      <button type="button" class="btn primary" id="confirm-ok">Ya, lanjutkan</button>
    </div>
  </div>
</div>
<script>
function toggleTheme() {
  var d = document.documentElement;
  var n = d.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
  d.setAttribute('data-theme', n);
  try { localStorage.setItem('theme', n); } catch (e) {}
}
function toggleMore(ev) {
  ev.stopPropagation();
  var n = document.getElementById('mainnav');
  if (n) { n.classList.toggle('open'); }
}
document.addEventListener('click', function (e) {
  var n = document.getElementById('mainnav');
  if (n && !n.contains(e.target)) n.classList.remove('open');
});
function openSide() {
  var s = document.getElementById('adminShell');
  if (s) { s.classList.add('side-open'); }
}
function closeSide() {
  var s = document.getElementById('adminShell');
  if (s) { s.classList.remove('side-open'); }
}
document.addEventListener('click', function (e) {
  var link = e.target.closest('.sidemenu a');
  if (link && window.innerWidth <= 900) { closeSide(); }
});
window.addEventListener('resize', function () {
  if (window.innerWidth > 900) { closeSide(); }
});
function togglePassword(btn) {
  var input = btn.parentNode.querySelector('input');
  var show = input.type === 'password';
  input.type = show ? 'text' : 'password';
  btn.classList.toggle('on', show);
  btn.setAttribute('aria-pressed', show ? 'true' : 'false');
  btn.setAttribute('aria-label', show ? 'Sembunyikan password' : 'Tampilkan password');
  input.focus();
}
function showToast(message, kind) {
  var stack = document.getElementById('toast-stack');
  if (!stack) { return; }
  var t = document.createElement('div');
  t.className = 'toast toast-' + (kind || 'ok');
  t.textContent = message;
  stack.appendChild(t);
  setTimeout(function () { t.classList.add('hide'); }, 3200);
  setTimeout(function () { if (t.parentNode) { t.parentNode.removeChild(t); } }, 3600);
}
var _confirmResolver = null;
var _confirmForm = null;
function openConfirm(message) {
  var modal = document.getElementById('confirm-modal');
  var msg = document.getElementById('confirm-message');
  if (!modal || !msg) { return Promise.resolve(false); }
  msg.textContent = message || 'Lanjutkan tindakan ini?';
  modal.hidden = false;
  document.body.classList.add('modal-open');
  var ok = document.getElementById('confirm-ok');
  if (ok) { ok.focus(); }
  return new Promise(function (resolve) { _confirmResolver = resolve; });
}
function closeConfirm(result) {
  var modal = document.getElementById('confirm-modal');
  if (modal) { modal.hidden = true; }
  document.body.classList.remove('modal-open');
  if (_confirmResolver) { _confirmResolver(result); _confirmResolver = null; }
  if (result && _confirmForm) {
    var f = _confirmForm;
    _confirmForm = null;
    f.dataset.confirmed = '1';
    if (typeof f.requestSubmit === 'function') { f.requestSubmit(); } else { f.submit(); }
  } else {
    _confirmForm = null;
  }
}
document.addEventListener('click', function (e) {
  if (e.target && e.target.id === 'confirm-cancel') { closeConfirm(false); }
  if (e.target && e.target.id === 'confirm-ok') { closeConfirm(true); }
});
document.addEventListener('keydown', function (e) {
  var modal = document.getElementById('confirm-modal');
  if (!modal || modal.hidden) { return; }
  if (e.key === 'Escape') { closeConfirm(false); }
});
function confirmAction(form, message) {
  if (form.dataset.confirmed === '1') { form.dataset.confirmed = ''; return true; }
  _confirmForm = form;
  openConfirm(message);
  return false;
}
function previewFoto(input) {
  var img = input.parentNode.querySelector('.newfoto');
  if (!img) { return; }
  if (input.files && input.files[0]) {
    if (input.files[0].size > 2097152) {
      showToast('Ukuran foto maksimal 2 MB.', 'err');
      input.value = '';
      img.hidden = true;
      return;
    }
    img.src = URL.createObjectURL(input.files[0]); img.hidden = false;
  } else { img.hidden = true; }
}
function qty(btn, d) {
  var i = btn.parentNode.querySelector('input'), v = (parseInt(i.value, 10) || 1) + d;
  var mx = parseInt(i.max, 10) || 9999;
  i.value = Math.max(1, Math.min(mx, v));
}
function filterRows(input) {
  var q = input.value.toLowerCase();
  var rows = input.closest('.card').querySelectorAll('tbody tr');
  for (var i = 0; i < rows.length; i++) {
    rows[i].style.display = rows[i].textContent.toLowerCase().indexOf(q) > -1 ? '' : 'none';
  }
}
</script>
<?php
}

// Halaman setelah login (admin/, pemilik/, pembeli/)
function layout_start($title, $sub = '') {
    $role = $_SESSION['role'] ?? '';
    $cur  = basename($_SERVER['SCRIPT_NAME']);
    $nama = $_SESSION['nama'] ?? '';
    $ini  = preg_match('/./u', $nama, $m) ? strtoupper($m[0]) : 'U';
    $hero = in_array($title, ['Dashboard', 'Katalog Barang'], true);
    $menu = menu_for($role);

    if ($role === 'admin') {
        page_head($title, '../assets/style.css', 'has-sidebar');
        ?>
<div class="admin-shell" id="adminShell">
  <aside class="sidenav" id="sidenav">
    <div class="sidenav-head">
      <a class="brandlink" href="index.php"><?= brand_icon() ?><span>Sembako.in</span></a>
      <button type="button" class="iconbtn sideclose" onclick="closeSide()" aria-label="Tutup menu">
        <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M6 6l12 12M18 6 6 18"/></svg>
      </button>
    </div>
    <nav class="sidemenu">
<?php foreach ($menu as $file => $label): ?>
      <a href="<?= e($file) ?>" class="<?= $file === $cur ? 'active' : '' ?>"><?= nav_icon($label) ?><span><?= e($label) ?></span></a>
<?php endforeach; ?>
    </nav>
  </aside>
  <div class="sideoverlay" id="sideOverlay" onclick="closeSide()"></div>
  <div class="admin-main">
    <header class="adminbar">
      <button type="button" class="iconbtn burger" onclick="openSide()" aria-label="Buka menu">
        <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
      </button>
      <div class="adminbar-title">
        <strong><?= e($title) ?></strong>
<?php if ($sub !== ''): ?>
        <small><?= e($sub) ?></small>
<?php endif; ?>
      </div>
      <div class="topright">
        <?= theme_button() ?>
        <div class="me">
          <a class="av avlink" href="profil.php" title="Ubah profil" aria-label="Ubah profil"><?= e($ini) ?></a>
          <span class="mename"><?= e($nama) ?><small><?= e(ucfirst($role)) ?></small></span>
        </div>
        <a class="btn sm" href="../controllers/logoutcontroller.php">Keluar</a>
      </div>
    </header>
    <main class="admin-content">
<?php
        return;
    }

    page_head($title, '../assets/style.css');
    ?>
<header class="top">
  <div class="wrap topin">
    <a class="brandlink" href="index.php"><?= brand_icon() ?><span>Sembako.in</span></a>
<?php
    $many   = count($menu) > 5;           // >5 menu: 4 tab + tombol "Lainnya" (mode HP)
    $idx    = 0;
    $moreOn = false;
    $items  = [];
    foreach ($menu as $file => $label) {
        $isMore = $many && $idx >= 4;
        $cnt    = ($file === 'keranjang.php' && ($n = keranjang_count()) > 0) ? ' <b class="cartcount" id="cart-count-nav">' . e($n) . '</b>' : '';
        $html   = '<a href="' . e($file) . '" class="' . ($file === $cur ? 'active' : '') . '">' . nav_icon($label) . '<span>' . e($label) . $cnt . '</span></a>';
        if ($isMore && $file === $cur) { $moreOn = true; }
        $items[] = [$isMore, $html];
        $idx++;
    }
?>
    <nav class="pills<?= count($menu) > 6 ? ' wide' : '' ?>" id="mainnav">
<?php foreach ($items as $it): if (!$it[0]) echo '      ' . $it[1] . "\n"; endforeach; ?>
<?php if ($many): ?>
      <div class="moresheet">
<?php foreach ($items as $it): if ($it[0]) echo '        ' . $it[1] . "\n"; endforeach; ?>
      </div>
      <button type="button" class="morebtn<?= $moreOn ? ' active' : '' ?>" onclick="toggleMore(event)" aria-label="Menu lainnya"><?= nav_icon('Lainnya') ?><span>Lainnya</span></button>
<?php endif; ?>
    </nav>
    <div class="topright">
      <?= theme_button() ?>
      <div class="me">
        <a class="av avlink" href="profil.php" title="Ubah profil" aria-label="Ubah profil"><?= e($ini) ?></a>
        <span class="mename"><?= e($nama) ?><small><?= e(ucfirst($role)) ?></small></span>
      </div>
      <a class="btn sm" href="../controllers/logoutcontroller.php">Keluar</a>
    </div>
  </div>
</header>
<main class="wrap main">
<?php if (!$hero): ?>
  <div class="pagehead">
    <h1><?= e($title) ?></h1>
<?php if ($sub !== ''): ?>
    <p><?= e($sub) ?></p>
<?php endif; ?>
  </div>
<?php endif; ?>
<?php
}

function layout_end() {
    $role = $_SESSION['role'] ?? '';
    if ($role === 'admin') {
        ?>
    </main>
    <footer class="admin-foot">Sembako.in &middot; kelola stok &amp; pesanan</footer>
  </div>
</div>
<?php page_scripts(); ?>
</body>
</html>
<?php
        return;
    }
    ?>
</main>
<footer class="wrap foot">Sembako.in &middot; kelola stok &amp; pesanan</footer>
<?php page_scripts(); ?>
</body>
</html>
<?php
}

// Sapaan + banner di atas dashboard / katalog
function hero($sub, $bTitle, $bText, $href, $link) {
    echo '<section class="hero"><div class="hello"><span>Halo,</span><strong>' . e($_SESSION['nama'] ?? '') . '</strong>'
       . '<p>' . e($sub) . '</p></div>'
       . '<div class="banner"><h2>' . e($bTitle) . '</h2><p>' . e($bText) . '</p>'
       . '<a class="btn white" href="' . e($href) . '">' . e($link) . ' &rarr;</a></div></section>';
}

// Latar lembut untuk halaman login: gelembung hijau muda
function scene_html() {
    $orbs = [[6, 10, 220], [78, 6, 160], [84, 70, 260], [4, 74, 180]];

    $o = '<div class="scene" aria-hidden="true">';
    foreach ($orbs as $b) {
        $o .= '<span class="orb" style="left:' . $b[0] . '%;top:' . $b[1] . '%;width:' . $b[2] . 'px;height:' . $b[2] . 'px"></span>';
    }
    return $o . '</div>';
}

function password_field($extra = '') {
    return '<span class="pwfield">'
         . '<input type="password" name="password"' . ($extra !== '' ? ' ' . $extra : '') . '>'
         . '<button type="button" class="pweye" onclick="togglePassword(this)"'
         . ' aria-label="Tampilkan password" aria-pressed="false">'
         . '<svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor"'
         . ' stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'
         . '<path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z"/>'
         . '<circle cx="12" cy="12" r="3"/><path class="slash" d="M4 4l16 16"/>'
         . '</svg></button></span>';
}

// Halaman login & registrasi (di root)
function auth_start($title) {
    page_head($title, 'assets/style.css', 'authbody');
    echo scene_html();
    echo theme_button('iconbtn auththeme');
    ?>
<div class="authbox">
  <div class="authlogo"><?= brand_icon() ?></div>
  <div class="brand center">Sembako.in</div>
  <p class="authsub">Sembako segar, stok rapi, pesanan lancar</p>
  <h2><?= e($title) ?></h2>
<?php
}

function auth_end() {
    ?>
</div>
<?php page_scripts(); ?>
</body>
</html>
<?php
}

/* ---------- Tabel ---------- */

// $columns: [[key, label, format?]]  format: rp | num | badge
// $actions: callable($row) => html (opsional)
function render_table(array $columns, array $rows, $actions = null, $search = true) {
    echo '<div class="card">';
    if ($search) {
        echo '<input class="search" type="search" placeholder="Cari..." oninput="filterRows(this)">';
    }
    echo '<div class="tablewrap"><table><thead><tr>';
    foreach ($columns as $col) {
        echo '<th>' . e($col[1]) . '</th>';
    }
    if ($actions) {
        echo '<th></th>';
    }
    echo '</tr></thead><tbody>';

    if (!$rows) {
        $span = count($columns) + ($actions ? 1 : 0);
        echo '<tr><td colspan="' . $span . '" class="empty">Belum ada data.</td></tr>';
    }

    foreach ($rows as $r) {
        echo '<tr>';
        foreach ($columns as $col) {
            $v   = $r[$col[0]] ?? '';
            $fmt = $col[2] ?? '';
            if ($fmt === 'rp') {
                echo '<td class="num">' . e(rupiah($v)) . '</td>';
            } elseif ($fmt === 'num') {
                echo '<td class="num">' . e(number_format((float) $v, 0, ',', '.')) . '</td>';
            } elseif ($fmt === 'img') {
                $u = foto_url($v);
                echo '<td>' . ($u
                    ? '<img class="tthumb" src="' . e($u) . '" alt="" loading="lazy">'
                    : '<span class="tthumb none">' . e(preg_match('/./u', (string) ($r['nama_barang'] ?? '?'), $m) ? strtoupper($m[0]) : '?') . '</span>') . '</td>';
            } elseif ($fmt === 'badge') {
                echo '<td><span class="badge b-' . e(strtolower($v)) . '">' . e($v) . '</span></td>';
            } else {
                echo '<td>' . e($v) . '</td>';
            }
        }
        if ($actions) {
            echo '<td class="act">' . call_user_func($actions, $r) . '</td>';
        }
        echo '</tr>';
    }

    echo '</tbody></table></div></div>';
}

/* ---------- Halaman CRUD generik ---------- */

/*
 * $c = [
 *   'title'   => 'Kategori',
 *   'id'      => 'id_kategori',
 *   'fields'  => [[name, label, type(text|number|date|textarea|select), opsi(select)], 'opt' => true],
 *   'columns' => [[key, label, format?]],
 *   'rows'    => array data,
 *   'create'  => callable, 'update' => callable|null, 'delete' => callable|null
 *   'after'   => callable|null, dipanggil setelah tabel data (untuk isi tambahan di bawahnya)
 * ]
 */
function render_crud(array $c) {
    $idf  = $c['id'];
    $self = $_SERVER['SCRIPT_NAME'];

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (!csrf_ok()) {
            flash('err', 'Sesi tidak valid, silakan coba lagi.');
            redirect($self);
        }

        $act  = $_POST['action'] ?? '';
        $res  = null;
        $post = $_POST + ['_files' => $_FILES];

        if ($act === 'create' && !empty($c['create'])) {
            $res = call_user_func($c['create'], $post);
        } elseif ($act === 'update' && !empty($c['update'])) {
            $res = call_user_func($c['update'], $post);
        } elseif ($act === 'delete' && !empty($c['delete'])) {
            $res = call_user_func($c['delete'], $_POST[$idf] ?? 0);
        }

        if ($res) {
            $ok  = !empty($res['success']);
            $msg = $res['message'];
            if (!$ok && strpos($msg, '1451') !== false) {
                $msg = 'Data tidak bisa dihapus karena masih dipakai data lain.';
            }
            flash($ok ? 'ok' : 'err', $msg);
        }
        redirect($self);
    }

    $rows = $c['rows'];
    $edit = null;
    $editKey = $_GET['edit'] ?? null;
    if (is_string($editKey) || is_int($editKey)) {
        foreach ($rows as $r) {
            if ((string) $r[$idf] === (string) $editKey) {
                $edit = $r;
                break;
            }
        }
    }

    layout_start($c['title']);
    echo flash_html();

    // Form tambah / ubah
    echo '<div class="card"><h2>' . ($edit ? 'Ubah ' : 'Tambah ') . e($c['title']) . '</h2>';
    $multipart = false;
    foreach ($c['fields'] as $f) {
        if ($f[2] === 'file') {
            $multipart = true;
        }
    }
    echo '<form method="post" class="form"' . ($multipart ? ' enctype="multipart/form-data"' : '') . '>' . csrf_field();
    echo '<input type="hidden" name="action" value="' . ($edit ? 'update' : 'create') . '">';
    if ($edit) {
        echo '<input type="hidden" name="' . e($idf) . '" value="' . e($edit[$idf]) . '">';
    }

    foreach ($c['fields'] as $f) {
        $name  = $f[0];
        $label = $f[1];
        $type  = $f[2];
        $opts  = $f[3] ?? [];
        $req   = empty($f['opt']) ? ' required' : '';

        if ($edit) {
            $val = $edit[$name] ?? '';
        } elseif (isset($f['default'])) {
            $val = $f['default'];
        } else {
            $val = ($type === 'date') ? date('Y-m-d') : '';
        }

        echo '<label><span>' . e($label) . '</span>';
        if ($type === 'select') {
            echo '<select name="' . e($name) . '"' . $req . '>';
            foreach ($opts as $k => $text) {
                $sel = ((string) $k === (string) $val) ? ' selected' : '';
                echo '<option value="' . e($k) . '"' . $sel . '>' . e($text) . '</option>';
            }
            echo '</select>';
        } elseif ($type === 'file') {
            $cur = $edit ? foto_url($edit[$name] ?? '') : null;
            if ($cur) {
                echo '<img class="curfoto" src="' . e($cur) . '" alt="Foto saat ini">';
            }
            echo '<input type="file" name="' . e($name) . '" accept="image/jpeg,image/png,image/webp" onchange="previewFoto(this)">';
            echo '<small class="hint">JPG, PNG, atau WEBP, maks. 2 MB' . ($cur ? '. Kosongkan jika tidak ingin mengganti.' : '.') . '</small>';
            echo '<img class="curfoto newfoto" alt="" hidden>';
        } elseif ($type === 'textarea') {
            echo '<textarea name="' . e($name) . '" rows="2"' . $req . '>' . e($val) . '</textarea>';
        } elseif ($type === 'number') {
            echo '<input type="number" name="' . e($name) . '" value="' . e($val) . '" min="0" step="any"' . $req . '>';
        } else {
            echo '<input type="' . e($type) . '" name="' . e($name) . '" value="' . e($val) . '"' . $req . '>';
        }
        echo '</label>';
    }

    echo '<div class="formbtn"><button class="btn primary">' . ($edit ? 'Simpan Perubahan' : 'Tambah') . '</button>';
    if ($edit) {
        echo ' <a class="btn" href="' . e($self) . '">Batal</a>';
    }
    echo '</div></form></div>';

    // Tabel data
    $actions = null;
    if (!empty($c['update']) || !empty($c['delete'])) {
        $actions = function ($r) use ($c, $idf, $self) {
            $h = '';
            if (!empty($c['update'])) {
                $h .= '<a class="btn sm" href="' . e($self) . '?edit=' . e($r[$idf]) . '">Ubah</a> ';
            }
            if (!empty($c['delete'])) {
                $h .= '<form method="post" class="inline" onsubmit="return confirmAction(this, \'Hapus data ini? Data yang dihapus tidak bisa dikembalikan.\')">'
                    . csrf_field()
                    . '<input type="hidden" name="action" value="delete">'
                    . '<input type="hidden" name="' . e($idf) . '" value="' . e($r[$idf]) . '">'
                    . '<button class="btn sm danger">Hapus</button></form>';
            }
            return $h;
        };
    }
    render_table($c['columns'], $rows, $actions);

    if (!empty($c['after'])) {
        call_user_func($c['after']);
    }

    layout_end();
}

/* ---------- Dashboard (admin & pemilik) ---------- */

function dashboard_body() {
    require_once __DIR__ . '/../controllers/laporancontroller.php';

    $lc = new laporancontroller();
    $r  = $lc->ringkasan();

    if (($_SESSION['role'] ?? '') === 'pemilik') {
        hero('Pantau stok dan penjualan gudang hari ini.', 'Gudang terpantau, bisnis tenang',
             'Lihat nilai aset, stok menipis, dan pendapatan dalam satu layar.', 'stok.php', 'Laporan Stok');
    } else {
        hero('Kelola barang, pesanan, dan stok dengan rapi.', 'Stok akurat, pesanan lancar',
             'Catat barang masuk dan keluar, stok berubah otomatis.', 'barang.php', 'Kelola Barang');
    }

    $cards = [
        ['Jenis Barang',         number_format((float) $r['total_jenis_barang'], 0, ',', '.')],
        ['Total Stok Fisik',     number_format((float) $r['total_stok_fisik'], 0, ',', '.')],
        ['Nilai Aset Stok',      rupiah($r['total_nilai_aset'])],
        ['Total Pesanan',        number_format((float) $r['total_pesanan'], 0, ',', '.')],
        ['Pendapatan (Selesai)', rupiah($r['total_pendapatan'])],
    ];

    echo '<div class="grid">';
    foreach ($cards as $card) {
        echo '<div class="stat"><span>' . e($card[0]) . '</span><strong>' . e($card[1]) . '</strong></div>';
    }
    echo '</div>';

    echo '<h2>Stok Menipis (10 ke bawah)</h2>';
    render_table([
        ['nama_barang', 'Barang'],
        ['nama_kategori', 'Kategori'],
        ['satuan', 'Satuan'],
        ['stok', 'Stok', 'num'],
    ], $lc->stok(null, true), null, false);

    echo '<h2>Pesanan Terbaru</h2>';
    render_table([
        ['tanggal_pesanan', 'Tanggal'],
        ['nama_pelanggan', 'Pelanggan'],
        ['nama_barang', 'Barang'],
        ['jumlah', 'Jumlah', 'num'],
        ['total_harga', 'Total', 'rp'],
        ['status', 'Status', 'badge'],
    ], array_slice($lc->pesanan(), 0, 5), null, false);
}
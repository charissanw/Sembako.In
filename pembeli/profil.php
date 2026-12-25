<?php

require_once __DIR__ . '/../helpers/view.php';
require_once __DIR__ . '/../classes/user.php';
require_once __DIR__ . '/../controllers/pelanggancontroller.php';

Auth::requireRole('pembeli');

$userModel = new User();
$pelangganCtrl = new pelanggancontroller();
$id_user = (int) ($_SESSION['id_user'] ?? 0);
$id_pelanggan = (int) ($_SESSION['id_pelanggan'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_ok()) {
        flash('err', 'Sesi tidak valid, silakan coba lagi.');
        redirect('profil.php');
    }

    $password = (string) ($_POST['password'] ?? '');
    $konfirmasi = (string) ($_POST['password_konfirmasi'] ?? '');
    if ($password !== '' && $password !== $konfirmasi) {
        flash('err', 'Konfirmasi password tidak sama.');
        redirect('profil.php');
    }

    $res = $userModel->updateProfile(
        $id_user,
        $_POST['nama'] ?? '',
        $_POST['username'] ?? '',
        $_POST['email'] ?? '',
        $_POST['no_telepon'] ?? '',
        $password
    );

    if (!empty($res['success'])) {
        // simpan juga alamat pengiriman di data pelanggan
        $pelangganCtrl->edit([
            'id_pelanggan'   => $id_pelanggan,
            'nama_pelanggan' => $_POST['nama'] ?? '',
            'no_telp'        => $_POST['no_telepon'] ?? '',
            'alamat'         => $_POST['alamat'] ?? '',
        ]);

        $fresh = $userModel->getById($id_user);
        if ($fresh) {
            $_SESSION['nama'] = $fresh['nama'];
        }
        flash('ok', $res['message']);
    } else {
        flash('err', $res['message'] ?? 'Gagal memperbarui profil.');
    }
    redirect('profil.php');
}

$u = $userModel->getById($id_user) ?: [];
$p = $pelangganCtrl->show($id_pelanggan) ?: [];

layout_start('Profil Saya', 'Perbarui data akun dan alamat pengiriman.');
echo flash_html();
?>
<div class="card">
  <form method="post" class="form">
    <?= csrf_field() ?>
    <label><span>Nama</span>
      <input type="text" name="nama" value="<?= e($u['nama'] ?? '') ?>" required></label>
    <label><span>Username</span>
      <input type="text" name="username" value="<?= e($u['username'] ?? '') ?>" required></label>
    <label><span>Email</span>
      <input type="email" name="email" value="<?= e($u['email'] ?? '') ?>" required></label>
    <label><span>No. Telepon</span>
      <input type="text" name="no_telepon" value="<?= e($u['no_telepon'] ?? '') ?>"></label>
    <label><span>Alamat pengiriman</span>
      <textarea name="alamat" rows="3"><?= e($p['alamat'] ?? '') ?></textarea></label>
    <label><span>Password Baru (opsional)</span>
      <?= password_field('autocomplete="new-password"') ?>
      <small class="hint">Kosongkan jika tidak ingin mengganti password.</small></label>
    <label><span>Konfirmasi Password Baru</span>
      <span class="pwfield">
        <input type="password" name="password_konfirmasi" autocomplete="new-password">
        <button type="button" class="pweye" onclick="togglePassword(this)" aria-label="Tampilkan password" aria-pressed="false">
          <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z"/>
            <circle cx="12" cy="12" r="3"/><path class="slash" d="M4 4l16 16"/>
          </svg>
        </button>
      </span></label>
    <div class="formbtn">
      <button class="btn primary">Simpan Profil</button>
    </div>
  </form>
</div>
<?php
layout_end();

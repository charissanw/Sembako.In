<?php

require_once __DIR__ . '/helpers/view.php';
require_once __DIR__ . '/controllers/authcontroller.php';

if (Auth::check()) {
    redirect('index.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_ok()) {
        $error = 'Sesi tidak valid, silakan coba lagi.';
    } else {
        $auth = new AuthController();
        $res  = $auth->register($_POST);

        if ($res['success']) {
            flash('ok', 'Registrasi berhasil, silakan masuk.');
            redirect('index.php');
        }
        $error = $res['message'];
    }
}

auth_start('Daftar Akun');

if ($error !== '') {
    echo '<div class="alert err">' . e($error) . '</div>';
}
?>
  <form method="post">
    <?= csrf_field() ?>
    <label><span>Nama Lengkap</span>
      <input type="text" name="nama" value="<?= e($_POST['nama'] ?? '') ?>" required></label>
    <label><span>Username</span>
      <input type="text" name="username" value="<?= e($_POST['username'] ?? '') ?>" required></label>
    <label><span>Email</span>
      <input type="email" name="email" value="<?= e($_POST['email'] ?? '') ?>" required></label>
    <label><span>No. Telepon</span>
      <input type="text" name="no_telepon" value="<?= e($_POST['no_telepon'] ?? '') ?>"></label>
    <label><span>Password (min. 8 karakter, angka, simbol, huruf besar)</span>
      <?= password_field('minlength="8" pattern="(?=.*[0-9])(?=.*[^A-Za-z0-9\s])(?=.*[A-Z]).{8,}" '
                       . 'title="Minimal 8 karakter, mengandung angka, simbol, dan huruf besar" required') ?></label>
    <button class="btn primary">Daftar</button>
  </form>
  <p>Sudah punya akun? <a href="index.php">Masuk</a></p>
<?php
auth_end();

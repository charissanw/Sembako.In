<?php

require_once __DIR__ . '/helpers/view.php';
require_once __DIR__ . '/controllers/authcontroller.php';

// Sudah login -> arahkan ke dashboard sesuai role
if (Auth::check()) {
    $home = home_for($_SESSION['role'] ?? '');
    if ($home) {
        redirect($home);
    }
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_ok()) {
        $error = 'Sesi tidak valid, silakan coba lagi.';
    } else {
        $auth = new AuthController();
        $res  = $auth->login(trim($_POST['username'] ?? ''), $_POST['password'] ?? '');

        if ($res['success']) {
            redirect(home_for($res['role']) ?: 'index.php');
        }
        $error = $res['message'];
    }
}

auth_start('Masuk');

echo flash_html();
if ($error !== '') {
    echo '<div class="alert err">' . e($error) . '</div>';
}
?>
  <form method="post">
    <?= csrf_field() ?>
    <label><span>Username</span>
      <input type="text" name="username" value="<?= e($_POST['username'] ?? '') ?>" required autofocus></label>
    <label><span>Password</span>
      <?= password_field('required') ?></label>
    <button class="btn primary">Masuk</button>
  </form>
  <p>Belum punya akun? <a href="register.php">Daftar sebagai pembeli</a></p>
<?php
auth_end();

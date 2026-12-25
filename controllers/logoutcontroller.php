<?php

require_once __DIR__ . '/authcontroller.php';

// Object instantiation: membuat objek dari class AuthController lalu memanggil method logout()
$auth = new AuthController();

$auth->logout();

header("Location: ../index.php");
exit;

?>

<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * OOP — Class Auth (Helper)
 * - Static Method: method static dipanggil tanpa new, mis. Auth::requireLogin()
 * - Tidak punya atribut / tidak perlu dibuat objeknya
 */
class Auth {

    // Memastikan pengguna sudah login
    // Static method (class method)
    public static function requireLogin() {

        if (!isset($_SESSION['id_user'])) {
            $dir = basename(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])));
            header('Location: ' . (in_array($dir, ['admin', 'pemilik', 'pembeli'], true) ? '../' : '') . 'index.php');
            exit;
        }
    }

    // Memastikan role sesuai
    // Static method (class method)
    public static function requireRole($role) {

        self::requireLogin();

        if ($_SESSION['role'] !== $role) {
            http_response_code(403);
            exit("Akses ditolak. Anda tidak memiliki izin.");
        }
    }

    // Mengecek status login
    // Static method (class method)
    public static function check() {
        return isset($_SESSION['id_user']);
    }
}

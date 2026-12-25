<?php

require_once __DIR__ . '/../classes/user.php';
require_once __DIR__ . '/../classes/kurir.php';

/**
 * OOP — Class AuthController (Controller)
 * - Class & Object: dipanggil dari halaman dengan new AuthController()
 * - Composition / Association (has-a): memiliki objek User
 * - Encapsulation: atribut model bersifat private
 * - Tidak ada inheritance (tidak extends), hanya meneruskan perintah ke model
 */
class AuthController {

    // Encapsulation: atribut private berisi objek model
    private $user;

    // Constructor: membuat objek model saat controller dibuat
    public function __construct() {
        $this->user = new User();
    }

    public function register($data) {

        $nama = trim($data['nama'] ?? '');
        $username = trim($data['username'] ?? '');
        $email = trim($data['email'] ?? '');
        $password = $data['password'] ?? '';
        $no_telepon = trim($data['no_telepon'] ?? '');

        if (
            $nama == '' ||
            $username == '' ||
            $email == '' ||
            $password == ''
        ) {
            return [
                'success' => false,
                'message' => 'Semua data wajib diisi.'
            ];
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return [
                'success' => false,
                'message' => 'Format email tidak valid.'
            ];
        }

        $password_error = $this->validatePassword($password);

        if ($password_error !== null) {
            return [
                'success' => false,
                'message' => $password_error
            ];
        }

        $result = $this->user->register(
            $nama,
            $username,
            $email,
            $password,
            $no_telepon
        );

        if ($result === true) {
            return [
                'success' => true,
                'message' => 'Registrasi berhasil.'
            ];
        }

        return [
            'success' => false,
            'message' => is_string($result)
                ? $result
                : 'Registrasi gagal.'
        ];
    }

    // Encapsulation: method private, hanya dipakai di dalam class ini
    private function validatePassword($password) {

        if (strlen($password) < 8) {
            return 'Password minimal 8 karakter.';
        }

        if (!preg_match('/[0-9]/', $password)) {
            return 'Password harus mengandung angka.';
        }

        if (!preg_match('/[^A-Za-z0-9\s]/', $password)) {
            return 'Password harus mengandung simbol.';
        }

        if (!preg_match('/[A-Z]/', $password)) {
            return 'Password harus mengandung huruf besar.';
        }

        return null;
    }

    public function login($username, $password) {

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $user = $this->user->login($username, $password);

        if (!$user) {
            return [
                'success' => false,
                'message' => 'Username atau password salah.'
            ];
        }

        session_regenerate_id(true);

        $_SESSION['id_user'] = $user['id_user'];
        $_SESSION['nama'] = $user['nama'];
        $_SESSION['role'] = $user['role'];

        if ($user['role'] === 'pembeli') {
            $_SESSION['id_pelanggan'] = $this->user->ensurePelanggan($user);
        }

        if ($user['role'] === 'kurir') {
            // Object instantiation: membuat objek Kurir (association ke class lain)
            $kurir = new Kurir();
            $_SESSION['id_kurir'] = $kurir->ensureForUser($user);
        }

        return [
            'success' => true,
            'message' => 'Login berhasil.',
            'role' => $user['role']
        ];
    }

    public function logout() {

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $_SESSION = [];
        session_destroy();

        return true;
    }
}

<?php

require_once __DIR__ . '/env.php';

// Debug mode: nonaktif secara default (produksi). Aktifkan hanya lokal dengan APP_DEBUG=true di .env
if (!filter_var(env('APP_DEBUG', false), FILTER_VALIDATE_BOOLEAN)) {
    ini_set('display_errors', '0');
    ini_set('display_startup_errors', '0');
    ini_set('log_errors', '1');
    error_reporting(E_ALL);
}

/**
 * OOP — Class Database
 * - Class & Object: dibuat dengan new Database() di BaseModel
 * - Encapsulation: host, port, dbname, username, password bersifat private
 */
class Database
{
    // Encapsulation: data koneksi disembunyikan (private)
    private $host;
    private $port;
    private $dbname;
    private $username;
    private $password;

    // Encapsulation (protected)
    protected $conn;

    // Constructor: membuat koneksi PDO saat objek dibuat
    public function __construct()
    {
        $this->host = env('DB_HOST', 'localhost');
        $this->port = (int) env('DB_PORT', 3306);
        $this->dbname = env('DB_NAME', 'db_gudang_sembako');
        $this->username = env('DB_USERNAME', 'root');
        $this->password = env('DB_PASSWORD', '');

        try {
            $this->conn = new PDO(
                "mysql:host=" . $this->host .
                ";port=" . $this->port .
                ";dbname=" . $this->dbname .
                ";charset=utf8mb4",
                $this->username,
                $this->password
            );

            $this->conn->setAttribute(
                PDO::ATTR_ERRMODE,
                PDO::ERRMODE_EXCEPTION
            );
        } catch (PDOException $e) {
            error_log('[GudangSembako] Koneksi database gagal: ' . $e->getMessage());
            http_response_code(500);
            die('Layanan sedang tidak tersedia. Silakan coba beberapa saat lagi.');
        }
    }

    // Getter: cara resmi (public) membaca $conn yang protected
    public function getConnection()
    {
        return $this->conn;
    }
}

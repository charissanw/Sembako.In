<?php

require_once __DIR__ . '/../config/database.php';

/**
 * Class induk untuk semua model yang memakai database (Inheritance).
 * Koneksi dibuat satu kali di sini, jadi class turunan tidak perlu
 * mengulang kode yang sama.
 */
/**
 * OOP — Class BaseModel (Parent / Superclass)
 * - Abstraction: abstract class, tidak bisa di-new langsung, hanya diturunkan
 * - Inheritance: induk dari semua model (User, Barang, Pesanan, dst.)
 * - Dependency: memakai class Database untuk membuat koneksi
 */
abstract class BaseModel {
    // Encapsulation (protected): bisa diakses class ini dan class turunannya saja
    protected $conn;

    // Constructor: otomatis jalan saat objek dibuat, diwariskan ke semua model
    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    // OOP — Encapsulation (protected) + Inheritance: dipakai semua model turunan lewat $this->logError($e)
    // Mencatat detail error ke log server, lalu mengembalikan pesan umum untuk pengguna.
    // Detail teknis (SQL, nama tabel) tidak boleh tampil di layar (debug mode nonaktif).
    protected function logError(Throwable $e) {
        error_log('[GudangSembako] ' . get_class($this) . ': ' . $e->getMessage());
        return 'terjadi kesalahan pada sistem, silakan coba lagi.';
    }
}

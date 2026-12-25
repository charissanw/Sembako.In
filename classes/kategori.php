<?php

require_once __DIR__ . '/basemodel.php';

require_once __DIR__ . '/../config/database.php';

/**
 * OOP — Class Kategori (Model)
 * - Class & Object: dipakai lewat objek, mis. new Kategori()
 * - Inheritance (Pewarisan): extends BaseModel, mewarisi $conn dan __construct()
 * - Encapsulation: atribut $table private, data diakses lewat method public
 */
class Kategori extends BaseModel {
    // Encapsulation: atribut private, hanya bisa dipakai di dalam class ini
    private $table = "kategori";

    public function getAll() {
        $sql = "SELECT id_kategori, nama_kategori FROM {$this->table} ORDER BY id_kategori DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create($data) {
        $nama = trim($data['nama_kategori'] ?? '');

        if ($nama === '') {
            return [
                'success' => false,
                'message' => 'Nama kategori wajib diisi.'
            ];
        }

        try {
            $sql = "INSERT INTO {$this->table} (nama_kategori) VALUES (:nama_kategori)";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([
                ':nama_kategori' => $nama
            ]);

            return [
                'success' => true,
                'message' => 'Kategori berhasil ditambahkan.'
            ];
        } catch (PDOException $e) {
            return [
                'success' => false,
                'message' => 'Gagal menambah kategori: ' . $this->logError($e)
            ];
        }
    }

    public function update($data) {
        $id   = $data['id_kategori'] ?? null;
        $nama = trim($data['nama_kategori'] ?? '');

        if (empty($id) || $nama === '') {
            return [
                'success' => false,
                'message' => 'ID dan nama kategori wajib diisi.'
            ];
        }

        try {
            $sql = "UPDATE {$this->table} SET nama_kategori = :nama_kategori WHERE id_kategori = :id_kategori";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([
                ':nama_kategori' => $nama,
                ':id_kategori'   => $id
            ]);

            return [
                'success' => true,
                'message' => 'Kategori berhasil diperbarui.'
            ];
        } catch (PDOException $e) {
            return [
                'success' => false,
                'message' => 'Gagal memperbarui kategori: ' . $this->logError($e)
            ];
        }
    }

    public function delete($id_kategori) {
        if (empty($id_kategori)) {
            return [
                'success' => false,
                'message' => 'ID kategori tidak valid.'
            ];
        }

        try {
            $sql = "DELETE FROM {$this->table} WHERE id_kategori = :id";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([
                ':id' => $id_kategori
            ]);

            return [
                'success' => true,
                'message' => 'Kategori berhasil dihapus.'
            ];
        } catch (PDOException $e) {
            return [
                'success' => false,
                'message' => 'Gagal menghapus kategori: ' . $this->logError($e)
            ];
        }
    }
}
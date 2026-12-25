<?php

require_once __DIR__ . '/basemodel.php';

require_once __DIR__ . '/../config/database.php';

/**
 * OOP — Class Pelanggan (Model)
 * - Class & Object: dipakai lewat objek, mis. new Pelanggan()
 * - Inheritance (Pewarisan): extends BaseModel, mewarisi $conn dan __construct()
 * - Encapsulation: atribut $table private, data diakses lewat method public
 */
class Pelanggan extends BaseModel {
    // Encapsulation: atribut private, hanya bisa dipakai di dalam class ini
    private $table = "pelanggan";

    /**
     * @return array
     */
    public function getAll() {
        $sql = "SELECT id_pelanggan, nama_pelanggan, no_telp, alamat FROM {$this->table} ORDER BY id_pelanggan DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id_pelanggan) {
        $sql = "SELECT id_pelanggan, nama_pelanggan, no_telp, alamat FROM {$this->table} WHERE id_pelanggan = :id_pelanggan";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':id_pelanggan' => $id_pelanggan]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($data) {
        $nama   = trim($data['nama_pelanggan'] ?? '');
        $telp   = trim($data['no_telp'] ?? '');
        $alamat = trim($data['alamat'] ?? '');

        if ($nama === '') {
            return [
                'success' => false,
                'message' => 'Nama pelanggan wajib diisi.'
            ];
        }

        try {
            $sql = "INSERT INTO {$this->table} (nama_pelanggan, no_telp, alamat)
                    VALUES (:nama_pelanggan, :no_telp, :alamat)";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([
                ':nama_pelanggan' => $nama,
                ':no_telp'        => $telp,
                ':alamat'         => $alamat
            ]);

            return [
                'success' => true,
                'message' => 'Pelanggan berhasil ditambahkan.'
            ];
        } catch (PDOException $e) {
            return [
                'success' => false,
                'message' => 'Gagal menambah pelanggan: ' . $this->logError($e)
            ];
        }
    }

    public function update($data) {
        $id     = (int) ($data['id_pelanggan'] ?? 0);
        $nama   = trim($data['nama_pelanggan'] ?? '');
        $telp   = trim($data['no_telp'] ?? '');
        $alamat = trim($data['alamat'] ?? '');

        if ($id <= 0 || $nama === '') {
            return [
                'success' => false,
                'message' => 'ID dan nama pelanggan wajib diisi.'
            ];
        }

        try {
            $sql = "UPDATE {$this->table}
                    SET nama_pelanggan = :nama_pelanggan, no_telp = :no_telp, alamat = :alamat
                    WHERE id_pelanggan = :id_pelanggan";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([
                ':nama_pelanggan' => $nama,
                ':no_telp'        => $telp,
                ':alamat'         => $alamat,
                ':id_pelanggan'   => $id
            ]);

            return [
                'success' => true,
                'message' => 'Pelanggan berhasil diperbarui.'
            ];
        } catch (PDOException $e) {
            return [
                'success' => false,
                'message' => 'Gagal memperbarui pelanggan: ' . $this->logError($e)
            ];
        }
    }

    public function delete($id_pelanggan) {
        if (empty($id_pelanggan)) {
            return [
                'success' => false,
                'message' => 'ID pelanggan tidak valid.'
            ];
        }

        try {
            $sql = "DELETE FROM {$this->table} WHERE id_pelanggan = :id";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([
                ':id' => $id_pelanggan
            ]);

            return [
                'success' => true,
                'message' => 'Pelanggan berhasil dihapus.'
            ];
        } catch (PDOException $e) {
            return [
                'success' => false,
                'message' => 'Gagal menghapus pelanggan: ' . $this->logError($e)
            ];
        }
    }
}
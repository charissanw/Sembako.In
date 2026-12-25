<?php

require_once __DIR__ . '/basemodel.php';

require_once __DIR__ . '/../config/database.php';

/**
 * OOP — Class Supplier (Model)
 * - Class & Object: dipakai lewat objek, mis. new Supplier()
 * - Inheritance (Pewarisan): extends BaseModel, mewarisi $conn dan __construct()
 * - Encapsulation: atribut $table private, data diakses lewat method public
 */
class Supplier extends BaseModel {
    // Encapsulation: atribut private, hanya bisa dipakai di dalam class ini
    private $table = "supplier";

    /**
     * @return array
     */
    public function getAll() {
        $sql = "SELECT id_supplier, nama_supplier, no_telp, alamat FROM {$this->table} ORDER BY id_supplier DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create($data) {
        $nama   = trim($data['nama_supplier'] ?? '');
        $telp   = trim($data['no_telp'] ?? '');
        $alamat = trim($data['alamat'] ?? '');

        if ($nama === '') {
            return [
                'success' => false,
                'message' => 'Nama supplier wajib diisi.'
            ];
        }

        try {
            $sql = "INSERT INTO {$this->table} (nama_supplier, no_telp, alamat) VALUES (:nama_supplier, :no_telp, :alamat)";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([
                ':nama_supplier' => $nama,
                ':no_telp'       => $telp,
                ':alamat'        => $alamat
            ]);

            return [
                'success' => true,
                'message' => 'Supplier berhasil ditambahkan.'
            ];
        } catch (PDOException $e) {
            return [
                'success' => false,
                'message' => 'Gagal menambah supplier: ' . $this->logError($e)
            ];
        }
    }

    public function update($data) {
        $id     = $data['id_supplier'] ?? null;
        $nama   = trim($data['nama_supplier'] ?? '');
        $telp   = trim($data['no_telp'] ?? '');
        $alamat = trim($data['alamat'] ?? '');

        if (empty($id) || $nama === '') {
            return [
                'success' => false,
                'message' => 'ID dan nama supplier wajib diisi.'
            ];
        }

        try {
            $sql = "UPDATE {$this->table} SET nama_supplier = :nama_supplier, no_telp = :no_telp, alamat = :alamat WHERE id_supplier = :id_supplier";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([
                ':nama_supplier' => $nama,
                ':no_telp'       => $telp,
                ':alamat'        => $alamat,
                ':id_supplier'   => $id
            ]);

            return [
                'success' => true,
                'message' => 'Supplier berhasil diperbarui.'
            ];
        } catch (PDOException $e) {
            return [
                'success' => false,
                'message' => 'Gagal memperbarui supplier: ' . $this->logError($e)
            ];
        }
    }

    public function delete($id_supplier) {
        if (empty($id_supplier)) {
            return [
                'success' => false,
                'message' => 'ID supplier tidak valid.'
            ];
        }

        try {
            $sql = "DELETE FROM {$this->table} WHERE id_supplier = :id";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([
                ':id' => $id_supplier
            ]);

            return [
                'success' => true,
                'message' => 'Supplier berhasil dihapus.'
            ];
        } catch (PDOException $e) {
            return [
                'success' => false,
                'message' => 'Gagal menghapus supplier: ' . $this->logError($e)
            ];
        }
    }
}
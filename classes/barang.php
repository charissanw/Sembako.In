<?php

require_once __DIR__ . '/basemodel.php';

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../helpers/upload.php';

/**
 * OOP — Class Barang (Model)
 * - Class & Object: dipakai lewat objek, mis. new Barang()
 * - Inheritance (Pewarisan): extends BaseModel, mewarisi $conn dan __construct()
 * - Encapsulation: atribut $table private, data diakses lewat method public
 */
class Barang extends BaseModel {
    // Encapsulation: atribut private, hanya bisa dipakai di dalam class ini
    private $table = "barang";

    /**
     * @return array
     */
    public function getAll() {
        $sql = "SELECT b.id_barang, b.id_kategori, b.id_supplier, b.nama_barang, b.foto, b.satuan, b.stok, b.harga_beli, b.harga_jual,
                       k.nama_kategori, s.nama_supplier
                FROM {$this->table} b
                LEFT JOIN kategori k ON b.id_kategori = k.id_kategori
                LEFT JOIN supplier s ON b.id_supplier = s.id_supplier
                ORDER BY b.id_barang DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id_barang) {
        $sql = "SELECT b.id_barang, b.id_kategori, b.id_supplier, b.nama_barang, b.foto, b.satuan, b.stok, b.harga_beli, b.harga_jual,
                       k.nama_kategori, s.nama_supplier
                FROM {$this->table} b
                LEFT JOIN kategori k ON b.id_kategori = k.id_kategori
                LEFT JOIN supplier s ON b.id_supplier = s.id_supplier
                WHERE b.id_barang = :id_barang";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':id_barang' => $id_barang]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($data) {
        $id_kategori = (int) ($data['id_kategori'] ?? 0);
        $id_supplier = (int) ($data['id_supplier'] ?? 0);
        $nama        = trim($data['nama_barang'] ?? '');
        $satuan      = trim($data['satuan'] ?? '');
        $stok        = (int) ($data['stok'] ?? 0);
        $harga_beli  = (float) ($data['harga_beli'] ?? 0);
        $harga_jual  = (float) ($data['harga_jual'] ?? 0);

        if ($nama === '' || $satuan === '' || $id_kategori <= 0 || $id_supplier <= 0) {
            return [
                'success' => false,
                'message' => 'Nama barang, kategori, supplier, dan satuan wajib diisi.'
            ];
        }

        $up = foto_simpan($data['_files']['foto'] ?? null);
        if (!$up['ok']) {
            return ['success' => false, 'message' => $up['message']];
        }

        try {
            $sql = "INSERT INTO {$this->table} (id_kategori, id_supplier, nama_barang, foto, satuan, stok, harga_beli, harga_jual)
                    VALUES (:id_kategori, :id_supplier, :nama_barang, :foto, :satuan, :stok, :harga_beli, :harga_jual)";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([
                ':id_kategori' => $id_kategori,
                ':id_supplier' => $id_supplier,
                ':nama_barang' => $nama,
                ':foto'        => $up['nama'],
                ':satuan'      => $satuan,
                ':stok'        => $stok,
                ':harga_beli'  => $harga_beli,
                ':harga_jual'  => $harga_jual
            ]);

            return [
                'success' => true,
                'message' => 'Barang berhasil ditambahkan.'
            ];
        } catch (PDOException $e) {
            if ($up['nama']) {
                foto_hapus($up['nama']);
            }
            return [
                'success' => false,
                'message' => 'Gagal menambah barang: ' . $this->logError($e)
            ];
        }
    }

    public function update($data) {
        $id_barang   = (int) ($data['id_barang'] ?? 0);
        $id_kategori = (int) ($data['id_kategori'] ?? 0);
        $id_supplier = (int) ($data['id_supplier'] ?? 0);
        $nama        = trim($data['nama_barang'] ?? '');
        $satuan      = trim($data['satuan'] ?? '');
        $stok        = (int) ($data['stok'] ?? 0);
        $harga_beli  = (float) ($data['harga_beli'] ?? 0);
        $harga_jual  = (float) ($data['harga_jual'] ?? 0);

        if ($id_barang <= 0 || $nama === '' || $satuan === '' || $id_kategori <= 0 || $id_supplier <= 0) {
            return [
                'success' => false,
                'message' => 'Data barang tidak lengkap untuk diperbarui.'
            ];
        }

        $lama = $this->getById($id_barang);
        if (!$lama) {
            return ['success' => false, 'message' => 'Barang tidak ditemukan.'];
        }

        $up = foto_simpan($data['_files']['foto'] ?? null);
        if (!$up['ok']) {
            return ['success' => false, 'message' => $up['message']];
        }
        $foto = $up['nama'] ?? $lama['foto'];

        try {
            $sql = "UPDATE {$this->table}
                    SET id_kategori = :id_kategori,
                        foto        = :foto,
                        id_supplier = :id_supplier,
                        nama_barang = :nama_barang,
                        satuan      = :satuan,
                        stok        = :stok,
                        harga_beli  = :harga_beli,
                        harga_jual  = :harga_jual
                    WHERE id_barang = :id_barang";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([
                ':id_kategori' => $id_kategori,
                ':id_supplier' => $id_supplier,
                ':nama_barang' => $nama,
                ':foto'        => $foto,
                ':satuan'      => $satuan,
                ':stok'        => $stok,
                ':harga_beli'  => $harga_beli,
                ':harga_jual'  => $harga_jual,
                ':id_barang'   => $id_barang
            ]);

            if ($up['nama'] && $lama['foto']) {
                foto_hapus($lama['foto']);
            }

            return [
                'success' => true,
                'message' => 'Barang berhasil diperbarui.'
            ];
        } catch (PDOException $e) {
            if ($up['nama']) {
                foto_hapus($up['nama']);
            }
            return [
                'success' => false,
                'message' => 'Gagal memperbarui barang: ' . $this->logError($e)
            ];
        }
    }

    public function delete($id_barang) {
        if (empty($id_barang)) {
            return [
                'success' => false,
                'message' => 'ID barang tidak valid.'
            ];
        }

        try {
            $lama = $this->getById($id_barang);

            $sql = "DELETE FROM {$this->table} WHERE id_barang = :id";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([
                ':id' => $id_barang
            ]);

            if ($lama && $lama['foto']) {
                foto_hapus($lama['foto']);
            }

            return [
                'success' => true,
                'message' => 'Barang berhasil dihapus.'
            ];
        } catch (PDOException $e) {
            return [
                'success' => false,
                'message' => 'Gagal menghapus barang: ' . $this->logError($e)
            ];
        }
    }
}
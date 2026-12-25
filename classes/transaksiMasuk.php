<?php

require_once __DIR__ . '/basemodel.php';

require_once __DIR__ . '/../config/database.php';

/**
 * OOP — Class TransaksiMasuk (Model)
 * - Class & Object: dipakai lewat objek, mis. new TransaksiMasuk()
 * - Inheritance (Pewarisan): extends BaseModel, mewarisi $conn dan __construct()
 * - Encapsulation: atribut $table private, data diakses lewat method public
 */
class TransaksiMasuk extends BaseModel {
    // Encapsulation: atribut private, hanya bisa dipakai di dalam class ini
    private $table = "transaksi_masuk";

    /**
     * @return array
     */
    public function getAll() {
        $sql = "SELECT tm.id_masuk, tm.id_barang, tm.id_supplier, tm.jumlah, tm.tanggal_masuk, tm.keterangan,
                       b.nama_barang, b.satuan, s.nama_supplier
                FROM {$this->table} tm
                LEFT JOIN barang b ON tm.id_barang = b.id_barang
                LEFT JOIN supplier s ON tm.id_supplier = s.id_supplier
                ORDER BY tm.id_masuk DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create($data) {
        $id_barang   = (int) ($data['id_barang'] ?? 0);
        $id_supplier = (int) ($data['id_supplier'] ?? 0);
        $jumlah      = (int) ($data['jumlah'] ?? 0);
        $tanggal     = trim($data['tanggal_masuk'] ?? '');
        $keterangan  = trim($data['keterangan'] ?? '');

        if ($tanggal === '') {
            $tanggal = date('Y-m-d');
        }

        if ($id_barang <= 0 || $id_supplier <= 0 || $jumlah <= 0) {
            return [
                'success' => false,
                'message' => 'Barang, supplier, dan jumlah masuk wajib diisi dengan benar.'
            ];
        }

        try {
            $this->conn->beginTransaction();

            $sql = "INSERT INTO {$this->table} (id_barang, id_supplier, jumlah, tanggal_masuk, keterangan)
                    VALUES (:id_barang, :id_supplier, :jumlah, :tanggal_masuk, :keterangan)";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([
                ':id_barang'     => $id_barang,
                ':id_supplier'   => $id_supplier,
                ':jumlah'        => $jumlah,
                ':tanggal_masuk' => $tanggal,
                ':keterangan'    => $keterangan
            ]);

            $stmtStok = $this->conn->prepare("UPDATE barang SET stok = stok + :jumlah WHERE id_barang = :id_barang");
            $stmtStok->execute([
                ':jumlah'    => $jumlah,
                ':id_barang' => $id_barang
            ]);

            $this->conn->commit();

            return [
                'success' => true,
                'message' => 'Transaksi masuk berhasil dicatat dan stok bertambah.'
            ];
        } catch (PDOException $e) {
            if ($this->conn->inTransaction()) {
                $this->conn->rollBack();
            }
            return [
                'success' => false,
                'message' => 'Gagal mencatat transaksi masuk: ' . $this->logError($e)
            ];
        }
    }

    public function delete($id_masuk) {
        $id_masuk = (int) $id_masuk;
        if ($id_masuk <= 0) {
            return [
                'success' => false,
                'message' => 'ID transaksi masuk tidak valid.'
            ];
        }

        try {
            $this->conn->beginTransaction();

            $stmtCek = $this->conn->prepare("SELECT id_barang, jumlah FROM {$this->table} WHERE id_masuk = :id");
            $stmtCek->execute([':id' => $id_masuk]);
            $transaksi = $stmtCek->fetch(PDO::FETCH_ASSOC);

            if (!$transaksi) {
                $this->conn->rollBack();
                return [
                    'success' => false,
                    'message' => 'Data transaksi masuk tidak ditemukan.'
                ];
            }

            $stmtDel = $this->conn->prepare("DELETE FROM {$this->table} WHERE id_masuk = :id");
            $stmtDel->execute([':id' => $id_masuk]);

            $stmtStok = $this->conn->prepare("UPDATE barang SET stok = GREATEST(0, stok - :jumlah) WHERE id_barang = :id_barang");
            $stmtStok->execute([
                ':jumlah'    => $transaksi['jumlah'],
                ':id_barang' => $transaksi['id_barang']
            ]);

            $this->conn->commit();

            return [
                'success' => true,
                'message' => 'Transaksi masuk dihapus dan stok disesuaikan kembali.'
            ];
        } catch (PDOException $e) {
            if ($this->conn->inTransaction()) {
                $this->conn->rollBack();
            }
            return [
                'success' => false,
                'message' => 'Gagal menghapus transaksi masuk: ' . $this->logError($e)
            ];
        }
    }
}
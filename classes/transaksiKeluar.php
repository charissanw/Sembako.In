<?php

require_once __DIR__ . '/basemodel.php';

require_once __DIR__ . '/../config/database.php';

/**
 * OOP — Class TransaksiKeluar (Model)
 * - Class & Object: dipakai lewat objek, mis. new TransaksiKeluar()
 * - Inheritance (Pewarisan): extends BaseModel, mewarisi $conn dan __construct()
 * - Encapsulation: atribut $table private, data diakses lewat method public
 */
class TransaksiKeluar extends BaseModel {
    // Encapsulation: atribut private, hanya bisa dipakai di dalam class ini
    private $table = "transaksi_keluar";

    /**
     * @return array
     */
    public function getAll() {
        $sql = "SELECT tk.id_keluar, tk.id_barang, tk.id_pelanggan, tk.jumlah, tk.tanggal_keluar, tk.keterangan,
                       b.nama_barang, b.satuan, pl.nama_pelanggan
                FROM {$this->table} tk
                LEFT JOIN barang b ON tk.id_barang = b.id_barang
                LEFT JOIN pelanggan pl ON tk.id_pelanggan = pl.id_pelanggan
                ORDER BY tk.id_keluar DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create($data) {
        $id_barang    = (int) ($data['id_barang'] ?? 0);
        $id_pelanggan = !empty($data['id_pelanggan']) ? (int) $data['id_pelanggan'] : null;
        $jumlah       = (int) ($data['jumlah'] ?? 0);
        $tanggal      = trim($data['tanggal_keluar'] ?? '');
        $keterangan   = trim($data['keterangan'] ?? '');

        if ($tanggal === '') {
            $tanggal = date('Y-m-d');
        }

        if ($id_barang <= 0 || $jumlah <= 0) {
            return [
                'success' => false,
                'message' => 'Barang dan jumlah keluar wajib diisi dengan benar.'
            ];
        }

        try {
            $this->conn->beginTransaction();

            $stmtCek = $this->conn->prepare("SELECT stok, nama_barang FROM barang WHERE id_barang = :id_barang FOR UPDATE");
            $stmtCek->execute([':id_barang' => $id_barang]);
            $barang = $stmtCek->fetch(PDO::FETCH_ASSOC);

            if (!$barang) {
                $this->conn->rollBack();
                return [
                    'success' => false,
                    'message' => 'Data barang tidak ditemukan.'
                ];
            }

            if ((int) $barang['stok'] < $jumlah) {
                $this->conn->rollBack();
                return [
                    'success' => false,
                    'message' => 'Stok ' . $barang['nama_barang'] . ' tidak mencukupi (sisa stok: ' . $barang['stok'] . ').'
                ];
            }

            $sql = "INSERT INTO {$this->table} (id_barang, id_pelanggan, jumlah, tanggal_keluar, keterangan)
                    VALUES (:id_barang, :id_pelanggan, :jumlah, :tanggal_keluar, :keterangan)";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([
                ':id_barang'      => $id_barang,
                ':id_pelanggan'   => $id_pelanggan,
                ':jumlah'         => $jumlah,
                ':tanggal_keluar' => $tanggal,
                ':keterangan'     => $keterangan
            ]);

            $stmtStok = $this->conn->prepare("UPDATE barang SET stok = stok - :jumlah WHERE id_barang = :id_barang");
            $stmtStok->execute([
                ':jumlah'    => $jumlah,
                ':id_barang' => $id_barang
            ]);

            $this->conn->commit();

            return [
                'success' => true,
                'message' => 'Transaksi keluar berhasil dicatat dan stok berkurang.'
            ];
        } catch (PDOException $e) {
            if ($this->conn->inTransaction()) {
                $this->conn->rollBack();
            }
            return [
                'success' => false,
                'message' => 'Gagal mencatat transaksi keluar: ' . $this->logError($e)
            ];
        }
    }

    public function delete($id_keluar) {
        $id_keluar = (int) $id_keluar;
        if ($id_keluar <= 0) {
            return [
                'success' => false,
                'message' => 'ID transaksi keluar tidak valid.'
            ];
        }

        try {
            $this->conn->beginTransaction();

            $stmtCek = $this->conn->prepare("SELECT id_barang, jumlah FROM {$this->table} WHERE id_keluar = :id");
            $stmtCek->execute([':id' => $id_keluar]);
            $transaksi = $stmtCek->fetch(PDO::FETCH_ASSOC);

            if (!$transaksi) {
                $this->conn->rollBack();
                return [
                    'success' => false,
                    'message' => 'Data transaksi keluar tidak ditemukan.'
                ];
            }

            $stmtDel = $this->conn->prepare("DELETE FROM {$this->table} WHERE id_keluar = :id");
            $stmtDel->execute([':id' => $id_keluar]);

            $stmtStok = $this->conn->prepare("UPDATE barang SET stok = stok + :jumlah WHERE id_barang = :id_barang");
            $stmtStok->execute([
                ':jumlah'    => $transaksi['jumlah'],
                ':id_barang' => $transaksi['id_barang']
            ]);

            $this->conn->commit();

            return [
                'success' => true,
                'message' => 'Transaksi keluar dihapus dan stok dikembalikan.'
            ];
        } catch (PDOException $e) {
            if ($this->conn->inTransaction()) {
                $this->conn->rollBack();
            }
            return [
                'success' => false,
                'message' => 'Gagal menghapus transaksi keluar: ' . $this->logError($e)
            ];
        }
    }
}
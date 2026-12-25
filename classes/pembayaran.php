<?php

require_once __DIR__ . '/basemodel.php';
require_once __DIR__ . '/../helpers/upload.php';

class Pembayaran extends BaseModel {
    private $table = 'pembayaran';

    public function getByKode($kode, $id_pelanggan) {
        $sql = "SELECT byr.*, MAX(p.status) AS status_pesanan, MAX(p.status_kirim) AS status_kirim,
                       MAX(p.notifikasi_pengantaran) AS notifikasi_pengantaran,
                       MAX(p.nama_penerima) AS nama_penerima, MAX(p.no_telp_penerima) AS no_telp_penerima,
                       MAX(p.alamat_pengiriman) AS alamat_pengiriman,
                       GROUP_CONCAT(b.nama_barang SEPARATOR ', ') AS barang,
                       SUM(p.jumlah) AS jumlah
                FROM {$this->table} byr
                JOIN pesanan p ON p.kode_pesanan = byr.kode_pesanan
                LEFT JOIN barang b ON b.id_barang = p.id_barang
                WHERE byr.kode_pesanan = :kode AND byr.id_pelanggan = :id_pelanggan
                GROUP BY byr.id_pembayaran";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([
            ':kode' => $kode,
            ':id_pelanggan' => (int) $id_pelanggan,
        ]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function getTerakhir($id_pelanggan) {
        $stmt = $this->conn->prepare(
            "SELECT kode_pesanan FROM {$this->table}
             WHERE id_pelanggan = :id ORDER BY id_pembayaran DESC LIMIT 1"
        );
        $stmt->execute([':id' => (int) $id_pelanggan]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function getByPesanan($id_pesanan) {
        $stmt = $this->conn->prepare("SELECT * FROM {$this->table} WHERE id_pesanan = :id");
        $stmt->execute([':id' => (int) $id_pesanan]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function getAll() {
        $sql = "SELECT byr.*, MAX(p.status) AS status_pesanan, MAX(p.status_kirim) AS status_kirim,
                       MAX(p.notifikasi_pengantaran) AS notifikasi_pengantaran,
                       GROUP_CONCAT(b.nama_barang SEPARATOR ', ') AS barang,
                       SUM(p.jumlah) AS jumlah, MIN(p.tanggal_pesanan) AS tanggal_pesanan
                FROM {$this->table} byr
                JOIN pesanan p ON p.kode_pesanan = byr.kode_pesanan
                LEFT JOIN barang b ON b.id_barang = p.id_barang
                GROUP BY byr.id_pembayaran
                ORDER BY byr.dibuat_pada DESC, byr.id_pembayaran DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function buat($data) {
        $sql = "INSERT INTO {$this->table}
                (id_pesanan, kode_pesanan, id_pelanggan, nama_pelanggan, no_telp, alamat,
                 total_transfer, nama_bank, no_rekening, atas_nama, metode)
                VALUES
                (:id_pesanan, :kode_pesanan, :id_pelanggan, :nama_pelanggan, :no_telp, :alamat,
                 :total_transfer, :nama_bank, :no_rekening, :atas_nama, :metode)";
        try {
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([
                ':id_pesanan'    => (int) $data['id_pesanan'],
                ':kode_pesanan'  => $data['kode_pesanan'],
                ':id_pelanggan'  => (int) $data['id_pelanggan'],
                ':nama_pelanggan'=> $data['nama_pelanggan'],
                ':no_telp'       => $data['no_telp'],
                ':alamat'        => $data['alamat'],
                ':total_transfer'=> (float) $data['total_transfer'],
                ':nama_bank'     => $data['nama_bank'],
                ':no_rekening'   => $data['no_rekening'],
                ':atas_nama'     => $data['atas_nama'],
                ':metode'        => $data['metode'] ?? 'transfer',
            ]);
            return ['success' => true, 'message' => 'Data pembayaran dibuat.'];
        } catch (Throwable $e) {
            return ['success' => false, 'message' => 'Gagal membuat data pembayaran: ' . $this->logError($e)];
        }
    }

    public function kirimBukti($kode, $id_pelanggan, $foto) {
        try {
            $stmtCek = $this->conn->prepare(
                "SELECT foto_bukti FROM {$this->table} WHERE kode_pesanan = :kode AND id_pelanggan = :id"
            );
            $stmtCek->execute([':kode' => $kode, ':id' => (int) $id_pelanggan]);
            $lama = $stmtCek->fetch(PDO::FETCH_ASSOC);
            if (!$lama) {
                return ['success' => false, 'message' => 'Data pembayaran tidak ditemukan.'];
            }

            $sql = "UPDATE {$this->table}
                    SET foto_bukti = :foto, tanggal_bayar = NOW(), status = 'Menunggu', catatan_admin = NULL
                    WHERE kode_pesanan = :kode AND id_pelanggan = :id";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([
                ':foto' => $foto,
                ':kode' => $kode,
                ':id' => (int) $id_pelanggan,
            ]);
            $this->conn->prepare("UPDATE pesanan SET status = 'Diproses' WHERE kode_pesanan = :kode")
                ->execute([':kode' => $kode]);

            if (!empty($lama['foto_bukti']) && $lama['foto_bukti'] !== $foto) {
                bukti_hapus($lama['foto_bukti']);
            }
            return ['success' => true, 'message' => 'Bukti transfer terkirim. Pesanan sedang diverifikasi.'];
        } catch (Throwable $e) {
            return ['success' => false, 'message' => 'Gagal mengirim bukti: ' . $this->logError($e)];
        }
    }

    public function verifikasi($id_pembayaran, $status, $catatan = '') {
        if (!in_array($status, ['Diverifikasi', 'Ditolak', 'Menunggu'], true)) {
            return ['success' => false, 'message' => 'Status tidak valid.'];
        }
        try {
            $this->conn->beginTransaction();
            $stmt = $this->conn->prepare("SELECT kode_pesanan FROM {$this->table} WHERE id_pembayaran = :id FOR UPDATE");
            $stmt->execute([':id' => (int) $id_pembayaran]);
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            if (!$row) {
                $this->conn->rollBack();
                return ['success' => false, 'message' => 'Pembayaran tidak ditemukan.'];
            }
            $upd = $this->conn->prepare(
                "UPDATE {$this->table} SET status = :status, catatan_admin = :catatan WHERE id_pembayaran = :id"
            );
            $upd->execute([
                ':status' => $status,
                ':catatan' => trim($catatan),
                ':id' => (int) $id_pembayaran,
            ]);
            $statusPesanan = $status === 'Diverifikasi' ? 'Diproses' : 'Pending';
            $this->conn->prepare("UPDATE pesanan SET status = :status WHERE kode_pesanan = :kode")
                ->execute([':status' => $statusPesanan, ':kode' => $row['kode_pesanan']]);
            $this->conn->commit();
            return ['success' => true, 'message' => 'Status pembayaran diperbarui.'];
        } catch (Throwable $e) {
            if ($this->conn->inTransaction()) {
                $this->conn->rollBack();
            }
            return ['success' => false, 'message' => 'Gagal memperbarui pembayaran: ' . $this->logError($e)];
        }
    }
}

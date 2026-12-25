<?php

require_once __DIR__ . '/basemodel.php';

require_once __DIR__ . '/../config/database.php';

/**
 * OOP — Class Laporan (Model)
 * - Class & Object: dipakai lewat objek, mis. new Laporan()
 * - Inheritance (Pewarisan): extends BaseModel, mewarisi $conn dan __construct()
 * - Encapsulation: atribut $table private, data diakses lewat method public
 */
class Laporan extends BaseModel {

    /**
     * @return array
     */
    public function getRingkasan() {
        $stmtBarang = $this->conn->prepare("
            SELECT COUNT(*) AS total_jenis_barang,
                   COALESCE(SUM(stok), 0) AS total_stok_fisik,
                   COALESCE(SUM(stok * harga_beli), 0) AS total_nilai_aset
            FROM barang
        ");
        $stmtBarang->execute();
        $ringkasanBarang = $stmtBarang->fetch(PDO::FETCH_ASSOC);

        $stmtPesanan = $this->conn->prepare("
            SELECT COUNT(*) AS total_pesanan,
                   COALESCE(SUM(CASE WHEN status = 'Selesai' THEN total_harga ELSE 0 END), 0) AS total_pendapatan
            FROM pesanan
        ");
        $stmtPesanan->execute();
        $ringkasanPesanan = $stmtPesanan->fetch(PDO::FETCH_ASSOC);

        return array_merge($ringkasanBarang, $ringkasanPesanan);
    }

    /**
     * @return array
     */
    public function getLaporanStok($id_kategori = null, $stok_menipis = false) {
        $sql = "SELECT b.id_barang, b.nama_barang, k.nama_kategori, s.nama_supplier,
                       b.satuan, b.stok, b.harga_beli, b.harga_jual,
                       (b.stok * b.harga_beli) AS total_nilai_aset
                FROM barang b
                LEFT JOIN kategori k ON b.id_kategori = k.id_kategori
                LEFT JOIN supplier s ON b.id_supplier = s.id_supplier
                WHERE 1=1";
        $params = [];

        if (!empty($id_kategori)) {
            $sql .= " AND b.id_kategori = :id_kategori";
            $params[':id_kategori'] = (int) $id_kategori;
        }

        if ($stok_menipis) {
            $sql .= " AND b.stok <= 10";
        }

        $sql .= " ORDER BY b.nama_barang ASC";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * @return array
     */
    public function getLaporanPesanan($tgl_awal = null, $tgl_akhir = null, $status = null) {
        $sql = "SELECT p.id_pesanan, p.tanggal_pesanan, pl.nama_pelanggan,
                       b.nama_barang, p.jumlah, b.satuan, p.total_harga, p.status
                FROM pesanan p
                LEFT JOIN pelanggan pl ON p.id_pelanggan = pl.id_pelanggan
                LEFT JOIN barang b ON p.id_barang = b.id_barang
                WHERE 1=1";
        $params = [];

        if (!empty($tgl_awal) && !empty($tgl_akhir)) {
            $sql .= " AND p.tanggal_pesanan BETWEEN :tgl_awal AND :tgl_akhir";
            $params[':tgl_awal']  = $tgl_awal;
            $params[':tgl_akhir'] = $tgl_akhir;
        }

        if (!empty($status)) {
            $sql .= " AND p.status = :status";
            $params[':status'] = $status;
        }

        $sql .= " ORDER BY p.tanggal_pesanan DESC, p.id_pesanan DESC";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
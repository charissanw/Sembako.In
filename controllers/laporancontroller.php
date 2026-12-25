<?php

require_once __DIR__ . '/../classes/laporan.php';

/**
 * OOP — Class laporancontroller (Controller)
 * - Class & Object: dipanggil dari halaman dengan new laporancontroller()
 * - Composition / Association (has-a): memiliki objek Laporan
 * - Encapsulation: atribut model bersifat private
 * - Tidak ada inheritance (tidak extends), hanya meneruskan perintah ke model
 */
class laporancontroller {
    // Encapsulation: atribut private berisi objek model
    private $laporan;

    // Constructor: membuat objek model saat controller dibuat
    public function __construct() {
        $this->laporan = new Laporan();
    }

    /**
     * @return array
     */
    public function ringkasan() {
        return $this->laporan->getRingkasan();
    }

    /**
     * @return array
     */
    public function stok($id_kategori = null, $stok_menipis = false) {
        return $this->laporan->getLaporanStok($id_kategori, $stok_menipis);
    }

    /**
     * @return array
     */
    public function pesanan($tgl_awal = null, $tgl_akhir = null, $status = null) {
        return $this->laporan->getLaporanPesanan($tgl_awal, $tgl_akhir, $status);
    }
}
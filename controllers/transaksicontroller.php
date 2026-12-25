<?php

require_once __DIR__ . '/../classes/transaksiMasuk.php';
require_once __DIR__ . '/../classes/transaksiKeluar.php';

/**
 * OOP — Class transaksicontroller (Controller)
 * - Class & Object: dipanggil dari halaman dengan new transaksicontroller()
 * - Composition / Association (has-a): memiliki objek TransaksiKeluar
 * - Encapsulation: atribut model bersifat private
 * - Tidak ada inheritance (tidak extends), hanya meneruskan perintah ke model
 */
class transaksicontroller {
    // Encapsulation: atribut private berisi objek model
    private $masuk;
    // Encapsulation: atribut private berisi objek model
    private $keluar;

    // Constructor: membuat objek model saat controller dibuat
    public function __construct() {
        $this->masuk  = new TransaksiMasuk();
        $this->keluar = new TransaksiKeluar();
    }

    /**
     * @return array
     */
    public function indexMasuk() {
        return $this->masuk->getAll();
    }

    public function createMasuk($data) {
        return $this->masuk->create($data);
    }

    public function destroyMasuk($id_masuk) {
        return $this->masuk->delete($id_masuk);
    }

    /**
     * @return array
     */
    public function indexKeluar() {
        return $this->keluar->getAll();
    }

    public function createKeluar($data) {
        return $this->keluar->create($data);
    }

    public function destroyKeluar($id_keluar) {
        return $this->keluar->delete($id_keluar);
    }
}
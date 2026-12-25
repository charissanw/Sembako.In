<?php

require_once __DIR__ . '/../classes/barang.php';

/**
 * OOP — Class barangcontroller (Controller)
 * - Class & Object: dipanggil dari halaman dengan new barangcontroller()
 * - Composition / Association (has-a): memiliki objek Barang
 * - Encapsulation: atribut model bersifat private
 * - Tidak ada inheritance (tidak extends), hanya meneruskan perintah ke model
 */
class barangcontroller {
    // Encapsulation: atribut private berisi objek model
    private $barang;

    // Constructor: membuat objek model saat controller dibuat
    public function __construct() {
        $this->barang = new Barang();
    }

    /**
     * @return array
     */
    public function index() {
        return $this->barang->getAll();
    }

    public function show($id_barang) {
        return $this->barang->getById($id_barang);
    }

    public function create($data) {
        return $this->barang->create($data);
    }

    public function edit($data) {
        return $this->barang->update($data);
    }

    public function destroy($id_barang) {
        return $this->barang->delete($id_barang);
    }
}
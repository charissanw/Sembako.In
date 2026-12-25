<?php

require_once __DIR__ . '/../classes/pelanggan.php';

/**
 * OOP — Class pelanggancontroller (Controller)
 * - Class & Object: dipanggil dari halaman dengan new pelanggancontroller()
 * - Composition / Association (has-a): memiliki objek Pelanggan
 * - Encapsulation: atribut model bersifat private
 * - Tidak ada inheritance (tidak extends), hanya meneruskan perintah ke model
 */
class pelanggancontroller {
    // Encapsulation: atribut private berisi objek model
    private $pelanggan;

    // Constructor: membuat objek model saat controller dibuat
    public function __construct() {
        $this->pelanggan = new Pelanggan();
    }

    /**
     * @return array
     */
    public function index() {
        return $this->pelanggan->getAll();
    }

    public function show($id_pelanggan) {
        return $this->pelanggan->getById($id_pelanggan);
    }

    public function create($data) {
        return $this->pelanggan->create($data);
    }

    public function edit($data) {
        return $this->pelanggan->update($data);
    }

    public function destroy($id_pelanggan) {
        return $this->pelanggan->delete($id_pelanggan);
    }
}
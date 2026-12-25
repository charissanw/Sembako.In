<?php

require_once __DIR__ . '/../classes/kategori.php';

/**
 * OOP — Class kategoricontroller (Controller)
 * - Class & Object: dipanggil dari halaman dengan new kategoricontroller()
 * - Composition / Association (has-a): memiliki objek Kategori
 * - Encapsulation: atribut model bersifat private
 * - Tidak ada inheritance (tidak extends), hanya meneruskan perintah ke model
 */
class kategoricontroller {
    // Encapsulation: atribut private berisi objek model
    private $kategori;

    // Constructor: membuat objek model saat controller dibuat
    public function __construct() {
        $this->kategori = new Kategori();
    }

    public function index() {
        return $this->kategori->getAll();
    }

    public function create($data) {
        return $this->kategori->create($data);
    }

    public function edit($data) {
        return $this->kategori->update($data);
    }

    public function destroy($id_kategori) {
        return $this->kategori->delete($id_kategori);
    }
}
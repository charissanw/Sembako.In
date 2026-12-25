<?php

require_once __DIR__ . '/../classes/kurir.php';

/**
 * OOP — Class kurircontroller (Controller)
 * - Class & Object: dipanggil dari halaman dengan new kurircontroller()
 * - Composition / Association (has-a): memiliki objek Kurir
 * - Encapsulation: atribut model bersifat private
 * - Tidak ada inheritance (tidak extends), hanya meneruskan perintah ke model
 */
class kurircontroller {
    // Encapsulation: atribut private berisi objek model
    private $kurir;

    // Constructor: membuat objek model saat controller dibuat
    public function __construct() {
        $this->kurir = new Kurir();
    }

    /**
     * @return array
     */
    public function index() {
        return $this->kurir->getAll();
    }

    public function show($id_kurir) {
        return $this->kurir->getById($id_kurir);
    }

    public function byUser($id_user) {
        return $this->kurir->getByUserId($id_user);
    }

    public function create($data) {
        return $this->kurir->create($data);
    }

    public function edit($data) {
        return $this->kurir->update($data);
    }

    public function destroy($id_kurir) {
        return $this->kurir->delete($id_kurir);
    }
}

<?php

require_once __DIR__ . '/../classes/supplier.php';

/**
 * OOP — Class suppliercontroller (Controller)
 * - Class & Object: dipanggil dari halaman dengan new suppliercontroller()
 * - Composition / Association (has-a): memiliki objek Supplier
 * - Encapsulation: atribut model bersifat private
 * - Tidak ada inheritance (tidak extends), hanya meneruskan perintah ke model
 */
class suppliercontroller {
    // Encapsulation: atribut private berisi objek model
    private $supplier;

    // Constructor: membuat objek model saat controller dibuat
    public function __construct() {
        $this->supplier = new Supplier();
    }

    /**
     * @return array
     */
    public function index() {
        return $this->supplier->getAll();
    }

    public function create($data) {
        return $this->supplier->create($data);
    }

    public function edit($data) {
        return $this->supplier->update($data);
    }

    public function destroy($id_supplier) {
        return $this->supplier->delete($id_supplier);
    }
}
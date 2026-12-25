<?php

require_once __DIR__ . '/../classes/pesanan.php';

/**
 * OOP — Class pesanancontroller (Controller)
 * - Class & Object: dipanggil dari halaman dengan new pesanancontroller()
 * - Composition / Association (has-a): memiliki objek Pesanan
 * - Encapsulation: atribut model bersifat private
 * - Tidak ada inheritance (tidak extends), hanya meneruskan perintah ke model
 */
class pesanancontroller {
    // Encapsulation: atribut private berisi objek model
    private $pesanan;

    // Constructor: membuat objek model saat controller dibuat
    public function __construct() {
        $this->pesanan = new Pesanan();
    }

    /**
     * @return array
     */
    public function index() {
        return $this->pesanan->getAll();
    }

    public function milik($id_pelanggan) {
        return $this->pesanan->getByPelanggan($id_pelanggan);
    }

    public function milikKurir($id_kurir) {
        return $this->pesanan->getByKurir($id_kurir);
    }

    public function simpanPenerima($kodePesanan, $nama, $telp, $alamat) {
        return $this->pesanan->simpanPenerima($kodePesanan, $nama, $telp, $alamat);
    }

    public function catatPengantaran($id_pesanan, $catatan) {
        return $this->pesanan->catatPengantaran($id_pesanan, $catatan);
    }

    public function riwayatKeluar($status = '') {
        return $this->pesanan->getRiwayatKeluar($status);
    }

    public function selesaikanKurir($id_pesanan, $id_kurir) {
        return $this->pesanan->selesaikanOlehKurir($id_pesanan, $id_kurir);
    }

    public function show($id_pesanan) {
        return $this->pesanan->getById($id_pesanan);
    }

    public function create($data) {
        return $this->pesanan->create($data);
    }

    public function createMany($id_pelanggan, $items) {
        return $this->pesanan->createMany($id_pelanggan, $items);
    }

    public function edit($data) {
        return $this->pesanan->update($data);
    }

    public function ubahStatus($id_pesanan, $status) {
        return $this->pesanan->updateStatus($id_pesanan, $status);
    }

    public function destroy($id_pesanan) {
        return $this->pesanan->delete($id_pesanan);
    }
}
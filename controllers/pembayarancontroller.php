<?php

require_once __DIR__ . '/../classes/pembayaran.php';

class pembayarancontroller {
    private $pembayaran;

    public function __construct() {
        $this->pembayaran = new Pembayaran();
    }

    public function milik($kode, $id_pelanggan) {
        return $this->pembayaran->getByKode($kode, $id_pelanggan);
    }

    public function index() {
        return $this->pembayaran->getAll();
    }

    public function terakhir($id_pelanggan) {
        return $this->pembayaran->getTerakhir($id_pelanggan);
    }

    public function buat($data) {
        return $this->pembayaran->buat($data);
    }

    public function kirimBukti($kode, $id_pelanggan, $foto) {
        return $this->pembayaran->kirimBukti($kode, $id_pelanggan, $foto);
    }

    public function verifikasi($id_pembayaran, $status, $catatan = '') {
        return $this->pembayaran->verifikasi($id_pembayaran, $status, $catatan);
    }
}

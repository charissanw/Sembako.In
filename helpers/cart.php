<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * OOP — Class Keranjang (Helper berbasis session)
 * - Class & Object: dipakai lewat objek, mis. (new Keranjang())->tambah($id, $jumlah)
 * - Encapsulation: konstanta KUNCI dan method simpan() bersifat private
 * - Fungsi keranjang_*() di bawah hanya pembungkus (wrapper) untuk class ini
 */
class Keranjang {
    // Encapsulation: konstanta private, hanya dipakai di dalam class ini
    private const KUNCI = 'cart';

    // Mengambil isi keranjang dari session, sudah dibersihkan: [id_barang => jumlah]
    public function semua() {
        $cart = $_SESSION[self::KUNCI] ?? [];
        if (!is_array($cart)) {
            return [];
        }

        $bersih = [];
        foreach ($cart as $id => $jumlah) {
            $id = (int) $id;
            $jumlah = (int) $jumlah;
            if ($id > 0 && $jumlah > 0) {
                $bersih[$id] = $jumlah;
            }
        }
        return $bersih;
    }

    public function jumlah($id_barang) {
        return $this->semua()[(int) $id_barang] ?? 0;
    }

    public function tambah($id_barang, $jumlah) {
        $id = (int) $id_barang;
        $jumlah = (int) $jumlah;
        if ($id <= 0 || $jumlah <= 0) {
            return false;
        }

        $cart = $this->semua();
        $cart[$id] = ($cart[$id] ?? 0) + $jumlah;
        $this->simpan($cart);
        return true;
    }

    public function ubah($id_barang, $jumlah) {
        $id = (int) $id_barang;
        $jumlah = (int) $jumlah;
        if ($id <= 0) {
            return false;
        }

        $cart = $this->semua();
        if ($jumlah <= 0) {
            unset($cart[$id]);
        } else {
            $cart[$id] = $jumlah;
        }
        $this->simpan($cart);
        return true;
    }

    public function hapus($id_barang) {
        $cart = $this->semua();
        unset($cart[(int) $id_barang]);
        $this->simpan($cart);
    }

    public function kosongkan() {
        unset($_SESSION[self::KUNCI]);
    }

    public function hitung() {
        return array_sum($this->semua());
    }

    public function ringkasan($barangCtrl) {
        $rows = [];
        $total = 0.0;
        $jumlah_item = 0;

        foreach ($this->semua() as $id_barang => $jumlah) {
            $b = $barangCtrl->show($id_barang);
            if (!$b) {
                continue;
            }

            $jumlah = (int) $jumlah;
            $harga = (float) $b['harga_jual'];
            $subtotal = $harga * $jumlah;
            $rows[] = [
                'barang' => $b,
                'jumlah' => $jumlah,
                'harga' => $harga,
                'subtotal' => $subtotal,
            ];
            $total += $subtotal;
            $jumlah_item += $jumlah;
        }

        return [
            'rows' => $rows,
            'total' => $total,
            'jumlah_item' => $jumlah_item,
            'jumlah_produk' => count($rows),
        ];
    }

    // Encapsulation: method private (helper internal)
    private function simpan(array $cart) {
        $_SESSION[self::KUNCI] = $cart;
    }
}

/* ---- Fungsi pembungkus agar halaman lama (keranjang.php, index.php, view.php) tetap jalan ---- */

function keranjang_get() { return (new Keranjang())->semua(); }
function keranjang_jumlah($id_barang) { return (new Keranjang())->jumlah($id_barang); }
function keranjang_tambah($id_barang, $jumlah) { return (new Keranjang())->tambah($id_barang, $jumlah); }
function keranjang_ubah($id_barang, $jumlah) { return (new Keranjang())->ubah($id_barang, $jumlah); }
function keranjang_hapus($id_barang) { (new Keranjang())->hapus($id_barang); }
function keranjang_kosongkan() { (new Keranjang())->kosongkan(); }
function keranjang_count() { return (new Keranjang())->hitung(); }
function keranjang_ringkasan($barangCtrl) { return (new Keranjang())->ringkasan($barangCtrl); }

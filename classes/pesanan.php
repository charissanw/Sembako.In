<?php

require_once __DIR__ . '/basemodel.php';

require_once __DIR__ . '/../config/database.php';

/**
 * OOP — Class Pesanan (Model)
 * - Class & Object: dipakai lewat objek, mis. new Pesanan()
 * - Inheritance (Pewarisan): extends BaseModel, mewarisi $conn dan __construct()
 * - Encapsulation: atribut $table private, data diakses lewat method public
 */
class Pesanan extends BaseModel {
    // Encapsulation: atribut private, hanya bisa dipakai di dalam class ini
    private $table = "pesanan";

    /**
     * @return array
     */
    public function getAll() {
        $sql = "SELECT p.id_pesanan, p.kode_pesanan, p.id_pelanggan, p.id_barang, p.id_kurir, p.jumlah, p.total_harga,
                       p.tanggal_pesanan, p.status, p.status_kirim, p.notifikasi_pengantaran,
                       pl.nama_pelanggan, pl.no_telp, pl.alamat,
                       b.nama_barang, b.satuan, b.harga_jual,
                       k.nama_kurir
                FROM {$this->table} p
                LEFT JOIN pelanggan pl ON p.id_pelanggan = pl.id_pelanggan
                LEFT JOIN barang b ON p.id_barang = b.id_barang
                LEFT JOIN kurir k ON p.id_kurir = k.id_kurir
                ORDER BY p.id_pesanan DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id_pesanan) {
        $sql = "SELECT p.id_pesanan, p.kode_pesanan, p.id_pelanggan, p.id_barang, p.id_kurir, p.jumlah, p.total_harga,
                       p.tanggal_pesanan, p.status, p.status_kirim, p.notifikasi_pengantaran,
                       pl.nama_pelanggan, pl.no_telp, pl.alamat,
                       b.nama_barang, b.satuan, b.harga_jual,
                       k.nama_kurir
                FROM {$this->table} p
                LEFT JOIN pelanggan pl ON p.id_pelanggan = pl.id_pelanggan
                LEFT JOIN barang b ON p.id_barang = b.id_barang
                LEFT JOIN kurir k ON p.id_kurir = k.id_kurir
                WHERE p.id_pesanan = :id_pesanan";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':id_pesanan' => $id_pesanan]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getByPelanggan($id_pelanggan) {
        $sql = "SELECT p.id_pesanan, p.kode_pesanan, p.id_pelanggan, p.id_barang, p.id_kurir, p.jumlah, p.total_harga,
                       p.tanggal_pesanan, p.status, p.status_kirim, p.notifikasi_pengantaran,
                       p.nama_penerima, p.no_telp_penerima, p.alamat_pengiriman,
                       b.nama_barang, b.satuan, b.harga_jual
                FROM {$this->table} p
                LEFT JOIN barang b ON p.id_barang = b.id_barang
                WHERE p.id_pelanggan = :id_pelanggan
                ORDER BY p.id_pesanan DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':id_pelanggan' => (int) $id_pelanggan]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    //Daftar pesanan yang ditugaskan ke seorang kurir.
    // Alamat penerima diutamakan dari data checkout/order (alamat_pengiriman),
    // lalu otomatis jatuh ke alamat pelanggan yang diisi admin bila belum ada.
    public function getByKurir($id_kurir) {
        $sql = "SELECT p.id_pesanan, p.kode_pesanan, p.id_pelanggan, p.id_barang, p.id_kurir, p.jumlah, p.total_harga,
                       p.tanggal_pesanan, p.status, p.status_kirim, p.notifikasi_pengantaran,
                       COALESCE(NULLIF(TRIM(p.nama_penerima), ''), pl.nama_pelanggan) AS nama_pelanggan,
                       COALESCE(NULLIF(TRIM(p.no_telp_penerima), ''), pl.no_telp) AS no_telp,
                       COALESCE(NULLIF(TRIM(p.alamat_pengiriman), ''), pl.alamat) AS alamat,
                       b.nama_barang, b.satuan, b.harga_jual
                FROM {$this->table} p
                LEFT JOIN pelanggan pl ON p.id_pelanggan = pl.id_pelanggan
                LEFT JOIN barang b ON p.id_barang = b.id_barang
                WHERE p.id_kurir = :id_kurir
                ORDER BY (p.status_kirim = 'Selesai') ASC, p.id_pesanan DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':id_kurir' => (int) $id_kurir]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Riwayat barang keluar dari pesanan pelanggan (stok sudah berkurang saat pesanan dibuat).
    // $status kosong = semua pesanan kecuali yang dibatalkan (stoknya sudah dikembalikan).

    public function getRiwayatKeluar($status = '') {
        $allowedStatus = ['Pending', 'Diproses', 'Selesai', 'Dibatalkan'];
        if (!in_array($status, $allowedStatus, true)) {
            $status = '';
        }

        $where = $status === '' ? "WHERE p.status <> 'Dibatalkan'" : 'WHERE p.status = :status';

        $sql = "SELECT p.id_pesanan, p.kode_pesanan, p.jumlah, p.total_harga, p.tanggal_pesanan, p.status, p.status_kirim,
                       pl.nama_pelanggan, pl.alamat,
                       b.nama_barang, b.satuan,
                       k.nama_kurir
                FROM {$this->table} p
                LEFT JOIN pelanggan pl ON p.id_pelanggan = pl.id_pelanggan
                LEFT JOIN barang b ON p.id_barang = b.id_barang
                LEFT JOIN kurir k ON p.id_kurir = k.id_kurir
                {$where}
                ORDER BY (p.status = 'Selesai') ASC, p.id_pesanan DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute($status === '' ? [] : [':status' => $status]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function simpanPenerima($kodePesanan, $nama, $telp, $alamat) {
        $sql = "UPDATE {$this->table}
                SET nama_penerima = :nama, no_telp_penerima = :telp, alamat_pengiriman = :alamat
                WHERE kode_pesanan = :kode";
        try {
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([
                ':nama' => trim($nama),
                ':telp' => trim($telp),
                ':alamat' => trim($alamat),
                ':kode' => $kodePesanan,
            ]);
            return ['success' => true, 'message' => 'Data penerima disimpan.'];
        } catch (Throwable $e) {
            return ['success' => false, 'message' => 'Gagal menyimpan data penerima: ' . $this->logError($e)];
        }
    }

    public function catatPengantaran($id_pesanan, $catatan) {
        $sql = "UPDATE {$this->table} SET notifikasi_pengantaran = :catatan WHERE id_pesanan = :id";
        try {
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([':catatan' => trim($catatan), ':id' => (int) $id_pesanan]);
            return ['success' => true, 'message' => 'Notifikasi pengantaran disimpan.'];
        } catch (Throwable $e) {
            return ['success' => false, 'message' => 'Gagal menyimpan notifikasi: ' . $this->logError($e)];
        }
    }

    public function create($data) {
        $id_pelanggan = (int) ($data['id_pelanggan'] ?? 0);
        $id_barang    = (int) ($data['id_barang'] ?? 0);
        $jumlah       = (int) ($data['jumlah'] ?? 0);
        $tanggal      = trim($data['tanggal_pesanan'] ?? '');
        $status       = trim($data['status'] ?? 'Pending');
        $id_kurir     = (int) ($data['id_kurir'] ?? 0);
        $status_kirim = trim($data['status_kirim'] ?? 'Menunggu');

        if ($tanggal === '') {
            $tanggal = date('Y-m-d');
        }

        $allowedStatus = ['Pending', 'Diproses', 'Selesai', 'Dibatalkan'];
        if (!in_array($status, $allowedStatus, true)) {
            $status = 'Pending';
        }

        $allowedKirim = ['Menunggu', 'Diproses', 'Diantar', 'Selesai'];
        if (!in_array($status_kirim, $allowedKirim, true)) {
            $status_kirim = 'Menunggu';
        }
        $id_kurir = $id_kurir > 0 ? $id_kurir : null;

        if ($id_pelanggan <= 0 || $id_barang <= 0 || $jumlah <= 0) {
            return [
                'success' => false,
                'message' => 'Pelanggan, barang, dan jumlah pesanan wajib diisi dengan benar.'
            ];
        }

        try {
            $this->conn->beginTransaction();

            $stmtBarang = $this->conn->prepare(
                "SELECT nama_barang, harga_jual, stok FROM barang WHERE id_barang = :id_barang FOR UPDATE"
            );
            $stmtBarang->execute([':id_barang' => $id_barang]);
            $barang = $stmtBarang->fetch(PDO::FETCH_ASSOC);

            if (!$barang) {
                $this->conn->rollBack();
                return [
                    'success' => false,
                    'message' => 'Data barang tidak ditemukan.'
                ];
            }

            if (isset($data['total_harga']) && $data['total_harga'] !== '') {
                $total_harga = (float) $data['total_harga'];
            } else {
                $total_harga = (float) $barang['harga_jual'] * $jumlah;
            }

            if ($status !== 'Dibatalkan') {
                if ($jumlah > (int) $barang['stok']) {
                    $this->conn->rollBack();
                    return [
                        'success' => false,
                        'message' => 'Stok ' . $barang['nama_barang'] . ' tidak mencukupi (sisa ' . $barang['stok'] . ').'
                    ];
                }

                $stmtStok = $this->conn->prepare(
                    "UPDATE barang SET stok = stok - :jumlah WHERE id_barang = :id_barang"
                );
                $stmtStok->execute([
                    ':jumlah'    => $jumlah,
                    ':id_barang' => $id_barang
                ]);
            }

            // Isi data penerima otomatis dari alamat pelanggan (yang diset admin),
            // agar pesanan buatan admin pun punya alamat seperti saat pembeli mengisi checkout.
            $stmtPl = $this->conn->prepare(
                "SELECT nama_pelanggan, no_telp, alamat FROM pelanggan WHERE id_pelanggan = :id_pelanggan"
            );
            $stmtPl->execute([':id_pelanggan' => $id_pelanggan]);
            $pl = $stmtPl->fetch(PDO::FETCH_ASSOC) ?: [];

            $sql = "INSERT INTO {$this->table}
                    (id_pelanggan, id_barang, id_kurir, jumlah, total_harga, tanggal_pesanan, status, status_kirim,
                     nama_penerima, no_telp_penerima, alamat_pengiriman)
                    VALUES (:id_pelanggan, :id_barang, :id_kurir, :jumlah, :total_harga, :tanggal_pesanan, :status, :status_kirim,
                            :nama_penerima, :no_telp_penerima, :alamat_pengiriman)";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([
                ':id_pelanggan'      => $id_pelanggan,
                ':id_barang'         => $id_barang,
                ':id_kurir'          => $id_kurir,
                ':jumlah'            => $jumlah,
                ':total_harga'       => $total_harga,
                ':tanggal_pesanan'   => $tanggal,
                ':status'            => $status,
                ':status_kirim'      => $status_kirim,
                ':nama_penerima'     => $pl['nama_pelanggan'] ?? null,
                ':no_telp_penerima'  => $pl['no_telp'] ?? null,
                ':alamat_pengiriman' => $pl['alamat'] ?? null
            ]);

            $this->conn->commit();

            return [
                'success' => true,
                'message' => 'Pesanan berhasil ditambahkan.'
            ];
        } catch (PDOException $e) {
            if ($this->conn->inTransaction()) {
                $this->conn->rollBack();
            }
            return [
                'success' => false,
                'message' => 'Gagal menambah pesanan: ' . $this->logError($e)
            ];
        }
    }

    public function createMany($id_pelanggan, array $items) {
        $id_pelanggan = (int) $id_pelanggan;
        if ($id_pelanggan <= 0 || !$items) {
            return [
                'success' => false,
                'message' => 'Pelanggan atau keranjang tidak valid.'
            ];
        }

        $dibuat = 0;
        $idPesananPertama = 0;
        $kodePesanan = 'PSN-' . date('ymd') . '-' . strtoupper(bin2hex(random_bytes(4)));

        try {
            $this->conn->beginTransaction();

            foreach ($items as $id_barang => $jumlah) {
                $id_barang = (int) $id_barang;
                $jumlah    = (int) $jumlah;

                if ($id_barang <= 0 || $jumlah <= 0) {
                    throw new Exception('Jumlah barang tidak valid.');
                }

                $stmt = $this->conn->prepare(
                    "SELECT nama_barang, harga_jual, stok FROM barang WHERE id_barang = :id_barang FOR UPDATE"
                );
                $stmt->execute([':id_barang' => $id_barang]);
                $barang = $stmt->fetch(PDO::FETCH_ASSOC);

                if (!$barang) {
                    throw new Exception('Barang tidak ditemukan.');
                }
                if ($jumlah > (int) $barang['stok']) {
                    throw new Exception('Stok ' . $barang['nama_barang'] . ' tidak mencukupi (sisa ' . $barang['stok'] . ').');
                }

                $stmt = $this->conn->prepare(
                    "INSERT INTO {$this->table}
                     (kode_pesanan, id_pelanggan, id_barang, jumlah, total_harga, tanggal_pesanan, status)
                     VALUES (:kode_pesanan, :id_pelanggan, :id_barang, :jumlah, :total_harga, :tanggal_pesanan, :status)"
                );
                $stmt->execute([
                    ':kode_pesanan'    => $kodePesanan,
                    ':id_pelanggan'    => $id_pelanggan,
                    ':id_barang'       => $id_barang,
                    ':jumlah'          => $jumlah,
                    ':total_harga'     => (float) $barang['harga_jual'] * $jumlah,
                    ':tanggal_pesanan' => date('Y-m-d'),
                    ':status'          => 'Pending'
                ]);
                $idPesananPertama = $idPesananPertama ?: (int) $this->conn->lastInsertId();

                $stmtStok = $this->conn->prepare(
                    "UPDATE barang SET stok = stok - :jumlah WHERE id_barang = :id_barang"
                );
                $stmtStok->execute([
                    ':jumlah'    => $jumlah,
                    ':id_barang' => $id_barang
                ]);

                $dibuat++;
            }

            $this->conn->commit();

            return [
                'success' => true,
                'message' => $dibuat . ' pesanan berhasil dibuat.',
                'jumlah_pesanan' => $dibuat,
                'kode_pesanan' => $kodePesanan,
                'id_pesanan' => $idPesananPertama
            ];
        } catch (Throwable $e) {
            if ($this->conn->inTransaction()) {
                $this->conn->rollBack();
            }
            return [
                'success' => false,
                'message' => 'Gagal checkout: ' . $this->logError($e)
            ];
        }
    }

    public function update($data) {
        $id_pesanan   = (int) ($data['id_pesanan'] ?? 0);
        $id_pelanggan = (int) ($data['id_pelanggan'] ?? 0);
        $id_barang    = (int) ($data['id_barang'] ?? 0);
        $jumlah       = (int) ($data['jumlah'] ?? 0);
        $tanggal      = trim($data['tanggal_pesanan'] ?? '');
        $status       = trim($data['status'] ?? 'Pending');
        $id_kurir     = (int) ($data['id_kurir'] ?? 0);
        $status_kirim = trim($data['status_kirim'] ?? 'Menunggu');
        $notifikasi   = trim($data['notifikasi_pengantaran'] ?? '');

        if ($tanggal === '') {
            $tanggal = date('Y-m-d');
        }

        $allowedStatus = ['Pending', 'Diproses', 'Selesai', 'Dibatalkan'];
        if (!in_array($status, $allowedStatus, true)) {
            $status = 'Pending';
        }

        $allowedKirim = ['Menunggu', 'Diproses', 'Diantar', 'Selesai'];
        if (!in_array($status_kirim, $allowedKirim, true)) {
            $status_kirim = 'Menunggu';
        }
        $id_kurir = $id_kurir > 0 ? $id_kurir : null;

        if ($id_pesanan <= 0 || $id_pelanggan <= 0 || $id_barang <= 0 || $jumlah <= 0) {
            return [
                'success' => false,
                'message' => 'Data pesanan tidak lengkap untuk diperbarui.'
            ];
        }

        try {
            $this->conn->beginTransaction();

            $stmtLama = $this->conn->prepare(
                "SELECT id_pelanggan, id_barang, jumlah, status, nama_penerima, no_telp_penerima, alamat_pengiriman
                 FROM {$this->table} WHERE id_pesanan = :id_pesanan FOR UPDATE"
            );
            $stmtLama->execute([':id_pesanan' => $id_pesanan]);
            $lama = $stmtLama->fetch(PDO::FETCH_ASSOC);

            if (!$lama) {
                $this->conn->rollBack();
                return [
                    'success' => false,
                    'message' => 'Pesanan tidak ditemukan.'
                ];
            }

            // Jika pelanggan diganti atau data penerima belum ada, isi otomatis dari data pelanggan.
            $penerima = [
                'nama'   => trim((string) ($lama['nama_penerima'] ?? '')),
                'telp'   => trim((string) ($lama['no_telp_penerima'] ?? '')),
                'alamat' => trim((string) ($lama['alamat_pengiriman'] ?? '')),
            ];
            $gantiPelanggan = (int) $lama['id_pelanggan'] !== $id_pelanggan;
            if ($gantiPelanggan || $penerima['nama'] === '' || $penerima['telp'] === '' || $penerima['alamat'] === '') {
                $stmtPl = $this->conn->prepare(
                    "SELECT nama_pelanggan, no_telp, alamat FROM pelanggan WHERE id_pelanggan = :id_pelanggan"
                );
                $stmtPl->execute([':id_pelanggan' => $id_pelanggan]);
                $pl = $stmtPl->fetch(PDO::FETCH_ASSOC) ?: [];
                if ($gantiPelanggan || $penerima['nama'] === '') {
                    $penerima['nama'] = (string) ($pl['nama_pelanggan'] ?? '');
                }
                if ($gantiPelanggan || $penerima['telp'] === '') {
                    $penerima['telp'] = (string) ($pl['no_telp'] ?? '');
                }
                if ($gantiPelanggan || $penerima['alamat'] === '') {
                    $penerima['alamat'] = (string) ($pl['alamat'] ?? '');
                }
            }

            $stmtBarang = $this->conn->prepare(
                "SELECT nama_barang, harga_jual, stok FROM barang WHERE id_barang = :id_barang FOR UPDATE"
            );
            $stmtBarang->execute([':id_barang' => $id_barang]);
            $barang = $stmtBarang->fetch(PDO::FETCH_ASSOC);

            if (!$barang) {
                $this->conn->rollBack();
                return [
                    'success' => false,
                    'message' => 'Data barang tidak ditemukan.'
                ];
            }

            if (isset($data['total_harga']) && $data['total_harga'] !== '') {
                $total_harga = (float) $data['total_harga'];
            } else {
                $total_harga = (float) $barang['harga_jual'] * $jumlah;
            }

            if ($lama['status'] !== 'Dibatalkan') {
                $stmtKembali = $this->conn->prepare(
                    "UPDATE barang SET stok = stok + :jumlah WHERE id_barang = :id_barang"
                );
                $stmtKembali->execute([
                    ':jumlah'    => (int) $lama['jumlah'],
                    ':id_barang' => $lama['id_barang']
                ]);
            }

            if ($status !== 'Dibatalkan') {
                $stmtCek = $this->conn->prepare(
                    "SELECT stok FROM barang WHERE id_barang = :id_barang FOR UPDATE"
                );
                $stmtCek->execute([':id_barang' => $id_barang]);
                $stokKini = (int) $stmtCek->fetchColumn();

                if ($jumlah > $stokKini) {
                    $this->conn->rollBack();
                    return [
                        'success' => false,
                        'message' => 'Stok ' . $barang['nama_barang'] . ' tidak mencukupi (sisa ' . $stokKini . ').'
                    ];
                }

                $stmtStok = $this->conn->prepare(
                    "UPDATE barang SET stok = stok - :jumlah WHERE id_barang = :id_barang"
                );
                $stmtStok->execute([
                    ':jumlah'    => $jumlah,
                    ':id_barang' => $id_barang
                ]);
            }

            $sql = "UPDATE {$this->table}
                    SET id_pelanggan    = :id_pelanggan,
                        id_barang       = :id_barang,
                        id_kurir        = :id_kurir,
                        jumlah          = :jumlah,
                        total_harga     = :total_harga,
                        tanggal_pesanan = :tanggal_pesanan,
                        status          = :status,
                        status_kirim    = :status_kirim,
                        notifikasi_pengantaran = :notifikasi,
                        nama_penerima     = :nama_penerima,
                        no_telp_penerima  = :no_telp_penerima,
                        alamat_pengiriman = :alamat_pengiriman
                    WHERE id_pesanan = :id_pesanan";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([
                ':id_pelanggan'      => $id_pelanggan,
                ':id_barang'         => $id_barang,
                ':id_kurir'          => $id_kurir,
                ':jumlah'            => $jumlah,
                ':total_harga'       => $total_harga,
                ':tanggal_pesanan'   => $tanggal,
                ':status'            => $status,
                ':status_kirim'      => $status_kirim,
                ':notifikasi'        => $notifikasi,
                ':nama_penerima'     => $penerima['nama'] !== '' ? $penerima['nama'] : null,
                ':no_telp_penerima'  => $penerima['telp'] !== '' ? $penerima['telp'] : null,
                ':alamat_pengiriman' => $penerima['alamat'] !== '' ? $penerima['alamat'] : null,
                ':id_pesanan'        => $id_pesanan
            ]);

            $this->conn->commit();

            return [
                'success' => true,
                'message' => 'Pesanan berhasil diperbarui.'
            ];
        } catch (PDOException $e) {
            if ($this->conn->inTransaction()) {
                $this->conn->rollBack();
            }
            return [
                'success' => false,
                'message' => 'Gagal memperbarui pesanan: ' . $this->logError($e)
            ];
        }
    }

    public function updateStatus($id_pesanan, $status) {
        $id_pesanan = (int) $id_pesanan;
        $allowedStatus = ['Pending', 'Diproses', 'Selesai', 'Dibatalkan'];

        if ($id_pesanan <= 0 || !in_array($status, $allowedStatus, true)) {
            return [
                'success' => false,
                'message' => 'ID atau status pesanan tidak valid.'
            ];
        }

        try {
            $this->conn->beginTransaction();

            $stmtLama = $this->conn->prepare(
                "SELECT id_barang, jumlah, status FROM {$this->table} WHERE id_pesanan = :id_pesanan FOR UPDATE"
            );
            $stmtLama->execute([':id_pesanan' => $id_pesanan]);
            $lama = $stmtLama->fetch(PDO::FETCH_ASSOC);

            if (!$lama) {
                $this->conn->rollBack();
                return [
                    'success' => false,
                    'message' => 'Pesanan tidak ditemukan.'
                ];
            }

            $statusLama = $lama['status'];

            if ($statusLama !== 'Dibatalkan' && $status === 'Dibatalkan') {
                $stmtKembali = $this->conn->prepare(
                    "UPDATE barang SET stok = stok + :jumlah WHERE id_barang = :id_barang"
                );
                $stmtKembali->execute([
                    ':jumlah'    => (int) $lama['jumlah'],
                    ':id_barang' => $lama['id_barang']
                ]);
            } elseif ($statusLama === 'Dibatalkan' && $status !== 'Dibatalkan') {
                $stmtCek = $this->conn->prepare(
                    "SELECT stok FROM barang WHERE id_barang = :id_barang FOR UPDATE"
                );
                $stmtCek->execute([':id_barang' => $lama['id_barang']]);
                $stokKini = (int) $stmtCek->fetchColumn();

                if ((int) $lama['jumlah'] > $stokKini) {
                    $this->conn->rollBack();
                    return [
                        'success' => false,
                        'message' => 'Stok tidak mencukupi untuk mengaktifkan kembali pesanan ini.'
                    ];
                }

                $stmtStok = $this->conn->prepare(
                    "UPDATE barang SET stok = stok - :jumlah WHERE id_barang = :id_barang"
                );
                $stmtStok->execute([
                    ':jumlah'    => (int) $lama['jumlah'],
                    ':id_barang' => $lama['id_barang']
                ]);
            }

            $stmt = $this->conn->prepare(
                "UPDATE {$this->table} SET status = :status WHERE id_pesanan = :id_pesanan"
            );
            $stmt->execute([
                ':status'     => $status,
                ':id_pesanan' => $id_pesanan
            ]);

            $this->conn->commit();

            return [
                'success' => true,
                'message' => 'Status pesanan berhasil diperbarui.'
            ];
        } catch (PDOException $e) {
            if ($this->conn->inTransaction()) {
                $this->conn->rollBack();
            }
            return [
                'success' => false,
                'message' => 'Gagal memperbarui status pesanan: ' . $this->logError($e)
            ];
        }
    }

    /**
     * Kurir menandai pesanannya selesai diantar (hanya dari status 'Diantar').
     */
    public function selesaikanOlehKurir($id_pesanan, $id_kurir) {
        $id_pesanan = (int) $id_pesanan;
        $id_kurir   = (int) $id_kurir;

        if ($id_pesanan <= 0 || $id_kurir <= 0) {
            return [
                'success' => false,
                'message' => 'Data kurir atau pesanan tidak valid.'
            ];
        }

        try {
            $sql = "UPDATE {$this->table}
                    SET status_kirim = 'Selesai',
                        notifikasi_pengantaran = 'Pesanan telah sampai di tujuan.'
                    WHERE id_pesanan = :id_pesanan
                      AND id_kurir = :id_kurir
                      AND status_kirim = 'Diantar'";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([
                ':id_pesanan' => $id_pesanan,
                ':id_kurir'   => $id_kurir
            ]);

            if ($stmt->rowCount() === 0) {
                return [
                    'success' => false,
                    'message' => 'Pesanan tidak ditemukan, bukan milik Anda, atau status bukan Diantar.'
                ];
            }

            return [
                'success' => true,
                'message' => 'Pesanan ditandai selesai diantar.'
            ];
        } catch (PDOException $e) {
            return [
                'success' => false,
                'message' => 'Gagal memperbarui status pengiriman: ' . $this->logError($e)
            ];
        }
    }

    public function delete($id_pesanan) {
        if (empty($id_pesanan)) {
            return [
                'success' => false,
                'message' => 'ID pesanan tidak valid.'
            ];
        }

        try {
            $this->conn->beginTransaction();

            $stmtLama = $this->conn->prepare(
                "SELECT id_barang, jumlah, status FROM {$this->table} WHERE id_pesanan = :id FOR UPDATE"
            );
            $stmtLama->execute([':id' => $id_pesanan]);
            $lama = $stmtLama->fetch(PDO::FETCH_ASSOC);

            if (!$lama) {
                $this->conn->rollBack();
                return [
                    'success' => false,
                    'message' => 'Pesanan tidak ditemukan.'
                ];
            }

            if ($lama['status'] !== 'Dibatalkan') {
                $stmtKembali = $this->conn->prepare(
                    "UPDATE barang SET stok = stok + :jumlah WHERE id_barang = :id_barang"
                );
                $stmtKembali->execute([
                    ':jumlah'    => (int) $lama['jumlah'],
                    ':id_barang' => $lama['id_barang']
                ]);
            }

            $stmt = $this->conn->prepare(
                "DELETE FROM {$this->table} WHERE id_pesanan = :id"
            );
            $stmt->execute([
                ':id' => $id_pesanan
            ]);

            $this->conn->commit();

            return [
                'success' => true,
                'message' => 'Pesanan berhasil dihapus.'
            ];
        } catch (PDOException $e) {
            if ($this->conn->inTransaction()) {
                $this->conn->rollBack();
            }
            return [
                'success' => false,
                'message' => 'Gagal menghapus pesanan: ' . $this->logError($e)
            ];
        }
    }
}
<?php

require_once __DIR__ . '/basemodel.php';

require_once __DIR__ . '/../config/database.php';

/**
 * OOP — Class Kurir (Model)
 * - Class & Object: dipakai lewat objek, mis. new Kurir()
 * - Inheritance (Pewarisan): extends BaseModel, mewarisi $conn dan __construct()
 * - Encapsulation: atribut $table private, data diakses lewat method public
 */
class Kurir extends BaseModel {
    // Encapsulation: atribut private, hanya bisa dipakai di dalam class ini
    private $table = "kurir";

    /**
     * @return array
     */
    public function getAll() {
        $sql = "SELECT k.id_kurir, k.id_user, k.nama_kurir, k.no_telp, k.status,
                       u.username, u.email
                FROM {$this->table} k
                LEFT JOIN users u ON k.id_user = u.id_user
                ORDER BY k.nama_kurir ASC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id_kurir) {
        $sql = "SELECT k.id_kurir, k.id_user, k.nama_kurir, k.no_telp, k.status,
                       u.username, u.email
                FROM {$this->table} k
                LEFT JOIN users u ON k.id_user = u.id_user
                WHERE k.id_kurir = :id_kurir";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':id_kurir' => $id_kurir]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getByUserId($id_user) {
        $sql = "SELECT id_kurir, id_user, nama_kurir, no_telp, status
                FROM {$this->table}
                WHERE id_user = :id_user";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':id_user' => $id_user]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Pastikan user dengan role kurir punya baris data kurir.
     * Membuat otomatis jika belum ada, lalu mengembalikan id_kurir.
     */
    public function ensureForUser($user) {
        $id_user = (int) ($user['id_user'] ?? 0);
        if ($id_user <= 0) {
            return 0;
        }

        $stmt = $this->conn->prepare(
            "SELECT id_kurir FROM {$this->table} WHERE id_user = :id_user LIMIT 1"
        );
        $stmt->execute([':id_user' => $id_user]);
        $id = $stmt->fetchColumn();

        if ($id) {
            return (int) $id;
        }

        $stmt = $this->conn->prepare(
            "INSERT INTO {$this->table} (id_user, nama_kurir, no_telp)
             VALUES (:id_user, :nama_kurir, :no_telp)"
        );
        $stmt->execute([
            ':id_user'    => $id_user,
            ':nama_kurir' => $user['nama'] ?? 'Kurir',
            ':no_telp'    => $user['no_telepon'] ?? ''
        ]);

        return (int) $this->conn->lastInsertId();
    }

    /**
     * Tambah kurir sekaligus akun login (role kurir).
     */
    public function create($data) {
        $nama     = trim($data['nama_kurir'] ?? '');
        $username = trim($data['username'] ?? '');
        $email    = trim($data['email'] ?? '');
        $telp     = trim($data['no_telp'] ?? '');
        $password = (string) ($data['password'] ?? '');
        $status   = trim($data['status'] ?? 'Aktif');

        if (!in_array($status, ['Aktif', 'Nonaktif'], true)) {
            $status = 'Aktif';
        }

        if ($nama === '' || $username === '' || $email === '') {
            return [
                'success' => false,
                'message' => 'Nama kurir, username, dan email wajib diisi.'
            ];
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return [
                'success' => false,
                'message' => 'Format email tidak valid.'
            ];
        }
        if (strlen($password) < 8) {
            return [
                'success' => false,
                'message' => 'Password minimal 8 karakter.'
            ];
        }

        $cek = $this->conn->prepare(
            "SELECT id_user FROM users WHERE username = :username OR email = :email LIMIT 1"
        );
        $cek->execute([':username' => $username, ':email' => $email]);
        if ($cek->fetch()) {
            return [
                'success' => false,
                'message' => 'Username atau email sudah digunakan.'
            ];
        }

        try {
            $this->conn->beginTransaction();

            $stmt = $this->conn->prepare(
                "INSERT INTO users (nama, username, email, password, no_telepon, role)
                 VALUES (:nama, :username, :email, :password, :telp, 'kurir')"
            );
            $stmt->execute([
                ':nama'     => $nama,
                ':username' => $username,
                ':email'    => $email,
                ':password' => password_hash($password, PASSWORD_DEFAULT),
                ':telp'     => $telp
            ]);
            $id_user = (int) $this->conn->lastInsertId();

            $stmt = $this->conn->prepare(
                "INSERT INTO {$this->table} (id_user, nama_kurir, no_telp, status)
                 VALUES (:id_user, :nama, :telp, :status)"
            );
            $stmt->execute([
                ':id_user' => $id_user,
                ':nama'    => $nama,
                ':telp'    => $telp,
                ':status'  => $status
            ]);

            $this->conn->commit();

            return [
                'success' => true,
                'message' => 'Kurir berhasil ditambahkan.'
            ];
        } catch (PDOException $e) {
            if ($this->conn->inTransaction()) {
                $this->conn->rollBack();
            }
            return [
                'success' => false,
                'message' => 'Gagal menambah kurir: ' . $this->logError($e)
            ];
        }
    }

    /**
     * Ubah data kurir + akun login. Password opsional.
     */
    public function update($data) {
        $id       = (int) ($data['id_kurir'] ?? 0);
        $nama     = trim($data['nama_kurir'] ?? '');
        $username = trim($data['username'] ?? '');
        $email    = trim($data['email'] ?? '');
        $telp     = trim($data['no_telp'] ?? '');
        $password = (string) ($data['password'] ?? '');
        $status   = trim($data['status'] ?? 'Aktif');

        if (!in_array($status, ['Aktif', 'Nonaktif'], true)) {
            $status = 'Aktif';
        }

        if ($id <= 0 || $nama === '' || $username === '' || $email === '') {
            return [
                'success' => false,
                'message' => 'Nama kurir, username, dan email wajib diisi.'
            ];
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return [
                'success' => false,
                'message' => 'Format email tidak valid.'
            ];
        }

        $stmt = $this->conn->prepare(
            "SELECT id_user FROM {$this->table} WHERE id_kurir = :id_kurir"
        );
        $stmt->execute([':id_kurir' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$row) {
            return [
                'success' => false,
                'message' => 'Kurir tidak ditemukan.'
            ];
        }
        $id_user = (int) ($row['id_user'] ?? 0);

        $cek = $this->conn->prepare(
            "SELECT id_user FROM users
             WHERE (username = :username OR email = :email) AND id_user <> :id LIMIT 1"
        );
        $cek->execute([':username' => $username, ':email' => $email, ':id' => $id_user]);
        if ($cek->fetch()) {
            return [
                'success' => false,
                'message' => 'Username atau email sudah digunakan.'
            ];
        }

        $newPass = null;
        if ($password !== '') {
            if (strlen($password) < 8) {
                return [
                    'success' => false,
                    'message' => 'Password minimal 8 karakter.'
                ];
            }
            $newPass = password_hash($password, PASSWORD_DEFAULT);
        }

        try {
            $this->conn->beginTransaction();

            if ($id_user > 0) {
                $sql = "UPDATE users
                        SET nama = :nama, username = :username, email = :email, no_telepon = :telp";
                $params = [
                    ':nama'     => $nama,
                    ':username' => $username,
                    ':email'    => $email,
                    ':telp'     => $telp,
                    ':id'       => $id_user
                ];
                if ($newPass !== null) {
                    $sql .= ", password = :password";
                    $params[':password'] = $newPass;
                }
                $sql .= " WHERE id_user = :id";

                $stmt = $this->conn->prepare($sql);
                $stmt->execute($params);
            } else {
                if ($newPass === null) {
                    $this->conn->rollBack();
                    return [
                        'success' => false,
                        'message' => 'Akun login kurir ini belum terhubung. Isi password untuk membuat akun.'
                    ];
                }

                $stmt = $this->conn->prepare(
                    "INSERT INTO users (nama, username, email, password, no_telepon, role)
                     VALUES (:nama, :username, :email, :password, :telp, 'kurir')"
                );
                $stmt->execute([
                    ':nama'     => $nama,
                    ':username' => $username,
                    ':email'    => $email,
                    ':password' => $newPass,
                    ':telp'     => $telp
                ]);
                $id_user = (int) $this->conn->lastInsertId();
            }

            $stmt = $this->conn->prepare(
                "UPDATE {$this->table}
                 SET id_user = :id_user, nama_kurir = :nama, no_telp = :telp, status = :status
                 WHERE id_kurir = :id_kurir"
            );
            $stmt->execute([
                ':id_user'  => $id_user > 0 ? $id_user : null,
                ':nama'     => $nama,
                ':telp'     => $telp,
                ':status'   => $status,
                ':id_kurir' => $id
            ]);

            $this->conn->commit();

            return [
                'success' => true,
                'message' => 'Data kurir berhasil diperbarui.'
            ];
        } catch (PDOException $e) {
            if ($this->conn->inTransaction()) {
                $this->conn->rollBack();
            }
            return [
                'success' => false,
                'message' => 'Gagal memperbarui kurir: ' . $this->logError($e)
            ];
        }
    }

    /**
     * Hapus kurir sekaligus akun login-nya.
     */
    public function delete($id_kurir) {
        $id = (int) $id_kurir;
        if ($id <= 0) {
            return [
                'success' => false,
                'message' => 'ID kurir tidak valid.'
            ];
        }

        try {
            $this->conn->beginTransaction();

            $stmt = $this->conn->prepare(
                "SELECT id_user FROM {$this->table} WHERE id_kurir = :id_kurir"
            );
            $stmt->execute([':id_kurir' => $id]);
            $row = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$row) {
                $this->conn->rollBack();
                return [
                    'success' => false,
                    'message' => 'Kurir tidak ditemukan.'
                ];
            }
            $id_user = (int) ($row['id_user'] ?? 0);

            $stmt = $this->conn->prepare(
                "DELETE FROM {$this->table} WHERE id_kurir = :id_kurir"
            );
            $stmt->execute([':id_kurir' => $id]);

            if ($id_user > 0) {
                $stmt = $this->conn->prepare(
                    "DELETE FROM users WHERE id_user = :id_user AND role = 'kurir'"
                );
                $stmt->execute([':id_user' => $id_user]);
            }

            $this->conn->commit();

            return [
                'success' => true,
                'message' => 'Kurir berhasil dihapus.'
            ];
        } catch (PDOException $e) {
            if ($this->conn->inTransaction()) {
                $this->conn->rollBack();
            }
            return [
                'success' => false,
                'message' => 'Gagal menghapus kurir: ' . $this->logError($e)
            ];
        }
    }
}

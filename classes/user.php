<?php

require_once __DIR__ . '/basemodel.php';

require_once __DIR__ . '/../config/database.php';

/**
 * OOP — Class User (Model)
 * - Class & Object: dipakai lewat objek, mis. new User()
 * - Inheritance (Pewarisan): extends BaseModel, mewarisi $conn dan __construct()
 * - Encapsulation: atribut $table private, data diakses lewat method public
 */
class User extends BaseModel {
    // Encapsulation: atribut private, hanya bisa dipakai di dalam class ini
    private $table = "users";

    // Registrasi pengguna
    public function register($nama, $username, $email, $password, $no_telepon) {

        // Cek username atau email
        $cek = "SELECT id_user FROM users
                WHERE username = :username OR email = :email";

        $stmt = $this->conn->prepare($cek);
        $stmt->execute([
            ':username' => $username,
            ':email' => $email
        ]);

        if ($stmt->rowCount() > 0) {
            return "Username atau email sudah digunakan.";
        }

        // Hash password
        $password_hash = password_hash($password, PASSWORD_DEFAULT);

        try {
            $this->conn->beginTransaction();

            $sql = "INSERT INTO users
                    (nama, username, email, password, no_telepon, role)
                    VALUES
                    (:nama, :username, :email, :password, :no_telepon, 'pembeli')";

            $stmt = $this->conn->prepare($sql);
            $stmt->execute([
                ':nama' => $nama,
                ':username' => $username,
                ':email' => $email,
                ':password' => $password_hash,
                ':no_telepon' => $no_telepon
            ]);

            $id_user = (int) $this->conn->lastInsertId();

            // Setiap pembeli punya data pelanggan (dipakai tabel pesanan)
            $stmt = $this->conn->prepare(
                "INSERT INTO pelanggan (id_user, nama_pelanggan, no_telp)
                 VALUES (:id_user, :nama, :telp)"
            );
            $stmt->execute([
                ':id_user' => $id_user,
                ':nama' => $nama,
                ':telp' => $no_telepon
            ]);

            $this->conn->commit();
            return true;

        } catch (PDOException $e) {
            if ($this->conn->inTransaction()) {
                $this->conn->rollBack();
            }
            return false;
        }
    }

    // Login pengguna
    public function login($username, $password) {

        $sql = "SELECT * FROM users
                WHERE username = :username LIMIT 1";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':username' => $username]);

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }

        return false;
    }

    // Mengambil data pengguna berdasarkan ID
    public function getById($id_user) {

        $sql = "SELECT id_user, nama, username, email,
                    no_telepon, role
                FROM users
                WHERE id_user = :id_user";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':id_user' => $id_user]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function updateProfile($id_user, $nama, $username, $email, $no_telepon, $password = '') {
        $id_user = (int) $id_user;
        $nama = trim((string) $nama);
        $username = trim((string) $username);
        $email = trim((string) $email);
        $no_telepon = trim((string) $no_telepon);
        $password = (string) $password;

        if ($id_user <= 0 || $nama === '' || $username === '' || $email === '') {
            return ['success' => false, 'message' => 'Nama, username, dan email wajib diisi.'];
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return ['success' => false, 'message' => 'Format email tidak valid.'];
        }

        $cek = $this->conn->prepare(
            "SELECT id_user FROM users WHERE (username = :username OR email = :email) AND id_user <> :id LIMIT 1"
        );
        $cek->execute([':username' => $username, ':email' => $email, ':id' => $id_user]);
        if ($cek->fetch()) {
            return ['success' => false, 'message' => 'Username atau email sudah digunakan.'];
        }

        $fields = "nama = :nama, username = :username, email = :email, no_telepon = :no_telepon";
        $params = [
            ':nama' => $nama,
            ':username' => $username,
            ':email' => $email,
            ':no_telepon' => $no_telepon,
            ':id' => $id_user,
        ];

        if ($password !== '') {
            if (strlen($password) < 8) {
                return ['success' => false, 'message' => 'Password minimal 8 karakter.'];
            }
            $fields .= ", password = :password";
            $params[':password'] = password_hash($password, PASSWORD_DEFAULT);
        }

        try {
            $this->conn->beginTransaction();
            $stmt = $this->conn->prepare("UPDATE users SET {$fields} WHERE id_user = :id");
            $stmt->execute($params);

            // Sinkronkan data pelanggan bila ada
            $stmt = $this->conn->prepare(
                "UPDATE pelanggan SET nama_pelanggan = :nama, no_telp = :telp WHERE id_user = :id"
            );
            $stmt->execute([':nama' => $nama, ':telp' => $no_telepon, ':id' => $id_user]);

            $this->conn->commit();
            return ['success' => true, 'message' => 'Profil berhasil diperbarui.'];
        } catch (PDOException $e) {
            if ($this->conn->inTransaction()) {
                $this->conn->rollBack();
            }
            return ['success' => false, 'message' => 'Gagal memperbarui profil.'];
        }
    }

    // Mengambil / membuat data pelanggan milik user (role pembeli)
    public function ensurePelanggan($user) {

        $stmt = $this->conn->prepare(
            "SELECT id_pelanggan FROM pelanggan WHERE id_user = :id LIMIT 1"
        );
        $stmt->execute([':id' => $user['id_user']]);
        $id = $stmt->fetchColumn();

        if ($id) {
            return (int) $id;
        }

        $stmt = $this->conn->prepare(
            "INSERT INTO pelanggan (id_user, nama_pelanggan, no_telp)
             VALUES (:id_user, :nama, :telp)"
        );
        $stmt->execute([
            ':id_user' => $user['id_user'],
            ':nama' => $user['nama'],
            ':telp' => $user['no_telepon'] ?? ''
        ]);

        return (int) $this->conn->lastInsertId();
    }
}

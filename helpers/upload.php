<?php

/*
 * Upload foto produk.
 * File disimpan di uploads/barang/ dengan nama acak; hanya JPG, PNG, WEBP, maksimal 2 MB.
 */

const FOTO_MAX_BYTES = 2097152; // 2 MB

function foto_dir() {
    return __DIR__ . '/../uploads/barang';
}

// URL relatif dari halaman di admin/, pemilik/, pembeli/ ; null jika belum ada foto
function foto_url($nama) {
    $nama = basename((string) $nama);
    if ($nama === '' || !is_file(foto_dir() . '/' . $nama)) {
        return null;
    }
    return '../uploads/barang/' . rawurlencode($nama);
}

function foto_siapkan_folder() {
    $dir = foto_dir();
    if (!is_dir($dir) && !@mkdir($dir, 0755, true)) {
        return false;
    }
    // Cegah eksekusi skrip di folder upload (Apache)
    $ht = $dir . '/.htaccess';
    if (!is_file($ht)) {
        // Tanpa "Options"/"RemoveHandler": di hosting gratis (mis. InfinityFree) direktif itu
        // bisa membuat seluruh isi folder error 500 sehingga gambar tampil rusak.
        @file_put_contents($ht, "<FilesMatch \"\\.(php|phtml|phar|pl|py|cgi)$\">\n"
            . "  <IfModule mod_authz_core.c>\n    Require all denied\n  </IfModule>\n"
            . "  <IfModule !mod_authz_core.c>\n    Order allow,deny\n    Deny from all\n  </IfModule>\n"
            . "</FilesMatch>\n");
    }
    return is_dir($dir) && is_writable($dir);
}

/**
 * @param array|null $file  isi $_FILES['foto']
 * @return array ['ok' => bool, 'nama' => string|null, 'message' => string]
 *               ok + nama null = tidak ada file yang diunggah (bukan error)
 */
function foto_simpan($file) {
    if (!is_array($file) || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return ['ok' => true, 'nama' => null, 'message' => ''];
    }

    $err = (int) $file['error'];
    if ($err === UPLOAD_ERR_INI_SIZE || $err === UPLOAD_ERR_FORM_SIZE) {
        return ['ok' => false, 'nama' => null, 'message' => 'Ukuran foto terlalu besar (maksimal 2 MB).'];
    }
    if ($err !== UPLOAD_ERR_OK) {
        return ['ok' => false, 'nama' => null, 'message' => 'Foto gagal diunggah (kode ' . $err . ').'];
    }
    if ((int) $file['size'] > FOTO_MAX_BYTES) {
        return ['ok' => false, 'nama' => null, 'message' => 'Ukuran foto terlalu besar (maksimal 2 MB).'];
    }
    if (!is_uploaded_file($file['tmp_name'])) {
        return ['ok' => false, 'nama' => null, 'message' => 'File upload tidak valid.'];
    }

    // Cek isi file sebenarnya, bukan ekstensi dari pengguna
    $info = @getimagesize($file['tmp_name']);
    $mime = class_exists('finfo')
        ? (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name'])
        : ($info['mime'] ?? '');
    $ext  = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'][$mime] ?? null;
    if ($ext === null || $info === false) {
        return ['ok' => false, 'nama' => null, 'message' => 'Format foto harus JPG, PNG, atau WEBP.'];
    }

    if (!foto_siapkan_folder()) {
        return ['ok' => false, 'nama' => null, 'message' => 'Folder uploads/barang tidak bisa ditulis. Atur izin folder (chmod 755/775).'];
    }

    $nama = bin2hex(random_bytes(8)) . '.' . $ext;
    if (!move_uploaded_file($file['tmp_name'], foto_dir() . '/' . $nama)) {
        return ['ok' => false, 'nama' => null, 'message' => 'Gagal menyimpan foto ke server.'];
    }
    // File temp upload sering berizin 0600 -> web server tidak bisa membacanya (gambar rusak/403)
    @chmod(foto_dir() . '/' . $nama, 0644);
    return ['ok' => true, 'nama' => $nama, 'message' => ''];
}

function foto_hapus($nama) {
    $nama = basename((string) $nama);
    if ($nama !== '' && is_file(foto_dir() . '/' . $nama)) {
        @unlink(foto_dir() . '/' . $nama);
    }
}

function bukti_dir() {
    return __DIR__ . '/../uploads/bukti';
}

function bukti_url($nama) {
    $nama = basename((string) $nama);
    if ($nama === '' || !is_file(bukti_dir() . '/' . $nama)) {
        return null;
    }
    return '../uploads/bukti/' . rawurlencode($nama);
}

function bukti_simpan($file) {
    if (!is_array($file) || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return ['ok' => false, 'nama' => null, 'message' => 'Foto bukti transfer wajib diupload.'];
    }

    $err = (int) $file['error'];
    if ($err === UPLOAD_ERR_INI_SIZE || $err === UPLOAD_ERR_FORM_SIZE) {
        return ['ok' => false, 'nama' => null, 'message' => 'Ukuran foto terlalu besar (maksimal 2 MB).'];
    }
    if ($err !== UPLOAD_ERR_OK) {
        return ['ok' => false, 'nama' => null, 'message' => 'Foto gagal diunggah (kode ' . $err . ').'];
    }
    if ((int) $file['size'] > FOTO_MAX_BYTES) {
        return ['ok' => false, 'nama' => null, 'message' => 'Ukuran foto terlalu besar (maksimal 2 MB).'];
    }
    if (!is_uploaded_file($file['tmp_name'])) {
        return ['ok' => false, 'nama' => null, 'message' => 'File upload tidak valid.'];
    }

    $info = @getimagesize($file['tmp_name']);
    $mime = class_exists('finfo')
        ? (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name'])
        : ($info['mime'] ?? '');
    $ext = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'][$mime] ?? null;
    if ($ext === null || $info === false) {
        return ['ok' => false, 'nama' => null, 'message' => 'Format foto harus JPG, PNG, atau WEBP.'];
    }

    $dir = bukti_dir();
    if (!is_dir($dir) && !@mkdir($dir, 0755, true)) {
        return ['ok' => false, 'nama' => null, 'message' => 'Folder uploads/bukti tidak bisa dibuat.'];
    }
    $ht = $dir . '/.htaccess';
    if (!is_file($ht)) {
        @file_put_contents($ht, "<FilesMatch \"\\.(php|phtml|phar|pl|py|cgi)$\">\n"
            . "  <IfModule mod_authz_core.c>\n    Require all denied\n  </IfModule>\n"
            . "  <IfModule !mod_authz_core.c>\n    Order allow,deny\n    Deny from all\n  </IfModule>\n"
            . "</FilesMatch>\n");
    }
    if (!is_writable($dir)) {
        return ['ok' => false, 'nama' => null, 'message' => 'Folder uploads/bukti tidak bisa ditulis.'];
    }

    $nama = 'bukti-' . bin2hex(random_bytes(8)) . '.' . $ext;
    if (!move_uploaded_file($file['tmp_name'], $dir . '/' . $nama)) {
        return ['ok' => false, 'nama' => null, 'message' => 'Gagal menyimpan foto bukti ke server.'];
    }
    @chmod($dir . '/' . $nama, 0644);
    return ['ok' => true, 'nama' => $nama, 'message' => ''];
}

function bukti_hapus($nama) {
    $nama = basename((string) $nama);
    if ($nama !== '' && is_file(bukti_dir() . '/' . $nama)) {
        @unlink(bukti_dir() . '/' . $nama);
    }
}
# Gudang Sembako

Aplikasi web pemesanan dan pengelolaan gudang sembako. PHP (PDO/MySQL) **tanpa framework**, memakai konsep **Pemrograman Berorientasi Objek**.
Alur: `classes/` (model) -> `controllers/` -> halaman di `admin/`, `pemilik/`, `pembeli/`, `kurir.php`.

## Instalasi Lokal
1. Buat database kosong dengan nama `db_gudang_sembako`, kemudian import file `database/db_gudang_sembako.sql` melalui phpMyAdmin.
2. Salin file `.env.example` menjadi `.env`, kemudian sesuaikan konfigurasi database dengan pengaturan MySQL lokal (`DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USERNAME`, dan `DB_PASSWORD`).
3. Pastikan folder `uploads/barang/` dan `uploads/bukti/` memiliki izin tulis agar aplikasi dapat menyimpan gambar barang dan bukti pembayaran.
4. Sesuaikan konfigurasi rekening tujuan pada `config/pembayaran.php` menggunakan data pengujian.
5. Jalankan aplikasi melalui `http://localhost/gudangsembako/`.

Gunakan `APP_DEBUG=true` hanya selama pengembangan lokal. Untuk lingkungan production, gunakan `APP_DEBUG=false`.

## Pasang (hosting)
1. Buat database di panel hosting, import `database/db_gudang_sembako.sql` (file ini tidak berisi `CREATE DATABASE`, jadi aman untuk hosting).
2. Buat file `.env` langsung di server (file ini tidak ada di GitHub), isi dengan data database dari hosting dan `APP_DEBUG=false`.
3. Upload seluruh isi project, pastikan `uploads/barang/` dan `uploads/bukti/` bisa ditulis.
4. Sesuaikan rekening tujuan di `config/pembayaran.php`.

## Akun dummy 
Akun dummy untuk keperluan dan penilaian Final Project disediakan secara terpisah melalui dokumen pengumpulan BOC.

note: Pembeli baru juga bisa mendaftar sendiri lewat `register.php`.

## Hak akses
- **admin**: barang, kategori, supplier, pelanggan, kurir, pesanan, pembayaran (verifikasi bukti transfer), barang masuk/keluar
- **pemilik**: dashboard, laporan stok, laporan pesanan (hanya baca, bisa dicetak)
- **pembeli**: katalog + pesan, keranjang, checkout data penerima, pembayaran transfer + upload bukti, riwayat/batalkan pesanan, profil
- **kurir**: daftar pengantaran yang ditugaskan, lihat notifikasi pengantaran, tandai selesai diantar (tanpa chat WhatsApp)

## Penerapan OOP
| Konsep | Lokasi |
|---|---|
| Class & Object | semua file di `classes/`, `controllers/`, `config/database.php`, `helpers/auth.php`, `helpers/cart.php`, `helpers/daa.php` |
| Inheritance | semua model `extends BaseModel`; `Pengurut`/`Pencari` `extends AlgoritmaDAA`; `MergeSort`/`QuickSort`/`BinarySearch`/`LinearSearch` |
| Abstraction | `abstract class BaseModel`, `AlgoritmaDAA`, `Pengurut`, `Pencari`; `interface Algoritma` |
| Encapsulation | atribut `private`/`protected` (`$table`, `$conn`, `$perbandingan`), akses lewat method publik |
| Polymorphism & Overriding | `MergeSort`/`QuickSort` dan `BinarySearch`/`LinearSearch` (method sama, perilaku berbeda) |
| Constructor | `BaseModel`, `Database`, dan semua controller |
| Composition (has-a) | controller memiliki objek model |
| Static method | `Auth::requireLogin()`, `Auth::requireRole()` |
Setiap class sudah diberi komentar `OOP — ...` yang menjelaskan konsep yang dipakai.

## DAA (Desain & Analisis Algoritma)
Ada di **pemilik > Laporan Stok** (`helpers/daa.php`): `interface Algoritma`, `abstract class AlgoritmaDAA`/`Pengurut`/`Pencari`, lalu `MergeSort`, `QuickSort`, `BinarySearch`, `LinearSearch`.
- **Merge Sort** dan **Quick Sort** (Divide & Conquer) untuk mengurutkan barang menurut nama, stok, harga jual, atau nilai aset.
- **Binary Search** untuk mencari nama barang persis, dibandingkan dengan Linear Search.
- Tabel analisis menampilkan jumlah perbandingan, waktu, dan kompleksitas tiap algoritma.

## Keamanan
- Query memakai prepared statement (PDO), password di-hash (`password_hash`), proteksi CSRF, dan pengecekan role di tiap halaman.
- Debug mode nonaktif secara default; detail error hanya masuk ke log server, tidak tampil ke pengguna.
- `.env` tidak ikut repository (lihat `.gitignore`), contoh konfigurasi ada di `.env.example`.

## Catatan
- Stok berkurang otomatis saat pesanan dibuat, dan dikembalikan saat pesanan dibatalkan atau dihapus.
- Alur pembayaran: checkout mengisi nama/no HP/alamat dan memilih bank -> sistem menampilkan rekening tujuan -> pembeli membayar dan mengirim foto bukti -> admin memverifikasi di menu **Pembayaran**.
- Notifikasi pengantaran ditampilkan di halaman pesanan pembeli dan halaman kurir. Fitur chat WhatsApp ke kurir sudah dihilangkan.
- Folder `database/` juga berisi file migrasi khusus untuk database versi lama; instalasi baru cukup memakai `db_gudang_sembako.sql`.

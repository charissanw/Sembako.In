<?php
/**
 * DAA (Desain & Analisis Algoritma) berbasis OOP untuk Gudang Sembako.
 *
 * Struktur class:
 *   interface Algoritma                    <- kontrak: nama(), kompleksitasWaktu(), kompleksitasMemori()
 *     abstract AlgoritmaDAA                <- induk: penghitung perbandingan (encapsulation)
 *       abstract Pengurut                  <- template: urutkan()
 *         MergeSort, QuickSort             <- Divide & Conquer
 *       abstract Pencari                   <- template: cari()
 *         BinarySearch, LinearSearch
 *
 * Polymorphism: kode yang memakai Pengurut/Pencari cukup memanggil urutkan()/cari()
 * tanpa tahu algoritma mana di baliknya.
 */

// OOP — ABSTRACTION: interface = kontrak (hanya nama method, tanpa isi).
// Semua class algoritma wajib mengimplementasikan 3 method ini.
interface Algoritma {
    // Method Overriding: implementasi method dari interface Algoritma
    public function nama();
    public function kompleksitasWaktu();
    public function kompleksitasMemori();
}

// OOP — ABSTRACTION: abstract class (tidak bisa di-new langsung)
// OOP — INHERITANCE: implements Algoritma (realisasi interface); induk Pengurut & Pencari
abstract class AlgoritmaDAA implements Algoritma {
    // OOP — ENCAPSULATION: atribut private, hanya diubah lewat method milik class ini
    private $perbandingan = 0;

    // Getter public: cara membaca atribut private $perbandingan
    public function jumlahPerbandingan() {
        return $this->perbandingan;
    }

    // Encapsulation (protected): hanya class ini dan turunannya yang boleh memanggil
    protected function resetHitungan() {
        $this->perbandingan = 0;
    }

    /** Bandingkan dua baris menurut kolom $key dan hitung 1 perbandingan. */
    // Encapsulation (protected): hanya class ini dan turunannya yang boleh memanggil
    protected function bandingkan(array $a, array $b, $key) {
        $this->perbandingan++;
        $x = $a[$key];
        $y = $b[$key];
        if (is_numeric($x) && is_numeric($y)) {
            return (float) $x <=> (float) $y;
        }
        return strcasecmp((string) $x, (string) $y);
    }
}

/* ===================== PENGURUTAN ===================== */

// OOP — INHERITANCE: extends AlgoritmaDAA (pewarisan bertingkat: Algoritma > AlgoritmaDAA > Pengurut)
// OOP — ABSTRACTION + TEMPLATE METHOD: urutkan() = langkah umum, proses() = langkah khusus di anak
abstract class Pengurut extends AlgoritmaDAA {
    /** Template method: langkah umum di sini, langkah khusus di proses() milik anak. */
    public function urutkan(array $rows, $key, $desc = false) {
        $this->resetHitungan();
        return $this->proses(array_values($rows), $key, (bool) $desc);
    }

    /** Urutkan sambil mengukur waktu. @return array [hasil, ['cmp'=>int, 'ms'=>float]] */
    public function jalankan(array $rows, $key, $desc = false) {
        $t = microtime(true);
        $hasil = $this->urutkan($rows, $key, $desc);
        return [$hasil, ['cmp' => $this->jumlahPerbandingan(), 'ms' => (microtime(true) - $t) * 1000]];
    }

    /** Hasil perbandingan; dibalik bila urut turun. */
    protected function ban(array $a, array $b, $key, $desc) {
        $c = $this->bandingkan($a, $b, $key);
        return $desc ? -$c : $c;
    }

    // OOP — ABSTRACT METHOD: tanpa isi, WAJIB di-override class anak (dasar POLYMORPHISM)
    abstract protected function proses(array $rows, $key, $desc);
}

// OOP — INHERITANCE: extends Pengurut
// OOP — POLYMORPHISM: method yang sama (urutkan/jalankan), perilaku beda tiap class
class MergeSort extends Pengurut {
    // Method Overriding: implementasi method dari interface Algoritma
    public function nama()               { return 'Merge Sort'; }
    public function kompleksitasWaktu()  { return 'O(n log n) semua kasus'; }
    public function kompleksitasMemori() { return 'O(n)'; }

    // Method Overriding: mengisi abstract method proses() milik parent (Polymorphism)
    protected function proses(array $rows, $key, $desc) {
        $n = count($rows);
        if ($n <= 1) {
            return $rows;                                              // kasus dasar
        }
        $mid   = intdiv($n, 2);
        $left  = $this->proses(array_slice($rows, 0, $mid), $key, $desc);  // Divide + Conquer
        $right = $this->proses(array_slice($rows, $mid), $key, $desc);

        $out = [];                                                     // Combine
        $i = $j = 0;
        $nl = count($left);
        $nr = count($right);
        while ($i < $nl && $j < $nr) {
            $out[] = $this->ban($left[$i], $right[$j], $key, $desc) <= 0 ? $left[$i++] : $right[$j++]; // <= : stabil
        }
        while ($i < $nl) { $out[] = $left[$i++]; }
        while ($j < $nr) { $out[] = $right[$j++]; }
        return $out;
    }
}

// OOP — INHERITANCE: extends Pengurut
// OOP — POLYMORPHISM: method yang sama (urutkan/jalankan), perilaku beda tiap class
class QuickSort extends Pengurut {
    // Method Overriding: implementasi method dari interface Algoritma
    public function nama()               { return 'Quick Sort'; }
    public function kompleksitasWaktu()  { return 'rata-rata O(n log n), terburuk O(n²)'; }
    public function kompleksitasMemori() { return 'O(log n)'; }

    // Method Overriding: mengisi abstract method proses() milik parent (Polymorphism)
    protected function proses(array $rows, $key, $desc) {
        $this->urutRentang($rows, 0, count($rows) - 1, $key, $desc);
        return $rows;
    }

    // Pivot median-of-three + partisi 3 arah (< pivot | = pivot | > pivot)
    // Encapsulation (private): method bantu internal, tidak bisa dipanggil dari luar
    private function urutRentang(array &$a, $lo, $hi, $key, $desc) {
        while ($lo < $hi) {
            $pivot = $a[$this->median3($a, $lo, intdiv($lo + $hi, 2), $hi, $key, $desc)];
            $lt = $lo;
            $i  = $lo;
            $gt = $hi;
            while ($i <= $gt) {
                $c = $this->ban($a[$i], $pivot, $key, $desc);
                if ($c < 0) {
                    [$a[$lt], $a[$i]] = [$a[$i], $a[$lt]];
                    $lt++;
                    $i++;
                } elseif ($c > 0) {
                    [$a[$i], $a[$gt]] = [$a[$gt], $a[$i]];
                    $gt--;
                } else {
                    $i++;
                }
            }
            // rekursi pada bagian terkecil, iterasi pada yang terbesar => kedalaman O(log n)
            if ($lt - $lo < $hi - $gt) {
                $this->urutRentang($a, $lo, $lt - 1, $key, $desc);
                $lo = $gt + 1;
            } else {
                $this->urutRentang($a, $gt + 1, $hi, $key, $desc);
                $hi = $lt - 1;
            }
        }
    }

    // Encapsulation (private): method bantu internal, tidak bisa dipanggil dari luar
    private function median3(array $a, $i, $j, $k, $key, $desc) {
        if ($this->ban($a[$i], $a[$j], $key, $desc) < 0) {
            if ($this->ban($a[$j], $a[$k], $key, $desc) < 0) return $j;
            return $this->ban($a[$i], $a[$k], $key, $desc) < 0 ? $k : $i;
        }
        if ($this->ban($a[$i], $a[$k], $key, $desc) < 0) return $i;
        return $this->ban($a[$j], $a[$k], $key, $desc) < 0 ? $k : $j;
    }
}

/* ===================== PENCARIAN ===================== */

// OOP — INHERITANCE: extends AlgoritmaDAA
// OOP — ABSTRACTION + TEMPLATE METHOD: cari() = langkah umum, proses() = langkah khusus di anak
abstract class Pencari extends AlgoritmaDAA {
    /** @return int indeks baris pertama yang cocok, atau -1 */
    public function cari(array $rows, $key, $target) {
        $this->resetHitungan();
        return $this->proses(array_values($rows), $key, [$key => $target]);
    }

    // OOP — ABSTRACT METHOD: tanpa isi, WAJIB di-override class anak (dasar POLYMORPHISM)
    abstract protected function proses(array $rows, $key, array $probe);
}

/** Syarat: $rows sudah terurut naik menurut $key. */
class BinarySearch extends Pencari {
    // Method Overriding: implementasi method dari interface Algoritma
    public function nama()               { return 'Binary Search'; }
    public function kompleksitasWaktu()  { return 'O(log n)'; }
    public function kompleksitasMemori() { return 'O(1)'; }

    // Method Overriding: mengisi abstract method proses() milik parent (Polymorphism)
    protected function proses(array $rows, $key, array $probe) {
        $lo = 0;
        $hi = count($rows) - 1;
        $found = -1;
        while ($lo <= $hi) {
            $mid = intdiv($lo + $hi, 2);
            $c = $this->bandingkan($rows[$mid], $probe, $key);
            if ($c === 0) {
                $found = $mid;
                $hi = $mid - 1;     // lanjut ke kiri: cari kemunculan pertama
            } elseif ($c < 0) {
                $lo = $mid + 1;
            } else {
                $hi = $mid - 1;
            }
        }
        return $found;
    }
}

// OOP — INHERITANCE: extends Pencari
// OOP — POLYMORPHISM: method yang sama (cari), perilaku beda tiap class
class LinearSearch extends Pencari {
    // Method Overriding: implementasi method dari interface Algoritma
    public function nama()               { return 'Linear Search'; }
    public function kompleksitasWaktu()  { return 'O(n)'; }
    public function kompleksitasMemori() { return 'O(1)'; }

    // Method Overriding: mengisi abstract method proses() milik parent (Polymorphism)
    protected function proses(array $rows, $key, array $probe) {
        foreach ($rows as $i => $r) {
            if ($this->bandingkan($r, $probe, $key) === 0) {
                return $i;
            }
        }
        return -1;
    }
}

/** Pabrik sederhana: 'merge' | 'quick' => objek Pengurut. */
// Factory function: mengembalikan objek Pengurut (MergeSort / QuickSort) sesuai pilihan
function daa_pengurut($algo) {
    return $algo === 'quick' ? new QuickSort() : new MergeSort();
}

/* ---- Fungsi pembungkus agar kode lama (stok.php, test-daa.php) tetap jalan ---- */

function daa_run($algo, array $rows, $key, $desc = false) {
    return daa_pengurut($algo)->jalankan($rows, $key, $desc);
}
function merge_sort(array $rows, $key, $desc = false)  { return (new MergeSort())->urutkan($rows, $key, $desc); }
function quick_sort(array $rows, $key, $desc = false)  { return (new QuickSort())->urutkan($rows, $key, $desc); }
function binary_search(array $rows, $key, $target, ?array &$stat = null) {
    $b = new BinarySearch();
    $i = $b->cari($rows, $key, $target);
    $stat = ['cmp' => $b->jumlahPerbandingan()];
    return $i;
}
function linear_search(array $rows, $key, $target, ?array &$stat = null) {
    $l = new LinearSearch();
    $i = $l->cari($rows, $key, $target);
    $stat = ['cmp' => $l->jumlahPerbandingan()];
    return $i;
}

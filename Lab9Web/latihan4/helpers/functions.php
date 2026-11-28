<?php
// Mengubah angka menjadi format Rupiah
function formatRupiah(float $angka): string {
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

// Melakukan escaping string agar aman ditampilkan di HTML
function e(string $nilai): string {
    return htmlspecialchars($nilai, ENT_QUOTES, 'UTF-8');
}

// Memotong teks jika terlalu panjang
function ringkasTeks(string $teks, int $batas = 40): string {
    if (strlen($teks) <= $batas) {
        return $teks;
    }
    return substr($teks, 0, $batas) . '...';
}
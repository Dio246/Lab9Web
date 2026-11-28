<?php
// 1. Mengubah angka menjadi format mata uang Rupiah
function formatRupiah(float $angka): string {
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

// 2. Menghitung nominal potongan diskon (default 10%)
function hitungDiskon(float $harga, float $persen = 10): float {
    return $harga * ($persen / 100);
}

// 3. Memvalidasi format alamat email
function validasiEmail(string $email): bool {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

// 4. Memotong teks panjang menjadi ringkasan
function ringkasTeks(string $teks, int $batasKarakter = 50): string {
    if (strlen($teks) <= $batasKarakter) {
        return $teks;
    }
    return substr($teks, 0, $batasKarakter) . '...';
}

// Helper tambahan untuk mencegah XSS saat mencetak output
function e(string $nilai): string {
    return htmlspecialchars($nilai, ENT_QUOTES, 'UTF-8');
}
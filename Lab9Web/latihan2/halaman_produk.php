<?php
require_once __DIR__ . '/helpers/functions.php';

$hargaAwal = 250000;
$potongan = hitungDiskon($hargaAwal, 20);
$hargaAkhir = $hargaAwal - $potongan;
?>
<h2>Katalog Produk</h2>
<p>Harga Normal: <?= formatRupiah($hargaAwal); ?></p>
<p>Diskon (20%): <?= formatRupiah($potongan); ?></p>
<p><strong>Harga Akhir: <?= formatRupiah($hargaAkhir); ?></strong></p>
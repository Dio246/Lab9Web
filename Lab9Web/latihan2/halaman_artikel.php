<?php
require_once __DIR__ . '/helpers/functions.php';

$artikel = "Modularisasi program dalam PHP sangat membantu pengembang dalam memelihara kode skala besar agar lebih terstruktur.";
$emailPenulis = "penulis@kampus.ac.id";
?>
<h2>Pratinjau Artikel</h2>
<p><?= e(ringkasTeks($artikel, 60)); ?></p>
<p>Email Penulis: <?= e($emailPenulis); ?> 
   (Status: <strong><?= validasiEmail($emailPenulis) ? 'Valid' : 'Tidak Valid'; ?></strong>)
</p>
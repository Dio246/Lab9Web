<?php
// Daftar whitelist rute yang diizinkan (5 rute)
$routes = [
    'dashboard' => __DIR__ . '/views/dashboard.php',
    'user/list' => __DIR__ . '/modules/user/list.php',
    'user/add'  => __DIR__ . '/modules/user/add.php',
    'profil'    => __DIR__ . '/views/profil.php',
    'kontak'    => __DIR__ . '/views/kontak.php',
];

// Ambil parameter 'page' dari URL, default ke 'dashboard'
$page = $_GET['page'] ?? 'dashboard';

// Validasi keamanan: pastikan bertipe string dan ada di dalam whitelist
if (!is_string($page) || !array_key_exists($page, $routes)) {
    http_response_code(404);
    $contentFile = __DIR__ . '/views/404.php';
} else {
    $contentFile = $routes[$page];
}

// Render layout lengkap
require_once __DIR__ . '/views/header.php';
require $contentFile;
require_once __DIR__ . '/views/footer.php';
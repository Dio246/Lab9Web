<?php
ob_start();

// 1. Muat konfigurasi database dan helper sekali saja
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/helpers/functions.php';

// 2. Daftar whitelist rute yang diizinkan
$routes = [
    'dashboard'   => __DIR__ . '/views/dashboard.php',
    'user/list'   => __DIR__ . '/modules/user/list.php',
    'user/add'    => __DIR__ . '/modules/user/add.php',
    'user/edit'   => __DIR__ . '/modules/user/edit.php',
    'user/delete' => __DIR__ . '/modules/user/delete.php',
];

// 3. Ambil parameter 'page' dari URL (default: dashboard)
$page = $_GET['page'] ?? 'dashboard';

// 4. Validasi keamanan rute menggunakan whitelist
if (!is_string($page) || !array_key_exists($page, $routes)) {
    http_response_code(404);
    $contentFile = __DIR__ . '/views/404.php';
} else {
    $contentFile = $routes[$page];
}

// 5. Khusus aksi delete yang langsung redirect, jalankan sebelum HTML dicetak
if ($page === 'user/delete') {
    require $contentFile;
    exit;
}

// 6. Render template header, konten modul, dan footer
require_once __DIR__ . '/views/header.php';
require $contentFile;
require_once __DIR__ . '/views/footer.php';

ob_end_flush();
<?php

// Folder yang bisa ditulis di Vercel hanya /tmp
$dirs = [
    '/tmp/storage/framework/views',
    '/tmp/storage/framework/cache/data',
    '/tmp/storage/framework/sessions',
    '/tmp/storage/logs',
];

foreach ($dirs as $dir) {
    if (!is_dir($dir)) {
        mkdir($dir, 0777, true);
    }
}

// Sajikan file statis (CSS, JS, gambar, font) dari folder public
$publicDir = realpath(__DIR__ . '/../public');
$path = rawurldecode(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH));
$file = $publicDir ? realpath($publicDir . $path) : false;

if (
    $file
    && str_starts_with($file, $publicDir . DIRECTORY_SEPARATOR)
    && is_file($file)
    && strtolower(pathinfo($file, PATHINFO_EXTENSION)) !== 'php'
) {
    $types = [
        'css'   => 'text/css',
        'js'    => 'application/javascript',
        'json'  => 'application/json',
        'svg'   => 'image/svg+xml',
        'png'   => 'image/png',
        'jpg'   => 'image/jpeg',
        'jpeg'  => 'image/jpeg',
        'gif'   => 'image/gif',
        'webp'  => 'image/webp',
        'ico'   => 'image/x-icon',
        'woff'  => 'font/woff',
        'woff2' => 'font/woff2',
        'ttf'   => 'font/ttf',
    ];
    $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
    header('Content-Type: ' . ($types[$ext] ?? 'application/octet-stream'));
    header('Cache-Control: public, max-age=31536000');
    readfile($file);
    exit;
}

$entryFile = realpath(__DIR__ . '/../public/index.php') ?: (__DIR__ . '/../public/index.php');

// [DIAG-BASEPATH] sementara: catat nilai SEBELUM perbaikan
error_log('[DIAG-BASEPATH] before ' . json_encode([
    'method'          => $_SERVER['REQUEST_METHOD'] ?? null,
    'request_uri'     => $_SERVER['REQUEST_URI'] ?? null,
    'script_name'     => $_SERVER['SCRIPT_NAME'] ?? null,
    'script_filename' => $_SERVER['SCRIPT_FILENAME'] ?? null,
    'php_self'        => $_SERVER['PHP_SELF'] ?? null,
]));

// Perbaikan base path: hanya bila runtime mengisi SCRIPT_NAME dengan /api/index.php.
// Tanpa ini Symfony menganggap /api sebagai base URL sehingga Laravel melihat /orders
// alih-alih /api/orders. REQUEST_URI sengaja tidak diubah.
if (($_SERVER['SCRIPT_NAME'] ?? '') === '/api/index.php') {
    $_SERVER['SCRIPT_NAME']     = '/index.php';
    $_SERVER['PHP_SELF']        = '/index.php';
    $_SERVER['SCRIPT_FILENAME'] = $entryFile;
    unset($_SERVER['ORIG_SCRIPT_NAME']);
}

require $entryFile;

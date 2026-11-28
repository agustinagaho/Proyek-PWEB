<?php
# Jika dijalankan dengan "php -S", biarkan file fisik (gambar di uploads, dll.) dilayani langsung
if (PHP_SAPI === 'cli-server') {
    $file = __DIR__ . parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    if (is_file($file) && realpath($file) !== __FILE__) {
        return false;
    }
}

session_start();

# Zona waktu Indonesia (WIB, +7)
date_default_timezone_set('Asia/Jakarta');

# Library dari Composer (Carbon, DOMPDF). Jalankan "composer install" jika folder vendor belum ada.
if (file_exists(__DIR__ . '/vendor/autoload.php')) {
    require_once __DIR__ . '/vendor/autoload.php';
    \Carbon\Carbon::setLocale('id');
}

require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/config/database.php';

# ---------- Router ----------
# /admin/{controller}/{method}/{param}  -> controllers/{Controller}Controller.php
# /{method}/{param}                     -> HomeController (halaman publik)
$uri      = rawurldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
$base     = rawurldecode(base_path());
$route    = trim(substr($uri, strlen($base)), '/');
$segments = $route === '' ? [] : explode('/', $route);

$isAdmin = isset($segments[0]) && $segments[0] === 'admin';

if ($isAdmin) {
    $controllerName = ucfirst($segments[1] ?? 'category') . 'Controller';
    $method         = $segments[2] ?? 'index';
    $params         = array_slice($segments, 3);

    # Halaman admin wajib login, kecuali halaman login itu sendiri
    if ($controllerName !== 'AuthController' && empty($_SESSION['user'])) {
        set_flash('danger', 'Silakan login terlebih dahulu.');
        header('Location: ' . url('admin/auth/login'));
        exit;
    }
} else {
    $controllerName = 'HomeController';
    $method         = $segments[0] ?? 'index';
    $params         = array_slice($segments, 1);
}

$controllerFile = __DIR__ . '/controllers/' . $controllerName . '.php';
if (!preg_match('/^[A-Za-z]+Controller$/', $controllerName) || !file_exists($controllerFile)) {
    http_response_code(404);
    die("Controller {$controllerName} tidak ditemukan.");
}
require_once $controllerFile;

$controller = new $controllerName($pdo);
if (!method_exists($controller, $method) || !is_callable([$controller, $method])) {
    http_response_code(404);
    die("Method {$method} tidak ditemukan.");
}

$controller->$method(...$params);

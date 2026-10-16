<?php
/**
 * Public/index.php - Front Controller (versi minimal untuk preview front-end)
 * Nanti routing diganti dengan Routes/web.php + Controller.
 */

// Folder tempat index.php berada, mis. "/air-advinterior/Public" atau ""
define('BASE_URL', rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\'));

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$path = '/' . trim(substr($path, strlen(BASE_URL)), '/');

switch ($path) {
    case '/':
        require __DIR__ . '/../View/customer/beranda.php';
        break;
    default:
        http_response_code(404);
        echo 'Halaman belum dibuat: ' . htmlspecialchars($path);
}
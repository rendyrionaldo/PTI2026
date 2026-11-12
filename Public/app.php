<?php
/**
 * Public/app.php - Front Controller
 * Semua request masuk lewat sini, lalu diarahkan sesuai Routes/web.php.
 */

session_start();

// Folder tempat app.php berada, mis. "/PTI2026/Public"
define('BASE_URL', rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\'));

// Lokasi folder (sesuaikan jika nama folder di proyek berbeda)
define('VIEW_PATH',       __DIR__ . '/../View/');
define('CONTROLLER_PATH', __DIR__ . '/../Controllers/');

require __DIR__ . '/../Config/helpers.php';

$path   = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$path   = '/' . trim(substr($path, strlen(BASE_URL)), '/');
$method = $_SERVER['REQUEST_METHOD'];

// Do not let browsers restore authenticated pages from cache after logout.
if (
    $path === '/admin' || str_starts_with($path, '/admin/')
    || $path === '/pesanan' || str_starts_with($path, '/pesanan/')
    || $path === '/pembayaran' || str_starts_with($path, '/pembayaran/')
) {
    header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
    header('Pragma: no-cache');
    header('Expires: 0');
}

// Status login (nanti diisi AuthController saat login berhasil)
$isLoggedIn = !empty($_SESSION['user_id']);

// Hapus sesi dan cookie, lalu arahkan pengguna ke halaman login.
if ($path === '/logout') {
    $_SESSION = [];
    $cookie = session_get_cookie_params();
    setcookie(session_name(), '', [
        'expires' => time() - 42000,
        'path' => $cookie['path'],
        'domain' => $cookie['domain'],
        'secure' => $cookie['secure'],
        'httponly' => $cookie['httponly'],
        'samesite' => $cookie['samesite'] ?? 'Lax',
    ]);
    session_destroy();
    header('Location: ' . BASE_URL . '/login');
    exit;
}

// Halaman dan proses yang WAJIB login
$perluLogin = [
    '/pesanan', '/pesanan/edit', '/pembayaran',                     // halaman
    '/pesanan/buat', '/pesanan/update', '/pesanan/batal', '/pesanan/revisi', '/pembayaran/kirim', // proses form
];

if (in_array($path, $perluLogin, true)) {
    wajib_customer();
}

// Ambil daftar route dari file Routes/web.php
$routes  = require __DIR__ . '/../Routes/web.php';
$tujuan  = $routes[$method][$path] ?? null;

if ($tujuan !== null) {
    if (str_contains($tujuan, '@')) {
        // Controller: 'AuthController@login'
        [$kelas, $aksi] = explode('@', $tujuan);
        require CONTROLLER_PATH . $kelas . '.php';
        (new $kelas())->$aksi();
    } else {
        // View langsung
        require VIEW_PATH . $tujuan;
    }
    exit;
}

// Alamat tidak ada di route: tampilkan halaman informasi
$title      = 'Halaman tidak ditemukan';
$activePage = '';
$pesan = $method === 'POST'
    ? 'Form sudah terkirim, tetapi prosesnya belum tersambung ke controller.'
    : 'Halaman "' . $path . '" belum tersedia.';

http_response_code($method === 'POST' ? 200 : 404);
require VIEW_PATH . 'layout/header.php';
?>
<div class="halaman halaman-sempit">
    <div class="panel kosong-besar">
        <h1 class="judul-halaman"><?= e($title) ?></h1>
        <p class="sub"><?= e($pesan) ?></p>
        <a class="tombol tombol-utama" href="<?= url('/') ?>">Kembali ke beranda</a>
    </div>
</div>
<?php require VIEW_PATH . 'layout/footer.php'; ?>

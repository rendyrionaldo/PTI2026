<?php
/**
 * Config/helpers.php
 * Fungsi bantu kecil yang dipakai semua view.
 * Di-include otomatis oleh View/layout/header.php (require_once).
 */

/** Escape output agar aman dari XSS. */
function e($nilai): string
{
    return htmlspecialchars((string) $nilai, ENT_QUOTES, 'UTF-8');
}

/** Buat URL absolut dari path, mis. url('/produk'). */
function url(string $path = '/'): string
{
    return BASE_URL . $path;
}

/** Format angka menjadi Rupiah, mis. 45000 -> Rp 45.000 */
function rupiah($angka): string
{
    return 'Rp ' . number_format((float) $angka, 0, ',', '.');
}

/** URL file di Public/Upload (file contoh, hasil, bukti bayar). */
function upload_url(string $file): string
{
    return BASE_URL . '/Upload/' . rawurlencode($file);
}

/**
 * Tampilkan gambar dari Asset/Gambar.
 * Jika file kosong atau gagal dimuat, tampil ikon pengganti (bukan gambar rusak).
 */
function tampil_gambar(?string $file, string $alt = ''): string
{
    $ikon = '<span class="gambar-kosong" aria-hidden="true"><i class="fa-regular fa-image"></i></span>';
    if (!$file) {
        return $ikon;
    }
    $src = BASE_URL . '/Asset/Gambar/' . rawurlencode($file);
    return '<img src="' . e($src) . '" alt="' . e($alt) . '" loading="lazy" onerror="this.remove()">' . $ikon;
}

function wajib_customer(): void
{
    if (empty($_SESSION['user_id'])) {
        $_SESSION['kembali_ke']  = $_SERVER['REQUEST_URI'];
        $_SESSION['flash_error'] = 'Login dulu untuk melihat pesanan dan membuat pesanan.';
        header('Location: ' . BASE_URL . '/login');
        exit;
    }

    if (($_SESSION['role'] ?? '') !== 'Customer') {
        unset($_SESSION['kembali_ke']);
        $_SESSION['flash_error'] = 'Akun Admin tidak dapat mengakses pesanan customer.';
        header('Location: ' . BASE_URL . '/admin/dashboard');
        exit;
    }
}

/** Halaman admin hanya untuk user dengan role Admin. */
function wajib_admin(): void
{
    if (empty($_SESSION['user_id'])) {
        $_SESSION['kembali_ke']  = $_SERVER['REQUEST_URI'];
        $_SESSION['flash_error'] = 'Login sebagai admin untuk membuka halaman ini.';
        header('Location: ' . BASE_URL . '/login');
        exit;
    }

    if (($_SESSION['role'] ?? '') !== 'Admin') {
        $_SESSION['flash_error'] = 'Akun ini tidak memiliki akses ke halaman admin.';
        header('Location: ' . BASE_URL . '/login');
        exit;
    }
}

/** Label dan kelas lencana untuk sebuah status. */
function lencana_status(string $status): array
{
    $peta = [
        'pending'             => ['Menunggu',           'lencana-tunggu'],
        'revisi'              => ['Revisi',              'lencana-revisi'],
        'diproses'            => ['Diproses',            'lencana-kerja'],
        'desain selesai'      => ['Desain selesai',      'lencana-desain'],
        'dicetak'             => ['Dicetak',             'lencana-cetak'],
        'menunggu_pembayaran' => ['Menunggu pembayaran', 'lencana-tunggu'],
        'menunggu_verifikasi' => ['Menunggu verifikasi', 'lencana-verif'],
        'dikerjakan'          => ['Sedang dikerjakan',   'lencana-kerja'],
        'selesai'             => ['Selesai',             'lencana-selesai'],
        'dibatalkan'          => ['Dibatalkan',          'lencana-batal'],
    ];
    return $peta[$status] ?? [$status, 'lencana-tunggu'];
}

/** Aksi apa yang boleh dilakukan customer pada status tertentu. */
function boleh(string $aksi, string $status): bool
{
    $aturan = [
        'bayar'    => ['menunggu_pembayaran', 'diproses', 'desain selesai'],
        'edit'     => ['menunggu_pembayaran', 'menunggu_verifikasi', 'diproses'],
        'batalkan' => ['menunggu_pembayaran', 'menunggu_verifikasi', 'diproses'],
        'revisi'   => ['diproses', 'desain selesai', 'selesai'],
    ];
    return in_array($status, $aturan[$aksi] ?? [], true);
}
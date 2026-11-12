<?php
/**
 * View/admin/layout/header.php
 * Layout khusus halaman backend admin.
 *
 * Variabel dari controller:
 *   $title      => judul tab
 *   $activePage => key menu yang aktif
 */
require_once __DIR__ . '/../../../Config/helpers.php';

$title      = $title ?? 'Admin';
$activePage = $activePage ?? '';
$username   = $_SESSION['username'] ?? 'Admin';
$role       = $_SESSION['role'] ?? 'Admin';

$flashOk    = $_SESSION['flash_ok'] ?? null;
$flashError = $_SESSION['flash_error'] ?? null;
unset($_SESSION['flash_ok'], $_SESSION['flash_error']);

$menu = [
    'dashboard'  => ['Dashboard',      url('/admin/dashboard'),     'fa-solid fa-gauge-high',   true],
    'produk'     => ['Produk',         url('/admin/produk'),       'fa-solid fa-box-open',     true],
    'admin'      => ['Admin',          url('/admin/admin'),        'fa-solid fa-user-shield',  true],
    'pesanan'    => ['Pesanan',        url('/admin/pesanan'),                       'fa-solid fa-receipt',      true],
    'pembayaran' => ['Pembayaran',     url('/admin/pembayaran'),    'fa-solid fa-credit-card',  true],
    'banner'     => ['Carousel Banner',url('/admin/banner'),      'fa-solid fa-images',       true],
    'tentang'    => ['Tentang Adv',    url('/admin/tentang-adv'),  'fa-solid fa-circle-info',  true],
    'vidio'      => ['Video',          url('/admin/vidio'),        'fa-solid fa-video',        true],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title) ?> | Admin Air_Advinterior</title>

    <link rel="stylesheet" href="<?= BASE_URL ?>/Asset/CSS/back_style.css?v=20261112-7">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body class="admin-body">

<header class="admin-topbar">
    <a class="admin-brand" href="<?= url('/admin/dashboard') ?>">
        <span class="brand-badge">AR</span>
        <span class="brand-text">Air_Advinterior</span>
    </a>
    <p class="admin-tagline">Jasa Desain Grafis<br>dan Percetakan</p>
</header>

<div class="admin-shell">
    <aside class="admin-sidebar">
        <nav class="sidebar-nav" aria-label="Menu admin">
            <?php foreach ($menu as $key => [$label, $link, $icon, $enabled]): ?>
                <a href="<?= $link === '#' ? '#' : $link ?>"
                   class="sidebar-link <?= $activePage === $key ? 'is-active' : '' ?> <?= $enabled ? '' : 'is-disabled' ?>"
                   <?= $enabled ? '' : 'aria-disabled="true" title="Belum tersedia"' ?>>
                    <i class="<?= $icon ?>" aria-hidden="true"></i>
                    <span><?= e($label) ?></span>
                </a>
            <?php endforeach; ?>
        </nav>

        <div class="sidebar-foot">
            <div class="admin-user">
                <span class="user-avatar"><?= e(mb_strtoupper(mb_substr($username, 0, 1))) ?></span>
                <span class="user-meta">
                    <strong><?= e($username) ?></strong>
                    <small><?= e($role) ?></small>
                </span>
            </div>
            <a class="logout-btn" href="<?= url('/logout') ?>" title="Logout" aria-label="Logout">
                <i class="fa-solid fa-right-from-bracket" aria-hidden="true"></i>
            </a>
        </div>
    </aside>

    <div class="admin-main">
        <main class="admin-content">
            <?php if ($flashOk): ?>
                <div class="admin-alert admin-alert-ok" role="status">
                    <i class="fa-solid fa-circle-check" aria-hidden="true"></i>
                    <span><?= e($flashOk) ?></span>
                </div>
            <?php endif; ?>

            <?php if ($flashError): ?>
                <div class="admin-alert admin-alert-error" role="alert">
                    <i class="fa-solid fa-circle-exclamation" aria-hidden="true"></i>
                    <span><?= e($flashError) ?></span>
                </div>
            <?php endif; ?>

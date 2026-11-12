<?php
/**
 * View/layout/header.php
 * Variabel dari controller / view:
 *   $title      => judul halaman (opsional)
 *   $activePage => 'beranda' | 'produk' | 'pesanan' | 'tentang'
 *   $isLoggedIn => bool (opsional)
 */
require_once __DIR__ . '/../../Config/helpers.php';

$title      = $title ?? 'Air_Advinterior';
$activePage = $activePage ?? '';
$isLoggedIn = $isLoggedIn ?? !empty($_SESSION['user_id']);
$flashOk    = $_SESSION['flash_ok'] ?? null;
$flashError = $_SESSION['flash_error'] ?? null;
unset($_SESSION['flash_ok'], $_SESSION['flash_error']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($title) ?> | Air_Advinterior</title>

    <link rel="stylesheet" href="<?= BASE_URL ?>/Asset/CSS/style.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/Asset/CSS/front_style.css?v=20261028-2">
    <link rel="stylesheet" href="<?= BASE_URL ?>/Asset/CSS/front_pages.css?v=20261112-2">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>

<header class="site-header">
    <div class="header-top">
        <a href="<?= BASE_URL ?>/" class="brand">
            <span class="brand-mark" aria-hidden="true">
                <img class="brand-logo" src="<?= BASE_URL ?>/Asset/Gambar/logo.jpg" alt="" onerror="this.hidden = true">
            </span>
            <span class="brand-name">Air_Advinterior</span>
        </a>
        <p class="header-tagline">Jasa Desain Grafis dan Percetakan</p>
    </div>

    <?php require __DIR__ . '/navbar.php'; ?>
</header>

<main>
    <?php if ($flashOk || $flashError): ?>
        <div class="flash-message <?= $flashError ? 'flash-message-error' : 'flash-message-ok' ?>"
             role="<?= $flashError ? 'alert' : 'status' ?>">
            <i class="fa-solid <?= $flashError ? 'fa-circle-exclamation' : 'fa-circle-check' ?>" aria-hidden="true"></i>
            <span><?= e($flashError ?? $flashOk) ?></span>
        </div>
    <?php endif; ?>
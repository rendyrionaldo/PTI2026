<?php
/**
 * View/layout/navbar.php
 * Di-include oleh header.php, memakai $activePage dan $isLoggedIn.
 */
$activePage = $activePage ?? '';
$isLoggedIn = $isLoggedIn ?? false;

$menu = [
    'beranda' => ['Beranda',      '/'],
    'produk'  => ['Produk',       '/produk'],
    'pesanan' => ['Pesanan',      '/pesanan'],
    'tentang' => ['Tentang Kami', '/tentang-kami'],
];
?>
<nav class="main-nav">
    <div class="nav-inner">
        <button class="nav-toggle" aria-label="Buka menu"><i class="fa-solid fa-bars"></i></button>

        <div class="nav-menu">
            <ul class="nav-list">
                <?php foreach ($menu as $key => [$label, $url]): ?>
                    <li>
                        <a href="<?= BASE_URL . $url ?>"
                           class="<?= $activePage === $key ? 'active' : '' ?>"><?= $label ?></a>
                    </li>
                <?php endforeach; ?>
            </ul>

            <ul class="nav-list nav-auth">
                <?php if ($isLoggedIn): ?>
                    <li><a href="<?= BASE_URL ?>/logout">Logout</a></li>
                <?php else: ?>
                    <li><a href="<?= BASE_URL ?>/login">Login</a></li>
                    <li><a href="<?= BASE_URL ?>/register">Daftar</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
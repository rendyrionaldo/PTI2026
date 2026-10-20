<?php
/**
 * View/layout/navbar.php
 * Di-include oleh header.php, memakai $activePage dan $isLoggedIn.
 */
$activePage = $activePage ?? '';
$isLoggedIn = $isLoggedIn ?? false;

$menu = [
    'beranda' => ['Beranda',      '/',             'fa-house'],
    'produk'  => ['Produk',       '/produk',       'fa-box-open'],
    'pesanan' => ['Pesanan',      '/pesanan',      'fa-receipt'],
    'tentang' => ['Tentang Kami', '/tentang-kami', 'fa-circle-info'],
];
?>
<nav class="main-nav" aria-label="Navigasi utama">
    <div class="nav-inner">
        <button class="nav-toggle" type="button" aria-label="Buka menu" aria-expanded="false" aria-controls="navMenu">
            <i class="fa-solid fa-bars" aria-hidden="true"></i>
        </button>

        <div class="nav-menu" id="navMenu">
            <ul class="nav-list">
                <?php foreach ($menu as $key => [$label, $url, $ikon]): ?>
                    <li>
                        <a href="<?= BASE_URL . $url ?>"
                           class="<?= $activePage === $key ? 'active' : '' ?>"
                           <?= $activePage === $key ? 'aria-current="page"' : '' ?>>
                            <i class="fa-solid <?= e($ikon) ?>" aria-hidden="true"></i>
                            <?= e($label) ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>

            <ul class="nav-list nav-auth">
                <?php if ($isLoggedIn): ?>
                    <li><a href="<?= BASE_URL ?>/logout"><i class="fa-solid fa-arrow-right-from-bracket" aria-hidden="true"></i> Logout</a></li>
                <?php else: ?>
                    <li><a href="<?= BASE_URL ?>/login"><i class="fa-solid fa-arrow-right-to-bracket" aria-hidden="true"></i> Login</a></li>
                    <li><a class="auth-daftar" href="<?= BASE_URL ?>/register"><i class="fa-solid fa-user-plus" aria-hidden="true"></i> Daftar</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
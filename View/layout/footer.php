</main>

<footer class="site-footer">
    <div class="footer-main">
        <div class="footer-brand">
            <a href="<?= BASE_URL ?>/" class="brand">
                <span class="brand-mark" aria-hidden="true">
                    <img class="brand-logo" src="<?= BASE_URL ?>/Asset/Gambar/logo.png" alt="" onerror="this.hidden = true">
                </span>
                <span class="brand-name">Air_Advinterior</span>
            </a>
            <p class="follow-label">Follow us :</p>
            <div class="social-links">
                <a href="#" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
                <a href="#" aria-label="Facebook"><i class="fa-brands fa-facebook"></i></a>
                <a href="#" aria-label="WhatsApp"><i class="fa-brands fa-whatsapp"></i></a>
                <a href="#" aria-label="X"><i class="fa-brands fa-x-twitter"></i></a>
            </div>
        </div>

        <div class="footer-menu-wrap">
            <nav class="footer-menu" aria-label="Navigasi footer">
                <h4>Menu</h4>
                <a href="<?= BASE_URL ?>/">Beranda</a>
                <a href="<?= BASE_URL ?>/produk">Produk</a>
                <a href="<?= BASE_URL ?>/pesanan">Pesanan</a>
                <a href="<?= BASE_URL ?>/tentang-kami">Tentang Kami</a>
            </nav>
            <?php if (empty($isLoggedIn)): ?>
                <div class="footer-auth">
                    <a href="<?= BASE_URL ?>/login" class="btn btn-teal">Login</a>
                    <a href="<?= BASE_URL ?>/register" class="btn btn-teal">Daftar</a>
                </div>
            <?php endif; ?>
        </div>

        <div class="footer-info">
            <p class="footer-tagline">Jasa Desain Grafis dan Percetakan</p>
            <p>Menyediakan berbagai layanan dan produk di bidang percetakan yang berkualitas dan terpercaya</p>
        </div>
    </div>

    <div class="footer-bottom">
        &copy; <?= date('Y') ?> Toko Air Advintor. All Rights Reserved.<br>
        Developer By Rendy Rionaldo &amp; Waliyal Huzan
    </div>
</footer>

<script src="<?= BASE_URL ?>/Asset/JS/slider.js"></script>
<script src="<?= BASE_URL ?>/Asset/JS/halaman.js"></script>
</body>
</html>
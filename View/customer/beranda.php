<?php
/**
 * View/customer/beranda.php
 * Data dari controller (StoreController / BannerController):
 *   $banners => array of ['gambar' => 'banner1.jpg', 'judul' => '...']
 *   $arsip   => array of ['gambar' => 'arsip1.jpg',  'judul' => '...']
 * Jika kosong, ditampilkan placeholder agar layout tetap terlihat.
 */
$title      = 'Beranda';
$activePage = 'beranda';

$banners = $banners ?? [];
$arsip   = $arsip   ?? [];

if (empty($banners)) {
    $banners = [['gambar' => 'banner-default.jpg', 'judul' => 'Banner']];
}
if (empty($arsip)) {
    $arsip = array_fill(0, 4, ['gambar' => 'arsip-placeholder.png', 'judul' => 'Arsip']);
}

require __DIR__ . '/../layout/header.php';
?>

<!-- ===== SLIDER BANNER ===== -->
<section class="slider" aria-label="Banner">
    <div class="slider-track">
        <?php foreach ($banners as $b): ?>
            <div class="slide">
                <img src="<?= BASE_URL ?>/Asset/Gambar/<?= htmlspecialchars($b['gambar']) ?>"
                     alt="<?= htmlspecialchars($b['judul']) ?>">
            </div>
        <?php endforeach; ?>
    </div>

    <button class="slider-btn prev" aria-label="Sebelumnya"><i class="fa-solid fa-chevron-left"></i></button>
    <button class="slider-btn next" aria-label="Berikutnya"><i class="fa-solid fa-chevron-right"></i></button>
    <div class="slider-dots"></div>
</section>

<!-- ===== ARSIP ===== -->
<section class="arsip">
    <h2 class="section-title">Arsip</h2>

    <div class="arsip-grid">
        <?php foreach ($arsip as $a): ?>
            <div class="arsip-card">
                <img src="<?= BASE_URL ?>/Asset/Gambar/<?= htmlspecialchars($a['gambar']) ?>"
                     alt="<?= htmlspecialchars($a['judul']) ?>">
            </div>
        <?php endforeach; ?>
    </div>
</section>

<?php require __DIR__ . '/../layout/footer.php'; ?>
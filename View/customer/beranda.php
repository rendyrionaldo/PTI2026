<?php
/**
 * View/customer/beranda.php
 * Data dari controller:
 *   $banners => array of ['gambar' => 'banner1.jpg', 'judul' => '...']
 *   $arsip   => active videos with ['url', 'url_langsung', 'judul', 'tanggal']
 */
$title      = 'Beranda';
$activePage = 'beranda';

$banners = is_array($banners ?? null)
    ? array_values(array_filter($banners, static function ($item) {
        return is_array($item) && !empty($item['gambar']);
    }))
    : [];
$arsip   = is_array($arsip ?? null)
    ? array_values(array_filter($arsip, static function ($item) { return is_array($item) && !empty($item['url']); }))
    : [];

require __DIR__ . '/../layout/header.php';
?>

<!-- ===== SLIDER BANNER ===== -->
<section class="slider" aria-label="Banner">
    <div class="slider-track">
        <?php if ($banners): ?>
            <?php foreach ($banners as $b): ?>
                <div class="slide">
                    <img src="<?= url('/Asset/Gambar/' . rawurlencode((string) ($b['gambar'] ?? ''))) ?>"
                         alt="<?= e($b['judul'] ?? 'Banner Air_Advinterior') ?>">
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="slide banner-placeholder" aria-hidden="true"></div>
        <?php endif; ?>
    </div>

    <div class="banner-shade" aria-hidden="true"></div>
    <div class="banner-welcome">
        <p>Selamat datang di <span>Air_Advinterior</span></p>
    </div>

    <?php if (count($banners) > 1): ?>
        <button class="slider-btn prev" type="button" aria-label="Sebelumnya"><i class="fa-solid fa-chevron-left"></i></button>
        <button class="slider-btn next" type="button" aria-label="Berikutnya"><i class="fa-solid fa-chevron-right"></i></button>
        <div class="slider-dots"></div>
    <?php endif; ?>
</section>

<section class="beranda-intro" aria-label="Tentang layanan">
    <span class="beranda-intro-label">Karya yang berkesan dimulai di sini</span>
    <p>
        Air_Advinterior menyediakan jasa desain grafis dan percetakan untuk kebutuhan personal maupun bisnis.
        Temukan inspirasi dari video promosi kami dan pilih layanan yang sesuai dengan kebutuhan Anda.
    </p>
</section>

<!-- ===== ARSIP ===== -->
<section class="arsip">
    <div class="arsip-heading">
        <h2 class="section-title">Arsip Video</h2>
        <p>Kumpulan video promosi dan inspirasi produk dari Air_Advinterior.</p>
    </div>

    <?php if ($arsip): ?>
        <div class="arsip-grid">
            <?php foreach ($arsip as $a): ?>
                <article class="arsip-card">
                    <?php if (!empty($a['url_langsung'])): ?>
                        <video controls preload="metadata" playsinline>
                            <source src="<?= e($a['url']) ?>">
                            Browser Anda tidak mendukung pemutar video.
                        </video>
                    <?php else: ?>
                        <iframe src="<?= e($a['url']) ?>"
                                title="<?= e($a['judul'] ?? 'Video promosi') ?>"
                                loading="lazy"
                                referrerpolicy="strict-origin-when-cross-origin"
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                allowfullscreen></iframe>
                    <?php endif; ?>
                    <div class="arsip-copy">
                        <span class="arsip-label"><i class="fa-solid fa-bullhorn" aria-hidden="true"></i> Konten promosi</span>
                        <h3><?= e($a['judul'] ?? 'Video promosi') ?></h3>
                        <p>Tonton video promosi kami untuk melihat contoh produk, layanan, dan inspirasi desain cetak.</p>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <p class="arsip-kosong"><i class="fa-solid fa-video" aria-hidden="true"></i>Video promosi akan tampil di sini setelah tersedia.</p>
    <?php endif; ?>
</section>

<?php require __DIR__ . '/../layout/footer.php'; ?>
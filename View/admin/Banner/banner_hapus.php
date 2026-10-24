<?php
/**
 * Konfirmasi hapus banner.
 *
 * Data dari BannerController@hapus:
 *   $product => baris banner yang akan dihapus
 */
$title      = 'Hapus Banner';
$activePage = 'banner';

$error = $error ?? null;

require __DIR__ . '/../layout/header.php';
?>

<div class="page-head">
    <div>
        <h1 class="page-title">Hapus Banner</h1>
        <p class="page-sub">Tindakan ini akan menghapus banner dan gambar dari server.</p>
    </div>
    <a class="btn btn-ghost" href="<?= url('/admin/banner') ?>">
        <i class="fa-solid fa-arrow-left" aria-hidden="true"></i>
        Kembali
    </a>
</div>

<div class="admin-card confirm-card">
    <div class="confirm-visual">
        <div class="product-thumb">
            <?php if (!empty($product['file_banner'])): ?>
                <img src="<?= BASE_URL ?>/Asset/Gambar/<?= rawurlencode(basename($product['file_banner'])) ?>"
                     alt="<?= e($product['judul_banner']) ?>"
                     onerror="this.style.display='none';this.nextElementSibling.style.display='grid'">
                <span class="thumb-empty" style="display:none">
                    <i class="fa-regular fa-image" aria-hidden="true"></i>
                </span>
            <?php else: ?>
                <span class="thumb-empty"><i class="fa-regular fa-image" aria-hidden="true"></i></span>
            <?php endif; ?>
        </div>
        <div>
            <h3><?= e($product['judul_banner']) ?></h3>
            <p>ID #<?= (int) $product['id_banner'] ?></p>
        </div>
    </div>

    <?php if ($error): ?>
        <div class="admin-alert admin-alert-error" style="margin:0 22px 18px" role="alert">
            <i class="fa-solid fa-circle-exclamation" aria-hidden="true"></i>
            <span><?= e($error) ?></span>
        </div>
    <?php endif; ?>

    <div class="confirm-note">
        <i class="fa-solid fa-triangle-exclamation" aria-hidden="true"></i>
        <span>Banner yang dihapus tidak bisa dikembalikan. Pastikan banner ini memang sudah tidak digunakan.</span>
    </div>

    <form method="post" action="<?= url('/admin/banner/destroy') ?>"
          onsubmit="return confirm('Hapus banner ini secara permanen?');">
        <input type="hidden" name="id_banner" value="<?= (int) $product['id_banner'] ?>">

        <div class="form-actions">
            <a class="btn btn-ghost" href="<?= url('/admin/banner') ?>">Batal</a>
            <button type="submit" class="btn btn-danger">
                <i class="fa-solid fa-trash" aria-hidden="true"></i>
                Ya, Hapus Banner
            </button>
        </div>
    </form>
</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>

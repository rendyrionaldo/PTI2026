<?php
/**
 * View/admin/Produk/produk_hapus.php
 * Konfirmasi hapus produk.
 *
 * Data dari ProductController@hapus:
 *   $product => baris produk yang akan dihapus
 */
$title      = 'Hapus Produk';
$activePage = 'produk';

$error = $error ?? null;

require __DIR__ . '/../layout/header.php';
?>

<div class="page-head">
    <div>
        <h1 class="page-title">Hapus Produk</h1>
        <p class="page-sub">Tindakan ini akan menghapus produk dan gambar dari server.</p>
    </div>
    <a class="btn btn-ghost" href="<?= url('/admin/produk') ?>">
        <i class="fa-solid fa-arrow-left" aria-hidden="true"></i>
        Kembali
    </a>
</div>

<div class="admin-card confirm-card">
    <div class="confirm-visual">
        <div class="product-thumb">
            <?php if (!empty($product['gambar'])): ?>
                <img src="<?= BASE_URL ?>/Asset/Gambar/<?= rawurlencode(basename($product['gambar'])) ?>"
                     alt="<?= e($product['nama_produk']) ?>"
                     onerror="this.style.display='none';this.nextElementSibling.style.display='grid'">
                <span class="thumb-empty" style="display:none">
                    <i class="fa-regular fa-image" aria-hidden="true"></i>
                </span>
            <?php else: ?>
                <span class="thumb-empty"><i class="fa-regular fa-image" aria-hidden="true"></i></span>
            <?php endif; ?>
        </div>
        <div>
            <h3><?= e($product['nama_produk']) ?></h3>
            <p>ID #<?= (int) $product['id_produk'] ?> &middot; <?= rupiah($product['harga']) ?></p>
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
        <span>Produk yang dihapus tidak bisa dikembalikan. Pastikan produk ini memang sudah tidak dijual.</span>
    </div>

    <form method="post" action="<?= url('/admin/produk/destroy') ?>"
          onsubmit="return confirm('Hapus produk ini secara permanen?');">
        <input type="hidden" name="id_produk" value="<?= (int) $product['id_produk'] ?>">

        <div class="form-actions">
            <a class="btn btn-ghost" href="<?= url('/admin/produk') ?>">Batal</a>
            <button type="submit" class="btn btn-danger">
                <i class="fa-solid fa-trash" aria-hidden="true"></i>
                Ya, Hapus Produk
            </button>
        </div>
    </form>
</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>

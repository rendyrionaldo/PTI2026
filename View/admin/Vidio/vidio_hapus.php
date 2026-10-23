<?php
$title      = 'Hapus Video';
$activePage = 'vidio';
$error      = $error ?? null;

require __DIR__ . '/../layout/header.php';
?>
<div class="page-head">
    <div>
        <h1 class="page-title">Hapus Video</h1>
        <p class="page-sub">Hapus video dari daftar beranda.</p>
    </div>
    <a class="btn btn-ghost" href="<?= url('/admin/vidio') ?>">
        <i class="fa-solid fa-arrow-left" aria-hidden="true"></i>
        Kembali
    </a>
</div>

<div class="admin-card confirm-card">
    <div class="confirm-visual">
        <div>
            <h3><?= e($product['judul']) ?></h3>
            <p>ID #<?= (int) $product['id_video'] ?></p>
            <a href="<?= e($product['file_video']) ?>" target="_blank" rel="noopener noreferrer">
                <?= e($product['file_video']) ?>
            </a>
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
        <span>Video yang dihapus tidak dapat dikembalikan.</span>
    </div>

    <form method="post" action="<?= url('/admin/vidio/destroy') ?>"
          onsubmit="return confirm('Hapus video ini secara permanen?');">
        <input type="hidden" name="id_video" value="<?= (int) $product['id_video'] ?>">
        <div class="form-actions">
            <a class="btn btn-ghost" href="<?= url('/admin/vidio') ?>">Batal</a>
            <button type="submit" class="btn btn-danger">
                <i class="fa-solid fa-trash" aria-hidden="true"></i>
                Ya, Hapus Video
            </button>
        </div>
    </form>
</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>

<?php
$title      = 'Edit Video';
$activePage = 'vidio';
$error      = $error ?? null;

require __DIR__ . '/../layout/header.php';
?>
<div class="page-head">
    <div>
        <h1 class="page-title">Edit Video</h1>
        <p class="page-sub">Perbarui judul atau link video #<?= (int) $product['id_video'] ?>.</p>
    </div>
    <a class="btn btn-ghost" href="<?= url('/admin/vidio') ?>">
        <i class="fa-solid fa-arrow-left" aria-hidden="true"></i>
        Kembali
    </a>
</div>

<div class="admin-card form-card">
    <form method="post" action="<?= url('/admin/vidio/update') ?>">
        <input type="hidden" name="id_video" value="<?= (int) $product['id_video'] ?>">
        <div class="form-body">
            <?php if ($error): ?>
                <div class="admin-alert admin-alert-error" role="alert">
                    <i class="fa-solid fa-circle-exclamation" aria-hidden="true"></i>
                    <span><?= e($error) ?></span>
                </div>
            <?php endif; ?>
            <div class="form-grid">
                <div class="form-field">
                    <label class="form-label" for="judul">Judul Video</label>
                    <input class="admin-input" type="text" id="judul" name="judul"
                           value="<?= e($product['judul'] ?? '') ?>" maxlength="255" required autofocus>
                </div>
                <div class="form-field full">
                    <label class="form-label" for="file_video">Link Video</label>
                    <input class="admin-input" type="url" id="file_video" name="file_video"
                           value="<?= e($product['file_video'] ?? '') ?>" required>
                    <small>Tempel link YouTube atau URL langsung ke file MP4, WEBM, atau OGV.</small>
                </div>
            </div>
        </div>
        <div class="form-actions">
            <a class="btn btn-ghost" href="<?= url('/admin/vidio') ?>">Batal</a>
            <button type="submit" class="btn btn-primary">
                <i class="fa-solid fa-floppy-disk" aria-hidden="true"></i>
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>

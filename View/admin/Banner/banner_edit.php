<?php
/**
 * View/admin/Banner/banner_edit.php
 * Form edit banner.
 *
 * Data dari BannerController@edit / @update:
 *   $product => baris banner dari database
 *   $error   => pesan validasi
 */
$title      = 'Edit Banner';
$activePage = 'banner';

$error = $error ?? null;

require __DIR__ . '/../layout/header.php';
?>

<div class="page-head">
    <div>
        <h1 class="page-title">Edit Banner</h1>
        <p class="page-sub">Perbarui data banner #<?= (int) $product['id_banner'] ?>.</p>
    </div>
    <a class="btn btn-ghost" href="<?= url('/admin/banner') ?>">
        <i class="fa-solid fa-arrow-left" aria-hidden="true"></i>
        Kembali
    </a>
</div>

<div class="admin-card form-card">
    <form method="post" action="<?= url('/admin/banner/update') ?>" enctype="multipart/form-data">
        <input type="hidden" name="id_banner" value="<?= (int) $product['id_banner'] ?>">

        <div class="form-body">
            <?php if ($error): ?>
                <div class="admin-alert admin-alert-error" role="alert">
                    <i class="fa-solid fa-circle-exclamation" aria-hidden="true"></i>
                    <span><?= e($error) ?></span>
                </div>
            <?php endif; ?>

            <div class="form-grid">
                <div class="form-field">
                    <label class="form-label" for="tema">Tema</label>
                    <input class="admin-input" type="text" id="judul_banner" name="judul_banner"
                           value="<?= e($product['judul_banner'] ?? '') ?>"
                           maxlength="255" required autofocus>
                </div>
                <div class="form-field full">
                    <span class="form-label">Gambar Banner</span>

                    <?php if (!empty($product['file_banner'])): ?>
                        <div class="existing-image">
                            <div class="product-thumb">
                                <img src="<?= BASE_URL ?>/Asset/Gambar/<?= rawurlencode(basename($product['file_banner'])) ?>"
                                     alt="<?= e($product['judul_banner']) ?>">
                            </div>
                            <div class="meta">
                                Gambar saat ini<br>
                                <strong><?= e(basename($product['file_banner'])) ?></strong>
                            </div>
                        </div>
                    <?php endif; ?>

                    <label class="file-drop" for="gambar">
                        <span class="file-drop-icon"><i class="fa-solid fa-cloud-arrow-up" aria-hidden="true"></i></span>
                        <span class="file-drop-text">
                            <strong data-nama-file>Pilih gambar baru (opsional)</strong>
                            <small>Kosongkan jika tidak ingin mengganti gambar.</small>
                        </span>
                        <input type="file" id="gambar" name="gambar" accept=".jpg,.jpeg,.png,.webp">
                    </label>
                    <img id="previewGambar" class="image-preview" alt="Pratinjau gambar" hidden>
                </div>
            </div>
        </div>

        <div class="form-actions">
            <a class="btn btn-ghost" href="<?= url('/admin/banner') ?>">Batal</a>
            <button type="submit" class="btn btn-primary">
                <i class="fa-solid fa-floppy-disk" aria-hidden="true"></i>
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>

<script>
document.getElementById('gambar')?.addEventListener('change', function () {
    const file = this.files[0];
    const preview = document.getElementById('previewGambar');
    const label = document.querySelector('[data-nama-file]');

    if (!file) {
        preview.hidden = true;
        if (label) label.textContent = 'Pilih gambar baru (opsional)';
        return;
    }

    if (label) label.textContent = file.name;
    preview.src = URL.createObjectURL(file);
    preview.hidden = false;
});
</script>

<?php require __DIR__ . '/../layout/footer.php'; ?>

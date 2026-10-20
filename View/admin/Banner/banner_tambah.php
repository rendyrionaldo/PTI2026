<?php
/**
 * Form tambah banner.
 *
 * Data dari BannerController@create / @store:
 *   $error => pesan validasi
 *   $old   => nilai form yang sudah dikirim
 */
$title      = 'Tambah Banner';
$activePage = 'banner';

$error = $error ?? null;
$old   = $old ?? ['judul_banner' => ''];

require __DIR__ . '/../layout/header.php';
?>

<div class="page-head">
    <div>
        <h1 class="page-title">Tambah Banner</h1>
        <p class="page-sub">Isi data banner sesuai kolom tabel <code>banner</code>.</p>
    </div>
    <a class="btn btn-ghost" href="<?= url('/admin/banner') ?>">
        <i class="fa-solid fa-arrow-left" aria-hidden="true"></i>
        Kembali
    </a>
</div>

<div class="admin-card form-card">
    <form method="post" action="<?= url('/admin/banner/simpan') ?>" enctype="multipart/form-data">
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
                           value="<?= e($old['judul_banner'] ?? '') ?>"
                           maxlength="255" required autofocus>
                </div>

                <div class="form-field full">
                    <span class="form-label">Gambar Banner</span>
                    <label class="file-drop" for="file_banner">
                        <span class="file-drop-icon"><i class="fa-solid fa-cloud-arrow-up" aria-hidden="true"></i></span>
                        <span class="file-drop-text">
                            <strong data-nama-file>Pilih gambar atau seret ke sini</strong>
                            <small>JPG, PNG, atau WEBP. Maksimal 5 MB.</small>
                        </span>
                        <input type="file" id="file_banner" name="gambar" accept=".jpg,.jpeg,.png,.webp" required>
                    </label>
                    <img id="previewGambar" class="image-preview" alt="Pratinjau gambar" hidden>
                </div>
            </div>
        </div>

        <div class="form-actions">
            <a class="btn btn-ghost" href="<?= url('/admin/banner') ?>">Batal</a>
            <button type="submit" class="btn btn-primary">
                <i class="fa-solid fa-floppy-disk" aria-hidden="true"></i>
                Simpan Banner
            </button>
        </div>
    </form>
</div>

<script>
document.getElementById('file_banner')?.addEventListener('change', function () {
    const file = this.files[0];
    const preview = document.getElementById('previewGambar');
    const label = document.querySelector('[data-nama-file]');

    if (!file) {
        preview.hidden = true;
        if (label) label.textContent = 'Pilih gambar atau seret ke sini';
        return;
    }

    if (label) label.textContent = file.name;
    preview.src = URL.createObjectURL(file);
    preview.hidden = false;
});
</script>

<?php require __DIR__ . '/../layout/footer.php'; ?>

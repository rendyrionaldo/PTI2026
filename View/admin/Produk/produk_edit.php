<?php
/**
 * View/admin/Produk/produk_edit.php
 * Form edit produk.
 *
 * Data dari ProductController@edit / @update:
 *   $product => baris produk dari database
 *   $error   => pesan validasi
 */
$title      = 'Edit Produk';
$activePage = 'produk';

$error = $error ?? null;

require __DIR__ . '/../layout/header.php';
?>

<div class="page-head">
    <div>
        <h1 class="page-title">Edit Produk</h1>
        <p class="page-sub">Perbarui data produk #<?= (int) $product['id_produk'] ?>.</p>
    </div>
    <a class="btn btn-ghost" href="<?= url('/admin/produk') ?>">
        <i class="fa-solid fa-arrow-left" aria-hidden="true"></i>
        Kembali
    </a>
</div>

<div class="admin-card form-card">
    <form method="post" action="<?= url('/admin/produk/update') ?>" enctype="multipart/form-data">
        <input type="hidden" name="id_produk" value="<?= (int) $product['id_produk'] ?>">

        <div class="form-body">
            <?php if ($error): ?>
                <div class="admin-alert admin-alert-error" role="alert">
                    <i class="fa-solid fa-circle-exclamation" aria-hidden="true"></i>
                    <span><?= e($error) ?></span>
                </div>
            <?php endif; ?>

            <div class="form-grid">
                <div class="form-field">
                    <label class="form-label" for="nama_produk">Nama Produk</label>
                    <input class="admin-input" type="text" id="nama_produk" name="nama_produk"
                           value="<?= e($product['nama_produk'] ?? '') ?>"
                           maxlength="150" required autofocus>
                </div>

                <div class="form-field">
                    <label class="form-label" for="harga">Harga <span>(Rupiah)</span></label>
                    <input class="admin-input" type="number" id="harga" name="harga"
                           value="<?= e($product['harga'] ?? '') ?>"
                           min="1" step="1" required>
                </div>

                <div class="form-field full">
                    <label class="form-label" for="deskripsi">Deskripsi <span>(maks. 500 karakter)</span></label>
                    <textarea class="admin-textarea" id="deskripsi" name="deskripsi"
                              maxlength="500" rows="4"
                              placeholder="Jelaskan bahan, ukuran, dan detail produk..."><?= e($product['deskripsi'] ?? '') ?></textarea>
                </div>

                <div class="form-field full">
                    <span class="form-label">Gambar Produk</span>

                    <?php if (!empty($product['gambar'])): ?>
                        <div class="existing-image">
                            <div class="product-thumb">
                                <img src="<?= BASE_URL ?>/Asset/Gambar/<?= rawurlencode(basename($product['gambar'])) ?>"
                                     alt="<?= e($product['nama_produk']) ?>">
                            </div>
                            <div class="meta">
                                Gambar saat ini<br>
                                <strong><?= e(basename($product['gambar'])) ?></strong>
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
            <a class="btn btn-ghost" href="<?= url('/admin/produk') ?>">Batal</a>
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

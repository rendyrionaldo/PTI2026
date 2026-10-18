<?php
/**
 * View/admin/Produk/produk_tambah.php
 * Form tambah produk.
 *
 * Data dari ProductController@create / @store:
 *   $error => pesan validasi
 *   $old   => nilai form yang sudah dikirim
 */
$title      = 'Tambah Produk';
$activePage = 'produk';

$error = $error ?? null;
$old   = $old ?? ['nama_produk' => '', 'deskripsi' => '', 'harga' => ''];

require __DIR__ . '/../layout/header.php';
?>

<div class="page-head">
    <div>
        <h1 class="page-title">Tambah Produk</h1>
        <p class="page-sub">Isi data produk sesuai kolom tabel <code>produk</code>.</p>
    </div>
    <a class="btn btn-ghost" href="<?= url('/admin/produk') ?>">
        <i class="fa-solid fa-arrow-left" aria-hidden="true"></i>
        Kembali
    </a>
</div>

<div class="admin-card form-card">
    <form method="post" action="<?= url('/admin/produk/simpan') ?>" enctype="multipart/form-data">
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
                           value="<?= e($old['nama_produk'] ?? '') ?>"
                           maxlength="150" required autofocus>
                </div>

                <div class="form-field">
                    <label class="form-label" for="harga">Harga <span>(Rupiah)</span></label>
                    <input class="admin-input" type="number" id="harga" name="harga"
                           value="<?= e($old['harga'] ?? '') ?>"
                           min="1" step="1" placeholder="Contoh: 250000" required>
                </div>

                <div class="form-field full">
                    <label class="form-label" for="deskripsi">Deskripsi <span>(maks. 500 karakter)</span></label>
                    <textarea class="admin-textarea" id="deskripsi" name="deskripsi"
                              maxlength="500" rows="4"
                              placeholder="Jelaskan bahan, ukuran, dan detail produk..."><?= e($old['deskripsi'] ?? '') ?></textarea>
                </div>

                <div class="form-field full">
                    <span class="form-label">Gambar Produk <span>(opsional)</span></span>
                    <label class="file-drop" for="gambar">
                        <span class="file-drop-icon"><i class="fa-solid fa-cloud-arrow-up" aria-hidden="true"></i></span>
                        <span class="file-drop-text">
                            <strong data-nama-file>Pilih gambar atau seret ke sini</strong>
                            <small>JPG, PNG, atau WEBP. Maksimal 5 MB.</small>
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
                Simpan Produk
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
        if (label) label.textContent = 'Pilih gambar atau seret ke sini';
        return;
    }

    if (label) label.textContent = file.name;
    preview.src = URL.createObjectURL(file);
    preview.hidden = false;
});
</script>

<?php require __DIR__ . '/../layout/footer.php'; ?>

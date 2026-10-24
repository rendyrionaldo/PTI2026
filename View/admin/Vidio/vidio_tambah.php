<?php
$title      = 'Tambah Video';
$activePage = 'vidio';
$error      = $error ?? null;
$old        = $old ?? ['judul' => '', 'file_video' => ''];

require __DIR__ . '/../layout/header.php';
?>
<div class="page-head">
    <div>
        <h1 class="page-title">Tambah Video</h1>
        <p class="page-sub">Masukkan judul dan link video yang akan ditampilkan di beranda.</p>
    </div>
    <a class="btn btn-ghost" href="<?= url('/admin/vidio') ?>">
        <i class="fa-solid fa-arrow-left" aria-hidden="true"></i>
        Kembali
    </a>
</div>

<div class="admin-card form-card">
    <form method="post" action="<?= url('/admin/vidio/simpan') ?>">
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
                           value="<?= e($old['judul'] ?? '') ?>" maxlength="255" required autofocus>
                </div>
                <div class="form-field full">
                    <label class="form-label" for="file_video">Link Video</label>
                    <input class="admin-input" type="url" id="file_video" name="file_video"
                           value="<?= e($old['file_video'] ?? '') ?>"
                           placeholder="https://www.youtube.com/watch?v=..." required>
                    <small>Tempel link YouTube atau URL langsung ke file MP4, WEBM, atau OGV. Tidak perlu mengunggah file.</small>
                </div>
            </div>
        </div>
        <div class="form-actions">
            <a class="btn btn-ghost" href="<?= url('/admin/vidio') ?>">Batal</a>
            <button type="submit" class="btn btn-primary">
                <i class="fa-solid fa-floppy-disk" aria-hidden="true"></i>
                Simpan Video
            </button>
        </div>
    </form>
</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>

<?php
/**
 * View/admin/tentand_adv.php
 * Form pengelolaan informasi toko dan tautan media sosial.
 */
$title = 'Tentang ADV';
$activePage = 'tentang';
$error = $error ?? null;

require __DIR__ . '/layout/header.php';
?>

<div class="page-head">
    <div>
        <h1 class="page-title">Tentang ADV</h1>
        <p class="page-sub">Kelola informasi toko dan tautan yang ditampilkan di halaman publik.</p>
    </div>
</div>

<form method="post" action="<?= url('/admin/tentang-adv/update') ?>">
    <?php if ($error): ?>
        <div class="admin-alert admin-alert-error" role="alert">
            <i class="fa-solid fa-circle-exclamation" aria-hidden="true"></i>
            <span><?= e($error) ?></span>
        </div>
    <?php endif; ?>

    <section class="admin-card form-card">
        <div class="card-head">
            <div>
                <h2 class="card-title">Informasi Toko</h2>
                <p class="card-sub">Informasi ini tampil pada halaman Tentang Kami.</p>
            </div>
        </div>
        <div class="form-body">
            <div class="form-grid">
                <div class="form-field full">
                    <label class="form-label" for="deskripsi">Deskripsi</label>
                    <textarea class="admin-textarea" id="deskripsi" name="deskripsi"
                              maxlength="2000" rows="4"><?= e($toko['deskripsi'] ?? '') ?></textarea>
                </div>
                <div class="form-field full">
                    <label class="form-label" for="alamat">Alamat</label>
                    <textarea class="admin-textarea" id="alamat" name="alamat"
                              maxlength="255" rows="2"><?= e($toko['alamat'] ?? '') ?></textarea>
                </div>
                <div class="form-field">
                    <label class="form-label" for="nohp">Nomor telepon</label>
                    <input class="admin-input" type="tel" id="nohp" name="nohp"
                           maxlength="40" value="<?= e($toko['nohp'] ?? '') ?>">
                </div>
                <div class="form-field">
                    <label class="form-label" for="hari_op">Hari operasional</label>
                    <input class="admin-input" type="text" id="hari_op" name="hari_op"
                           maxlength="100" placeholder="Senin - Sabtu"
                           value="<?= e($toko['hari_op'] ?? '') ?>">
                </div>
                <div class="form-field">
                    <label class="form-label" for="jam_op">Jam operasional</label>
                    <input class="admin-input" type="text" id="jam_op" name="jam_op"
                           maxlength="100" placeholder="08.00 - 17.00"
                           value="<?= e($toko['jam_op'] ?? '') ?>">
                </div>
            </div>
        </div>
    </section>
        <br>
    <section class="admin-card form-card">
        <div class="card-head">
            <div>
                <h2 class="card-title">Media Sosial</h2>
                <p class="card-sub">Tautan ini digunakan oleh ikon media sosial di footer.</p>
            </div>
        </div>
        <div class="form-body">
            <div class="form-grid">
                <?php foreach ([
                    ['Instagram', 'akun_ig', 'link_ig'],
                    ['Facebook', 'akun_fb', 'link_fb'],
                    ['TikTok', 'akun_tt', 'link_tt'],
                ] as [$nama, $kolomAkun, $kolomLink]): ?>
                    <div class="form-field">
                        <label class="form-label" for="<?= e($kolomAkun) ?>">Akun <?= e($nama) ?></label>
                        <input class="admin-input" type="text" id="<?= e($kolomAkun) ?>"
                               name="<?= e($kolomAkun) ?>" maxlength="100"
                               value="<?= e($socialMedia[$kolomAkun] ?? '') ?>">
                    </div>
                    <div class="form-field">
                        <label class="form-label" for="<?= e($kolomLink) ?>">Tautan <?= e($nama) ?></label>
                        <input class="admin-input" type="url" id="<?= e($kolomLink) ?>"
                               name="<?= e($kolomLink) ?>" maxlength="255"
                               placeholder="https://"
                               value="<?= e($socialMedia[$kolomLink] ?? '') ?>">
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

   <br>
        <div class="simpantentang">
        <button type="submit" class="btn btn-primary">
            <i class="fa-solid fa-floppy-disk" aria-hidden="true"></i>
            Simpan Perubahan
        </button>
        </div>
</form>

<?php require __DIR__ . '/layout/footer.php'; ?>

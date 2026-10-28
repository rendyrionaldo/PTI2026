<?php
/**
 * View/customer/detailproduk.php
 * Data dari ProductController@detail:
 *   $product => ['id', 'nama', 'harga', 'gambar', 'deskripsi'] atau null jika tidak ada
 */
$title      = 'Detail Produk';
$activePage = 'produk';
$product    = $product ?? null;

$flashError = $_SESSION['flash_error'] ?? null;
$flashOk    = $_SESSION['flash_ok'] ?? null;
unset($_SESSION['flash_error'], $_SESSION['flash_ok']);

require __DIR__ . '/../layout/header.php';
?>

<div class="halaman">
<?php if (!$product): ?>
    <div class="panel kosong-besar">
        <h1 class="judul-halaman">Produk tidak ditemukan</h1>
        <p class="sub">Produk ini mungkin sudah dihapus. Lihat produk lain yang tersedia.</p>
        <a class="tombol tombol-utama" href="<?= url('/produk') ?>">Lihat semua produk</a>
    </div>
<?php else: ?>
    <p class="remah"><a href="<?= url('/produk') ?>">Produk</a> / <?= e($product['nama']) ?></p>

    <div class="detail">
        <div class="detail-gambar">
            <?= tampil_gambar($product['gambar'], $product['nama']) ?>
        </div>

        <div>
            <h1 class="detail-nama"><?= e($product['nama']) ?></h1>
            <p class="detail-harga"><?= rupiah($product['harga']) ?></p>
            <p class="detail-deskripsi"><?= nl2br(e($product['deskripsi'])) ?></p>

            <?php if ($flashOk): ?>
                <div class="pesan pesan-ok" role="status"><?= e($flashOk) ?></div>
            <?php endif; ?>
            <?php if ($flashError): ?>
                <div class="pesan pesan-error" role="alert"><?= e($flashError) ?></div>
            <?php endif; ?>

<?php if (!empty($isLoggedIn)): ?>
            <form class="form-pesan" id="pesan" method="post" enctype="multipart/form-data"
                  action="<?= url('/pesanan/buat') ?>" data-harga="<?= (int) $product['harga'] ?>">
                <h2>Buat pesanan</h2>
                <input type="hidden" name="id_produk" value="<?= (int) $product['id'] ?>">

                <div class="field">
                    <label for="jumlah">Jumlah</label>
                    <input class="input" type="number" id="jumlah" name="jumlah" value="1" min="1" required>
                </div>

                <div class="field">
                    <label for="ukuran">Ukuran <span class="hint">Opsional, contoh: 3 x 1 meter / A5</span></label>
                    <input class="input" type="text" id="ukuran" name="ukuran" maxlength="50"
                           placeholder="Contoh: 3 x 1 meter">
                </div>

                <div class="field">
                    <label for="catatan">Catatan <span class="hint">Warna, teks, atau permintaan lain</span></label>
                    <textarea class="textarea" id="catatan" name="catatan" maxlength="255"></textarea>
                </div>

                <div class="field">
                    <label for="no_hp">No Handphone</label>
                    <input class="input" type="tel" id="no_hp" name="no_hp"
                           inputmode="numeric" pattern="[0-9]{9,13}" maxlength="13"
                           placeholder="Contoh: 081234567890" required>
                </div>

                <div class="field">
                    <span class="field-label">File contoh <span class="hint">Opsional, jpg, png, atau pdf</span></span>
                    <label class="dropzone">
                        <span class="dropzone-ikon"><i class="fa-solid fa-cloud-arrow-up"></i></span>
                        <span class="dropzone-teks">
                            <strong data-nama-berkas>Pilih atau seret file ke sini</strong>
                            <small>Maksimal 5 MB</small>
                        </span>
                        <input type="file" name="file_contoh" accept=".jpg,.jpeg,.png,.pdf">
                    </label>
                </div>

                <div class="subtotal">
                    <span>Perkiraan total</span>
                    <output data-subtotal><?= rupiah($product['harga']) ?></output>
                </div>

                <button type="submit" class="tombol tombol-utama tombol-penuh">Pesan sekarang</button>
                <p class="catatan-kecil">Setelah memesan, unggah bukti pembayaran dari halaman Pesanan.</p>
            </form>
<?php else: ?>
            <div class="form-pesan" id="pesan">
                <h2>Buat pesanan</h2>
                <p class="sub">Login dulu untuk memesan produk ini.</p>
                <div class="aksi-form" style="justify-content:flex-start;margin-top:16px">
                    <a class="tombol tombol-utama" href="<?= url('/login') ?>">Login</a>
                    <a class="tombol tombol-garis" href="<?= url('/register') ?>">Daftar</a>
                </div>
            </div>
<?php endif; ?>
        </div>
    </div>
<?php endif; ?>
</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>
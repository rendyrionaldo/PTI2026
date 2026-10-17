<?php
/**
 * View/customer/editpesanan.php
 * Data dari OrderController:
 *   $order => ['id', 'produk', 'gambar', 'harga', 'jumlah', 'catatan', 'file_contoh', 'status']
 * Jika belum dikirim controller, dipakai data contoh (hapus setelah controller siap).
 */
$title      = 'Edit Pesanan';
$activePage = 'pesanan';
$error      = $error ?? null;

if (!isset($order)) {
    $order = [
        'id' => (int) ($_GET['id'] ?? 1012), 'produk' => 'Kartu Nama', 'gambar' => '',
        'harga' => 45000, 'jumlah' => 2,
        'catatan' => 'Warna dominan biru tua, logo di pojok kiri atas.',
        'file_contoh' => 'logo-usaha.png', 'status' => 'menunggu_pembayaran',
    ];
}

require __DIR__ . '/../layout/header.php';
?>

<div class="halaman halaman-sempit">
<?php if (!boleh('edit', $order['status'])): ?>
    <div class="panel kosong-besar">
        <h1 class="judul-halaman">Pesanan tidak bisa diubah</h1>
        <p class="sub">Pesanan yang sudah dikerjakan, selesai, atau dibatalkan tidak bisa diedit.</p>
        <a class="tombol tombol-utama" href="<?= url('/pesanan') ?>">Kembali ke pesanan</a>
    </div>
<?php else: ?>
    <div class="kepala-halaman">
        <h1 class="judul-halaman">Edit pesanan</h1>
        <p class="sub">Ubah jumlah, catatan, atau file contoh selama pesanan belum dikerjakan.</p>
    </div>

    <form class="panel" method="post" enctype="multipart/form-data" action="<?= url('/pesanan/update') ?>"
          data-harga="<?= (int) $order['harga'] ?>">
        <input type="hidden" name="id" value="<?= (int) $order['id'] ?>">

        <div class="ringkas">
            <div class="ringkas-thumb"><?= tampil_gambar($order['gambar'], $order['produk']) ?></div>
            <div>
                <p class="ringkas-nama"><?= e($order['produk']) ?></p>
                <p class="ringkas-harga"><?= rupiah($order['harga']) ?></p>
            </div>
        </div>

        <?php if ($error): ?>
            <div class="pesan pesan-error" role="alert"><?= e($error) ?></div>
        <?php endif; ?>

        <div class="field">
            <label for="jumlah">Jumlah</label>
            <input class="input" type="number" id="jumlah" name="jumlah" min="1"
                   value="<?= (int) $order['jumlah'] ?>" required>
        </div>

        <div class="field">
            <label for="catatan">Catatan</label>
            <textarea class="textarea" id="catatan" name="catatan"><?= e($order['catatan']) ?></textarea>
        </div>

        <div class="field">
            <span class="field-label">Ganti file contoh <span class="hint">Opsional, jpg, png, atau pdf</span></span>
            <?php if (!empty($order['file_contoh'])): ?>
                <span class="berkas-lama">File saat ini:
                    <a href="<?= upload_url($order['file_contoh']) ?>" target="_blank" rel="noopener"><?= e($order['file_contoh']) ?></a>
                </span>
            <?php endif; ?>
            <label class="dropzone">
                <span class="dropzone-ikon"><i class="fa-solid fa-cloud-arrow-up"></i></span>
                <span class="dropzone-teks">
                    <strong data-nama-berkas>Pilih atau seret file baru ke sini</strong>
                    <small>Kosongkan jika tidak ingin mengganti</small>
                </span>
                <input type="file" name="file_contoh" accept=".jpg,.jpeg,.png,.pdf">
            </label>
        </div>

        <div class="subtotal">
            <span>Perkiraan total</span>
            <output data-subtotal><?= rupiah($order['harga'] * $order['jumlah']) ?></output>
        </div>

        <div class="aksi-form">
            <a class="tombol tombol-garis" href="<?= url('/pesanan') ?>">Batal</a>
            <button type="submit" class="tombol tombol-utama">Simpan perubahan</button>
        </div>
    </form>
<?php endif; ?>
</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>
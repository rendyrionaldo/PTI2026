<?php
/**
 * View/customer/pesanan.php
 * Data dari OrderController:
 *   $orders => array of [
 *       'id', 'produk', 'gambar', 'catatan', 'jumlah', 'total',
 *       'status' (menunggu_pembayaran | menunggu_verifikasi | dikerjakan | selesai | dibatalkan),
 *       'file_contoh', 'file_hasil'
 *   ]
 * Jika kosong, dipakai data contoh (hapus setelah controller siap).
 */
$title      = 'Pesanan Saya';
$activePage = 'pesanan';
$orders     = $orders ?? [];

if (empty($orders)) {
    $orders = [
        ['id' => 1012, 'produk' => 'Kartu Nama',    'gambar' => '', 'catatan' => 'Warna dominan biru tua, logo di pojok kiri atas.', 'jumlah' => 2, 'total' => 90000,  'status' => 'menunggu_pembayaran', 'file_contoh' => 'logo-usaha.png', 'file_hasil' => null],
        ['id' => 1009, 'produk' => 'Spanduk Vinyl', 'gambar' => '', 'catatan' => 'Ukuran 3 x 1 meter, teks sesuai file contoh.',  'jumlah' => 3, 'total' => 105000, 'status' => 'dikerjakan',          'file_contoh' => 'spanduk.pdf',   'file_hasil' => null],
        ['id' => 1004, 'produk' => 'Brosur A5',     'gambar' => '', 'catatan' => '',                                              'jumlah' => 1, 'total' => 120000, 'status' => 'selesai',             'file_contoh' => 'brosur.pdf',    'file_hasil' => 'brosur-final.pdf'],
        ['id' => 1001, 'produk' => 'Stiker Label',  'gambar' => '', 'catatan' => 'Dibatalkan karena salah ukuran.',               'jumlah' => 1, 'total' => 25000,  'status' => 'dibatalkan',          'file_contoh' => null,            'file_hasil' => null],
    ];
}

$tahap = tahap_pesanan();

require __DIR__ . '/../layout/header.php';
?>

<div class="halaman">
    <div class="kepala-halaman">
        <h1 class="judul-halaman">Pesanan saya</h1>
        <p class="sub">Pantau tahap pesanan, bayar, atau ubah pesanan selama belum dikerjakan.</p>
    </div>

    <?php if (empty($orders)): ?>
        <div class="panel kosong-besar">
            <h2 class="judul-halaman">Belum ada pesanan</h2>
            <p class="sub">Pilih produk untuk membuat pesanan pertamamu.</p>
            <a class="tombol tombol-utama" href="<?= url('/produk') ?>">Lihat produk</a>
        </div>
    <?php else: ?>
    <div class="daftar-pesanan">
        <?php foreach ($orders as $o):
            [$labelStatus, $kelasStatus] = lencana_status($o['status']);
            $urutan  = array_keys($tahap);
            $posisi  = array_search($o['status'], $urutan, true); ?>
            <article class="pesanan-kartu">
                <div class="pesanan-atas">
                    <div class="pesanan-thumb"><?= tampil_gambar($o['gambar'], $o['produk']) ?></div>

                    <div>
                        <h2 class="pesanan-nama"><?= e($o['produk']) ?></h2>
                        <p class="pesanan-nomor">Pesanan #<?= (int) $o['id'] ?> &middot; <?= (int) $o['jumlah'] ?> pcs</p>
                        <p style="margin-top:8px"><span class="lencana <?= $kelasStatus ?>"><?= e($labelStatus) ?></span></p>

                        <?php if (!empty($o['catatan'])): ?>
                            <p class="pesanan-catatan"><?= e($o['catatan']) ?></p>
                        <?php endif; ?>

                        <div class="pesanan-berkas">
                            <span>File contoh:
                                <?php if ($o['file_contoh']): ?>
                                    <a href="<?= upload_url($o['file_contoh']) ?>" target="_blank" rel="noopener">Lihat</a>
                                <?php else: ?>tidak ada<?php endif; ?>
                            </span>
                            <span>File hasil:
                                <?php if ($o['file_hasil']): ?>
                                    <a href="<?= upload_url($o['file_hasil']) ?>" download>Unduh</a>
                                <?php else: ?>belum tersedia<?php endif; ?>
                            </span>
                        </div>
                    </div>

                    <div class="pesanan-harga">
                        <small>Total</small>
                        <?= rupiah($o['total']) ?>
                    </div>
                </div>

                <?php if ($posisi !== false): ?>
                    <ol class="tahap" aria-label="Tahap pesanan">
                        <?php foreach ($urutan as $i => $kunci):
                            $kelas = $i < $posisi ? 'lewat' : ($i === $posisi ? 'sekarang' : '');
                            if ($i === $posisi && $o['status'] === 'selesai') { $kelas .= ' tuntas'; } ?>
                            <li class="<?= $kelas ?>"<?= $i === $posisi ? ' aria-current="step"' : '' ?>><?= e($tahap[$kunci]) ?></li>
                        <?php endforeach; ?>
                    </ol>
                <?php else: ?>
                    <div class="pesanan-batal">Pesanan ini dibatalkan.</div>
                <?php endif; ?>

                <?php if (boleh('bayar', $o['status']) || boleh('edit', $o['status']) || boleh('batalkan', $o['status'])): ?>
                    <div class="pesanan-bawah">
                        <?php if (boleh('batalkan', $o['status'])): ?>
                            <form method="post" action="<?= url('/pesanan/batal') ?>"
                                  data-konfirmasi="Batalkan pesanan #<?= (int) $o['id'] ?>? Tindakan ini tidak bisa diurungkan.">
                                <input type="hidden" name="id" value="<?= (int) $o['id'] ?>">
                                <button type="submit" class="tombol tombol-bahaya tombol-kecil">Batalkan</button>
                            </form>
                        <?php endif; ?>
                        <?php if (boleh('edit', $o['status'])): ?>
                            <a class="tombol tombol-garis tombol-kecil" href="<?= url('/pesanan/edit?id=' . (int) $o['id']) ?>">Edit</a>
                        <?php endif; ?>
                        <?php if (boleh('bayar', $o['status'])): ?>
                            <a class="tombol tombol-utama tombol-kecil" href="<?= url('/pembayaran?id=' . (int) $o['id']) ?>">Bayar</a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </article>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>
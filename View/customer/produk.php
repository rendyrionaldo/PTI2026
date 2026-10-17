<?php
/**
 * View/customer/produk.php
 * Data dari ProductController:
 *   $products => array of ['id', 'nama', 'harga', 'gambar']
 * Jika kosong, dipakai data contoh agar tampilan bisa dilihat (hapus setelah controller siap).
 */
$title      = 'Produk';
$activePage = 'produk';
$products   = $products ?? [];

if (empty($products)) {
    $products = [
        ['id' => 1, 'nama' => 'Kartu Nama',          'harga' => 45000,  'gambar' => ''],
        ['id' => 2, 'nama' => 'Spanduk Vinyl',       'harga' => 35000,  'gambar' => ''],
        ['id' => 3, 'nama' => 'Brosur A5',           'harga' => 120000, 'gambar' => ''],
        ['id' => 4, 'nama' => 'Stiker Label',        'harga' => 25000,  'gambar' => ''],
        ['id' => 5, 'nama' => 'Undangan Pernikahan', 'harga' => 3500,   'gambar' => ''],
        ['id' => 6, 'nama' => 'Sablon Kaos',         'harga' => 85000,  'gambar' => ''],
    ];
}

require __DIR__ . '/../layout/header.php';
?>

<div class="halaman">
    <div class="bar-produk">
        <div>
            <h1 class="judul-halaman">Daftar produk</h1>
            <p class="sub">Pilih produk, lalu kirim catatan atau desain untuk pesananmu.</p>
        </div>

        <label class="cari">
            <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
            <span class="sr-only">Cari produk</span>
            <input class="input" type="search" id="cariProduk" placeholder="Cari produk" autocomplete="off">
        </label>
    </div>

    <div class="grid-produk">
        <?php foreach ($products as $p):
            $detail = url('/produk/detail?id=' . (int) $p['id']); ?>
            <article class="produk-kartu" data-nama="<?= e(strtolower($p['nama'])) ?>">
                <a class="produk-thumb" href="<?= $detail ?>" tabindex="-1" aria-hidden="true">
                    <?= tampil_gambar($p['gambar'], $p['nama']) ?>
                </a>
                <div class="produk-isi">
                    <h2 class="produk-nama"><a href="<?= $detail ?>"><?= e($p['nama']) ?></a></h2>
                    <p class="produk-harga"><?= rupiah($p['harga']) ?></p>
                    <div class="produk-aksi">
                        <a class="tombol tombol-utama tombol-penuh" href="<?= $detail ?>#pesan">Pesan</a>
                    </div>
                </div>
            </article>
        <?php endforeach; ?>
    </div>

    <p class="kosong" id="kosongProduk" hidden>Tidak ada produk yang cocok. Coba kata kunci lain.</p>
</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>
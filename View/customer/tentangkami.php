<?php
/**
 * View/customer/tentangkami.php
 * Data dari StoreController (tabel store_info, diisi admin lewat tentang_adv.php):
 *   $toko => ['deskripsi', 'alamat', 'kontak', 'jam', 'sosmed' => ['instagram', 'whatsapp', 'facebook', 'x']]
 * Jika kosong, dipakai teks contoh (ganti lewat halaman admin).
 */
$title      = 'Tentang Kami';
$activePage = 'tentang';
$toko       = $toko ?? [];

$toko += [
    'deskripsi' => "Air_Advinterior melayani jasa desain grafis dan percetakan untuk kebutuhan pribadi, usaha, dan acara.\nPesan langsung dari website, kirim file contoh, lalu pantau tahap pengerjaan sampai hasilnya siap.",
    'alamat'    => 'Jl. Contoh No. 123, Kota Anda',
    'kontak'    => '0812-0000-0000',
    'jam'       => ['Senin - Jumat: 08.00 - 17.00', 'Sabtu: 08.00 - 14.00', 'Minggu: tutup'],
    'sosmed'    => [],
];
$toko['sosmed'] += ['instagram' => '', 'whatsapp' => '', 'facebook' => '', 'x' => ''];

$daftarSosmed = [
    'instagram' => ['Instagram', 'fa-brands fa-instagram'],
    'whatsapp'  => ['WhatsApp',  'fa-brands fa-whatsapp'],
    'facebook'  => ['Facebook',  'fa-brands fa-facebook'],
    'x'         => ['X',         'fa-brands fa-x-twitter'],
];

require __DIR__ . '/../layout/header.php';
?>

<div class="halaman">
    <div class="panel">
        <h1 class="judul-halaman">Tentang toko</h1>
        <div class="tentang-isi">
            <?php foreach (preg_split('/\R+/', trim($toko['deskripsi'])) as $paragraf): ?>
                <p><?= e($paragraf) ?></p>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="info-baris">
        <section class="info-item">
            <div class="info-ikon"><i class="fa-solid fa-location-dot"></i></div>
            <h3>Alamat</h3>
            <p><?= e($toko['alamat']) ?></p>
        </section>

        <section class="info-item">
            <div class="info-ikon"><i class="fa-solid fa-phone"></i></div>
            <h3>Kontak</h3>
            <p><a href="tel:<?= e(preg_replace('/[^0-9+]/', '', $toko['kontak'])) ?>"><?= e($toko['kontak']) ?></a></p>
        </section>

        <section class="info-item">
            <div class="info-ikon"><i class="fa-regular fa-clock"></i></div>
            <h3>Jam operasional</h3>
            <?php foreach ((array) $toko['jam'] as $baris): ?>
                <p><?= e($baris) ?></p>
            <?php endforeach; ?>
        </section>

        <section class="info-item">
            <div class="info-ikon"><i class="fa-solid fa-share-nodes"></i></div>
            <h3>Media sosial</h3>
            <ul>
                <?php foreach ($daftarSosmed as $kunci => [$nama, $ikon]):
                    $tautan = $toko['sosmed'][$kunci]; ?>
                    <li>
                        <i class="<?= $ikon ?>" aria-hidden="true"></i>
                        <?php if ($tautan): ?>
                            <a href="<?= e($tautan) ?>" target="_blank" rel="noopener"><?= $nama ?></a>
                        <?php else: ?>
                            <?= $nama ?>
                        <?php endif; ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        </section>
    </div>
</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>
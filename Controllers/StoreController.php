<?php
/**
 * Controllers/StoreController.php
 * Informasi toko untuk halaman publik dan admin.
 */

require_once __DIR__ . '/../models/StoreInfo.php';

class StoreController
{
    private StoreInfo $storeInfo;

    public function __construct()
    {
        $this->storeInfo = new StoreInfo();
    }

    public function tentang(): void
    {
        $toko = $this->storeInfo->tentang();
        $socialMedia = $this->storeInfo->mediaSosial();

        if ($toko !== null) {
            $toko['kontak'] = $toko['nohp'];
            $toko['jam'] = array_filter([
                trim($toko['hari_op'] . ': ' . $toko['jam_op'], ': '),
            ], static fn (string $baris): bool => $baris !== '');
            $toko['sosmed'] = [
                'instagram' => $socialMedia['link_ig'],
                'facebook' => $socialMedia['link_fb'],
                'tiktok' => $socialMedia['link_tt'],
            ];
        }

        require VIEW_PATH . 'customer/tentangkami.php';
    }

    public function adminTentang(): void
    {
        wajib_admin();

        $toko = $this->storeInfo->tentang() ?? [
            'deskripsi' => '',
            'alamat' => '',
            'nohp' => '',
            'hari_op' => '',
            'jam_op' => '',
        ];
        $socialMedia = $this->storeInfo->mediaSosial();
        $error = null;

        require VIEW_PATH . 'admin/tentand_adv.php';
    }

    public function updateTentang(): void
    {
        wajib_admin();

        $toko = [
            'deskripsi' => trim((string) ($_POST['deskripsi'] ?? '')),
            'alamat' => trim((string) ($_POST['alamat'] ?? '')),
            'nohp' => trim((string) ($_POST['nohp'] ?? '')),
            'hari_op' => trim((string) ($_POST['hari_op'] ?? '')),
            'jam_op' => trim((string) ($_POST['jam_op'] ?? '')),
        ];
        $socialMedia = [
            'akun_ig' => trim((string) ($_POST['akun_ig'] ?? '')),
            'link_ig' => trim((string) ($_POST['link_ig'] ?? '')),
            'akun_fb' => trim((string) ($_POST['akun_fb'] ?? '')),
            'link_fb' => trim((string) ($_POST['link_fb'] ?? '')),
            'akun_tt' => trim((string) ($_POST['akun_tt'] ?? '')),
            'link_tt' => trim((string) ($_POST['link_tt'] ?? '')),
        ];
        $error = $this->validasi($toko, $socialMedia);

        if ($error !== null) {
            require VIEW_PATH . 'admin/tentand_adv.php';
            return;
        }

        $this->storeInfo->simpan($toko, $socialMedia);
        $_SESSION['flash_ok'] = 'Informasi Tentang ADV berhasil disimpan.';
        $this->kembali();
    }

    private function validasi(array $toko, array $socialMedia): ?string
    {
        $batas = [
            'deskripsi' => 2000,
            'alamat' => 255,
            'nohp' => 40,
            'hari_op' => 100,
            'jam_op' => 100,
        ];

        foreach ($batas as $kolom => $maksimum) {
            if (mb_strlen($toko[$kolom]) > $maksimum) {
                return 'Kolom ' . $kolom . ' maksimal ' . $maksimum . ' karakter.';
            }
        }

        foreach (['akun_ig', 'akun_fb', 'akun_tt'] as $kolom) {
            if (mb_strlen($socialMedia[$kolom]) > 100) {
                return 'Nama akun media sosial maksimal 100 karakter.';
            }
        }

        foreach (['link_ig', 'link_fb', 'link_tt'] as $kolom) {
            $tautan = $socialMedia[$kolom];
            if ($tautan === '') {
                continue;
            }

            $skema = strtolower((string) parse_url($tautan, PHP_URL_SCHEME));
            if (mb_strlen($tautan) > 255 || filter_var($tautan, FILTER_VALIDATE_URL) === false
                || !in_array($skema, ['http', 'https'], true)) {
                return 'Masukkan tautan media sosial yang valid (diawali http:// atau https://).';
            }
        }

        return null;
    }

    private function kembali(): void
    {
        header('Location: ' . BASE_URL . '/admin/tentang-adv');
        exit;
    }
}

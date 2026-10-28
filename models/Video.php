<?php
/**
 * Akses data tabel `video_media_sosial`.
 */

class Video
{
    private mysqli $db;

    public function __construct()
    {
        require_once __DIR__ . '/../Config/database.php';
        $this->db = db();
    }

    /**
     * Semua video, terbaru lebih dulu.
     *
     * Tabel `video_media_sosial` tidak memiliki kolom status, sehingga seluruh
     * baris dianggap aktif. Parameter $aktifSaja dipertahankan agar pemanggil
     * lama (mis. BannerController) tetap kompatibel.
     */
    public function semua(bool $aktifSaja = false): array
    {
        $sql = 'SELECT id_video, judul, file_video, tanggal
                  FROM video_media_sosial
              ORDER BY tanggal DESC, id_video DESC';

        $hasil = $this->db->query($sql);

        return $hasil ? $hasil->fetch_all(MYSQLI_ASSOC) : [];
    }

    /** Cari video berdasarkan id_video. */
    public function cari(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT id_video, judul, file_video, tanggal
               FROM video_media_sosial
              WHERE id_video = ?
              LIMIT 1'
        );
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();

        return $row ?: null;
    }

    /** Simpan judul dan URL video. */
    public function tambah(string $judul, string $url): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO video_media_sosial (judul, file_video) VALUES (?, ?)'
        );
        $stmt->bind_param('ss', $judul, $url);
        $stmt->execute();

        return (int) $this->db->insert_id;
    }

    /** Ubah judul dan URL video. */
    public function ubah(int $id, string $judul, string $url): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE video_media_sosial
                SET judul = ?, file_video = ?
              WHERE id_video = ?'
        );
        $stmt->bind_param('ssi', $judul, $url, $id);

        return $stmt->execute();
    }

    /** Hapus data video. */
    public function hapus(int $id): bool
    {
        $stmt = $this->db->prepare(
            'DELETE FROM video_media_sosial WHERE id_video = ?'
        );
        $stmt->bind_param('i', $id);

        return $stmt->execute();
    }

    /** Ubah link YouTube dan Instagram menjadi URL yang dapat disematkan pada iframe. */
    public static function urlSematan(string $url): string
    {
        $bagian = parse_url($url);
        $host = strtolower((string) ($bagian['host'] ?? ''));
        $path = trim((string) ($bagian['path'] ?? ''), '/');

        // Admin cukup menempel link postingan/Reel Instagram; ubah otomatis ke URL embed.
        if (in_array($host, ['instagram.com', 'www.instagram.com', 'm.instagram.com'], true)
            && preg_match('~^(?:p|reel|tv)/([A-Za-z0-9_-]+)(?:/embed)?$~i', $path, $cocok)
        ) {
            return 'https://www.instagram.com/p/' . rawurlencode($cocok[1]) . '/embed/';
        }

        if (in_array($host, ['youtu.be', 'www.youtu.be'], true)) {
            $id = explode('/', $path)[0] ?? '';
            return $id !== '' ? 'https://www.youtube.com/embed/' . rawurlencode($id) : $url;
        }

        if (!in_array($host, ['youtube.com', 'www.youtube.com', 'm.youtube.com'], true)) {
            return $url;
        }

        $id = '';
        if ($path === 'watch') {
            parse_str((string) ($bagian['query'] ?? ''), $query);
            $id = (string) ($query['v'] ?? '');
        } elseif (preg_match('~^(?:embed|shorts|live)/([^/]+)~', $path, $cocok)) {
            $id = $cocok[1];
        }

        return $id !== ''
            ? 'https://www.youtube.com/embed/' . rawurlencode($id)
            : $url;
    }

    /** Tentukan apakah URL mengarah langsung ke berkas video yang dapat diputar. */
    public static function urlBerkasLangsung(string $url): bool
    {
        $path = (string) parse_url($url, PHP_URL_PATH);
        return (bool) preg_match('/\.(?:mp4|webm|ogv)$/i', $path);
    }
}

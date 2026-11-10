<?php
/**
 * Akses data tabel `banner`.
 */

class Banner
{
    private mysqli $db;

    public function __construct()
    {
        require_once __DIR__ . '/../Config/database.php';
        $this->db = db();
    }

    /** Semua banner, terbaru lebih dulu. */
    public function semua(): array
    {
        $hasil = $this->db->query(
            'SELECT id_banner, judul_banner, file_banner
               FROM banner
              ORDER BY id_banner DESC'
        );

        return $hasil->fetch_all(MYSQLI_ASSOC);
    }

    /** Cari banner berdasarkan id_banner. */
    public function cari(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT id_banner, judul_banner, file_banner
               FROM banner
              WHERE id_banner = ?
              LIMIT 1'
        );
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();

        return $row ?: null;
    }

    /** Tambah banner. */
    public function tambah(string $judul, string $file): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO banner (judul_banner, file_banner) VALUES (?, ?)'
        );
        $stmt->bind_param('ss', $judul, $file);
        $stmt->execute();

        return (int) $this->db->insert_id;
    }

    /** Ubah banner. */
    public function ubah(int $id, string $judul, string $file): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE banner SET judul_banner = ?, file_banner = ? WHERE id_banner = ?'
        );
        $stmt->bind_param('ssi', $judul, $file, $id);

        return $stmt->execute();
    }

    /** Hapus banner. */
    public function hapus(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM banner WHERE id_banner = ?');
        $stmt->bind_param('i', $id);

        return $stmt->execute();
    }
}
<?php
/**
 * Models/Product.php
 * Akses data tabel `produk`.
 */

class Product
{
    private mysqli $db;

    public function __construct()
    {
        require_once __DIR__ . '/../Config/database.php';
        $this->db = db();
    }

    /** Semua produk, terbaru lebih dulu. */
    public function semua(): array
    {
        $hasil = $this->db->query(
            'SELECT id_produk, nama_produk, deskripsi, gambar, harga
               FROM produk
              ORDER BY id_produk DESC'
        );

        return $hasil ? $hasil->fetch_all(MYSQLI_ASSOC) : [];
    }

    /** Cari satu produk berdasarkan id_produk. */
    public function cari(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT id_produk, nama_produk, deskripsi, gambar, harga
               FROM produk
              WHERE id_produk = ?
              LIMIT 1'
        );
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();

        return $row ?: null;
    }

    /** Tambah produk baru. */
    public function tambah(string $nama, ?string $deskripsi, int $harga, ?string $gambar): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO produk (nama_produk, deskripsi, gambar, harga)
             VALUES (?, ?, ?, ?)'
        );
        $stmt->bind_param('sssi', $nama, $deskripsi, $gambar, $harga);
        $stmt->execute();

        return (int) $this->db->insert_id;
    }

    /** Ubah produk. */
    public function ubah(
        int $id,
        string $nama,
        ?string $deskripsi,
        int $harga,
        ?string $gambar
    ): bool {
        $stmt = $this->db->prepare(
            'UPDATE produk
                SET nama_produk = ?,
                    deskripsi = ?,
                    gambar = ?,
                    harga = ?
              WHERE id_produk = ?'
        );
        $stmt->bind_param('sssii', $nama, $deskripsi, $gambar, $harga, $id);

        return $stmt->execute();
    }

    /** Hapus produk. */
    public function hapus(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM produk WHERE id_produk = ?');
        $stmt->bind_param('i', $id);

        return $stmt->execute();
    }

    /** Jumlah produk (untuk statistik admin). */
    public function jumlah(): int
    {
        $hasil = $this->db->query('SELECT COUNT(*) AS jumlah FROM produk');
        $row   = $hasil ? $hasil->fetch_assoc() : null;

        return (int) ($row['jumlah'] ?? 0);
    }

    /** Ringkasan produk untuk dashboard admin. */
    public function ringkasanDashboard(): array
    {
        $hasil = $this->db->query(
            'SELECT COUNT(*) AS total,
                    COALESCE(AVG(harga), 0) AS harga_rata_rata,
                    COALESCE(MAX(harga), 0) AS harga_tertinggi
               FROM produk'
        );
        $ringkasan = $hasil->fetch_assoc();

        $termahal = $this->db->query(
            'SELECT id_produk, nama_produk, harga
               FROM produk
              ORDER BY harga DESC, id_produk DESC
              LIMIT 5'
        );
        $terbaru = $this->db->query(
            'SELECT id_produk, nama_produk, harga
               FROM produk
              ORDER BY id_produk DESC
              LIMIT 5'
        );

        return [
            'total'            => (int) $ringkasan['total'],
            'harga_rata_rata'  => (int) round((float) $ringkasan['harga_rata_rata']),
            'harga_tertinggi'  => (int) $ringkasan['harga_tertinggi'],
            'produk_termahal'  => $termahal->fetch_all(MYSQLI_ASSOC),
            'produk_terbaru'   => $terbaru->fetch_all(MYSQLI_ASSOC),
        ];
    }
}

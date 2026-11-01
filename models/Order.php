<?php
/**
 * Models/Order.php
 * Akses data tabel `pesanan`.
 *
 * Kolom tabel:
 *   id_pesanan, id_produk, id (user), jumlah, ukuran, catatan, waktu,
 *   total_penjualan, status, file_desain, file_contoh, no_hp
 */

class Pesanan
{
    public const STATUS_REVISI     = 'revisi';
    public const STATUS_DIPROSES   = 'diproses';
    public const STATUS_DICETAK    = 'dicetak';
    public const STATUS_SELESAI    = 'selesai';
    public const STATUS_DIBATALKAN = 'dibatalkan';

    private mysqli $db;

    public function __construct()
    {
        require_once __DIR__ . '/../Config/database.php';
        $this->db = db();
    }

    /** SELECT dasar yang dipakai ulang oleh method lain. */
    private function sqlDasar(): string
    {
        return 'SELECT p.id_pesanan, p.id_produk, p.id, p.jumlah, p.ukuran, p.catatan,
                       p.waktu, p.total_penjualan, p.status, p.file_desain, p.file_contoh,
                       p.no_hp,
                       u.username AS nama_pembeli,
                       pr.nama_produk, pr.harga, pr.gambar
                  FROM pesanan p
                  JOIN user u ON u.id = p.id
                  JOIN produk pr ON pr.id_produk = p.id_produk';
    }

    /** Semua pesanan, terbaru lebih dulu. */
    public function semua(): array
    {
        $hasil = $this->db->query(
            $this->sqlDasar() . ' ORDER BY p.id_pesanan DESC'
        );

        return $hasil ? $hasil->fetch_all(MYSQLI_ASSOC) : [];
    }

    /** Cari satu pesanan berdasarkan id pesanan. */
    public function cari(int $id): ?array
    {
        $stmt = $this->db->prepare(
            $this->sqlDasar() . ' WHERE p.id_pesanan = ? LIMIT 1'
        );
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();

        return $row ?: null;
    }

    /** Cari pesanan yang benar-benar milik satu user. */
    public function cariMilik(int $idPesanan, int $idUser): ?array
    {
        $stmt = $this->db->prepare(
            $this->sqlDasar() . ' WHERE p.id_pesanan = ? AND p.id = ? LIMIT 1'
        );
        $stmt->bind_param('ii', $idPesanan, $idUser);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();

        return $row ?: null;
    }

    /** Filter pesanan berdasarkan status enum. */
    public function filterByStatus(string $status): array
    {
        $stmt = $this->db->prepare(
            $this->sqlDasar() . ' WHERE p.status = ? ORDER BY p.id_pesanan DESC'
        );
        $stmt->bind_param('s', $status);
        $stmt->execute();

        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function getRevisi(): array
    {
        return $this->filterByStatus(self::STATUS_REVISI);
    }

    public function getBatal(): array
    {
        return $this->filterByStatus(self::STATUS_DIBATALKAN);
    }

    /** Ambil pesanan milik satu user. */
    public function getPesananByUser(int $userId): array
    {
        $stmt = $this->db->prepare(
            $this->sqlDasar() . ' WHERE p.id = ? ORDER BY p.id_pesanan DESC'
        );
        $stmt->bind_param('i', $userId);
        $stmt->execute();

        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    /** Membuat pesanan baru. */
    public function tambah(
        int $idProduk,
        int $idUser,
        int $jumlah,
        string $ukuran,
        ?string $catatan,
        string $noHp,
        ?string $fileContoh,
        int $total,
        string $status = self::STATUS_DIPROSES
    ): int {
        $stmt = $this->db->prepare(
            'INSERT INTO pesanan
                (id_produk, id, jumlah, ukuran, catatan, waktu,
                 total_penjualan, status, file_contoh, no_hp)
             VALUES (?, ?, ?, ?, ?, CURDATE(), ?, ?, ?, ?)'
        );

        // i id_produk, i id_user, i jumlah, s ukuran, s catatan,
        // i total, s status, s file_contoh, s no_hp
        $stmt->bind_param(
            'iiississs',
            $idProduk,
            $idUser,
            $jumlah,
            $ukuran,
            $catatan,
            $total,
            $status,
            $fileContoh,
            $noHp
        );
        $stmt->execute();

        return (int) $this->db->insert_id;
    }

    /** Ubah data pesanan milik customer (tanpa mengubah status). */
    public function ubah(
        int $id,
        int $jumlah,
        string $ukuran,
        ?string $catatan,
        string $noHp,
        ?string $fileContoh,
        int $total
    ): bool {
        $stmt = $this->db->prepare(
            'UPDATE pesanan
                SET jumlah = ?,
                    ukuran = ?,
                    catatan = ?,
                    no_hp = ?,
                    file_contoh = ?,
                    total_penjualan = ?
              WHERE id_pesanan = ?'
        );
        // i jumlah, s ukuran, s catatan, s no_hp, s file_contoh, i total, i id
        $stmt->bind_param(
            'issssii',
            $jumlah,
            $ukuran,
            $catatan,
            $noHp,
            $fileContoh,
            $total,
            $id
        );

        return $stmt->execute();
    }

    /** Tambahkan desain untuk pesanan milik customer. */
    public function tambahdesain(
        int $id,
        ?string $filedesain,
    ): bool {
        $stmt = $this->db->prepare(
            'UPDATE pesanan
                SET file_desain = ?
              WHERE id_pesanan = ?'
        );
        // s file_desain, i id
        $stmt->bind_param(
            'si',
            $filedesain,
            $id
        );

        return $stmt->execute();
    }

    /** Ubah status pesanan (dipakai admin). */
    public function ubahStatus(int $id, string $status): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE pesanan SET status = ? WHERE id_pesanan = ?'
        );
        $stmt->bind_param('si', $status, $id);

        return $stmt->execute();
    }

    /** Batalkan pesanan. */
    public function batal(int $id): bool
    {
        return $this->ubahStatus($id, self::STATUS_DIBATALKAN, null);
    }

    // Revisi pesanan
    public function revisi(int $id): bool
    {
        return $this->ubahStatus($id, self::STATUS_REVISI, null);
    }

    /** Jumlah pesanan. */
    public function jumlah(): int
    {
        $hasil = $this->db->query('SELECT COUNT(*) AS jumlah FROM pesanan');
        $row   = $hasil ? $hasil->fetch_assoc() : null;

        return (int) ($row['jumlah'] ?? 0);
    }
}

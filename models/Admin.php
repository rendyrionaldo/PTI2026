<?php
/**
 * Models/Admin.php
 * Akses data tabel `admin`.
 */

class Admin
{
    private mysqli $db;

    public function __construct()
    {
        require_once __DIR__ . '/../Config/database.php';
        $this->db = db();
    }

    /** Semua admin, terbaru lebih dulu. */
    public function semua(): array
    {
        $hasil = $this->db->query(
            'SELECT id, username, email, role
               FROM user
              ORDER BY id DESC'
        );

        return $hasil ? $hasil->fetch_all(MYSQLI_ASSOC) : [];
    }

    /** Cari satu admin berdasarkan id. */
    public function cari(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT id, username, email, role
               FROM user
              WHERE id = ?
              LIMIT 1'
        );
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();

        return $row ?: null;
    }

    /** Tambah admin baru. */
    public function tambah(string $username, string $email, string $password, string $role): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO user (username, email, password, role)
             VALUES (?, ?, ?, ?)'
        );
        $stmt->bind_param('sssi', $username, $email, $password, $role);
        $stmt->execute();

        return (int) $this->db->insert_id;
    }

    /** Ubah admin. */
    public function ubah(
        int $id,
        string $username,
        string $email,
        string $password
    ): bool {
        $stmt = $this->db->prepare(
            'UPDATE user
                SET username = ?,
                    email = ?,
                    password = ?
              WHERE id = ?'
        );
        $stmt->bind_param('sssii', $username, $email, $password, $id);

        return $stmt->execute();
    }

    /** Hapus admin. */
    public function hapus(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM user WHERE id = ?');
        $stmt->bind_param('i', $id);

        return $stmt->execute();
    }

    /** Jumlah admin (untuk statistik admin). */
    public function jumlah(): int
    {
        $hasil = $this->db->query('SELECT COUNT(*) AS jumlah FROM user WHERE role = "admin"');
        $row   = $hasil ? $hasil->fetch_assoc() : null;

        return (int) ($row['jumlah'] ?? 0);
    }
}
<?php
/**
 * Models/Admin.php
 * Akses data tabel `user` untuk pengelolaan akun.
 */

class Admin
{
    private mysqli $db;

    public function __construct()
    {
        require_once __DIR__ . '/../Config/database.php';
        $this->db = db();
    }

    /** Semua akun admin saja, terbaru lebih dulu. */
    public function semua(): array
    {
        $hasil = $this->db->query(
            "SELECT id, username, email, role, is_verified, timestamp
               FROM user
              WHERE role = 'Admin'
              ORDER BY id DESC"
        );

        return $hasil ? $hasil->fetch_all(MYSQLI_ASSOC) : [];
    }

    /** Cari satu akun admin berdasarkan id. Akun customer tidak dianggap ada. */
    public function cari(int $id): ?array
    {
        $stmt = $this->db->prepare(
            "SELECT id, username, email, role, is_verified, timestamp
               FROM user
              WHERE id = ?
                AND role = 'Admin'
              LIMIT 1"
        );
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();

        return $row ?: null;
    }

    /** Tambah akun baru. Password di-hash dan akun langsung terverifikasi. */
    public function tambah(string $username, string $email, string $password, string $role): int
    {
        $hash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $this->db->prepare(
            'INSERT INTO user (username, email, password, role, is_verified)
             VALUES (?, ?, ?, ?, 1)'
        );
        $stmt->bind_param('ssss', $username, $email, $hash, $role);
        $stmt->execute();

        return (int) $this->db->insert_id;
    }

    /**
     * Ubah akun. Jika $passwordHash null, password lama dipertahankan.
     */
    public function ubah(
        int $id,
        string $username,
        string $email,
        string $role,
        ?string $passwordHash
    ): bool {
        if ($passwordHash === null) {
            $stmt = $this->db->prepare(
                'UPDATE user
                    SET username = ?,
                        email = ?,
                        role = ?
                  WHERE id = ?'
            );
            $stmt->bind_param('sssi', $username, $email, $role, $id);
        } else {
            $stmt = $this->db->prepare(
                'UPDATE user
                    SET username = ?,
                        email = ?,
                        role = ?,
                        password = ?
                  WHERE id = ?'
            );
            $stmt->bind_param('ssssi', $username, $email, $role, $passwordHash, $id);
        }

        return $stmt->execute();
    }

    /** Hapus akun. */
    public function hapus(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM user WHERE id = ?');
        $stmt->bind_param('i', $id);

        return $stmt->execute();
    }

    /** Jumlah akun dengan role Admin. */
    public function jumlah(): int
    {
        $hasil = $this->db->query('SELECT COUNT(*) AS jumlah FROM user WHERE role = "Admin"');
        $row   = $hasil ? $hasil->fetch_assoc() : null;

        return (int) ($row['jumlah'] ?? 0);
    }
}
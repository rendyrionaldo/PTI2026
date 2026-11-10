<?php
/**
 * Models/User.php
 * Akses data tabel `user`.
 */

class User
{
    private mysqli $db;

    public function __construct()
    {
        require_once __DIR__ . '/../Config/database.php';
        $this->db = db();
    }

    /** Cari user berdasarkan username (tidak peka huruf besar/kecil). */
    public function cariUsername(string $username): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT * FROM user WHERE LOWER(username) = LOWER(?) LIMIT 1'
        );
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();

        return $row ?: null;
    }

    /** Cari user berdasarkan email. */
    public function cariEmail(string $email): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT * FROM user WHERE LOWER(email) = LOWER(?) LIMIT 1'
        );
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();

        return $row ?: null;
    }

    /** Cari user berdasarkan id. */
    public function cariId(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM user WHERE id = ? LIMIT 1');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();

        return $row ?: null;
    }

    /** Tambah user baru (belum terverifikasi). */
    public function tambah(
        string $username,
        string $email,
        string $passwordHash,
        string $role = 'Customer'
    ): int {
        $stmt = $this->db->prepare(
            'INSERT INTO user (username, email, password, role, is_verified)
             VALUES (?, ?, ?, ?, 0)'
        );
        $stmt->bind_param('ssss', $username, $email, $passwordHash, $role);
        $stmt->execute();

        return (int) $this->db->insert_id;
    }

    /** Simpan OTP beserta tujuan dan masa berlakunya. */
    public function simpanOtp(int $id, string $otp, string $purpose, int $menit = 10): bool
    {
        $menit = max(1, $menit);
        $stmt  = $this->db->prepare(
            "UPDATE user
                SET otp = ?,
                    otp_purpose = ?,
                    otp_expires_at = DATE_ADD(NOW(), INTERVAL {$menit} MINUTE),
                    otp_attempts = 0
              WHERE id = ?"
        );
        $stmt->bind_param('ssi', $otp, $purpose, $id);

        return $stmt->execute();
    }

    /** Cek OTP yang cocok, sesuai tujuan, dan belum kedaluwarsa. */
    public function cekOtp(int $id, string $otp, string $purpose): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT * FROM user
              WHERE id = ?
                AND otp = ?
                AND otp_purpose = ?
                AND otp_expires_at >= NOW()
              LIMIT 1'
        );
        $stmt->bind_param('iss', $id, $otp, $purpose);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();

        return $row ?: null;
    }

    /** Menambah hitungan percobaan OTP dan mengembalikan jumlah terbaru. */
    public function tambahPercobaan(int $id): int
    {
        $stmt = $this->db->prepare(
            'UPDATE user SET otp_attempts = otp_attempts + 1 WHERE id = ?'
        );
        $stmt->bind_param('i', $id);
        $stmt->execute();

        $stmt2 = $this->db->prepare('SELECT otp_attempts FROM user WHERE id = ?');
        $stmt2->bind_param('i', $id);
        $stmt2->execute();
        $row = $stmt2->get_result()->fetch_assoc();

        return (int) ($row['otp_attempts'] ?? 0);
    }

    /** Hapus OTP setelah dipakai atau saat percobaan habis. */
    public function hapusOtp(int $id): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE user
                SET otp = NULL,
                    otp_expires_at = NULL,
                    otp_purpose = NULL,
                    otp_attempts = 0
              WHERE id = ?'
        );
        $stmt->bind_param('i', $id);

        return $stmt->execute();
    }

    /** Tandai akun sudah terverifikasi. */
    public function tandaiTerverifikasi(int $id): bool
    {
        $stmt = $this->db->prepare('UPDATE user SET is_verified = 1 WHERE id = ?');
        $stmt->bind_param('i', $id);

        return $stmt->execute();
    }

    /** Ubah password user. */
    public function ubahPassword(int $id, string $passwordHash): bool
    {
        $stmt = $this->db->prepare('UPDATE user SET password = ? WHERE id = ?');
        $stmt->bind_param('si', $passwordHash, $id);

        return $stmt->execute();
    }

    /** Daftar semua user (untuk admin, dipakai nanti). */
    public function semua(): array
    {
        $hasil = $this->db->query(
            'SELECT id, username, email, role, is_verified, timestamp
               FROM user ORDER BY id ASC'
        );

        return $hasil ? $hasil->fetch_all(MYSQLI_ASSOC) : [];
    }
}

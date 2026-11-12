<?php
/**
 * models/Payment.php
 * Akses tabel pembayaran beserta pesanan terkait.
 */

class Payment
{
    private mysqli $db;

    public function __construct()
    {
        require_once __DIR__ . '/../Config/database.php';
        $this->db = db();
    }

    /** Daftar pembayaran untuk verifikasi admin. */
    public function semua(): array
    {
        $hasil = $this->db->query(
            'SELECT pb.id_pembayaran, pb.id_pemesanan, pb.bukti_bayar,
                    pb.status_bayar, pb.total_pembayaran, pb.tanggal_bayar,
                    ps.jumlah, ps.ukuran, pr.nama_produk, u.username
               FROM pembayaran pb
               JOIN pesanan ps ON ps.id_pesanan = pb.id_pemesanan
               JOIN produk pr ON pr.id_produk = ps.id_produk
               JOIN user u ON u.id = ps.id
              ORDER BY pb.id_pembayaran DESC'
        );

        return $hasil->fetch_all(MYSQLI_ASSOC);
    }

    /** Riwayat pesanan customer dengan status pembayaran terbaru. */
    public function pesananCustomer(int $idUser): array
    {
        $stmt = $this->db->prepare(
            'SELECT ps.id_pesanan, ps.id_produk, ps.jumlah, ps.ukuran,
                    ps.catatan, ps.waktu,
                    ps.total_penjualan AS total, ps.status,
                    ps.file_contoh, ps.file_desain, ps.no_hp,
                    pr.nama_produk AS produk, pr.gambar,
                    pb.status_bayar, pb.bukti_bayar, pb.tanggal_bayar
               FROM pesanan ps
               JOIN produk pr ON pr.id_produk = ps.id_produk
               LEFT JOIN pembayaran pb
                 ON pb.id_pembayaran = (
                     SELECT MAX(pb_terbaru.id_pembayaran)
                       FROM pembayaran pb_terbaru
                      WHERE pb_terbaru.id_pemesanan = ps.id_pesanan
                 )
              WHERE ps.id = ?
              ORDER BY ps.id_pesanan DESC'
        );
        $stmt->bind_param('i', $idUser);
        $stmt->execute();

        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    /** Cari satu pesanan milik customer, termasuk status pembayaran terakhir. */
    public function pesananCustomerById(int $idPesanan, int $idUser): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT ps.id_pesanan, ps.id, ps.total_penjualan, ps.status,
                    pr.nama_produk, pr.gambar,
                    pb.status_bayar, pb.bukti_bayar, pb.tanggal_bayar
               FROM pesanan ps
               JOIN produk pr ON pr.id_produk = ps.id_produk
               LEFT JOIN pembayaran pb
                 ON pb.id_pembayaran = (
                     SELECT MAX(pb_terbaru.id_pembayaran)
                       FROM pembayaran pb_terbaru
                      WHERE pb_terbaru.id_pemesanan = ps.id_pesanan
                 )
              WHERE ps.id_pesanan = ?
                AND ps.id = ?
              LIMIT 1'
        );
        $stmt->bind_param('ii', $idPesanan, $idUser);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();

        if (!$row) {
            return null;
        }

        return [
            'id' => (int) $row['id_pesanan'],
            'produk' => (string) $row['nama_produk'],
            'gambar' => (string) ($row['gambar'] ?? ''),
            'total' => (int) $row['total_penjualan'],
            'status' => (string) $row['status'],
            'status_bayar' => $row['status_bayar'],
            'bukti_bayar' => $row['bukti_bayar'],
            'tanggal_bayar' => $row['tanggal_bayar'],
        ];
    }

    /**
     * Simpan bukti jika pesanan masih pending dan belum memiliki pembayaran,
     * atau pembayaran terakhir sebelumnya ditolak.
     */
    public function simpanBukti(int $idPesanan, int $idUser, string $namaFile): bool
    {
        $this->db->begin_transaction();

        $stmtPesanan = $this->db->prepare(
            'SELECT total_penjualan, status
               FROM pesanan
              WHERE id_pesanan = ?
                AND id = ?
              FOR UPDATE'
        );
        $stmtPesanan->bind_param('ii', $idPesanan, $idUser);
        $stmtPesanan->execute();
        $pesanan = $stmtPesanan->get_result()->fetch_assoc();

        if (!$pesanan || !in_array($pesanan['status'], ['diproses', 'desain selesai'], true)) {
            $this->db->rollback();
            return false;
        }

        $stmtTerakhir = $this->db->prepare(
            'SELECT status_bayar
               FROM pembayaran
              WHERE id_pemesanan = ?
              ORDER BY id_pembayaran DESC
              LIMIT 1'
        );
        $stmtTerakhir->bind_param('i', $idPesanan);
        $stmtTerakhir->execute();
        $terakhir = $stmtTerakhir->get_result()->fetch_assoc();

        if ($terakhir && $terakhir['status_bayar'] !== 'ditolak') {
            $this->db->rollback();
            return false;
        }

        $total = (int) $pesanan['total_penjualan'];
        $stmtPembayaran = $this->db->prepare(
            "INSERT INTO pembayaran
                (id_pemesanan, bukti_bayar, status_bayar, total_pembayaran, tanggal_bayar)
             VALUES (?, ?, 'menunggu verifikasi', ?, CURDATE())"
        );
        $stmtPembayaran->bind_param('isi', $idPesanan, $namaFile, $total);
        $stmtPembayaran->execute();
        $this->db->commit();

        return true;
    }

    /**
     * Finalisasi pembayaran yang masih menunggu verifikasi.
     * Perubahan pembayaran dan status pesanan saat diverifikasi berjalan atomik.
     */
    public function ubahStatus(int $idPembayaran, string $status): bool
    {
        if ($idPembayaran < 1 || !in_array($status, ['diverifikasi', 'ditolak'], true)) {
            return false;
        }

        $transaksiAktif = false;
        try {
            $this->db->begin_transaction();
            $transaksiAktif = true;

            $stmt = $this->db->prepare(
                'SELECT id_pemesanan, status_bayar
                   FROM pembayaran
                  WHERE id_pembayaran = ?
                  FOR UPDATE'
            );
            $stmt->bind_param('i', $idPembayaran);
            $stmt->execute();
            $pembayaran = $stmt->get_result()->fetch_assoc();

            if (!$pembayaran || $pembayaran['status_bayar'] !== 'menunggu verifikasi') {
                $this->db->rollback();
                $transaksiAktif = false;
                return false;
            }

            $stmtUpdate = $this->db->prepare(
                "UPDATE pembayaran
                    SET status_bayar = ?
                  WHERE id_pembayaran = ?
                    AND status_bayar = 'menunggu verifikasi'"
            );
            $stmtUpdate->bind_param('si', $status, $idPembayaran);
            $stmtUpdate->execute();

            if ($stmtUpdate->affected_rows !== 1) {
                $this->db->rollback();
                $transaksiAktif = false;
                return false;
            }

            if ($status === 'diverifikasi') {
                $idPesanan = (int) $pembayaran['id_pemesanan'];
                $stmtPesanan = $this->db->prepare(
                    "UPDATE pesanan SET status = 'dicetak' WHERE id_pesanan = ?"
                );
                $stmtPesanan->bind_param('i', $idPesanan);
                $stmtPesanan->execute();
            }

            $this->db->commit();
            $transaksiAktif = false;
            return true;
        } catch (Throwable $e) {
            if ($transaksiAktif) {
                $this->db->rollback();
            }
            error_log('Perubahan status pembayaran gagal: ' . $e->getMessage());
            return false;
        }
    }

    /** Ambil nama file bukti untuk endpoint admin yang terproteksi. */
    public function namaBukti(int $idPembayaran): ?string
    {
        $stmt = $this->db->prepare(
            'SELECT bukti_bayar FROM pembayaran WHERE id_pembayaran = ? LIMIT 1'
        );
        $stmt->bind_param('i', $idPembayaran);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();

        return $row ? (string) $row['bukti_bayar'] : null;
    }
}
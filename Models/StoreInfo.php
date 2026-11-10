<?php
/**
 * models/StoreInfo.php
 * Informasi toko dan tautan media sosial disimpan pada tabel terpisah.
 */

class StoreInfo
{
    private mysqli $db;

    public function __construct()
    {
        require_once __DIR__ . '/../Config/database.php';
        $this->db = db();
    }

    public function tentang(): ?array
    {
        $hasil = $this->db->query(
            'SELECT deskripsi, alamat, nohp, hari_op, jam_op
               FROM tentang_toko
              WHERE id = 1
              LIMIT 1'
        );
        $toko = $hasil->fetch_assoc();

        return $toko ?: null;
    }

    public function mediaSosial(): array
    {
        $hasil = $this->db->query(
            'SELECT akun_ig, link_ig, akun_fb, link_fb, akun_tt, link_tt
               FROM media_sosial
              WHERE id_video = 1
              LIMIT 1'
        );
        $mediaSosial = $hasil->fetch_assoc();

        return $mediaSosial ?: [
            'akun_ig' => '',
            'link_ig' => '',
            'akun_fb' => '',
            'link_fb' => '',
            'akun_tt' => '',
            'link_tt' => '',
        ];
    }

    public function simpan(array $toko, array $mediaSosial): void
    {
        $this->db->begin_transaction();

        try {
            $stmtToko = $this->db->prepare(
                'INSERT INTO tentang_toko (id, deskripsi, alamat, nohp, hari_op, jam_op)
                 VALUES (1, ?, ?, ?, ?, ?)
                 ON DUPLICATE KEY UPDATE
                    deskripsi = VALUES(deskripsi),
                    alamat = VALUES(alamat),
                    nohp = VALUES(nohp),
                    hari_op = VALUES(hari_op),
                    jam_op = VALUES(jam_op)'
            );
            $stmtToko->bind_param(
                'sssss',
                $toko['deskripsi'],
                $toko['alamat'],
                $toko['nohp'],
                $toko['hari_op'],
                $toko['jam_op']
            );
            $stmtToko->execute();

            $stmtSosmed = $this->db->prepare(
                'INSERT INTO media_sosial
                    (id_video, akun_ig, link_ig, akun_fb, link_fb, akun_tt, link_tt)
                 VALUES (1, ?, ?, ?, ?, ?, ?)
                 ON DUPLICATE KEY UPDATE
                    akun_ig = VALUES(akun_ig),
                    link_ig = VALUES(link_ig),
                    akun_fb = VALUES(akun_fb),
                    link_fb = VALUES(link_fb),
                    akun_tt = VALUES(akun_tt),
                    link_tt = VALUES(link_tt)'
            );
            $stmtSosmed->bind_param(
                'ssssss',
                $mediaSosial['akun_ig'],
                $mediaSosial['link_ig'],
                $mediaSosial['akun_fb'],
                $mediaSosial['link_fb'],
                $mediaSosial['akun_tt'],
                $mediaSosial['link_tt']
            );
            $stmtSosmed->execute();

            $this->db->commit();
        } catch (Throwable $e) {
            $this->db->rollback();
            throw $e;
        }
    }
}

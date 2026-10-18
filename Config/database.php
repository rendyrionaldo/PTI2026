<?php
/**
 * Config/database.php
 * Koneksi MySQLi tunggal (singleton) untuk seluruh aplikasi.
 *
 * Pemakaian di Model:
 *   require_once __DIR__ . '/../Config/database.php';
 *   $db = db();
 */

$DB_Host     = 'localhost';
$DB_User     = 'root';
$DB_Password = '';
$DB_Name     = 'air_adv';

if (!function_exists('db')) {
    function db(): mysqli
    {
        static $koneksi = null;

        if ($koneksi instanceof mysqli) {
            return $koneksi;
        }

        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

        try {
            $koneksi = new mysqli('localhost', 'root', '', 'air_adv');
            $koneksi->set_charset('utf8mb4');
        } catch (mysqli_sql_exception $e) {
            error_log('Koneksi database gagal: ' . $e->getMessage());
            http_response_code(500);
            exit('Koneksi ke database gagal. Periksa konfigurasi di Config/database.php.');
        }

        return $koneksi;
    }
}

// Kompatibilitas kode lama yang memakai variabel $connect.
$connect = db();

return $connect;

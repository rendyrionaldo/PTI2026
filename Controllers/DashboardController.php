<?php
/**
 * Controllers/DashboardController.php
 * Ringkasan untuk halaman dashboard admin.
 */

require_once __DIR__ . '/../models/Product.php';
require_once __DIR__ . '/../models/Order.php';
require_once __DIR__ . '/../models/Admin.php';

class DashboardController
{
    private Product $products;
    private Pesanan $orders;
    private Admin $admins;

    public function __construct()
    {
        $this->products = new Product();
        $this->orders  = new Pesanan();
        $this->admins  = new Admin();
    }

    public function index(): void
    {
        wajib_admin();

        $dashboard = $this->products->ringkasanDashboard();
        $rekapPesanan = $this->orders->ringkasanDashboard();
        $dashboard['total_pesanan'] = $this->orders->jumlah();
        $dashboard['total_admin'] = $this->admins->jumlah();
        $dashboard['pesanan_status'] = $this->orders->jumlahPerStatus();
        $pesananTerbaru = $this->orders->dashboardTerbaru();

        $penjualanHarian = [];
        $penjualanByDate = [];
        foreach ($rekapPesanan['penjualan_harian'] as $baris) {
            $penjualanByDate[$baris['tanggal']] = $baris;
        }

        for ($offset = 6; $offset >= 0; $offset--) {
            $tanggal = date('Y-m-d', strtotime('-' . $offset . ' days'));
            $dataHari = $penjualanByDate[$tanggal] ?? [
                'omzet' => 0,
                'transaksi' => 0,
            ];
            $penjualanHarian[] = [
                'tanggal' => $tanggal,
                'label' => date('d/m', strtotime($tanggal)),
                'omzet' => (int) $dataHari['omzet'],
                'transaksi' => (int) $dataHari['transaksi'],
            ];
        }

        $omzetTertinggiHarian = max(1, ...array_column($penjualanHarian, 'omzet'));

        require VIEW_PATH . 'admin/dashboard.php';
    }
}

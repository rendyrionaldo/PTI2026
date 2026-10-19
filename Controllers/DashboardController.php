<?php
/**
 * Controllers/DashboardController.php
 * Ringkasan untuk halaman dashboard admin.
 */

require_once __DIR__ . '/../models/Product.php';

class DashboardController
{
    private Product $products;

    public function __construct()
    {
        $this->products = new Product();
    }

    public function index(): void
    {
        wajib_admin();

        $dashboard = $this->products->ringkasanDashboard();

        require VIEW_PATH . 'admin/dashboard.php';
    }
}

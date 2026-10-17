<?php
/**
 * Routes/web.php - Daftar routing aplikasi
 * Format: $routes[HTTP_METHOD][PATH] = 'Controller@method' atau 'view.php'
 */

return [
    'GET' => [
        '/'       => 'customer/beranda.php',
        '/produk'        => 'customer/produk.php',
        '/produk/detail' => 'customer/detailproduk.php',
        '/pesanan'       => 'customer/pesanan.php',
        '/pesanan/edit'  => 'customer/editpesanan.php',
        '/pembayaran'    => 'customer/pembayaran.php',
        '/tentang-kami'  => 'customer/tentangkami.php',
        '/login'         => 'auth/login.php',
        '/register'      => 'auth/daftar.php',
        '/ubah-password' => 'auth/ubahpassword.php',
    ],
    'POST' => [
        // '/login'          => 'AuthController@login',
        // '/register'       => 'AuthController@register',
        // '/ubah-password'  => 'AuthController@ubahPassword',
        // '/pesanan/buat'   => 'PesananController@store',
        // '/pesanan/update' => 'PesananController@update',
        // '/pesanan/batal'  => 'PesananController@destroy',
        // '/pembayaran/kirim' => 'PembayaranController@store',
    ],
];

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
        '/register/verifikasi'      => 'auth/verifikasi_otp.php',
        '/ubah-password/verifikasi' => 'auth/verifikasi_otp.php',
    ],
    'POST' => [
        '/login'            => 'AuthController@login',
        '/register'         => 'AuthController@register',
        '/ubah-password'    => 'AuthController@ubahPassword',
        '/verifikasi-otp'   => 'AuthController@verifikasiOtp',
        '/kirim-ulang-otp'  => 'AuthController@kirimUlangOtp',

        // Menunggu controller pesanan & pembayaran dibuat
        // '/pesanan/buat'     => 'OrderController@store',
        // '/pesanan/update'   => 'OrderController@update',
        // '/pesanan/batal'    => 'OrderController@destroy',
        // '/pembayaran/kirim' => 'PaymentController@store',
    ],
];

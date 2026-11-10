<?php
/**
 * Routes/web.php - Daftar routing aplikasi
 * Format: $routes[HTTP_METHOD][PATH] = 'Controller@method' atau 'view.php'
 */

return [
    'GET' => [
        '/'              => 'BannerController@beranda',
        '/produk'        => 'ProductController@index',
        '/produk/detail' => 'ProductController@detail',
        '/pesanan'       => 'PaymentController@riwayat',
        '/pesanan/edit'  => 'OrderController@edit',
        '/pembayaran'    => 'PaymentController@form',
        '/tentang-kami'  => 'StoreController@tentang',
        '/login'         => 'auth/login.php',
        '/register'      => 'auth/daftar.php',
        '/ubah-password' => 'auth/ubahpassword.php',
        '/register/verifikasi'      => 'auth/verifikasi_otp.php',
        '/ubah-password/verifikasi' => 'auth/verifikasi_otp.php',

        // Admin
        '/admin'               => 'DashboardController@index',
        '/admin/dashboard'     => 'DashboardController@index',
        '/admin/pembayaran'    => 'PaymentController@adminIndex',
        '/admin/pembayaran/bukti' => 'PaymentController@lihatBukti',
        '/admin/pesanan'       => 'OrderController@adminIndex',
        '/admin/produk'        => 'ProductController@adminIndex',
        '/admin/produk/tambah' => 'ProductController@create',
        '/admin/produk/edit'   => 'ProductController@edit',
        '/admin/produk/hapus'  => 'ProductController@hapus',
        '/admin/banner'        => 'BannerController@adminIndex',
        '/admin/banner/tambah' => 'BannerController@create',
        '/admin/banner/edit'   => 'BannerController@edit',
        '/admin/banner/hapus'  => 'BannerController@hapus',
        '/admin/tentang-adv'   => 'StoreController@adminTentang',
        '/admin/vidio'          => 'VideoController@adminIndex',
        '/admin/vidio/tambah'   => 'VideoController@create',
        '/admin/vidio/edit'     => 'VideoController@edit',
        '/admin/vidio/hapus'    => 'VideoController@hapus',
        '/admin/admin'          => 'AdminController@adminIndex',
        '/admin/admin/tambah'   => 'AdminController@create',
        '/admin/admin/edit'     => 'AdminController@edit',
        '/admin/admin/hapus'    => 'AdminController@hapus',
    ],
    'POST' => [
        '/login'            => 'AuthController@login',
        '/register'         => 'AuthController@register',
        '/ubah-password'    => 'AuthController@ubahPassword',
        '/verifikasi-otp'   => 'AuthController@verifikasiOtp',
        '/kirim-ulang-otp'  => 'AuthController@kirimUlangOtp',

        // Admin - Produk
        '/admin/produk/simpan'  => 'ProductController@store',
        '/admin/produk/update'  => 'ProductController@update',
        '/admin/produk/destroy' => 'ProductController@destroy',
        '/admin/banner/simpan'  => 'BannerController@store',
        '/admin/banner/update'  => 'BannerController@update',
        '/admin/banner/destroy' => 'BannerController@destroy',
        '/admin/tentang-adv/update' => 'StoreController@updateTentang',
        '/admin/vidio/simpan'   => 'VideoController@store',
        '/admin/vidio/update'   => 'VideoController@update',
        '/admin/vidio/destroy'  => 'VideoController@destroy',

        // Admin - Akun
        '/admin/admin/simpan'   => 'AdminController@store',
        '/admin/admin/update'   => 'AdminController@update',
        '/admin/admin/destroy'  => 'AdminController@destroy',
        '/admin/pembayaran/status' => 'PaymentController@updateStatus',
        '/admin/pesanan/status'    => 'OrderController@adminUpdateStatus',
        '/admin/pesanan/desain'    => 'OrderController@adminUploadDesain',
        '/admin/pesanan/desain/hapus' => 'OrderController@adminHapusDesain',

        // Pesanan customer
        '/pesanan'        => 'OrderController@index',
        '/pesanan/buat'     => 'OrderController@store',
        '/pesanan/update'   => 'OrderController@update',
        '/pesanan/batal'    => 'OrderController@batal',
        '/pesanan/revisi'   => 'OrderController@revisi',
        '/pembayaran/kirim' => 'PaymentController@kirim',
    ],
];

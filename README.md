# Air_Advinterior

Aplikasi pemesanan produk dan layanan desain/percetakan. Aplikasi dibuat dengan PHP dan MySQL/MariaDB menggunakan pola MVC sederhana, tanpa framework.

## Menjalankan di XAMPP

1. Letakkan folder proyek di `C:\xampp\htdocs\PTI2026`.
2. Jalankan Apache dan MySQL melalui XAMPP.
3. Siapkan database `air_adv` beserta tabel-tabel aplikasi. Dump/skema database tidak disertakan di repositori ini.
4. Periksa koneksi di `Config/database.php`. Pengaturan saat ini menggunakan host `localhost`, user `root`, tanpa kata sandi, dan database `air_adv`. Sesuaikan dengan instalasi lokal jika berbeda.
5. Buka `http://localhost/PTI2026/Public/`. `Public/.htaccess` mengarahkan request ke `app.php` dan memerlukan `mod_rewrite` Apache aktif.

### Email OTP (opsional untuk pengembangan)

Pengiriman email memerlukan pengaturan SMTP:

1. Salin `Config/mail.local.example.php` menjadi `Config/mail.local.php`.
2. Isi pengaturan SMTP lokal. Untuk Gmail, gunakan App Password.
3. `Config/mail.local.php` dikecualikan dari Git; jangan commit kredensial.

Tanpa SMTP, OTP ditulis ke `storage/otp.log` untuk keperluan pengembangan. Jangan gunakan mode ini untuk layanan produksi atau membagikan log tersebut.

## Struktur proyek

Gambaran hubungan folder utama:

```text
PTI2026/
|-- Config/       Pengaturan, helper, mailer, dan migrasi database
|-- Controllers/  Alur request dan penghubung model dengan view
|-- Email/src/    Library PHPMailer untuk email OTP
|-- Models/       Query dan operasi database per jenis data
|-- Public/       Document root, front controller, dan aset web
|-- Routes/       Peta URL ke controller atau view
|-- storage/      Log dan berkas internal yang tidak untuk diakses langsung
|-- View/         Halaman customer, admin, autentikasi, dan layout
|-- README.md     Panduan proyek ini
```

### Controller

| File | Tanggung jawab |
|---|---|
| `Controllers/AuthController.php` | Login, pendaftaran, ubah password, verifikasi OTP, dan kirim ulang OTP. |
| `Controllers/AdminController.php` | Daftar, tambah, ubah, dan hapus akun admin. |
| `Controllers/BannerController.php` | Menampilkan beranda dengan banner/video serta mengelola banner di admin. |
| `Controllers/DashboardController.php` | Mengumpulkan statistik produk, pesanan, admin, dan penjualan untuk dashboard. |
| `Controllers/OrderController.php` | Membuat, mengubah, membatalkan, merevisi, dan mengelola status pesanan. |
| `Controllers/PaymentController.php` | Riwayat dan proses pembayaran customer serta pemeriksaan pembayaran oleh admin. |
| `Controllers/ProductController.php` | Katalog/detail produk customer dan CRUD produk admin. |
| `Controllers/StoreController.php` | Halaman informasi toko dan pengelolaannya oleh admin. |
| `Controllers/VideoController.php` | CRUD video promosi untuk admin. |

### Isi folder `View/`

View bertugas menyajikan HTML. Pemrosesan data dan keputusan alur sebaiknya tetap berada di controller/model, bukan ditambahkan ke view.

| Folder/file | Tampilan |
|---|---|
| `View/customer/beranda.php` | Beranda, carousel banner, dan arsip video promosi. |
| `View/customer/produk.php` | Daftar dan pencarian produk. |
| `View/customer/detailproduk.php` | Informasi produk dan form membuat pesanan. |
| `View/customer/pesanan.php` | Riwayat pesanan, label status, dan aksi yang tersedia. |
| `View/customer/editpesanan.php` | Form mengubah pesanan customer. |
| `View/customer/pembayaran.php` | Informasi pembayaran dan upload bukti pembayaran. |
| `View/customer/tentangkami.php` | Informasi toko untuk customer. |
| `View/auth/login.php` | Form login. |
| `View/auth/daftar.php` | Form pendaftaran akun customer. |
| `View/auth/verifikasi_otp.php` | Form memasukkan atau meminta ulang kode OTP. |
| `View/auth/ubahpassword.php` | Form meminta perubahan password. |
| `View/layout/header.php` | `<head>`, pemuatan CSS, header situs, dan awal konten customer. |
| `View/layout/navbar.php` | Navigasi customer dan tautan autentikasi. |
| `View/layout/footer.php` | Footer, media sosial toko, dan pemuatan JavaScript customer. |
| `View/admin/dashboard.php` | Statistik, rekap penjualan, dan pesanan terbaru admin. |
| `View/admin/tentand_adv.php` | Form informasi toko/media sosial untuk admin. |
| `View/admin/Banner/banner_ad.php` | Daftar banner admin. |
| `View/admin/Banner/banner_tambah.php` | Form tambah banner; juga ditampilkan kembali saat validasi gagal. |
| `View/admin/Banner/banner_edit.php` | Form ubah banner. |
| `View/admin/Banner/banner_hapus.php` | Konfirmasi penghapusan banner. |
| `View/admin/Produk/produk_ad.php` | Daftar produk admin. |
| `View/admin/Produk/produk_tambah.php` | Form tambah produk. |
| `View/admin/Produk/produk_edit.php` | Form ubah produk. |
| `View/admin/Produk/produk_hapus.php` | Konfirmasi penghapusan produk. |
| `View/admin/Pemesanan/pesanan_ad.php` | Daftar pesanan dan pengaturan status pesanan. |
| `View/admin/Pemesanan/pembayaran.php` | Daftar pembayaran customer dan pengaturan status pembayaran. |
| `View/admin/UserAdmin/admin_ad.php` | Daftar akun admin. |
| `View/admin/UserAdmin/admin_tambah.php` | Form tambah akun admin. |
| `View/admin/UserAdmin/admin_edit.php` | Form ubah akun admin. |
| `View/admin/UserAdmin/admin_hapus.php` | Konfirmasi penghapusan akun admin. |
| `View/admin/Vidio/video_ad.php` | Daftar video promosi admin. Nama folder `Vidio` mengikuti struktur yang saat ini dipakai controller. |
| `View/admin/Vidio/vidio_tambah.php` | Form tambah video promosi. |
| `View/admin/Vidio/vidio_edit.php` | Form ubah video promosi. |
| `View/admin/Vidio/vidio_hapus.php` | Konfirmasi penghapusan video promosi. |
| `View/admin/layout/header.php` | Kerangka halaman admin, sidebar, menu, dan pesan notifikasi. |
| `View/admin/layout/footer.php` | Penutup layout admin. |

### Isi folder `Models/`

Setiap model berisi operasi database untuk satu bagian data. Model admin dan customer sama-sama memakai tabel `user`, tetapi tugasnya berbeda.

| File | Isi dan kegunaan |
|---|---|
| [`Models/Admin.php`](./Models/Admin.php) | Mengelola akun dengan role Admin: daftar, cari, tambah, ubah, hapus, dan hitung akun admin. Saat membuat akun, model meng-hash password sebelum menyimpannya. |
| [`Models/User.php`](./Models/User.php) | Operasi data akun untuk login, pendaftaran, dan OTP: cari username/email/ID, tambah user, simpan/cek/hapus OTP, tandai verifikasi, serta simpan hash password baru. |
| [`Models/Product.php`](./Models/Product.php) | Mengambil, mencari, menambah, mengubah, dan menghapus produk; menyediakan jumlah produk untuk dashboard. |
| [`Models/Order.php`](./Models/Order.php) | Mengelola pesanan customer/admin, perubahan status, revisi, pembatalan, serta ringkasan dan daftar pesanan dashboard. Nama class di dalam file ini adalah `Pesanan`. |
| [`Models/Payment.php`](./Models/Payment.php) | Mengambil data pembayaran, menyimpan bukti pembayaran, serta mengubah status pembayaran. |
| [`Models/Banner.php`](./Models/Banner.php) | Operasi data banner untuk halaman beranda dan pengelolaan admin. |
| [`Models/Video.php`](./Models/Video.php) | Operasi data video promosi untuk halaman beranda dan pengelolaan admin. |
| [`Models/StoreInfo.php`](./Models/StoreInfo.php) | Mengambil dan menyimpan informasi toko serta tautan media sosial. |

### Isi folder `Config/`

| File/folder | Isi dan kegunaan |
|---|---|
| `Config/database.php` | Membuat koneksi MySQLi bersama melalui fungsi `db()`. Kredensial database lokal diatur di sini. |
| `Config/helpers.php` | Helper URL, escape HTML, format Rupiah, gambar, akses customer/admin, serta label status dan aturan aksi pesanan. |
| `Config/mailer.php` | Menyiapkan PHPMailer, aturan OTP, dan fungsi membuat/mengirim OTP. Jika SMTP tidak diisi, OTP pengembangan dicatat ke `storage/otp.log`. |
| `Config/mail.local.example.php` | Template pengaturan SMTP; salin menjadi `mail.local.php` untuk konfigurasi lokal. |
| `Config/mail.local.php` | Konfigurasi SMTP lokal yang bersifat rahasia dan tidak dilacak Git. |
| `Config/migrations/20261018_add_otp_user.sql` | Menambahkan kolom OTP dan verifikasi ke tabel `user`. |
| `Config/migrations/20261103_align_pesanan_status.sql` | Mengubah enum status pesanan agar sesuai dengan status yang digunakan model pesanan. |

### Isi folder `Public/`

| File/folder | Isi dan kegunaan |
|---|---|
| `Public/.htaccess` | Mengarahkan request yang bukan file/folder fisik ke `app.php` melalui Apache `mod_rewrite`. |
| `Public/app.php` | Front controller yang dipakai rewrite: memulai sesi, menerapkan pemeriksaan akses, memetakan route, dan memanggil controller/view. |
| `Public/index.php` | Front controller alternatif yang masih dipertahankan; aturan rewrite saat ini menunjuk ke `app.php`. |
| `Public/Asset/CSS/style.css` | Reset, variabel global, tipografi, dan aturan dasar bersama. |
| `Public/Asset/CSS/front_style.css` | Header, navigasi, banner, arsip video, dan footer customer. |
| `Public/Asset/CSS/front_pages.css` | Halaman customer/auth seperti produk, form, pesanan, pembayaran, dan halaman informasi. |
| `Public/Asset/CSS/back_style.css` | Seluruh tampilan admin, termasuk dashboard, tabel, form, dan layout responsif. |
| `Public/Asset/JS/halaman.js` | Interaksi halaman customer/auth: toggle password, unggah file, pencarian produk, subtotal, dan konfirmasi aksi. |
| `Public/Asset/JS/slider.js` | Carousel banner dan toggle menu navigasi pada layar kecil. |
| `Public/Asset/Gambar/` | Logo, gambar banner, dan gambar katalog yang digunakan situs. |
| `Public/Upload/` | File yang perlu ditampilkan/dibuka dari area publik, seperti file contoh pesanan. Berisi `.gitignore` untuk mengabaikan unggahan lokal. |

### Folder pendukung dan file root

| Folder/file | Isi dan kegunaan |
|---|---|
| `Routes/web.php` | Daftar URL `GET` dan `POST` serta controller/metode atau view yang menangani setiap URL. |
| `Email/src/` | Implementasi PHPMailer dan kelas pendukung SMTP/OAuth; dipakai untuk email OTP. |
| `storage/` | Penyimpanan internal aplikasi. `.htaccess` mencegah akses HTTP langsung; subfolder `pembayaran/` menyimpan bukti pembayaran dan `otp.log` dipakai untuk OTP mode pengembangan. |
| `.gitignore` | Mengecualikan file konfigurasi email rahasia dan log OTP dari Git. |
| `README.md` | Dokumentasi cara menjalankan, struktur, alur, dan catatan aplikasi. |

### Password: lokasi hash dan verifikasi

Password tidak disimpan sebagai teks biasa. PHP membuat hash satu arah dengan `password_hash(..., PASSWORD_DEFAULT)`; hash disimpan di kolom `user.password`. Saat login, `password_verify()` membandingkan password yang dimasukkan dengan hash di database. Hash tidak didekripsi kembali.

- Pendaftaran customer: [`Controllers/AuthController.php`](./Controllers/AuthController.php), metode `register()` membuat hash; [`Models/User.php`](./Models/User.php), metode `tambah()` menyimpan hash tersebut.
- Login customer/admin: [`Controllers/AuthController.php`](./Controllers/AuthController.php), metode `login()` memverifikasi hash dengan `password_verify()`.
- Ubah password customer: `ubahPassword()` membuat hash dan menahannya di sesi sampai OTP terverifikasi; setelah itu `verifikasiOtp()` menyerahkannya ke `Models/User.php::ubahPassword()` untuk disimpan.
- Buat akun admin: [`Models/Admin.php`](./Models/Admin.php), metode `tambah()` membuat hash sebelum insert.
- Ubah password admin: [`Controllers/AdminController.php`](./Controllers/AdminController.php), metode `update()` membuat hash jika password baru diisi; [`Models/Admin.php`](./Models/Admin.php), metode `ubah()` menyimpan hash. Jika kolom password dibiarkan kosong saat edit, password lama dipertahankan.

## Pola MVC dan alur request

Contoh alur membuka katalog:

1. Browser meminta `GET /produk`.
2. `Public/app.php` mencari path tersebut di `Routes/web.php`.
3. Route memanggil `ProductController@index`.
4. Controller menggunakan model untuk mengambil data, kemudian memuat `View/customer/produk.php`.
5. View menampilkan isi dengan layout bersama dari `View/layout/`.

Route admin dilindungi pemeriksaan admin pada controller. Halaman dan proses pesanan customer juga memerlukan login. Saat menambahkan fitur, letakkan query/operasi data di `Models/`, alur request di `Controllers/`, tampilan di `View/`, dan URL di `Routes/web.php`.

## Fitur utama

- Katalog dan detail produk.
- Pembuatan, pengubahan, pembatalan, serta permintaan revisi pesanan.
- Pengiriman bukti pembayaran dan pemeriksaan status pembayaran oleh admin.
- Akun customer/admin, pendaftaran dan ubah password dengan verifikasi OTP.
- Pengelolaan produk, pesanan, banner, informasi toko, video, dan akun admin.
- Dashboard admin dengan ringkasan produk, pesanan, akun admin, omzet terverifikasi, dan rekap penjualan harian.

## Migrasi database

File perubahan skema berada di `Config/migrations/`. Jalankan migrasi terhadap database `air_adv` hanya setelah memastikan database dan cadangannya sesuai:

- `20261018_add_otp_user.sql`: menambahkan kolom OTP/verifikasi ke tabel `user`.
- `20261103_align_pesanan_status.sql`: menyelaraskan enum status pada tabel `pesanan`.

Periksa isi SQL dan kondisi skema database terlebih dahulu sebelum menjalankan migrasi.

## Catatan perubahan dan perapian

- Label status pembayaran dan status pesanan di riwayat pesanan dibuat jelas; lencana status pesanan menggunakan tampilan kapsul dengan warna sesuai tahapnya.
- Kartu produk dibuat menyesuaikan ruang layar, dan area gambar membatasi gambar agar tidak meluber.
- Folder model diseragamkan menjadi `Models/`, dengan referensi PHP disesuaikan.
- File PHP kosong yang tidak digunakan dibersihkan. `Public/app.php` dan `Public/index.php` tetap dipertahankan; routing standar melalui `app.php`.
- CSS dashboard lama/duplikat yang tidak dipakai dibersihkan sambil mempertahankan layout responsif dan tampilan dashboard yang aktif.
- Kartu statistik “Rata-rata Harga” dan “Harga Tertinggi” dihapus dari dashboard; ringkasan produk kini hanya mengambil jumlah produk.

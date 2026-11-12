# Dokumentasi Perubahan Hasil UAT

**Tanggal:** 12 November 2026  
**Proyek:** PTI2026 — Air_Advinterior  
**Tujuan:** Mencatat masukan UAT, perubahan yang diterapkan, dan pemeriksaan teknis setelah revisi.

## Ringkasan

UAT menemukan beberapa masalah pada pengalaman penggunaan katalog, login, formulir revisi, pengelolaan status pembayaran, tata letak admin, dan keamanan halaman setelah logout. Perbaikan dilakukan pada tampilan dan logika backend. Perubahan aturan pembatalan pesanan tidak termasuk dalam revisi ini.

## Rincian perubahan

### 1. Ukuran kartu hasil pencarian produk

- **Masukan UAT:** Saat pencarian hanya menemukan satu produk, kartunya melebar memenuhi ruang yang tersedia, berbeda dari ukuran kartu pada daftar produk awal.
- **Perubahan:** Grid produk menggunakan `auto-fill`, bukan `auto-fit`. Kolom kosong tetap dipertahankan sehingga hasil yang sedikit tidak membuat kartu membesar.
- **Pemuatan aset:** Versi URL CSS diperbarui agar browser mengambil stylesheet yang baru.
- **Berkas:** `Public/Asset/CSS/front_pages.css`, `View/layout/header.php`.

### 2. Pengisian ulang kolom login

- **Masukan UAT:** Jika satu informasi login salah, seluruh kolom tidak seharusnya direset.
- **Perubahan:** Jika username cocok dengan akun tetapi password salah, username tetap terisi. Jika username tidak ditemukan, kolom username dikosongkan. Password selalu kosong setelah kegagalan login agar tidak ditampilkan atau dipertahankan di form.
- **Pesan kesalahan:** Tetap menggunakan pesan umum “Username atau password salah” agar respons tidak mengungkap apakah username tertentu terdaftar.
- **Berkas:** `Controllers/AuthController.php`, `View/auth/login.php` (view yang sudah ada untuk menampilkan nilai username).

### 3. Tata letak formulir Minta Revisi

- **Masukan UAT:** Bagian formulir revisi terlihat menumpuk dan tidak rapi.
- **Penyebab:** Aturan CSS untuk form aksi langsung turut memengaruhi form revisi yang berada di dalam elemen `<details>`.
- **Perubahan:** Aksi pesanan diberi pembungkus tersendiri. Aturan form aksi dibatasi ke anak langsung, sehingga tidak lagi mengenai form revisi. Form revisi ditata sebagai panel berlebar penuh saat dibuka; pada layar kecil, tombol menggunakan susunan dua kolom dan panel revisi mengambil lebar penuh.
- **Berkas:** `View/customer/pesanan.php`, `Public/Asset/CSS/front_pages.css`, `View/layout/header.php`.

### 4. Status pembayaran final setelah diproses

- **Masukan/keputusan UAT:** Status pembayaran yang sudah diverifikasi atau ditolak tidak boleh diubah lagi melalui pengelolaan status biasa. Revisi ini khusus pembayaran dan tidak mengubah aturan status pembatalan pesanan.
- **Perubahan antarmuka admin:**
  - Form keputusan hanya ditampilkan untuk pembayaran berstatus “menunggu verifikasi”.
  - Admin memilih “Diverifikasi” atau “Ditolak”; opsi “menunggu verifikasi” tidak tersedia sebagai nilai tujuan.
  - Setelah diproses, baris pembayaran menampilkan penanda “Status final”, bukan dropdown.
- **Perubahan backend:**
  - Model hanya menerima keputusan “diverifikasi” atau “ditolak”.
  - Status sumber harus masih “menunggu verifikasi”. Pembayaran final atau ID yang tidak ditemukan ditolak.
  - Perubahan status memakai transaksi dan penguncian baris (`FOR UPDATE`) untuk mencegah keputusan berulang/bersamaan.
  - Saat diverifikasi, perubahan status pembayaran dan pesanan ke “dicetak” berada dalam transaksi yang sama.
  - Penolakan tidak menghapus riwayat pembayaran. Customer tetap dapat mengirim bukti baru, yang disimpan sebagai entri pembayaran baru oleh alur yang sudah ada.
- **Berkas:** `Models/Payment.php`, `Controllers/PaymentController.php`, `View/admin/Pemesanan/pembayaran.php`, `Public/Asset/CSS/back_style.css`, `View/admin/layout/header.php`.

### 5. Sidebar dan area konten admin

- **Masukan UAT:** Saat halaman admin panjang—terutama Tentang Adv—sidebar ikut memanjang mengikuti isi halaman, atau bagian bawah sidebar terasa bertumpuk dengan footer. Pada skala tampilan 100%, area juga terasa terpotong.
- **Perubahan tata letak desktop:**
  - Layout admin menggunakan tinggi viewport (`100vh` dengan `100dvh` sebagai dukungan viewport dinamis).
  - Area shell memiliki batas tinggi yang jelas; isi halaman admin bergulir pada `.admin-content`, bukan memperpanjang halaman dan sidebar.
  - Sidebar tetap menjadi kolom di samping konten. Navigasi dan area akun/logout tetap terpisah dari area scroll konten.
  - Footer global dipindahkan ke dalam kolom `.admin-main`, setelah area konten; footer tidak lagi melintang di atas atau menutupi bawah sidebar.
  - Padding vertikal footer dikurangi agar dimensinya lebih ringkas.
- **Responsif:** Pada layar sempit, tinggi tetap kembali mengikuti konten dan halaman menggunakan scroll normal; pembatasan scroll desktop tidak dipaksakan ke layout mobile.
- **Pemuatan aset:** Versi CSS admin diperbarui agar browser mengambil aturan layout terbaru.
- **Berkas:** `Public/Asset/CSS/back_style.css`, `View/admin/layout/header.php`, `View/admin/layout/footer.php`.

### 6. Tombol Back setelah logout

- **Masukan UAT:** Setelah logout, tombol Back browser masih menampilkan halaman terautentikasi dari cache sampai pengguna berinteraksi.
- **Perubahan:**
  - Request halaman `/admin`, `/pesanan`, dan `/pembayaran` beserta subhalamannya mengirim header `Cache-Control: no-store, no-cache, must-revalidate, max-age=0`, `Pragma: no-cache`, dan `Expires: 0`.
  - Logout mengosongkan data sesi, menghapus cookie sesi dengan atribut cookie yang sesuai, menghancurkan sesi, lalu mengarahkan pengguna ke halaman login.
- **Berkas:** `Public/app.php`.

## Skenario penerimaan yang relevan

Skenario berikut mendeskripsikan perilaku yang dituju untuk pengujian ulang UAT:

| Area | Skenario | Hasil yang diharapkan |
|---|---|---|
| Pencarian produk | Cari nama yang hanya cocok dengan satu produk | Kartu hasil tetap berukuran seperti kartu katalog normal. |
| Login | Username terdaftar, password salah | Username tetap terisi; password kosong; pesan kesalahan tetap umum. |
| Login | Username tidak ditemukan | Username dan password kosong; pesan kesalahan tetap umum. |
| Form revisi | Buka “Minta Revisi” pada desktop dan ponsel | Form tampil di bawah tombol, tidak bertumpuk/terjepit, dan tetap dapat dikirim. |
| Pembayaran | Ubah pembayaran yang menunggu menjadi diverifikasi | Status pembayaran menjadi final dan status pesanan menjadi “dicetak”. |
| Pembayaran | Ubah pembayaran yang menunggu menjadi ditolak | Status entri pembayaran menjadi final; customer dapat mengirim bukti baru sebagai entri terpisah. |
| Pembayaran | Kirim perubahan ulang untuk status final melalui request | Backend menolak perubahan; status final tidak berubah. |
| Admin desktop | Buka halaman panjang seperti Tentang Adv pada skala 100% | Header dan footer tetap pada layout; konten yang bergulir; sidebar tidak bertambah tinggi mengikuti konten. |
| Admin mobile | Buka halaman panjang | Halaman kembali menggunakan scroll normal dan konten tidak terpotong oleh aturan scroll desktop. |
| Logout | Logout, kemudian gunakan tombol Back browser | Halaman terautentikasi tidak ditampilkan dari cache; pengguna harus login kembali untuk mengaksesnya. |

## Validasi teknis yang dilakukan

- Pemeriksaan sintaks PHP menggunakan PHP CLI XAMPP berhasil untuk berkas PHP yang diubah pada sesi revisi.
- `git diff --check` berhasil tanpa laporan whitespace error.
- Validasi tersebut adalah pemeriksaan sintaks dan patch; bukan pengganti pengujian browser lintas perangkat atau simulasi database untuk seluruh skenario penerimaan di atas.

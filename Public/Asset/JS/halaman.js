/* halaman.js - Interaksi kecil halaman customer & auth */
document.addEventListener('DOMContentLoaded', function () {

    // ---------- Tampilkan / sembunyikan password ----------
    document.querySelectorAll('[data-toggle-sandi]').forEach(function (tombol) {
        tombol.addEventListener('click', function () {
            var input = tombol.parentElement.querySelector('input');
            var tampil = input.type === 'password';
            input.type = tampil ? 'text' : 'password';
            tombol.setAttribute('aria-label', tampil ? 'Sembunyikan password' : 'Tampilkan password');
            tombol.querySelector('i').className = tampil ? 'fa-regular fa-eye-slash' : 'fa-regular fa-eye';
        });
    });

    // ---------- Area unggah berkas: tampilkan nama file ----------
    document.querySelectorAll('.dropzone').forEach(function (zona) {
        var input = zona.querySelector('input[type="file"]');
        var nama = zona.querySelector('[data-nama-berkas]');
        var awal = nama ? nama.textContent : '';

        input.addEventListener('change', function () {
            if (input.files.length) {
                nama.textContent = input.files[0].name;
                zona.classList.add('terisi');
            } else {
                nama.textContent = awal;
                zona.classList.remove('terisi');
            }
        });
        ['dragenter', 'dragover'].forEach(function (ev) {
            zona.addEventListener(ev, function () { zona.classList.add('aktif'); });
        });
        ['dragleave', 'drop'].forEach(function (ev) {
            zona.addEventListener(ev, function () { zona.classList.remove('aktif'); });
        });
    });

    // ---------- Salin nomor rekening ----------
    document.querySelectorAll('[data-salin]').forEach(function (tombol) {
        tombol.addEventListener('click', function () {
            var teks = tombol.getAttribute('data-salin');
            var label = tombol.querySelector('span');
            var awal = label.textContent;

            function selesai() {
                label.textContent = 'Tersalin';
                setTimeout(function () { label.textContent = awal; }, 1800);
            }
            if (navigator.clipboard && window.isSecureContext) {
                navigator.clipboard.writeText(teks).then(selesai);
            } else {
                var temp = document.createElement('textarea');
                temp.value = teks;
                document.body.appendChild(temp);
                temp.select();
                document.execCommand('copy');
                document.body.removeChild(temp);
                selesai();
            }
        });
    });

    // ---------- Cari produk (filter di browser) ----------
    var cari = document.getElementById('cariProduk');
    if (cari) {
        var kartu = document.querySelectorAll('.produk-kartu');
        var kosong = document.getElementById('kosongProduk');

        cari.addEventListener('input', function () {
            var kata = cari.value.trim().toLowerCase();
            var terlihat = 0;
            kartu.forEach(function (k) {
                var cocok = k.getAttribute('data-nama').indexOf(kata) !== -1;
                k.hidden = !cocok;
                if (cocok) terlihat++;
            });
            if (kosong) kosong.hidden = terlihat > 0;
        });
    }

    // ---------- Subtotal otomatis di form pesan ----------
    var formPesan = document.querySelector('form[data-harga]');
    if (formPesan) {
        var harga = parseInt(formPesan.getAttribute('data-harga'), 10) || 0;
        var jumlah = formPesan.querySelector('input[name="jumlah"]');
        var keluar = formPesan.querySelector('[data-subtotal]');

        function hitung() {
            var n = Math.max(1, parseInt(jumlah.value, 10) || 1);
            keluar.textContent = 'Rp ' + (harga * n).toLocaleString('id-ID');
        }
        jumlah.addEventListener('input', hitung);
        hitung();
    }

    // ---------- Konfirmasi sebelum aksi penting ----------
    document.querySelectorAll('[data-konfirmasi]').forEach(function (el) {
        var ev = el.tagName === 'FORM' ? 'submit' : 'click';
        el.addEventListener(ev, function (e) {
            if (!window.confirm(el.getAttribute('data-konfirmasi'))) e.preventDefault();
        });
    });
});
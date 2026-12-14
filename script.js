// script.js : interaksi kecil (file JavaScript external)
document.addEventListener('DOMContentLoaded', function () {

    // Tutup pesan notifikasi
    document.querySelectorAll('.alert-tutup').forEach(function (tombol) {
        tombol.addEventListener('click', function () {
            tombol.closest('.alert').remove();
        });
    });

    // Tampilkan / sembunyikan password pada form login & registrasi
    var cekLihat = document.getElementById('lihat-password');
    var inputPass = document.getElementById('password');
    if (cekLihat && inputPass) {
        cekLihat.addEventListener('change', function () {
            inputPass.type = cekLihat.checked ? 'text' : 'password';
        });
    }

    // Kode tiket otomatis huruf besar
    var kode = document.getElementById('kode_tiket');
    if (kode) {
        kode.addEventListener('input', function () {
            kode.value = kode.value.toUpperCase();
        });
    }
});

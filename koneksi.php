<?php
// koneksi.php : konfigurasi, konstanta, data referensi, dan koneksi database

date_default_timezone_set('Asia/Jakarta');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ---- Konstanta (define & const) ----
define('NAMA_EVENT', 'Tech Fest Ilkom');
const PENYELENGGARA = 'Himpunan Mahasiswa Jurusan Ilmu Komputer';
const MAKS_TIKET = 10;

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'db_uap_simevent');

// ---- Array data referensi ----
$daftar_instansi = [
    'Universitas Lampung',
    'Institut Teknologi Sumatera',
    'Universitas Teknokrat Indonesia',
    'Universitas Bandar Lampung',
    'UIN Raden Intan Lampung',
    'Umum / Instansi Lain',
];

$daftar_sesi = [
    'Seminar Nasional AI',
    'Workshop Web Modern',
    'Workshop Keamanan Siber',
    'Kompetisi UI/UX',
];

$daftar_jenis   = ['Mahasiswa', 'Umum'];
$daftar_fasilitas = ['Sertifikat Cetak', 'Modul Workshop', 'Makan Siang'];
$daftar_kode_tiket = ['EVT-VIP-01', 'EVT-REG-02', 'EVT-VIP-03', 'EVT-REG-04'];

// ---- Koneksi MySQL ----
mysqli_report(MYSQLI_REPORT_OFF);
$koneksi = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if (!$koneksi) {
    die('Koneksi database gagal. Pastikan MySQL berjalan dan database.sql sudah diimport.');
}
mysqli_set_charset($koneksi, 'utf8mb4');

// ---- Fungsi 1: variable scope GLOBAL ----
// Mengambil jumlah seluruh peserta memakai variabel $koneksi dari luar fungsi.
function total_peserta()
{
    global $koneksi;
    $hasil = mysqli_query($koneksi, 'SELECT COUNT(*) AS total FROM peserta_event');
    $baris = mysqli_fetch_assoc($hasil);
    return (int) $baris['total'];
}

// ---- Fungsi 2: variable scope STATIC ----
// Nomor urut otomatis untuk tabel; nilainya bertahan di setiap pemanggilan.
function nomor_urut()
{
    static $nomor = 0;
    $nomor++;
    return $nomor;
}

require_once __DIR__ . '/partials/helper.php';

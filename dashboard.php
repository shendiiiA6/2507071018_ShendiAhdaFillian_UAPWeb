<?php
require_once 'koneksi.php';

// Proteksi: wajib login
if (!isset($_SESSION['panitia'])) {
    header('Location: auth.php');
    exit;
}

// Ringkasan angka untuk kartu
$ringkas = mysqli_fetch_assoc(mysqli_query($koneksi,
    "SELECT COUNT(*) AS peserta,
            COALESCE(SUM(jumlah_tiket), 0) AS tiket,
            COALESCE(SUM(jenis_peserta = 'Mahasiswa'), 0) AS mahasiswa,
            COALESCE(SUM(jenis_peserta = 'Umum'), 0) AS umum
     FROM peserta_event"));

$judul = 'Dashboard';
$aktif = 'dashboard';
require 'partials/header.php';
?>
<main class="kontainer">

    <section class="hero">
        <img src="assets/banner.svg" alt="Banner <?= e(NAMA_EVENT) ?>: seminar dan workshop teknologi" width="1200" height="300">
        <p class="sapaan">Halo, <strong><?= e($_SESSION['panitia']['nama']) ?></strong>.
            Baca <a href="#aturan-acara">aturan acara</a> sebelum melayani registrasi ulang peserta.</p>
    </section>

    <section class="grid-ringkas" aria-label="Ringkasan pendaftaran">
        <article class="card card-ringkas">
            <span class="badge">Terdata</span>
            <p class="angka"><?= (int) $ringkas['peserta'] ?></p>
            <p class="label">Total peserta</p>
        </article>
        <article class="card card-ringkas">
            <span class="badge">Tiket</span>
            <p class="angka"><?= (int) $ringkas['tiket'] ?></p>
            <p class="label">Tiket terjual</p>
        </article>
        <article class="card card-ringkas">
            <span class="badge">Kampus</span>
            <p class="angka"><?= (int) $ringkas['mahasiswa'] ?></p>
            <p class="label">Peserta mahasiswa</p>
        </article>
        <article class="card card-ringkas">
            <span class="badge">Publik</span>
            <p class="angka"><?= (int) $ringkas['umum'] ?></p>
            <p class="label">Peserta umum</p>
        </article>
    </section>

    <section class="card" id="rundown">
        <h2>Rundown Acara</h2>
        <div class="tabel-bungkus">
            <table class="tabel-rundown">
                <thead>
                    <tr>
                        <th rowspan="2">Hari</th>
                        <th colspan="2">Sesi Pagi &amp; Siang</th>
                        <th rowspan="2">Lokasi</th>
                    </tr>
                    <tr>
                        <th>Sesi Pagi</th>
                        <th>Sesi Siang</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <th scope="row">Hari ke-1</th>
                        <td>Seminar Nasional AI</td>
                        <td>Workshop Web Modern</td>
                        <td>Aula Gedung G</td>
                    </tr>
                    <tr>
                        <th scope="row">Hari ke-2</th>
                        <td>Workshop Keamanan Siber</td>
                        <td>Kompetisi UI/UX</td>
                        <td>Lab Komputer 1 &amp; 2</td>
                    </tr>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="4"><strong>Catatan:</strong> Peserta wajib melakukan registrasi ulang 30 menit sebelum sesi dimulai.</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </section>

    <section class="card blok-info">
        <aside class="kotak-ketentuan" id="aturan-acara">
            <h2>Aturan Acara</h2>
            <ul>
                <li>Satu kode tiket hanya untuk satu kali pendaftaran.</li>
                <li>Maksimal <?= MAKS_TIKET ?> tiket per pendaftaran.</li>
                <li>Peserta membawa kartu identitas atau KTM.</li>
                <li>Sertifikat cetak diambil di meja registrasi.</li>
                <li>Perubahan data peserta melalui panitia.</li>
            </ul>
            <p class="tautan-luar">Lokasi kampus: <a href="https://www.unila.ac.id" target="_blank" rel="noopener">www.unila.ac.id</a></p>
        </aside>

        <article class="alur">
            <h2>Alur Registrasi Ulang</h2>
            <ol>
                <li>Peserta datang 30 menit sebelum sesi dimulai.</li>
                <li>Tunjukkan kode tiket kepada panitia.</li>
                <li>Panitia mencocokkan kode di menu Data Peserta.</li>
                <li>Peserta menandatangani daftar hadir dan menerima modul.</li>
                <li>Peserta masuk ke ruangan sesi.</li>
            </ol>
        </article>
    </section>

    <section class="card bersih" id="sesi">
        <h2>Daftar Sesi Workshop</h2>
        <ul class="daftar-sesi">
            <?php foreach ($daftar_sesi as $sesi): ?>
                <li><?= e($sesi) ?></li>
            <?php endforeach; ?>
        </ul>
        <p class="aksi-baris">
            <a class="btn btn-utama" href="tambah.php">Tambah Peserta</a>
            <a class="btn btn-garis" href="index.php">Lihat Data Peserta</a>
        </p>
    </section>

</main>
<?php require 'partials/footer.php'; ?>

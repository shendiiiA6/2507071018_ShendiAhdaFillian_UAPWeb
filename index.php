<?php
require_once 'koneksi.php';

// Proteksi: wajib login
if (!isset($_SESSION['panitia'])) {
    header('Location: auth.php');
    exit;
}

// Parameter pencarian & filter (GET)
$cari     = trim($_GET['cari'] ?? '');
$f_instansi = $_GET['instansi'] ?? '';
$f_jenis    = $_GET['jenis'] ?? '';

$sql    = 'SELECT * FROM peserta_event WHERE 1=1';
$tipe   = '';
$param  = [];

if ($cari !== '') {
    $sql .= ' AND (kode_tiket LIKE ? OR nama_peserta LIKE ? OR instansi LIKE ?)';
    $like = '%' . $cari . '%';
    $tipe .= 'sss';
    array_push($param, $like, $like, $like);
}
if ($f_instansi !== '' && in_array($f_instansi, $daftar_instansi, true)) {
    $sql .= ' AND instansi = ?';
    $tipe .= 's';
    $param[] = $f_instansi;
} else {
    $f_instansi = '';
}
if ($f_jenis !== '' && in_array($f_jenis, $daftar_jenis, true)) {
    $sql .= ' AND jenis_peserta = ?';
    $tipe .= 's';
    $param[] = $f_jenis;
} else {
    $f_jenis = '';
}
$sql .= ' ORDER BY id DESC';

$stmt = mysqli_prepare($koneksi, $sql);
if ($param) {
    mysqli_stmt_bind_param($stmt, $tipe, ...$param);
}
mysqli_stmt_execute($stmt);
$hasil = mysqli_stmt_get_result($stmt);
$jumlah_tampil = mysqli_num_rows($hasil);

$judul = 'Data Peserta';
$aktif = 'index';
require 'partials/header.php';
?>
<main class="kontainer">

    <section class="card">
        <h1>Data Peserta</h1>

        <form method="GET" action="index.php" class="form-cari">
            <fieldset>
                <legend>Cari &amp; Saring Peserta</legend>
                <div class="baris-cari">
                    <div>
                        <label for="cari">Kata kunci</label>
                        <input type="search" id="cari" name="cari" placeholder="Kode tiket, nama, atau instansi" value="<?= e($cari) ?>">
                    </div>
                    <div>
                        <label for="instansi">Instansi</label>
                        <select id="instansi" name="instansi">
                            <option value="">Semua instansi</option>
                            <?php foreach ($daftar_instansi as $ins): ?>
                                <option value="<?= e($ins) ?>" <?= $f_instansi === $ins ? 'selected' : '' ?>><?= e($ins) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label for="jenis">Jenis peserta</label>
                        <select id="jenis" name="jenis">
                            <option value="">Semua jenis</option>
                            <?php foreach ($daftar_jenis as $jn): ?>
                                <option value="<?= e($jn) ?>" <?= $f_jenis === $jn ? 'selected' : '' ?>><?= e($jn) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="tombol-cari">
                        <button type="submit" class="btn btn-utama">Cari</button>
                        <a href="index.php" class="btn btn-garis">Reset</a>
                    </div>
                </div>
            </fieldset>
        </form>
    </section>

    <section class="card">
        <div class="judul-tabel">
            <h2>Daftar Peserta</h2>
            <p class="info-jumlah">Menampilkan <?= $jumlah_tampil ?> dari <?= total_peserta() ?> peserta</p>
            <a class="btn btn-utama" href="tambah.php">Tambah Peserta</a>
        </div>

        <table class="tabel-peserta">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode Tiket</th>
                    <th>Peserta</th>
                    <th>Jenis</th>
                    <th>Tiket</th>
                    <th>Fasilitas</th>
                    <th>Jadwal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($hasil)): ?>
                <tr>
                    <td data-label="No"><?= nomor_urut() ?></td>
                    <td data-label="Kode Tiket"><span class="kode"><?= e($row['kode_tiket']) ?></span></td>
                    <td data-label="Peserta">
                        <strong><?= e($row['nama_peserta']) ?></strong>
                        <small><?= e($row['instansi']) ?></small>
                    </td>
                    <td data-label="Jenis"><?= e($row['jenis_peserta']) ?></td>
                    <td data-label="Tiket"><?= (int) $row['jumlah_tiket'] ?></td>
                    <td data-label="Fasilitas"><?= $row['fasilitas'] !== '' ? e($row['fasilitas']) : '-' ?></td>
                    <td data-label="Jadwal">
                        <?= e(date('d/m/Y', strtotime($row['tanggal_daftar']))) ?>
                        <small>Sesi <?= e(substr($row['jam_sesi'], 0, 5)) ?></small>
                    </td>
                    <td data-label="Aksi" class="kolom-aksi">
                        <a class="btn btn-kecil btn-garis" href="edit.php?id=<?= (int) $row['id'] ?>">Edit</a>
                        <a class="btn btn-kecil btn-bahaya" href="hapus.php?id=<?= (int) $row['id'] ?>">Hapus</a>
                    </td>
                </tr>
                <?php endwhile; ?>
                <?php if ($jumlah_tampil === 0): ?>
                <tr class="baris-kosong">
                    <td colspan="8">Tidak ada peserta yang cocok dengan pencarian.</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </section>

</main>
<?php
mysqli_stmt_close($stmt);
require 'partials/footer.php';
?>

<?php
require_once 'koneksi.php';

// Proteksi: wajib login
if (!isset($_SESSION['panitia'])) {
    header('Location: auth.php');
    exit;
}

$id = (int) ($_GET['id'] ?? 0);

$stmt = mysqli_prepare($koneksi, 'SELECT id, kode_tiket, nama_peserta, instansi FROM peserta_event WHERE id = ?');
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$peserta = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
mysqli_stmt_close($stmt);

if (!$peserta) {
    $_SESSION['flash'] = ['tipe' => 'error', 'pesan' => 'Data peserta tidak ditemukan.'];
    header('Location: index.php');
    exit;
}

// Hapus hanya setelah konfirmasi (form POST dari halaman ini)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['konfirmasi'] ?? '') === 'ya') {
    $hapus = mysqli_prepare($koneksi, 'DELETE FROM peserta_event WHERE id = ?');
    mysqli_stmt_bind_param($hapus, 'i', $id);
    mysqli_stmt_execute($hapus);
    mysqli_stmt_close($hapus);

    $_SESSION['flash'] = ['tipe' => 'sukses', 'pesan' => 'Peserta ' . $peserta['nama_peserta'] . ' berhasil dihapus.'];
    header('Location: index.php');
    exit;
}

$judul = 'Hapus Peserta';
$aktif = 'index';
require 'partials/header.php';
?>
<main class="kontainer kontainer-sempit">
    <section class="card konfirmasi">
        <h1>Hapus peserta ini?</h1>
        <p>Data berikut akan dihapus permanen dan tidak bisa dikembalikan.</p>
        <p class="ringkas-hapus">
            <span class="kode"><?= e($peserta['kode_tiket']) ?></span>
            <strong><?= e($peserta['nama_peserta']) ?></strong>
            <small><?= e($peserta['instansi']) ?></small>
        </p>
        <form method="POST" action="hapus.php?id=<?= $id ?>" class="aksi-form">
            <input type="hidden" name="konfirmasi" value="ya">
            <button type="submit" class="btn btn-bahaya">Ya, hapus</button>
            <a href="index.php" class="btn btn-garis">Batal</a>
        </form>
    </section>
</main>
<?php require 'partials/footer.php'; ?>

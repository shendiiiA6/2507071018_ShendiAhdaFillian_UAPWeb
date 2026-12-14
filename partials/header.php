<?php
// Variabel dari halaman pemanggil: $judul (string), $aktif (string)
$judul = $judul ?? 'Beranda';
$aktif = $aktif ?? '';
$panitia = $_SESSION['panitia'] ?? null;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($judul) ?> | <?= e(NAMA_EVENT) ?></title>
    <link rel="icon" type="image/svg+xml" href="assets/logo.svg">
    <link rel="stylesheet" href="style.css">
    <script src="script.js" defer></script>
</head>
<body>
<header class="header-utama">
    <div class="header-isi">
        <a class="brand" href="<?= $panitia ? 'dashboard.php' : 'auth.php' ?>">
            <img src="assets/logo.svg" alt="Logo <?= e(NAMA_EVENT) ?>" width="36" height="36">
            <span><?= e(NAMA_EVENT) ?></span>
        </a>
        <?php if ($panitia): ?>
        <nav class="nav-utama" aria-label="Navigasi utama">
            <a href="dashboard.php" class="<?= $aktif === 'dashboard' ? 'aktif' : '' ?>">Dashboard</a>
            <a href="index.php" class="<?= $aktif === 'index' ? 'aktif' : '' ?>">Data Peserta</a>
            <a href="tambah.php" class="<?= $aktif === 'tambah' ? 'aktif' : '' ?>">Tambah Peserta</a>
            <span class="nav-user"><?= e($panitia['nama']) ?></span>
            <a href="logout.php" class="nav-keluar">Keluar</a>
        </nav>
        <?php endif; ?>
    </div>
</header>
<?php if (!empty($_SESSION['flash'])): ?>
<div class="alert alert-<?= e($_SESSION['flash']['tipe']) ?>" role="status">
    <span><?= e($_SESSION['flash']['pesan']) ?></span>
    <button type="button" class="alert-tutup" aria-label="Tutup pesan">&times;</button>
</div>
<?php unset($_SESSION['flash']); endif; ?>

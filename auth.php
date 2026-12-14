<?php
require_once 'koneksi.php';

// Panitia yang sudah login tidak perlu melihat halaman ini lagi
if (isset($_SESSION['panitia'])) {
    header('Location: dashboard.php');
    exit;
}

$mode   = (($_GET['mode'] ?? 'login') === 'register') ? 'register' : 'login';
$errors = [];
$nama   = '';
$email  = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi     = $_POST['aksi'] ?? '';
    $nama     = trim($_POST['nama'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    // ---------- REGISTRASI ----------
    if ($aksi === 'register') {
        $mode = 'register';

        if ($nama === '' || $email === '' || $password === '') {
            $errors[] = 'Nama, email, dan password wajib diisi.';
        } else {
            if (mb_strlen($nama) > 50) {
                $errors[] = 'Nama maksimal 50 karakter.';
            }
            if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 100) {
                $errors[] = 'Format email tidak valid.';
            }
            if (strlen($password) < 6) {
                $errors[] = 'Password minimal 6 karakter.';
            }
        }

        if (!$errors) {
            $cek = mysqli_prepare($koneksi, 'SELECT id FROM users WHERE nama = ?');
            mysqli_stmt_bind_param($cek, 's', $nama);
            mysqli_stmt_execute($cek);
            mysqli_stmt_store_result($cek);
            $sudah_ada = mysqli_stmt_num_rows($cek) > 0;
            mysqli_stmt_close($cek);

            if ($sudah_ada) {
                $errors[] = 'Nama panitia sudah terdaftar, gunakan nama lain.';
            }
        }

        if (!$errors) {
            $hash  = password_hash($password, PASSWORD_DEFAULT);
            $stmt  = mysqli_prepare($koneksi, 'INSERT INTO users (nama, email, password) VALUES (?, ?, ?)');
            mysqli_stmt_bind_param($stmt, 'sss', $nama, $email, $hash);

            if (mysqli_stmt_execute($stmt)) {
                mysqli_stmt_close($stmt);
                $_SESSION['flash'] = ['tipe' => 'sukses', 'pesan' => 'Registrasi berhasil. Silakan login.'];
                header('Location: auth.php?mode=login');
                exit;
            }
            mysqli_stmt_close($stmt);
            $errors[] = 'Registrasi gagal disimpan, coba lagi.';
        }
    }

    // ---------- LOGIN ----------
    if ($aksi === 'login') {
        $mode = 'login';

        if ($nama === '' || $password === '') {
            $errors[] = 'Nama dan password wajib diisi.';
        } elseif (strlen($password) < 6) {
            $errors[] = 'Password minimal 6 karakter.';
        }

        if (!$errors) {
            $stmt = mysqli_prepare($koneksi, 'SELECT id, nama, email, password FROM users WHERE nama = ?');
            mysqli_stmt_bind_param($stmt, 's', $nama);
            mysqli_stmt_execute($stmt);
            $hasil = mysqli_stmt_get_result($stmt);
            $user  = mysqli_fetch_assoc($hasil);
            mysqli_stmt_close($stmt);

            if ($user && password_verify($password, $user['password'])) {
                session_regenerate_id(true);
                $_SESSION['panitia'] = [
                    'id'    => $user['id'],
                    'nama'  => $user['nama'],
                    'email' => $user['email'],
                ];
                header('Location: dashboard.php');
                exit;
            }
            $errors[] = 'Nama atau password salah.';
        }
    }
}

$judul = ($mode === 'register') ? 'Registrasi Panitia' : 'Login Panitia';
$aktif = 'auth';
require 'partials/header.php';
?>
<main class="auth-wrap">
    <aside class="auth-info">
        <p class="eyebrow">Sistem Pendaftaran Peserta</p>
        <h1><?= e(NAMA_EVENT) ?></h1>
        <p>Kelola pendaftaran peserta seminar dan workshop teknologi yang diselenggarakan <?= e(PENYELENGGARA) ?>.</p>
        <ul class="daftar-ringkas">
            <?php foreach ($daftar_sesi as $sesi): ?>
                <li><?= e($sesi) ?></li>
            <?php endforeach; ?>
        </ul>
    </aside>

    <section class="card auth-form">
        <h2><?= $mode === 'register' ? 'Daftar sebagai Panitia' : 'Masuk ke Dashboard' ?></h2>

        <?php if ($errors): ?>
            <div class="alert alert-error" role="alert">
                <ul>
                    <?php foreach ($errors as $pesan): ?>
                        <li><?= e($pesan) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <?php if ($mode === 'register'): ?>
        <form method="POST" action="auth.php?mode=register">
            <input type="hidden" name="aksi" value="register">
            <fieldset>
                <legend>Data Akun Panitia</legend>
                <label for="nama">Nama panitia</label>
                <input type="text" id="nama" name="nama" maxlength="50" value="<?= e($nama) ?>" required>

                <label for="email">Email</label>
                <input type="email" id="email" name="email" maxlength="100" value="<?= e($email) ?>" required>

                <label for="password">Password <small>(minimal 6 karakter)</small></label>
                <input type="password" id="password" name="password" required>

                <label class="cek-inline"><input type="checkbox" id="lihat-password"> Tampilkan password</label>
            </fieldset>
            <button type="submit" class="btn btn-utama btn-penuh">Buat Akun</button>
        </form>
        <p class="alih">Sudah punya akun? <a href="auth.php?mode=login">Login di sini</a></p>

        <?php else: ?>
        <form method="POST" action="auth.php?mode=login">
            <input type="hidden" name="aksi" value="login">
            <fieldset>
                <legend>Masuk</legend>
                <label for="nama">Nama panitia</label>
                <input type="text" id="nama" name="nama" maxlength="50" value="<?= e($nama) ?>" required>

                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>

                <label class="cek-inline"><input type="checkbox" id="lihat-password"> Tampilkan password</label>
            </fieldset>
            <button type="submit" class="btn btn-utama btn-penuh">Login</button>
        </form>
        <p class="alih">Belum punya akun? <a href="auth.php?mode=register">Registrasi panitia</a></p>
        <?php endif; ?>
    </section>
</main>
<?php require 'partials/footer.php'; ?>

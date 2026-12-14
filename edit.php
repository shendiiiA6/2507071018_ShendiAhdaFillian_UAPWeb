<?php
require_once 'koneksi.php';

// Proteksi: wajib login
if (!isset($_SESSION['panitia'])) {
    header('Location: auth.php');
    exit;
}

$id = (int) ($_GET['id'] ?? 0);

// Ambil data lama berdasarkan $_GET['id']
$stmt = mysqli_prepare($koneksi, 'SELECT * FROM peserta_event WHERE id = ?');
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$lama = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
mysqli_stmt_close($stmt);

if (!$lama) {
    $_SESSION['flash'] = ['tipe' => 'error', 'pesan' => 'Data peserta tidak ditemukan.'];
    header('Location: index.php');
    exit;
}

$errors = [];
$data = [
    'kode_tiket'     => $lama['kode_tiket'],
    'nama_peserta'   => $lama['nama_peserta'],
    'instansi'       => $lama['instansi'],
    'jumlah_tiket'   => (int) $lama['jumlah_tiket'],
    'jenis_peserta'  => $lama['jenis_peserta'],
    'fasilitas'      => $lama['fasilitas'] !== '' ? array_map('trim', explode(',', $lama['fasilitas'])) : [],
    'tanggal_daftar' => $lama['tanggal_daftar'],
    'jam_sesi'       => substr($lama['jam_sesi'], 0, 5),
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data['kode_tiket']     = trim($_POST['kode_tiket'] ?? '');
    $data['nama_peserta']   = trim($_POST['nama_peserta'] ?? '');
    $data['instansi']       = $_POST['instansi'] ?? '';
    $data['jumlah_tiket']   = (int) ($_POST['jumlah_tiket'] ?? 0);
    $data['jenis_peserta']  = $_POST['jenis_peserta'] ?? '';
    $data['fasilitas']      = array_values(array_intersect($daftar_fasilitas, $_POST['fasilitas'] ?? []));
    $data['tanggal_daftar'] = $_POST['tanggal_daftar'] ?? '';
    $data['jam_sesi']       = $_POST['jam_sesi'] ?? '';

    if ($data['kode_tiket'] === '' || mb_strlen($data['kode_tiket']) > 20) {
        $errors[] = 'Kode tiket wajib diisi (maksimal 20 karakter).';
    }
    if ($data['nama_peserta'] === '' || mb_strlen($data['nama_peserta']) > 100) {
        $errors[] = 'Nama peserta wajib diisi (maksimal 100 karakter).';
    }
    if (!in_array($data['instansi'], $daftar_instansi, true)) {
        $errors[] = 'Pilih instansi / asal kampus.';
    }
    if ($data['jumlah_tiket'] < 1 || $data['jumlah_tiket'] > MAKS_TIKET) {
        $errors[] = 'Jumlah tiket harus antara 1 sampai ' . MAKS_TIKET . '.';
    }
    if (!in_array($data['jenis_peserta'], $daftar_jenis, true)) {
        $errors[] = 'Pilih jenis peserta.';
    }
    $tgl = DateTime::createFromFormat('Y-m-d', $data['tanggal_daftar']);
    if (!$tgl || $tgl->format('Y-m-d') !== $data['tanggal_daftar']) {
        $errors[] = 'Tanggal daftar tidak valid.';
    }
    if (!preg_match('/^([01]\d|2[0-3]):[0-5]\d$/', $data['jam_sesi'])) {
        $errors[] = 'Jam sesi tidak valid.';
    }

    if (!$errors) {
        $fasilitas = implode(', ', $data['fasilitas']);
        $jam       = $data['jam_sesi'] . ':00';

        $stmt = mysqli_prepare($koneksi,
            'UPDATE peserta_event
             SET kode_tiket = ?, nama_peserta = ?, instansi = ?, jumlah_tiket = ?, jenis_peserta = ?,
                 fasilitas = ?, tanggal_daftar = ?, jam_sesi = ?
             WHERE id = ?');
        mysqli_stmt_bind_param($stmt, 'sssissssi',
            $data['kode_tiket'], $data['nama_peserta'], $data['instansi'], $data['jumlah_tiket'],
            $data['jenis_peserta'], $fasilitas, $data['tanggal_daftar'], $jam, $id);

        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            $_SESSION['flash'] = ['tipe' => 'sukses', 'pesan' => 'Data ' . $data['nama_peserta'] . ' berhasil diperbarui.'];
            header('Location: index.php');
            exit;
        }
        mysqli_stmt_close($stmt);
        $errors[] = 'Perubahan gagal disimpan, coba lagi.';
    }
}

$judul = 'Edit Peserta';
$aktif = 'index';
require 'partials/header.php';
?>
<main class="kontainer kontainer-sempit">
    <section class="card">
        <h1>Edit Peserta</h1>

        <?php if ($errors): ?>
            <div class="alert alert-error" role="alert">
                <ul>
                    <?php foreach ($errors as $pesan): ?>
                        <li><?= e($pesan) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="POST" action="edit.php?id=<?= $id ?>" class="form-peserta">
            <input type="hidden" name="panitia" value="<?= e($_SESSION['panitia']['nama']) ?>">

            <fieldset>
                <legend>Data Tiket</legend>
                <div class="grid-form">
                    <div>
                        <label for="kode_tiket">Kode tiket</label>
                        <input type="text" id="kode_tiket" name="kode_tiket" list="saran-kode" maxlength="20" value="<?= e($data['kode_tiket']) ?>" required>
                        <datalist id="saran-kode">
                            <?php foreach ($daftar_kode_tiket as $kode): ?>
                                <option value="<?= e($kode) ?>"></option>
                            <?php endforeach; ?>
                        </datalist>
                    </div>
                    <div>
                        <label for="jumlah_tiket">Jumlah tiket</label>
                        <input type="number" id="jumlah_tiket" name="jumlah_tiket" min="1" max="<?= MAKS_TIKET ?>" value="<?= (int) $data['jumlah_tiket'] ?>" required>
                    </div>
                </div>
            </fieldset>

            <fieldset>
                <legend>Data Peserta</legend>
                <div class="grid-form">
                    <div>
                        <label for="nama_peserta">Nama peserta</label>
                        <input type="text" id="nama_peserta" name="nama_peserta" maxlength="100" value="<?= e($data['nama_peserta']) ?>" required>
                    </div>
                    <div>
                        <label for="instansi">Instansi / asal kampus</label>
                        <select id="instansi" name="instansi" required>
                            <option value="">-- Pilih --</option>
                            <?php foreach ($daftar_instansi as $ins): ?>
                                <option value="<?= e($ins) ?>" <?= $data['instansi'] === $ins ? 'selected' : '' ?>><?= e($ins) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <p class="judul-grup">Jenis peserta</p>
                <div class="grup-pilihan">
                    <?php foreach ($daftar_jenis as $jn): ?>
                        <label class="pilihan"><input type="radio" name="jenis_peserta" value="<?= e($jn) ?>" <?= $data['jenis_peserta'] === $jn ? 'checked' : '' ?> required> <?= e($jn) ?></label>
                    <?php endforeach; ?>
                </div>

                <p class="judul-grup">Fasilitas tambahan</p>
                <div class="grup-pilihan">
                    <?php foreach ($daftar_fasilitas as $fas): ?>
                        <label class="pilihan"><input type="checkbox" name="fasilitas[]" value="<?= e($fas) ?>" <?= in_array($fas, $data['fasilitas'], true) ? 'checked' : '' ?>> <?= e($fas) ?></label>
                    <?php endforeach; ?>
                </div>
            </fieldset>

            <fieldset>
                <legend>Jadwal</legend>
                <div class="grid-form">
                    <div>
                        <label for="tanggal_daftar">Tanggal daftar</label>
                        <input type="date" id="tanggal_daftar" name="tanggal_daftar" value="<?= e($data['tanggal_daftar']) ?>" required>
                    </div>
                    <div>
                        <label for="jam_sesi">Jam sesi</label>
                        <input type="time" id="jam_sesi" name="jam_sesi" value="<?= e($data['jam_sesi']) ?>" required>
                    </div>
                </div>
            </fieldset>

            <div class="aksi-form">
                <button type="submit" class="btn btn-utama">Simpan Perubahan</button>
                <a href="index.php" class="btn btn-garis">Batal</a>
            </div>
        </form>
    </section>
</main>
<?php require 'partials/footer.php'; ?>

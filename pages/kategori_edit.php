<?php
require '../config/koneksi.php';
require '../includes/cek_login.php';

$id = (int)($_GET['id'] ?? 0);

// Ambil data lama
$st = $pdo->prepare('SELECT id, nama FROM kategori WHERE id = ?');
$st->execute([$id]);
$kategori = $st->fetch();

if (!$kategori) {
    flash_set('Kategori tidak ditemukan.', 'error');
    header('Location: kategori.php');
    exit;
}

$errors = [];
$nama   = $kategori['nama'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');

    if ($nama === '' || strlen($nama) > 100) {
        $errors[] = 'Nama kategori wajib diisi (maksimal 100 karakter).';
    }

    if (!$errors) {
        // id <> ? : abaikan baris yang sedang diedit
        $st = $pdo->prepare('SELECT id FROM kategori WHERE nama = ? AND id <> ?');
        $st->execute([$nama, $id]);
        if ($st->fetch()) {
            $errors[] = 'Nama kategori sudah dipakai kategori lain.';
        }
    }

    if (!$errors) {
        $st = $pdo->prepare('UPDATE kategori SET nama = ? WHERE id = ?');
        $st->execute([$nama, $id]);
        flash_set('Kategori berhasil diperbarui.');
        header('Location: kategori.php');
        exit;
    }
}

$root  = '../';
$judul = 'Edit Kategori';
include '../includes/header.php';
?>

<section class="kartu">
    <h1>Edit Kategori</h1>

    <?php if ($errors): ?>
        <div class="alert alert-error">
            <ul>
                <?php foreach ($errors as $err): ?>
                    <li><?= e($err) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="post">
        <div class="form-grup">
            <label for="nama">Nama kategori</label>
            <input type="text" id="nama" name="nama" value="<?= e($nama) ?>" required>
        </div>
        <div class="form-aksi">
            <button type="submit" class="btn">Simpan Perubahan</button>
            <a class="btn btn-abu" href="kategori.php">Batal</a>
        </div>
    </form>
</section>

<?php include '../includes/footer.php'; ?>
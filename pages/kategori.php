<?php
require '../config/koneksi.php';
require '../includes/cek_login.php';

$errors = [];
$nama   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');

    if ($nama === '' || strlen($nama) > 100) {
        $errors[] = 'Nama kategori wajib diisi (maksimal 100 karakter).';
    }

    if (!$errors) {
        $st = $pdo->prepare('SELECT id FROM kategori WHERE nama = ?');
        $st->execute([$nama]);
        if ($st->fetch()) {
            $errors[] = 'Nama kategori sudah ada.';
        }
    }

    if (!$errors) {
        $st = $pdo->prepare('INSERT INTO kategori (nama) VALUES (?)');
        $st->execute([$nama]);
        flash_set('Kategori berhasil ditambahkan.');
        header('Location: kategori.php');
        exit;
    }
}

// READ: kategori + jumlah barang di dalamnya
$daftar = $pdo->query(
    'SELECT k.id, k.nama, COUNT(b.id) AS jumlah_barang
     FROM kategori k
     LEFT JOIN barang b ON b.kategori_id = k.id
     GROUP BY k.id, k.nama
     ORDER BY k.nama'
)->fetchAll();

$root  = '../';
$judul = 'Kategori';
include '../includes/header.php';
?>

<h1>Kategori Barang</h1>
<br>
<?php flash_tampil(); ?>

<section class="kartu kartu-lebar" style="margin: 0 0 20px 0">
    <h2 style="font-size:1.1rem; margin-bottom:12px">Tambah Kategori</h2>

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
        <button type="submit" class="btn">Simpan</button>
    </form>
</section>

<section class="tabel-wrap">
    <table>
        <thead>
            <tr><th>No</th><th>Nama</th><th>Jumlah Barang</th><th>Aksi</th></tr>
        </thead>
        <tbody>
        <?php if (!$daftar): ?>
            <tr><td colspan="4" class="kosong">Belum ada kategori.</td></tr>
        <?php endif; ?>
        <?php foreach ($daftar as $i => $k): ?>
            <tr>
                <td><?= $i + 1 ?></td>
                <td><?= e($k['nama']) ?></td>
                <td><?= (int)$k['jumlah_barang'] ?></td>
                <td>
                    <div class="aksi">
                        <a class="btn btn-kecil btn-abu" href="kategori_edit.php?id=<?= (int)$k['id'] ?>">Edit</a>
                        <form method="post" action="kategori_hapus.php" class="inline"
                              onsubmit="return confirm('Hapus kategori ini?');">
                            <input type="hidden" name="id" value="<?= (int)$k['id'] ?>">
                            <button type="submit" class="btn btn-kecil btn-merah">Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</section>

<?php include '../includes/footer.php'; ?>
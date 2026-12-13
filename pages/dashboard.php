<?php
require '../config/koneksi.php';
require '../includes/cek_login.php';

// Kartu ringkasan
$total_barang   = $pdo->query('SELECT COUNT(*) FROM barang')->fetchColumn();
$total_kategori = $pdo->query('SELECT COUNT(*) FROM kategori')->fetchColumn();
$stok_habis     = $pdo->query('SELECT COUNT(*) FROM barang WHERE stok = 0')->fetchColumn();

// Daftar barang + nama kategori lewat JOIN
$barang = $pdo->query(
    'SELECT b.id, b.nama, b.stok, b.satuan, b.harga, k.nama AS kategori
     FROM barang b
     JOIN kategori k ON k.id = b.kategori_id
     ORDER BY b.id DESC'
)->fetchAll();

$root  = '../';
$judul = 'Data Barang';
include '../includes/header.php';
?>

<div class="toolbar">
    <h1>Data Barang</h1>
    <a class="btn" href="tambah.php">+ Tambah Barang</a>
</div>

<?php flash_tampil(); ?>

<section class="ringkasan">
    <div class="kotak">
        <div class="angka"><?= (int)$total_barang ?></div>
        <div class="label">Total barang</div>
    </div>
    <div class="kotak">
        <div class="angka"><?= (int)$total_kategori ?></div>
        <div class="label">Kategori</div>
    </div>
    <div class="kotak">
        <div class="angka"><?= (int)$stok_habis ?></div>
        <div class="label">Stok habis</div>
    </div>
</section>

<section class="tabel-wrap">
    <table>
        <thead>
            <tr>
                <th>No</th><th>Nama</th><th>Kategori</th><th>Stok</th>
                <th>Harga</th><th>Status</th><th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        <?php if (!$barang): ?>
            <tr><td colspan="7" class="kosong">Belum ada data barang.</td></tr>
        <?php endif; ?>
        <?php foreach ($barang as $i => $b): ?>
            <?php [$label, $kelas] = status_stok($b['stok']); ?>
            <tr>
                <td><?= $i + 1 ?></td>
                <td><?= e($b['nama']) ?></td>
                <td><?= e($b['kategori']) ?></td>
                <td><?= (int)$b['stok'] ?> <?= e($b['satuan']) ?></td>
                <td><?= rupiah($b['harga']) ?></td>
                <td><span class="badge badge-<?= $kelas ?>"><?= $label ?></span></td>
                <td>
                    <div class="aksi">
                        <a class="btn btn-kecil btn-abu" href="edit.php?id=<?= (int)$b['id'] ?>">Edit</a>
                        <form method="post" action="hapus.php" class="inline"
                              onsubmit="return confirm('Hapus barang ini?');">
                            <input type="hidden" name="id" value="<?= (int)$b['id'] ?>">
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
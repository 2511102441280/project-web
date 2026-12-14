<?php
require '../config/koneksi.php';
require '../includes/cek_login.php';

// Kartu ringkasan
$total_barang   = $pdo->query('SELECT COUNT(*) FROM barang')->fetchColumn();
$total_kategori = $pdo->query('SELECT COUNT(*) FROM kategori')->fetchColumn();
$stok_habis     = $pdo->query('SELECT COUNT(*) FROM barang WHERE stok = 0')->fetchColumn();

// Daftar barang + nama kategori lewat JOIN
// Ambil input pencarian dan filter dari URL
$q   = trim($_GET['q'] ?? '');
$kat = (int)($_GET['kategori'] ?? 0);

// Daftar kategori untuk dropdown filter
$daftar_kategori = $pdo->query('SELECT id, nama FROM kategori ORDER BY nama')->fetchAll();

// Susun query secara kondisional
$sql = 'SELECT b.id, b.nama, b.stok, b.satuan, b.harga, b.foto, k.nama AS kategori
        FROM barang b
        JOIN kategori k ON k.id = b.kategori_id
        WHERE 1 = 1';
$params = [];

if ($q !== '') {
    $sql .= ' AND b.nama LIKE ?';
    $params[] = '%' . $q . '%';
}
if ($kat > 0) {
    $sql .= ' AND b.kategori_id = ?';
    $params[] = $kat;
}

$sql .= ' ORDER BY b.id DESC';

$st = $pdo->prepare($sql);
$st->execute($params);
$barang = $st->fetchAll();

$sedang_filter = ($q !== '' || $kat > 0);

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

<form method="get" class="filter">
    <input type="search" name="q" placeholder="Cari nama barang..." value="<?= e($q) ?>">
    <select name="kategori">
        <option value="0">Semua kategori</option>
        <?php foreach ($daftar_kategori as $k): ?>
            <option value="<?= (int)$k['id'] ?>" <?= $kat === (int)$k['id'] ? 'selected' : '' ?>>
                <?= e($k['nama']) ?>
            </option>
        <?php endforeach; ?>
    </select>
    <button type="submit" class="btn">Cari</button>
    <?php if ($sedang_filter): ?>
        <a class="btn btn-abu" href="dashboard.php">Reset</a>
    <?php endif; ?>
</form>

<?php if ($sedang_filter): ?>
    <p style="margin-bottom:12px; color:var(--abu)">
        Menampilkan <?= count($barang) ?> hasil
        <?php if ($q !== ''): ?> untuk kata kunci "<?= e($q) ?>"<?php endif; ?>.
    </p>
<?php endif; ?>

<section class="tabel-wrap">
    <table>
        <thead>
            <tr>
                <th>No</th><th>Foto</th><th>Nama</th><th>Kategori</th><th>Stok</th>
                <th>Harga</th><th>Status</th><th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        <?php if (!$barang): ?>
            <tr><td colspan="8" class="kosong">
                <?= $sedang_filter ? 'Data tidak ditemukan.' : 'Belum ada data barang.' ?>
            </td></tr>
        <?php endif; ?>
        <?php foreach ($barang as $i => $b): ?>
            <?php [$label, $kelas] = status_stok($b['stok']); ?>
            <tr>
                <td><?= $i + 1 ?></td>
                <td>
                    <?php if ($b['foto']): ?>
                        <img class="thumb" src="../assets/uploads/<?= e($b['foto']) ?>"
                             alt="<?= e($b['nama']) ?>">
                    <?php else: ?>
                        -
                    <?php endif; ?>
                </td>
                <td><?= e($b['nama']) ?></td>
                <td><?= e($b['kategori']) ?></td>
                <td><?= (int)$b['stok'] ?> <?= e($b['satuan']) ?></td>
                <td><?= rupiah($b['harga']) ?></td>
                <td><span class="badge badge-<?= $kelas ?>"><?= $label ?></span></td>
                <td>
                    <div class="aksi">
                        <a class="btn btn-kecil" href="stok.php?barang=<?= (int)$b['id'] ?>">Stok</a>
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
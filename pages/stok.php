<?php
require '../config/koneksi.php';
require '../includes/cek_login.php';

// Daftar barang untuk dropdown
$daftar_barang = $pdo->query(
    'SELECT id, nama, stok, satuan FROM barang ORDER BY nama'
)->fetchAll();

$errors = [];
$data = [
    'barang_id'  => trim($_GET['barang'] ?? ''),   // boleh dipilih lewat link dari dashboard
    'jenis'      => 'masuk',
    'jumlah'     => '',
    'keterangan' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'barang_id'  => trim($_POST['barang_id'] ?? ''),
        'jenis'      => trim($_POST['jenis'] ?? ''),
        'jumlah'     => trim($_POST['jumlah'] ?? ''),
        'keterangan' => trim($_POST['keterangan'] ?? ''),
    ];

    // 1. Barang harus ada
    $st = $pdo->prepare('SELECT id, nama, stok FROM barang WHERE id = ?');
    $st->execute([$data['barang_id']]);
    $barang = $st->fetch();
    if (!$barang) {
        $errors[] = 'Pilih barang yang valid.';
    }

    // 2. Jenis hanya masuk atau keluar
    if (!in_array($data['jenis'], ['masuk', 'keluar'], true)) {
        $errors[] = 'Jenis transaksi tidak valid.';
    }

    // 3. Jumlah: bilangan bulat 1 - 1.000.000
    $jumlah = filter_var($data['jumlah'], FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 1, 'max_range' => 1000000]]);
    if ($jumlah === false) {
        $errors[] = 'Jumlah harus bilangan bulat antara 1 dan 1.000.000.';
    }

    // 4. Keterangan (opsional)
    if (strlen($data['keterangan']) > 255) {
        $errors[] = 'Keterangan maksimal 255 karakter.';
    }

    // 5. Stok keluar tidak boleh melebihi stok yang ada
    if (!$errors && $data['jenis'] === 'keluar' && $jumlah > $barang['stok']) {
        $errors[] = 'Stok tidak mencukupi. Stok ' . $barang['nama']
                  . ' saat ini: ' . (int)$barang['stok'] . '.';
    }

    // Simpan: dua langkah tulis dalam satu transaksi
    if (!$errors) {
        if ($data['jenis'] === 'masuk') {
            $sql    = 'UPDATE barang SET stok = stok + ? WHERE id = ?';
            $params = [$jumlah, $barang['id']];
        } else {
            $sql    = 'UPDATE barang SET stok = stok - ? WHERE id = ? AND stok >= ?';
            $params = [$jumlah, $barang['id'], $jumlah];
        }

        try {
            $pdo->beginTransaction();

            $st = $pdo->prepare($sql);
            $st->execute($params);

            if ($st->rowCount() !== 1) {
                // Stok berubah di antara pengecekan dan update, atau barang terhapus
                $pdo->rollBack();
                $errors[] = 'Transaksi gagal: stok tidak mencukupi atau barang sudah berubah. Coba lagi.';
            } else {
                $st = $pdo->prepare(
                    'INSERT INTO transaksi_stok (barang_id, user_id, jenis, jumlah, keterangan)
                     VALUES (?, ?, ?, ?, ?)'
                );
                $st->execute([
                    $barang['id'],
                    $_SESSION['user']['id'],
                    $data['jenis'],
                    $jumlah,
                    $data['keterangan'] !== '' ? $data['keterangan'] : null,
                ]);
                $pdo->commit();

                flash_set('Stok ' . $data['jenis'] . ' berhasil dicatat.');
                header('Location: stok.php');
                exit;
            }
        } catch (PDOException $ex) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            $errors[] = 'Gagal menyimpan transaksi. Coba keluar lalu masuk lagi.';
        }
    }
}

// Riwayat 50 transaksi terakhir (JOIN ke barang dan users)
$riwayat = $pdo->query(
    'SELECT t.created_at, t.jenis, t.jumlah, t.keterangan,
            b.nama AS barang, b.satuan, u.nama AS pencatat
     FROM transaksi_stok t
     JOIN barang b ON b.id = t.barang_id
     JOIN users u  ON u.id = t.user_id
     ORDER BY t.id DESC
     LIMIT 50'
)->fetchAll();

$root  = '../';
$judul = 'Stok Masuk dan Keluar';
include '../includes/header.php';
?>

<h1>Stok Masuk dan Keluar</h1>
<br>
<?php flash_tampil(); ?>

<section class="kartu kartu-lebar" style="margin: 0 0 20px 0">
    <h2 style="font-size:1.1rem; margin-bottom:12px">Catat Transaksi</h2>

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
            <label for="barang_id">Barang</label>
            <select id="barang_id" name="barang_id" required>
                <option value="">-- Pilih barang --</option>
                <?php foreach ($daftar_barang as $b): ?>
                    <option value="<?= (int)$b['id'] ?>"
                        <?= (string)$b['id'] === (string)$data['barang_id'] ? 'selected' : '' ?>>
                        <?= e($b['nama']) ?> (stok: <?= (int)$b['stok'] ?> <?= e($b['satuan']) ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-grup">
            <label for="jenis">Jenis transaksi</label>
            <select id="jenis" name="jenis" required>
                <option value="masuk"  <?= $data['jenis'] === 'masuk'  ? 'selected' : '' ?>>Stok masuk</option>
                <option value="keluar" <?= $data['jenis'] === 'keluar' ? 'selected' : '' ?>>Stok keluar</option>
            </select>
        </div>
        <div class="form-grup">
            <label for="jumlah">Jumlah</label>
            <input type="number" id="jumlah" name="jumlah" min="1" value="<?= e($data['jumlah']) ?>" required>
        </div>
        <div class="form-grup">
            <label for="keterangan">Keterangan (opsional)</label>
            <input type="text" id="keterangan" name="keterangan" maxlength="255" value="<?= e($data['keterangan']) ?>">
        </div>
        <button type="submit" class="btn">Simpan Transaksi</button>
    </form>
</section>

<h2 style="font-size:1.1rem; margin-bottom:12px">Riwayat Transaksi</h2>
<section class="tabel-wrap">
    <table>
        <thead>
            <tr>
                <th>Waktu</th><th>Barang</th><th>Jenis</th>
                <th>Jumlah</th><th>Keterangan</th><th>Pencatat</th>
            </tr>
        </thead>
        <tbody>
        <?php if (!$riwayat): ?>
            <tr><td colspan="6" class="kosong">Belum ada transaksi.</td></tr>
        <?php endif; ?>
        <?php foreach ($riwayat as $r): ?>
            <tr>
                <td><?= e(date('d/m/Y H:i', strtotime($r['created_at']))) ?></td>
                <td><?= e($r['barang']) ?></td>
                <td><span class="badge badge-<?= e($r['jenis']) ?>"><?= e(ucfirst($r['jenis'])) ?></span></td>
                <td><?= (int)$r['jumlah'] ?> <?= e($r['satuan']) ?></td>
                <td><?= e($r['keterangan'] ?: '-') ?></td>
                <td><?= e($r['pencatat']) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</section>

<?php include '../includes/footer.php'; ?>
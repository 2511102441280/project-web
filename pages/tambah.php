<?php
require '../config/koneksi.php';
require '../includes/cek_login.php';

$kategori = $pdo->query('SELECT id, nama FROM kategori ORDER BY nama')->fetchAll();

$errors = [];
$data = ['kategori_id' => '', 'nama' => '', 'stok' => '0', 'satuan' => 'pcs', 'harga' => '0'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'kategori_id' => trim($_POST['kategori_id'] ?? ''),
        'nama'        => trim($_POST['nama'] ?? ''),
        'stok'        => trim($_POST['stok'] ?? ''),
        'satuan'      => trim($_POST['satuan'] ?? ''),
        'harga'       => trim($_POST['harga'] ?? ''),
    ];

    // Validasi di server
    $st = $pdo->prepare('SELECT id FROM kategori WHERE id = ?');
    $st->execute([$data['kategori_id']]);
    if (!$st->fetch()) {
        $errors[] = 'Pilih kategori yang valid.';
    }
    if ($data['nama'] === '' || strlen($data['nama']) > 150) {
        $errors[] = 'Nama barang wajib diisi (maksimal 150 karakter).';
    }
    $opsi  = ['options' => ['min_range' => 0]];
    $stok  = filter_var($data['stok'], FILTER_VALIDATE_INT, $opsi);
    $harga = filter_var($data['harga'], FILTER_VALIDATE_INT, $opsi);
    if ($stok === false) {
        $errors[] = 'Stok harus berupa bilangan bulat, minimal 0.';
    }
    if ($harga === false) {
        $errors[] = 'Harga harus berupa bilangan bulat, minimal 0.';
    }
    if ($data['satuan'] === '' || strlen($data['satuan']) > 20) {
        $errors[] = 'Satuan wajib diisi (maksimal 20 karakter).';
    }

    if (!$errors) {
        $st = $pdo->prepare(
            'INSERT INTO barang (kategori_id, nama, stok, satuan, harga) VALUES (?, ?, ?, ?, ?)'
        );
        $st->execute([$data['kategori_id'], $data['nama'], $stok, $data['satuan'], $harga]);
        flash_set('Barang berhasil ditambahkan.');
        header('Location: dashboard.php');
        exit;
    }
}

$root  = '../';
$judul = 'Tambah Barang';
include '../includes/header.php';
?>

<section class="kartu kartu-lebar">
    <h1>Tambah Barang</h1>
    <?php
    $label_tombol = 'Simpan';
    include '../includes/form_barang.php';
    ?>
</section>

<?php include '../includes/footer.php'; ?>
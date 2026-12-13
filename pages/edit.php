<?php
require '../config/koneksi.php';
require '../includes/cek_login.php';

$id = (int)($_GET['id'] ?? 0);

$st = $pdo->prepare('SELECT kategori_id, nama, stok, satuan, harga, foto FROM barang WHERE id = ?');
$st->execute([$id]);
$data = $st->fetch();

if (!$data) {
    flash_set('Barang tidak ditemukan.', 'error');
    header('Location: dashboard.php');
    exit;
}

$foto_lama = $data['foto'];

$kategori = $pdo->query('SELECT id, nama FROM kategori ORDER BY nama')->fetchAll();
$errors   = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'kategori_id' => trim($_POST['kategori_id'] ?? ''),
        'nama'        => trim($_POST['nama'] ?? ''),
        'stok'        => trim($_POST['stok'] ?? ''),
        'satuan'      => trim($_POST['satuan'] ?? ''),
        'harga'       => trim($_POST['harga'] ?? ''),
    ];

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

    $ada_foto = ($_FILES['foto']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE;
    if ($ada_foto) {
        $err_foto = validasi_foto($_FILES['foto']);
        if ($err_foto) {
            $errors[] = $err_foto;
        }
    }

    $nama_foto = $foto_lama;
    if (!$errors && $ada_foto) {
        $baru = simpan_foto($_FILES['foto']);
        if ($baru === false) {
            $errors[] = 'Gagal menyimpan foto. Periksa izin folder assets/uploads.';
        } else {
            $nama_foto = $baru;
        }
    }

    if (!$errors) {
        $st = $pdo->prepare(
            'UPDATE barang SET kategori_id = ?, nama = ?, stok = ?, satuan = ?, harga = ?, foto = ? WHERE id = ?'
        );
        $st->execute([$data['kategori_id'], $data['nama'], $stok, $data['satuan'], $harga, $nama_foto, $id]);

        if ($ada_foto) {
            hapus_foto($foto_lama);
        }

        flash_set('Barang berhasil diperbarui.');
        header('Location: dashboard.php');
        exit;
    }
}

$root  = '../';
$judul = 'Edit Barang';
include '../includes/header.php';
?>

<section class="kartu kartu-lebar">
    <h1>Edit Barang</h1>
    <?php
    $label_tombol = 'Simpan Perubahan';
    include '../includes/form_barang.php';
    ?>
</section>

<?php include '../includes/footer.php'; ?>
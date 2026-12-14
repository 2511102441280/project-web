<?php
require 'config/koneksi.php';
$root  = '';
$judul = 'Beranda';
include 'includes/header.php';
?>

<section class="kartu" style="max-width:720px; text-align:center">
    <h1>InventarisKu</h1>
    <p style="margin:12px 0 20px; color:var(--abu)">
        Aplikasi pencatatan stok barang. Kelola kategori, pantau ketersediaan,
        dan cari barang dengan cepat.
    </p>

    <?php if (isset($_SESSION['user'])): ?>
        <a class="btn" href="pages/dashboard.php">Buka Dashboard</a>
    <?php else: ?>
        <div class="form-aksi" style="justify-content:center">
            <a class="btn" href="auth/login.php">Masuk</a>
            <a class="btn btn-abu" href="auth/register.php">Daftar</a>
        </div>
    <?php endif; ?>
</section>

<section class="ringkasan" style="margin-top:20px">
    <div class="kotak">
        <strong>Kelola barang</strong>
        <div class="label">Tambah, ubah, dan hapus data barang lengkap dengan foto.</div>
    </div>
    <div class="kotak">
        <strong>Catat stok</strong>
        <div class="label">Stok masuk dan keluar tercatat lengkap dengan riwayatnya.</div>
    </div>
    <div class="kotak">
        <strong>Cari dan filter</strong>
        <div class="label">Temukan barang berdasarkan nama atau kategori.</div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
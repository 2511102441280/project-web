<?php
require '../config/koneksi.php';
require '../includes/cek_login.php';

// Hanya menerima POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: kategori.php');
    exit;
}

$id = (int)($_POST['id'] ?? 0);

// Cek apakah kategori masih dipakai barang
$st = $pdo->prepare('SELECT COUNT(*) FROM barang WHERE kategori_id = ?');
$st->execute([$id]);

if ($st->fetchColumn() > 0) {
    flash_set('Kategori tidak bisa dihapus karena masih dipakai oleh barang.', 'error');
} else {
    $st = $pdo->prepare('DELETE FROM kategori WHERE id = ?');
    $st->execute([$id]);
    flash_set('Kategori berhasil dihapus.');
}

header('Location: kategori.php');
exit;
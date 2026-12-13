<?php
require '../config/koneksi.php';
require '../includes/cek_login.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: dashboard.php');
    exit;
}

$id = (int)($_POST['id'] ?? 0);

// Ambil nama foto SEBELUM barisnya dihapus
$st = $pdo->prepare('SELECT foto FROM barang WHERE id = ?');
$st->execute([$id]);
$foto = $st->fetchColumn();

$st = $pdo->prepare('DELETE FROM barang WHERE id = ?');
$st->execute([$id]);

// Hapus file fisiknya dari folder
hapus_foto($foto);

flash_set('Barang berhasil dihapus.');
header('Location: dashboard.php');
exit;
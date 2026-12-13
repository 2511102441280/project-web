<?php
require '../config/koneksi.php';
require '../includes/cek_login.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: dashboard.php');
    exit;
}

$id = (int)($_POST['id'] ?? 0);

$st = $pdo->prepare('DELETE FROM barang WHERE id = ?');
$st->execute([$id]);

flash_set('Barang berhasil dihapus.');
header('Location: dashboard.php');
exit;
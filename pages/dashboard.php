<?php
require '../config/koneksi.php';
require '../includes/cek_login.php';

$root  = '../';
$judul = 'Dashboard';
include '../includes/header.php';
?>

<h1>Halo, <?= e($_SESSION['user']['nama']) ?>!</h1>
<p>Kamu berhasil masuk.</p>

<?php include '../includes/footer.php'; ?>
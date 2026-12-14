<?php /* Butuh variabel: $root dan $judul */ ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($judul) ?> - InventarisKu</title>
    <link rel="stylesheet" href="<?= $root ?>assets/css/style.css">
</head>
<body>
<header class="topbar">
    <a class="brand" href="<?= $root ?>index.php">InventarisKu</a>
    <nav>
        <?php if (isset($_SESSION['user'])): ?>
             <a href="<?= $root ?>pages/dashboard.php">Barang</a>
             <a href="<?= $root ?>pages/stok.php">Stok</a>
             <a href="<?= $root ?>pages/kategori.php">Kategori</a>
             <a href="<?= $root ?>auth/logout.php">Keluar</a>
        <?php else: ?>
            <a href="<?= $root ?>auth/login.php">Masuk</a>
            <a href="<?= $root ?>auth/register.php">Daftar</a>
        <?php endif; ?>
    </nav>
</header>
<main class="container">
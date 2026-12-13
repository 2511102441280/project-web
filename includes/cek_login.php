<?php
// Dipanggil di awal setiap halaman pages/ setelah koneksi.php
if (!isset($_SESSION['user'])) {
    header('Location: ../auth/login.php');
    exit;
}
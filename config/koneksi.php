<?php
session_start();

$host = 'localhost';
$db   = 'db_inventaris';
$user = 'root';
$pass = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $ex) {
    die('Koneksi database gagal. Pastikan MySQL aktif dan database sudah diimpor.');
}

// Mencegah XSS: bungkus semua output dengan fungsi ini
function e($teks) {
    return htmlspecialchars((string)$teks, ENT_QUOTES, 'UTF-8');
}

// Pesan sekali tampil (sukses/error) setelah redirect
function flash_set($pesan, $tipe = 'sukses') {
    $_SESSION['pesan'] = ['teks' => $pesan, 'tipe' => $tipe];
}
function flash_tampil() {
    if (!isset($_SESSION['pesan'])) return;
    $p = $_SESSION['pesan'];
    unset($_SESSION['pesan']);
    echo '<div class="alert alert-' . e($p['tipe']) . '">' . e($p['teks']) . '</div>';
}

// Format angka jadi Rupiah: 85000 -> Rp 85.000
function rupiah($angka) {
    return 'Rp ' . number_format((int)$angka, 0, ',', '.');
}

// Status ketersediaan: [label, kelas CSS]
function status_stok($stok) {
    if ($stok <= 0) return ['Habis', 'habis'];
    if ($stok <= 5) return ['Menipis', 'warn'];
    return ['Tersedia', 'ok'];
}
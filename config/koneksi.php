<?php
session_set_cookie_params([
    'httponly' => true,    // cookie tidak bisa dibaca JavaScript
    'samesite' => 'Lax',   // cookie tidak dikirim pada form POST dari situs lain
]);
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

// ===== Upload foto =====
define('UPLOAD_DIR', __DIR__ . '/../assets/uploads/');
define('UPLOAD_MAKS', 2 * 1024 * 1024);   // 2 MB dalam byte

// Mengembalikan pesan error (string), atau null kalau foto valid / tidak ada
function validasi_foto($f) {
    if ($f['error'] === UPLOAD_ERR_NO_FILE) {
        return null;   // tidak memilih file, boleh dilewati
    }
    if ($f['error'] === UPLOAD_ERR_INI_SIZE || $f['error'] === UPLOAD_ERR_FORM_SIZE) {
        return 'Ukuran foto terlalu besar (maksimal 2 MB).';
    }
    if ($f['error'] !== UPLOAD_ERR_OK) {
        return 'Upload foto gagal. Silakan coba lagi.';
    }
    if ($f['size'] > UPLOAD_MAKS) {
        return 'Ukuran foto maksimal 2 MB.';
    }

    $ekstensi = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
    if (!in_array($ekstensi, ['jpg', 'jpeg', 'png', 'webp'], true)) {
        return 'Format foto harus jpg, jpeg, png, atau webp.';
    }

    $info = @getimagesize($f['tmp_name']);
    if ($info === false || !in_array($info['mime'], ['image/jpeg', 'image/png', 'image/webp'], true)) {
        return 'File yang diunggah bukan gambar yang valid.';
    }
    return null;
}

// Memindahkan file ke assets/uploads/ dengan nama acak. Mengembalikan nama file, atau false
function simpan_foto($f) {
    $ekstensi = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
    $nama     = bin2hex(random_bytes(8)) . '.' . $ekstensi;

    if (!move_uploaded_file($f['tmp_name'], UPLOAD_DIR . $nama)) {
        return false;
    }
    return $nama;
}

// Menghapus file foto dari folder (aman dipanggil dengan nilai kosong)
function hapus_foto($nama) {
    if (!$nama) return;
    $path = UPLOAD_DIR . basename($nama);   // basename: cegah path aneh seperti ../
    if (is_file($path)) {
        unlink($path);
    }
}
<?php
require '../config/koneksi.php';

// Sudah login? Tidak perlu daftar lagi
if (isset($_SESSION['user'])) {
    header('Location: ../pages/dashboard.php');
    exit;
}

$errors   = [];
$nama     = '';
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama       = trim($_POST['nama'] ?? '');
    $username   = trim($_POST['username'] ?? '');
    $password   = $_POST['password'] ?? '';
    $konfirmasi = $_POST['konfirmasi'] ?? '';

    // 1. Validasi input
    if ($nama === '' || strlen($nama) > 100) {
        $errors[] = 'Nama wajib diisi (maksimal 100 karakter).';
    }
    if (!preg_match('/^[a-zA-Z0-9_]{3,20}$/', $username)) {
        $errors[] = 'Username 3-20 karakter: huruf, angka, atau garis bawah.';
    }
    if (strlen($password) < 6) {
        $errors[] = 'Password minimal 6 karakter.';
    }
    if ($password !== $konfirmasi) {
        $errors[] = 'Konfirmasi password tidak sama.';
    }

    // 2. Cek username belum dipakai
    if (!$errors) {
        $st = $pdo->prepare('SELECT id FROM users WHERE username = ?');
        $st->execute([$username]);
        if ($st->fetch()) {
            $errors[] = 'Username sudah dipakai.';
        }
    }

    // 3. Simpan
    if (!$errors) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $st = $pdo->prepare('INSERT INTO users (nama, username, password) VALUES (?, ?, ?)');
        $st->execute([$nama, $username, $hash]);

        $_SESSION['flash'] = 'Pendaftaran berhasil. Silakan masuk.';
        header('Location: login.php');
        exit;
    }
}

$root  = '../';
$judul = 'Daftar';
include '../includes/header.php';
?>

<section class="kartu">
    <h1>Daftar Akun</h1>

    <?php if ($errors): ?>
        <div class="alert alert-error">
            <ul>
                <?php foreach ($errors as $err): ?>
                    <li><?= e($err) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="post">
        <div class="form-grup">
            <label for="nama">Nama lengkap</label>
            <input type="text" id="nama" name="nama" value="<?= e($nama) ?>" required>
        </div>
        <div class="form-grup">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" value="<?= e($username) ?>" required>
        </div>
        <div class="form-grup">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>
        </div>
        <div class="form-grup">
            <label for="konfirmasi">Ulangi password</label>
            <input type="password" id="konfirmasi" name="konfirmasi" required>
        </div>
        <button type="submit" class="btn">Daftar</button>
    </form>
    <p style="margin-top:12px">Sudah punya akun? <a href="login.php">Masuk</a></p>
</section>

<?php include '../includes/footer.php'; ?>
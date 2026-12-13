<?php
require '../config/koneksi.php';

if (isset($_SESSION['user'])) {
    header('Location: ../pages/dashboard.php');
    exit;
}

// Ambil pesan flash (sekali tampil), lalu hapus
$flash = $_SESSION['flash'] ?? '';
unset($_SESSION['flash']);

$error    = '';
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $st = $pdo->prepare('SELECT id, nama, username, password FROM users WHERE username = ?');
    $st->execute([$username]);
    $user = $st->fetch();

    if ($user && password_verify($password, $user['password'])) {
        session_regenerate_id(true);   // cegah session fixation
        $_SESSION['user'] = [
            'id'       => $user['id'],
            'nama'     => $user['nama'],
            'username' => $user['username'],
        ];
        header('Location: ../pages/dashboard.php');
        exit;
    }

    // Pesan sengaja sama untuk username salah maupun password salah
    $error = 'Username atau password salah.';
}

$root  = '../';
$judul = 'Masuk';
include '../includes/header.php';
?>

<section class="kartu">
    <h1>Masuk</h1>

    <?php if ($flash): ?>
        <div class="alert alert-sukses"><?= e($flash) ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="alert alert-error"><?= e($error) ?></div>
    <?php endif; ?>

    <form method="post">
        <div class="form-grup">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" value="<?= e($username) ?>" required>
        </div>
        <div class="form-grup">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>
        </div>
        <button type="submit" class="btn">Masuk</button>
    </form>
    <p style="margin-top:12px">Belum punya akun? <a href="register.php">Daftar</a></p>
</section>

<?php include '../includes/footer.php'; ?>
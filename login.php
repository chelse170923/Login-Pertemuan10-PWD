<?php
require 'auth.php';
require 'koneksi.php';

if (!empty($_SESSION['id_pengguna'])) {
    header('Location: index.php');
    exit;
}

$pesan = '';
$email = '';

if (isset($_GET['timeout'])) {
    $pesan = 'Sesi berakhir karena tidak ada aktivitas selama 15 menit. Silakan login kembali.';
} elseif (isset($_GET['daftar'])) {
    $pesan = 'Registrasi berhasil. Silakan login.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $q = $db->prepare('SELECT id, nama, email, password FROM pengguna WHERE email = ?');
    $q->execute([$email]);
    $pengguna = $q->fetch();

    if ($pengguna && password_verify($password, $pengguna['password'])) {
        session_regenerate_id(true);
        $_SESSION['id_pengguna'] = $pengguna['id'];
        $_SESSION['nama_pengguna'] = $pengguna['nama'];
        $_SESSION['email_pengguna'] = $pengguna['email'];
        $_SESSION['aktivitas'] = time();
        $_SESSION['token'] = bin2hex(random_bytes(32));
        header('Location: index.php');
        exit;
    } else {
        $pesan = 'Email atau password salah.';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Login - Perpustakaan</title>
<link rel="stylesheet" href="style.css">
</head>
<body class="halaman-auth">
<main class="auth-wrap">
  <section class="panel auth-panel">
    <h1 class="auth-title">Login Perpustakaan</h1>
    <p>Silakan masuk ke akun kamu.</p>
    <?php if ($pesan): ?><p class="pesan <?= isset($_GET['timeout']) ? 'error' : '' ?>"><?= e($pesan) ?></p><?php endif; ?>
    <form method="post">
      <label>Email
        <input type="email" name="email" maxlength="150" required value="<?= e($email) ?>">
      </label>
      <label>Password
        <input type="password" name="password" required>
      </label>
      <button type="submit" class="full">Login</button>
    </form>
    <p class="auth-foot">Belum punya akun? <a href="register.php">Register sekarang</a></p>
  </section>
</main>
</body>
</html>

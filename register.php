<?php
require 'auth.php';
require 'koneksi.php';

if (!empty($_SESSION['id_pengguna'])) {
    header('Location: index.php');
    exit;
}

$pesan = '';
$nama = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $konfirmasi = $_POST['konfirmasi'] ?? '';

    if ($nama === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $pesan = 'Nama dan email yang valid wajib diisi.';
    } elseif (strlen($password) < 8) {
        $pesan = 'Password minimal 8 karakter.';
    } elseif ($password !== $konfirmasi) {
        $pesan = 'Konfirmasi password tidak sama.';
    } else {
        $cek = $db->prepare('SELECT id FROM pengguna WHERE email = ?');
        $cek->execute([$email]);

        if ($cek->fetch()) {
            $pesan = 'Email sudah terdaftar. Silakan login.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $simpan = $db->prepare('INSERT INTO pengguna (nama, email, password) VALUES (?, ?, ?)');
            $simpan->execute([$nama, $email, $hash]);
            header('Location: login.php?daftar=berhasil');
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Register - Perpustakaan</title>
<link rel="stylesheet" href="style.css">
</head>
<body class="halaman-auth">
<main class="auth-wrap">
  <section class="panel auth-panel">
    <h1 class="auth-title">Buat Akun</h1>
    <p>Daftar untuk menggunakan aplikasi perpustakaan.</p>
    <?php if ($pesan): ?><p class="pesan error"><?= e($pesan) ?></p><?php endif; ?>
    <form method="post">
      <label>Nama lengkap
        <input type="text" name="nama" maxlength="100" required value="<?= e($nama) ?>">
      </label>
      <label>Email
        <input type="email" name="email" maxlength="150" required value="<?= e($email) ?>">
      </label>
      <label>Password
        <input type="password" name="password" minlength="8" required>
      </label>
      <label>Konfirmasi password
        <input type="password" name="konfirmasi" minlength="8" required>
      </label>
      <button type="submit" class="full">Daftar</button>
    </form>
    <p class="auth-foot">Sudah punya akun? <a href="login.php">Login di sini</a></p>
  </section>
</main>
</body>
</html>

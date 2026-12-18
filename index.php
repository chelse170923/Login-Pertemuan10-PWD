<?php
require 'auth.php';
wajib_login();
require 'koneksi.php';

$_SESSION['token'] = $_SESSION['token'] ?? bin2hex(random_bytes(32));

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($_SESSION['token'], $_POST['token'] ?? '')) {
        exit('Permintaan tidak valid.');
    }

    $aksi = $_POST['aksi'] ?? '';
    $id = (int)($_POST['id'] ?? 0);

    if ($aksi === 'hapus') {
        $db->prepare('DELETE FROM buku WHERE id = ?')->execute([$id]);
        $pesan = 'Buku dihapus.';
    } else {
        $data = [
            trim($_POST['judul'] ?? ''),
            trim($_POST['penulis'] ?? ''),
            max(1, (int)($_POST['edisi'] ?? 1)),
            max(0, (int)($_POST['stok'] ?? 0)),
        ];

        if ($data[0] === '' || $data[1] === '') {
            $pesan = 'Judul dan penulis wajib diisi.';
        } elseif ($id > 0) {
            $data[] = $id;
            $db->prepare('UPDATE buku SET judul=?, penulis=?, edisi=?, stok=? WHERE id=?')->execute($data);
            $pesan = 'Perubahan disimpan.';
        } else {
            $db->prepare('INSERT INTO buku (judul, penulis, edisi, stok) VALUES (?,?,?,?)')->execute($data);
            $pesan = 'Buku ditambahkan.';
        }
    }

    $_SESSION['pesan'] = $pesan;
    header('Location: index.php');
    exit;
}

$pesan = $_SESSION['pesan'] ?? '';
unset($_SESSION['pesan']);

$edit = null;
if (isset($_GET['edit'])) {
    $q = $db->prepare('SELECT * FROM buku WHERE id = ?');
    $q->execute([(int)$_GET['edit']]);
    $edit = $q->fetch() ?: null;
}

$cari = trim($_GET['cari'] ?? '');
$q = $db->prepare('SELECT * FROM buku WHERE judul LIKE ? OR penulis LIKE ? ORDER BY judul');
$q->execute(["%$cari%", "%$cari%"]);
$daftar = $q->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Perpustakaan - Data Buku</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<header class="site-header">
  <div>
    <h1>Perpustakaan</h1>
    <p>Pengelolaan data buku</p>
  </div>
  <div class="user-area">
    <span>Halo, <strong><?= e($_SESSION['nama_pengguna']) ?></strong></span>
    <a class="logout-link" href="logout.php" onclick="return confirm('Yakin ingin logout?')">Logout</a>
  </div>
</header>
<main>
  <section class="panel">
    <h2><?= $edit ? 'Ubah buku' : 'Tambah buku' ?></h2>
    <form method="post">
      <input type="hidden" name="token" value="<?= e($_SESSION['token']) ?>">
      <input type="hidden" name="id" value="<?= e($edit['id'] ?? 0) ?>">
      <label>Judul buku <input name="judul" maxlength="150" required value="<?= e($edit['judul'] ?? '') ?>"></label>
      <label>Penulis <input name="penulis" maxlength="100" required value="<?= e($edit['penulis'] ?? '') ?>"></label>
      <label>Edisi <input name="edisi" type="number" min="1" required value="<?= e($edit['edisi'] ?? 1) ?>"></label>
      <label>Stok <input name="stok" type="number" min="0" required value="<?= e($edit['stok'] ?? 1) ?>"></label>
      <button type="submit"><?= $edit ? 'Simpan perubahan' : 'Tambah buku' ?></button>
      <?php if ($edit): ?><a href="index.php" class="batal-link">Batal</a><?php endif; ?>
    </form>
    <?php if ($pesan): ?><p role="status" class="pesan"><?= e($pesan) ?></p><?php endif; ?>
  </section>
  <section class="panel">
    <h2>Daftar buku</h2>
    <form method="get" class="search-form">
      <input type="search" name="cari" value="<?= e($cari) ?>" placeholder="Cari judul atau penulis, lalu tekan Enter">
    </form>
    <div class="gulir">
      <table>
        <tr><th>Judul</th><th>Penulis</th><th>Edisi</th><th>Stok</th><th>Aksi</th></tr>
        <?php foreach ($daftar as $buku): ?>
        <tr>
          <td><?= e($buku['judul']) ?></td>
          <td><?= e($buku['penulis']) ?></td>
          <td><?= e($buku['edisi']) ?></td>
          <td><?= e($buku['stok']) ?></td>
          <td class="aksi">
            <a href="?edit=<?= e($buku['id']) ?>">Ubah</a>
            <form method="post" class="inline-form" onsubmit="return confirm('Hapus buku ini?')">
              <input type="hidden" name="token" value="<?= e($_SESSION['token']) ?>">
              <input type="hidden" name="id" value="<?= e($buku['id']) ?>">
              <button class="hapus" name="aksi" value="hapus">Hapus</button>
            </form>
          </td>
        </tr>
        <?php endforeach; ?>
        <?php if (!$daftar): ?><tr><td colspan="5">Tidak ada buku.</td></tr><?php endif; ?>
      </table>
    </div>
  </section>
</main>
<footer>Chelsea Wibisana Putri, NPM 5520125011</footer>
</body>
</html>

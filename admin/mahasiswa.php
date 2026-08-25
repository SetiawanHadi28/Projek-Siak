<?php
require '../config/database.php';
require '../includes/auth.php';
require '../includes/functions.php';
requireRole('admin');
$logoutPath = '../logout.php';

$msg = '';

if (isset($_POST['add'])) {
    $nim = trim($_POST['nim']);
    $fullName = trim($_POST['full_name']);
    $prodi = trim($_POST['prodi']);
    $angkatan = trim($_POST['angkatan']);
    $password = $_POST['password'];

    $exists = $pdo->prepare("SELECT id FROM users WHERE username = ?");
    $exists->execute([$nim]);

    if ($exists->fetch()) {
        $msg = "NIM/username sudah terdaftar.";
    } elseif (strlen($password) < 6) {
        $msg = "Password minimal 6 karakter.";
    } else {
        $pdo->beginTransaction();
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $pdo->prepare("INSERT INTO users (username,password,role,full_name,email) VALUES (?,?,'mahasiswa',?,?)")
            ->execute([$nim, $hash, $fullName, $_POST['email'] ?? null]);
        $userId = $pdo->lastInsertId();
        $pdo->prepare("INSERT INTO mahasiswa (user_id, nim, prodi, angkatan) VALUES (?,?,?,?)")
            ->execute([$userId, $nim, $prodi, $angkatan]);
        $pdo->commit();
        $msg = "Mahasiswa '{$fullName}' berhasil ditambahkan.";
    }
}

if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("SELECT user_id FROM mahasiswa WHERE id = ?");
    $stmt->execute([(int)$_GET['delete']]);
    $row = $stmt->fetch();
    if ($row) {
        $pdo->prepare("DELETE FROM users WHERE id = ?")->execute([$row['user_id']]);
    }
    redirectTo('admin/mahasiswa.php');
}

$daftar = $pdo->query("SELECT m.*, u.full_name, u.email FROM mahasiswa m JOIN users u ON u.id = m.user_id ORDER BY m.nim")->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data Mahasiswa - SIAKAD</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="<?= appUrl('assets/css/style.css') ?>">
</head>
<body>
<?php include '../includes/navbar.php'; ?>
<div class="container py-4">
  <ul class="nav nav-pills mb-4">
    <li class="nav-item"><a class="nav-link" href="index.php">Dashboard</a></li>
    <li class="nav-item"><a class="nav-link active" href="mahasiswa.php">Data Mahasiswa</a></li>
    <li class="nav-item"><a class="nav-link" href="dosen.php">Data Dosen</a></li>
    <li class="nav-item"><a class="nav-link" href="matakuliah.php">Data Mata Kuliah</a></li>
  </ul>

  <?php if ($msg): ?><div class="alert alert-info"><?= e($msg) ?></div><?php endif; ?>

  <div class="card mb-4">
    <div class="card-header">➕ Tambah Mahasiswa Baru</div>
    <div class="card-body">
    <form method="post" class="row g-2">
      <div class="col-md-2"><input type="text" name="nim" class="form-control" placeholder="NIM" required></div>
      <div class="col-md-3"><input type="text" name="full_name" class="form-control" placeholder="Nama Lengkap" required></div>
      <div class="col-md-2"><input type="text" name="prodi" class="form-control" placeholder="Prodi" required></div>
      <div class="col-md-1"><input type="text" name="angkatan" class="form-control" placeholder="Angkatan" required></div>
      <div class="col-md-2"><input type="email" name="email" class="form-control" placeholder="Email"></div>
      <div class="col-md-2"><input type="password" name="password" class="form-control" placeholder="Password" required></div>
      <div class="col-12"><button type="submit" name="add" class="btn btn-primary mt-2">+ Tambah Mahasiswa</button></div>
    </form>
    </div>
  </div>

  <div class="card">
    <div class="card-header">📋 Daftar Mahasiswa</div>
    <div class="card-body p-0">
    <table class="table table-striped mb-0">
      <thead><tr><th>NIM</th><th>Nama</th><th>Prodi</th><th>Angkatan</th><th>Email</th><th>Aksi</th></tr></thead>
      <tbody>
        <?php foreach ($daftar as $d): ?>
        <tr>
          <td><?= e($d['nim']) ?></td>
          <td><?= e($d['full_name']) ?></td>
          <td><?= e($d['prodi']) ?></td>
          <td><?= e($d['angkatan']) ?></td>
          <td><?= e($d['email']) ?></td>
          <td><a href="?delete=<?= $d['id'] ?>" class="text-danger" onclick="return confirm('Hapus mahasiswa ini?')">Hapus</a></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    </div>
  </div>
  <div class="app-footer">© 2026 SIAKAD - Sistem Informasi Akademik</div>
</div>
</body>
</html>

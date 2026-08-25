<?php
require '../config/database.php';
require '../includes/auth.php';
require '../includes/functions.php';
requireRole('admin');
$logoutPath = '../logout.php';

$msg = '';

if (isset($_POST['add'])) {
    $kode = trim($_POST['kode_mk']);
    $nama = trim($_POST['nama_mk']);
    $sks = (int)$_POST['sks'];
    $semester = (int)$_POST['semester'];
    $dosenId = $_POST['dosen_id'] ?: null;

    $exists = $pdo->prepare("SELECT id FROM mata_kuliah WHERE kode_mk = ?");
    $exists->execute([$kode]);

    if ($exists->fetch()) {
        $msg = "Kode mata kuliah sudah ada.";
    } elseif ($sks < 1 || $sks > 6) {
        $msg = "SKS harus antara 1 sampai 6.";
    } else {
        $pdo->prepare("INSERT INTO mata_kuliah (kode_mk, nama_mk, sks, semester, dosen_id) VALUES (?,?,?,?,?)")
            ->execute([$kode, $nama, $sks, $semester, $dosenId]);
        $msg = "Mata kuliah '{$nama}' berhasil ditambahkan.";
    }
}

if (isset($_GET['delete'])) {
    $pdo->prepare("DELETE FROM mata_kuliah WHERE id = ?")->execute([(int)$_GET['delete']]);
    redirectTo('admin/matakuliah.php');
}

$daftar = getAllMataKuliah($pdo);
$dosenList = $pdo->query("SELECT d.id, u.full_name FROM dosen d JOIN users u ON u.id = d.user_id ORDER BY u.full_name")->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data Mata Kuliah - SIAKAD</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="<?= appUrl('assets/css/style.css') ?>">
</head>
<body>
<?php include '../includes/navbar.php'; ?>
<div class="container py-4">
  <ul class="nav nav-pills mb-4">
    <li class="nav-item"><a class="nav-link" href="index.php">Dashboard</a></li>
    <li class="nav-item"><a class="nav-link" href="mahasiswa.php">Data Mahasiswa</a></li>
    <li class="nav-item"><a class="nav-link" href="dosen.php">Data Dosen</a></li>
    <li class="nav-item"><a class="nav-link active" href="matakuliah.php">Data Mata Kuliah</a></li>
  </ul>

  <?php if ($msg): ?><div class="alert alert-info"><?= e($msg) ?></div><?php endif; ?>

  <div class="card mb-4">
    <div class="card-header">➕ Tambah Mata Kuliah Baru</div>
    <div class="card-body">
    <form method="post" class="row g-2">
      <div class="col-md-2"><input type="text" name="kode_mk" class="form-control" placeholder="Kode MK" required></div>
      <div class="col-md-3"><input type="text" name="nama_mk" class="form-control" placeholder="Nama Mata Kuliah" required></div>
      <div class="col-md-1"><input type="number" name="sks" class="form-control" placeholder="SKS" min="1" max="6" required></div>
      <div class="col-md-1"><input type="number" name="semester" class="form-control" placeholder="Smt" min="1" max="8" required></div>
      <div class="col-md-3">
        <select name="dosen_id" class="form-select">
          <option value="">-- Dosen Pengampu --</option>
          <?php foreach ($dosenList as $d): ?>
            <option value="<?= $d['id'] ?>"><?= e($d['full_name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-2"><button type="submit" name="add" class="btn btn-primary w-100">+ Tambah</button></div>
    </form>
    </div>
  </div>

  <div class="card">
    <div class="card-header">📚 Daftar Mata Kuliah</div>
    <div class="card-body p-0">
    <table class="table table-striped mb-0">
      <thead><tr><th>Kode</th><th>Nama MK</th><th>SKS</th><th>Semester</th><th>Dosen</th><th>Aksi</th></tr></thead>
      <tbody>
        <?php foreach ($daftar as $d): ?>
        <tr>
          <td><?= e($d['kode_mk']) ?></td>
          <td><?= e($d['nama_mk']) ?></td>
          <td><?= (int)$d['sks'] ?></td>
          <td><?= (int)$d['semester'] ?></td>
          <td><?= e($d['nama_dosen'] ?? '-') ?></td>
          <td><a href="?delete=<?= $d['id'] ?>" class="text-danger" onclick="return confirm('Hapus mata kuliah ini?')">Hapus</a></td>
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

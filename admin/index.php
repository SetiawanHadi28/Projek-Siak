<?php
require '../config/database.php';
require '../includes/auth.php';
require '../includes/functions.php';
requireRole('admin');
$logoutPath = '../logout.php';

$totalMhs = $pdo->query("SELECT COUNT(*) c FROM mahasiswa")->fetch()['c'];
$totalDosen = $pdo->query("SELECT COUNT(*) c FROM dosen")->fetch()['c'];
$totalMk = $pdo->query("SELECT COUNT(*) c FROM mata_kuliah")->fetch()['c'];
$totalKrs = $pdo->query("SELECT COUNT(*) c FROM krs")->fetch()['c'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard Admin - SIAKAD</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="<?= appUrl('assets/css/style.css') ?>">
</head>
<body>
<?php include '../includes/navbar.php'; ?>

<div class="container py-4">
  <ul class="nav nav-pills mb-4">
    <li class="nav-item"><a class="nav-link active" href="index.php">Dashboard</a></li>
    <li class="nav-item"><a class="nav-link" href="mahasiswa.php">Data Mahasiswa</a></li>
    <li class="nav-item"><a class="nav-link" href="dosen.php">Data Dosen</a></li>
    <li class="nav-item"><a class="nav-link" href="matakuliah.php">Data Mata Kuliah</a></li>
  </ul>

  <div class="row g-4 mt-2">
    <div class="col-md-3 col-sm-6">
      <div class="stat-card">
        <div class="stat-value"><?= $totalMhs ?></div>
        <div class="stat-label">👥 Mahasiswa</div>
      </div>
    </div>
    <div class="col-md-3 col-sm-6">
      <div class="stat-card">
        <div class="stat-value"><?= $totalDosen ?></div>
        <div class="stat-label">👨‍🏫 Dosen</div>
      </div>
    </div>
    <div class="col-md-3 col-sm-6">
      <div class="stat-card">
        <div class="stat-value"><?= $totalMk ?></div>
        <div class="stat-label">📚 Mata Kuliah</div>
      </div>
    </div>
    <div class="col-md-3 col-sm-6">
      <div class="stat-card">
        <div class="stat-value"><?= $totalKrs ?></div>
        <div class="stat-label">📝 KRS Aktif</div>
      </div>
    </div>
  </div>
  <div class="app-footer">© 2026 SIAKAD - Sistem Informasi Akademik</div>
</div>
</body>
</html>

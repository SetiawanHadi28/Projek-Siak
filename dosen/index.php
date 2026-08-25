<?php
require '../config/database.php';
require '../includes/auth.php';
require '../includes/functions.php';
requireRole('dosen');
$logoutPath = '../logout.php';

$dosen = getDosenByUserId($pdo, $_SESSION['user_id']);
$mataKuliah = getMataKuliahByDosen($pdo, $dosen['id']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard Dosen - SIAKAD</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="<?= appUrl('assets/css/style.css') ?>">
</head>
<body>
<?php include '../includes/navbar.php'; ?>
<div class="container py-4">
  <div class="mb-4">
    <h3 style="color: #667eea; font-weight: 800;">📚 Mata Kuliah yang Diampu</h3>
    <p class="text-muted">Pengampu: <strong><?= e($dosen['full_name']) ?></strong> | NIDN: <?= e($dosen['nidn']) ?></p>
  </div>
  <div class="card">
    <div class="card-header">Daftar Mata Kuliah</div>
    <div class="card-body p-0">
    <table class="table table-striped mb-0">
      <thead><tr><th>Kode</th><th>Nama MK</th><th>SKS</th><th>Semester</th><th>Aksi</th></tr></thead>
      <tbody>
        <?php foreach ($mataKuliah as $mk): ?>
        <tr>
          <td><?= e($mk['kode_mk']) ?></td>
          <td><?= e($mk['nama_mk']) ?></td>
          <td><?= (int)$mk['sks'] ?></td>
          <td><?= (int)$mk['semester'] ?></td>
          <td><a href="nilai.php?mk=<?= $mk['id'] ?>" class="btn btn-sm btn-primary">Input Nilai</a></td>
        </tr>
        <?php endforeach; ?>
        <?php if (!count($mataKuliah)): ?>
          <tr><td colspan="5" class="text-center text-muted">Belum ada mata kuliah yang diampu.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
    </div>
  </div>
  <div class="app-footer">© 2026 SIAKAD - Sistem Informasi Akademik</div>
</div>
</body>
</html>

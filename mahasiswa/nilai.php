<?php
require '../config/database.php';
require '../includes/auth.php';
require '../includes/functions.php';
requireRole('mahasiswa');
$logoutPath = '../logout.php';

$mhs = getMahasiswaByUserId($pdo, $_SESSION['user_id']);
$krsSaya = getKRSMahasiswa($pdo, $mhs['id']);
$ipkData = hitungIPK($pdo, $mhs['id']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Transkrip Nilai - SIAKAD</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="<?= appUrl('assets/css/style.css') ?>">
</head>
<body>
<?php include '../includes/navbar.php'; ?>
<div class="container py-4">
  <ul class="nav nav-pills mb-4">
    <li class="nav-item"><a class="nav-link" href="index.php">Dashboard</a></li>
    <li class="nav-item"><a class="nav-link" href="krs.php">Isi KRS</a></li>
    <li class="nav-item"><a class="nav-link active" href="nilai.php">Nilai &amp; Transkrip</a></li>
  </ul>

  <div class="card">
    <div class="card-header">🎯 Transkrip Nilai - <?= e($mhs['full_name']) ?></div>
    <div class="card-body p-0">
    <table class="table table-striped">
      <thead><tr><th>Kode</th><th>Mata Kuliah</th><th>SKS</th><th>Nilai Angka</th><th>Huruf</th><th>Bobot</th></tr></thead>
      <tbody>
        <?php foreach ($krsSaya as $k): ?>
        <tr>
          <td><?= e($k['kode_mk']) ?></td>
          <td><?= e($k['nama_mk']) ?></td>
          <td><?= (int)$k['sks'] ?></td>
          <td><?= $k['nilai_angka'] !== null ? e((string)$k['nilai_angka']) : '-' ?></td>
          <td><?= e($k['nilai_huruf'] ?? '-') ?></td>
          <td><?= $k['bobot'] !== null ? e((string)$k['bobot']) : '-' ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
      <tfoot>
        <tr style="background: linear-gradient(135deg, rgba(102, 126, 234, 0.15) 0%, rgba(118, 75, 162, 0.15) 100%);">
          <td colspan="5" class="text-end fw-bold" style="color: #667eea;">IPK Kumulatif</td>
          <td class="fw-bold" style="color: #667eea;"><?= number_format($ipkData['ipk'], 2) ?></td>
        </tr>
      </tfoot>
    </table>
    </div>
  </div>
  <div class="app-footer">© 2026 SIAKAD - Sistem Informasi Akademik</div>
</div>
</body>
</html>

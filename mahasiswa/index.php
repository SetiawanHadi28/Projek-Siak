<?php
require '../config/database.php';
require '../includes/auth.php';
require '../includes/functions.php';
requireRole('mahasiswa');
$logoutPath = '../logout.php';

$mhs = getMahasiswaByUserId($pdo, $_SESSION['user_id']);
$ipkData = hitungIPK($pdo, $mhs['id']);
$krsAktif = $pdo->prepare("SELECT COUNT(*) c FROM krs WHERE mahasiswa_id = ?");
$krsAktif->execute([$mhs['id']]);
$totalKrs = $krsAktif->fetch()['c'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard Mahasiswa - SIAKAD</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="<?= appUrl('assets/css/style.css') ?>">
</head>
<body>
<?php include '../includes/navbar.php'; ?>
<div class="container py-4">
  <ul class="nav nav-pills mb-4">
    <li class="nav-item"><a class="nav-link active" href="index.php">Dashboard</a></li>
    <li class="nav-item"><a class="nav-link" href="krs.php">Isi KRS</a></li>
    <li class="nav-item"><a class="nav-link" href="nilai.php">Nilai &amp; Transkrip</a></li>
  </ul>

  <div class="mb-4" style="background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%); padding: 1.5rem; border-radius: 15px;">
    <h3 style="color: #667eea; font-weight: 800; margin-bottom: 0.5rem;">👤 <?= e($mhs['full_name']) ?></h3>
    <p class="text-muted mb-0">NIM: <strong><?= e($mhs['nim']) ?></strong> | Program: <strong><?= e($mhs['prodi']) ?></strong></p>
  </div>

  <div class="row g-4 mt-2">
    <div class="col-md-4 col-sm-6">
      <div class="stat-card">
        <div class="ipk-badge"><?= number_format($ipkData['ipk'], 2) ?></div>
        <div class="stat-label">🎯 IPK Kumulatif</div>
      </div>
    </div>
    <div class="col-md-4 col-sm-6">
      <div class="stat-card">
        <div class="stat-value"><?= $ipkData['total_sks'] ?></div>
        <div class="stat-label">✅ Total SKS Lulus</div>
      </div>
    </div>
    <div class="col-md-4 col-sm-6">
      <div class="stat-card">
        <div class="stat-value"><?= $totalKrs ?></div>
        <div class="stat-label">📝 MK Diambil</div>
      </div>
    </div>
  </div>
  <div class="app-footer">© 2026 SIAKAD - Sistem Informasi Akademik</div>
</div>
</body>
</html>

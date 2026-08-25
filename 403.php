<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Akses Ditolak - SIAKAD</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="<?= appUrl('assets/css/style.css') ?>">
</head>
<body>
  <div class="auth-wrapper">
    <div class="card auth-card p-5 text-center">
      <div style="font-size: 4rem; margin-bottom: 1rem;">🔒</div>
      <h2 style="color: #667eea; font-weight: 800; margin-bottom: 0.5rem;">403 - Akses Ditolak</h2>
      <p class="text-muted mb-4">Anda tidak memiliki izin untuk mengakses halaman ini.</p>
      <a href="<?= appUrl('login.php') ?>" class="btn btn-primary">← Kembali ke Login</a>
    </div>
  </div>
</body>
</html>

<?php
require 'config/database.php';
require 'includes/auth.php';

// Jika sudah login, langsung arahkan ke dashboard sesuai role
if (isset($_SESSION['user_id'])) {
    switch ($_SESSION['role']) {
        case 'admin': redirectTo('admin/index.php');
        case 'dosen': redirectTo('dosen/index.php');
        case 'mahasiswa': redirectTo('mahasiswa/index.php');
    }
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['full_name'] = $user['full_name'];

        switch ($user['role']) {
            case 'admin': redirectTo('admin/index.php');
            case 'dosen': redirectTo('dosen/index.php');
            case 'mahasiswa': redirectTo('mahasiswa/index.php');
        }
    } else {
        $error = 'Username atau password salah.';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Login - SIAKAD</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="<?= appUrl('assets/css/style.css') ?>">
</head>
<body>
  <div class="auth-wrapper">
    <div class="card auth-card p-4">
      <div class="card-body">
        <h4 class="text-center mb-1">SIAKAD</h4>
        <p class="text-center text-muted small mb-4">Sistem Informasi Akademik</p>
        <?php if ($error): ?>
          <div class="alert alert-danger py-2 mb-3"><?= e($error) ?></div>
        <?php endif; ?>
        <form method="post">
          <div class="mb-3">
            <label class="form-label">Username</label>
            <input type="text" name="username" class="form-control" placeholder="Masukkan username Anda..." required autofocus>
          </div>
          <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" placeholder="Masukkan password Anda..." required>
          </div>
          <button type="submit" class="btn btn-primary w-100 mt-2">Login</button>
        </form>
      </div>
    </div>
  </div>
</body>
</html>

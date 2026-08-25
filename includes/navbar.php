<nav class="navbar navbar-expand-lg navbar-light sticky-top">
  <div class="container-fluid px-4">
    <a class="navbar-brand text-decoration-none" href="index.php">
      <span class="fs-4">🎓</span> SIAKAD
      <span><?= e(ucfirst($_SESSION['role'] ?? 'User')) ?></span>
    </a>
    
    <div class="d-flex align-items-center gap-3">
      <div class="user-badge d-none d-sm-flex">
        <span>👤</span>
        <?= e($_SESSION['full_name'] ?? 'Pengguna') ?>
      </div>
      <a href="<?= e($logoutPath ?? appUrl('logout.php')) ?>" class="btn btn-logout text-decoration-none">
        Logout 🚪
      </a>
    </div>
  </div>
</nav>

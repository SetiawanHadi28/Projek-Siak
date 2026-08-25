<?php
// ==========================================================
// FUNGSI GUARD (PROTEKSI HALAMAN BERDASARKAN ROLE)
// ==========================================================

function appBasePath(): string {
    $script = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '/index.php');
    $dir = rtrim(dirname($script), '/');
    $segments = array_values(array_filter(explode('/', $dir), 'strlen'));
    $last = end($segments);

    if ($last !== false && in_array($last, ['admin', 'dosen', 'mahasiswa'], true)) {
        $dir = dirname($dir);
    }

    return rtrim($dir, '/');
}

function appUrl(string $path = ''): string {
    $base = appBasePath();
    $path = ltrim($path, '/');
    return ($base !== '' && $base !== '/') ? $base . '/' . $path : '/' . $path;
}

function redirectTo(string $path): void {
    header('Location: ' . appUrl($path));
    exit;
}

function requireLogin() {
    if (!isset($_SESSION['user_id'])) {
        redirectTo('login.php');
    }
}

function requireRole(string $role) {
    requireLogin();
    if ($_SESSION['role'] !== $role) {
        redirectTo('403.php');
    }
}

function e(?string $str): string {
    return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8');
}

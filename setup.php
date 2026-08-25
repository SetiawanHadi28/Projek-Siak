<?php
// ==========================================================
// JALANKAN SEKALI: http://localhost/siakad/setup.php
// Membuat akun admin, dosen contoh, mahasiswa contoh, dan mata kuliah contoh
// Hapus/rename file ini setelah selesai setup.
// ==========================================================
require 'config/database.php';

$check = $pdo->query("SELECT COUNT(*) c FROM users")->fetch();
if ($check['c'] > 0) {
    die("Data sudah ada. Setup dilewati. Kosongkan tabel users jika ingin mengulang.");
}

// 1. Admin
$pdo->prepare("INSERT INTO users (username,password,role,full_name,email) VALUES (?,?,'admin',?,?)")
    ->execute(['admin', password_hash('admin123', PASSWORD_DEFAULT), 'Administrator', 'admin@siakad.test']);

// 2. Dosen contoh
$pdo->prepare("INSERT INTO users (username,password,role,full_name,email) VALUES (?,?,'dosen',?,?)")
    ->execute(['D001', password_hash('dosen123', PASSWORD_DEFAULT), 'Cecep Suwanda, S.Si., M.Kom.', 'cecep@siakad.test']);
$dosenUserId = $pdo->lastInsertId();
$pdo->prepare("INSERT INTO dosen (user_id, nidn, prodi) VALUES (?,?,?)")
    ->execute([$dosenUserId, 'D001', 'Teknik Informatika']);
$dosenId = $pdo->lastInsertId();

// 3. Mahasiswa contoh
$pdo->prepare("INSERT INTO users (username,password,role,full_name,email) VALUES (?,?,'mahasiswa',?,?)")
    ->execute(['2023001', password_hash('mhs123', PASSWORD_DEFAULT), 'Budi Santoso', 'budi@siakad.test']);
$mhsUserId = $pdo->lastInsertId();
$pdo->prepare("INSERT INTO mahasiswa (user_id, nim, prodi, angkatan) VALUES (?,?,?,?)")
    ->execute([$mhsUserId, '2023001', 'Teknik Informatika', '2023']);

// 4. Mata kuliah contoh
$mkList = [
    ['IF101', 'Pemrograman Web', 3, 6],
    ['IF102', 'Basis Data', 3, 4],
    ['IF103', 'Struktur Data', 3, 3],
];
foreach ($mkList as $mk) {
    $pdo->prepare("INSERT INTO mata_kuliah (kode_mk, nama_mk, sks, semester, dosen_id) VALUES (?,?,?,?,?)")
        ->execute([$mk[0], $mk[1], $mk[2], $mk[3], $dosenId]);
}

echo "<h3>Setup berhasil!</h3>";
echo "<ul>";
echo "<li>Admin &rarr; username: <b>admin</b> / password: <b>admin123</b></li>";
echo "<li>Dosen &rarr; username: <b>D001</b> / password: <b>dosen123</b></li>";
echo "<li>Mahasiswa &rarr; username: <b>2023001</b> / password: <b>mhs123</b></li>";
echo "</ul>";
echo "<p>Silakan hapus/rename file setup.php ini. <a href='login.php'>Login sekarang</a></p>";

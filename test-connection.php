<?php
require 'config/database.php';

echo "<h3>Test Koneksi Database</h3>";

// Test koneksi
try {
    $result = $pdo->query("SELECT 1");
    echo "<p style='color:green;'><strong>✓ Koneksi database berhasil!</strong></p>";
} catch (Exception $e) {
    echo "<p style='color:red;'><strong>✗ Koneksi database gagal:</strong> " . $e->getMessage() . "</p>";
    exit;
}

// Cek tabel users
echo "<h4>Data di tabel users:</h4>";
try {
    $users = $pdo->query("SELECT id, username, role, full_name FROM users ORDER BY id")->fetchAll();
    
    if (count($users) === 0) {
        echo "<p style='color:orange;'><strong>⚠ Tabel users kosong!</strong></p>";
        echo "<p>Jalankan <a href='setup.php'>setup.php</a> terlebih dahulu untuk membuat akun default.</p>";
    } else {
        echo "<table border='1' cellpadding='5'>";
        echo "<tr><th>ID</th><th>Username</th><th>Role</th><th>Nama Lengkap</th></tr>";
        foreach ($users as $u) {
            echo "<tr>";
            echo "<td>{$u['id']}</td>";
            echo "<td>{$u['username']}</td>";
            echo "<td>{$u['role']}</td>";
            echo "<td>{$u['full_name']}</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
} catch (Exception $e) {
    echo "<p style='color:red;'><strong>✗ Error saat query users:</strong> " . $e->getMessage() . "</p>";
}

// Test query login untuk username 'admin'
echo "<h4>Test Query Login (username: admin):</h4>";
try {
    $stmt = $pdo->prepare("SELECT id, username, role, password FROM users WHERE username = ?");
    $stmt->execute(['admin']);
    $user = $stmt->fetch();
    
    if ($user) {
        echo "<p style='color:green;'><strong>✓ User 'admin' ditemukan!</strong></p>";
        echo "<pre>";
        echo "ID: " . $user['id'] . "\n";
        echo "Username: " . $user['username'] . "\n";
        echo "Role: " . $user['role'] . "\n";
        echo "Hash Password: " . substr($user['password'], 0, 30) . "...\n";
        
        // Test password_verify
        if (password_verify('admin123', $user['password'])) {
            echo "\n<strong style='color:green;'>✓ Password 'admin123' cocok!</strong>\n";
        } else {
            echo "\n<strong style='color:red;'>✗ Password 'admin123' TIDAK cocok!</strong>\n";
        }
        echo "</pre>";
    } else {
        echo "<p style='color:red;'><strong>✗ User 'admin' TIDAK ditemukan!</strong></p>";
        echo "<p>Jalankan <a href='setup.php'>setup.php</a> untuk membuat akun default.</p>";
    }
} catch (Exception $e) {
    echo "<p style='color:red;'><strong>✗ Error saat test login:</strong> " . $e->getMessage() . "</p>";
}

echo "<hr>";
echo "<p><a href='login.php'>← Kembali ke Login</a></p>";
?>

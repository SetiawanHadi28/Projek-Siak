<?php
require '../config/database.php';
require '../includes/auth.php';
require '../includes/functions.php';
requireRole('dosen');
$logoutPath = '../logout.php';

$dosen = getDosenByUserId($pdo, $_SESSION['user_id']);
$mkId = (int)($_GET['mk'] ?? 0);

// pastikan mata kuliah ini benar milik dosen yang login
$stmt = $pdo->prepare("SELECT * FROM mata_kuliah WHERE id = ? AND dosen_id = ?");
$stmt->execute([$mkId, $dosen['id']]);
$mataKuliah = $stmt->fetch();

if (!$mataKuliah) {
    redirectTo('dosen/index.php');
}

if (isset($_POST['simpan_nilai'])) {
    foreach ($_POST['nilai'] as $krsId => $angka) {
        $krsId = (int)$krsId;
        if ($angka === '') continue;
        $angka = (float)$angka;
        [$huruf, $bobot] = konversiNilai($angka);

        $existing = $pdo->prepare("SELECT id FROM nilai WHERE krs_id = ?");
        $existing->execute([$krsId]);

        if ($existing->fetch()) {
            $pdo->prepare("UPDATE nilai SET nilai_angka=?, nilai_huruf=?, bobot=? WHERE krs_id=?")
                ->execute([$angka, $huruf, $bobot, $krsId]);
        } else {
            $pdo->prepare("INSERT INTO nilai (krs_id, nilai_angka, nilai_huruf, bobot) VALUES (?,?,?,?)")
                ->execute([$krsId, $angka, $huruf, $bobot]);
        }
    }
    header("Location: nilai.php?mk={$mkId}&saved=1");
    exit;
}

$peserta = getPesertaMataKuliah($pdo, $mkId);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Input Nilai - SIAKAD</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="<?= appUrl('assets/css/style.css') ?>">
</head>
<body>
<?php include '../includes/navbar.php'; ?>
<div class="container py-4">
  <a href="index.php" class="btn btn-sm btn-secondary mb-3">&larr; Kembali</a>
  <h5>Input Nilai — <?= e($mataKuliah['nama_mk']) ?> (<?= e($mataKuliah['kode_mk']) ?>)</h5>

  <?php if (isset($_GET['saved'])): ?>
    <div class="alert alert-success">Nilai berhasil disimpan.</div>
  <?php endif; ?>

  <div class="card">
    <div class="card-header">📋 Input Nilai — <?= e($mataKuliah['nama_mk']) ?> (<?= e($mataKuliah['kode_mk']) ?>)</div>
    <div class="card-body">
    <?php if (!count($peserta)): ?>
      <p class="text-muted text-center mb-0">Belum ada mahasiswa yang mengambil KRS mata kuliah ini.</p>
    <?php else: ?>
    <div class="table-responsive">
    <form method="post">
      <table class="table table-striped">
        <thead><tr><th>NIM</th><th>Nama</th><th>Nilai Angka (0-100)</th><th>Huruf</th></tr></thead>
        <tbody>
          <?php foreach ($peserta as $p): ?>
          <tr>
            <td><?= e($p['nim']) ?></td>
            <td><?= e($p['full_name']) ?></td>
            <td style="max-width:140px">
              <input type="number" min="0" max="100" step="0.01" class="form-control"
                     name="nilai[<?= $p['krs_id'] ?>]" value="<?= e((string)($p['nilai_angka'] ?? '')) ?>">
            </td>
            <td><?= e($p['nilai_huruf'] ?? '-') ?></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
      <button type="submit" name="simpan_nilai" class="btn btn-primary">💾 Simpan Nilai</button>
    </form>
    <?php endif; ?>
    </div>
  </div>
  <div class="app-footer">© 2026 SIAKAD - Sistem Informasi Akademik</div>
</div>
</body>
</html>

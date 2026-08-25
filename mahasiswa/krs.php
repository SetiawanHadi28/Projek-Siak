<?php
require '../config/database.php';
require '../includes/auth.php';
require '../includes/functions.php';
requireRole('mahasiswa');
$logoutPath = '../logout.php';

$mhs = getMahasiswaByUserId($pdo, $_SESSION['user_id']);
$msg = '';

if (isset($_POST['ambil_krs'])) {
    $mkId = (int)$_POST['mata_kuliah_id'];
    $tahunAkademik = trim($_POST['tahun_akademik']);
    $semesterGG = $_POST['semester_gg'];

    // Batas maksimal 24 SKS per periode (tahun akademik + semester ganjil/genap)
    $cek = $pdo->prepare("SELECT COALESCE(SUM(mk.sks),0) total
                          FROM krs
                          JOIN mata_kuliah mk ON mk.id = krs.mata_kuliah_id
                          WHERE krs.mahasiswa_id = ? AND krs.tahun_akademik = ? AND krs.semester_ganjil_genap = ?");
    $cek->execute([$mhs['id'], $tahunAkademik, $semesterGG]);
    $totalSksDiambil = (int)$cek->fetch()['total'];

    $mkBaru = $pdo->prepare("SELECT sks FROM mata_kuliah WHERE id = ?");
    $mkBaru->execute([$mkId]);
    $sksBaru = (int)($mkBaru->fetch()['sks'] ?? 0);

    if ($totalSksDiambil + $sksBaru > 24) {
        $msg = "Gagal: total SKS pada periode ini akan melebihi batas maksimal 24 SKS.";
    } else {
        try {
            $pdo->prepare("INSERT INTO krs (mahasiswa_id, mata_kuliah_id, tahun_akademik, semester_ganjil_genap) VALUES (?,?,?,?)")
                ->execute([$mhs['id'], $mkId, $tahunAkademik, $semesterGG]);
            $msg = "Mata kuliah berhasil ditambahkan ke KRS.";
        } catch (PDOException $e) {
            $msg = "Mata kuliah ini sudah pernah diambil pada periode tersebut.";
        }
    }
}

if (isset($_GET['batal'])) {
    $pdo->prepare("DELETE FROM krs WHERE id = ? AND mahasiswa_id = ?")->execute([(int)$_GET['batal'], $mhs['id']]);
    redirectTo('mahasiswa/krs.php');
}

$mataKuliah = getAllMataKuliah($pdo);
$krsSaya = getKRSMahasiswa($pdo, $mhs['id']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Isi KRS - SIAKAD</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="<?= appUrl('assets/css/style.css') ?>">
</head>
<body>
<?php include '../includes/navbar.php'; ?>
<div class="container py-4">
  <ul class="nav nav-pills mb-4">
    <li class="nav-item"><a class="nav-link" href="index.php">Dashboard</a></li>
    <li class="nav-item"><a class="nav-link active" href="krs.php">Isi KRS</a></li>
    <li class="nav-item"><a class="nav-link" href="nilai.php">Nilai &amp; Transkrip</a></li>
  </ul>

  <?php if ($msg): ?><div class="alert alert-info"><?= e($msg) ?></div><?php endif; ?>

  <div class="card mb-4">
    <div class="card-header">📝 Ambil Mata Kuliah</div>
    <div class="card-body">
    <form method="post" class="row g-2">
      <div class="col-md-5">
        <select name="mata_kuliah_id" class="form-select" required>
          <option value="">-- Pilih Mata Kuliah --</option>
          <?php foreach ($mataKuliah as $mk): ?>
            <option value="<?= $mk['id'] ?>"><?= e($mk['kode_mk']) ?> - <?= e($mk['nama_mk']) ?> (<?= $mk['sks'] ?> SKS)</option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-3"><input type="text" name="tahun_akademik" class="form-control" placeholder="Tahun Akademik cth: 2026/2027" required></div>
      <div class="col-md-2">
        <select name="semester_gg" class="form-select" required>
          <option value="Ganjil">Ganjil</option>
          <option value="Genap">Genap</option>
        </select>
      </div>
      <div class="col-md-2"><button type="submit" name="ambil_krs" class="btn btn-primary w-100">+ Ambil</button></div>
    </form>
    </div>
  </div>

  <div class="card">
    <div class="card-header">📊 KRS Saya</div>
    <div class="card-body p-0">
    <table class="table table-striped">
      <thead><tr><th>Kode</th><th>Mata Kuliah</th><th>SKS</th><th>Tahun Akademik</th><th>Semester</th><th>Aksi</th></tr></thead>
      <tbody>
        <?php foreach ($krsSaya as $k): ?>
        <tr>
          <td><?= e($k['kode_mk']) ?></td>
          <td><?= e($k['nama_mk']) ?></td>
          <td><?= (int)$k['sks'] ?></td>
          <td><?= e($k['tahun_akademik']) ?></td>
          <td><?= e($k['semester_ganjil_genap']) ?></td>
          <td>
            <?php if ($k['nilai_angka'] === null): ?>
              <a href="?batal=<?= $k['id'] ?>" class="text-danger" onclick="return confirm('Batalkan mata kuliah ini?')">Batalkan</a>
            <?php else: ?>
              <span class="text-muted">Sudah dinilai</span>
            <?php endif; ?>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    </div>
  </div>
  <div class="app-footer">© 2026 SIAKAD - Sistem Informasi Akademik</div>
</div>
</body>
</html>

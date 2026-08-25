<?php
// ==========================================================
// FUNGSI BANTU: AKSES DATA & LOGIKA AKADEMIK
// ==========================================================

// Konversi nilai angka -> huruf & bobot
function konversiNilai(float $angka): array {
    if ($angka >= 85) return ['A', 4.00];
    if ($angka >= 80) return ['AB', 3.50];
    if ($angka >= 70) return ['B', 3.00];
    if ($angka >= 65) return ['BC', 2.50];
    if ($angka >= 60) return ['C', 2.00];
    if ($angka >= 50) return ['D', 1.00];
    return ['E', 0.00];
}

function getMahasiswaByUserId(PDO $pdo, int $userId) {
    $stmt = $pdo->prepare("SELECT m.*, u.full_name, u.email FROM mahasiswa m JOIN users u ON u.id = m.user_id WHERE m.user_id = ?");
    $stmt->execute([$userId]);
    return $stmt->fetch();
}

function getDosenByUserId(PDO $pdo, int $userId) {
    $stmt = $pdo->prepare("SELECT d.*, u.full_name, u.email FROM dosen d JOIN users u ON u.id = d.user_id WHERE d.user_id = ?");
    $stmt->execute([$userId]);
    return $stmt->fetch();
}

function getAllMataKuliah(PDO $pdo) {
    $stmt = $pdo->query("SELECT mk.*, u.full_name AS nama_dosen
                         FROM mata_kuliah mk
                         LEFT JOIN dosen d ON d.id = mk.dosen_id
                         LEFT JOIN users u ON u.id = d.user_id
                         ORDER BY mk.semester, mk.kode_mk");
    return $stmt->fetchAll();
}

function getKRSMahasiswa(PDO $pdo, int $mahasiswaId) {
    $stmt = $pdo->prepare("SELECT krs.*, mk.kode_mk, mk.nama_mk, mk.sks, n.nilai_angka, n.nilai_huruf, n.bobot
                           FROM krs
                           JOIN mata_kuliah mk ON mk.id = krs.mata_kuliah_id
                           LEFT JOIN nilai n ON n.krs_id = krs.id
                           WHERE krs.mahasiswa_id = ?
                           ORDER BY krs.tahun_akademik DESC, krs.id DESC");
    $stmt->execute([$mahasiswaId]);
    return $stmt->fetchAll();
}

// Hitung IPK: total(bobot*sks) / total(sks) untuk KRS yang sudah dinilai
function hitungIPK(PDO $pdo, int $mahasiswaId): array {
    $stmt = $pdo->prepare("SELECT mk.sks, n.bobot
                           FROM krs
                           JOIN mata_kuliah mk ON mk.id = krs.mata_kuliah_id
                           JOIN nilai n ON n.krs_id = krs.id
                           WHERE krs.mahasiswa_id = ? AND n.bobot IS NOT NULL");
    $stmt->execute([$mahasiswaId]);
    $rows = $stmt->fetchAll();

    $totalSks = 0;
    $totalMutu = 0;
    foreach ($rows as $r) {
        $totalSks += (int)$r['sks'];
        $totalMutu += (float)$r['bobot'] * (int)$r['sks'];
    }

    $ipk = $totalSks > 0 ? round($totalMutu / $totalSks, 2) : 0;
    return ['ipk' => $ipk, 'total_sks' => $totalSks];
}

function getMataKuliahByDosen(PDO $pdo, int $dosenId) {
    $stmt = $pdo->prepare("SELECT * FROM mata_kuliah WHERE dosen_id = ? ORDER BY semester, kode_mk");
    $stmt->execute([$dosenId]);
    return $stmt->fetchAll();
}

function getPesertaMataKuliah(PDO $pdo, int $mataKuliahId) {
    $stmt = $pdo->prepare("SELECT krs.id AS krs_id, m.nim, u.full_name, n.nilai_angka, n.nilai_huruf
                           FROM krs
                           JOIN mahasiswa m ON m.id = krs.mahasiswa_id
                           JOIN users u ON u.id = m.user_id
                           LEFT JOIN nilai n ON n.krs_id = krs.id
                           WHERE krs.mata_kuliah_id = ?
                           ORDER BY m.nim");
    $stmt->execute([$mataKuliahId]);
    return $stmt->fetchAll();
}

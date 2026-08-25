# SIAKAD Sederhana - Sistem Informasi Akademik

Aplikasi akademik sederhana berbasis PHP native (tanpa framework) + MySQL,
dengan frontend Bootstrap 5. Mendukung 3 role: Admin, Dosen, Mahasiswa.

## Fitur
- Admin: kelola data Mahasiswa, Dosen, dan Mata Kuliah (assign dosen pengampu).
- Dosen: melihat mata kuliah yang diampu, input & update nilai mahasiswa peserta.
- Mahasiswa: mengisi KRS (validasi maksimal 24 SKS/periode), lihat transkrip nilai, dan IPK kumulatif otomatis.
- Autentikasi berbasis session, password di-hash dengan password_hash() (bcrypt).
- Role-based access control (redirect ke halaman 403 bila akses tidak sesuai role).

## Struktur Folder
```
siakad/
├── admin/                 # Panel Admin (dashboard, mahasiswa.php, dosen.php, matakuliah.php)
├── dosen/                 # Panel Dosen (dashboard, nilai.php)
├── mahasiswa/              # Panel Mahasiswa (dashboard, krs.php, nilai.php)
├── config/database.php    # Koneksi PDO ke MySQL
├── includes/auth.php      # Guard login & role
├── includes/functions.php # Fungsi data akses & perhitungan IPK
├── includes/navbar.php    # Partial navbar
├── assets/css/style.css   # Custom CSS pelengkap Bootstrap
├── login.php / logout.php
├── index.php              # Router redirect sesuai role
├── 403.php                # Halaman akses ditolak
├── database.sql           # Skema database
└── setup.php              # Buat akun & data contoh (jalankan sekali)
```

## Cara Menjalankan (XAMPP/Laragon)
1. Copy folder `siakad` ke `htdocs` / `www`.
2. Import `database.sql` lewat phpMyAdmin (membuat database `siakad`).
3. Buka `http://localhost/siakad/setup.php` untuk membuat akun contoh:
   - Admin -> admin / admin123
   - Dosen -> D001 / dosen123
   - Mahasiswa -> 2023001 / mhs123
4. Hapus/rename `setup.php` setelah selesai.
5. Sesuaikan kredensial database di `config/database.php` bila perlu.

## Alur Pengujian
| Role | Login | Fitur yang diuji |
|---|---|---|
| Admin | admin/admin123 | Tambah dosen -> tambah mata kuliah -> assign dosen |
| Mahasiswa | 2023001/mhs123 | Isi KRS mata kuliah yang sudah dibuat admin |
| Dosen | D001/dosen123 | Input nilai mahasiswa yang sudah KRS |
| Mahasiswa | 2023001/mhs123 | Lihat transkrip & IPK otomatis terupdate |

## Perhitungan IPK
IPK = total(bobot x sks) / total(sks), dihitung dari seluruh mata kuliah yang sudah memiliki nilai.

Konversi nilai angka ke huruf/bobot:

| Angka | Huruf | Bobot |
|---|---|---|
| >= 85 | A | 4.00 |
| 80-84 | AB | 3.50 |
| 70-79 | B | 3.00 |
| 65-69 | BC | 2.50 |
| 60-64 | C | 2.00 |
| 50-59 | D | 1.00 |
| < 50 | E | 0.00 |

## Link Repository GitHub
(isi dengan link repository GitHub kamu di sini)

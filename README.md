# CBT Sekolah — Aplikasi Ujian Berbasis Komputer (PHP MVC & PBO)

Aplikasi **Computer Based Test (CBT)** berbasis web yang dibangun menggunakan **PHP 8.4**, arsitektur **MVC (Model–View–Controller)** dan **PBO (Pemrograman Berorientasi Objek)**, serta terhubung langsung ke database **MySQL** melalui **PDO**.

---

## Prasyarat Sistem

- **PHP** 8.1+ (teruji pada PHP 8.4.12) dengan ekstensi `PDO` dan `pdo_mysql` aktif
- **MySQL** 8.0+ / **MariaDB** 10.4+ (teruji pada MySQL 8.4.3)
- Web server **Laragon** (Apache/Nginx) atau **PHP Built-in Server**

---

## Petunjuk Instalasi

### 1. Siapkan Project di Direktori Web
Letakkan folder project di direktori web server, misalnya:
```text
d:\laragon-www\AG-01
```

### 2. Jalankan MySQL & Import Database
1. Jalankan service **MySQL** (dan Apache/Nginx jika menggunakan Laragon).
2. Import file [database/cbt_sekolah.sql](database/cbt_sekolah.sql) menggunakan salah satu cara berikut:
   - **phpMyAdmin / HeidiSQL**: buat atau pilih tab **Import** → pilih file `database/cbt_sekolah.sql` → klik **Go** (script otomatis membuat database `cbt_sekolah`, seluruh tabel, view, dan data awal).
   - **Terminal / PowerShell (Laragon)**:
     ```powershell
     mysql -u root --default-character-set=utf8mb4 -e "SOURCE d:/laragon-www/AG-01/database/cbt_sekolah.sql"
     ```

### 3. Periksa Konfigurasi Koneksi Database
Buka [config/database.php](config/database.php) dan sesuaikan kredensial MySQL jika diperlukan (bisa juga melalui environment variable `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, `DB_PASS`):

```php
return [
    'driver'   => 'mysql',
    'host'     => getenv('DB_HOST') ?: '127.0.0.1',
    'port'     => (int) (getenv('DB_PORT') ?: 3306),
    'database' => getenv('DB_NAME') ?: 'cbt_sekolah',
    'username' => getenv('DB_USER') ?: 'root',
    'password' => getenv('DB_PASS') !== false ? getenv('DB_PASS') : '',
    'charset'  => 'utf8mb4',
];
```

### 4. Jalankan Aplikasi
- **Via Laragon**: buka `http://localhost/AG-01/` (atau virtual host `http://ag-01.test/`).
- **Via PHP Built-in Server**:
  ```powershell
  php -S localhost:8000 -t d:\laragon-www\AG-01
  ```
  Lalu buka `http://localhost:8000` di browser.

---

## Akun Demo Bawaan

| Peran | Username / NISN | Password | Akses |
|---|---|---|---|
| **Admin** | `admin` | `admin123` | Panel Administrator lengkap |
| **Guru** | `guru` | `guru123` | Panel Manajemen Ujian, Soal & Laporan |
| **Siswa** | `siswa` atau `2025001` | `siswa123` | Portal Siswa & Ruang Pengerjaan Soal CBT |

Di halaman login juga tersedia tombol **Demo Admin** dan **Demo Siswa** untuk masuk cepat tanpa mengetik kredensial.

---

## Daftar Fitur Lengkap

### 1. Autentikasi & Akun
- **Login (`?r=login`)**: Mendukung login menggunakan `username`, `email`, atau `NISN`, dilengkapi tombol lihat/sembunyikan password, validasi status akun (`Aktif` / `Nonaktif`), serta tombol login cepat mode demo.
- **Registrasi Akun Siswa (`?r=register`)**: Pendaftaran akun siswa baru dengan validasi email unik, konfirmasi kata sandi minimal 8 karakter, pilihan kelas, dan otomatis tersinkron ke tabel `users` dan `participants`.
- **Mode Preview & Logout**: Admin dapat berpindah ke **Mode Siswa** untuk menguji pengalaman ujian peserta, lalu kembali ke Panel Admin atau keluar (`?r=logout`).
- **Reset Data Demo (`?r=reset-demo`)**: Mengembalikan seluruh tabel di database MySQL ke kondisi data awal.

### 2. Panel Admin & Guru (`?r=admin/...`)
1. **Dashboard Admin (`admin/dashboard`)**:
   - Ringkasan statistik real-time dari MySQL (Total Peserta, Ujian Aktif, Soal Terdaftar, Rata-rata Nilai, dan Tingkat Kelulusan).
   - Grafik aktivitas ujian, donut chart distribusi status ujian (`Selesai`, `Berlangsung`, `Akan Datang`, `Draft`), pencarian cepat ujian terbaru, serta tautan langsung ke Setting Ujian, Input Soal, dan Simulasi CBT.
2. **Manajemen Ujian (`admin/manajemen-ujian`)**:
   - Tambah, edit, hapus ujian (`CRUD` ke MySQL).
   - Pencarian berdasarkan nama/kode/mapel dan filter berdasarkan status serta kelas.
   - Ekspor daftar ujian ke **CSV**.
   - Pintasan langsung ke **Setting Ujian** dan **Input Soal** untuk tiap ujian.
3. **Setting Ujian & Keamanan SEB (`admin/setting-ujian`)**:
   - Konfigurasi per ujian (nama, mapel, kelas, paket soal, waktu mulai/selesai, durasi, maksimal percobaan, KKM, akses terlambat, dan petunjuk ujian).
   - Pengaturan acak urutan soal, acak pilihan jawaban, dan tampilkan nilai setelah ujian.
   - Toggle kebijakan keamanan **Safe Exam Browser (SEB)** (wajib SEB, pantau perpindahan tab, batasi salin-tempel, wajib layar penuh).
   - Panel **Ringkasan Ujian** live preview dan tombol **Uji Coba Soal Ini**.
4. **Bank Soal (`admin/bank-soal`)**:
   - Tambah cepat, edit cepat, dan hapus soal (beserta opsi jawaban `A–D` dan kunci jawaban).
   - Pencarian pertanyaan/kode/topik serta filter mata pelajaran dan tingkat kesulitan (`Mudah`, `Sedang`, `Sulit`).
   - Ekspor bank soal ke **CSV** dan tautan ke editor lengkap **Input Soal**.
5. **Input Soal & Import CSV (`admin/input-soal`)**:
   - Editor soal lengkap dengan pilihan ujian terkait, mapel, kategori/bab, bobot nilai, tingkat kesulitan, serta opsi jawaban dinamis **4 pilihan (`A–D`)** atau **5 pilihan (`A–E`)**.
   - Penentuan kunci jawaban interaktif, simpan sebagai **Aktif** atau **Draft**.
   - Fitur **Import Soal CSV** massal langsung ke tabel `questions` dan `question_options`.
6. **Data Peserta (`admin/data-peserta`)**:
   - Tambah, edit, dan hapus data peserta CBT (penomoran peserta otomatis jika dikosongkan).
   - Pencarian dan filter berdasarkan kelas dan status (`Aktif`, `Menunggu`, `Nonaktif`).
   - Ekspor data peserta ke **CSV**.
7. **Hasil & Laporan (`admin/hasil-laporan`)**:
   - Menampilkan seluruh riwayat hasil ujian peserta (termasuk hasil submit langsung dari Portal Siswa).
   - Statistik rata-rata nilai, tingkat kelulusan terhadap KKM, dan ujian selesai.
   - Filter berdasarkan nama ujian, kelas, tanggal, dan pencarian NIS/nama.
   - Modal detail rincian jawaban (benar, salah, kosong, skor, status), **Cetak halaman**, dan **Ekspor CSV**.
8. **Jadwal Ujian (`admin/jadwal-ujian`)**:
   - Kelola jadwal pelaksanaan ujian, ruangan/mode (`Lab Komputer` / `Online CBT`), tanggal, jam mulai–selesai, dan status.
9. **Manajemen Pengguna (`admin/manajemen-pengguna`)**:
   - Kelola akun `Admin`, `Guru`, dan `Siswa` (CRUD penuh, validasi email unik, proteksi agar admin aktif tidak menghapus akunnya sendiri).
   - Filter berdasarkan peran dan status akun.
10. **Pengaturan Sistem (`admin/pengaturan`)**:
    - Konfigurasi identitas sekolah/institusi, email admin, zona waktu, bahasa, durasi & KKM bawaan, notifikasi, keamanan akun, serta tombol **Reset Data Demo**.

### 3. Portal Siswa (`?r=siswa/...`)
1. **Dashboard Siswa (`siswa/dashboard`)**:
   - Ringkasan jumlah ujian tersedia, ujian selesai, rata-rata nilai pribadi, dan progress ring penyelesaian ujian.
   - Daftar ujian aktif/mendatang dengan tombol **Mulai Ujian** dan agenda jadwal terdekat.
2. **Ujian Saya (`siswa/ujian`)**:
   - Daftar seluruh ujian yang tersedia beserta status apakah sudah dikerjakan atau belum, serta tombol mulai/kerjakan ulang.
3. **Ruang Pengerjaan Soal CBT (`siswa/kerjakan`)**:
   - Timer hitung mundur otomatis sesuai durasi di `exam_settings` (berubah merah saat sisa waktu ≤ 5 menit dan auto-submit saat habis).
   - Navigasi nomor soal interaktif dengan indikator warna (**Terjawab**, **Ragu-ragu**, **Belum dijawab**) dan progress bar.
   - Dukungan shortcut keyboard angka **`1–5`** untuk memilih jawaban dan **`Esc`** untuk menutup dialog.
   - Penyimpanan draft otomatis di `sessionStorage` selama sesi berlangsung.
   - Penilaian otomatis di server PHP (`ExamResult::gradeSubmission()`) dan penyimpanan transaksional ke tabel `exam_results` serta `exam_answers`.
4. **Hasil Ujian (`siswa/hasil`)**:
   - Riwayat nilai pribadi siswa lengkap dengan jumlah jawaban benar, salah, kosong, nilai akhir, dan status (`Lulus`, `Remedial`, `Tidak lulus`).
5. **Jadwal (`siswa/jadwal`)**:
   - Daftar jadwal ujian beserta tanggal, waktu, ruangan, dan tautan masuk ke ruang ujian.

---

## Struktur Direktori & Arsitektur

```text
AG-01/
├── index.php                  # Front Controller & definisi seluruh route
├── config/
│   ├── app.php                # Konfigurasi path, autoloader, & URL helper
│   └── database.php           # Kredensial koneksi MySQL PDO
├── core/                      # Layer Core PBO
│   ├── Autoloader.php         # PSR-4 autoloader (Core\ & App\)
│   ├── Database.php           # Singleton PDO MySQL connection & SQL reset
│   ├── Model.php              # Abstract Base Model (Template Method & CRUD)
│   ├── Controller.php         # Abstract Base Controller (Auth guard, JSON, View)
│   ├── Router.php             # Pemetaan route GET/POST ke Controller
│   ├── Auth.php               # Manajemen sesi & RBAC
│   └── View.php               # Renderer template PHP & layout
├── app/
│   ├── Models/                # Domain Models (User, Exam, Question, Participant, ExamResult, ExamSetting, SystemSetting)
│   └── Controllers/           # AuthController, AdminController, StudentController
├── views/
│   ├── layouts/               # Layout auth, admin, student, exam_runner
│   ├── auth/                  # login.php, register.php
│   ├── admin/                 # 10 halaman panel admin
│   ├── student/               # 5 halaman portal siswa & CBT runner
│   └── errors/                # 404.php
├── assets/
│   ├── css/                   # auth.css, app.css, pages.css, exam.css
│   └── js/                    # app.js, auth.js, admin-*.js, student-exam.js
└── database/
    └── cbt_sekolah.sql        # Schema MySQL (9 tabel + 2 view) & seed data
```

-- ============================================================================
-- Database: cbt_sekolah
-- Sistem Computer Based Test (CBT) — Arsitektur MVC & PBO
-- Kompatibel dengan MySQL 8.0+ / MariaDB 10.4+ (phpMyAdmin / Laragon / CLI)
-- ============================================================================

SET NAMES utf8mb4;
SET time_zone = '+07:00';
SET FOREIGN_KEY_CHECKS = 0;

CREATE DATABASE IF NOT EXISTS `cbt_sekolah`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `cbt_sekolah`;

-- ----------------------------------------------------------------------------
-- Hapus view & tabel lama jika melakukan import ulang
-- ----------------------------------------------------------------------------
DROP VIEW IF EXISTS `v_student_results`;
DROP VIEW IF EXISTS `v_exam_summary`;

DROP TABLE IF EXISTS `exam_answers`;
DROP TABLE IF EXISTS `exam_results`;
DROP TABLE IF EXISTS `question_options`;
DROP TABLE IF EXISTS `questions`;
DROP TABLE IF EXISTS `exam_settings`;
DROP TABLE IF EXISTS `participants`;
DROP TABLE IF EXISTS `exams`;
DROP TABLE IF EXISTS `system_settings`;
DROP TABLE IF EXISTS `users`;

-- ----------------------------------------------------------------------------
-- 1. Tabel users (Admin, Guru, Siswa)
-- ----------------------------------------------------------------------------
CREATE TABLE `users` (
  `id`          VARCHAR(24)  NOT NULL,
  `username`    VARCHAR(60)  NOT NULL,
  `name`        VARCHAR(120) NOT NULL,
  `email`       VARCHAR(150) NOT NULL,
  `password`    VARCHAR(255) NOT NULL,
  `role`        ENUM('Admin', 'Guru', 'Siswa') NOT NULL DEFAULT 'Siswa',
  `unit`        VARCHAR(80)  NOT NULL DEFAULT '-',
  `nisn`        VARCHAR(30)  NULL DEFAULT NULL,
  `status`      ENUM('Aktif', 'Menunggu', 'Nonaktif') NOT NULL DEFAULT 'Aktif',
  `last_active` VARCHAR(60)  NULL DEFAULT 'Belum pernah',
  `created_at`  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_users_username` (`username`),
  UNIQUE KEY `uq_users_email` (`email`),
  UNIQUE KEY `uq_users_nisn` (`nisn`),
  KEY `idx_users_role_status` (`role`, `status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 2. Tabel participants (Data Peserta Ujian)
-- ----------------------------------------------------------------------------
CREATE TABLE `participants` (
  `id`              VARCHAR(24)  NOT NULL,
  `user_id`         VARCHAR(24)  NULL DEFAULT NULL,
  `name`            VARCHAR(120) NOT NULL,
  `class_name`      VARCHAR(40)  NOT NULL,
  `email`           VARCHAR(150) NOT NULL,
  `registered_date` DATE         NOT NULL,
  `status`          ENUM('Aktif', 'Menunggu', 'Nonaktif') NOT NULL DEFAULT 'Aktif',
  `created_at`      TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`      TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_participants_email` (`email`),
  KEY `idx_participants_class_status` (`class_name`, `status`),
  CONSTRAINT `fk_participants_user`
    FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
    ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 3. Tabel exams (Manajemen Ujian & Jadwal Ujian)
-- ----------------------------------------------------------------------------
CREATE TABLE `exams` (
  `id`                 VARCHAR(24)  NOT NULL,
  `name`               VARCHAR(180) NOT NULL,
  `subject`            VARCHAR(80)  NOT NULL,
  `class_name`         VARCHAR(50)  NOT NULL DEFAULT 'Semua kelas',
  `room`               VARCHAR(80)  NOT NULL DEFAULT 'Online CBT',
  `exam_date`          DATE         NOT NULL,
  `time_start`         TIME         NOT NULL,
  `time_end`           TIME         NOT NULL,
  `duration_minutes`   SMALLINT UNSIGNED NOT NULL DEFAULT 90,
  `participants_count` INT UNSIGNED NOT NULL DEFAULT 0,
  `progress_percent`   TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `status`             ENUM('Draft', 'Akan Datang', 'Berlangsung', 'Selesai') NOT NULL DEFAULT 'Draft',
  `question_set`       VARCHAR(120) NULL DEFAULT NULL,
  `created_by`         VARCHAR(24)  NULL DEFAULT NULL,
  `created_at`         TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`         TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_exams_status_date` (`status`, `exam_date`),
  KEY `idx_exams_subject` (`subject`),
  CONSTRAINT `fk_exams_creator`
    FOREIGN KEY (`created_by`) REFERENCES `users` (`id`)
    ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 4. Tabel exam_settings (Setting Ujian & Keamanan SEB per Ujian)
-- ----------------------------------------------------------------------------
CREATE TABLE `exam_settings` (
  `exam_id`            VARCHAR(24)  NOT NULL,
  `question_set`       VARCHAR(120) NOT NULL DEFAULT 'Paket A — 40 soal',
  `start_at`           DATETIME     NULL DEFAULT NULL,
  `end_at`             DATETIME     NULL DEFAULT NULL,
  `duration`           SMALLINT UNSIGNED NOT NULL DEFAULT 90,
  `max_attempts`       TINYINT UNSIGNED  NOT NULL DEFAULT 1,
  `pass_score`         TINYINT UNSIGNED  NOT NULL DEFAULT 75,
  `late_access`        ENUM('Izinkan masuk', 'Tutup sesuai jadwal') NOT NULL DEFAULT 'Izinkan masuk',
  `instructions`       TEXT         NULL,
  `shuffle_questions`  TINYINT(1)   NOT NULL DEFAULT 1,
  `shuffle_answers`    TINYINT(1)   NOT NULL DEFAULT 1,
  `show_score`         TINYINT(1)   NOT NULL DEFAULT 1,
  `require_seb`        TINYINT(1)   NOT NULL DEFAULT 0,
  `monitor_tabs`       TINYINT(1)   NOT NULL DEFAULT 1,
  `restrict_clipboard` TINYINT(1)   NOT NULL DEFAULT 0,
  `require_fullscreen` TINYINT(1)   NOT NULL DEFAULT 0,
  `updated_at`         TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`exam_id`),
  CONSTRAINT `fk_exam_settings_exam`
    FOREIGN KEY (`exam_id`) REFERENCES `exams` (`id`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 5. Tabel questions (Bank Soal & Input Soal)
-- ----------------------------------------------------------------------------
CREATE TABLE `questions` (
  `id`            VARCHAR(24)  NOT NULL,
  `code`          VARCHAR(30)  NOT NULL,
  `exam_id`       VARCHAR(24)  NULL DEFAULT NULL,
  `subject`       VARCHAR(80)  NOT NULL,
  `topic`         VARCHAR(100) NOT NULL DEFAULT 'Umum',
  `question_text` TEXT         NOT NULL,
  `question_type` ENUM('Pilihan Ganda', 'Benar / Salah', 'Isian Singkat', 'Esai') NOT NULL DEFAULT 'Pilihan Ganda',
  `difficulty`    ENUM('Mudah', 'Sedang', 'Sulit') NOT NULL DEFAULT 'Sedang',
  `points`        SMALLINT UNSIGNED NOT NULL DEFAULT 10,
  `status`        ENUM('Aktif', 'Draft') NOT NULL DEFAULT 'Aktif',
  `created_at`    TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`    TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_questions_code` (`code`),
  KEY `idx_questions_exam_status` (`exam_id`, `status`),
  KEY `idx_questions_subject_diff` (`subject`, `difficulty`),
  CONSTRAINT `fk_questions_exam`
    FOREIGN KEY (`exam_id`) REFERENCES `exams` (`id`)
    ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 6. Tabel question_options (Opsi Jawaban A-E & Kunci Jawaban)
-- ----------------------------------------------------------------------------
CREATE TABLE `question_options` (
  `id`           BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `question_id`  VARCHAR(24)     NOT NULL,
  `option_label` CHAR(1)         NOT NULL,
  `option_text`  TEXT            NOT NULL,
  `is_correct`   TINYINT(1)      NOT NULL DEFAULT 0,
  `sort_order`   TINYINT UNSIGNED NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_question_option_label` (`question_id`, `option_label`),
  KEY `idx_question_options_qid` (`question_id`),
  CONSTRAINT `fk_options_question`
    FOREIGN KEY (`question_id`) REFERENCES `questions` (`id`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 7. Tabel exam_results (Hasil Ujian & Laporan Nilai)
-- ----------------------------------------------------------------------------
CREATE TABLE `exam_results` (
  `id`               VARCHAR(24)  NOT NULL,
  `user_id`          VARCHAR(24)  NULL DEFAULT NULL,
  `exam_id`          VARCHAR(24)  NOT NULL,
  `student_name`     VARCHAR(120) NOT NULL,
  `nis`              VARCHAR(30)  NOT NULL,
  `class_name`       VARCHAR(40)  NOT NULL,
  `exam_name`        VARCHAR(180) NOT NULL,
  `submitted_date`   DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `score`            TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `correct_count`    SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  `wrong_count`      SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  `unanswered_count` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  `status`           ENUM('Lulus', 'Remedial', 'Tidak lulus') NOT NULL DEFAULT 'Tidak lulus',
  PRIMARY KEY (`id`),
  KEY `idx_results_user` (`user_id`),
  KEY `idx_results_exam` (`exam_id`),
  KEY `idx_results_status` (`status`),
  CONSTRAINT `fk_results_user`
    FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
    ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_results_exam`
    FOREIGN KEY (`exam_id`) REFERENCES `exams` (`id`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 8. Tabel exam_answers (Detail Jawaban Siswa per Soal)
-- ----------------------------------------------------------------------------
CREATE TABLE `exam_answers` (
  `id`                 BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `result_id`          VARCHAR(24)     NOT NULL,
  `question_id`        VARCHAR(24)     NOT NULL,
  `selected_option_id` BIGINT UNSIGNED NULL DEFAULT NULL,
  `is_flagged`         TINYINT(1)      NOT NULL DEFAULT 0,
  `is_correct`         TINYINT(1)      NOT NULL DEFAULT 0,
  `answered_at`        TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_result_question` (`result_id`, `question_id`),
  CONSTRAINT `fk_answers_result`
    FOREIGN KEY (`result_id`) REFERENCES `exam_results` (`id`)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_answers_question`
    FOREIGN KEY (`question_id`) REFERENCES `questions` (`id`)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_answers_option`
    FOREIGN KEY (`selected_option_id`) REFERENCES `question_options` (`id`)
    ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 9. Tabel system_settings (Pengaturan Global Aplikasi CBT)
-- ----------------------------------------------------------------------------
CREATE TABLE `system_settings` (
  `id`                    TINYINT UNSIGNED NOT NULL DEFAULT 1,
  `school_name`           VARCHAR(150) NOT NULL DEFAULT 'SMA Negeri 1 Nusantara',
  `admin_email`           VARCHAR(150) NOT NULL DEFAULT 'admin@sman1.sch.id',
  `phone`                 VARCHAR(40)  NOT NULL DEFAULT '(021) 555-0182',
  `timezone`              VARCHAR(60)  NOT NULL DEFAULT 'WIB — Jakarta (UTC+7)',
  `language`              VARCHAR(40)  NOT NULL DEFAULT 'Bahasa Indonesia',
  `default_duration`      SMALLINT UNSIGNED NOT NULL DEFAULT 90,
  `default_pass_score`    TINYINT UNSIGNED  NOT NULL DEFAULT 75,
  `default_order`         VARCHAR(60)  NOT NULL DEFAULT 'Acak untuk setiap peserta',
  `default_attempt`       VARCHAR(30)  NOT NULL DEFAULT '1 kali',
  `fullscreen_proctoring` TINYINT(1)   NOT NULL DEFAULT 1,
  `show_result_after`     TINYINT(1)   NOT NULL DEFAULT 1,
  `notify_on_submit`      TINYINT(1)   NOT NULL DEFAULT 1,
  `weekly_digest`         TINYINT(1)   NOT NULL DEFAULT 0,
  `two_factor`            TINYINT(1)   NOT NULL DEFAULT 0,
  `session_timeout`       VARCHAR(30)  NOT NULL DEFAULT '1 jam',
  `updated_at`            TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- VIEWS UNTUK PELAPORAN & ANALITIK
-- ============================================================================
CREATE VIEW `v_exam_summary` AS
SELECT
  e.id,
  e.name,
  e.subject,
  e.class_name,
  e.exam_date,
  e.time_start,
  e.time_end,
  e.duration_minutes,
  e.status,
  COUNT(DISTINCT q.id) AS total_questions,
  COUNT(DISTINCT r.id) AS total_submissions,
  ROUND(COALESCE(AVG(r.score), 0), 1) AS average_score
FROM exams e
LEFT JOIN questions q ON q.exam_id = e.id AND q.status = 'Aktif'
LEFT JOIN exam_results r ON r.exam_id = e.id
GROUP BY
  e.id, e.name, e.subject, e.class_name, e.exam_date,
  e.time_start, e.time_end, e.duration_minutes, e.status;

CREATE VIEW `v_student_results` AS
SELECT
  r.id AS result_id,
  r.user_id,
  r.student_name,
  r.nis,
  r.class_name,
  r.exam_id,
  e.subject,
  r.exam_name,
  r.submitted_date,
  r.score,
  r.correct_count,
  r.wrong_count,
  r.unanswered_count,
  r.status
FROM exam_results r
JOIN exams e ON e.id = r.exam_id;

-- ============================================================================
-- SEED DATA AWAL PROTOTYPE
-- Password demo (bcrypt):
--   admin -> admin123
--   guru  -> guru123
--   siswa -> siswa123
-- ============================================================================

INSERT INTO `users` (`id`, `username`, `name`, `email`, `password`, `role`, `unit`, `nisn`, `status`, `last_active`) VALUES
('USR-2025-001', 'admin', 'Andi Ramadhan', 'andi.ramadhan@sekolah.sch.id', '$2y$12$Cy1mHQLey9MKBbNL/.a/V.0JkD1mlYpfUROFeQmotgcJtCc0eWEMq', 'Admin', 'Administrator', NULL, 'Aktif', 'Baru saja'),
('USR-2025-002', 'guru', 'Siti Rahmawati', 'siti.rahmawati@sekolah.sch.id', '$2y$12$2PQ0Tdisb4o/dyjRw7cZ3u0XwawkzmsYsO/xNMk2wmwv3uf65piGC', 'Guru', 'Matematika', NULL, 'Aktif', '10 menit lalu'),
('USR-2025-003', 'budi', 'Budi Santoso', 'budi.santoso@sekolah.sch.id', '$2y$12$2PQ0Tdisb4o/dyjRw7cZ3u0XwawkzmsYsO/xNMk2wmwv3uf65piGC', 'Guru', 'Bahasa Indonesia', NULL, 'Aktif', '1 jam lalu'),
('USR-2025-004', 'siswa', 'Aulia Nabila', 'aulia.nabila@sekolah.sch.id', '$2y$12$U83o5O/om5kAaUOg77xKd.CvmAmAKgKWA2LYU6JkoXG4Q8zGskFA2', 'Siswa', 'XII IPA 1', '2025001', 'Aktif', 'Hari ini, 09:42'),
('USR-2025-005', '2025002', 'Rizky Maulana', 'rizky.maulana@sekolah.sch.id', '$2y$12$U83o5O/om5kAaUOg77xKd.CvmAmAKgKWA2LYU6JkoXG4Q8zGskFA2', 'Siswa', 'XII IPA 2', '2025002', 'Aktif', 'Hari ini, 08:15'),
('USR-2025-006', '2025003', 'Nadia Putri', 'nadia.putri@sekolah.sch.id', '$2y$12$U83o5O/om5kAaUOg77xKd.CvmAmAKgKWA2LYU6JkoXG4Q8zGskFA2', 'Siswa', 'XI IPS 1', '2025003', 'Menunggu', 'Belum pernah'),
('USR-2025-007', '2025004', 'Fajar Hidayat', 'fajar.hidayat@sekolah.sch.id', '$2y$12$U83o5O/om5kAaUOg77xKd.CvmAmAKgKWA2LYU6JkoXG4Q8zGskFA2', 'Siswa', 'XI IPA 1', '2025004', 'Nonaktif', '12 Jun 2025'),
('USR-2025-008', '2025005', 'Lina Kartika', 'lina.kartika@sekolah.sch.id', '$2y$12$U83o5O/om5kAaUOg77xKd.CvmAmAKgKWA2LYU6JkoXG4Q8zGskFA2', 'Siswa', 'X IPA 3', '2025005', 'Aktif', 'Kemarin');

INSERT INTO `participants` (`id`, `user_id`, `name`, `class_name`, `email`, `registered_date`, `status`) VALUES
('CBT-2025-001', 'USR-2025-004', 'Aulia Nabila', 'XII IPA 1', 'aulia.nabila@sekolah.sch.id', '2025-02-12', 'Aktif'),
('CBT-2025-002', NULL, 'Aditya Pratama', 'XII IPA 1', 'aditya.pratama@email.com', '2025-02-12', 'Aktif'),
('CBT-2025-003', NULL, 'Aisyah Putri', 'XI IPA 1', 'aisyah.putri@email.com', '2025-02-12', 'Aktif'),
('CBT-2025-004', NULL, 'Bima Saputra', 'X IPA 1', 'bima.saputra@email.com', '2025-02-11', 'Menunggu'),
('CBT-2025-005', NULL, 'Citra Lestari', 'XII IPA 2', 'citra.lestari@email.com', '2025-02-10', 'Aktif'),
('CBT-2025-006', NULL, 'Daffa Ramadhan', 'XI IPS 1', 'daffa.ramadhan@email.com', '2025-02-10', 'Nonaktif'),
('CBT-2025-007', NULL, 'Farah Nabila', 'X IPA 2', 'farah.nabila@email.com', '2025-02-09', 'Aktif'),
('CBT-2025-008', NULL, 'Gilang Firmansyah', 'XI IPA 1', 'gilang.f@email.com', '2025-02-08', 'Aktif');

INSERT INTO `exams` (`id`, `name`, `subject`, `class_name`, `room`, `exam_date`, `time_start`, `time_end`, `duration_minutes`, `participants_count`, `progress_percent`, `status`, `question_set`, `created_by`) VALUES
('UJ-2025-001', 'Ujian Tengah Semester — Matematika', 'Matematika', 'Kelas XII', 'Lab Komputer 2', CURDATE(), '09:00:00', '10:30:00', 90, 128, 68, 'Berlangsung', 'Paket A — Matematika', 'USR-2025-001'),
('UJ-2025-002', 'Penilaian Harian — Pengetahuan Umum', 'Umum', 'Semua kelas', 'Lab Komputer 1', CURDATE(), '10:00:00', '11:00:00', 60, 96, 54, 'Berlangsung', 'Paket B — Umum', 'USR-2025-001'),
('UJ-2025-003', 'Fisika — Bab Gelombang & Optik', 'Fisika', 'Kelas XII', 'Lab Komputer 1', DATE_ADD(CURDATE(), INTERVAL 2 DAY), '10:00:00', '11:30:00', 90, 112, 0, 'Akan Datang', 'Paket A — Fisika', 'USR-2025-002'),
('UJ-2025-004', 'Bahasa Inggris — Reading Comprehension', 'Bahasa Inggris', 'Kelas XII', 'Lab Komputer 2', DATE_ADD(CURDATE(), INTERVAL 4 DAY), '13:00:00', '14:00:00', 60, 128, 0, 'Akan Datang', 'Paket C — Bahasa Inggris', 'USR-2025-001'),
('UJ-2025-005', 'Kuis Persamaan Kuadrat', 'Matematika', 'Kelas X', 'Online CBT', DATE_ADD(CURDATE(), INTERVAL 6 DAY), '13:00:00', '14:00:00', 60, 0, 0, 'Draft', 'Paket Latihan', 'USR-2025-002'),
('UJ-2025-006', 'Try Out Nasional Gelombang II', 'Bahasa Indonesia', 'Kelas XI', 'Lab Komputer 1', DATE_SUB(CURDATE(), INTERVAL 2 DAY), '08:00:00', '10:00:00', 120, 104, 100, 'Selesai', 'Paket Try Out', 'USR-2025-003');

INSERT INTO `exam_settings` (`exam_id`, `question_set`, `start_at`, `end_at`, `duration`, `max_attempts`, `pass_score`, `late_access`, `instructions`, `shuffle_questions`, `shuffle_answers`, `show_score`, `require_seb`, `monitor_tabs`, `restrict_clipboard`, `require_fullscreen`) VALUES
('UJ-2025-001', 'Paket A — 40 soal', CONCAT(CURDATE(), ' 09:00:00'), CONCAT(CURDATE(), ' 10:30:00'), 90, 1, 75, 'Izinkan masuk', 'Bacalah setiap soal dengan teliti. Pastikan koneksi internet stabil sebelum memulai ujian.', 1, 1, 1, 0, 1, 0, 0),
('UJ-2025-002', 'Paket B — 30 soal', CONCAT(CURDATE(), ' 10:00:00'), CONCAT(CURDATE(), ' 11:00:00'), 60, 1, 75, 'Izinkan masuk', 'Pilih satu jawaban yang paling tepat dari pilihan yang tersedia.', 1, 1, 1, 0, 1, 0, 0);

INSERT INTO `questions` (`id`, `code`, `exam_id`, `subject`, `topic`, `question_text`, `question_type`, `difficulty`, `points`, `status`) VALUES
('Q-001', 'MAT-001', 'UJ-2025-001', 'Matematika', 'Aljabar Linear', 'Jika 3x + 5 = 20, berapakah nilai x?', 'Pilihan Ganda', 'Mudah', 10, 'Aktif'),
('Q-002', 'MAT-002', 'UJ-2025-001', 'Matematika', 'Aritmatika', 'Hasil dari 15 × 4 + 12 ÷ 3 adalah ...', 'Pilihan Ganda', 'Mudah', 10, 'Aktif'),
('Q-003', 'MAT-003', 'UJ-2025-001', 'Matematika', 'Persamaan Linear', 'Jika x + 7 = 19, maka nilai 2x adalah ...', 'Pilihan Ganda', 'Sedang', 10, 'Aktif'),
('Q-004', 'MAT-004', 'UJ-2025-001', 'Matematika', 'Fungsi Kuadrat', 'Akar-akar dari persamaan x² - 5x + 6 = 0 adalah ...', 'Pilihan Ganda', 'Sedang', 15, 'Aktif'),
('Q-005', 'MAT-005', 'UJ-2025-001', 'Matematika', 'Geometri', 'Luas segitiga dengan alas 12 cm dan tinggi 8 cm adalah ...', 'Pilihan Ganda', 'Mudah', 10, 'Aktif'),
('Q-006', 'UMU-001', 'UJ-2025-002', 'Umum', 'Geografi', 'Ibu kota negara Jepang adalah ...', 'Pilihan Ganda', 'Mudah', 10, 'Aktif'),
('Q-007', 'IPA-028', 'UJ-2025-002', 'IPA', 'Biologi', 'Proses tumbuhan membuat makanan dengan bantuan cahaya matahari disebut ...', 'Pilihan Ganda', 'Mudah', 10, 'Aktif'),
('Q-008', 'UMU-003', 'UJ-2025-002', 'Umum', 'PPKn', 'Sila ketiga Pancasila berbunyi ...', 'Pilihan Ganda', 'Mudah', 10, 'Aktif'),
('Q-009', 'FIS-010', 'UJ-2025-003', 'Fisika', 'Listrik', 'Satuan dasar untuk mengukur kuat arus listrik adalah ...', 'Pilihan Ganda', 'Mudah', 10, 'Aktif'),
('Q-010', 'BIG-009', 'UJ-2025-004', 'Bahasa Inggris', 'Grammar', 'Choose the correct form: She _____ to school every day.', 'Pilihan Ganda', 'Sedang', 10, 'Aktif'),
('Q-011', 'BIN-014', 'UJ-2025-006', 'Bahasa Indonesia', 'Pemahaman Bacaan', 'Sinonim dari kata “cermat” adalah ...', 'Pilihan Ganda', 'Mudah', 10, 'Aktif'),
('Q-012', 'IPA-041', 'UJ-2025-002', 'IPA', 'Astronomi', 'Planet yang dikenal sebagai Planet Merah adalah ...', 'Pilihan Ganda', 'Mudah', 10, 'Aktif');

INSERT INTO `question_options` (`question_id`, `option_label`, `option_text`, `is_correct`, `sort_order`) VALUES
('Q-001', 'A', '3', 0, 1), ('Q-001', 'B', '4', 0, 2), ('Q-001', 'C', '5', 1, 3), ('Q-001', 'D', '6', 0, 4),
('Q-002', 'A', '54', 0, 1), ('Q-002', 'B', '60', 0, 2), ('Q-002', 'C', '64', 1, 3), ('Q-002', 'D', '72', 0, 4),
('Q-003', 'A', '12', 0, 1), ('Q-003', 'B', '20', 0, 2), ('Q-003', 'C', '24', 1, 3), ('Q-003', 'D', '26', 0, 4),
('Q-004', 'A', '1 dan 6', 0, 1), ('Q-004', 'B', '2 dan 3', 1, 2), ('Q-004', 'C', '-2 dan -3', 0, 3), ('Q-004', 'D', '3 dan 4', 0, 4),
('Q-005', 'A', '40 cm²', 0, 1), ('Q-005', 'B', '48 cm²', 1, 2), ('Q-005', 'C', '64 cm²', 0, 3), ('Q-005', 'D', '96 cm²', 0, 4),
('Q-006', 'A', 'Seoul', 0, 1), ('Q-006', 'B', 'Tokyo', 1, 2), ('Q-006', 'C', 'Beijing', 0, 3), ('Q-006', 'D', 'Bangkok', 0, 4),
('Q-007', 'A', 'Respirasi', 0, 1), ('Q-007', 'B', 'Fotosintesis', 1, 2), ('Q-007', 'C', 'Evaporasi', 0, 3), ('Q-007', 'D', 'Adaptasi', 0, 4),
('Q-008', 'A', 'Kemanusiaan yang adil dan beradab', 0, 1), ('Q-008', 'B', 'Persatuan Indonesia', 1, 2), ('Q-008', 'C', 'Kerakyatan yang dipimpin oleh hikmat kebijaksanaan', 0, 3), ('Q-008', 'D', 'Keadilan sosial bagi seluruh rakyat Indonesia', 0, 4),
('Q-009', 'A', 'Volt', 0, 1), ('Q-009', 'B', 'Watt', 0, 2), ('Q-009', 'C', 'Ampere', 1, 3), ('Q-009', 'D', 'Ohm', 0, 4),
('Q-010', 'A', 'go', 0, 1), ('Q-010', 'B', 'goes', 1, 2), ('Q-010', 'C', 'going', 0, 3), ('Q-010', 'D', 'gone', 0, 4),
('Q-011', 'A', 'Teliti', 1, 1), ('Q-011', 'B', 'Ceroboh', 0, 2), ('Q-011', 'C', 'Lambat', 0, 3), ('Q-011', 'D', 'Ragu', 0, 4),
('Q-012', 'A', 'Venus', 0, 1), ('Q-012', 'B', 'Mars', 1, 2), ('Q-012', 'C', 'Jupiter', 0, 3), ('Q-012', 'D', 'Merkurius', 0, 4);

INSERT INTO `exam_results` (`id`, `user_id`, `exam_id`, `student_name`, `nis`, `class_name`, `exam_name`, `submitted_date`, `score`, `correct_count`, `wrong_count`, `unanswered_count`, `status`) VALUES
('RES-001', 'USR-2025-005', 'UJ-2025-001', 'Rizky Maulana', '2025002', 'XII IPA 2', 'Ujian Tengah Semester — Matematika', '2025-06-18 10:15:00', 92, 11, 1, 0, 'Lulus'),
('RES-002', 'USR-2025-004', 'UJ-2025-006', 'Aulia Nabila', '2025001', 'XII IPA 1', 'Try Out Nasional Gelombang II', '2025-06-16 09:40:00', 88, 9, 1, 0, 'Lulus'),
('RES-003', 'USR-2025-006', 'UJ-2025-006', 'Nadia Putri', '2025003', 'XI IPS 1', 'Try Out Nasional Gelombang II', '2025-06-16 09:50:00', 74, 7, 3, 0, 'Remedial'),
('RES-004', 'USR-2025-007', 'UJ-2025-006', 'Fajar Hidayat', '2025004', 'XI IPA 1', 'Try Out Nasional Gelombang II', '2025-06-15 10:05:00', 58, 5, 4, 1, 'Tidak lulus'),
('RES-005', 'USR-2025-008', 'UJ-2025-001', 'Lina Kartika', '2025005', 'X IPA 3', 'Ujian Tengah Semester — Matematika', '2025-06-14 10:20:00', 89, 9, 1, 0, 'Lulus');

INSERT INTO `system_settings` (`id`, `school_name`, `admin_email`, `phone`, `timezone`, `language`, `default_duration`, `default_pass_score`, `default_order`, `default_attempt`, `fullscreen_proctoring`, `show_result_after`, `notify_on_submit`, `weekly_digest`, `two_factor`, `session_timeout`) VALUES
(1, 'SMA Negeri 1 Nusantara', 'admin@sman1.sch.id', '(021) 555-0182', 'WIB — Jakarta (UTC+7)', 'Bahasa Indonesia', 90, 75, 'Acak untuk setiap peserta', '1 kali', 1, 1, 1, 0, 0, '1 jam');

SET FOREIGN_KEY_CHECKS = 1;

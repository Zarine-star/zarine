-- ============================================================================
-- Database Schema & Seed Data: Website SMK Bangun Nusa Bangsa
-- Compatible with MySQL 5.7+ / 8.0+ & MariaDB 10.3+
-- ============================================================================

CREATE DATABASE IF NOT EXISTS `db_smk_bnb`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `db_smk_bnb`;

-- ----------------------------------------------------------------------------
-- 1. Tabel Users (Admin / Operator)
-- Akun default (admin@smkbnb.sch.id / admin123) dibuat otomatis oleh sistem
-- menggunakan password_hash() PHP saat pertama kali membuka halaman login.
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `users` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(120) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `role` ENUM('admin', 'editor') NOT NULL DEFAULT 'admin',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 2. Tabel Artikel (Berita, Prestasi, Kegiatan, Edukasi)
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `articles` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(200) NOT NULL,
  `slug` VARCHAR(220) NOT NULL UNIQUE,
  `category` VARCHAR(60) NOT NULL DEFAULT 'Berita Sekolah',
  `excerpt` TEXT NOT NULL,
  `content` LONGTEXT NOT NULL,
  `image` VARCHAR(255) DEFAULT NULL,
  `author_name` VARCHAR(100) NOT NULL DEFAULT 'Tim Humas SMK BNB',
  `status` ENUM('published', 'draft') NOT NULL DEFAULT 'published',
  `views` INT UNSIGNED NOT NULL DEFAULT 0,
  `published_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  INDEX `idx_articles_status_date` (`status`, `published_at`),
  INDEX `idx_articles_category` (`category`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 3. Tabel Informasi (Pengumuman, Agenda, PPDB, Akademik)
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `informations` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(200) NOT NULL,
  `slug` VARCHAR(220) NOT NULL UNIQUE,
  `type` ENUM('Pengumuman', 'Agenda', 'PPDB', 'Akademik') NOT NULL DEFAULT 'Pengumuman',
  `summary` TEXT NOT NULL,
  `content` LONGTEXT NOT NULL,
  `event_date` DATE DEFAULT NULL,
  `location` VARCHAR(150) DEFAULT NULL,
  `is_pinned` TINYINT(1) NOT NULL DEFAULT 0,
  `status` ENUM('active', 'archived') NOT NULL DEFAULT 'active',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  INDEX `idx_info_type_status` (`type`, `status`),
  INDEX `idx_info_pinned` (`is_pinned`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 4. Tabel Jurusan / Kompetensi Keahlian
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `majors` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `code` VARCHAR(20) NOT NULL UNIQUE,
  `name` VARCHAR(150) NOT NULL,
  `slug` VARCHAR(180) NOT NULL UNIQUE,
  `tagline` VARCHAR(220) NOT NULL,
  `description` LONGTEXT NOT NULL,
  `competencies` TEXT NOT NULL COMMENT 'Dipisahkan baris baru',
  `career_prospects` TEXT NOT NULL COMMENT 'Dipisahkan baris baru',
  `facilities` TEXT DEFAULT NULL COMMENT 'Dipisahkan baris baru',
  `head_of_program` VARCHAR(100) DEFAULT NULL,
  `student_quota` INT UNSIGNED NOT NULL DEFAULT 72,
  `study_duration` VARCHAR(40) NOT NULL DEFAULT '3 Tahun',
  `accent_color` VARCHAR(20) NOT NULL DEFAULT '#2563eb',
  `image` VARCHAR(255) DEFAULT NULL,
  `is_featured` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- SEED DATA: JURUSAN SMK BANGUN NUSA BANGSA
-- ============================================================================
INSERT INTO `majors`
(`code`, `name`, `slug`, `tagline`, `description`, `competencies`, `career_prospects`, `facilities`, `head_of_program`, `student_quota`, `study_duration`, `accent_color`, `is_featured`)
VALUES
(
  'PPLG',
  'Pengembangan Perangkat Lunak dan Gim',
  'pengembangan-perangkat-lunak-dan-gim',
  'Mencetak Software Engineer, Web Developer, dan Game Creator siap industri.',
  'Program Keahlian Pengembangan Perangkat Lunak dan Gim (PPLG) membekali peserta didik dengan kemampuan analisis kebutuhan perangkat lunak, pemrograman web modern, pengembangan aplikasi mobile, manajemen basis data relasional, hingga perancangan gim interaktif berbasis industri digital.',
  'Pemrograman Web Fullstack (HTML5, CSS3, JavaScript, PHP & MySQL)\nPengembangan Aplikasi Mobile Android & Cross-Platform\nBasis Data Relasional & API Integration\nUI/UX Design & Prototyping Produk Digital\nDasar Pengembangan Gim 2D/3D & Version Control (Git)',
  'Fullstack Web Developer\nMobile App Developer\nUI/UX Designer\nQuality Assurance (QA) Engineer\nDatabase Administrator & IT Startup Founder',
  'Lab Komputer Spesifikasi Tinggi (Core i7 / RAM 16GB)\nStudio UI/UX & Game Development\nKoneksi Fiber Optik Dedicated\nRuang Teaching Factory Software House',
  'Budi Santoso, S.Kom., M.T.',
  108,
  '3 Tahun',
  '#2563eb',
  1
),
(
  'TJKT',
  'Teknik Jaringan Komputer dan Telekomunikasi',
  'teknik-jaringan-komputer-dan-telekomunikasi',
  'Ahli infrastruktur jaringan, fiber optik, server cloud, dan keamanan siber.',
  'Program Keahlian Teknik Jaringan Komputer dan Telekomunikasi (TJKT) memfokuskan pembelajaran pada perancangan, instalasi, konfigurasi, dan pemeliharaan jaringan komputer skala enterprise, administrasi server Linux/Windows, teknologi fiber optik (FTTH), serta dasar keamanan jaringan.',
  'Instalasi & Konfigurasi Router Mikrotik & Cisco\nAdministrasi Server Linux, Cloud Computing & Virtualisasi\nTeknologi Jaringan Fiber Optik (FTTH) & Wireless\nKeamanan Jaringan (Network Security & Firewall)\nTroubleshooting Perangkat Keras & IoT Dasar',
  'Network Engineer & Administrator\nSystem & Cloud Administrator\nTeknisi Fiber Optik & Telekomunikasi\nIT Support Specialist\nCyber Security Junior Analyst',
  'Lab Cisco & Mikrotik Academy\nWorkshop Splicing Fiber Optik\nRack Server Praktikum & Simulasi Data Center\nPeralatan Jaringan Enterprise Terstandar Industri',
  'Ir. Hendra Wijaya, S.T.',
  108,
  '3 Tahun',
  '#0d9488',
  1
),
(
  'DKV',
  'Desain Komunikasi Visual',
  'desain-komunikasi-visual',
  'Mengasah kreativitas visual, branding, fotografi, dan produksi multimedia modern.',
  'Program Keahlian Desain Komunikasi Visual (DKV) mempersiapkan siswa menjadi kreator visual profesional yang menguasai desain grafis, identitas merek (branding), fotografi komersial, videografi, animasi 2D/3D, serta produksi konten kreatif untuk media cetak maupun digital.',
  'Desain Grafis, Tipografi & Branding Identity\nFotografi Produk, Studio Lighting & Olah Digital\nVideografi, Sinematografi & Video Editing\nMotion Graphic & Animasi 2D\nProduksi Konten Digital & Media Sosial Kreatif',
  'Graphic Designer & Brand Specialist\nVideo Editor & Motion Grapher\nCommercial Photographer\nSocial Media Creative Lead\nContent Creator & Creative Agency Staff',
  'Studio Fotografi & Videografi Green Screen\nLab Desain Berbasis iMac & Pen Tablet Wacom\nPeralatan Kamera Mirrorless & Lighting Studio\nUnit Produksi Percetakan & Digital Printing',
  'Rina Kusumawardani, S.Sn., M.Ds.',
  72,
  '3 Tahun',
  '#7c3aed',
  1
),
(
  'AKL',
  'Akuntansi dan Keuangan Lembaga',
  'akuntansi-dan-keuangan-lembaga',
  'Profesional pengelola keuangan, perpajakan, dan sistem akuntansi digital.',
  'Program Keahlian Akuntansi dan Keuangan Lembaga (AKL) mendidik siswa agar teliti, berintegritas, dan terampil dalam menyusun laporan keuangan perusahaan jasa, dagang, dan manufaktur, administrasi perpajakan, perbankan dasar, serta pengoperasian perangkat lunak akuntansi komputerisasi.',
  'Penyusunan Siklus Akuntansi Perusahaan Jasa, Dagang & Manufaktur\nKomputer Akuntansi (MYOB / Accurate & Spreadsheet Lanjut)\nAdministrasi Perpajakan (PPh, PPN & e-Faktur)\nAkuntansi Lembaga / Instansi Pemerintah\nLayanan Perbankan Syariah & Konvensional',
  'Staf Akuntansi & Finance\nTax Officer / Staf Perpajakan\nAuditor Junior\nTeller & Customer Service Perbankan\nAdministrator Keuangan Perusahaan & UMKM',
  'Lab Komputer Akuntansi & Perpajakan\nBank Mini Sekolah (Teaching Factory Perbankan)\nRuang Simulasi Kantor Keuangan\nAplikasi Akuntansi Terlisensi Industri',
  'Dra. Siti Rahmawati, M.Ak.',
  72,
  '3 Tahun',
  '#d97706',
  1
),
(
  'MPLB',
  'Manajemen Perkantoran dan Layanan Bisnis',
  'manajemen-perkantoran-dan-layanan-bisnis',
  'Membangun tenaga administrasi modern, sekretaris eksekutif, dan layanan bisnis digital.',
  'Program Keahlian Manajemen Perkantoran dan Layanan Bisnis (MPLB) melatih peserta didik menguasai tata kelola perkantoran modern berbasis digital, kearsipan elektronik, korespondensi bisnis bahasa Indonesia dan Inggris, layanan prima pelanggan, serta manajemen acara (event organizing).',
  'Otomatisasi Tata Kelola Perkantoran Digital\nKearsipan Elektronik & Manajemen Dokumen\nKorespondensi Bisnis & Komunikasi Profesional\nLayanan Prima (Customer Excellence) & Hubungan Masyarakat\nPengelolaan Rapat, Perjalanan Dinas & Event Management',
  'Sekretaris & Asisten Eksekutif\nStaf Administrasi Perkantoran (General Affairs)\nCustomer Relation Officer\nArsiparis Digital\nEvent & Operational Coordinator',
  'Lab Simulasi Perkantoran Modern\nRuang Rapat & Resepsionis Praktikum\nPerangkat Lunak Office & Arsip Digital\nTeaching Factory Layanan Bisnis Sekolah',
  'Nurul Hidayah, S.Pd., M.M.',
  72,
  '3 Tahun',
  '#e11d48',
  1
),
(
  'TKR',
  'Teknik Kendaraan Ringan',
  'teknik-kendaraan-ringan',
  'Teknisi otomotif kompeten di bidang mesin konvensional, injeksi, hingga kendaraan listrik.',
  'Program Keahlian Teknik Kendaraan Ringan (TKR) membekali siswa dengan penguasaan perawatan, diagnosa kerusakan, dan perbaikan sistem mesin, sasis, pemindah tenaga, serta kelistrikan otomotif modern termasuk teknologi EFI dan pengenalan sistem kendaraan listrik (EV).',
  'Perawatan & Overhaul Engine Kendaraan Ringan\nSistem Injeksi Elektronik (EFI) & Engine Scanner\nPerawatan Sasis, Sistem Rem ABS & Pemindah Tenaga\nKelistrikan Bodi, AC Mobil & Sistem Pengisian\nKeselamatan Kerja Bengkel (K3) & Pengenalan EV Dasar',
  'Teknisi Bengkel Resmi (Authorized Dealer)\nService Advisor Otomotif\nQuality Control Industri Manufaktur Otomotif\nMekanik Spesialis Kelistrikan & AC Mobil\nWirausaha Bengkel Otomotif Mandiri',
  'Bengkel Praktik Standar Industri Otomotif\nTwo-Post Car Lift & Spooring Balancing\nDiagnostic Engine Scanner Modern\nUnit Mobil Praktik Injeksi & Trainer Kelistrikan',
  'Ahmad Fauzi, S.T., Gr.',
  108,
  '3 Tahun',
  '#0284c7',
  1
);

-- ============================================================================
-- SEED DATA: ARTIKEL
-- ============================================================================
INSERT INTO `articles`
(`title`, `slug`, `category`, `excerpt`, `content`, `author_name`, `status`, `views`, `published_at`)
VALUES
(
  'SMK Bangun Nusa Bangsa Raih Juara 1 LKS Tingkat Provinsi Bidang Web Technologies',
  'smk-bnb-raih-juara-1-lks-provinsi-web-technologies',
  'Prestasi',
  'Siswa jurusan PPLG SMK Bangun Nusa Bangsa kembali mengharumkan nama sekolah dengan meraih medali emas pada ajang Lomba Kompetensi Siswa (LKS) tingkat provinsi.',
  'Prestasi membanggakan kembali ditorehkan oleh peserta didik SMK Bangun Nusa Bangsa. Pada ajang Lomba Kompetensi Siswa (LKS) SMK Tingkat Provinsi tahun ini, delegasi dari program keahlian Pengembangan Perangkat Lunak dan Gim (PPLG) berhasil menyabet Juara 1 pada mata lomba Web Technologies.\n\nSelama tiga hari kompetisi, peserta diuji kemampuannya dalam merancang antarmuka pengguna yang responsif, membangun backend API yang aman, serta mengoptimalkan performa basis data di bawah tekanan waktu yang ketat.\n\nKepala SMK Bangun Nusa Bangsa menyampaikan apresiasi setinggi-tingginya kepada siswa, guru pembimbing, serta mitra industri yang telah mendukung proses latihan intensif selama tiga bulan terakhir. Kemenangan ini sekaligus memastikan sekolah melaju ke tingkat nasional sebagai perwakilan provinsi.',
  'Tim Humas SMK BNB',
  'published',
  342,
  DATE_SUB(NOW(), INTERVAL 2 DAY)
),
(
  'Penandatanganan MoU Kelas Industri bersama 12 Perusahaan Teknologi & Otomotif',
  'mou-kelas-industri-12-perusahaan-teknologi-otomotif',
  'Kemitraan',
  'Memperkuat program Link and Match, SMK Bangun Nusa Bangsa resmi menjalin kerja sama kurikulum, magang, dan rekrutmen lulusan dengan 12 mitra industri terkemuka.',
  'Sebagai bagian dari komitmen mencetak lulusan yang langsung siap terjun ke dunia kerja, SMK Bangun Nusa Bangsa menyelenggarakan acara Penandatanganan Nota Kesepahaman (MoU) bersama 12 perusahaan mitra dari sektor teknologi informasi, perbankan, kreatif, dan otomotif.\n\nKerja sama ini mencakup penyelarasan kurikulum berbasis industri (sinkronisasi kurikulum), program guru tamu dari praktisi profesional, Praktik Kerja Lapangan (PKL) terstruktur selama 6 bulan, hingga penyaluran rekrutmen lulusan melalui Bursa Kerja Khusus (BKK) sekolah.\n\nDengan hadirnya kelas industri ini, siswa tidak hanya belajar teori di kelas, melainkan langsung mengerjakan proyek nyata sesuai standar operasional industri terkini.',
  'Humas & BKK SMK BNB',
  'published',
  218,
  DATE_SUB(NOW(), INTERVAL 6 DAY)
),
(
  'Workshop Persiapan Uji Kompetensi Keahlian (UKK) & Sertifikasi BNSP',
  'workshop-persiapan-ukk-dan-sertifikasi-bnsp',
  'Akademik',
  'Seluruh siswa kelas XII mengikuti pembekalan intensif menjelang Uji Kompetensi Keahlian bersama asesor eksternal bersertifikat BNSP.',
  'Menjelang pelaksanaan Uji Kompetensi Keahlian (UKK), SMK Bangun Nusa Bangsa mengadakan workshop pemantapan teknis bagi seluruh siswa kelas XII dari enam program keahlian.\n\nKegiatan ini bertujuan memastikan setiap peserta didik memahami standar penilaian industri, manajemen waktu saat praktik, serta penerapan prosedur Keselamatan dan Kesehatan Kerja (K3).\n\nLulusan yang dinyatakan kompeten akan memperoleh sertifikat kompetensi resmi yang diakui oleh industri nasional maupun internasional sebagai bekal kuat saat melamar pekerjaan maupun melanjutkan studi.',
  'Wakasek Kurikulum',
  'published',
  165,
  DATE_SUB(NOW(), INTERVAL 11 DAY)
),
(
  'Gelaran Karya & Expo Teaching Factory SMK Bangun Nusa Bangsa 2026',
  'gelaran-karya-expo-teaching-factory-2026',
  'Kegiatan',
  'Ratusan inovasi karya siswa mulai dari aplikasi digital, produk desain kreatif, hingga layanan servis kendaraan dipamerkan kepada masyarakat umum.',
  'Lapangan utama dan aula SMK Bangun Nusa Bangsa dipadati pengunjung dalam gelaran Expo Teaching Factory & Gelaran Karya Siswa tahunan. Acara ini menampilkan berbagai produk unggulan hasil karya siswa lintas jurusan.\n\nJurusan PPLG dan TJKT memamerkan sistem absensi pintar berbasis IoT dan aplikasi manajemen UMKM, sementara DKV membuka booth fotografi instan dan pameran desain kemasan. Tidak ketinggalan, jurusan TKR memberikan layanan cek emisi dan servis ringan gratis bagi warga sekitar, sedangkan AKL dan MPLB mengelola sistem transaksi dan pelayanan tamu secara profesional.\n\nKegiatan ini membuktikan bahwa pendidikan vokasi mampu melahirkan generasi muda yang inovatif, mandiri, dan berdaya saing tinggi.',
  'OSIS & Tim Dokumentasi',
  'published',
  289,
  DATE_SUB(NOW(), INTERVAL 18 DAY)
);

-- ============================================================================
-- SEED DATA: INFORMASI (PENGUMUMAN, AGENDA, PPDB, AKADEMIK)
-- ============================================================================
INSERT INTO `informations`
(`title`, `slug`, `type`, `summary`, `content`, `event_date`, `location`, `is_pinned`, `status`)
VALUES
(
  'Penerimaan Peserta Didik Baru (PPDB) Gelombang 1 Tahun Ajaran 2026/2027',
  'ppdb-gelombang-1-tahun-ajaran-2026-2027',
  'PPDB',
  'Pendaftaran siswa baru jalur prestasi dan reguler telah dibuka. Dapatkan bebas biaya gedung bagi pendaftar jalur prestasi akademik & non-akademik.',
  'SMK Bangun Nusa Bangsa resmi membuka Penerimaan Peserta Didik Baru (PPDB) Gelombang 1 untuk Tahun Ajaran 2026/2027.\n\nPersyaratan Umum:\n1. Lulusan SMP/MTs atau sederajat.\n2. Fotokopi rapor semester 1-5 yang dilegalisir.\n3. Fotokopi Kartu Keluarga dan Akta Kelahiran.\n4. Pas foto berwarna ukuran 3x4 (4 lembar).\n5. Mengisi formulir pendaftaran online atau langsung di sekretariat PPDB sekolah.\n\nJadwal Pelayanan:\nSenin - Sabtu pukul 08.00 - 15.00 WIB di Ruang Sekretariat PPDB Gedung A SMK Bangun Nusa Bangsa.',
  DATE_ADD(CURDATE(), INTERVAL 14 DAY),
  'Gedung A - Sekretariat PPDB SMK BNB',
  1,
  'active'
),
(
  'Jadwal Penilaian Akhir Semester (PAS) Berbasis Komputer',
  'jadwal-penilaian-akhir-semester-berbasis-komputer',
  'Akademik',
  'Pelaksanaan PAS untuk kelas X, XI, dan XII akan dilaksanakan menggunakan sistem CBT sekolah. Siswa wajib membawa kartu ujian.',
  'Diberitahukan kepada seluruh peserta didik kelas X, XI, dan XII bahwa Penilaian Akhir Semester (PAS) akan diselenggarakan secara serentak menggunakan sistem Computer Based Test (CBT) di laboratorium komputer sekolah.\n\nKetentuan Peserta:\n- Hadir 15 menit sebelum sesi ujian dimulai.\n- Memakai seragam sekolah lengkap dan rapi.\n- Membawa kartu peserta ujian yang telah disahkan wali kelas.\n- Menjaga ketertiban dan integritas selama ujian berlangsung.',
  DATE_ADD(CURDATE(), INTERVAL 7 DAY),
  'Lab Komputer 1 - 6 SMK BNB',
  1,
  'active'
),
(
  'Job Fair & Campus Hiring Bersama 20 Mitra Industri BKK',
  'job-fair-campus-hiring-20-mitra-industri-bkk',
  'Agenda',
  'Terbuka untuk alumni dan siswa tingkat akhir SMK Bangun Nusa Bangsa. Siapkan CV terbaik Anda untuk mengikuti wawancara langsung di tempat.',
  'Bursa Kerja Khusus (BKK) SMK Bangun Nusa Bangsa kembali menyelenggarakan Job Fair dan Rekrutmen Langsung (Campus Hiring) yang diikuti oleh 20 perusahaan manufaktur, teknologi informasi, ritel modern, dan perbankan.\n\nPara peserta diharapkan membawa berkas lamaran lengkap (CV terbaru, fotokopi ijazah/SKL, sertifikat PKL/kompetensi, dan KTP) serta mengenakan pakaian kerja rapi (kemeja putih, celana/rok hitam).',
  DATE_ADD(CURDATE(), INTERVAL 21 DAY),
  'Aula Utama SMK Bangun Nusa Bangsa',
  0,
  'active'
),
(
  'Pengambilan Laporan Hasil Belajar (Rapor) Semester Ganjil',
  'pengambilan-laporan-hasil-belajar-semester-ganjil',
  'Pengumuman',
  'Wali murid dimohon hadir sesuai jadwal sesi masing-masing jurusan untuk menerima laporan perkembangan belajar siswa.',
  'Dengan hormat, kami mengundang Bapak/Ibu Orang Tua/Wali Siswa kelas X, XI, dan XII untuk menghadiri kegiatan Pembagian Rapor dan konsultasi perkembangan belajar bersama Wali Kelas.\n\nSesi I (Kelas X): Pukul 08.00 - 10.00 WIB\nSesi II (Kelas XI): Pukul 10.15 - 12.00 WIB\nSesi III (Kelas XII): Pukul 13.00 - 15.00 WIB\n\nAtas perhatian dan kehadirannya kami ucapkan terima kasih.',
  DATE_ADD(CURDATE(), INTERVAL 10 DAY),
  'Ruang Kelas Masing-Masing',
  0,
  'active'
);

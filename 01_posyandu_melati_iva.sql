-- ============================================================================
-- DATABASE APLIKASI WEB : POSYANDU MELATI IVA
-- FILE                  : 01_posyandu_melati_iva.sql
-- TAHAP                 : TAHAP 6 - Pembuatan SQL Lengkap (DDL + Views + Seed)
-- DBMS                  : MySQL / MariaDB (XAMPP / phpMyAdmin)
-- ENGINE                : InnoDB
-- CHARSET / COLLATION   : utf8mb4 / utf8mb4_unicode_ci
-- ============================================================================
-- CATATAN PENTING:
-- 1. Cakupan peserta HANYA 5 kategori: Bayi, Balita, Ibu Hamil, Dewasa, Lansia.
--    Tidak ada kategori ibu menyusui dan tidak ada anak usia sekolah/remaja.
-- 2. Seluruh relasi Dewasa & Lansia disatukan berdasarkan frekuensi layanan
--    (bulanan, 6 bulanan, tahunan PPOK PUMA) untuk menghindari duplikasi tabel,
--    sementara kategori dibedakan melalui kunjungan.id_kategori_saat_kunjungan
--    serta disediakan SQL VIEW v_pemeriksaan_dewasa & v_pemeriksaan_lansia.
-- 3. Kolom JSON menggunakan LONGTEXT agar kompatibel di semua versi XAMPP
--    (baik MariaDB 10.4+ maupun MySQL 5.7/8.0).
-- 4. Tidak menggunakan akun/data pasien asli.
-- ============================================================================

-- ----------------------------------------------------------------------------
-- 1. MEMBUAT & MENGGUNAKAN DATABASE
-- ----------------------------------------------------------------------------
CREATE DATABASE IF NOT EXISTS `posyandu_melati_iva`
    DEFAULT CHARACTER SET utf8mb4
    DEFAULT COLLATE utf8mb4_unicode_ci;

USE `posyandu_melati_iva`;

-- ============================================================================
-- 2. TABEL MASTER & REFERENSI (TANPA FOREIGN KEY KE TABEL TRANSAKSI)
-- ============================================================================

-- 2.1 Tabel pengguna (autentikasi Admin & Kader Posyandu)
CREATE TABLE `pengguna` (
    `id_pengguna` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `username` VARCHAR(50) NOT NULL,
    `password_hash` VARCHAR(255) NOT NULL COMMENT 'Wajib hash bcrypt/Argon2, dilarang plain text',
    `nama_lengkap` VARCHAR(100) NOT NULL,
    `peran` ENUM('admin', 'kader') NOT NULL DEFAULT 'kader',
    `status_aktif` TINYINT(1) NOT NULL DEFAULT 1 COMMENT '1=aktif, 0=nonaktif',
    `last_login_at` DATETIME NULL,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    `deleted_at` DATETIME NULL COMMENT 'Soft delete',
    PRIMARY KEY (`id_pengguna`),
    UNIQUE KEY `uq_pengguna_username` (`username`),
    KEY `idx_pengguna_peran_aktif` (`peran`, `status_aktif`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='Akun login Admin dan Kader Posyandu Melati IVA';

-- 2.2 Tabel kategori_peserta (terbatas hanya 5 kategori resmi)
CREATE TABLE `kategori_peserta` (
    `id_kategori` TINYINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `kode_kategori` VARCHAR(20) NOT NULL,
    `nama_kategori` VARCHAR(30) NOT NULL,
    `usia_min_bulan` SMALLINT UNSIGNED NULL COMMENT 'Batas bawah acuan usia dalam bulan',
    `usia_max_bulan` SMALLINT UNSIGNED NULL COMMENT 'Batas atas acuan usia dalam bulan',
    `keterangan` TEXT NULL,
    PRIMARY KEY (`id_kategori`),
    UNIQUE KEY `uq_kategori_kode` (`kode_kategori`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='Referensi 5 kategori peserta: Bayi, Balita, Ibu Hamil, Dewasa, Lansia';

-- 2.3 Tabel jenis_imunisasi
CREATE TABLE `jenis_imunisasi` (
    `id_jenis_imunisasi` SMALLINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `kode_imunisasi` VARCHAR(20) NOT NULL,
    `nama_imunisasi` VARCHAR(100) NOT NULL,
    `usia_anjuran_bulan` SMALLINT UNSIGNED NULL,
    `keterangan` TEXT NULL,
    `status_aktif` TINYINT(1) NOT NULL DEFAULT 1,
    PRIMARY KEY (`id_jenis_imunisasi`),
    UNIQUE KEY `uq_imunisasi_kode` (`kode_imunisasi`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='Referensi jenis imunisasi bayi dan balita';

-- 2.4 Tabel jenis_penyakit (normalisasi checklist kartu dewasa & lansia)
CREATE TABLE `jenis_penyakit` (
    `id_jenis_penyakit` SMALLINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `kode_penyakit` VARCHAR(20) NOT NULL,
    `nama_penyakit` VARCHAR(100) NOT NULL,
    `keterangan` TEXT NULL,
    PRIMARY KEY (`id_jenis_penyakit`),
    UNIQUE KEY `uq_penyakit_kode` (`kode_penyakit`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='Referensi riwayat penyakit pribadi & keluarga (HT, DM, Stroke, Jantung, Asma)';

-- 2.5 Tabel jenis_kegiatan (9 kegiatan dari papan jadwal Posyandu Melati IV A)
CREATE TABLE `jenis_kegiatan` (
    `id_jenis_kegiatan` SMALLINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `kode_kegiatan` VARCHAR(30) NOT NULL,
    `nama_kegiatan` VARCHAR(100) NOT NULL,
    `deskripsi` TEXT NULL,
    `status_aktif` TINYINT(1) NOT NULL DEFAULT 1,
    PRIMARY KEY (`id_jenis_kegiatan`),
    UNIQUE KEY `uq_jenis_kegiatan_kode` (`kode_kegiatan`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='Referensi jenis kegiatan rutin Posyandu Melati IVA';

-- 2.6 Tabel kader (profil kader, terpisah dari akun login pengguna)
CREATE TABLE `kader` (
    `id_kader` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `id_pengguna` BIGINT UNSIGNED NULL COMMENT 'Relasi 1:0..1 ke akun login pengguna',
    `kode_kader` VARCHAR(20) NOT NULL,
    `nama_kader` VARCHAR(100) NOT NULL,
    `jenis_kelamin` ENUM('L', 'P') NULL,
    `no_hp` VARCHAR(20) NULL,
    `alamat` TEXT NULL,
    `jabatan` VARCHAR(50) NULL COMMENT 'Contoh: Ketua, Sekretaris, Kader Langkah 1-5',
    `tanggal_bergabung` DATE NULL,
    `status_aktif` TINYINT(1) NOT NULL DEFAULT 1,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    `deleted_at` DATETIME NULL COMMENT 'Soft delete',
    PRIMARY KEY (`id_kader`),
    UNIQUE KEY `uq_kader_kode` (`kode_kader`),
    UNIQUE KEY `uq_kader_pengguna` (`id_pengguna`),
    KEY `idx_kader_status` (`status_aktif`),
    CONSTRAINT `fk_kader_pengguna`
        FOREIGN KEY (`id_pengguna`) REFERENCES `pengguna` (`id_pengguna`)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='Data profil kader Posyandu Melati IVA';

-- ============================================================================
-- 3. TABEL MASTER PESERTA & RIWAYAT DASAR
-- ============================================================================

-- 3.1 Tabel peserta (data induk; NIK opsional & UNIQUE jika diisi)
CREATE TABLE `peserta` (
    `id_peserta` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `id_kategori_saat_ini` TINYINT UNSIGNED NOT NULL,
    `sync_id` CHAR(36) NOT NULL COMMENT 'UUID untuk sinkronisasi offline',
    `nomor_identitas_peserta` VARCHAR(30) NOT NULL COMMENT 'Contoh format: PM4-2026-0001',
    `nik` VARCHAR(16) NULL COMMENT 'Boleh NULL karena tidak semua peserta memiliki NIK',
    `nama_lengkap` VARCHAR(120) NOT NULL,
    `jenis_kelamin` ENUM('L', 'P') NOT NULL,
    `tempat_lahir` VARCHAR(80) NULL,
    `tanggal_lahir` DATE NOT NULL,
    `alamat` TEXT NULL,
    `no_telepon` VARCHAR(20) NULL,
    `dusun` VARCHAR(80) NULL,
    `rt` VARCHAR(5) NULL,
    `rw` VARCHAR(5) NULL,
    `desa_kelurahan` VARCHAR(80) NULL,
    `kecamatan` VARCHAR(80) NULL,
    `nama_orang_tua_wali` VARCHAR(120) NULL COMMENT 'Wajib/umum untuk bayi & balita (Nama Ayah/Ibu)',
    `berat_badan_lahir_gram` SMALLINT UNSIGNED NULL COMMENT 'Dari kartu bayi/balita',
    `panjang_badan_lahir_cm` DECIMAL(5,2) NULL COMMENT 'Dari kartu bayi/balita',
    `status_perkawinan` ENUM('menikah', 'tidak_menikah', 'cerai_hidup', 'cerai_mati') NULL COMMENT 'Dari kartu dewasa/lansia',
    `pekerjaan` VARCHAR(80) NULL COMMENT 'Dari kartu dewasa/lansia',
    `status_peserta` ENUM('aktif', 'pindah', 'meninggal', 'nonaktif') NOT NULL DEFAULT 'aktif',
    `status_sinkronisasi` ENUM('pending', 'synced', 'failed') NOT NULL DEFAULT 'synced',
    `created_by` BIGINT UNSIGNED NULL,
    `updated_by` BIGINT UNSIGNED NULL,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    `deleted_at` DATETIME NULL COMMENT 'Soft delete - riwayat tidak boleh hilang',
    PRIMARY KEY (`id_peserta`),
    UNIQUE KEY `uq_peserta_sync` (`sync_id`),
    UNIQUE KEY `uq_peserta_nomor_id` (`nomor_identitas_peserta`),
    UNIQUE KEY `uq_peserta_nik` (`nik`),
    KEY `idx_peserta_kategori` (`id_kategori_saat_ini`),
    KEY `idx_peserta_nama` (`nama_lengkap`),
    KEY `idx_peserta_rt_rw` (`rt`, `rw`),
    KEY `idx_peserta_status` (`status_peserta`),
    KEY `idx_peserta_sync_status` (`status_sinkronisasi`),
    CONSTRAINT `fk_peserta_kategori`
        FOREIGN KEY (`id_kategori_saat_ini`) REFERENCES `kategori_peserta` (`id_kategori`)
        ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT `fk_peserta_created_by`
        FOREIGN KEY (`created_by`) REFERENCES `pengguna` (`id_pengguna`)
        ON DELETE SET NULL ON UPDATE CASCADE,
    CONSTRAINT `fk_peserta_updated_by`
        FOREIGN KEY (`updated_by`) REFERENCES `pengguna` (`id_pengguna`)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='Data master peserta Posyandu Melati IVA';

-- 3.2 Tabel riwayat_penyakit_peserta (M:N peserta <-> jenis_penyakit)
CREATE TABLE `riwayat_penyakit_peserta` (
    `id_riwayat_penyakit` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `id_peserta` BIGINT UNSIGNED NOT NULL,
    `id_jenis_penyakit` SMALLINT UNSIGNED NOT NULL,
    `sumber_riwayat` ENUM('pribadi', 'keluarga') NOT NULL,
    `keterangan` VARCHAR(255) NULL,
    `tanggal_dicatat` DATE NOT NULL,
    `created_by` BIGINT UNSIGNED NULL,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id_riwayat_penyakit`),
    UNIQUE KEY `uq_riw_penyakit_peserta` (`id_peserta`, `id_jenis_penyakit`, `sumber_riwayat`),
    KEY `idx_riw_penyakit_jenis` (`id_jenis_penyakit`),
    CONSTRAINT `fk_riw_penyakit_peserta`
        FOREIGN KEY (`id_peserta`) REFERENCES `peserta` (`id_peserta`)
        ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT `fk_riw_penyakit_jenis`
        FOREIGN KEY (`id_jenis_penyakit`) REFERENCES `jenis_penyakit` (`id_jenis_penyakit`)
        ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT `fk_riw_penyakit_created_by`
        FOREIGN KEY (`created_by`) REFERENCES `pengguna` (`id_pengguna`)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='Riwayat penyakit pribadi & keluarga peserta (normalisasi checklist kartu)';

-- 3.3 Tabel riwayat_kehamilan (1 ibu bisa memiliki banyak episode kehamilan)
CREATE TABLE `riwayat_kehamilan` (
    `id_kehamilan` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `sync_id` CHAR(36) NOT NULL,
    `id_peserta` BIGINT UNSIGNED NOT NULL,
    `kehamilan_ke` TINYINT UNSIGNED NOT NULL,
    `gravida` TINYINT UNSIGNED NULL COMMENT 'Opsional - konfirmasi kartu ibu hamil',
    `partus` TINYINT UNSIGNED NULL COMMENT 'Opsional - konfirmasi kartu ibu hamil',
    `abortus` TINYINT UNSIGNED NULL COMMENT 'Opsional - konfirmasi kartu ibu hamil',
    `hpht` DATE NULL COMMENT 'Hari Pertama Haid Terakhir',
    `hpl` DATE NULL COMMENT 'Hari Perkiraan Lahir',
    `tinggi_badan_awal_cm` DECIMAL(5,2) NULL,
    `status_kehamilan` ENUM('berjalan', 'melahirkan', 'keguguran', 'pindah') NOT NULL DEFAULT 'berjalan',
    `tanggal_selesai` DATE NULL,
    `catatan_riwayat` TEXT NULL,
    `status_sinkronisasi` ENUM('pending', 'synced', 'failed') NOT NULL DEFAULT 'synced',
    `created_by` BIGINT UNSIGNED NULL,
    `updated_by` BIGINT UNSIGNED NULL,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    `deleted_at` DATETIME NULL,
    PRIMARY KEY (`id_kehamilan`),
    UNIQUE KEY `uq_kehamilan_sync` (`sync_id`),
    UNIQUE KEY `uq_kehamilan_urutan` (`id_peserta`, `kehamilan_ke`),
    KEY `idx_kehamilan_status` (`status_kehamilan`),
    CONSTRAINT `fk_kehamilan_peserta`
        FOREIGN KEY (`id_peserta`) REFERENCES `peserta` (`id_peserta`)
        ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT `fk_kehamilan_created_by`
        FOREIGN KEY (`created_by`) REFERENCES `pengguna` (`id_pengguna`)
        ON DELETE SET NULL ON UPDATE CASCADE,
    CONSTRAINT `fk_kehamilan_updated_by`
        FOREIGN KEY (`updated_by`) REFERENCES `pengguna` (`id_pengguna`)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='Episode riwayat kehamilan peserta ibu hamil';

-- ============================================================================
-- 4. TABEL ADMINISTRASI KEGIATAN POSYANDU
-- ============================================================================

-- 4.1 Tabel jadwal_kegiatan (jadwal bulanan Posyandu)
CREATE TABLE `jadwal_kegiatan` (
    `id_jadwal` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `sync_id` CHAR(36) NOT NULL,
    `tahun` YEAR NOT NULL,
    `bulan` TINYINT UNSIGNED NOT NULL COMMENT '1 s.d. 12',
    `nama_acara` VARCHAR(120) NOT NULL,
    `tanggal_kegiatan` DATE NOT NULL,
    `waktu_mulai` TIME NULL,
    `waktu_selesai` TIME NULL,
    `lokasi` VARCHAR(120) NULL,
    `status_pelaksanaan` ENUM('terjadwal', 'berlangsung', 'selesai', 'dibatalkan') NOT NULL DEFAULT 'terjadwal',
    `catatan_kegiatan` TEXT NULL,
    `status_sinkronisasi` ENUM('pending', 'synced', 'failed') NOT NULL DEFAULT 'synced',
    `created_by` BIGINT UNSIGNED NULL,
    `updated_by` BIGINT UNSIGNED NULL,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    `deleted_at` DATETIME NULL,
    PRIMARY KEY (`id_jadwal`),
    UNIQUE KEY `uq_jadwal_sync` (`sync_id`),
    KEY `idx_jadwal_periode` (`tahun`, `bulan`),
    KEY `idx_jadwal_tanggal` (`tanggal_kegiatan`),
    CONSTRAINT `fk_jadwal_created_by`
        FOREIGN KEY (`created_by`) REFERENCES `pengguna` (`id_pengguna`)
        ON DELETE SET NULL ON UPDATE CASCADE,
    CONSTRAINT `fk_jadwal_updated_by`
        FOREIGN KEY (`updated_by`) REFERENCES `pengguna` (`id_pengguna`)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='Jadwal kegiatan bulanan Posyandu Melati IVA';

-- 4.2 Tabel detail_kegiatan (M:N jadwal_kegiatan <-> jenis_kegiatan)
CREATE TABLE `detail_kegiatan` (
    `id_detail_kegiatan` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `id_jadwal` BIGINT UNSIGNED NOT NULL,
    `id_jenis_kegiatan` SMALLINT UNSIGNED NOT NULL,
    `status_terlaksana` TINYINT(1) NOT NULL DEFAULT 0 COMMENT '1=terlaksana, 0=belum',
    `jumlah_sasaran` SMALLINT UNSIGNED NULL,
    `catatan_pelaksanaan` TEXT NULL,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id_detail_kegiatan`),
    UNIQUE KEY `uq_detail_jadwal_jenis` (`id_jadwal`, `id_jenis_kegiatan`),
    KEY `idx_detail_jenis` (`id_jenis_kegiatan`),
    CONSTRAINT `fk_detail_jadwal`
        FOREIGN KEY (`id_jadwal`) REFERENCES `jadwal_kegiatan` (`id_jadwal`)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_detail_jenis_kegiatan`
        FOREIGN KEY (`id_jenis_kegiatan`) REFERENCES `jenis_kegiatan` (`id_jenis_kegiatan`)
        ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='Rincian jenis kegiatan pada setiap jadwal Posyandu';

-- 4.3 Tabel kehadiran_peserta (M:N jadwal_kegiatan <-> peserta)
CREATE TABLE `kehadiran_peserta` (
    `id_kehadiran_peserta` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `sync_id` CHAR(36) NOT NULL,
    `id_jadwal` BIGINT UNSIGNED NOT NULL,
    `id_peserta` BIGINT UNSIGNED NOT NULL,
    `status_hadir` ENUM('hadir', 'izin', 'sakit', 'tidak_hadir') NOT NULL DEFAULT 'hadir',
    `waktu_hadir` DATETIME NULL,
    `tanda_tangan` TINYINT(1) NOT NULL DEFAULT 0 COMMENT '1=sudah ttd, 0=belum',
    `keterangan` VARCHAR(255) NULL,
    `status_sinkronisasi` ENUM('pending', 'synced', 'failed') NOT NULL DEFAULT 'synced',
    `created_by` BIGINT UNSIGNED NULL,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id_kehadiran_peserta`),
    UNIQUE KEY `uq_hadir_peserta_sync` (`sync_id`),
    UNIQUE KEY `uq_hadir_peserta_unik` (`id_jadwal`, `id_peserta`),
    KEY `idx_hadir_peserta_peserta` (`id_peserta`),
    CONSTRAINT `fk_hadir_peserta_jadwal`
        FOREIGN KEY (`id_jadwal`) REFERENCES `jadwal_kegiatan` (`id_jadwal`)
        ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT `fk_hadir_peserta_peserta`
        FOREIGN KEY (`id_peserta`) REFERENCES `peserta` (`id_peserta`)
        ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT `fk_hadir_peserta_created_by`
        FOREIGN KEY (`created_by`) REFERENCES `pengguna` (`id_pengguna`)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='Daftar hadir peserta pada setiap kegiatan Posyandu';

-- 4.4 Tabel kehadiran_kader (M:N jadwal_kegiatan <-> kader)
CREATE TABLE `kehadiran_kader` (
    `id_kehadiran_kader` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `sync_id` CHAR(36) NOT NULL,
    `id_jadwal` BIGINT UNSIGNED NOT NULL,
    `id_kader` BIGINT UNSIGNED NOT NULL,
    `status_hadir` ENUM('hadir', 'izin', 'sakit', 'tidak_hadir') NOT NULL DEFAULT 'hadir',
    `tugas_meja` VARCHAR(50) NULL COMMENT 'Contoh: Langkah 1, Langkah 2, dst.',
    `keterangan` VARCHAR(255) NULL,
    `status_sinkronisasi` ENUM('pending', 'synced', 'failed') NOT NULL DEFAULT 'synced',
    `created_by` BIGINT UNSIGNED NULL,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id_kehadiran_kader`),
    UNIQUE KEY `uq_hadir_kader_sync` (`sync_id`),
    UNIQUE KEY `uq_hadir_kader_unik` (`id_jadwal`, `id_kader`),
    KEY `idx_hadir_kader_kader` (`id_kader`),
    CONSTRAINT `fk_hadir_kader_jadwal`
        FOREIGN KEY (`id_jadwal`) REFERENCES `jadwal_kegiatan` (`id_jadwal`)
        ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT `fk_hadir_kader_kader`
        FOREIGN KEY (`id_kader`) REFERENCES `kader` (`id_kader`)
        ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT `fk_hadir_kader_created_by`
        FOREIGN KEY (`created_by`) REFERENCES `pengguna` (`id_pengguna`)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='Daftar hadir dan penugasan kader pada setiap kegiatan Posyandu';

-- ============================================================================
-- 5. TABEL TRANSAKSI KUNJUNGAN & PEMERIKSAAN
-- ============================================================================

-- 5.1 Tabel kunjungan (induk seluruh pemeriksaan per tanggal kunjungan)
CREATE TABLE `kunjungan` (
    `id_kunjungan` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `sync_id` CHAR(36) NOT NULL,
    `id_peserta` BIGINT UNSIGNED NOT NULL,
    `id_kategori_saat_kunjungan` TINYINT UNSIGNED NOT NULL COMMENT 'Mengunci kategori peserta saat tanggal kunjungan',
    `id_jadwal` BIGINT UNSIGNED NULL COMMENT 'NULL jika kunjungan rumah / di luar hari buka Posyandu',
    `id_kader_pencatat` BIGINT UNSIGNED NULL,
    `tanggal_kunjungan` DATE NOT NULL,
    `tempat_layanan` ENUM('posyandu', 'kunjungan_rumah', 'lainnya') NOT NULL DEFAULT 'posyandu',
    `umur_bulan_saat_kunjungan` SMALLINT UNSIGNED NULL COMMENT 'Snapshot umur (bulan) untuk arsip medis',
    `umur_tahun_saat_kunjungan` TINYINT UNSIGNED NULL COMMENT 'Snapshot umur (tahun) untuk arsip medis',
    `keluhan_umum` TEXT NULL,
    `catatan_kunjungan` TEXT NULL,
    `status_sinkronisasi` ENUM('pending', 'synced', 'failed') NOT NULL DEFAULT 'synced',
    `created_by` BIGINT UNSIGNED NULL,
    `updated_by` BIGINT UNSIGNED NULL,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    `deleted_at` DATETIME NULL,
    PRIMARY KEY (`id_kunjungan`),
    UNIQUE KEY `uq_kunjungan_sync` (`sync_id`),
    KEY `idx_kunjungan_peserta_tgl` (`id_peserta`, `tanggal_kunjungan`),
    KEY `idx_kunjungan_kategori_tgl` (`id_kategori_saat_kunjungan`, `tanggal_kunjungan`),
    KEY `idx_kunjungan_jadwal` (`id_jadwal`),
    KEY `idx_kunjungan_tanggal` (`tanggal_kunjungan`),
    KEY `idx_kunjungan_sync_status` (`status_sinkronisasi`),
    CONSTRAINT `fk_kunjungan_peserta`
        FOREIGN KEY (`id_peserta`) REFERENCES `peserta` (`id_peserta`)
        ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT `fk_kunjungan_kategori`
        FOREIGN KEY (`id_kategori_saat_kunjungan`) REFERENCES `kategori_peserta` (`id_kategori`)
        ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT `fk_kunjungan_jadwal`
        FOREIGN KEY (`id_jadwal`) REFERENCES `jadwal_kegiatan` (`id_jadwal`)
        ON DELETE SET NULL ON UPDATE CASCADE,
    CONSTRAINT `fk_kunjungan_kader`
        FOREIGN KEY (`id_kader_pencatat`) REFERENCES `kader` (`id_kader`)
        ON DELETE SET NULL ON UPDATE CASCADE,
    CONSTRAINT `fk_kunjungan_created_by`
        FOREIGN KEY (`created_by`) REFERENCES `pengguna` (`id_pengguna`)
        ON DELETE SET NULL ON UPDATE CASCADE,
    CONSTRAINT `fk_kunjungan_updated_by`
        FOREIGN KEY (`updated_by`) REFERENCES `pengguna` (`id_pengguna`)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='Transaksi induk kunjungan pemeriksaan peserta';

-- 5.2 Tabel pemeriksaan_bayi_balita (1:0..1 dengan kunjungan; mencakup 26 kolom kartu)
CREATE TABLE `pemeriksaan_bayi_balita` (
    `id_pemeriksaan_balita` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `sync_id` CHAR(36) NOT NULL,
    `id_kunjungan` BIGINT UNSIGNED NOT NULL,
    `berat_badan_kg` DECIMAL(5,2) NULL,
    `panjang_tinggi_badan_cm` DECIMAL(5,2) NULL,
    `cara_ukur_tb` ENUM('telentang', 'berdiri') NULL,
    `lingkar_kepala_cm` DECIMAL(5,2) NULL,
    `lila_cm` DECIMAL(5,2) NULL,
    `status_pertumbuhan_bb` ENUM('naik', 'tidak_naik', 'bb_tetap', 'bb_turun', 'tidak_adekuat', 'bgm', 'bb_lebih_oranye', 'baru') NULL,
    `status_bb_u` ENUM('gizi_buruk', 'gizi_kurang', 'gizi_baik', 'berisiko_gizi_lebih', 'gizi_lebih', 'obesitas') NULL,
    `status_pb_tb_u` ENUM('sangat_pendek', 'pendek', 'normal', 'tinggi') NULL,
    `status_bb_pb_tb` ENUM('gizi_buruk', 'gizi_kurang', 'gizi_baik', 'berisiko_gizi_lebih', 'gizi_lebih', 'obesitas') NULL,
    `status_imt_u_5_6_thn` ENUM('gizi_buruk', 'gizi_kurang', 'gizi_baik', 'berisiko_gizi_lebih', 'gizi_lebih', 'obesitas') NULL COMMENT 'Dari kolom 9 kartu bayi/balita',
    `status_lingkar_kepala` ENUM('kurang_dari_normal', 'normal', 'melebihi_normal') NULL,
    `status_lila` ENUM('hijau', 'merah') NULL,
    `hasil_perkembangan` ENUM('lengkap', 'tidak_lengkap') NULL COMMENT 'Checklist perkembangan hijau/kuning',
    `catatan_pemantauan_pertumbuhan` TEXT NULL,
    `asi_eksklusif` ENUM('ya', 'tidak') NULL,
    `mp_asi_sesuai` ENUM('ya', 'tidak') NULL,
    `keterangan_mp_asi` VARCHAR(255) NULL,
    `tbc_batuk_terus_menerus` TINYINT(1) NULL,
    `tbc_demam_2_minggu` TINYINT(1) NULL,
    `tbc_bb_tidak_naik_turun` TINYINT(1) NULL,
    `tbc_kontak_erat` TINYINT(1) NULL,
    `indikasi_rujuk_tbc` TINYINT(1) NOT NULL DEFAULT 0 COMMENT '1 jika >=2 gejala TBC bernilai Ya',
    `pemberian_obat_cacing` TINYINT(1) NULL,
    `patuh_mt_pangan_lokal` ENUM('ya', 'tidak') NULL,
    `porsi_mt_pangan_lokal` VARCHAR(100) NULL,
    `gejala_sakit` TINYINT(1) NULL,
    `keterangan_gejala_sakit` TEXT NULL,
    `keluhan` TEXT NULL,
    `status_sinkronisasi` ENUM('pending', 'synced', 'failed') NOT NULL DEFAULT 'synced',
    `created_by` BIGINT UNSIGNED NULL,
    `updated_by` BIGINT UNSIGNED NULL,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    `deleted_at` DATETIME NULL,
    PRIMARY KEY (`id_pemeriksaan_balita`),
    UNIQUE KEY `uq_periksa_balita_sync` (`sync_id`),
    UNIQUE KEY `uq_periksa_balita_kunjungan` (`id_kunjungan`),
    KEY `idx_periksa_balita_gizi` (`status_bb_pb_tb`),
    KEY `idx_periksa_balita_tbc` (`indikasi_rujuk_tbc`),
    CONSTRAINT `fk_periksa_balita_kunjungan`
        FOREIGN KEY (`id_kunjungan`) REFERENCES `kunjungan` (`id_kunjungan`)
        ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT `fk_periksa_balita_created_by`
        FOREIGN KEY (`created_by`) REFERENCES `pengguna` (`id_pengguna`)
        ON DELETE SET NULL ON UPDATE CASCADE,
    CONSTRAINT `fk_periksa_balita_updated_by`
        FOREIGN KEY (`updated_by`) REFERENCES `pengguna` (`id_pengguna`)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='Hasil pemeriksaan rutin bayi dan balita (mengacu 26 kolom kartu bantu)';

-- 5.3 Tabel pemeriksaan_ibu_hamil (1:0..1 dengan kunjungan; N:1 ke riwayat_kehamilan)
CREATE TABLE `pemeriksaan_ibu_hamil` (
    `id_pemeriksaan_bumil` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `sync_id` CHAR(36) NOT NULL,
    `id_kunjungan` BIGINT UNSIGNED NOT NULL,
    `id_kehamilan` BIGINT UNSIGNED NOT NULL,
    `usia_kehamilan_minggu` TINYINT UNSIGNED NULL,
    `berat_badan_kg` DECIMAL(5,2) NULL,
    `tinggi_badan_cm` DECIMAL(5,2) NULL,
    `tekanan_darah_sistolik` SMALLINT UNSIGNED NULL,
    `tekanan_darah_diastolik` SMALLINT UNSIGNED NULL,
    `lila_cm` DECIMAL(5,2) NULL,
    `hasil_pemeriksaan_kehamilan` TEXT NULL,
    `keluhan_kehamilan` TEXT NULL,
    `konsumsi_ttd` ENUM('ya', 'tidak') NULL COMMENT 'Tablet Tambah Darah',
    `jumlah_ttd_diberikan` TINYINT UNSIGNED NULL,
    `status_risiko_kehamilan` ENUM('normal', 'kek', 'anemia', 'risiko_tinggi', 'perlu_evaluasi') NULL,
    `keterangan_risiko` TEXT NULL,
    `status_sinkronisasi` ENUM('pending', 'synced', 'failed') NOT NULL DEFAULT 'synced',
    `created_by` BIGINT UNSIGNED NULL,
    `updated_by` BIGINT UNSIGNED NULL,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    `deleted_at` DATETIME NULL,
    PRIMARY KEY (`id_pemeriksaan_bumil`),
    UNIQUE KEY `uq_periksa_bumil_sync` (`sync_id`),
    UNIQUE KEY `uq_periksa_bumil_kunjungan` (`id_kunjungan`),
    KEY `idx_periksa_bumil_kehamilan` (`id_kehamilan`),
    KEY `idx_periksa_bumil_risiko` (`status_risiko_kehamilan`),
    CONSTRAINT `fk_periksa_bumil_kunjungan`
        FOREIGN KEY (`id_kunjungan`) REFERENCES `kunjungan` (`id_kunjungan`)
        ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT `fk_periksa_bumil_kehamilan`
        FOREIGN KEY (`id_kehamilan`) REFERENCES `riwayat_kehamilan` (`id_kehamilan`)
        ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT `fk_periksa_bumil_created_by`
        FOREIGN KEY (`created_by`) REFERENCES `pengguna` (`id_pengguna`)
        ON DELETE SET NULL ON UPDATE CASCADE,
    CONSTRAINT `fk_periksa_bumil_updated_by`
        FOREIGN KEY (`updated_by`) REFERENCES `pengguna` (`id_pengguna`)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='Hasil pemeriksaan berkala ibu hamil terhubung ke riwayat kehamilan';

-- 5.4 Tabel pemeriksaan_dewasa_lansia (Bagian A: Pemeriksaan Rutin Bulanan)
CREATE TABLE `pemeriksaan_dewasa_lansia` (
    `id_pemeriksaan_dl` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `sync_id` CHAR(36) NOT NULL,
    `id_kunjungan` BIGINT UNSIGNED NOT NULL,
    `berat_badan_kg` DECIMAL(5,2) NULL,
    `tinggi_badan_cm` DECIMAL(5,2) NULL,
    `imt` DECIMAL(5,2) NULL COMMENT 'Indeks Massa Tubuh (kg/m2)',
    `status_imt` ENUM('normal', 'risiko_kurus', 'risiko_lebih') NULL COMMENT 'Normal 18.5-24.9',
    `lingkar_perut_cm` DECIMAL(5,2) NULL,
    `lila_cm` DECIMAL(5,2) NULL,
    `tekanan_darah_sistolik` SMALLINT UNSIGNED NULL,
    `tekanan_darah_diastolik` SMALLINT UNSIGNED NULL,
    `status_tekanan_darah` ENUM('normal', 'risiko') NULL COMMENT 'Normal <130/85, Risiko >=130/85',
    `kadar_gula_darah_mg_dl` DECIMAL(6,2) NULL COMMENT 'Diisi jika diperiksa nakes',
    `status_gula_darah` ENUM('normal', 'risiko', 'tidak_diperiksa') NULL,
    `tbc_batuk_terus_menerus` TINYINT(1) NULL,
    `tbc_demam_2_minggu` TINYINT(1) NULL,
    `tbc_bb_tetap_turun` TINYINT(1) NULL,
    `tbc_kontak_erat` TINYINT(1) NULL,
    `status_skrining_tbc` ENUM('normal', 'risiko', 'tidak_diperiksa') NULL COMMENT 'Risiko jika >=1 gejala Ya',
    `menggunakan_alat_kontrasepsi` ENUM('ya', 'tidak', 'tidak_relevan') NULL COMMENT 'Dipisah dari logika TBC',
    `risiko_merokok` TINYINT(1) NULL,
    `risiko_tinggi_gula` TINYINT(1) NULL,
    `risiko_tinggi_garam` TINYINT(1) NULL,
    `risiko_tinggi_lemak` TINYINT(1) NULL,
    `risiko_kesehatan_lansia` TEXT NULL COMMENT 'Catatan tambahan risiko khusus lansia',
    `keluhan` TEXT NULL,
    `status_sinkronisasi` ENUM('pending', 'synced', 'failed') NOT NULL DEFAULT 'synced',
    `created_by` BIGINT UNSIGNED NULL,
    `updated_by` BIGINT UNSIGNED NULL,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    `deleted_at` DATETIME NULL,
    PRIMARY KEY (`id_pemeriksaan_dl`),
    UNIQUE KEY `uq_periksa_dl_sync` (`sync_id`),
    UNIQUE KEY `uq_periksa_dl_kunjungan` (`id_kunjungan`),
    KEY `idx_periksa_dl_td` (`status_tekanan_darah`),
    KEY `idx_periksa_dl_tbc` (`status_skrining_tbc`),
    CONSTRAINT `fk_periksa_dl_kunjungan`
        FOREIGN KEY (`id_kunjungan`) REFERENCES `kunjungan` (`id_kunjungan`)
        ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT `fk_periksa_dl_created_by`
        FOREIGN KEY (`created_by`) REFERENCES `pengguna` (`id_pengguna`)
        ON DELETE SET NULL ON UPDATE CASCADE,
    CONSTRAINT `fk_periksa_dl_updated_by`
        FOREIGN KEY (`updated_by`) REFERENCES `pengguna` (`id_pengguna`)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='Bagian A - Pemeriksaan rutin bulanan Dewasa dan Lansia (tanpa duplikasi tabel)';

-- 5.5 Tabel pemeriksaan_indera (Bagian B: Pemeriksaan 6 Bulan Sekali)
CREATE TABLE `pemeriksaan_indera` (
    `id_pemeriksaan_indera` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `sync_id` CHAR(36) NOT NULL,
    `id_kunjungan` BIGINT UNSIGNED NOT NULL,
    `penglihatan_mata_kanan` ENUM('normal', 'gangguan', 'tidak_diperiksa') NULL COMMENT 'Tes Hitung Jari',
    `penglihatan_mata_kiri` ENUM('normal', 'gangguan', 'tidak_diperiksa') NULL COMMENT 'Tes Hitung Jari',
    `pendengaran_telinga_kanan` ENUM('normal', 'gangguan', 'tidak_diperiksa') NULL COMMENT 'Tes Berbisik',
    `pendengaran_telinga_kiri` ENUM('normal', 'gangguan', 'tidak_diperiksa') NULL COMMENT 'Tes Berbisik',
    `catatan_indera` TEXT NULL,
    `status_sinkronisasi` ENUM('pending', 'synced', 'failed') NOT NULL DEFAULT 'synced',
    `created_by` BIGINT UNSIGNED NULL,
    `updated_by` BIGINT UNSIGNED NULL,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    `deleted_at` DATETIME NULL,
    PRIMARY KEY (`id_pemeriksaan_indera`),
    UNIQUE KEY `uq_indera_sync` (`sync_id`),
    UNIQUE KEY `uq_indera_kunjungan` (`id_kunjungan`),
    CONSTRAINT `fk_indera_kunjungan`
        FOREIGN KEY (`id_kunjungan`) REFERENCES `kunjungan` (`id_kunjungan`)
        ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT `fk_indera_created_by`
        FOREIGN KEY (`created_by`) REFERENCES `pengguna` (`id_pengguna`)
        ON DELETE SET NULL ON UPDATE CASCADE,
    CONSTRAINT `fk_indera_updated_by`
        FOREIGN KEY (`updated_by`) REFERENCES `pengguna` (`id_pengguna`)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='Bagian B - Pemeriksaan 6 bulanan (penglihatan & pendengaran) Dewasa dan Lansia';

-- 5.6 Tabel skrining_ppok_puma (Bagian C: Pemeriksaan Tahunan usia >= 40 tahun)
CREATE TABLE `skrining_ppok_puma` (
    `id_skrining_puma` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `sync_id` CHAR(36) NOT NULL,
    `id_kunjungan` BIGINT UNSIGNED NOT NULL,
    `jenis_kelamin_saat_skrining` ENUM('L', 'P') NOT NULL,
    `skor_jenis_kelamin` TINYINT UNSIGNED NOT NULL COMMENT 'Pr=0, Lk=1',
    `usia_saat_skrining` TINYINT UNSIGNED NOT NULL COMMENT 'Khusus usia >= 40 tahun',
    `skor_usia` TINYINT UNSIGNED NOT NULL COMMENT '40-49=0, 50-59=1, >=60=2',
    `riwayat_merokok` ENUM('tidak', 'kurang_20_bks_th', '20_30_bks_th', 'lebih_30_bks_th') NOT NULL,
    `jumlah_rokok_per_hari` TINYINT UNSIGNED NULL COMMENT 'Diisi jika merokok',
    `skor_merokok` TINYINT UNSIGNED NOT NULL COMMENT 'Tidak/<20=0, 20-30=1, >30=2',
    `napas_pendek_jalan_cepat` TINYINT(1) NOT NULL,
    `dahak_tanpa_flu` TINYINT(1) NOT NULL,
    `batuk_tanpa_flu` TINYINT(1) NOT NULL,
    `pernah_spirometri_peakflow` TINYINT(1) NOT NULL,
    `riwayat_penyakit_terkait` TEXT NULL,
    `total_skor_puma` TINYINT UNSIGNED NOT NULL,
    `kategori_risiko_puma` ENUM('rendah', 'tinggi') NOT NULL COMMENT 'Sesuai pedoman PUMA (konfirmasi nakes)',
    `catatan` TEXT NULL,
    `status_sinkronisasi` ENUM('pending', 'synced', 'failed') NOT NULL DEFAULT 'synced',
    `created_by` BIGINT UNSIGNED NULL,
    `updated_by` BIGINT UNSIGNED NULL,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    `deleted_at` DATETIME NULL,
    PRIMARY KEY (`id_skrining_puma`),
    UNIQUE KEY `uq_puma_sync` (`sync_id`),
    UNIQUE KEY `uq_puma_kunjungan` (`id_kunjungan`),
    KEY `idx_puma_risiko` (`kategori_risiko_puma`),
    CONSTRAINT `fk_puma_kunjungan`
        FOREIGN KEY (`id_kunjungan`) REFERENCES `kunjungan` (`id_kunjungan`)
        ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT `fk_puma_created_by`
        FOREIGN KEY (`created_by`) REFERENCES `pengguna` (`id_pengguna`)
        ON DELETE SET NULL ON UPDATE CASCADE,
    CONSTRAINT `fk_puma_updated_by`
        FOREIGN KEY (`updated_by`) REFERENCES `pengguna` (`id_pengguna`)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='Bagian C - Skrining tahunan PPOK PUMA khusus usia >= 40 tahun';

-- ============================================================================
-- 6. TABEL PELAYANAN TAMBAHAN & TINDAK LANJUT
-- ============================================================================

-- 6.1 Tabel riwayat_imunisasi (1 kunjungan bisa menerima >1 jenis imunisasi)
CREATE TABLE `riwayat_imunisasi` (
    `id_riwayat_imunisasi` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `sync_id` CHAR(36) NOT NULL,
    `id_kunjungan` BIGINT UNSIGNED NOT NULL,
    `id_jenis_imunisasi` SMALLINT UNSIGNED NOT NULL,
    `tanggal_imunisasi` DATE NOT NULL,
    `status_kelengkapan` ENUM('diberikan', 'lengkap', 'belum_lengkap') NOT NULL DEFAULT 'diberikan',
    `nama_petugas` VARCHAR(100) NULL,
    `catatan` TEXT NULL,
    `status_sinkronisasi` ENUM('pending', 'synced', 'failed') NOT NULL DEFAULT 'synced',
    `created_by` BIGINT UNSIGNED NULL,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id_riwayat_imunisasi`),
    UNIQUE KEY `uq_riw_imunisasi_sync` (`sync_id`),
    UNIQUE KEY `uq_riw_imunisasi_unik` (`id_kunjungan`, `id_jenis_imunisasi`),
    KEY `idx_riw_imunisasi_jenis` (`id_jenis_imunisasi`),
    CONSTRAINT `fk_riw_imunisasi_kunjungan`
        FOREIGN KEY (`id_kunjungan`) REFERENCES `kunjungan` (`id_kunjungan`)
        ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT `fk_riw_imunisasi_jenis`
        FOREIGN KEY (`id_jenis_imunisasi`) REFERENCES `jenis_imunisasi` (`id_jenis_imunisasi`)
        ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT `fk_riw_imunisasi_created_by`
        FOREIGN KEY (`created_by`) REFERENCES `pengguna` (`id_pengguna`)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='Riwayat imunisasi peserta per kunjungan';

-- 6.2 Tabel pemberian_vitamin
CREATE TABLE `pemberian_vitamin` (
    `id_pemberian_vitamin` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `sync_id` CHAR(36) NOT NULL,
    `id_kunjungan` BIGINT UNSIGNED NOT NULL,
    `jenis_vitamin` ENUM('vitamin_a_biru', 'vitamin_a_merah', 'lainnya') NOT NULL,
    `dosis` VARCHAR(50) NULL,
    `tanggal_pemberian` DATE NOT NULL,
    `catatan` TEXT NULL,
    `status_sinkronisasi` ENUM('pending', 'synced', 'failed') NOT NULL DEFAULT 'synced',
    `created_by` BIGINT UNSIGNED NULL,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id_pemberian_vitamin`),
    UNIQUE KEY `uq_vitamin_sync` (`sync_id`),
    KEY `idx_vitamin_kunjungan` (`id_kunjungan`),
    KEY `idx_vitamin_tanggal` (`tanggal_pemberian`),
    CONSTRAINT `fk_vitamin_kunjungan`
        FOREIGN KEY (`id_kunjungan`) REFERENCES `kunjungan` (`id_kunjungan`)
        ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT `fk_vitamin_created_by`
        FOREIGN KEY (`created_by`) REFERENCES `pengguna` (`id_pengguna`)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='Catatan pemberian Vitamin A kepada peserta';

-- 6.3 Tabel pemberian_pmt (bisa terhubung ke kunjungan individu &/atau jadwal kegiatan)
CREATE TABLE `pemberian_pmt` (
    `id_pemberian_pmt` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `sync_id` CHAR(36) NOT NULL,
    `id_kunjungan` BIGINT UNSIGNED NULL,
    `id_jadwal` BIGINT UNSIGNED NULL,
    `jenis_pmt` ENUM('penyuluhan', 'pemulihan_pangan_lokal') NOT NULL,
    `nama_menu_pmt` VARCHAR(150) NOT NULL,
    `jumlah_porsi` DECIMAL(5,2) NULL,
    `patuh_konsumsi` ENUM('ya', 'tidak') NULL,
    `tanggal_pemberian` DATE NOT NULL,
    `catatan` TEXT NULL,
    `status_sinkronisasi` ENUM('pending', 'synced', 'failed') NOT NULL DEFAULT 'synced',
    `created_by` BIGINT UNSIGNED NULL,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id_pemberian_pmt`),
    UNIQUE KEY `uq_pmt_sync` (`sync_id`),
    KEY `idx_pmt_kunjungan` (`id_kunjungan`),
    KEY `idx_pmt_jadwal` (`id_jadwal`),
    KEY `idx_pmt_tanggal` (`tanggal_pemberian`),
    CONSTRAINT `fk_pmt_kunjungan`
        FOREIGN KEY (`id_kunjungan`) REFERENCES `kunjungan` (`id_kunjungan`)
        ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT `fk_pmt_jadwal`
        FOREIGN KEY (`id_jadwal`) REFERENCES `jadwal_kegiatan` (`id_jadwal`)
        ON DELETE SET NULL ON UPDATE CASCADE,
    CONSTRAINT `fk_pmt_created_by`
        FOREIGN KEY (`created_by`) REFERENCES `pengguna` (`id_pengguna`)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='Catatan pemberian makanan tambahan (PMT)';

-- 6.4 Tabel penyuluhan (individu per kunjungan atau massal per jadwal)
CREATE TABLE `penyuluhan` (
    `id_penyuluhan` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `sync_id` CHAR(36) NOT NULL,
    `id_kunjungan` BIGINT UNSIGNED NULL,
    `id_jadwal` BIGINT UNSIGNED NULL,
    `id_kader_pemberi` BIGINT UNSIGNED NULL,
    `topik_penyuluhan` VARCHAR(200) NOT NULL,
    `ringkasan_materi` TEXT NULL,
    `tanggal_penyuluhan` DATE NOT NULL,
    `status_sinkronisasi` ENUM('pending', 'synced', 'failed') NOT NULL DEFAULT 'synced',
    `created_by` BIGINT UNSIGNED NULL,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id_penyuluhan`),
    UNIQUE KEY `uq_penyuluhan_sync` (`sync_id`),
    KEY `idx_penyuluhan_kunjungan` (`id_kunjungan`),
    KEY `idx_penyuluhan_jadwal` (`id_jadwal`),
    KEY `idx_penyuluhan_kader` (`id_kader_pemberi`),
    CONSTRAINT `fk_penyuluhan_kunjungan`
        FOREIGN KEY (`id_kunjungan`) REFERENCES `kunjungan` (`id_kunjungan`)
        ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT `fk_penyuluhan_jadwal`
        FOREIGN KEY (`id_jadwal`) REFERENCES `jadwal_kegiatan` (`id_jadwal`)
        ON DELETE SET NULL ON UPDATE CASCADE,
    CONSTRAINT `fk_penyuluhan_kader`
        FOREIGN KEY (`id_kader_pemberi`) REFERENCES `kader` (`id_kader`)
        ON DELETE SET NULL ON UPDATE CASCADE,
    CONSTRAINT `fk_penyuluhan_created_by`
        FOREIGN KEY (`created_by`) REFERENCES `pengguna` (`id_pengguna`)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='Catatan edukasi/konseling/penyuluhan kesehatan';

-- 6.5 Tabel rujukan (terpusat untuk seluruh kategori peserta)
CREATE TABLE `rujukan` (
    `id_rujukan` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `sync_id` CHAR(36) NOT NULL,
    `id_kunjungan` BIGINT UNSIGNED NOT NULL,
    `sumber_rujukan` ENUM('bayi_balita', 'ibu_hamil', 'rutin_dewasa_lansia', 'indera', 'ppok_puma', 'lainnya') NOT NULL,
    `fasilitas_tujuan` ENUM('pustu', 'puskesmas', 'rumah_sakit', 'lainnya') NOT NULL DEFAULT 'puskesmas',
    `nama_fasilitas` VARCHAR(150) NULL,
    `alasan_rujukan` TEXT NOT NULL,
    `tanggal_rujukan` DATE NOT NULL,
    `status_tindak_lanjut` ENUM('dirujuk', 'sudah_datang', 'selesai', 'batal') NOT NULL DEFAULT 'dirujuk',
    `catatan_tindak_lanjut` TEXT NULL,
    `status_sinkronisasi` ENUM('pending', 'synced', 'failed') NOT NULL DEFAULT 'synced',
    `created_by` BIGINT UNSIGNED NULL,
    `updated_by` BIGINT UNSIGNED NULL,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    `deleted_at` DATETIME NULL,
    PRIMARY KEY (`id_rujukan`),
    UNIQUE KEY `uq_rujukan_sync` (`sync_id`),
    KEY `idx_rujukan_kunjungan` (`id_kunjungan`),
    KEY `idx_rujukan_status` (`status_tindak_lanjut`),
    KEY `idx_rujukan_tanggal` (`tanggal_rujukan`),
    CONSTRAINT `fk_rujukan_kunjungan`
        FOREIGN KEY (`id_kunjungan`) REFERENCES `kunjungan` (`id_kunjungan`)
        ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT `fk_rujukan_created_by`
        FOREIGN KEY (`created_by`) REFERENCES `pengguna` (`id_pengguna`)
        ON DELETE SET NULL ON UPDATE CASCADE,
    CONSTRAINT `fk_rujukan_updated_by`
        FOREIGN KEY (`updated_by`) REFERENCES `pengguna` (`id_pengguna`)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='Catatan rujukan terpusat ke Pustu, Puskesmas, atau Rumah Sakit';

-- ============================================================================
-- 7. TABEL KEAMANAN, AUDIT LOG & SINKRONISASI OFFLINE
-- ============================================================================

-- 7.1 Tabel audit_log
CREATE TABLE `audit_log` (
    `id_log` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `id_pengguna` BIGINT UNSIGNED NULL,
    `nama_tabel` VARCHAR(64) NOT NULL,
    `id_rekaman` BIGINT UNSIGNED NOT NULL,
    `aksi` ENUM('INSERT', 'UPDATE', 'DELETE', 'SOFT_DELETE', 'LOGIN', 'LOGOUT') NOT NULL,
    `data_lama` LONGTEXT NULL COMMENT 'Snapshot data sebelum perubahan (format JSON)',
    `data_baru` LONGTEXT NULL COMMENT 'Snapshot data sesudah perubahan (format JSON)',
    `alamat_ip` VARCHAR(45) NULL,
    `user_agent` VARCHAR(255) NULL,
    `waktu_aksi` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id_log`),
    KEY `idx_audit_pengguna` (`id_pengguna`),
    KEY `idx_audit_tabel_rekaman` (`nama_tabel`, `id_rekaman`),
    KEY `idx_audit_waktu` (`waktu_aksi`),
    CONSTRAINT `fk_audit_pengguna`
        FOREIGN KEY (`id_pengguna`) REFERENCES `pengguna` (`id_pengguna`)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='Jejak audit seluruh aktivitas perubahan data penting';

-- 7.2 Tabel sinkronisasi_data (antrean & penanganan konflik offline)
CREATE TABLE `sinkronisasi_data` (
    `id_sinkronisasi` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `sync_id` CHAR(36) NOT NULL COMMENT 'UUID transaksi dari client IndexedDB',
    `id_pengguna` BIGINT UNSIGNED NULL,
    `perangkat_id` VARCHAR(100) NULL,
    `nama_tabel` VARCHAR(64) NOT NULL,
    `id_rekaman_lokal` VARCHAR(64) NULL,
    `id_rekaman_server` BIGINT UNSIGNED NULL,
    `operasi` ENUM('INSERT', 'UPDATE', 'SOFT_DELETE') NOT NULL,
    `payload_data` LONGTEXT NULL COMMENT 'Payload transaksi (format JSON)',
    `status_sinkronisasi` ENUM('pending', 'synced', 'failed', 'conflict') NOT NULL DEFAULT 'pending',
    `pesan_error` TEXT NULL,
    `waktu_dibuat_client` DATETIME NULL,
    `waktu_sinkron` DATETIME NULL,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id_sinkronisasi`),
    UNIQUE KEY `uq_sinkron_transaksi` (`sync_id`, `nama_tabel`, `operasi`),
    KEY `idx_sinkron_status` (`status_sinkronisasi`),
    KEY `idx_sinkron_pengguna` (`id_pengguna`),
    CONSTRAINT `fk_sinkron_pengguna`
        FOREIGN KEY (`id_pengguna`) REFERENCES `pengguna` (`id_pengguna`)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='Log antrean, status, dan konflik sinkronisasi offline (PWA/IndexedDB)';

-- ============================================================================
-- 8. SQL VIEWS (MEMPERMUDAH QUERY APLIKASI TANPA DUPLIKASI TABEL)
-- ============================================================================

-- 8.1 View pemeriksaan rutin bulanan khusus kategori DEWASA
CREATE OR REPLACE VIEW `v_pemeriksaan_dewasa` AS
SELECT
    k.`id_kunjungan`,
    k.`tanggal_kunjungan`,
    p.`id_peserta`,
    p.`nomor_identitas_peserta`,
    p.`nama_lengkap`,
    p.`jenis_kelamin`,
    k.`umur_tahun_saat_kunjungan`,
    dl.`id_pemeriksaan_dl`,
    dl.`berat_badan_kg`,
    dl.`tinggi_badan_cm`,
    dl.`imt`,
    dl.`status_imt`,
    dl.`lingkar_perut_cm`,
    dl.`lila_cm`,
    dl.`tekanan_darah_sistolik`,
    dl.`tekanan_darah_diastolik`,
    dl.`status_tekanan_darah`,
    dl.`kadar_gula_darah_mg_dl`,
    dl.`status_gula_darah`,
    dl.`tbc_batuk_terus_menerus`,
    dl.`tbc_demam_2_minggu`,
    dl.`tbc_bb_tetap_turun`,
    dl.`tbc_kontak_erat`,
    dl.`status_skrining_tbc`,
    dl.`menggunakan_alat_kontrasepsi`,
    dl.`risiko_merokok`,
    dl.`risiko_tinggi_gula`,
    dl.`risiko_tinggi_garam`,
    dl.`risiko_tinggi_lemak`,
    dl.`keluhan`,
    dl.`status_sinkronisasi`,
    dl.`created_at`,
    dl.`updated_at`
FROM `pemeriksaan_dewasa_lansia` dl
JOIN `kunjungan` k ON k.`id_kunjungan` = dl.`id_kunjungan`
JOIN `kategori_peserta` kp ON kp.`id_kategori` = k.`id_kategori_saat_kunjungan`
JOIN `peserta` p ON p.`id_peserta` = k.`id_peserta`
WHERE kp.`kode_kategori` = 'DEWASA'
  AND dl.`deleted_at` IS NULL
  AND k.`deleted_at` IS NULL;

-- 8.2 View pemeriksaan rutin bulanan khusus kategori LANSIA
CREATE OR REPLACE VIEW `v_pemeriksaan_lansia` AS
SELECT
    k.`id_kunjungan`,
    k.`tanggal_kunjungan`,
    p.`id_peserta`,
    p.`nomor_identitas_peserta`,
    p.`nama_lengkap`,
    p.`jenis_kelamin`,
    k.`umur_tahun_saat_kunjungan`,
    dl.`id_pemeriksaan_dl`,
    dl.`berat_badan_kg`,
    dl.`tinggi_badan_cm`,
    dl.`imt`,
    dl.`status_imt`,
    dl.`lingkar_perut_cm`,
    dl.`lila_cm`,
    dl.`tekanan_darah_sistolik`,
    dl.`tekanan_darah_diastolik`,
    dl.`status_tekanan_darah`,
    dl.`kadar_gula_darah_mg_dl`,
    dl.`status_gula_darah`,
    dl.`tbc_batuk_terus_menerus`,
    dl.`tbc_demam_2_minggu`,
    dl.`tbc_bb_tetap_turun`,
    dl.`tbc_kontak_erat`,
    dl.`status_skrining_tbc`,
    dl.`risiko_merokok`,
    dl.`risiko_tinggi_gula`,
    dl.`risiko_tinggi_garam`,
    dl.`risiko_tinggi_lemak`,
    dl.`risiko_kesehatan_lansia`,
    dl.`keluhan`,
    dl.`status_sinkronisasi`,
    dl.`created_at`,
    dl.`updated_at`
FROM `pemeriksaan_dewasa_lansia` dl
JOIN `kunjungan` k ON k.`id_kunjungan` = dl.`id_kunjungan`
JOIN `kategori_peserta` kp ON kp.`id_kategori` = k.`id_kategori_saat_kunjungan`
JOIN `peserta` p ON p.`id_peserta` = k.`id_peserta`
WHERE kp.`kode_kategori` = 'LANSIA'
  AND dl.`deleted_at` IS NULL
  AND k.`deleted_at` IS NULL;

-- 8.3 View daftar hadir balita sesuai format buku daftar hadir Posyandu
CREATE OR REPLACE VIEW `v_daftar_hadir_balita` AS
SELECT
    j.`id_jadwal`,
    j.`nama_acara`,
    j.`tanggal_kegiatan`,
    p.`nomor_identitas_peserta`,
    p.`nama_lengkap` AS `nama_balita`,
    pb.`berat_badan_kg` AS `bb_kg`,
    pb.`panjang_tinggi_badan_cm` AS `pb_tb_cm`,
    pb.`lingkar_kepala_cm` AS `lk_cm`,
    pb.`lila_cm`,
    kh.`tanda_tangan`,
    kh.`status_hadir`,
    kh.`keterangan`
FROM `kehadiran_peserta` kh
JOIN `jadwal_kegiatan` j ON j.`id_jadwal` = kh.`id_jadwal`
JOIN `peserta` p ON p.`id_peserta` = kh.`id_peserta`
LEFT JOIN `kunjungan` k
    ON k.`id_jadwal` = kh.`id_jadwal`
   AND k.`id_peserta` = kh.`id_peserta`
   AND k.`deleted_at` IS NULL
LEFT JOIN `pemeriksaan_bayi_balita` pb
    ON pb.`id_kunjungan` = k.`id_kunjungan`
   AND pb.`deleted_at` IS NULL
JOIN `kategori_peserta` kp ON kp.`id_kategori` = p.`id_kategori_saat_ini`
WHERE kp.`kode_kategori` IN ('BAYI', 'BALITA');

-- 8.4 View rekap peserta aktif per kategori
CREATE OR REPLACE VIEW `v_rekap_peserta_per_kategori` AS
SELECT
    kp.`id_kategori`,
    kp.`kode_kategori`,
    kp.`nama_kategori`,
    COUNT(p.`id_peserta`) AS `jumlah_peserta_aktif`
FROM `kategori_peserta` kp
LEFT JOIN `peserta` p
    ON p.`id_kategori_saat_ini` = kp.`id_kategori`
   AND p.`status_peserta` = 'aktif'
   AND p.`deleted_at` IS NULL
GROUP BY kp.`id_kategori`, kp.`kode_kategori`, kp.`nama_kategori`;

-- 8.5 View riwayat kunjungan lengkap
CREATE OR REPLACE VIEW `v_riwayat_kunjungan_lengkap` AS
SELECT
    k.`id_kunjungan`,
    k.`tanggal_kunjungan`,
    k.`tempat_layanan`,
    p.`id_peserta`,
    p.`nomor_identitas_peserta`,
    p.`nama_lengkap`,
    kp.`kode_kategori`,
    kp.`nama_kategori` AS `kategori_saat_kunjungan`,
    k.`umur_bulan_saat_kunjungan`,
    k.`umur_tahun_saat_kunjungan`,
    kd.`nama_kader` AS `kader_pencatat`,
    j.`nama_acara`,
    (SELECT COUNT(*) FROM `rujukan` r
      WHERE r.`id_kunjungan` = k.`id_kunjungan`
        AND r.`deleted_at` IS NULL) AS `jumlah_rujukan`
FROM `kunjungan` k
JOIN `peserta` p ON p.`id_peserta` = k.`id_peserta`
JOIN `kategori_peserta` kp ON kp.`id_kategori` = k.`id_kategori_saat_kunjungan`
LEFT JOIN `kader` kd ON kd.`id_kader` = k.`id_kader_pencatat`
LEFT JOIN `jadwal_kegiatan` j ON j.`id_jadwal` = k.`id_jadwal`
WHERE k.`deleted_at` IS NULL;

-- ============================================================================
-- 9. DATA REFERENSI AWAL (SEED DATA)
-- ============================================================================

-- 9.1 Tepat 5 kategori peserta (tanpa ibu menyusui & tanpa anak sekolah/remaja)
INSERT INTO `kategori_peserta` (`id_kategori`, `kode_kategori`, `nama_kategori`, `usia_min_bulan`, `usia_max_bulan`, `keterangan`) VALUES
(1, 'BAYI',   'Bayi',      0,    11,   'Usia 0 sampai dengan 11 bulan'),
(2, 'BALITA', 'Balita',    12,   59,   'Usia 12 sampai dengan 59 bulan'),
(3, 'BUMIL',  'Ibu Hamil', NULL, NULL, 'Peserta perempuan dalam masa kehamilan'),
(4, 'DEWASA', 'Dewasa',    216,  719,  'Usia 18 sampai dengan 59 tahun'),
(5, 'LANSIA', 'Lansia',    720,  NULL, 'Usia 60 tahun ke atas');

-- 9.2 Referensi jenis imunisasi dasar
INSERT INTO `jenis_imunisasi` (`id_jenis_imunisasi`, `kode_imunisasi`, `nama_imunisasi`, `usia_anjuran_bulan`, `keterangan`) VALUES
(1,  'HB0',          'Hepatitis B (HB-0)',         0,  'Diberikan < 24 jam setelah lahir'),
(2,  'BCG',          'BCG',                        1,  'Pencegahan Tuberkulosis'),
(3,  'POLIO_1',      'Polio Tetes (OPV) 1',        1,  'Dosis 1'),
(4,  'DPT_HB_HIB_1', 'DPT-HB-Hib 1',               2,  'Dosis 1'),
(5,  'POLIO_2',      'Polio Tetes (OPV) 2',        2,  'Dosis 2'),
(6,  'DPT_HB_HIB_2', 'DPT-HB-Hib 2',               3,  'Dosis 2'),
(7,  'POLIO_3',      'Polio Tetes (OPV) 3',        3,  'Dosis 3'),
(8,  'DPT_HB_HIB_3', 'DPT-HB-Hib 3',               4,  'Dosis 3'),
(9,  'POLIO_4',      'Polio Tetes (OPV) 4',        4,  'Dosis 4'),
(10, 'IPV',          'Polio Suntik (IPV)',         4,  'Dosis imunisasi polio suntik'),
(11, 'CAMPAK_MR',    'Campak-Rubella (MR)',        9,  'Dosis usia 9 bulan');

-- 9.3 Referensi jenis penyakit (sesuai kartu dewasa & lansia)
INSERT INTO `jenis_penyakit` (`id_jenis_penyakit`, `kode_penyakit`, `nama_penyakit`, `keterangan`) VALUES
(1, 'HT',      'Hipertensi',         'Tekanan darah tinggi'),
(2, 'DM',      'Diabetes Melitus',   'Penyakit gula darah tinggi'),
(3, 'STROKE',  'Stroke',             'Riwayat stroke'),
(4, 'JANTUNG', 'Penyakit Jantung',   'Riwayat gangguan jantung'),
(5, 'ASMA',    'Asma',               'Riwayat asma/saluran napas'),
(6, 'LAINNYA', 'Lainnya',            'Penyakit lain, tulis di kolom keterangan');

-- 9.4 Referensi 9 jenis kegiatan (sesuai papan Jadwal Rencana Kegiatan Kader)
INSERT INTO `jenis_kegiatan` (`id_jenis_kegiatan`, `kode_kegiatan`, `nama_kegiatan`, `deskripsi`) VALUES
(1, 'PENIMBANGAN',       'Penimbangan',           'Penimbangan dan pengukuran antropometri peserta'),
(2, 'PMT',               'Pemberian PMT',         'Pemberian Makanan Tambahan penyuluhan/pemulihan'),
(3, 'PENYULUHAN',        'Penyuluhan',            'Edukasi dan konseling kesehatan'),
(4, 'IMUNISASI',         'Imunisasi',             'Pelayanan imunisasi bayi dan balita'),
(5, 'BUMIL',             'Pemeriksaan Bumil',     'Pemeriksaan dan pemantauan ibu hamil'),
(6, 'ARISAN',            'Arisan',                'Kegiatan arisan/sosial Posyandu'),
(7, 'KUNJUNGAN_RUMAH',   'Kunjungan Rumah',       'Kunjungan rumah/sweeping peserta'),
(8, 'RAPAT_RUTIN',       'Rapat Rutin',           'Rapat evaluasi dan koordinasi kader'),
(9, 'LACAK_GIZI_KURANG', 'Pelacakan Gizi Kurang', 'Pemantauan tindak lanjut balita gizi kurang');

-- ============================================================================
-- SELESAI - 26 TABEL, 5 VIEW, DAN DATA REFERENSI AWAL BERHASIL DIBUAT
-- ============================================================================

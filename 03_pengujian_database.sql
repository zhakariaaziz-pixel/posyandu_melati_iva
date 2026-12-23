-- ============================================================================
-- FILE    : 03_pengujian_database.sql
-- TAHAP   : TAHAP 8 - Pengujian Database (12 Kelompok Query Uji)
-- TARGET  : Database `posyandu_melati_iva`
-- ============================================================================
-- Jalankan setelah 01_posyandu_melati_iva.sql dan 02_data_dummy.sql diimpor.
-- Query uji negatif (duplikasi/RESTRICT) dikomentari agar skrip dapat
-- dijalankan sekaligus tanpa berhenti karena error yang memang diharapkan.
-- ============================================================================

USE `posyandu_melati_iva`;

-- ----------------------------------------------------------------------------
-- 1. MEMERIKSA SELURUH TABEL & VIEW
-- ----------------------------------------------------------------------------
SHOW FULL TABLES;

-- ----------------------------------------------------------------------------
-- 2. MEMERIKSA STRUKTUR TABEL UTAMA
-- ----------------------------------------------------------------------------
DESCRIBE `peserta`;
DESCRIBE `kunjungan`;
DESCRIBE `pemeriksaan_bayi_balita`;
DESCRIBE `pemeriksaan_ibu_hamil`;
DESCRIBE `pemeriksaan_dewasa_lansia`;
DESCRIBE `pemeriksaan_indera`;
DESCRIBE `skrining_ppok_puma`;
DESCRIBE `sinkronisasi_data`;

-- ----------------------------------------------------------------------------
-- 3. MEMERIKSA SELURUH FOREIGN KEY & ATURAN ON DELETE / ON UPDATE
-- ----------------------------------------------------------------------------
SELECT
    kcu.`TABLE_NAME` AS `tabel_anak`,
    kcu.`COLUMN_NAME` AS `kolom_fk`,
    kcu.`CONSTRAINT_NAME` AS `nama_constraint`,
    kcu.`REFERENCED_TABLE_NAME` AS `tabel_induk`,
    kcu.`REFERENCED_COLUMN_NAME` AS `kolom_pk`,
    rc.`UPDATE_RULE` AS `on_update`,
    rc.`DELETE_RULE` AS `on_delete`
FROM `information_schema`.`KEY_COLUMN_USAGE` kcu
JOIN `information_schema`.`REFERENTIAL_CONSTRAINTS` rc
    ON rc.`CONSTRAINT_SCHEMA` = kcu.`TABLE_SCHEMA`
   AND rc.`CONSTRAINT_NAME` = kcu.`CONSTRAINT_NAME`
WHERE kcu.`TABLE_SCHEMA` = 'posyandu_melati_iva'
  AND kcu.`REFERENCED_TABLE_NAME` IS NOT NULL
ORDER BY kcu.`TABLE_NAME`, kcu.`COLUMN_NAME`;

-- ----------------------------------------------------------------------------
-- 4. MEMERIKSA RELASI (JOIN LINTAS TABEL)
-- ----------------------------------------------------------------------------
-- 4a. Relasi peserta -> kategori -> kunjungan -> rujukan
SELECT * FROM `v_riwayat_kunjungan_lengkap`
ORDER BY `tanggal_kunjungan` DESC, `id_kunjungan` DESC;

-- 4b. Relasi jadwal -> daftar hadir balita -> hasil pengukuran
SELECT * FROM `v_daftar_hadir_balita`
ORDER BY `tanggal_kegiatan`, `nama_balita`;

-- 4c. Cek pembeda VIEW dewasa vs lansia tanpa duplikasi tabel
SELECT `nomor_identitas_peserta`, `nama_lengkap`, `tanggal_kunjungan`, `imt`, `status_tekanan_darah`, `menggunakan_alat_kontrasepsi`
FROM `v_pemeriksaan_dewasa`;

SELECT `nomor_identitas_peserta`, `nama_lengkap`, `tanggal_kunjungan`, `imt`, `status_tekanan_darah`, `risiko_kesehatan_lansia`
FROM `v_pemeriksaan_lansia`;

-- ----------------------------------------------------------------------------
-- 5. CONTOH MEMASUKKAN DATA PESERTA BARU (TANPA NIK)
-- ----------------------------------------------------------------------------
-- Gunakan transaksi + ROLLBACK agar tidak mengotori data uji
START TRANSACTION;
INSERT INTO `peserta` (
    `id_kategori_saat_ini`, `sync_id`, `nomor_identitas_peserta`, `nik`,
    `nama_lengkap`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`,
    `nama_orang_tua_wali`, `berat_badan_lahir_gram`, `panjang_badan_lahir_cm`, `created_by`
) VALUES (
    1, 'aaaa0000-0000-4000-8000-000000000001', 'PM4-2026-TEST', NULL,
    '[TEST] Bayi Uji Transaksi', 'L', 'Kota Uji', '2026-04-01',
    '[TEST] Orang Tua Uji', 3000, 49.00, 2
);
SET @id_peserta_uji = LAST_INSERT_ID();

-- ----------------------------------------------------------------------------
-- 6. CONTOH MEMASUKKAN DATA KUNJUNGAN BARU
-- ----------------------------------------------------------------------------
INSERT INTO `kunjungan` (
    `sync_id`, `id_peserta`, `id_kategori_saat_kunjungan`, `id_jadwal`, `id_kader_pencatat`,
    `tanggal_kunjungan`, `tempat_layanan`, `umur_bulan_saat_kunjungan`, `umur_tahun_saat_kunjungan`, `created_by`
) VALUES (
    'aaaa0000-0000-4000-8000-000000000002', @id_peserta_uji, 1, 2, 1,
    '2026-06-10', 'posyandu', 2, 0, 2
);
SET @id_kunjungan_uji = LAST_INSERT_ID();

-- ----------------------------------------------------------------------------
-- 7. CONTOH MEMASUKKAN DATA PEMERIKSAAN BARU
-- ----------------------------------------------------------------------------
INSERT INTO `pemeriksaan_bayi_balita` (
    `sync_id`, `id_kunjungan`, `berat_badan_kg`, `panjang_tinggi_badan_cm`,
    `cara_ukur_tb`, `lingkar_kepala_cm`, `lila_cm`, `status_pertumbuhan_bb`,
    `status_bb_u`, `status_pb_tb_u`, `status_bb_pb_tb`, `status_lingkar_kepala`,
    `status_lila`, `hasil_perkembangan`, `asi_eksklusif`, `created_by`
) VALUES (
    'aaaa0000-0000-4000-8000-000000000003', @id_kunjungan_uji, 4.90, 56.50,
    'telentang', 38.50, 11.80, 'baru', 'gizi_baik', 'normal', 'gizi_baik',
    'normal', 'hijau', 'lengkap', 'ya', 2
);

SELECT p.`nama_lengkap`, k.`tanggal_kunjungan`, pb.`berat_badan_kg`, pb.`panjang_tinggi_badan_cm`
FROM `peserta` p
JOIN `kunjungan` k ON k.`id_peserta` = p.`id_peserta`
JOIN `pemeriksaan_bayi_balita` pb ON pb.`id_kunjungan` = k.`id_kunjungan`
WHERE p.`id_peserta` = @id_peserta_uji;
ROLLBACK;

-- ----------------------------------------------------------------------------
-- 8. MENGAMBIL RIWAYAT PEMERIKSAAN PESERTA (PERBANDINGAN BULAN KE BULAN)
-- ----------------------------------------------------------------------------
-- 8a. Tren pertumbuhan Balita Bima (Mei -> Juni)
SELECT
    p.`nomor_identitas_peserta`,
    p.`nama_lengkap`,
    k.`tanggal_kunjungan`,
    k.`umur_bulan_saat_kunjungan` AS `umur_bln`,
    pb.`berat_badan_kg`,
    pb.`panjang_tinggi_badan_cm`,
    pb.`lingkar_kepala_cm`,
    pb.`lila_cm`,
    pb.`status_pertumbuhan_bb`,
    pb.`status_bb_pb_tb`
FROM `peserta` p
JOIN `kunjungan` k ON k.`id_peserta` = p.`id_peserta`
JOIN `pemeriksaan_bayi_balita` pb ON pb.`id_kunjungan` = k.`id_kunjungan`
WHERE p.`id_peserta` = 2
  AND k.`deleted_at` IS NULL
  AND pb.`deleted_at` IS NULL
ORDER BY k.`tanggal_kunjungan` ASC;

-- 8b. Riwayat kehamilan & pemeriksaan Ibu Citra
SELECT
    p.`nama_lengkap`,
    rk.`kehamilan_ke`,
    rk.`status_kehamilan`,
    rk.`hpht`,
    rk.`hpl`,
    k.`tanggal_kunjungan`,
    pi.`usia_kehamilan_minggu`,
    pi.`berat_badan_kg`,
    CONCAT(pi.`tekanan_darah_sistolik`, '/', pi.`tekanan_darah_diastolik`) AS `tekanan_darah`,
    pi.`lila_cm`,
    pi.`konsumsi_ttd`,
    pi.`status_risiko_kehamilan`
FROM `peserta` p
JOIN `riwayat_kehamilan` rk ON rk.`id_peserta` = p.`id_peserta`
LEFT JOIN `pemeriksaan_ibu_hamil` pi ON pi.`id_kehamilan` = rk.`id_kehamilan` AND pi.`deleted_at` IS NULL
LEFT JOIN `kunjungan` k ON k.`id_kunjungan` = pi.`id_kunjungan` AND k.`deleted_at` IS NULL
WHERE p.`id_peserta` = 3
ORDER BY rk.`kehamilan_ke`, k.`tanggal_kunjungan`;

-- 8c. Imunisasi ganda pada 1 kunjungan (Bayi Aisyah - Juni)
SELECT
    p.`nama_lengkap`,
    k.`tanggal_kunjungan`,
    ji.`kode_imunisasi`,
    ji.`nama_imunisasi`,
    ri.`status_kelengkapan`
FROM `riwayat_imunisasi` ri
JOIN `kunjungan` k ON k.`id_kunjungan` = ri.`id_kunjungan`
JOIN `peserta` p ON p.`id_peserta` = k.`id_peserta`
JOIN `jenis_imunisasi` ji ON ji.`id_jenis_imunisasi` = ri.`id_jenis_imunisasi`
WHERE p.`id_peserta` = 1
ORDER BY k.`tanggal_kunjungan`, ji.`id_jenis_imunisasi`;

-- 8d. Rekap PPOK PUMA & Indera peserta usia >= 40 tahun
SELECT
    p.`nama_lengkap`,
    kp.`nama_kategori`,
    k.`tanggal_kunjungan`,
    ind.`penglihatan_mata_kanan`,
    ind.`penglihatan_mata_kiri`,
    ind.`pendengaran_telinga_kanan`,
    ind.`pendengaran_telinga_kiri`,
    pm.`total_skor_puma`,
    pm.`kategori_risiko_puma`
FROM `kunjungan` k
JOIN `peserta` p ON p.`id_peserta` = k.`id_peserta`
JOIN `kategori_peserta` kp ON kp.`id_kategori` = k.`id_kategori_saat_kunjungan`
LEFT JOIN `pemeriksaan_indera` ind ON ind.`id_kunjungan` = k.`id_kunjungan`
LEFT JOIN `skrining_ppok_puma` pm ON pm.`id_kunjungan` = k.`id_kunjungan`
WHERE ind.`id_pemeriksaan_indera` IS NOT NULL OR pm.`id_skrining_puma` IS NOT NULL
ORDER BY k.`tanggal_kunjungan`, p.`nama_lengkap`;

-- ----------------------------------------------------------------------------
-- 9. MENGHITUNG PESERTA BERDASARKAN KATEGORI
-- ----------------------------------------------------------------------------
SELECT * FROM `v_rekap_peserta_per_kategori`
ORDER BY `id_kategori`;

-- ----------------------------------------------------------------------------
-- 10. MENGHITUNG JUMLAH KUNJUNGAN SETIAP BULAN
-- ----------------------------------------------------------------------------
SELECT
    YEAR(`tanggal_kunjungan`) AS `tahun`,
    MONTH(`tanggal_kunjungan`) AS `bulan`,
    COUNT(*) AS `total_kunjungan`,
    COUNT(DISTINCT `id_peserta`) AS `peserta_unik`
FROM `kunjungan`
WHERE `deleted_at` IS NULL
GROUP BY YEAR(`tanggal_kunjungan`), MONTH(`tanggal_kunjungan`)
ORDER BY `tahun`, `bulan`;

-- ----------------------------------------------------------------------------
-- 11. MENGUJI PENCEGAHAN DUPLIKASI DATA (UNIQUE CONSTRAINT)
-- ----------------------------------------------------------------------------
-- Jalankan satu per satu secara manual di phpMyAdmin.
-- HASIL YANG DIHARAPKAN: ERROR 1062 Duplicate entry!

-- 11a. Duplikat NIK (harus GAGAL):
-- INSERT INTO `peserta` (`id_kategori_saat_ini`, `sync_id`, `nomor_identitas_peserta`, `nik`, `nama_lengkap`, `jenis_kelamin`, `tanggal_lahir`)
-- VALUES (4, UUID(), 'PM4-DUP-NIK', '9999000000000004', '[UJI DUP]', 'L', '1990-01-01');

-- 11b. Dua bayi berbeda dengan NIK = NULL (harus BERHASIL di MySQL InnoDB):
START TRANSACTION;
INSERT INTO `peserta` (`id_kategori_saat_ini`, `sync_id`, `nomor_identitas_peserta`, `nik`, `nama_lengkap`, `jenis_kelamin`, `tanggal_lahir`)
VALUES
(1, 'bbbb0000-0000-4000-8000-000000000001', 'PM4-NULL-1', NULL, '[UJI NULL 1]', 'P', '2026-05-01'),
(1, 'bbbb0000-0000-4000-8000-000000000002', 'PM4-NULL-2', NULL, '[UJI NULL 2]', 'L', '2026-05-02');
SELECT `nomor_identitas_peserta`, `nik`, `nama_lengkap` FROM `peserta` WHERE `nomor_identitas_peserta` LIKE 'PM4-NULL-%';
ROLLBACK;

-- 11c. Duplikat sync_id offline pada kunjungan (harus GAGAL):
-- INSERT INTO `kunjungan` (`sync_id`, `id_peserta`, `id_kategori_saat_kunjungan`, `tanggal_kunjungan`)
-- VALUES ('66666666-6666-4666-8666-000000000001', 1, 1, '2026-05-12');

-- 11d. Duplikat kehadiran peserta di jadwal yang sama (harus GAGAL):
-- INSERT INTO `kehadiran_peserta` (`sync_id`, `id_jadwal`, `id_peserta`, `status_hadir`)
-- VALUES (UUID(), 1, 1, 'hadir');

-- ----------------------------------------------------------------------------
-- 12. MENGUJI ATURAN PENGHAPUSAN (RESTRICT) & SOFT DELETE
-- ----------------------------------------------------------------------------
-- 12a. Menghapus fisik peserta yang sudah punya riwayat kunjungan (harus GAGAL - ERROR 1451!):
-- DELETE FROM `peserta` WHERE `id_peserta` = 2;

-- 12b. Soft delete / menonaktifkan peserta (harus BERHASIL & riwayat tetap utuh!):
START TRANSACTION;
UPDATE `peserta`
SET `status_peserta` = 'nonaktif', `deleted_at` = NOW(), `updated_by` = 1
WHERE `id_peserta` = 2;

SELECT p.`nama_lengkap`, p.`status_peserta`, COUNT(k.`id_kunjungan`) AS `riwayat_tetap_ada`
FROM `peserta` p
LEFT JOIN `kunjungan` k ON k.`id_peserta` = p.`id_peserta`
WHERE p.`id_peserta` = 2
GROUP BY p.`id_peserta`, p.`nama_lengkap`, p.`status_peserta`;
ROLLBACK;

-- 12c. Cek status sinkronisasi offline yang belum/gagal terkirim:
SELECT `sync_id`, `nama_tabel`, `operasi`, `status_sinkronisasi`, `pesan_error`
FROM `sinkronisasi_data`
ORDER BY `status_sinkronisasi`, `id_sinkronisasi`;

-- ============================================================================
-- FILE    : 02_data_dummy.sql
-- TAHAP   : TAHAP 7 - Data Dummy Pengujian (BUKAN DATA PASIEN ASLI!)
-- TARGET  : Database `posyandu_melati_iva`
-- ============================================================================
-- PERINGATAN:
-- Seluruh nama, NIK (diawali 9999), nomor HP, dan alamat di bawah ini adalah
-- DATA FIKTIF [DATA DUMMY] khusus pengujian database.
-- Hash password contoh di bawah adalah hash bcrypt dummy untuk pengujian
-- (teks asli contoh standar Laravel/PHP: "password"). Ganti dengan hash baru
-- dari password_hash() sebelum digunakan di lingkungan nyata!
-- ============================================================================

USE `posyandu_melati_iva`;

-- ----------------------------------------------------------------------------
-- 1. PENGGUNA DUMMY (1 Admin + 2 Kader)
-- ----------------------------------------------------------------------------
INSERT INTO `pengguna` (`id_pengguna`, `username`, `password_hash`, `nama_lengkap`, `peran`, `status_aktif`) VALUES
(1, 'admin_dummy',      '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '[DUMMY] Admin Posyandu',   'admin', 1),
(2, 'kader_sari_dummy', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '[DUMMY] Sari Wulandari',   'kader', 1),
(3, 'kader_dewi_dummy', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '[DUMMY] Dewi Anggraini',   'kader', 1);

-- ----------------------------------------------------------------------------
-- 2. KADER DUMMY
-- ----------------------------------------------------------------------------
INSERT INTO `kader` (`id_kader`, `id_pengguna`, `kode_kader`, `nama_kader`, `jenis_kelamin`, `no_hp`, `alamat`, `jabatan`, `tanggal_bergabung`, `status_aktif`) VALUES
(1, 2, 'KDR-001', '[DUMMY] Sari Wulandari', 'P', '080000000001', 'Jl. Contoh No. 1 [DUMMY]', 'Ketua Kader',          '2022-01-10', 1),
(2, 3, 'KDR-002', '[DUMMY] Dewi Anggraini', 'P', '080000000002', 'Jl. Contoh No. 2 [DUMMY]', 'Kader Langkah 1 & 2',  '2023-03-15', 1);

-- ----------------------------------------------------------------------------
-- 3. PESERTA DUMMY (MENCAKUP SEMUA 5 KATEGORI; 1 BAYI TANPA NIK)
-- ----------------------------------------------------------------------------
INSERT INTO `peserta` (
    `id_peserta`, `id_kategori_saat_ini`, `sync_id`, `nomor_identitas_peserta`, `nik`,
    `nama_lengkap`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `alamat`,
    `no_telepon`, `dusun`, `rt`, `rw`, `desa_kelurahan`, `kecamatan`,
    `nama_orang_tua_wali`, `berat_badan_lahir_gram`, `panjang_badan_lahir_cm`,
    `status_perkawinan`, `pekerjaan`, `status_peserta`, `status_sinkronisasi`, `created_by`
) VALUES
(1, 1, '11111111-1111-4111-8111-000000000001', 'PM4-2026-0001', NULL,
 '[DUMMY] Bayi Aisyah', 'P', 'Kota Contoh', '2026-01-15', 'Jl. Melati Contoh No. 10',
 '080000000101', 'Dusun Contoh', '001', '001', 'Kel. Contoh', 'Kec. Contoh',
 '[DUMMY] Orang Tua A', 3100, 49.50, NULL, NULL, 'aktif', 'synced', 2),

(2, 2, '11111111-1111-4111-8111-000000000002', 'PM4-2026-0002', '9999000000000002',
 '[DUMMY] Balita Bima', 'L', 'Kota Contoh', '2024-05-10', 'Jl. Melati Contoh No. 12',
 '080000000102', 'Dusun Contoh', '001', '001', 'Kel. Contoh', 'Kec. Contoh',
 '[DUMMY] Orang Tua B', 3250, 50.00, NULL, NULL, 'aktif', 'synced', 2),

(3, 3, '11111111-1111-4111-8111-000000000003', 'PM4-2026-0003', '9999000000000003',
 '[DUMMY] Ibu Citra', 'P', 'Kota Contoh', '1996-08-20', 'Jl. Melati Contoh No. 15',
 '080000000103', 'Dusun Contoh', '002', '001', 'Kel. Contoh', 'Kec. Contoh',
 NULL, NULL, NULL, 'menikah', 'Ibu Rumah Tangga', 'aktif', 'synced', 2),

(4, 4, '11111111-1111-4111-8111-000000000004', 'PM4-2026-0004', '9999000000000004',
 '[DUMMY] Bapak Dedi', 'L', 'Kota Contoh', '1981-04-05', 'Jl. Melati Contoh No. 20',
 '080000000104', 'Dusun Contoh', '002', '002', 'Kel. Contoh', 'Kec. Contoh',
 NULL, NULL, NULL, 'menikah', 'Wiraswasta', 'aktif', 'synced', 2),

(5, 4, '11111111-1111-4111-8111-000000000005', 'PM4-2026-0005', '9999000000000005',
 '[DUMMY] Ibu Eka', 'P', 'Kota Contoh', '1997-02-14', 'Jl. Melati Contoh No. 22',
 '080000000105', 'Dusun Contoh', '003', '002', 'Kel. Contoh', 'Kec. Contoh',
 NULL, NULL, NULL, 'menikah', 'Karyawan Swasta', 'aktif', 'synced', 3),

(6, 5, '11111111-1111-4111-8111-000000000006', 'PM4-2026-0006', '9999000000000006',
 '[DUMMY] Bapak Fajar', 'L', 'Kota Contoh', '1961-01-12', 'Jl. Melati Contoh No. 25',
 '080000000106', 'Dusun Contoh', '003', '002', 'Kel. Contoh', 'Kec. Contoh',
 NULL, NULL, NULL, 'menikah', 'Pensiunan', 'aktif', 'synced', 3);

-- ----------------------------------------------------------------------------
-- 4. RIWAYAT PENYAKIT PRIBADI & KELUARGA (DEWASA & LANSIA)
-- ----------------------------------------------------------------------------
INSERT INTO `riwayat_penyakit_peserta` (`id_peserta`, `id_jenis_penyakit`, `sumber_riwayat`, `keterangan`, `tanggal_dicatat`, `created_by`) VALUES
(4, 1, 'keluarga', '[DUMMY] Riwayat keluarga hipertensi', '2026-05-12', 2),
(4, 5, 'pribadi',  '[DUMMY] Riwayat asma ringan',        '2026-05-12', 2),
(6, 1, 'pribadi',  '[DUMMY] Hipertensi terkontrol',      '2026-05-12', 3),
(6, 2, 'keluarga', '[DUMMY] Riwayat keluarga DM',        '2026-05-12', 3);

-- ----------------------------------------------------------------------------
-- 5. RIWAYAT KEHAMILAN (1 IBU DENGAN 2 EPISODE KEHAMILAN)
-- ----------------------------------------------------------------------------
INSERT INTO `riwayat_kehamilan` (
    `id_kehamilan`, `sync_id`, `id_peserta`, `kehamilan_ke`, `gravida`, `partus`, `abortus`,
    `hpht`, `hpl`, `tinggi_badan_awal_cm`, `status_kehamilan`, `tanggal_selesai`,
    `catatan_riwayat`, `status_sinkronisasi`, `created_by`
) VALUES
(1, '22222222-2222-4222-8222-000000000001', 3, 1, 1, 1, 0,
 '2022-01-10', '2022-10-17', 155.00, 'melahirkan', '2022-10-12',
 '[DUMMY] Persalinan normal anak pertama', 'synced', 2),
(2, '22222222-2222-4222-8222-000000000002', 3, 2, 2, 1, 0,
 '2025-11-20', '2026-08-27', 155.00, 'berjalan', NULL,
 '[DUMMY] Kehamilan kedua sedang dipantau', 'synced', 2);

-- ----------------------------------------------------------------------------
-- 6. JADWAL KEGIATAN, DETAIL KEGIATAN & DAFTAR HADIR
-- ----------------------------------------------------------------------------
INSERT INTO `jadwal_kegiatan` (
    `id_jadwal`, `sync_id`, `tahun`, `bulan`, `nama_acara`, `tanggal_kegiatan`,
    `waktu_mulai`, `waktu_selesai`, `lokasi`, `status_pelaksanaan`, `catatan_kegiatan`,
    `status_sinkronisasi`, `created_by`
) VALUES
(1, '33333333-3333-4333-8333-000000000001', 2026, 5, '[DUMMY] Posyandu Melati IVA Mei 2026', '2026-05-12',
 '08:00:00', '11:30:00', 'Balai Posyandu Contoh', 'selesai', '[DUMMY] Kegiatan bulanan berjalan lancar', 'synced', 1),
(2, '33333333-3333-4333-8333-000000000002', 2026, 6, '[DUMMY] Posyandu Melati IVA Juni 2026', '2026-06-10',
 '08:00:00', '11:30:00', 'Balai Posyandu Contoh', 'selesai', '[DUMMY] Kegiatan bulanan Juni', 'synced', 1);

INSERT INTO `detail_kegiatan` (`id_jadwal`, `id_jenis_kegiatan`, `status_terlaksana`, `jumlah_sasaran`, `catatan_pelaksanaan`) VALUES
(1, 1, 1, 20, '[DUMMY] Penimbangan rutin'),
(1, 2, 1, 20, '[DUMMY] PMT bubur kacang hijau'),
(1, 3, 1, 20, '[DUMMY] Penyuluhan gizi seimbang'),
(1, 4, 1, 8,  '[DUMMY] Imunisasi rutin'),
(1, 5, 1, 4,  '[DUMMY] Pemeriksaan ibu hamil'),
(2, 1, 1, 22, '[DUMMY] Penimbangan rutin'),
(2, 2, 1, 22, '[DUMMY] PMT telur rebus & buah'),
(2, 5, 1, 4,  '[DUMMY] Pemeriksaan ibu hamil');

INSERT INTO `kehadiran_kader` (`sync_id`, `id_jadwal`, `id_kader`, `status_hadir`, `tugas_meja`, `keterangan`, `status_sinkronisasi`, `created_by`) VALUES
('44444444-4444-4444-8444-000000000001', 1, 1, 'hadir', 'Langkah 1 & 2', '[DUMMY] Hadir tepat waktu', 'synced', 1),
('44444444-4444-4444-8444-000000000002', 1, 2, 'hadir', 'Langkah 3 & 4', '[DUMMY] Hadir tepat waktu', 'synced', 1),
('44444444-4444-4444-8444-000000000003', 2, 1, 'hadir', 'Langkah 1 & 2', '[DUMMY] Hadir', 'synced', 1),
('44444444-4444-4444-8444-000000000004', 2, 2, 'izin',  NULL,            '[DUMMY] Izin keluarga', 'synced', 1);

INSERT INTO `kehadiran_peserta` (`sync_id`, `id_jadwal`, `id_peserta`, `status_hadir`, `waktu_hadir`, `tanda_tangan`, `keterangan`, `status_sinkronisasi`, `created_by`) VALUES
('55555555-5555-4555-8555-000000000001', 1, 1, 'hadir', '2026-05-12 08:20:00', 1, '[DUMMY] Didampingi orang tua', 'synced', 2),
('55555555-5555-4555-8555-000000000002', 1, 2, 'hadir', '2026-05-12 08:30:00', 1, '[DUMMY] Hadir', 'synced', 2),
('55555555-5555-4555-8555-000000000003', 1, 3, 'hadir', '2026-05-12 08:45:00', 1, '[DUMMY] Hadir', 'synced', 2),
('55555555-5555-4555-8555-000000000004', 1, 4, 'hadir', '2026-05-12 09:00:00', 1, '[DUMMY] Hadir', 'synced', 2),
('55555555-5555-4555-8555-000000000005', 1, 5, 'hadir', '2026-05-12 09:10:00', 1, '[DUMMY] Hadir', 'synced', 3),
('55555555-5555-4555-8555-000000000006', 1, 6, 'hadir', '2026-05-12 09:20:00', 1, '[DUMMY] Hadir', 'synced', 3),
('55555555-5555-4555-8555-000000000007', 2, 1, 'hadir', '2026-06-10 08:15:00', 1, '[DUMMY] Hadir', 'synced', 2),
('55555555-5555-4555-8555-000000000008', 2, 2, 'hadir', '2026-06-10 08:25:00', 1, '[DUMMY] Hadir', 'synced', 2),
('55555555-5555-4555-8555-000000000009', 2, 3, 'hadir', '2026-06-10 08:40:00', 1, '[DUMMY] Hadir', 'synced', 2);

-- ----------------------------------------------------------------------------
-- 7. KUNJUNGAN DUMMY (9 KUNJUNGAN LINTAS 2 BULAN)
-- ----------------------------------------------------------------------------
INSERT INTO `kunjungan` (
    `id_kunjungan`, `sync_id`, `id_peserta`, `id_kategori_saat_kunjungan`, `id_jadwal`, `id_kader_pencatat`,
    `tanggal_kunjungan`, `tempat_layanan`, `umur_bulan_saat_kunjungan`, `umur_tahun_saat_kunjungan`,
    `keluhan_umum`, `catatan_kunjungan`, `status_sinkronisasi`, `created_by`
) VALUES
(1, '66666666-6666-4666-8666-000000000001', 1, 1, 1, 1, '2026-05-12', 'posyandu', 3,  0,  NULL, '[DUMMY] Kunjungan bayi Mei', 'synced', 2),
(2, '66666666-6666-4666-8666-000000000002', 2, 2, 1, 1, '2026-05-12', 'posyandu', 24, 2,  NULL, '[DUMMY] Kunjungan balita Mei', 'synced', 2),
(3, '66666666-6666-4666-8666-000000000003', 3, 3, 1, 1, '2026-05-12', 'posyandu', NULL, 29, '[DUMMY] Mual ringan', '[DUMMY] Kunjungan bumil Mei', 'synced', 2),
(4, '66666666-6666-4666-8666-000000000004', 4, 4, 1, 1, '2026-05-12', 'posyandu', NULL, 45, '[DUMMY] Batuk ringan', '[DUMMY] Pemeriksaan lengkap dewasa', 'synced', 2),
(5, '66666666-6666-4666-8666-000000000005', 5, 4, 1, 2, '2026-05-12', 'posyandu', NULL, 29, NULL, '[DUMMY] Rutin dewasa muda', 'synced', 3),
(6, '66666666-6666-4666-8666-000000000006', 6, 5, 1, 2, '2026-05-12', 'posyandu', NULL, 65, '[DUMMY] Sesak saat menanjak', '[DUMMY] Pemeriksaan lengkap lansia', 'synced', 3),
(7, '66666666-6666-4666-8666-000000000007', 1, 1, 2, 1, '2026-06-10', 'posyandu', 4,  0,  NULL, '[DUMMY] Kunjungan bayi Juni', 'synced', 2),
(8, '66666666-6666-4666-8666-000000000008', 2, 2, 2, 1, '2026-06-10', 'posyandu', 25, 2,  NULL, '[DUMMY] Kunjungan balita Juni', 'synced', 2),
(9, '66666666-6666-4666-8666-000000000009', 3, 3, 2, 1, '2026-06-10', 'posyandu', NULL, 29, NULL, '[DUMMY] Kunjungan bumil Juni', 'pending', 2);

-- ----------------------------------------------------------------------------
-- 8. PEMERIKSAAN BAYI & BALITA (CONTOH TREN 2 BULAN)
-- ----------------------------------------------------------------------------
INSERT INTO `pemeriksaan_bayi_balita` (
    `sync_id`, `id_kunjungan`, `berat_badan_kg`, `panjang_tinggi_badan_cm`, `cara_ukur_tb`,
    `lingkar_kepala_cm`, `lila_cm`, `status_pertumbuhan_bb`, `status_bb_u`, `status_pb_tb_u`,
    `status_bb_pb_tb`, `status_imt_u_5_6_thn`, `status_lingkar_kepala`, `status_lila`,
    `hasil_perkembangan`, `catatan_pemantauan_pertumbuhan`, `asi_eksklusif`, `mp_asi_sesuai`,
    `tbc_batuk_terus_menerus`, `tbc_demam_2_minggu`, `tbc_bb_tidak_naik_turun`, `tbc_kontak_erat`,
    `indikasi_rujuk_tbc`, `pemberian_obat_cacing`, `patuh_mt_pangan_lokal`, `gejala_sakit`,
    `status_sinkronisasi`, `created_by`
) VALUES
('77777777-7777-4777-8777-000000000001', 1, 5.80, 60.00, 'telentang', 40.20, 12.50,
 'naik', 'gizi_baik', 'normal', 'gizi_baik', NULL, 'normal', 'hijau',
 'lengkap', '[DUMMY] Pertumbuhan bayi baik', 'ya', NULL,
 0, 0, 0, 0, 0, 0, NULL, 0, 'synced', 2),

('77777777-7777-4777-8777-000000000002', 2, 11.40, 86.00, 'berdiri', 47.80, 15.20,
 'naik', 'gizi_baik', 'normal', 'gizi_baik', NULL, 'normal', 'hijau',
 'lengkap', '[DUMMY] Naik sesuai grafik', 'tidak', 'ya',
 0, 0, 0, 0, 0, 1, 'ya', 0, 'synced', 2),

('77777777-7777-4777-8777-000000000003', 7, 6.40, 62.50, 'telentang', 41.00, 13.00,
 'naik', 'gizi_baik', 'normal', 'gizi_baik', NULL, 'normal', 'hijau',
 'lengkap', '[DUMMY] Naik +0.6 kg dari bulan lalu', 'ya', NULL,
 0, 0, 0, 0, 0, 0, NULL, 0, 'synced', 2),

('77777777-7777-4777-8777-000000000004', 8, 11.60, 86.80, 'berdiri', 48.00, 15.40,
 'naik', 'gizi_baik', 'normal', 'gizi_baik', NULL, 'normal', 'hijau',
 'lengkap', '[DUMMY] Naik +0.2 kg dari bulan lalu', 'tidak', 'ya',
 0, 0, 0, 0, 0, 0, 'ya', 0, 'synced', 2);

-- ----------------------------------------------------------------------------
-- 9. PEMERIKSAAN IBU HAMIL (2 KUNJUNGAN PADA KEHAMILAN KE-2)
-- ----------------------------------------------------------------------------
INSERT INTO `pemeriksaan_ibu_hamil` (
    `sync_id`, `id_kunjungan`, `id_kehamilan`, `usia_kehamilan_minggu`,
    `berat_badan_kg`, `tinggi_badan_cm`, `tekanan_darah_sistolik`, `tekanan_darah_diastolik`,
    `lila_cm`, `hasil_pemeriksaan_kehamilan`, `keluhan_kehamilan`,
    `konsumsi_ttd`, `jumlah_ttd_diberikan`, `status_risiko_kehamilan`, `keterangan_risiko`,
    `status_sinkronisasi`, `created_by`
) VALUES
('77777777-7777-4777-8777-000000000005', 3, 2, 24,
 58.00, 155.00, 115, 75, 25.00, '[DUMMY] Kondisi umum baik', '[DUMMY] Mual ringan pagi hari',
 'ya', 30, 'normal', NULL, 'synced', 2),

('77777777-7777-4777-8777-000000000006', 9, 2, 28,
 59.20, 155.00, 118, 76, 25.20, '[DUMMY] Perkembangan baik', NULL,
 'ya', 30, 'normal', NULL, 'pending', 2);

-- ----------------------------------------------------------------------------
-- 10. PEMERIKSAAN DEWASA & LANSIA (BAGIAN A, B, C)
-- ----------------------------------------------------------------------------
INSERT INTO `pemeriksaan_dewasa_lansia` (
    `sync_id`, `id_kunjungan`, `berat_badan_kg`, `tinggi_badan_cm`, `imt`, `status_imt`,
    `lingkar_perut_cm`, `lila_cm`, `tekanan_darah_sistolik`, `tekanan_darah_diastolik`,
    `status_tekanan_darah`, `kadar_gula_darah_mg_dl`, `status_gula_darah`,
    `tbc_batuk_terus_menerus`, `tbc_demam_2_minggu`, `tbc_bb_tetap_turun`, `tbc_kontak_erat`,
    `status_skrining_tbc`, `menggunakan_alat_kontrasepsi`,
    `risiko_merokok`, `risiko_tinggi_gula`, `risiko_tinggi_garam`, `risiko_tinggi_lemak`,
    `risiko_kesehatan_lansia`, `keluhan`, `status_sinkronisasi`, `created_by`
) VALUES
-- Dewasa 45 thn (kunjungan 4)
('77777777-7777-4777-8777-000000000007', 4, 72.00, 165.00, 26.45, 'risiko_lebih',
 94.00, 30.00, 138, 88, 'risiko', 142.00, 'risiko',
 1, 0, 0, 0, 'risiko', 'tidak_relevan',
 1, 1, 0, 1, NULL, '[DUMMY] Batuk ringan & mudah lelah', 'synced', 2),

-- Dewasa 29 thn (kunjungan 5) - membuktikan kontrasepsi terpisah dari TBC!
('77777777-7777-4777-8777-000000000008', 5, 56.00, 158.00, 22.43, 'normal',
 78.00, 26.50, 118, 76, 'normal', NULL, 'tidak_diperiksa',
 0, 0, 0, 0, 'normal', 'ya',
 0, 0, 0, 0, NULL, NULL, 'synced', 3),

-- Lansia 65 thn (kunjungan 6)
('77777777-7777-4777-8777-000000000009', 6, 61.50, 160.00, 24.02, 'normal',
 88.00, 28.00, 145, 90, 'risiko', 165.00, 'risiko',
 0, 0, 0, 0, 'normal', 'tidak_relevan',
 1, 0, 1, 0, '[DUMMY] Perlu pemantauan tekanan darah rutin', '[DUMMY] Sesak saat jalan menanjak', 'synced', 3);

-- Bagian B: Pemeriksaan 6 Bulanan (Indera)
INSERT INTO `pemeriksaan_indera` (
    `sync_id`, `id_kunjungan`, `penglihatan_mata_kanan`, `penglihatan_mata_kiri`,
    `pendengaran_telinga_kanan`, `pendengaran_telinga_kiri`, `catatan_indera`,
    `status_sinkronisasi`, `created_by`
) VALUES
('77777777-7777-4777-8777-000000000010', 4, 'normal',   'normal', 'normal',   'normal',   '[DUMMY] Tes hitung jari & berbisik normal', 'synced', 2),
('77777777-7777-4777-8777-000000000011', 6, 'gangguan', 'normal', 'normal',   'gangguan', '[DUMMY] Perlu evaluasi lanjutan mata kanan & telinga kiri', 'synced', 3);

-- Bagian C: Pemeriksaan Tahunan PPOK PUMA (khusus usia >= 40 tahun)
INSERT INTO `skrining_ppok_puma` (
    `sync_id`, `id_kunjungan`, `jenis_kelamin_saat_skrining`, `skor_jenis_kelamin`,
    `usia_saat_skrining`, `skor_usia`, `riwayat_merokok`, `jumlah_rokok_per_hari`, `skor_merokok`,
    `napas_pendek_jalan_cepat`, `dahak_tanpa_flu`, `batuk_tanpa_flu`, `pernah_spirometri_peakflow`,
    `riwayat_penyakit_terkait`, `total_skor_puma`, `kategori_risiko_puma`, `catatan`,
    `status_sinkronisasi`, `created_by`
) VALUES
('77777777-7777-4777-8777-000000000012', 4, 'L', 1, 45, 0, '20_30_bks_th', 12, 1,
 0, 0, 1, 0, '[DUMMY] Asma ringan', 3, 'rendah', '[DUMMY] Edukasi berhenti merokok', 'synced', 2),

('77777777-7777-4777-8777-000000000013', 6, 'L', 1, 65, 2, 'lebih_30_bks_th', 20, 2,
 1, 1, 1, 0, '[DUMMY] Hipertensi', 8, 'tinggi', '[DUMMY] Rujuk Puskesmas untuk evaluasi PPOK', 'synced', 3);

-- ----------------------------------------------------------------------------
-- 11. PELAYANAN TAMBAHAN: IMUNISASI, VITAMIN A, PMT, PENYULUHAN, RUJUKAN
-- ----------------------------------------------------------------------------
-- 2 imunisasi dalam 1 kunjungan (kunjungan 7) membuktikan relasi 1:N!
INSERT INTO `riwayat_imunisasi` (`sync_id`, `id_kunjungan`, `id_jenis_imunisasi`, `tanggal_imunisasi`, `status_kelengkapan`, `nama_petugas`, `catatan`, `status_sinkronisasi`, `created_by`) VALUES
('88888888-8888-4888-8888-000000000001', 7, 8,  '2026-06-10', 'diberikan', '[DUMMY] Nakes Puskesmas', '[DUMMY] DPT-HB-Hib 3', 'synced', 2),
('88888888-8888-4888-8888-000000000002', 7, 10, '2026-06-10', 'diberikan', '[DUMMY] Nakes Puskesmas', '[DUMMY] IPV',          'synced', 2);

INSERT INTO `pemberian_vitamin` (`sync_id`, `id_kunjungan`, `jenis_vitamin`, `dosis`, `tanggal_pemberian`, `catatan`, `status_sinkronisasi`, `created_by`) VALUES
('88888888-8888-4888-8888-000000000003', 2, 'vitamin_a_merah', '200.000 IU', '2026-05-12', '[DUMMY] Pemberian Vitamin A balita', 'synced', 2);

INSERT INTO `pemberian_pmt` (`sync_id`, `id_kunjungan`, `id_jadwal`, `jenis_pmt`, `nama_menu_pmt`, `jumlah_porsi`, `patuh_konsumsi`, `tanggal_pemberian`, `catatan`, `status_sinkronisasi`, `created_by`) VALUES
('88888888-8888-4888-8888-000000000004', 2,    1, 'penyuluhan',             '[DUMMY] Bubur Kacang Hijau', 1.00, 'ya', '2026-05-12', '[DUMMY] PMT balita', 'synced', 2),
('88888888-8888-4888-8888-000000000005', NULL, 2, 'penyuluhan',             '[DUMMY] Telur Rebus & Buah', 22.00, NULL, '2026-06-10', '[DUMMY] Rekap PMT kegiatan Juni', 'synced', 2);

INSERT INTO `penyuluhan` (`sync_id`, `id_kunjungan`, `id_jadwal`, `id_kader_pemberi`, `topik_penyuluhan`, `ringkasan_materi`, `tanggal_penyuluhan`, `status_sinkronisasi`, `created_by`) VALUES
('88888888-8888-4888-8888-000000000006', 4,    1, 1, '[DUMMY] Bahaya Merokok & Hipertensi', '[DUMMY] Edukasi individu berhenti merokok', '2026-05-12', 'synced', 2),
('88888888-8888-4888-8888-000000000007', NULL, 1, 1, '[DUMMY] Gizi Seimbang Balita',       '[DUMMY] Penyuluhan kelompok di meja 5',     '2026-05-12', 'synced', 2);

INSERT INTO `rujukan` (`sync_id`, `id_kunjungan`, `sumber_rujukan`, `fasilitas_tujuan`, `nama_fasilitas`, `alasan_rujukan`, `tanggal_rujukan`, `status_tindak_lanjut`, `catatan_tindak_lanjut`, `status_sinkronisasi`, `created_by`) VALUES
('88888888-8888-4888-8888-000000000008', 4, 'rutin_dewasa_lansia', 'puskesmas', '[DUMMY] Puskesmas Contoh', '[DUMMY] Risiko TD, gula darah & 1 gejala TBC', '2026-05-12', 'dirujuk', NULL, 'synced', 2),
('88888888-8888-4888-8888-000000000009', 6, 'ppok_puma',           'puskesmas', '[DUMMY] Puskesmas Contoh', '[DUMMY] Skor PPOK PUMA tinggi (skor 8)',       '2026-05-12', 'dirujuk', NULL, 'synced', 3);

-- ----------------------------------------------------------------------------
-- 12. CONTOH AUDIT LOG & SINKRONISASI DATA OFFLINE
-- ----------------------------------------------------------------------------
INSERT INTO `audit_log` (`id_pengguna`, `nama_tabel`, `id_rekaman`, `aksi`, `data_lama`, `data_baru`, `alamat_ip`, `user_agent`) VALUES
(2, 'peserta',   1, 'INSERT', NULL, '{"nomor_identitas_peserta":"PM4-2026-0001","status_peserta":"aktif"}', '192.168.1.10', 'PWA-Browser-Dummy'),
(2, 'kunjungan', 9, 'INSERT', NULL, '{"id_peserta":3,"tanggal_kunjungan":"2026-06-10","status_sinkronisasi":"pending"}', '192.168.1.11', 'PWA-Browser-Dummy');

INSERT INTO `sinkronisasi_data` (`sync_id`, `id_pengguna`, `perangkat_id`, `nama_tabel`, `id_rekaman_lokal`, `id_rekaman_server`, `operasi`, `payload_data`, `status_sinkronisasi`, `pesan_error`, `waktu_dibuat_client`, `waktu_sinkron`) VALUES
('66666666-6666-4666-8666-000000000001', 2, 'HP-KADER-01', 'kunjungan', 'local-k-1', 1,    'INSERT', '{"id_peserta":1,"tanggal_kunjungan":"2026-05-12"}', 'synced',  NULL, '2026-05-12 08:25:00', '2026-05-12 08:26:10'),
('66666666-6666-4666-8666-000000000009', 2, 'HP-KADER-01', 'kunjungan', 'local-k-9', 9,    'INSERT', '{"id_peserta":3,"tanggal_kunjungan":"2026-06-10"}', 'pending', NULL, '2026-06-10 08:45:00', NULL),
('99999999-9999-4999-8999-000000000001', 3, 'HP-KADER-02', 'peserta',   'local-p-x', NULL, 'INSERT', '{"nik":"9999000000000004"}',                      'failed',  'Duplikat NIK terdeteksi di server', '2026-06-10 09:00:00', NULL);

-- ============================================================================
-- SELESAI - DATA DUMMY [DATA PENGUJIAN] SIAP DIGUNAKAN
-- ============================================================================

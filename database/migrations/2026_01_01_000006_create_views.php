<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("
            CREATE OR REPLACE VIEW v_daftar_hadir_balita AS
            SELECT
                j.id_jadwal,
                j.nama_acara,
                j.tanggal_kegiatan,
                p.nomor_identitas_peserta,
                p.nama_lengkap AS nama_balita,
                pb.berat_badan_kg AS bb_kg,
                pb.panjang_tinggi_badan_cm AS pb_tb_cm,
                pb.lingkar_kepala_cm AS lk_cm,
                pb.lila_cm,
                kh.tanda_tangan,
                kh.status_hadir,
                kh.keterangan
            FROM kehadiran_peserta kh
            JOIN jadwal_kegiatan j ON j.id_jadwal = kh.id_jadwal
            JOIN peserta p ON p.id_peserta = kh.id_peserta
            LEFT JOIN kunjungan k
                ON k.id_jadwal = kh.id_jadwal
               AND k.id_peserta = kh.id_peserta
               AND k.deleted_at IS NULL
            LEFT JOIN pemeriksaan_bayi_balita pb
                ON pb.id_kunjungan = k.id_kunjungan
               AND pb.deleted_at IS NULL
            JOIN kategori_peserta kp ON kp.id_kategori = p.id_kategori_saat_ini
            WHERE kp.kode_kategori IN ('BAYI', 'BALITA')
        ");

        DB::statement("
            CREATE OR REPLACE VIEW v_rekap_peserta_per_kategori AS
            SELECT
                kp.id_kategori,
                kp.kode_kategori,
                kp.nama_kategori,
                COUNT(p.id_peserta) AS jumlah_peserta_aktif
            FROM kategori_peserta kp
            LEFT JOIN peserta p
                ON p.id_kategori_saat_ini = kp.id_kategori
               AND p.status_peserta = 'aktif'
               AND p.deleted_at IS NULL
            GROUP BY kp.id_kategori, kp.kode_kategori, kp.nama_kategori
        ");

        DB::statement("
            CREATE OR REPLACE VIEW v_riwayat_kunjungan_lengkap AS
            SELECT
                k.id_kunjungan,
                k.tanggal_kunjungan,
                k.tempat_layanan,
                p.id_peserta,
                p.nomor_identitas_peserta,
                p.nama_lengkap,
                kp.kode_kategori,
                kp.nama_kategori AS kategori_saat_kunjungan,
                k.umur_bulan_saat_kunjungan,
                k.umur_tahun_saat_kunjungan,
                kd.nama_kader AS kader_pencatat,
                j.nama_acara,
                (SELECT COUNT(*) FROM rujukan r
                  WHERE r.id_kunjungan = k.id_kunjungan
                    AND r.deleted_at IS NULL) AS jumlah_rujukan
            FROM kunjungan k
            JOIN peserta p ON p.id_peserta = k.id_peserta
            JOIN kategori_peserta kp ON kp.id_kategori = k.id_kategori_saat_kunjungan
            LEFT JOIN kader kd ON kd.id_kader = k.id_kader_pencatat
            LEFT JOIN jadwal_kegiatan j ON j.id_jadwal = k.id_jadwal
            WHERE k.deleted_at IS NULL
        ");
    }

    public function down(): void
    {
        DB::statement('DROP VIEW IF EXISTS v_riwayat_kunjungan_lengkap');
        DB::statement('DROP VIEW IF EXISTS v_rekap_peserta_per_kategori');
        DB::statement('DROP VIEW IF EXISTS v_daftar_hadir_balita');
    }
};

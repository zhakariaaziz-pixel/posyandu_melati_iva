<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ReferensiSeeder extends Seeder
{
    public function run(): void
    {
        // Tepat 4 kategori sesuai keputusan proyek: Bayi, Balita, Ibu Hamil, Lansia.
        DB::table('kategori_peserta')->upsert([
            ['id_kategori' => 1, 'kode_kategori' => 'BAYI',   'nama_kategori' => 'Bayi',      'usia_min_bulan' => 0,    'usia_max_bulan' => 11,   'keterangan' => 'Usia 0 sampai dengan 11 bulan'],
            ['id_kategori' => 2, 'kode_kategori' => 'BALITA', 'nama_kategori' => 'Balita',    'usia_min_bulan' => 12,   'usia_max_bulan' => 59,   'keterangan' => 'Usia 12 sampai dengan 59 bulan'],
            ['id_kategori' => 3, 'kode_kategori' => 'BUMIL',  'nama_kategori' => 'Ibu Hamil', 'usia_min_bulan' => null, 'usia_max_bulan' => null, 'keterangan' => 'Peserta perempuan dalam masa kehamilan'],
            ['id_kategori' => 4, 'kode_kategori' => 'LANSIA', 'nama_kategori' => 'Lansia',    'usia_min_bulan' => 720,  'usia_max_bulan' => null, 'keterangan' => 'Peserta lanjut usia (60 tahun ke atas)'],
        ], ['id_kategori'], ['kode_kategori', 'nama_kategori', 'usia_min_bulan', 'usia_max_bulan', 'keterangan']);

        DB::table('jenis_imunisasi')->upsert([
            ['id_jenis_imunisasi' => 1,  'kode_imunisasi' => 'HB0',          'nama_imunisasi' => 'Hepatitis B (HB-0)',   'usia_anjuran_bulan' => 0, 'keterangan' => 'Diberikan < 24 jam setelah lahir', 'status_aktif' => 1],
            ['id_jenis_imunisasi' => 2,  'kode_imunisasi' => 'BCG',          'nama_imunisasi' => 'BCG',                  'usia_anjuran_bulan' => 1, 'keterangan' => 'Pencegahan Tuberkulosis',          'status_aktif' => 1],
            ['id_jenis_imunisasi' => 3,  'kode_imunisasi' => 'POLIO_1',      'nama_imunisasi' => 'Polio Tetes (OPV) 1',  'usia_anjuran_bulan' => 1, 'keterangan' => 'Dosis 1',                          'status_aktif' => 1],
            ['id_jenis_imunisasi' => 4,  'kode_imunisasi' => 'DPT_HB_HIB_1', 'nama_imunisasi' => 'DPT-HB-Hib 1',         'usia_anjuran_bulan' => 2, 'keterangan' => 'Dosis 1',                          'status_aktif' => 1],
            ['id_jenis_imunisasi' => 5,  'kode_imunisasi' => 'POLIO_2',      'nama_imunisasi' => 'Polio Tetes (OPV) 2',  'usia_anjuran_bulan' => 2, 'keterangan' => 'Dosis 2',                          'status_aktif' => 1],
            ['id_jenis_imunisasi' => 6,  'kode_imunisasi' => 'DPT_HB_HIB_2', 'nama_imunisasi' => 'DPT-HB-Hib 2',         'usia_anjuran_bulan' => 3, 'keterangan' => 'Dosis 2',                          'status_aktif' => 1],
            ['id_jenis_imunisasi' => 7,  'kode_imunisasi' => 'POLIO_3',      'nama_imunisasi' => 'Polio Tetes (OPV) 3',  'usia_anjuran_bulan' => 3, 'keterangan' => 'Dosis 3',                          'status_aktif' => 1],
            ['id_jenis_imunisasi' => 8,  'kode_imunisasi' => 'DPT_HB_HIB_3', 'nama_imunisasi' => 'DPT-HB-Hib 3',         'usia_anjuran_bulan' => 4, 'keterangan' => 'Dosis 3',                          'status_aktif' => 1],
            ['id_jenis_imunisasi' => 9,  'kode_imunisasi' => 'POLIO_4',      'nama_imunisasi' => 'Polio Tetes (OPV) 4',  'usia_anjuran_bulan' => 4, 'keterangan' => 'Dosis 4',                          'status_aktif' => 1],
            ['id_jenis_imunisasi' => 10, 'kode_imunisasi' => 'IPV',          'nama_imunisasi' => 'Polio Suntik (IPV)',   'usia_anjuran_bulan' => 4, 'keterangan' => 'Imunisasi polio suntik',           'status_aktif' => 1],
            ['id_jenis_imunisasi' => 11, 'kode_imunisasi' => 'CAMPAK_MR',    'nama_imunisasi' => 'Campak-Rubella (MR)',  'usia_anjuran_bulan' => 9, 'keterangan' => 'Dosis usia 9 bulan',               'status_aktif' => 1],
        ], ['id_jenis_imunisasi'], ['kode_imunisasi', 'nama_imunisasi', 'usia_anjuran_bulan', 'keterangan', 'status_aktif']);

        DB::table('jenis_penyakit')->upsert([
            ['id_jenis_penyakit' => 1, 'kode_penyakit' => 'HT',      'nama_penyakit' => 'Hipertensi',       'keterangan' => 'Tekanan darah tinggi'],
            ['id_jenis_penyakit' => 2, 'kode_penyakit' => 'DM',      'nama_penyakit' => 'Diabetes Melitus', 'keterangan' => 'Kadar gula darah tinggi'],
            ['id_jenis_penyakit' => 3, 'kode_penyakit' => 'STROKE',  'nama_penyakit' => 'Stroke',           'keterangan' => 'Riwayat stroke'],
            ['id_jenis_penyakit' => 4, 'kode_penyakit' => 'JANTUNG', 'nama_penyakit' => 'Penyakit Jantung', 'keterangan' => 'Riwayat gangguan jantung'],
            ['id_jenis_penyakit' => 5, 'kode_penyakit' => 'ASMA',    'nama_penyakit' => 'Asma',             'keterangan' => 'Riwayat asma/saluran napas'],
            ['id_jenis_penyakit' => 6, 'kode_penyakit' => 'LAINNYA', 'nama_penyakit' => 'Lainnya',          'keterangan' => 'Penyakit lainnya (tulis keterangan)'],
        ], ['id_jenis_penyakit'], ['kode_penyakit', 'nama_penyakit', 'keterangan']);

        DB::table('jenis_kegiatan')->upsert([
            ['id_jenis_kegiatan' => 1, 'kode_kegiatan' => 'PENIMBANGAN',       'nama_kegiatan' => 'Penimbangan',           'deskripsi' => 'Penimbangan dan pengukuran antropometri',      'status_aktif' => 1],
            ['id_jenis_kegiatan' => 2, 'kode_kegiatan' => 'PMT',               'nama_kegiatan' => 'Pemberian PMT',         'deskripsi' => 'Pemberian Makanan Tambahan',                   'status_aktif' => 1],
            ['id_jenis_kegiatan' => 3, 'kode_kegiatan' => 'PENYULUHAN',        'nama_kegiatan' => 'Penyuluhan',            'deskripsi' => 'Edukasi dan konseling kesehatan',              'status_aktif' => 1],
            ['id_jenis_kegiatan' => 4, 'kode_kegiatan' => 'IMUNISASI',         'nama_kegiatan' => 'Imunisasi',             'deskripsi' => 'Pelayanan imunisasi bayi dan balita',          'status_aktif' => 1],
            ['id_jenis_kegiatan' => 5, 'kode_kegiatan' => 'BUMIL',             'nama_kegiatan' => 'Pemeriksaan Bumil',     'deskripsi' => 'Pemeriksaan dan pemantauan ibu hamil',         'status_aktif' => 1],
            ['id_jenis_kegiatan' => 6, 'kode_kegiatan' => 'ARISAN',            'nama_kegiatan' => 'Arisan',                'deskripsi' => 'Kegiatan arisan dan sosial Posyandu',          'status_aktif' => 1],
            ['id_jenis_kegiatan' => 7, 'kode_kegiatan' => 'KUNJUNGAN_RUMAH',   'nama_kegiatan' => 'Kunjungan Rumah',       'deskripsi' => 'Kunjungan rumah / sweeping peserta',           'status_aktif' => 1],
            ['id_jenis_kegiatan' => 8, 'kode_kegiatan' => 'RAPAT_RUTIN',       'nama_kegiatan' => 'Rapat Rutin',           'deskripsi' => 'Rapat evaluasi dan koordinasi kader',          'status_aktif' => 1],
            ['id_jenis_kegiatan' => 9, 'kode_kegiatan' => 'LACAK_GIZI_KURANG', 'nama_kegiatan' => 'Pelacakan Gizi Kurang', 'deskripsi' => 'Tindak lanjut pemantauan balita gizi kurang',  'status_aktif' => 1],
        ], ['id_jenis_kegiatan'], ['kode_kegiatan', 'nama_kegiatan', 'deskripsi', 'status_aktif']);
    }
}

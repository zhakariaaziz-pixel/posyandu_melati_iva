<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PemeriksaanBayiBalita extends Model
{
    use SoftDeletes;

    protected $table = 'pemeriksaan_bayi_balita';
    protected $primaryKey = 'id_pemeriksaan_balita';

    protected $fillable = [
        'sync_id', 'id_kunjungan', 'berat_badan_kg', 'panjang_tinggi_badan_cm', 'cara_ukur_tb',
        'lingkar_kepala_cm', 'lila_cm', 'status_pertumbuhan_bb', 'status_bb_u', 'status_pb_tb_u',
        'status_bb_pb_tb', 'status_imt_u_5_6_thn', 'status_lingkar_kepala', 'status_lila',
        'hasil_perkembangan', 'catatan_pemantauan_pertumbuhan', 'asi_eksklusif', 'mp_asi_sesuai',
        'keterangan_mp_asi', 'tbc_batuk_terus_menerus', 'tbc_demam_2_minggu',
        'tbc_bb_tidak_naik_turun', 'tbc_kontak_erat', 'indikasi_rujuk_tbc',
        'pemberian_obat_cacing', 'patuh_mt_pangan_lokal', 'porsi_mt_pangan_lokal',
        'gejala_sakit', 'keterangan_gejala_sakit', 'keluhan', 'status_sinkronisasi',
        'created_by', 'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'tbc_batuk_terus_menerus' => 'boolean',
            'tbc_demam_2_minggu' => 'boolean',
            'tbc_bb_tidak_naik_turun' => 'boolean',
            'tbc_kontak_erat' => 'boolean',
            'indikasi_rujuk_tbc' => 'boolean',
            'pemberian_obat_cacing' => 'boolean',
            'gejala_sakit' => 'boolean',
        ];
    }

    public function kunjungan()
    {
        return $this->belongsTo(Kunjungan::class, 'id_kunjungan', 'id_kunjungan');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PemeriksaanLansia extends Model
{
    use SoftDeletes;

    protected $table = 'pemeriksaan_lansia';
    protected $primaryKey = 'id_pemeriksaan_lansia';

    protected $fillable = [
        'sync_id', 'id_kunjungan', 'berat_badan_kg', 'tinggi_badan_cm', 'imt', 'status_imt',
        'lingkar_perut_cm', 'lila_cm', 'tekanan_darah_sistolik', 'tekanan_darah_diastolik',
        'status_tekanan_darah', 'kadar_gula_darah_mg_dl', 'status_gula_darah',
        'tbc_batuk_terus_menerus', 'tbc_demam_2_minggu', 'tbc_bb_tetap_turun', 'tbc_kontak_erat',
        'status_skrining_tbc', 'risiko_merokok', 'risiko_tinggi_gula', 'risiko_tinggi_garam',
        'risiko_tinggi_lemak', 'status_risiko', 'catatan_risiko', 'keluhan',
        'status_sinkronisasi', 'created_by', 'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'tbc_batuk_terus_menerus' => 'boolean',
            'tbc_demam_2_minggu' => 'boolean',
            'tbc_bb_tetap_turun' => 'boolean',
            'tbc_kontak_erat' => 'boolean',
            'risiko_merokok' => 'boolean',
            'risiko_tinggi_gula' => 'boolean',
            'risiko_tinggi_garam' => 'boolean',
            'risiko_tinggi_lemak' => 'boolean',
        ];
    }

    public function kunjungan()
    {
        return $this->belongsTo(Kunjungan::class, 'id_kunjungan', 'id_kunjungan');
    }
}

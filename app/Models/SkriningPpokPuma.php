<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SkriningPpokPuma extends Model
{
    use SoftDeletes;

    protected $table = 'skrining_ppok_puma';
    protected $primaryKey = 'id_skrining_puma';

    protected $fillable = [
        'sync_id', 'id_kunjungan', 'jenis_kelamin_saat_skrining', 'skor_jenis_kelamin',
        'usia_saat_skrining', 'skor_usia', 'riwayat_merokok', 'jumlah_rokok_per_hari',
        'skor_merokok', 'napas_pendek_jalan_cepat', 'dahak_tanpa_flu', 'batuk_tanpa_flu',
        'pernah_spirometri_peakflow', 'riwayat_penyakit_terkait', 'total_skor_puma',
        'kategori_risiko_puma', 'catatan', 'status_sinkronisasi', 'created_by', 'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'napas_pendek_jalan_cepat' => 'boolean',
            'dahak_tanpa_flu' => 'boolean',
            'batuk_tanpa_flu' => 'boolean',
            'pernah_spirometri_peakflow' => 'boolean',
        ];
    }

    public function kunjungan()
    {
        return $this->belongsTo(Kunjungan::class, 'id_kunjungan', 'id_kunjungan');
    }
}

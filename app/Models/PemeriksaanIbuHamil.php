<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PemeriksaanIbuHamil extends Model
{
    use SoftDeletes;

    protected $table = 'pemeriksaan_ibu_hamil';
    protected $primaryKey = 'id_pemeriksaan_bumil';

    protected $fillable = [
        'sync_id', 'id_kunjungan', 'id_kehamilan', 'usia_kehamilan_minggu',
        'berat_badan_kg', 'tinggi_badan_cm', 'tekanan_darah_sistolik',
        'tekanan_darah_diastolik', 'lila_cm', 'hasil_pemeriksaan_kehamilan',
        'keluhan_kehamilan', 'konsumsi_ttd', 'jumlah_ttd_diberikan',
        'status_risiko_kehamilan', 'keterangan_risiko', 'status_sinkronisasi',
        'created_by', 'updated_by',
    ];

    public function kunjungan()
    {
        return $this->belongsTo(Kunjungan::class, 'id_kunjungan', 'id_kunjungan');
    }

    public function riwayatKehamilan()
    {
        return $this->belongsTo(RiwayatKehamilan::class, 'id_kehamilan', 'id_kehamilan');
    }
}

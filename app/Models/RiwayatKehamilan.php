<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class RiwayatKehamilan extends Model
{
    use SoftDeletes;

    protected $table = 'riwayat_kehamilan';
    protected $primaryKey = 'id_kehamilan';

    protected $fillable = [
        'sync_id',
        'id_peserta',
        'kehamilan_ke',
        'gravida',
        'partus',
        'abortus',
        'hpht',
        'hpl',
        'tinggi_badan_awal_cm',
        'status_kehamilan',
        'tanggal_selesai',
        'catatan_riwayat',
        'status_sinkronisasi',
        'created_by',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'hpht' => 'date',
            'hpl' => 'date',
            'tanggal_selesai' => 'date',
            'tinggi_badan_awal_cm' => 'decimal:2',
        ];
    }

    public function peserta()
    {
        return $this->belongsTo(Peserta::class, 'id_peserta', 'id_peserta');
    }

    public function pemeriksaan()
    {
        return $this->hasMany(PemeriksaanIbuHamil::class, 'id_kehamilan', 'id_kehamilan');
    }
}

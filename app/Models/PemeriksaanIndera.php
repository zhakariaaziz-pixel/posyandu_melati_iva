<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PemeriksaanIndera extends Model
{
    use SoftDeletes;

    protected $table = 'pemeriksaan_indera';
    protected $primaryKey = 'id_pemeriksaan_indera';

    protected $fillable = [
        'sync_id', 'id_kunjungan', 'penglihatan_mata_kanan', 'penglihatan_mata_kiri',
        'pendengaran_telinga_kanan', 'pendengaran_telinga_kiri', 'catatan_indera',
        'status_sinkronisasi', 'created_by', 'updated_by',
    ];

    public function kunjungan()
    {
        return $this->belongsTo(Kunjungan::class, 'id_kunjungan', 'id_kunjungan');
    }
}

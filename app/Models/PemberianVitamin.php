<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PemberianVitamin extends Model
{
    protected $table = 'pemberian_vitamin';
    protected $primaryKey = 'id_pemberian_vitamin';

    protected $fillable = [
        'sync_id', 'id_kunjungan', 'jenis_vitamin', 'dosis',
        'tanggal_pemberian', 'catatan', 'status_sinkronisasi', 'created_by',
    ];

    protected function casts(): array
    {
        return ['tanggal_pemberian' => 'date'];
    }

    public function kunjungan()
    {
        return $this->belongsTo(Kunjungan::class, 'id_kunjungan', 'id_kunjungan');
    }
}

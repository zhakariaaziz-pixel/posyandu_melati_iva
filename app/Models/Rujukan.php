<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Rujukan extends Model
{
    use SoftDeletes;

    protected $table = 'rujukan';
    protected $primaryKey = 'id_rujukan';

    protected $fillable = [
        'sync_id', 'id_kunjungan', 'sumber_rujukan', 'fasilitas_tujuan',
        'nama_fasilitas', 'alasan_rujukan', 'tanggal_rujukan',
        'status_tindak_lanjut', 'catatan_tindak_lanjut', 'status_sinkronisasi',
        'created_by', 'updated_by',
    ];

    protected function casts(): array
    {
        return ['tanggal_rujukan' => 'date'];
    }

    public function kunjungan()
    {
        return $this->belongsTo(Kunjungan::class, 'id_kunjungan', 'id_kunjungan');
    }
}

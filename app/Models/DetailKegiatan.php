<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailKegiatan extends Model
{
    protected $table = 'detail_kegiatan';
    protected $primaryKey = 'id_detail_kegiatan';

    protected $fillable = ['id_jadwal', 'id_jenis_kegiatan', 'status_terlaksana', 'jumlah_sasaran', 'catatan_pelaksanaan'];

    protected function casts(): array
    {
        return ['status_terlaksana' => 'boolean'];
    }

    public function jadwal()
    {
        return $this->belongsTo(JadwalKegiatan::class, 'id_jadwal', 'id_jadwal');
    }

    public function jenisKegiatan()
    {
        return $this->belongsTo(JenisKegiatan::class, 'id_jenis_kegiatan', 'id_jenis_kegiatan');
    }
}

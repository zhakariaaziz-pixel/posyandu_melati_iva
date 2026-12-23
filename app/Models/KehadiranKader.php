<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KehadiranKader extends Model
{
    protected $table = 'kehadiran_kader';
    protected $primaryKey = 'id_kehadiran_kader';

    protected $fillable = ['sync_id', 'id_jadwal', 'id_kader', 'status_hadir', 'tugas_meja', 'keterangan', 'status_sinkronisasi', 'created_by'];

    public function jadwal()
    {
        return $this->belongsTo(JadwalKegiatan::class, 'id_jadwal', 'id_jadwal');
    }

    public function kader()
    {
        return $this->belongsTo(Kader::class, 'id_kader', 'id_kader');
    }
}

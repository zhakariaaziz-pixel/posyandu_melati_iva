<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KehadiranPeserta extends Model
{
    protected $table = 'kehadiran_peserta';
    protected $primaryKey = 'id_kehadiran_peserta';

    protected $fillable = ['sync_id', 'id_jadwal', 'id_peserta', 'status_hadir', 'waktu_hadir', 'tanda_tangan', 'keterangan', 'status_sinkronisasi', 'created_by'];

    protected function casts(): array
    {
        return ['waktu_hadir' => 'datetime', 'tanda_tangan' => 'boolean'];
    }

    public function jadwal()
    {
        return $this->belongsTo(JadwalKegiatan::class, 'id_jadwal', 'id_jadwal');
    }

    public function peserta()
    {
        return $this->belongsTo(Peserta::class, 'id_peserta', 'id_peserta');
    }
}

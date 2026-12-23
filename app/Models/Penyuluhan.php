<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penyuluhan extends Model
{
    protected $table = 'penyuluhan';
    protected $primaryKey = 'id_penyuluhan';

    protected $fillable = [
        'sync_id', 'id_kunjungan', 'id_jadwal', 'id_kader_pemberi',
        'topik_penyuluhan', 'ringkasan_materi', 'tanggal_penyuluhan',
        'status_sinkronisasi', 'created_by',
    ];

    protected function casts(): array
    {
        return ['tanggal_penyuluhan' => 'date'];
    }

    public function kunjungan()
    {
        return $this->belongsTo(Kunjungan::class, 'id_kunjungan', 'id_kunjungan');
    }

    public function jadwal()
    {
        return $this->belongsTo(JadwalKegiatan::class, 'id_jadwal', 'id_jadwal');
    }

    public function kaderPemberi()
    {
        return $this->belongsTo(Kader::class, 'id_kader_pemberi', 'id_kader');
    }
}
